import db from './utilities/connection.js';

async function runTest() {
    console.log('--- STARTING SoundSphere Database Test ---');
    
    try {
        // 1. Insert a Test User
        console.log('\n[1/5] Inserting test user...');
        const [userResult] = await db.query(
            `INSERT INTO users (username, email, password_hash, full_name, account_type) 
             VALUES (?, ?, ?, ?, ?)`,
            ['testuser_01', 'test01@example.com', 'hashed_pass_123', 'Test Runner', 'listener']
        );
        const userId = userResult.insertId;
        console.log(`✅ User created with ID: ${userId}`);

        // 2. Insert a Test Artist
        console.log('\n[2/5] Inserting test artist...');
        const [artistResult] = await db.query(
            `INSERT INTO artists (user_id, artist_name, artist_slug, genres, is_verified) 
             VALUES (?, ?, ?, ?, ?)`,
            [userId, 'The Debuggers', 'the-debuggers', 'Electronic, Rock', true]
        );
        const artistId = artistResult.insertId;
        console.log(`✅ Artist profile created with ID: ${artistId}`);

        // 3. Insert a Test Song
        console.log('\n[3/5] Inserting test song...');
        const [songResult] = await db.query(
            `INSERT INTO songs (artist_id, song_title, song_slug, duration, audio_file, genre, status) 
             VALUES (?, ?, ?, ?, ?, ?, ?)`,
            [artistId, 'Binary Beats', 'binary-beats', 180, 'test_audio.mp3', 'Electronic', 'published']
        );
        const songId = songResult.insertId;
        console.log(`✅ Song created with ID: ${songId}`);

        // 4. Test a "Read" query (The API Logic)
        console.log('\n[4/5] Testing API query (Join songs and artists)...');
        const [songs] = await db.query(
            `SELECT s.song_title, a.artist_name 
             FROM songs s 
             JOIN artists a ON s.artist_id = a.artist_id 
             WHERE s.song_id = ?`,
            [songId]
        );
        if (songs.length > 0) {
            console.log(`✅ Query Successful: "${songs[0].song_title}" by ${songs[0].artist_name}`);
        } else {
            throw new Error('Song not found after insertion!');
        }

        // 5. Cleanup (Optional but good for repetitive tests)
        console.log('\n[5/5] Cleaning up test data...');
        await db.query(`DELETE FROM songs WHERE song_id = ?`, [songId]);
        await db.query(`DELETE FROM artists WHERE artist_id = ?`, [artistId]);
        await db.query(`DELETE FROM users WHERE user_id = ?`, [userId]);
        console.log('✅ Cleanup finished.');

        console.log('\n--- ALL TESTS PASSED SUCCESSFULLY! Database is Working perfectly ---');
        process.exit(0);

    } catch (error) {
        console.error('\n❌ TEST FAILED!');
        console.error('Error Details:', error.message);
        process.exit(1);
    }
}

runTest();
