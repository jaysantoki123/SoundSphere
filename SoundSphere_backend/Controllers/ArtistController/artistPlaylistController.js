import db from '../../utilities/connection.js';

// GET /api/artists/my-playlists
export const getArtistPlaylists = async (req, res, next) => {
    try {
        const page = parseInt(req.query.page) || 1;
        const limit = parseInt(req.query.limit) || 10;
        const search = req.query.search || '';
        const offset = (page - 1) * limit;
        const artistId = req.user.userId;

        let query = `SELECT p.*, u.username FROM playlists p 
                      LEFT JOIN users u ON p.user_id = u.user_id 
                      WHERE p.user_id = ?`;
        let countQuery = `SELECT COUNT(*) as total FROM playlists p WHERE p.user_id = ?`;
        
        const params = [artistId];
        const countParams = [artistId];

        if (search) {
            const clause = ` AND p.playlist_name LIKE ?`;
            query += clause;
            countQuery += clause;
            const s = `%${search}%`;
            params.push(s);
            countParams.push(s);
        }

        query += ' ORDER BY p.created_at DESC LIMIT ? OFFSET ?';
        params.push(limit, offset);

        const [playlists] = await db.query(query, params);
        const [totalResult] = await db.query(countQuery, countParams);

        res.status(200).json({
            success: true,
            data: playlists,
            pagination: { page, limit, total: totalResult[0].total, totalPages: Math.ceil(totalResult[0].total / limit) }
        });
    } catch (error) {
        next(error);
    }
};

// GET /api/artists/my-playlists/:id
export const getArtistPlaylistById = async (req, res, next) => {
    try {
        const artistId = req.user.userId;

        const [playlist] = await db.query(
            `SELECT p.*, u.username 
             FROM playlists p 
             LEFT JOIN users u ON p.user_id = u.user_id 
             WHERE p.playlist_id = ? AND p.user_id = ?`,
            [req.params.id, artistId]
        );

        if (playlist.length === 0) {
            return res.status(404).json({
                success: false,
                message: 'Playlist not found or you do not have permission'
            });
        }

        const [songs] = await db.query(
            `SELECT ps.position, s.song_id, s.song_title, s.duration, ar.artist_name 
             FROM playlist_songs ps 
             LEFT JOIN songs s ON ps.song_id = s.song_id 
             LEFT JOIN artists ar ON s.artist_id = ar.artist_id
             WHERE ps.playlist_id = ? 
             ORDER BY ps.position`,
            [req.params.id]
        );

        res.status(200).json({
            success: true,
            data: {
                ...playlist[0],
                songs
            }
        });

    } catch (error) {
        next(error);
    }
};

// POST /api/artists/my-playlists
export const createArtistPlaylist = async (req, res, next) => {
    const connection = await db.getConnection(); // for transaction

    try {
        const artistId = req.user.userId;
        const {
            playlist_name,
            description,
            category,
            mood,
            visibility,
            is_collaborative,
            tags,
            total_songs
        } = req.body;

        if (!playlist_name) {
            return res.status(400).json({
                success: false,
                message: 'playlist_name is required'
            });
        }

        // Handle image upload
        let cover_image = req.body.cover_image || null;
        if (req.files && req.files.playlistImage && req.files.playlistImage[0]) {
            cover_image = 'images/playlist_cover_image/' + req.files.playlistImage[0].filename;
        }

        // Generate slug
        const slug = playlist_name
            .toLowerCase()
            .replace(/[^a-z0-9]+/g, '-');

        // Normalize booleans
        const collab =
            is_collaborative === 'true' || is_collaborative === true ? 1 : 0;

        // Parse songs 
        let parsedSongs = [];

        if (req.body.songs) {
            try {
                parsedSongs = JSON.parse(req.body.songs);

                if (!Array.isArray(parsedSongs)) {
                    return res.status(400).json({
                        success: false,
                        message: "Songs must be an array"
                    });
                }

            } catch (e) {
                return res.status(400).json({
                    success: false,
                    message: "Invalid songs format"
                });
            }
        }

        await connection.beginTransaction();

        // Insert playlist
        const [result] = await connection.query(
            `INSERT INTO playlists (
                user_id, playlist_name, playlist_slug, description, cover_image,
                playlist_type, category, mood, visibility,
                is_collaborative, is_featured, tags, total_songs
            )
            VALUES (?, ?, ?, ?, ?, 'user', ?, ?, ?, ?, 0, ?, ?)`,
            [
                artistId,
                playlist_name,
                slug,
                description || null,
                cover_image,
                category || null,
                mood || null,
                visibility || 'public',
                collab,
                tags || null,
                parseInt(total_songs) || 0
            ]
        );

        // Insert songs
        if (parsedSongs.length > 0) {
            const values = parsedSongs.map((song, index) => [
                result.insertId,
                typeof song === 'object' ? song.id : song,
                index + 1
            ]);

            await connection.query(
                `INSERT INTO playlist_songs (playlist_id, song_id, position) VALUES ?`,
                [values]
            );
        }

        // Add to new_releases table
        await connection.query(
            `INSERT INTO new_releases (item_type, item_id) VALUES ('playlist', ?)`,
            [result.insertId]
        );

        await connection.commit();

        res.status(201).json({
            success: true,
            message: 'Playlist created successfully',
            data: { playlist_id: result.insertId }
        });

    } catch (error) {
        await connection.rollback();
        next(error);
    } finally {
        connection.release();
    }
};

// PUT /api/artists/my-playlists/:id
export const updateArtistPlaylist = async (req, res, next) => {
    const connection = await db.getConnection(); 
    try {
        const playlistId = req.params.id;
        const artistId = req.user.userId;

        const allowedFields = ['playlist_name', 'playlist_slug', 'description', 'cover_image',
            'category', 'mood', 'visibility', 'is_collaborative', 'tags', 'total_songs'];

        const [existing] = await connection.query('SELECT playlist_id FROM playlists WHERE playlist_id = ? AND user_id = ?', [playlistId, artistId]);
        if (existing.length === 0) {
            connection.release();
            return res.status(404).json({ success: false, message: 'Playlist not found or permission denied' });
        }

        if (req.files && req.files.playlistImage && req.files.playlistImage[0]) {
            req.body.cover_image = 'images/playlist_cover_image/' + req.files.playlistImage[0].filename;
        }

        if (req.body.is_collaborative !== undefined) {
            req.body.is_collaborative = req.body.is_collaborative === 'true' || req.body.is_collaborative === true ? 1 : 0;
        }

        const fields = [];
        const values = [];
        for (const key of allowedFields) {
            if (req.body[key] !== undefined) {
                fields.push(`${key} = ?`);
                values.push(req.body[key]);
            }
        }

        let parsedSongs = null;
        if (req.body.songs) {
            try {
                parsedSongs = JSON.parse(req.body.songs);

                if (!Array.isArray(parsedSongs)) {
                    connection.release();
                    return res.status(400).json({ success: false, message: "Songs must be an array" });
                }
            } catch (e) {
                connection.release();
                return res.status(400).json({ success: false, message: "Invalid songs format" });
            }
        }

        await connection.beginTransaction();

        if (fields.length > 0) {
            values.push(playlistId);
            values.push(artistId);

            await connection.query(
                `UPDATE playlists SET ${fields.join(', ')} WHERE playlist_id = ? AND user_id = ?`,
                values
            );
        }

        if (parsedSongs !== null) {
            await connection.query(
                `DELETE FROM playlist_songs WHERE playlist_id = ?`,
                [playlistId]
            );

            if (parsedSongs.length > 0) {
                const songValues = parsedSongs.map((song, index) => [
                    playlistId,
                    typeof song === 'object' ? song.id : song,
                    index + 1
                ]);

                await connection.query(
                    `INSERT INTO playlist_songs (playlist_id, song_id, position) VALUES ?`,
                    [songValues]
                );
            }
        }

        await connection.commit();

        res.status(200).json({
            success: true,
            message: 'Playlist updated successfully'
        });
    } catch (error) {
        await connection.rollback();
        next(error);
    } finally {
        connection.release();
    }
};

// DELETE /api/artists/my-playlists/:id
export const deleteArtistPlaylist = async (req, res, next) => {
    try {
        const artistId = req.user.userId;
        const playlistId = req.params.id;

        // Cleanup new_releases table
        await db.query(
            `DELETE FROM new_releases WHERE item_type = 'playlist' AND item_id = ?`,
            [playlistId]
        );

        const [result] = await db.query('DELETE FROM playlists WHERE playlist_id = ? AND user_id = ?', [playlistId, artistId]);

        if (result.affectedRows === 0) {
            return res.status(404).json({ success: false, message: 'Playlist not found or permission denied' });
        }

        res.status(200).json({ success: true, message: 'Playlist deleted successfully' });
    } catch (error) {
        next(error);
    }
};
