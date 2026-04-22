import db from './utilities/connection.js';

async function seedDatabase() {
    console.log('🌱 --- SoundSphere Database Seeding Started --- 🌱\n');
    
    try {
        // 1. Clear any conflicting test data first (optional, but good for a fresh start)
        console.log('Cleaning up old test data...');
        await db.query("DELETE FROM songs WHERE song_slug LIKE 'seed-%'");
        await db.query("DELETE FROM albums WHERE album_slug LIKE 'seed-%'");
        await db.query("DELETE FROM artists WHERE artist_slug LIKE 'seed-%'");
        await db.query("DELETE FROM users WHERE username LIKE 'seed-%'");
        console.log('✅ Cleanup complete.\n');

        // 2. CREATING USERS (Artists and Listeners)
        console.log('Creating users...');
        const users = [
            ['seed-artist-1', 'artist1@soundsphere.com', 'hash123', 'Arijit Singh', 'artist'],
            ['seed-artist-2', 'artist2@soundsphere.com', 'hash123', 'Badshah', 'artist'],
            ['seed-listener-1', 'user1@soundsphere.com', 'hash123', 'John Doe', 'listener']
        ];
        
        const userIds = [];
        for (const u of users) {
             const [res] = await db.query(
                 "INSERT INTO users (username, email, password_hash, full_name, account_type) VALUES (?, ?, ?, ?, ?)",
                 u
             );
             userIds.push(res.insertId);
        }
        console.log(`✅ Created ${userIds.length} users.`);

        // 3. CREATING ARTIST PROFILES
        console.log('Creating artist profiles...');
        const [arijit] = await db.query(
            "INSERT INTO artists (user_id, artist_name, artist_slug, genres, is_verified) VALUES (?, ?, ?, ?, ?)",
            [userIds[0], 'Arijit Singh', 'seed-arijit-singh', 'Bollywood, Romantic', true]
        );
        const [badshah] = await db.query(
            "INSERT INTO artists (user_id, artist_name, artist_slug, genres, is_verified) VALUES (?, ?, ?, ?, ?)",
            [userIds[1], 'Badshah', 'seed-badshah', 'Hip-Hop, Rap', true]
        );
        console.log('✅ Created artist profiles.');

        // 4. CREATING ALBUMS
        console.log('Creating albums...');
        const [album1] = await db.query(
            "INSERT INTO albums (artist_id, album_title, album_slug, album_type, genre, status, visibility) VALUES (?, ?, ?, ?, ?, ?, ?)",
            [arijit.insertId, 'Love Melodies', 'seed-love-melodies', 'album', 'Bollywood', 'published', 'public']
        );
        const [album2] = await db.query(
            "INSERT INTO albums (artist_id, album_title, album_slug, album_type, genre, status, visibility) VALUES (?, ?, ?, ?, ?, ?, ?)",
            [badshah.insertId, 'Party Mix', 'seed-party-mix', 'ep', 'Hip-Hop', 'published', 'public']
        );
        console.log('✅ Created albums.');

        // 5. CREATING SONGS
        console.log('Creating songs...');
        const songs = [
            [album1.insertId, arijit.insertId, 'Tum Hi Ho', 'seed-tum-hi-ho', 260, 'tum_hi_ho.mp3', 'Bollywood', 'published'],
            [album1.insertId, arijit.insertId, 'Channa Mereya', 'seed-channa-mereya', 280, 'channa_mereya.mp3', 'Bollywood', 'published'],
            [album2.insertId, badshah.insertId, 'Jugnu', 'seed-jugnu', 210, 'jugnu.mp3', 'Hip-Hop', 'published'],
            [album2.insertId, badshah.insertId, 'Paani Paani', 'seed-paani-paani', 240, 'paani_paani.mp3', 'Hip-Hop', 'published']
        ];

        for (const s of songs) {
            await db.query(
                "INSERT INTO songs (album_id, artist_id, song_title, song_slug, duration, audio_file, genre, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?)",
                s
            );
        }
        console.log('✅ Created 4 songs.');

        // 6. CREATING PLAYLISTS
        console.log('Creating playlists...');
        await db.query(
            "INSERT INTO playlists (user_id, playlist_name, description, visibility) VALUES (?, ?, ?, ?)",
            [userIds[2], 'My Workout Vibes', 'Best songs for hitting the gym', 'public']
        );
        console.log('✅ Created user playlist.');

        console.log('\n🏆 --- Seeding Successfully Completed! --- 🏆');
        console.log('Your database now has Users, Artists, Albums, and Songs to test with.');
        
        process.exit(0);

    } catch (error) {
        console.error('\n❌ SEEDING FAILED!');
        console.error('Error Details:', error.message);
        process.exit(1);
    }
}

seedDatabase();
