import db from '../../utilities/connection.js';

// GET /admin/artists — List all artists (paginated + search)
export const getAllArtists = async (req, res, next) => {
    try {
        const page = parseInt(req.query.page) || 1;
        const limit = parseInt(req.query.limit) || 10;
        const search = req.query.search || '';
        const verified = req.query.verified || '';
        const active = req.query.active || '';
        const sort = req.query.sort || 'recent';
        const offset = (page - 1) * limit;

        let query = `SELECT a.*, u.username, u.email FROM artists a 
                      LEFT JOIN users u ON a.user_id = u.user_id`;
        let countQuery = 'SELECT COUNT(*) as total FROM artists a';
        const params = [];
        const countParams = [];
        const conditions = [];

        if (search) {
            conditions.push(`(a.artist_name LIKE ? OR a.country LIKE ?)`);
            const s = `%${search}%`;
            params.push(s, s);
            countParams.push(s, s);
        }

        if (verified === 'verified') {
            conditions.push('a.is_verified = 1');
        } else if (verified === 'unverified') {
            conditions.push('a.is_verified = 0');
        }

        if (active === 'active') {
            conditions.push('a.is_active = 1');
        } else if (active === 'inactive') {
            conditions.push('a.is_active = 0');
        }

        if (conditions.length > 0) {
            const whereClause = ' WHERE ' + conditions.join(' AND ');
            query += whereClause;
            countQuery += whereClause;
        }

        // Sorting
        let orderBy = 'a.created_at DESC';
        if (sort === 'name') {
            orderBy = 'a.artist_name ASC';
        } else if (sort === 'songs') {
            orderBy = 'a.total_songs DESC';
        } else if (sort === 'plays') {
            orderBy = 'a.total_plays DESC';
        }

        query += ` ORDER BY ${orderBy} LIMIT ? OFFSET ?`;
        params.push(limit, offset);

        const [artists] = await db.query(query, params);
        const [totalResult] = await db.query(countQuery, countParams);

        res.status(200).json({
            success: true,
            data: artists,
            pagination: { page, limit, total: totalResult[0].total, totalPages: Math.ceil(totalResult[0].total / limit) }
        });
    } catch (error) {
        next(error);
    }
};

// GET /admin/artists/:id
export const getArtistById = async (req, res, next) => {
    try {
        const [artist] = await db.query(
            `SELECT a.*, u.username, u.email FROM artists a 
             LEFT JOIN users u ON a.user_id = u.user_id 
             WHERE a.artist_id = ?`,
            [req.params.id]
        );

        if (artist.length === 0) {
            return res.status(404).json({ success: false, message: 'Artist not found' });
        }

        res.status(200).json({ success: true, data: artist[0] });
    } catch (error) {
        next(error);
    }
};

// POST /admin/artists
export const createArtist = async (req, res, next) => {
    try {
        const { user_id, artist_name, artist_slug, bio, country, genres, is_verified, is_active } = req.body;

        if (!artist_name) {
            return res.status(400).json({ success: false, message: 'artist_name is required' });
        }

        // Handle uploaded files
        const profile_image = req.files && req.files['profileImage'] ? req.files['profileImage'][0].filename : null;
        const cover_image = req.files && req.files['coverImage'] ? req.files['coverImage'][0].filename : null;

        const slug = artist_slug || artist_name.toLowerCase().replace(/[^a-z0-9]+/g, '-');

        const [result] = await db.query(
            `INSERT INTO artists (user_id, artist_name, artist_slug, bio, country, genres, is_verified, is_active, profile_image, cover_image)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)`,
            [user_id || null, artist_name, slug, bio || null, country || null, genres || null, is_verified || false, is_active !== undefined ? is_active : true, profile_image, cover_image]
        );

        res.status(201).json({
            success: true,
            message: 'Artist created successfully',
            data: { artist_id: result.insertId }
        });
    } catch (error) {
        next(error);
    }
};

// PUT /admin/artists/:id
export const updateArtist = async (req, res, next) => {
    try {
        const artistId = req.params.id;
        const { artist_name, artist_slug, bio, country, genres, is_verified, is_active,
                website, facebook, instagram, twitter, youtube, profile_image, cover_image } = req.body;

        const [existing] = await db.query('SELECT artist_id FROM artists WHERE artist_id = ?', [artistId]);
        if (existing.length === 0) {
            return res.status(404).json({ success: false, message: 'Artist not found' });
        }

        const fields = [];
        const values = [];
        const map = { artist_name, artist_slug, bio, country, genres, is_verified, is_active,
                      website, facebook, instagram, twitter, youtube };

        // Handle uploaded files
        if (req.files && req.files['profileImage']) {
            fields.push('profile_image = ?');
            values.push(req.files['profileImage'][0].filename);
        } else if (profile_image !== undefined) {
            fields.push('profile_image = ?');
            values.push(profile_image);
        }
        if (req.files && req.files['coverImage']) {
            fields.push('cover_image = ?');
            values.push(req.files['coverImage'][0].filename);
        } else if (cover_image !== undefined) {
            fields.push('cover_image = ?');
            values.push(cover_image);
        }

        for (const [key, val] of Object.entries(map)) {
            if (val !== undefined) { fields.push(`${key} = ?`); values.push(val); }
        }

        if (fields.length === 0) {
            return res.status(400).json({ success: false, message: 'No fields to update' });
        }

        values.push(artistId);
        await db.query(`UPDATE artists SET ${fields.join(', ')} WHERE artist_id = ?`, values);

        res.status(200).json({ success: true, message: 'Artist updated successfully' });
    } catch (error) {
        next(error);
    }
};

// DELETE /admin/artists/:id
export const deleteArtist = async (req, res, next) => {
    try {
        const [result] = await db.query('DELETE FROM artists WHERE artist_id = ?', [req.params.id]);

        if (result.affectedRows === 0) {
            return res.status(404).json({ success: false, message: 'Artist not found' });
        }

        res.status(200).json({ success: true, message: 'Artist deleted successfully' });
    } catch (error) {
        next(error);
    }
};
