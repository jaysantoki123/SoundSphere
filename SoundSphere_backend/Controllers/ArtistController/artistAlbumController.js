import db from '../../utilities/connection.js';

export const getArtistAlbumById = async (req, res, next) => {
    try {
        const albumId = req.params.id;
        const artistId = req.user.artistId;

        const [album] = await db.query(
            `SELECT * FROM albums 
             WHERE album_id = ? AND artist_id = ?`,
            [albumId, artistId]
        );

        if (album.length === 0) {
            return res.status(404).json({
                success: false,
                message: "Album not found or unauthorized"
            });
        }

        // fetch linked songs
        const [songs] = await db.query(
            `SELECT song_id FROM songs WHERE album_id = ?`,
            [albumId]
        );
        album[0].song_ids = songs.map(s => s.song_id);

        res.status(200).json({
            success: true,
            album: album[0]
        });

    } catch (error) {
        next(error);
    }
};


export const createArtistAlbum = async (req, res, next) => {
    try {
        const artistId = req.user.artistId;

        if (!artistId) {
            return res.status(403).json({
                success: false,
                message: "Not an artist"
            });
        }

        const {
            album_title,
            album_type,
            description,
            genre,
            release_date,
            record_label,
            language,
            tags,
            status,
            visibility,
            is_featured,
            is_explicit,
            price_type,
            price
        } = req.body;

        if (!album_title || album_title.trim() === "") {
            return res.status(400).json({
                success: false,
                message: "Album title is required"
            });
        }

        // ✅ slug
        const slug = album_title
            .toLowerCase()
            .trim()
            .replace(/[^a-z0-9]+/g, '-');

        // ✅ booleans
        const featured = ['true', true, 1, '1'].includes(is_featured) ? 1 : 0;
        const explicit = ['true', true, 1, '1'].includes(is_explicit) ? 1 : 0;

        // ✅ cover image
        let cover_image = null;
        if (req.files?.coverImage?.[0]) {
            cover_image = req.files.coverImage[0].filename;
        }

        // 🎵 parse song_ids
        let parsedSongIds = [];
        if (req.body.song_ids) {
            try {
                parsedSongIds = JSON.parse(req.body.song_ids);
            } catch {
                if (Array.isArray(req.body.song_ids)) {
                    parsedSongIds = req.body.song_ids;
                }
            }
        }

        // 🔥 TRANSACTION START
      

        try {
            // ✅ insert album
            const [result] = await db.query(
                `INSERT INTO albums 
                (artist_id, album_title, album_slug, album_type, cover_image,
                 description, genre, release_date, record_label, language,
                 tags, status, visibility, is_featured, is_explicit,
                 price_type, price, total_tracks)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)`,
                [
                    artistId,
                    album_title.trim(),
                    slug,
                    album_type || 'album',
                    cover_image,
                    description || null,
                    genre || null,
                    release_date || null,
                    record_label || null,
                    language || 'English',
                    tags || null,
                    status || 'draft',
                    visibility || 'public',
                    featured,
                    explicit,
                    price_type || 'free',
                    price || 0.00,
                    0
                ]
            );

            const albumId = result.insertId;

            // Add to new_releases table
            await db.query(
                `INSERT INTO new_releases (item_type, item_id) VALUES ('album', ?)`,
                [albumId]
            );

            // 🎵 link songs
            if (parsedSongIds.length > 0) {

                // ✅ IMPORTANT: only allow artist's own songs
                const [validSongs] = await db.query(
                    `SELECT song_id FROM songs 
                     WHERE song_id IN (?) AND artist_id = ?`,
                    [parsedSongIds, artistId]
                );

                const validSongIds = validSongs.map(s => s.song_id);

                if (validSongIds.length > 0) {
                    await db.query(
                        `UPDATE songs 
                         SET album_id = ? 
                         WHERE song_id IN (?)`,
                        [albumId, validSongIds]
                    );

                    await db.query(
                        `UPDATE albums 
                         SET total_tracks = ? 
                         WHERE album_id = ?`,
                        [validSongIds.length, albumId]
                    );
                }
            }

           

            return res.status(201).json({
                success: true,
                message: "Album created successfully",
                data: { album_id: albumId }
            });

        } catch (err) {
           
            throw err;
        }

    } catch (error) {
        console.error("CREATE ALBUM ERROR:", error);
        return res.status(500).json({
            success: false,
            message: "Internal server error"
        });
    }
};

export const updateArtistAlbum = async (req, res, next) => {
    try {
        const albumId = req.params.id;
        const artistId = req.user.artistId;

        if (!artistId) {
            return res.status(403).json({
                success: false,
                message: "Not an artist"
            });
        }

        // ✅ Ownership check
        const [existing] = await db.query(
            `SELECT album_id, cover_image 
             FROM albums 
             WHERE album_id = ? AND artist_id = ?`,
            [albumId, artistId]
        );

        if (existing.length === 0) {
            return res.status(403).json({
                success: false,
                message: "Unauthorized or album not found"
            });
        }

        // ❌ removed artist_id from allowed fields (important)
        const allowedFields = [
            'album_title', 'album_type', 'description',
            'genre', 'release_date', 'record_label',
            'language', 'tags', 'producer',
            'composer', 'additional_credits',
            'status', 'visibility',
            'is_featured', 'is_explicit',
            'price_type', 'price'
        ];

        const fields = [];
        const values = [];

        // ✅ dynamic field update
        for (const key of allowedFields) {
            if (req.body[key] !== undefined) {

                if (key === 'is_featured' || key === 'is_explicit') {
                    fields.push(`${key} = ?`);
                    values.push(
                        req.body[key] === true ||
                            req.body[key] === 'true' ||
                            req.body[key] === 1 ||
                            req.body[key] === '1' ? 1 : 0
                    );
                } else {
                    fields.push(`${key} = ?`);
                    values.push(req.body[key]);
                }
            }
        }

        // ✅ slug update if title changes
        if (req.body.album_title) {
            const slug = req.body.album_title
                .toLowerCase()
                .replace(/[^a-z0-9]+/g, '-');

            fields.push(`album_slug = ?`);
            values.push(slug);
        }

        // ✅ cover image handling
        if (req.files?.coverImage?.[0]) {
            fields.push(`cover_image = ?`);
            values.push(req.files.coverImage[0].filename);
        } else if (req.body.cover_image !== undefined) {
            fields.push(`cover_image = ?`);
            values.push(req.body.cover_image);
        }

        // 🎵 parse song_ids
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

        // 🔥 START TRANSACTION
       

        try {
            // ✅ update album fields
            if (fields.length > 0) {
                values.push(albumId);
                await db.query(
                    `UPDATE albums SET ${fields.join(', ')} WHERE album_id = ?`,
                    values
                );
            }

            // 🎵 update songs safely
            if (parsedSongIds && Array.isArray(parsedSongIds)) {

                // unlink old songs
                await db.query(
                    `UPDATE songs SET album_id = NULL WHERE album_id = ?`,
                    [albumId]
                );

                if (parsedSongIds.length > 0) {
                    await db.query(
                        `UPDATE songs 
                         SET album_id = ? 
                         WHERE song_id IN (?)`,
                        [albumId, parsedSongIds]
                    );

                    await db.query(
                        `UPDATE albums 
                         SET total_tracks = ? 
                         WHERE album_id = ?`,
                        [parsedSongIds.length, albumId]
                    );
                } else {
                    await db.query(
                        `UPDATE albums 
                         SET total_tracks = 0 
                         WHERE album_id = ?`,
                        [albumId]
                    );
                }
            }

            // ✅ commit
         

            return res.status(200).json({
                success: true,
                message: "Album updated successfully"
            });

        } catch (err) {
         
            throw err;
        }

    } catch (error) {
        console.error("UPDATE ALBUM ERROR:", error);
        next(error);
    }
};

export const deleteArtistAlbum = async (req, res, next) => {
    try {
        const albumId = req.params.id;
        const artistId = req.user.artistId;

        console.log("DELETE ALBUM REQUEST:", { albumId, artistId });

        if (!artistId) {
            return res.status(403).json({
                success: false,
                message: "Not an artist"
            });
        }

        // check ownership
        const [album] = await db.query(
            `SELECT * FROM albums 
             WHERE album_id = ? AND artist_id = ?`,
            [albumId, artistId]
        );

        console.log("OWNERSHIP CHECK RESULT:", album);

        if (album.length === 0) {
            return res.status(403).json({
                success: false,
                message: "Unauthorized or album not found"
            });
        }

        // Cleanup new_releases table
        await db.query(
            `DELETE FROM new_releases WHERE item_type = 'album' AND item_id = ?`,
            [albumId]
        );

        // Delete the album (songs will have album_id set to NULL by DB foreign key)
        await db.query(
            `DELETE FROM albums WHERE album_id = ?`,
            [albumId]
        );

        res.status(200).json({
            success: true,
            message: "Album deleted successfully"
        });

    } catch (error) {
        next(error);
    }
};