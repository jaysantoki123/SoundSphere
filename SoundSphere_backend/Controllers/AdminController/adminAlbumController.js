import db from '../../utilities/connection.js';

// GET /admin/albums
export const getAllAlbums = async (req, res, next) => {
    try {
        const page = parseInt(req.query.page) || 1;
        const limit = parseInt(req.query.limit) || 10;
        const search = req.query.search || '';
        const status = req.query.status || '';
        const sort = req.query.sort || 'recent';
        const offset = (page - 1) * limit;

        let query = `SELECT al.*, ar.artist_name,
                      (SELECT COUNT(*) FROM songs s WHERE s.album_id = al.album_id) as total_tracks
                      FROM albums al 
                      LEFT JOIN artists ar ON al.artist_id = ar.artist_id`;
        let countQuery = `SELECT COUNT(*) as total FROM albums al LEFT JOIN artists ar ON al.artist_id = ar.artist_id`;
        const conditions = [];
        const params = [];
        const countParams = [];

        if (search) {
            conditions.push('(al.album_title LIKE ? OR ar.artist_name LIKE ?)');
            const s = `%${search}%`;
            params.push(s, s);
            countParams.push(s, s);
        }

        if (status) {
            conditions.push('al.status = ?');
            params.push(status);
            countParams.push(status);
        }

        if (conditions.length > 0) {
            const whereClause = ' WHERE ' + conditions.join(' AND ');
            query += whereClause;
            countQuery += whereClause;
        }

        // Sorting
        let orderBy = 'al.created_at DESC';
        if (sort === 'az') {
            orderBy = 'al.album_title ASC';
        } else if (sort === 'popular') {
            orderBy = 'al.total_plays DESC';
        } else if (sort === 'year') {
            orderBy = 'al.release_date DESC';
        }

        query += ` ORDER BY ${orderBy} LIMIT ? OFFSET ?`;
        params.push(limit, offset);

        const [albums] = await db.query(query, params);
        const [totalResult] = await db.query(countQuery, countParams);

        res.status(200).json({
            success: true,
            data: albums,
            pagination: { page, limit, total: totalResult[0].total, totalPages: Math.ceil(totalResult[0].total / limit) }
        });
    } catch (error) {
        next(error);
    }
};

// GET /admin/albums/:id
export const getAlbumById = async (req, res, next) => {
    try {
        const [album] = await db.query(
            `SELECT al.*, ar.artist_name FROM albums al 
             LEFT JOIN artists ar ON al.artist_id = ar.artist_id 
             WHERE al.album_id = ?`,
            [req.params.id]
        );

        if (album.length === 0) {
            return res.status(404).json({ success: false, message: 'Album not found' });
        }

        // Get album songs
        const [songs] = await db.query(
            'SELECT song_id, song_title, duration, track_number, status FROM songs WHERE album_id = ? ORDER BY track_number',
            [req.params.id]
        );

        res.status(200).json({ success: true, data: { ...album[0], songs } });
    } catch (error) {
        next(error);
    }
};

export const createAlbum = async (req, res, next) => {
    try {
        const { artist_id, album_title, album_type, description, genre,
            release_date, record_label, language, tags, status, visibility, is_featured,
            is_explicit, price_type, price } = req.body;

        if (!artist_id || !album_title) {
            return res.status(400).json({ success: false, message: 'artist_id and album_title are required' });
        }

        let cover_image = req.body.cover_image || null;
        if (req.files && req.files.coverImage && req.files.coverImage[0]) {
            cover_image = req.files.coverImage[0].filename;
        }

        let parsedSongIds = [];
        if (req.body.song_ids) {
            try {
                parsedSongIds = JSON.parse(req.body.song_ids);
            } catch (e) {
                // Ignore parse errors if it's already an array or invalid
                if (Array.isArray(req.body.song_ids)) {
                    parsedSongIds = req.body.song_ids;
                }
            }
        }

        const slug = album_title.toLowerCase().replace(/[^a-z0-9]+/g, '-');
        
        const featured = is_featured === 'true' || is_featured === true || is_featured === 1 ? 1 : 0;
        const explicit = is_explicit === 'true' || is_explicit === true || is_explicit === 1 ? 1 : 0;

        const [result] = await db.query(
            `INSERT INTO albums (artist_id, album_title, album_slug, album_type, cover_image, description, 
             genre, release_date, record_label, language, tags, status, visibility, is_featured, is_explicit, price_type, price)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)`,
            [artist_id, album_title, slug, album_type || 'album', cover_image, description || null,
                genre || null, release_date || null, record_label || null, language || 'English',
                tags || null, status || 'draft', visibility || 'public', featured,
                explicit, price_type || 'free', price || 0.00]
        );

        const newAlbumId = result.insertId;

        if (parsedSongIds && Array.isArray(parsedSongIds) && parsedSongIds.length > 0) {
            await db.query(`UPDATE songs SET album_id = ? WHERE song_id IN (?)`, [newAlbumId, parsedSongIds]);
            await db.query(`UPDATE albums SET total_tracks = ? WHERE album_id = ?`, [parsedSongIds.length, newAlbumId]);
        }

        res.status(201).json({
            success: true,
            message: 'Album created successfully',
            data: { album_id: newAlbumId }
        });
    } catch (error) {
        next(error);
    }
};

// PUT /admin/albums/:id
export const updateAlbum = async (req, res, next) => {
    try {
        const albumId = req.params.id;
        const allowedFields = ['artist_id', 'album_title', 'album_slug', 'album_type', 'description',
            'genre', 'release_date', 'record_label', 'language', 'tags', 'producer',
            'composer', 'additional_credits', 'status', 'visibility', 'is_featured', 'is_explicit',
            'price_type', 'price'];

        const [existing] = await db.query('SELECT album_id, cover_image FROM albums WHERE album_id = ?', [albumId]);
        if (existing.length === 0) {
            return res.status(404).json({ success: false, message: 'Album not found' });
        }

        const fields = [];
        const values = [];
        for (const key of allowedFields) {
            if (req.body[key] !== undefined) {
                fields.push(`${key} = ?`);
                
                // Handle booleans
                if (key === 'is_featured' || key === 'is_explicit') {
                    values.push(req.body[key] === 'true' || req.body[key] === true || req.body[key] === 1 || req.body[key] === '1' ? 1 : 0);
                } else {
                    values.push(req.body[key]);
                }
            }
        }

        // Handle Image Update
        let finalCoverImage = req.body.cover_image; // Keep existing if string path passed
        if (req.files && req.files.coverImage && req.files.coverImage[0]) {
            finalCoverImage = req.files.coverImage[0].filename;
            fields.push(`cover_image = ?`);
            values.push(finalCoverImage);
        } else if (req.body.cover_image !== undefined) {
             fields.push(`cover_image = ?`);
             values.push(req.body.cover_image);
        }

        let parsedSongIds = null;
        if (req.body.song_ids) {
            try {
                parsedSongIds = JSON.parse(req.body.song_ids);
            } catch (e) {
                if (Array.isArray(req.body.song_ids)) {
                    parsedSongIds = req.body.song_ids;
                }
            }
        }

        if (fields.length > 0) {
            values.push(albumId);
            await db.query(`UPDATE albums SET ${fields.join(', ')} WHERE album_id = ?`, values);
        }

        if (parsedSongIds && Array.isArray(parsedSongIds)) {
            // Unlink old songs
            await db.query(`UPDATE songs SET album_id = NULL WHERE album_id = ?`, [albumId]);
            if (parsedSongIds.length > 0) {
                await db.query(`UPDATE songs SET album_id = ? WHERE song_id IN (?)`, [albumId, parsedSongIds]);
                await db.query(`UPDATE albums SET total_tracks = ? WHERE album_id = ?`, [parsedSongIds.length, albumId]);
            } else {
                await db.query(`UPDATE albums SET total_tracks = 0 WHERE album_id = ?`, [albumId]);
            }
        }

        res.status(200).json({ success: true, message: 'Album updated successfully' });
    } catch (error) {
        next(error);
    }
};

// DELETE /admin/albums/:id
export const deleteAlbum = async (req, res, next) => {
    try {
        const [result] = await db.query('DELETE FROM albums WHERE album_id = ?', [req.params.id]);

        if (result.affectedRows === 0) {
            return res.status(404).json({ success: false, message: 'Album not found' });
        }

        res.status(200).json({ success: true, message: 'Album deleted successfully' });
    } catch (error) {
        next(error);
    }
};
