import db from '../../utilities/connection.js';

export const getAllSongs = async (req, res, next) => {
    try {
        const page = parseInt(req.query.page) || 1;
        const limit = parseInt(req.query.limit) || 10;
        const search = req.query.search || '';
        const status = req.query.status || '';
        const sort = req.query.sort || 'newest';
        const offset = (page - 1) * limit;

        let query = `SELECT s.*, ar.artist_name, al.album_title 
                      FROM songs s 
                      LEFT JOIN artists ar ON s.artist_id = ar.artist_id 
                      LEFT JOIN albums al ON s.album_id = al.album_id`;
        let countQuery = `SELECT COUNT(*) as total FROM songs s`;
        const conditions = [];
        const params = [];
        const countParams = [];

        if (search) {
            conditions.push('(s.song_title LIKE ? OR ar.artist_name LIKE ?)');
            const s = `%${search}%`;
            params.push(s, s);
            countParams.push(s, s);
        }
        if (status) {
            conditions.push('s.status = ?');
            params.push(status);
            countParams.push(status);
        }

        if (conditions.length > 0) {
            const where = ' WHERE ' + conditions.join(' AND ');
            query += where;
            // countQuery needs joins for search
            if (search) {
                countQuery = `SELECT COUNT(*) as total FROM songs s LEFT JOIN artists ar ON s.artist_id = ar.artist_id` + where;
            } else {
                countQuery += where;
            }
        }

        // Sorting
        let orderBy = 's.created_at DESC';
        if (sort === 'oldest') {
            orderBy = 's.created_at ASC';
        } else if (sort === 'plays') {
            orderBy = 's.total_plays DESC';
        } else if (sort === 'alphabetical') {
            orderBy = 's.song_title ASC';
        }

        query += ` ORDER BY ${orderBy} LIMIT ? OFFSET ?`;
        params.push(limit, offset);

        const [songs] = await db.query(query, params);
        const [totalResult] = await db.query(countQuery, countParams);

        res.status(200).json({
            success: true,
            data: songs,
            pagination: { page, limit, total: totalResult[0].total, totalPages: Math.ceil(totalResult[0].total / limit) }
        });
    } catch (error) {
        next(error);
    }
};

// GET /admin/songs/:id
export const getSongById = async (req, res, next) => {
    try {
        const [song] = await db.query(
            `SELECT s.*, ar.artist_name, al.album_title 
             FROM songs s 
             LEFT JOIN artists ar ON s.artist_id = ar.artist_id 
             LEFT JOIN albums al ON s.album_id = al.album_id 
             WHERE s.song_id = ?`,
            [req.params.id]
        );

        if (song.length === 0) {
            return res.status(404).json({ success: false, message: 'Song not found' });
        }

        res.status(200).json({ success: true, data: song[0] });
    } catch (error) {
        next(error);
    }
};

// POST /admin/songs
export const createSong = async (req, res, next) => {
    try {
        const { artist_id, album_id, song_title, duration, track_number,
                genre, mood, language, status, visibility, is_featured, is_explicit, price_type, price } = req.body;

        const audio_file = req.files?.audio ? req.files.audio[0].filename : null;
        const cover_image = req.files?.cover ? req.files.cover[0].filename : null;
        const lyrics_file = req.files?.lyrics ? req.files.lyrics[0].filename : null;

        if (!artist_id || !song_title || !audio_file) {
            return res.status(400).json({ success: false, message: 'artist_id, song_title, and audio_file are required' });
        }

        const slug = song_title.toLowerCase().replace(/[^a-z0-9]+/g, '-');

        const [result] = await db.query(
            `INSERT INTO songs (artist_id, album_id, song_title, song_slug, duration, track_number, audio_file, 
             cover_image, lyrics_file, genre, mood, language, status, visibility, is_featured, is_explicit, price_type, price)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)`,
            [artist_id, album_id || null, song_title, slug, duration || null, track_number || null, audio_file,
             cover_image || null, lyrics_file || null, genre || null, mood || null, language || 'English',
             status || 'draft', visibility || 'public', is_featured === 'true' || is_featured === true, is_explicit === 'true' || is_explicit === true,
             price_type || 'free', price || 0.00]
        );

        res.status(201).json({
            success: true,
            message: 'Song created successfully',
            data: { song_id: result.insertId }
        });
    } catch (error) {
        next(error);
    }
};

// PUT /admin/songs/:id
export const updateSong = async (req, res, next) => {
    try {
        const songId = req.params.id;
        const allowedFields = ['song_title', 'song_slug', 'artist_id', 'album_id', 'duration', 'track_number',
            'audio_file', 'cover_image', 'lyrics_file', 'lyrics', 'genre', 'mood', 'language', 'release_year',
            'description', 'tags', 'composer', 'producer', 'status', 'visibility',
            'is_featured', 'is_explicit', 'price_type', 'price'];

        if (req.files?.audio) req.body.audio_file = req.files.audio[0].filename;
        if (req.files?.cover) req.body.cover_image = req.files.cover[0].filename;
        if (req.files?.lyrics) req.body.lyrics_file = req.files.lyrics[0].filename;

        // Ensure booleans are converted correctly from string if sent via FormData
        if (req.body.is_featured !== undefined) {
            req.body.is_featured = req.body.is_featured === 'true' || req.body.is_featured === true;
        }
        if (req.body.is_explicit !== undefined) {
            req.body.is_explicit = req.body.is_explicit === 'true' || req.body.is_explicit === true;
        }

        const [existing] = await db.query('SELECT song_id FROM songs WHERE song_id = ?', [songId]);
        if (existing.length === 0) {
            return res.status(404).json({ success: false, message: 'Song not found' });
        }

        const fields = [];
        const values = [];
        for (const key of allowedFields) {
            if (req.body[key] !== undefined) {
                fields.push(`${key} = ?`);
                values.push(req.body[key]);
            }
        }

        if (fields.length === 0) {
            return res.status(400).json({ success: false, message: 'No fields to update' });
        }

        values.push(songId);
        await db.query(`UPDATE songs SET ${fields.join(', ')} WHERE song_id = ?`, values);

        res.status(200).json({ success: true, message: 'Song updated successfully' });
    } catch (error) {
        next(error);
    }
};

// DELETE /admin/songs/:id
export const deleteSong = async (req, res, next) => {
    try {
        const [result] = await db.query('DELETE FROM songs WHERE song_id = ?', [req.params.id]);

        if (result.affectedRows === 0) {
            return res.status(404).json({ success: false, message: 'Song not found' });
        }

        res.status(200).json({ success: true, message: 'Song deleted successfully' });
    } catch (error) {
        next(error);
    }
};
