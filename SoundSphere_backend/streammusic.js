import fs from 'fs';
import db from './utilities/connection.js';
import path from "path"
import { fileURLToPath } from "url"
import { file } from 'zod';

const __filename = fileURLToPath(import.meta.url)
const __dirname = path.dirname(__filename)

console.log(__dirname);
console.log(__filename)

export const listSong = async (req, res) => {
  const [songs] = await db.query("SELECT * FROM songs")
  res.json(songs);
}

export const songDetails = async (req, res) => {
  try {
    const musicId = req.params.id
    // Check if req.user exists before accessing id
    const userId = req.user ? req.user.id : null;

    const [songs] = await db.query(
      "SELECT * FROM songs WHERE song_id = ?",
      [musicId]
    )

    if (songs.length === 0) {
      return res.status(404).json({ message: "Song not found" })
    }

    let isLiked = false;
    if (userId) {
      const [likes] = await db.query(
        "SELECT * FROM song_likes WHERE user_id = ? AND song_id = ?",
        [userId, musicId]
      )
      isLiked = likes.length > 0;
    }

    const song = songs[0]

    res.json({
      success: true,
      song: {
        ...song,
        isLiked: isLiked
      }
    })

  } catch (error) {
    console.error(error)
    res.status(500).json({ message: "Server error" })
  }
}



export const streamMusic = async (req, res) => {
  try {
    const musicId = req.params.id

    const [songs] = await db.query(
      "SELECT * FROM songs WHERE song_id = ?",
      [musicId]
    )

    if (songs.length === 0) {
      return res.status(404).json({ message: "Song not found" })
    }

    const song = songs[0]

    // Updated column name to audio_file
    const filePath = path.join(__dirname, "storage/audio_file", song.audio_file)
    console.log("hello");
    const stat = fs.statSync(filePath)
    const fileSize = stat.size
    const range = req.headers.range

    if (range) {
      const parts = range.replace(/bytes=/, "").split("-")
      const start = parseInt(parts[0], 10)
      const end = parts[1] ? parseInt(parts[1], 10) : fileSize - 1

      const chunkSize = end - start + 1
      const stream = fs.createReadStream(filePath, { start, end })

      res.writeHead(206, {
        "Content-Range": `bytes ${start}-${end}/${fileSize}`,
        "Accept-Ranges": "bytes",
        "Content-Length": chunkSize,
        "Content-Type": "audio/mpeg"
      })

      stream.pipe(res)
    } else {
      res.writeHead(200, {
        "Content-Length": fileSize,
        "Content-Type": "audio/mpeg"
      })
      fs.createReadStream(filePath).pipe(res)
    }
  } catch (error) {
    console.error(error)
    res.status(500).json({ message: "Streaming error" })
  }
}


// ─── Lyrics Helper Functions ────────────────────────────────────────────────

/**
 * Deeply clean a song title or filename of noise words so it can be used
 * as a reliable API search query.
 */
function cleanSongTitle(title) {
  if (!title) return '';
  let t = title;

  // Remove everything after a pipe character (e.g. "Song | Lyrical Video | Actor Name...")
  t = t.replace(/\s*\|.*$/, '');

  // Remove common noise inside parentheses/brackets
  t = t.replace(
    /\s*[\(\[]\s*(?:official\s*(?:video|audio|music\s*video|lyric\s*video)?|lyric(?:s|al)?\s*(?:video)?|hd|hq|4k|full\s*(?:video|song)|title\s*track|slowed(?:\s*\+\s*reverb)?|reverb|lofi|lo-fi|remix|cover|karaoke|instrumental|audio|video|feat\.?[^)\]]*|ft\.?[^)\]]*)[\s,]*[\)\]]/gi,
    ''
  );

  // Remove trailing noise after a dash/en-dash
  t = t.replace(
    /\s*[-–]\s*(?:title\s*track|lyric(?:al)?|official(?:\s*(?:video|audio))?|video|audio|hd|hq|4k|full\s*(?:video|song)|remix|cover|reprise|version)\s*$/gi,
    ''
  );

  // Remove standalone "Title Track" at end
  t = t.replace(/\s*-?\s*Title\s*Track\s*$/gi, '');

  // Remove "feat. / ft. / featuring" credits
  t = t.replace(/\s+(?:feat\.?|ft\.?|featuring)\s+.+$/gi, '');

  // Remove stray trailing dashes
  t = t.replace(/\s*[-–]+\s*$/, '');

  // Collapse whitespace
  t = t.replace(/\s+/g, ' ').trim();

  return t;
}

/**
 * Try the lrclib /api/get exact-match endpoint.
 */
async function tryExactMatch(trackName, artistName, albumName, duration) {
  try {
    let url =
      `https://lrclib.net/api/get` +
      `?track_name=${encodeURIComponent(trackName)}` +
      `&artist_name=${encodeURIComponent(artistName)}`;
    if (albumName) url += `&album_name=${encodeURIComponent(albumName)}`;
    if (duration)  url += `&duration=${duration}`;

    const response = await fetch(url);
    if (response.ok) {
      const data = await response.json();
      // lrclib returns 404 JSON body when not found even with status 200 sometimes
      if (data && !data.code) return data;
    }
  } catch (err) {
    console.log('[lyrics] Exact match error:', err.message);
  }
  return null;
}

/**
 * Try the lrclib /api/search endpoint and pick the best result using
 * duration, title, and artist similarity scoring.
 */
async function trySearch(trackName, artistName, duration) {
  try {
    const query = artistName ? `${trackName} ${artistName}`.trim() : trackName;
    const response = await fetch(
      `https://lrclib.net/api/search?q=${encodeURIComponent(query)}`
    );
    if (response.ok) {
      const results = await response.json();
      if (results && results.length > 0) {
        return pickBestResult(results, trackName, artistName, duration);
      }
    }
  } catch (err) {
    console.log('[lyrics] Search error:', err.message);
  }
  return null;
}

/**
 * Score and pick the best result from the lrclib search array.
 * Scoring: duration match (40) + title similarity (40) + artist (20) + synced bonus (5)
 */
function pickBestResult(results, trackName, artistName, duration) {
  const withLyrics = results.filter(r => r.syncedLyrics || r.plainLyrics);
  const pool = withLyrics.length > 0 ? withLyrics : results;

  const scored = pool.map(r => {
    let score = 0;

    // Duration match (0–40 pts)
    if (duration && r.duration) {
      const diff = Math.abs(r.duration - duration);
      if (diff <= 3)       score += 40;
      else if (diff <= 10) score += 25;
      else if (diff <= 30) score += 10;
    }

    // Title similarity (0–40 pts)
    const rTitle   = (r.trackName  || '').toLowerCase();
    const myTitle  = trackName.toLowerCase();
    if (rTitle === myTitle) {
      score += 40;
    } else if (rTitle.includes(myTitle) || myTitle.includes(rTitle)) {
      score += 25;
    } else {
      const myWords = myTitle.split(/\s+/).filter(w => w.length > 2);
      const rWords  = rTitle.split(/\s+/);
      const overlap = myWords.filter(w => rWords.some(rw => rw.includes(w) || w.includes(rw)));
      score += Math.min(20, overlap.length * 7);
    }

    // Artist similarity (0–20 pts)
    if (artistName) {
      const rArtist  = (r.artistName || '').toLowerCase();
      const myArtist = artistName.toLowerCase();
      if (rArtist === myArtist)                                          score += 20;
      else if (rArtist.includes(myArtist) || myArtist.includes(rArtist)) score += 12;
    }

    // Prefer synced lyrics
    if (r.syncedLyrics) score += 5;

    return { result: r, score };
  });

  scored.sort((a, b) => b.score - a.score);
  const best = scored[0];
  console.log(`[lyrics] Best match: "${best.result.trackName}" by "${best.result.artistName}" (score=${best.score})`);
  return best.result;
}

// ─── syncLyrics Controller ───────────────────────────────────────────────────

export const syncLyrics = async (req, res) => {
  try {
    const musicId     = req.params.id;
    const forceRefresh = req.query.refresh === 'true';

    // 1. Fetch song metadata from DB (include audio_file for filename fallback)
    const [songs] = await db.query(
      `SELECT s.song_id, s.song_title, s.duration, s.lyrics, s.audio_file,
              a.artist_name, al.album_title
       FROM songs s
       LEFT JOIN artists a  ON s.artist_id  = a.artist_id
       LEFT JOIN albums  al ON s.album_id   = al.album_id
       WHERE s.song_id = ?`,
      [musicId]
    );

    if (songs.length === 0) {
      return res.status(404).json({ message: "Song not found" });
    }

    const song           = songs[0];
    const storageLyricsDir = path.join(__dirname, "storage/lyrics_file");
    const projectLyricsDir = path.join(__dirname, "lyrics");

    // 2. Serve cached local file (skip if ?refresh=true)
    if (!forceRefresh && song.lyrics) {
      const pathsToTry = [
        path.join(storageLyricsDir, song.lyrics),
        path.join(projectLyricsDir, song.lyrics)
      ];
      for (const localPath of pathsToTry) {
        if (fs.existsSync(localPath)) {
          const localLyrics = fs.readFileSync(localPath, 'utf8');
          if (!localLyrics.includes('(Lyrics pending transcription...)')) {
            console.log(`[lyrics] Serving cached file: ${localPath}`);
            return res.status(200).type('text/plain').send(localLyrics);
          }
        }
      }
    }

    // 3. Build clean search candidates
    const dbTitle    = cleanSongTitle(song.song_title);       // cleaned DB title
    const rawFile    = song.audio_file
      ? path.basename(song.audio_file, path.extname(song.audio_file))
      : null;
    const fileTitle  = rawFile ? cleanSongTitle(rawFile) : null; // cleaned filename

    const artistName = song.artist_name  || '';
    const albumName  = song.album_title  || '';
    const duration   = song.duration ? Math.round(song.duration) : null;

    console.log(`[lyrics] DB title cleaned : "${dbTitle}"`);
    if (fileTitle) console.log(`[lyrics] File title cleaned: "${fileTitle}"`);

    let lyricsData = null;

    // ── Tier 1: Exact match with cleaned DB title ──────────────────────────
    if (!lyricsData && dbTitle) {
      lyricsData = await tryExactMatch(dbTitle, artistName, albumName, duration);
      if (lyricsData) console.log('[lyrics] ✓ Tier 1 (DB title exact match)');
    }

    // ── Tier 2: Search with cleaned DB title + artist ──────────────────────
    if (!lyricsData && dbTitle) {
      lyricsData = await trySearch(dbTitle, artistName, duration);
      if (lyricsData) console.log('[lyrics] ✓ Tier 2 (DB title search)');
    }

    // ── Tier 3: Exact match with filename-derived title ────────────────────
    if (!lyricsData && fileTitle && fileTitle !== dbTitle) {
      lyricsData = await tryExactMatch(fileTitle, artistName, albumName, duration);
      if (lyricsData) console.log('[lyrics] ✓ Tier 3 (filename exact match)');
    }

    // ── Tier 4: Search with filename-derived title + artist ────────────────
    if (!lyricsData && fileTitle && fileTitle !== dbTitle) {
      lyricsData = await trySearch(fileTitle, artistName, duration);
      if (lyricsData) console.log('[lyrics] ✓ Tier 4 (filename search)');
    }

    // ── Tier 5: Title-only search (no artist) ──────────────────────────────
    if (!lyricsData && dbTitle) {
      lyricsData = await trySearch(dbTitle, '', duration);
      if (lyricsData) console.log('[lyrics] ✓ Tier 5 (title-only search)');
    }

    if (!lyricsData) {
      return res.status(404).json({ message: "No lyrics found. Try searching manually." });
    }

    // 4. Extract lyrics text (prefer synced)
    const lyricsText = lyricsData.syncedLyrics || lyricsData.plainLyrics;
    if (!lyricsText) {
      if (lyricsData.instrumental) {
        return res.status(200).type('text/plain').send('[00:00.00] [Instrumental]');
      }
      return res.status(404).json({ message: "No lyrics text available" });
    }

    // 5. Save to local storage and update DB for next time
    try {
      const slug     = dbTitle.toLowerCase().replace(/[^a-z0-9]/g, '-');
      const fileName = `${slug}-${Date.now()}.lrc`;
      const savePath = path.join(storageLyricsDir, fileName);

      if (!fs.existsSync(storageLyricsDir)) {
        fs.mkdirSync(storageLyricsDir, { recursive: true });
      }

      fs.writeFileSync(savePath, lyricsText);
      await db.query(`UPDATE songs SET lyrics = ? WHERE song_id = ?`, [fileName, musicId]);
      console.log(`[lyrics] Saved to ${fileName} and DB updated.`);
    } catch (saveErr) {
      console.error('[lyrics] Failed to save:', saveErr.message);
    }

    res.status(200).type('text/plain').send(lyricsText);

  } catch (error) {
    console.error('syncLyrics error:', error);
    res.status(500).json({ message: "Error fetching lyrics" });
  }
}