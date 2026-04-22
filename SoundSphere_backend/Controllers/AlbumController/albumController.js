import db from '../../utilities/connection.js';

// Get all albums (paginated)
export const getAllAlbums = async (req, res, next) => {
    try {
        const page = parseInt(req.query.page) || 1;
        const limit = parseInt(req.query.limit) || 20;
        const offset = (page - 1) * limit;
        const userId = req.user?.userId;

        // Unified query for both regular and auto albums
        let albumsQuery = `
            (SELECT al.album_id, al.album_title, al.album_type, al.cover_image, al.release_date, 
                    a.artist_name, 'regular' as source_type,
                    (SELECT COUNT(*) FROM songs s WHERE s.album_id = al.album_id) as total_tracks
             ${userId ? `, (SELECT 1 FROM user_likes ul WHERE ul.user_id = ? AND ul.likeable_type = 'album' AND ul.likeable_id = al.album_id) as isLiked` : `, 0 as isLiked`}
             FROM albums al
             LEFT JOIN artists a ON al.artist_id = a.artist_id
             WHERE al.visibility = 'public' AND al.status = 'published')
            
            UNION ALL
            
            (SELECT aa.auto_album_id as album_id, aa.album_title, 'Auto-generated' as album_type, aa.cover_image, aa.updated_at as release_date,
                    a.artist_name, 'auto' as source_type,
                    aa.total_tracks
             ${userId ? `, (SELECT 1 FROM user_likes ul WHERE ul.user_id = ? AND ul.likeable_type = 'album' AND ul.likeable_id = aa.auto_album_id) as isLiked` : `, 0 as isLiked`}
             FROM auto_albums aa
             LEFT JOIN artists a ON aa.artist_id = a.artist_id)
             
            ORDER BY release_date DESC
            LIMIT ? OFFSET ?
        `;

        const queryParams = userId ? [userId, userId, limit, offset] : [limit, offset];
        const [albums] = await db.query(albumsQuery, queryParams);

        // Convert isLiked to boolean
        albums.forEach(al => {
            al.isLiked = !!al.isLiked;
        });

        const [[{ totalAlbums }]] = await db.query(`SELECT COUNT(*) as totalAlbums FROM albums WHERE visibility = 'public' AND status = 'published'`);
        const [[{ totalAuto }]] = await db.query(`SELECT COUNT(*) as totalAuto FROM auto_albums`);
        const total = totalAlbums + totalAuto;

        res.status(200).json({
            success: true,
            pagination: {
                total,
                page,
                limit,
                totalPages: Math.ceil(total / limit)
            },
            albums
        });
    } catch (error) {
        next(error);
    }
};

// Get single album details
export const getAlbumDetails = async (req, res, next) => {
    try {
        const albumId = req.params.id;
        const userId = req.user?.userId;
        const isAuto = req.query.type === 'auto';

        let album, songs, totalLikes;

        if (isAuto) {
            // Fetch from auto_albums
            const [albumRows] = await db.query(
                `SELECT aa.*, a.artist_name, a.profile_image AS artist_image
                 FROM auto_albums aa
                 LEFT JOIN artists a ON aa.artist_id = a.artist_id
                 WHERE aa.auto_album_id = ?`,
                [albumId]
            );

            if (albumRows.length === 0) {
                return res.status(404).json({ success: false, message: 'Auto-album not found' });
            }
            album = albumRows[0];
            album.album_type = 'Auto-generated';
            album.release_date = album.updated_at;

            // Fetch songs from auto_album_songs
            const [songRows] = await db.query(
                `SELECT s.song_id, s.song_title, s.duration, aas.rank_position as track_number, s.cover_image, s.total_plays,
                        (SELECT artist_name FROM artists WHERE artist_id = s.artist_id) as artist_name
                        ${userId ? `, (SELECT 1 FROM user_likes ul WHERE ul.user_id = ? AND ul.likeable_type = 'song' AND ul.likeable_id = s.song_id) as isLiked` : `, 0 as isLiked`}
                 FROM auto_album_songs aas
                 JOIN songs s ON aas.song_id = s.song_id
                 WHERE aas.auto_album_id = ?
                 ORDER BY aas.rank_position ASC`,
                userId ? [userId, albumId] : [albumId]
            );
            songs = songRows;

        } else {
            // Fetch from regular albums
            const [albumRows] = await db.query(
                `SELECT al.*, a.artist_name, a.profile_image AS artist_image
                 FROM albums al
                 LEFT JOIN artists a ON al.artist_id = a.artist_id
                 WHERE al.album_id = ?`,
                [albumId]
            );

            if (albumRows.length === 0) {
                return res.status(404).json({ success: false, message: 'Album not found' });
            }
            album = albumRows[0];

            const [songRows] = await db.query(
                `SELECT s.song_id, s.song_title, s.duration, s.track_number, s.cover_image, s.total_plays,
                        (SELECT artist_name FROM artists WHERE artist_id = s.artist_id) as artist_name
                        ${userId ? `, (SELECT 1 FROM user_likes ul WHERE ul.user_id = ? AND ul.likeable_type = 'song' AND ul.likeable_id = s.song_id) as isLiked` : `, 0 as isLiked`}
                 FROM songs s
                 WHERE s.album_id = ? AND s.visibility = 'public' AND s.status = 'published'
                 ORDER BY s.track_number ASC`,
                userId ? [userId, albumId] : [albumId]
            );
            songs = songRows;
        }

        // Convert isLiked for songs
        songs.forEach(s => {
            s.isLiked = !!s.isLiked;
        });

        // Common like logic
        totalLikes = album.total_likes || 0;

        let isLiked = false;
        if (userId) {
            const [liked] = await db.query(
                `SELECT 1 FROM user_likes WHERE user_id = ? AND likeable_type = 'album' AND likeable_id = ?`,
                [userId, albumId]
            );
            isLiked = liked.length > 0;
        }

        // Calculate total plays from songs
        const totalPlays = songs.reduce((sum, s) => sum + (s.total_plays || 0), 0);

        res.status(200).json({
            success: true,
            album,
            totalLikes,
            isLiked,
            totalSongs: songs.length,
            totalPlays,
            songs
        });

    } catch (error) {
        next(error);
    }
};


