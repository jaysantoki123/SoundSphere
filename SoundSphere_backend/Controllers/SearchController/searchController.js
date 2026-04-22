import db from '../../utilities/connection.js';

// Global search (songs, albums, artists, playlists)
export const globalSearch = async (req, res, next) => {
    try {
        const query = req.query.q || '';
        const limit = parseInt(req.query.limit) || 5;
        const searchQuery = `%${query}%`;

        const [songs] = await db.query(
            `SELECT song_id, song_title, cover_image FROM songs WHERE song_title LIKE ? LIMIT ?`,
            [searchQuery, limit]
        );
        const [albums] = await db.query(
            `SELECT album_id, album_title, cover_image FROM albums WHERE album_title LIKE ? LIMIT ?`,
            [searchQuery, limit]
        );
        const [artists] = await db.query(
            `SELECT artist_id, artist_name, profile_image FROM artists WHERE artist_name LIKE ? LIMIT ?`,
            [searchQuery, limit]
        );
        const [playlists] = await db.query(
            `SELECT playlist_id, playlist_name, cover_image FROM playlists WHERE playlist_name LIKE ? LIMIT ?`,
            [searchQuery, limit]
        );

        res.status(200).json({
            success: true,
            results: { songs, albums, artists, playlists }
        });
    } catch (error) {
        next(error);
    }
};

// Get search suggestions
export const getSearchSuggestions = async (req, res, next) => {
    try {
        const query = req.query.q || '';
        const limit = parseInt(req.query.limit) || 10;
        const searchQuery = `${query}%`;

        const [suggestions] = await db.query(
            `SELECT song_title as text FROM songs WHERE song_title LIKE ? 
             UNION 
             SELECT artist_name as text FROM artists WHERE artist_name LIKE ? 
             LIMIT ?`,
            [searchQuery, searchQuery, limit]
        );

        res.status(200).json({ success: true, suggestions: suggestions.map(s => s.text) });
    } catch (error) {
        next(error);
    }
};

// Get new releases
export const getNewReleases = async (req, res, next) => {
    try {
        const limit = parseInt(req.query.limit) || 12;
        const [releases] = await db.query(
            `SELECT 
                nr.item_type,
                nr.item_id,
                nr.created_at,
                CASE 
                    WHEN nr.item_type = 'song' THEN s.song_title
                    WHEN nr.item_type = 'album' THEN al.album_title
                    WHEN nr.item_type = 'playlist' THEN p.playlist_name
                    WHEN nr.item_type = 'auto_album' THEN aa.album_title
                END as title,
                CASE 
                    WHEN nr.item_type = 'song' THEN s.cover_image
                    WHEN nr.item_type = 'album' THEN al.cover_image
                    WHEN nr.item_type = 'playlist' THEN p.cover_image
                    WHEN nr.item_type = 'auto_album' THEN aa.cover_image
                END as cover_image,
                CASE 
                    WHEN nr.item_type = 'song' THEN a_s.artist_name
                    WHEN nr.item_type = 'album' THEN a_al.artist_name
                    WHEN nr.item_type = 'playlist' THEN u.username
                    WHEN nr.item_type = 'auto_album' THEN a_aa.artist_name
                END as artist_name
             FROM new_releases nr
             LEFT JOIN songs s ON nr.item_type = 'song' AND nr.item_id = s.song_id
             LEFT JOIN artists a_s ON s.artist_id = a_s.artist_id
             LEFT JOIN albums al ON nr.item_type = 'album' AND nr.item_id = al.album_id
             LEFT JOIN artists a_al ON al.artist_id = a_al.artist_id
             LEFT JOIN playlists p ON nr.item_type = 'playlist' AND nr.item_id = p.playlist_id
             LEFT JOIN users u ON p.user_id = u.user_id
             LEFT JOIN auto_albums aa ON nr.item_type = 'auto_album' AND nr.item_id = aa.auto_album_id
             LEFT JOIN artists a_aa ON aa.artist_id = a_aa.artist_id
             WHERE 
                (nr.item_type = 'song' AND s.song_id IS NOT NULL) OR
                (nr.item_type = 'album' AND al.album_id IS NOT NULL) OR
                (nr.item_type = 'playlist' AND p.playlist_id IS NOT NULL) OR
                (nr.item_type = 'auto_album' AND aa.auto_album_id IS NOT NULL)
             ORDER BY nr.created_at DESC LIMIT ?`,
            [limit]
        );

        res.status(200).json({ success: true, releases });
    } catch (error) {
        next(error);
    }
}
