import db from '../../utilities/connection.js'

export const addSong = async (req, res, next) => {
    try {
        const artist_id = req.user.artistId;

        if (!artist_id) {
            return res.status(403).json({
                success: false,
                message: "Not an artist"
            });
        }

        const {
            song_title,
            duration,
            album_id,
            genre,
            language,
            description,
            visibility,
            status,
            track_number,
            mood,
            is_featured,
            is_explicit,
            price_type,
            price
        } = req.body;

        const audio_file = req.files?.audio ? req.files.audio[0].filename : null;
        const cover_image = req.files?.cover ? req.files.cover[0].filename : null;
        const lyrics_file = req.files?.lyrics ? req.files.lyrics[0].filename : null;

        if (!song_title || !audio_file) {
            return res.status(400).json({ 
                success: false, 
                message: "song_title and audio_file are required" 
            });
        }

        const slug = song_title.toLowerCase().replace(/[^a-z0-9]+/g, '-');

        // Validate album ownership or find/create by title
        let finalAlbumId = null;
        const album_title = req.body.album_title || req.body.album_name;

        if (album_id) {
            const [album] = await db.query(
                `SELECT album_id FROM albums 
                 WHERE album_id = ? AND artist_id = ?`,
                [album_id, artist_id]
            );

            if (album.length === 0) {
                return res.status(403).json({
                    success: false,
                    message: "Invalid album or not owned by artist"
                });
            }
            finalAlbumId = album_id;
        } else if (album_title && album_title.trim() !== "") {
            // Check if album exists by title for this artist
            const [existingAlbum] = await db.query(
                `SELECT album_id FROM albums WHERE album_title = ? AND artist_id = ?`,
                [album_title.trim(), artist_id]
            );

            if (existingAlbum.length > 0) {
                finalAlbumId = existingAlbum[0].album_id;
            } else {
                // Create new album
                const albumSlug = album_title.toLowerCase().trim().replace(/[^a-z0-9]+/g, '-');
                const [newAlbum] = await db.query(
                    `INSERT INTO albums (artist_id, album_title, album_slug, genre, status, visibility) 
                     VALUES (?, ?, ?, ?, 'published', 'public')`,
                    [artist_id, album_title.trim(), albumSlug, genre || 'Unknown']
                );
                finalAlbumId = newAlbum.insertId;
            }
        }

        // Insert song with all admin-like parameters
        const [result] = await db.query(
            `INSERT INTO songs (artist_id, album_id, song_title, song_slug, duration, track_number, audio_file, 
             cover_image, lyrics_file, genre, mood, language, description, status, visibility, is_featured, is_explicit, price_type, price)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)`,
            [
                artist_id, 
                finalAlbumId, 
                song_title, 
                slug, 
                duration || null, 
                track_number || null, 
                audio_file,
                cover_image, 
                lyrics_file, 
                genre || null, 
                mood || null, 
                language || 'English',
                description || null,
                status || 'draft', 
                visibility || 'public', 
                is_featured === 'true' || is_featured === true, 
                is_explicit === 'true' || is_explicit === true,
                price_type || 'free', 
                price || 0.00
            ]
        );

        const songId = result.insertId;

        // Add to new_releases table
        await db.query(
            `INSERT INTO new_releases (item_type, item_id) VALUES ('song', ?)`,
            [songId]
        );

        // Update album stats if track was added
        if (finalAlbumId) {
            await db.query(
                `UPDATE albums 
                 SET total_tracks = total_tracks + 1 
                 WHERE album_id = ?`,
                [finalAlbumId]
            );
        }

        return res.status(201).json({
            success: true,
            message: "Song added successfully",
            data: { song_id: songId }
        });

    } catch (error) {
        console.error("ADD SONG ERROR:", error);
        if (next) return next(error);
        return res.status(500).json({
            success: false,
            message: "Internal server error"
        });
    }
};

export const getArtistSongById = async (req, res, next) => {
    try {
        const artist_id = req.user.artistId;
        const [song] = await db.query(
            `SELECT s.*, al.album_title 
             FROM songs s 
             LEFT JOIN albums al ON s.album_id = al.album_id 
             WHERE s.song_id = ? AND s.artist_id = ?`,
            [req.params.id, artist_id]
        );

        if (song.length === 0) {
            return res.status(404).json({ success: false, message: 'Song not found or unauthorized' });
        }

        res.status(200).json({ success: true, data: song[0] });
    } catch (error) {
        if (next) return next(error);
        return res.status(500).json({ success: false, message: 'Server error' });
    }
};

export const updateSong = async (req, res, next) => {
    try {
        const artist_id = req.user.artistId;
        const songId = req.params.id;
        
        // Verify ownership
        const [song] = await db.query('SELECT album_id FROM songs WHERE song_id = ? AND artist_id = ?', [songId, artist_id]);
        if (song.length === 0) {
            return res.status(404).json({ success: false, message: 'Song not found or unauthorized' });
        }

        const oldAlbumId = song[0].album_id;

        const allowedFields = ['song_title', 'song_slug', 'album_id', 'duration', 'track_number',
            'audio_file', 'cover_image', 'lyrics_file', 'genre', 'mood', 'language', 
            'description', 'status', 'visibility', 'is_featured', 'is_explicit', 'price_type', 'price'];

        if (req.files?.audio) req.body.audio_file = req.files.audio[0].filename;
        if (req.files?.cover) req.body.cover_image = req.files.cover[0].filename;
        if (req.files?.lyrics) req.body.lyrics_file = req.files.lyrics[0].filename;

        if (req.body.song_title) {
            req.body.song_slug = req.body.song_title.toLowerCase().replace(/[^a-z0-9]+/g, '-');
        }

        // Handle string booleans correctly
        if (req.body.is_featured !== undefined) {
            req.body.is_featured = req.body.is_featured === 'true' || req.body.is_featured === true;
        }
        if (req.body.is_explicit !== undefined) {
            req.body.is_explicit = req.body.is_explicit === 'true' || req.body.is_explicit === true;
        }

        // If album changed, verify ownership or find/create by title
        let newAlbumId = req.body.album_id;
        const album_title = req.body.album_title || req.body.album_name;

        if (newAlbumId) {
              const [albumCheck] = await db.query(
                  `SELECT album_id FROM albums WHERE album_id = ? AND artist_id = ?`,
                  [newAlbumId, artist_id]
              );
              if (albumCheck.length === 0) {
                  return res.status(403).json({ success: false, message: "Invalid album or not owned by artist" });
              }
        } else if (album_title && album_title.trim() !== "") {
            // Check if album exists by title for this artist
            const [existingAlbum] = await db.query(
                `SELECT album_id FROM albums WHERE album_title = ? AND artist_id = ?`,
                [album_title.trim(), artist_id]
            );

            if (existingAlbum.length > 0) {
                newAlbumId = existingAlbum[0].album_id;
            } else {
                // Create new album
                const albumSlug = album_title.toLowerCase().trim().replace(/[^a-z0-9]+/g, '-');
                const [newAlbum] = await db.query(
                    `INSERT INTO albums (artist_id, album_title, album_slug, status, visibility) 
                     VALUES (?, ?, ?, 'published', 'public')`,
                    [artist_id, album_title.trim(), albumSlug]
                );
                newAlbumId = newAlbum.insertId;
            }
            req.body.album_id = newAlbumId;
        } else if (newAlbumId === '' || req.body.album_id === null) {
            // allows removing a song from an album
            newAlbumId = null;
            req.body.album_id = null;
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

        // Handle album track count changes
        if (newAlbumId !== undefined && newAlbumId != oldAlbumId) {
            if (oldAlbumId) {
                await db.query('UPDATE albums SET total_tracks = total_tracks - 1 WHERE album_id = ?', [oldAlbumId]);
            }
            if (newAlbumId) {
                await db.query('UPDATE albums SET total_tracks = total_tracks + 1 WHERE album_id = ?', [newAlbumId]);
            }
        }

        res.status(200).json({ success: true, message: 'Song updated successfully' });
    } catch (error) {
        if (next) return next(error);
        return res.status(500).json({ success: false, message: 'Server error' });
    }
};

export const deleteSong = async (req, res, next) => {
    try {
        const artist_id = req.user.artistId;
        const songId = req.params.id;
        
        // Verify ownership
        const [song] = await db.query('SELECT album_id FROM songs WHERE song_id = ? AND artist_id = ?', [songId, artist_id]);
        if (song.length === 0) {
            return res.status(404).json({ success: false, message: 'Song not found or unauthorized' });
        }

        // Delete song
        await db.query('DELETE FROM songs WHERE song_id = ?', [songId]);

        // Cleanup new_releases table
        await db.query(
            `DELETE FROM new_releases WHERE item_type = 'song' AND item_id = ?`,
            [songId]
        );
        
        // If in album, decrement total_tracks
        if (song[0].album_id) {
            await db.query('UPDATE albums SET total_tracks = total_tracks - 1 WHERE album_id = ?', [song[0].album_id]);
        }

        res.status(200).json({ success: true, message: 'Song deleted successfully' });
    } catch (error) {
        if (next) return next(error);
        return res.status(500).json({ success: false, message: 'Server error' });
    }
};