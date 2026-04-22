import db from '../../utilities/connection.js';

// Get all playlists (paginated)
export const getAllPlaylists = async (req, res, next) => {
    try {
        const page = parseInt(req.query.page) || 1;
        const limit = parseInt(req.query.limit) || 20;
        const offset = (page - 1) * limit;

        const [playlists] = await db.query(
            `SELECT p.*, u.username as creator_name 
             FROM playlists p
             LEFT JOIN users u ON p.user_id = u.user_id
             WHERE p.visibility = 'public'
             ORDER BY p.created_at DESC
             LIMIT ? OFFSET ?`,
            [limit, offset]
        );

        // Map cover_image to full URL for public access if needed, 
        // though we handle it in frontend, let's make it consistent
        const mappedPlaylists = playlists.map(p => ({
            ...p,
            cover_image: p.cover_image ? p.cover_image : null
        }));

        const [[{ total }]] = await db.query(
            `SELECT COUNT(*) as total FROM playlists WHERE visibility = 'public'`
        );

        res.status(200).json({
            success: true,
            pagination: {
                total,
                page,
                limit,
                totalPages: Math.ceil(total / limit)
            },
            playlists: mappedPlaylists
        });
    } catch (error) {
        next(error);
    }
};

// Get single playlist details
export const getPlaylistDetails = async (req, res, next) => {
    try {
        const playlistId = req.params.id;
        const userId = req.user?.userId;

        // 🎶 playlist info (already includes totals)
        const [playlist] = await db.query(
            `SELECT p.*, u.username AS creator_name
             FROM playlists p
             LEFT JOIN users u ON p.user_id = u.user_id
             WHERE p.playlist_id = ?`,
            [playlistId]
        );

        if (playlist.length === 0) {
            return res.status(404).json({
                success: false,
                message: "Playlist not found"
            });
        }

        const data = playlist[0];

        // ❤️ isLiked (ONLY this needs query)
        let isLiked = false;
        if (userId) {
            const [liked] = await db.query(
                `SELECT 1 FROM user_likes
                 WHERE user_id = ? 
                 AND likeable_type = 'playlist' 
                 AND likeable_id = ?`,
                [userId, playlistId]
            );
            isLiked = liked.length > 0;
        }

        // 🎵 playlist songs
        const [songs] = await db.query(
            `SELECT s.song_id, 
            s.song_title, 
            s.duration, 
            s.total_likes,
            s.cover_image,
            a.artist_name,
            (SELECT 1 FROM user_likes ul WHERE ul.user_id = ? AND ul.likeable_id = s.song_id AND ul.likeable_type = 'song' LIMIT 1) AS isLiked
            FROM playlist_songs ps
            JOIN songs s ON s.song_id = ps.song_id
            LEFT JOIN artists a ON s.artist_id = a.artist_id
            WHERE ps.playlist_id = ?
            ORDER BY ps.added_at DESC`,
            [userId || null, playlistId]
        );

        console.log(songs)
        console.log(data.creator_name)

        res.status(200).json({
            success: true,
            playlist: data,

            // ⚡ use stored values (FAST)
            totalLikes: data.total_likes,
            totalSongs: data.total_songs,
            totalDuration: data.total_duration,
            totalPlays: data.total_plays,

            isLiked,
            songs
        });

    } catch (error) {
        next(error);
    }
};

// Create new playlist
export const createPlaylist = async (req, res, next) => {
    try {
        const { name, description, visibility, is_collaborative } = req.body;
        const userId = req.user?.userId;
        
        if (!name) {
            return res.status(400).json({ success: false, message: 'Playlist name is required' });
        }

        let cover_image = null;
        if (req.files && req.files.playlistImage && req.files.playlistImage[0]) {
            cover_image = 'images/playlist_cover_image/' + req.files.playlistImage[0].filename;
        }

        const slug = name.toLowerCase().replace(/[^a-z0-9]+/g, '-') + '-' + Date.now();
        const vis = visibility === 'public' ? 'public' : 'private';
        const collab = is_collaborative === 'true' || is_collaborative === true ? 1 : 0;

        const [result] = await db.query(
            `INSERT INTO playlists (user_id, playlist_name, playlist_slug, description, visibility, cover_image, is_collaborative) 
             VALUES (?, ?, ?, ?, ?, ?, ?)`,
            [userId || null, name, slug, description || '', vis, cover_image, collab]
        );

        res.status(201).json({
            success: true,
            message: 'Playlist created successfully',
            playlist_id: result.insertId,
            cover_image: cover_image
        });
    } catch (error) {
        next(error);
    }
};

// Get the logged in user's playlists
export const getMyPlaylists = async (req, res, next) => {
    try {
        const userId = req.user?.userId;
        if (!userId) {
            return res.status(401).json({ success: false, message: 'Unauthorized' });
        }

        const [playlists] = await db.query(
            `SELECT p.*, u.username as creator_name 
             FROM playlists p
             LEFT JOIN users u ON p.user_id = u.user_id
             WHERE p.user_id = ?
             ORDER BY p.created_at DESC`,
            [userId]
        );

        res.status(200).json({
            success: true,
            playlists
        });
    } catch (error) {
        next(error);
    }
};

// Update user's own playlist
export const updateUserPlaylist = async (req, res, next) => {
    try {
        const playlistId = req.params.id;
        const userId = req.user?.userId;
        
        if (!userId) {
            return res.status(401).json({ success: false, message: 'Unauthorized' });
        }

        const [existing] = await db.query('SELECT user_id FROM playlists WHERE playlist_id = ?', [playlistId]);
        
        if (existing.length === 0) {
            return res.status(404).json({ success: false, message: 'Playlist not found' });
        }
        
        if (existing[0].user_id !== userId) {
            return res.status(403).json({ success: false, message: 'Not authorized to edit this playlist' });
        }

        let cover_image = undefined;
        if (req.files && req.files.playlistImage && req.files.playlistImage[0]) {
            cover_image = 'images/playlist_cover_image/' + req.files.playlistImage[0].filename;
        }

        const allowedFields = ['playlist_name', 'description', 'visibility'];
        const fields = [];
        const values = [];

        if (cover_image !== undefined) {
            fields.push('cover_image = ?');
            values.push(cover_image);
        }

        for (const key of allowedFields) {
            if (req.body[key] !== undefined) {
                fields.push(`${key} = ?`);
                values.push(req.body[key]);
            }
        }

        if (fields.length > 0) {
            values.push(playlistId);
            await db.query(`UPDATE playlists SET ${fields.join(', ')} WHERE playlist_id = ?`, values);
        }

        res.status(200).json({ success: true, message: 'Playlist updated successfully' });
    } catch (error) {
        next(error);
    }
};

// Delete user's own playlist
export const deleteUserPlaylist = async (req, res, next) => {
    try {
        const playlistId = req.params.id;
        const userId = req.user?.userId;

        if (!userId) {
            return res.status(401).json({ success: false, message: 'Unauthorized' });
        }

        const [existing] = await db.query('SELECT user_id FROM playlists WHERE playlist_id = ?', [playlistId]);
        
        if (existing.length === 0) {
            return res.status(404).json({ success: false, message: 'Playlist not found' });
        }
        
        if (existing[0].user_id !== userId) {
            return res.status(403).json({ success: false, message: 'Not authorized to delete this playlist' });
        }

        await db.query('DELETE FROM playlists WHERE playlist_id = ?', [playlistId]);

        res.status(200).json({ success: true, message: 'Playlist deleted successfully' });
    } catch (error) {
        next(error);
    }
};

