import db from '../../utilities/connection.js';
import fs from 'fs/promises';
import path from 'path';

// Upload Song with Automatic LRC (Lyrics) File Creation
export const uploadSong = async (req, res, next) => {
    try {
        const userId = req.user?.id || 1; // MOCKED
        const { song_title, artist_id, album_id, genre } = req.body;
        
        // Mock file path from multer (if integrated later)
        const audioFile = req.file?.filename || 'sample_song.mp3';
        const slug = song_title.toLowerCase().replace(/ /g, '-');

        // 1. Insert Song into Database
        const [result] = await db.query(
            `INSERT INTO songs (album_id, artist_id, song_title, song_slug, audio_file, genre, status) 
             VALUES (?, ?, ?, ?, ?, ?, 'published')`,
            [album_id || null, artist_id, song_title, slug, audioFile, genre || 'Unknown']
        );

        const songId = result.insertId;

        // 2. AUTOMATIC LYRICS FILE MAGIC (.lrc)
        const lyricsDir = path.join(process.cwd(), 'lyrics');
        const lyricsFileName = `${slug}.lrc`;
        const lyricsPath = path.join(lyricsDir, lyricsFileName);

        // Ensure directory exists
        await fs.mkdir(lyricsDir, { recursive: true });

        // Placeholder content for the lyrics file
        const lrcContent = `[ti:${song_title}]
[ar:Artist Name]
[al:Album Name]
[00:00.00] SoundSphere Automated Lyrics for ${song_title}
[00:05.00] (Lyrics pending transcription...)
[01:00.00] Instrumental Bridge
[03:00.00] End of ${song_title}`;

        await fs.writeFile(lyricsPath, lrcContent);
        
        // 3. Update DB with lyrics file reference
        await db.query(`UPDATE songs SET lyrics = ? WHERE song_id = ?`, [lyricsFileName, songId]);

        res.status(201).json({
            success: true,
            message: 'Song uploaded and lyrics file generated',
            song: {
                song_id: songId,
                title: song_title,
                lyrics_file: lyricsFileName
            }
        });
    } catch (error) {
        next(error);
    }
};


// Upload User Avatar
export const uploadAvatar = async (req, res, next) => {
    try {
        if (!req.file) {
            return res.status(400).json({ success: false, message: 'No file uploaded' });
        }

        res.status(200).json({
            success: true,
            message: 'Avatar uploaded successfully',
            filename: req.file.filename
        });
    } catch (error) {
        next(error);
    }
};

// Check Upload Progress
export const getUploadProgress = (req, res) => {
    res.status(200).json({ success: true, progress: 100, status: 'completed' });
};
