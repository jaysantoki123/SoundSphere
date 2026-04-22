import db from '../../utilities/connection.js';
import jwt from 'jsonwebtoken';

// Get all songs (paginated)
export const getAllSongs = async (req, res, next) => {
    try {
        let userId = null;
        try {
            const authHeader = req.headers['authorization'];
            let token = req.cookies?.accessToken;
            if (authHeader && authHeader.startsWith('Bearer ')) {
                token = authHeader.slice(7);
            }
            if (token) {
                const decoded = jwt.verify(token, process.env.JWT_SECRET);
                userId = decoded.userId;
            }
        } catch (e) {}

        const page = parseInt(req.query.page) || 1;
        const limit = parseInt(req.query.limit) || 20;
        const offset = (page - 1) * limit;

        let queryParams = [];
        let queryStr = `
            SELECT s.song_id, s.song_title, s.duration, s.cover_image, s.genre, 
                   s.total_plays, s.total_likes, s.audio_file, a.artist_name, al.album_title
                   ${userId ? ', CASE WHEN ul.user_id IS NOT NULL THEN true ELSE false END as isLiked' : ', false as isLiked'}
            FROM songs s
            LEFT JOIN artists a ON s.artist_id = a.artist_id
            LEFT JOIN albums al ON s.album_id = al.album_id
            ${userId ? `LEFT JOIN user_likes ul ON s.song_id = ul.likeable_id AND ul.likeable_type = 'song' AND ul.user_id = ?` : ''}
            WHERE s.visibility = 'public' AND s.status = 'published'
            ORDER BY s.created_at DESC
            LIMIT ? OFFSET ?
        `;
        if (userId) queryParams.push(userId);
        queryParams.push(limit, offset);

        const [songs] = await db.query(queryStr, queryParams);

        const [[{ total }]] = await db.query(
            `SELECT COUNT(*) as total FROM songs WHERE visibility = 'public' AND status = 'published'`
        );

        res.status(200).json({
            success: true,
            pagination: {
                total,
                page,
                limit,
                totalPages: Math.ceil(total / limit)
            },
            songs
        });
    } catch (error) {
        next(error);
    }
};

// Get single song details
export const getSongDetails = async (req, res, next) => {
    try {
        let userId = null;
        try {
            const authHeader = req.headers['authorization'];
            let token = req.cookies?.accessToken;
            if (authHeader && authHeader.startsWith('Bearer ')) {
                token = authHeader.slice(7);
            }
            if (token) {
                const decoded = jwt.verify(token, process.env.JWT_SECRET);
                userId = decoded.userId;
            }
        } catch (e) {}

        const songId = req.params.id;
        
        let queryStr = `
            SELECT s.*, s.audio_file, a.artist_name, a.profile_image as artist_image, al.album_title, al.cover_image as album_cover
                   ${userId ? ', CASE WHEN ul.user_id IS NOT NULL THEN true ELSE false END as isLiked' : ', false as isLiked'}
            FROM songs s
            LEFT JOIN artists a ON s.artist_id = a.artist_id
            LEFT JOIN albums al ON s.album_id = al.album_id
            ${userId ? `LEFT JOIN user_likes ul ON s.song_id = ul.likeable_id AND ul.likeable_type = 'song' AND ul.user_id = ?` : ''}
            WHERE s.song_id = ?
        `;
        let queryParams = userId ? [userId, songId] : [songId];

        const [song] = await db.query(queryStr, queryParams);

        if (song.length === 0) {
            return res.status(404).json({ success: false, message: 'Song not found' });
        }

        res.status(200).json({ success: true, song: song[0] });
    } catch (error) {
        next(error);
    }
};

// Search songs
export const searchSongs = async (req, res, next) => {
    try {
        const query = req.query.q || '';
        const limit = parseInt(req.query.limit) || 20;
        const searchQuery = `%${query}%`;

        const [songs] = await db.query(
            `SELECT s.song_id, s.song_title, s.duration, s.cover_image, s.audio_file, a.artist_name
             FROM songs s
             LEFT JOIN artists a ON s.artist_id = a.artist_id
             WHERE (s.song_title LIKE ? OR a.artist_name LIKE ?) 
             AND s.visibility = 'public' AND s.status = 'published'
             LIMIT ?`,
            [searchQuery, searchQuery, limit]
        );

        res.status(200).json({ success: true, count: songs.length, songs });
    } catch (error) {
        next(error);
    }
};

// Get trending songs
export const getTrendingSongs = async (req, res, next) => {
    try {
        const limit = parseInt(req.query.limit) || 20;
        const [songs] = await db.query(
            `SELECT s.song_id, s.song_title, s.duration, s.cover_image, s.total_plays, s.total_likes, s.audio_file, a.artist_name
             FROM trending_songs ts
             JOIN songs s ON ts.song_id = s.song_id
             LEFT JOIN artists a ON s.artist_id = a.artist_id
             WHERE s.visibility = 'public' AND s.status = 'published'
             ORDER BY ts.rank_order ASC
             LIMIT ?`,
            [limit]
        );

        res.status(200).json({ success: true, count: songs.length, songs });
    } catch (error) {
        next(error);
    }
};

// Get featured songs
export const getFeaturedSongs = async (req, res, next) => {
    try {
        const limit = parseInt(req.query.limit) || 10;
        const [songs] = await db.query(
            `SELECT s.song_id, s.song_title, s.duration, s.cover_image, s.total_likes, s.audio_file, a.artist_name
             FROM featured_songs fs
             JOIN songs s ON fs.song_id = s.song_id
             LEFT JOIN artists a ON s.artist_id = a.artist_id
             WHERE s.visibility = 'public' AND s.status = 'published'
             ORDER BY fs.priority DESC
             LIMIT ?`,
            [limit]
        );

        res.status(200).json({ success: true, count: songs.length, songs });
    } catch (error) {
        next(error);
    }
};

// Get advanced recommended songs based on user history or a specific song
export const getRecommendedSongs = async (req, res, next) => {
    try {
        const songId = req.params.id ? parseInt(req.params.id) : null;
        const userId = req.user ? req.user.id : null;
        const limit = parseInt(req.query.limit) || 10;

        let recommendations = [];
        let sourceGenre = null;
        let sourceArtistId = null;

        // 1. If songId is provided, get its context
        if (songId) {
            const [sourceSong] = await db.query(
                `SELECT genre, artist_id FROM songs WHERE song_id = ?`,
                [songId]
            );
            if (sourceSong.length > 0) {
                sourceGenre = sourceSong[0].genre;
                sourceArtistId = sourceSong[0].artist_id;
            }
        }

        // 2. Build Advanced Recommendation Query
        // We use a weighted scoring system:
        // - Same Artist: +50 points
        // - Same Genre: +30 points
        // - High Play Count (Global): up to +20 points
        // - User's Liked Genres: +40 points (if userId exists)
        // - User's Recently Played Artists: +40 points (if userId exists)

        let userLikedGenres = [];
        let userRecentArtists = [];

        if (userId) {
            // Get user's favorite genres from liked songs
            const [genres] = await db.query(
                `SELECT s.genre, COUNT(*) as count 
                 FROM user_likes ul 
                 JOIN songs s ON ul.song_id = s.song_id 
                 WHERE ul.user_id = ? 
                 GROUP BY s.genre ORDER BY count DESC LIMIT 3`,
                [userId]
            );
            userLikedGenres = genres.map(g => g.genre);

            // Get user's recently played artists
            const [artists] = await db.query(
                `SELECT s.artist_id, COUNT(*) as count 
                 FROM user_play_history uph 
                 JOIN songs s ON uph.song_id = s.song_id 
                 WHERE uph.user_id = ? 
                 GROUP BY s.artist_id ORDER BY count DESC LIMIT 3`,
                [userId]
            );
            userRecentArtists = artists.map(a => a.artist_id);
        }

        const query = `
            SELECT s.song_id, s.song_title, s.duration, s.cover_image, s.audio_file,
                   s.total_plays, s.genre, s.artist_id, a.artist_name,
                   (
                       (CASE WHEN s.artist_id = ? THEN 50 ELSE 0 END) +
                       (CASE WHEN s.genre = ? THEN 30 ELSE 0 END) +
                       (CASE WHEN FIND_IN_SET(s.genre, ?) > 0 THEN 40 ELSE 0 END) +
                       (CASE WHEN FIND_IN_SET(s.artist_id, ?) > 0 THEN 40 ELSE 0 END) +
                       (LEAST(s.total_plays / 1000, 20))
                   ) as score
            FROM songs s
            LEFT JOIN artists a ON s.artist_id = a.artist_id
            WHERE s.visibility = 'public'
              AND s.status = 'published'
              ${songId ? 'AND s.song_id != ?' : ''}
              ${userId ? 'AND s.song_id NOT IN (SELECT song_id FROM user_likes WHERE user_id = ?)' : ''}
            ORDER BY score DESC, s.total_plays DESC
            LIMIT ?
        `;

        const params = [
            sourceArtistId || 0,
            sourceGenre || '',
            userLikedGenres.join(','),
            userRecentArtists.join(','),
            ...(songId ? [songId] : []),
            ...(userId ? [userId] : []),
            limit
        ];

        const [results] = await db.query(query, params);

        // For backward compatibility with the frontend that expects byArtist/byGenre
        const byArtist = results.filter(s => s.artist_id === sourceArtistId);
        const byGenre = results.filter(s => s.genre === sourceGenre && s.artist_id !== sourceArtistId);

        res.status(200).json({ 
            success: true, 
            count: results.length, 
            songs: results,
            byArtist: byArtist,
            byGenre: byGenre,
            personalized: !!userId
        });
    } catch (error) {
        next(error);
    }
};
