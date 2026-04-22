import db from './utilities/connection.js';
import path from "path"
import { fileURLToPath } from "url"
import fs from 'fs';

const __filename = fileURLToPath(import.meta.url)
const __dirname = path.dirname(__filename)

const syncLyricsTest = async (musicId) => {
  try {
    // 1. Fetch song metadata from DB
    const [songs] = await db.query(
      `SELECT s.song_id, s.song_title, s.duration, s.lyrics, a.artist_name, al.album_title
       FROM songs s
       LEFT JOIN artists a ON s.artist_id = a.artist_id
       LEFT JOIN albums al ON s.album_id = al.album_id
       WHERE s.song_id = ?`,
      [musicId]
    );

    if (songs.length === 0) {
      console.log("Song not found");
      return;
    }

    const song = songs[0];
    console.log(`Testing lyrics for: ${song.song_title} by ${song.artist_name}`);

    // 2. Check if a local lyrics file exists
    const storageLyricsDir = path.join(__dirname, "storage/lyrics_file");
    const projectLyricsDir = path.join(__dirname, "lyrics");
    
    if (song.lyrics) {
      const pathsToTry = [
        path.join(storageLyricsDir, song.lyrics),
        path.join(projectLyricsDir, song.lyrics)
      ];

      for (const localPath of pathsToTry) {
        if (fs.existsSync(localPath)) {
          const localLyrics = fs.readFileSync(localPath, 'utf8');
          if (!localLyrics.includes("(Lyrics pending transcription...)")) {
            console.log(`[lyrics] Serving local file: ${localPath}`);
            console.log("Lyrics Preview:", localLyrics.substring(0, 100));
            return;
          }
        }
      }
    }

    // 3. Fetch from LRCLIB
    console.log(`[lyrics] Fetching from lrclib for: "${song.song_title}" by "${song.artist_name}"`);
    
    // For testing purposes, let's also try a known song if the current one fails
    let trackName = "Tum Hi Ho";
    let artistName = "Arijit Singh";
    let albumName = "";
    let duration = null;

    let lyricsData = null;

    // --- Tier 1: Exact Match ---
    try {
      let url = `https://lrclib.net/api/get?track_name=${encodeURIComponent(trackName)}&artist_name=${encodeURIComponent(artistName)}`;
      if (albumName) url += `&album_name=${encodeURIComponent(albumName)}`;
      if (duration) url += `&duration=${duration}`;

      const response = await fetch(url);
      if (response.ok) {
        lyricsData = await response.json();
        console.log('[lyrics] Tier 1 (exact match) succeeded');
      }
    } catch (err) {
      console.log('[lyrics] Tier 1 failed:', err.message);
    }

    // --- Tier 2: Search ---
    if (!lyricsData) {
      try {
        const query = `${trackName} ${artistName}`.trim();
        const searchUrl = `https://lrclib.net/api/search?q=${encodeURIComponent(query)}`;
        const response = await fetch(searchUrl);
        if (response.ok) {
          const results = await response.json();
          if (results && results.length > 0) {
            lyricsData = results[0];
            console.log(`[lyrics] Tier 2 (search) succeeded: "${lyricsData.trackName}"`);
          }
        }
      } catch (err) {
        console.log('[lyrics] Tier 2 failed:', err.message);
      }
    }

    if (!lyricsData) {
      console.log("No lyrics found on lrclib");
      return;
    }

    const lyricsText = lyricsData.syncedLyrics || lyricsData.plainLyrics;
    if (!lyricsText) {
      console.log("No lyrics text available");
      return;
    }

    console.log("Lyrics Found! Preview:", lyricsText.substring(0, 100));

    // 4. Save to local storage
    try {
      const slug = trackName.toLowerCase().replace(/[^a-z0-9]/g, '-');
      const fileName = `${slug}-${Date.now()}.lrc`;
      const savePath = path.join(storageLyricsDir, fileName);

      if (!fs.existsSync(storageLyricsDir)) {
        fs.mkdirSync(storageLyricsDir, { recursive: true });
      }

      fs.writeFileSync(savePath, lyricsText);
      await db.query(`UPDATE songs SET lyrics = ? WHERE song_id = ?`, [fileName, musicId]);
      console.log(`[lyrics] Saved and updated DB for: ${trackName}`);
    } catch (saveErr) {
      console.error('[lyrics] Failed to save local file:', saveErr.message);
    }

  } catch (error) {
    console.error('syncLyrics error:', error);
  } finally {
      process.exit(0);
  }
}

// Find a song ID to test with
const [songs] = await db.query("SELECT song_id FROM songs LIMIT 1");
if (songs.length > 0) {
    syncLyricsTest(songs[0].song_id);
} else {
    console.log("No songs found in DB");
    process.exit(0);
}
