import db from '../../utilities/connection.js';

// Get all genres
export const getAllGenres = async (req, res, next) => {
    try {
        const [genres] = await db.query(
            `SELECT genre_id, genre_name, genre_slug, icon, color FROM genres WHERE is_active = TRUE ORDER BY display_order ASC`
        );
        res.status(200).json({ success: true, genres });
    } catch (error) {
        next(error);
    }
};

// Get genre details
export const getGenreDetails = async (req, res, next) => {
    try {
        const genreSlug = req.params.id;
        const [genre] = await db.query(
            `SELECT * FROM genres WHERE (genre_slug = ? OR genre_id = ?)`,
            [genreSlug, genreSlug]
        );

        if (genre.length === 0) {
            return res.status(404).json({ success: false, message: 'Genre not found' });
        }
        res.status(200).json({ success: true, genre: genre[0] });
    } catch (error) {
        next(error);
    }
};

// Get songs by genre
export const getSongsByGenre = async (req, res, next) => {
    try {
        const genreId = req.params.id;
        // In this schema, songs table has a 'genre' string field, but there's a genres table. 
        // We will assume 'genre' field in songs matches 'genre_name' in genres table.
        const [songs] = await db.query(
            `SELECT s.song_id, s.song_title, s.cover_image, a.artist_name 
             FROM songs s 
             JOIN artists a ON s.artist_id = a.artist_id
             JOIN genres g ON s.genre = g.genre_name
             WHERE (g.genre_id = ? OR g.genre_slug = ?)`,
            [genreId, genreId]
        );
        res.status(200).json({ success: true, songs });
    } catch (error) {
        next(error);
    }
};
