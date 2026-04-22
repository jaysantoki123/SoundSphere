import db from '../../utilities/connection.js';

// GET /admin/genres
export const getAllGenres = async (req, res, next) => {
    try {
        const [genres] = await db.query('SELECT * FROM genres ORDER BY display_order ASC');
        res.status(200).json({ success: true, data: genres });
    } catch (error) {
        next(error);
    }
};

// GET /admin/genres/:id
export const getGenreById = async (req, res, next) => {
    try {
        const [genre] = await db.query('SELECT * FROM genres WHERE genre_id = ?', [req.params.id]);

        if (genre.length === 0) {
            return res.status(404).json({ success: false, message: 'Genre not found' });
        }

        res.status(200).json({ success: true, data: genre[0] });
    } catch (error) {
        next(error);
    }
};

// POST /admin/genres
export const createGenre = async (req, res, next) => {
    try {
        const { genre_name, description, icon, color, display_order } = req.body;

        if (!genre_name) {
            return res.status(400).json({ success: false, message: 'genre_name is required' });
        }

        const slug = genre_name.toLowerCase().replace(/[^a-z0-9]+/g, '-');

        const [result] = await db.query(
            `INSERT INTO genres (genre_name, genre_slug, description, icon, color, display_order)
             VALUES (?, ?, ?, ?, ?, ?)`,
            [genre_name, slug, description || null, icon || null, color || null, display_order || 0]
        );

        res.status(201).json({
            success: true,
            message: 'Genre created successfully',
            data: { genre_id: result.insertId }
        });
    } catch (error) {
        if (error.code === 'ER_DUP_ENTRY') {
            return res.status(409).json({ success: false, message: 'Genre already exists' });
        }
        next(error);
    }
};

// PUT /admin/genres/:id
export const updateGenre = async (req, res, next) => {
    try {
        const genreId = req.params.id;
        const { genre_name, genre_slug, description, icon, color, display_order, is_active } = req.body;

        const [existing] = await db.query('SELECT genre_id FROM genres WHERE genre_id = ?', [genreId]);
        if (existing.length === 0) {
            return res.status(404).json({ success: false, message: 'Genre not found' });
        }

        const fields = [];
        const values = [];
        const map = { genre_name, genre_slug, description, icon, color, display_order, is_active };

        for (const [key, val] of Object.entries(map)) {
            if (val !== undefined) { fields.push(`${key} = ?`); values.push(val); }
        }

        if (fields.length === 0) {
            return res.status(400).json({ success: false, message: 'No fields to update' });
        }

        values.push(genreId);
        await db.query(`UPDATE genres SET ${fields.join(', ')} WHERE genre_id = ?`, values);

        res.status(200).json({ success: true, message: 'Genre updated successfully' });
    } catch (error) {
        next(error);
    }
};

// DELETE /admin/genres/:id
export const deleteGenre = async (req, res, next) => {
    try {
        const [result] = await db.query('DELETE FROM genres WHERE genre_id = ?', [req.params.id]);

        if (result.affectedRows === 0) {
            return res.status(404).json({ success: false, message: 'Genre not found' });
        }

        res.status(200).json({ success: true, message: 'Genre deleted successfully' });
    } catch (error) {
        next(error);
    }
};
