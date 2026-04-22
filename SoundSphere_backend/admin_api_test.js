/**
 * SoundSphere Admin API Integration Test
 * 
 * This script tests the newly implemented Admin CRUD APIs.
 * It uses the 'fetch' API to verify the stack from Routes to Database.
 * 
 * TO RUN:
 * 1. Ensure the server is running (npm start)
 * 2. Get an admin 'accessToken' from your browser's cookies after logging in as an admin.
 * 3. Run: node admin_api_test.js <YOUR_ACCESS_TOKEN>
 */

const BASE_URL = 'http://localhost:5000/api/admin';
const TOKEN = process.argv[2];

if (!TOKEN) {
    console.error('❌ Error: Admin accessToken required.');
    console.log('Usage: node admin_api_test.js <YOUR_ACCESS_TOKEN>');
    process.exit(1);
}

const headers = {
    'Content-Type': 'application/json',
    'Cookie': `accessToken=${TOKEN}`
};

async function testEndpoint(name, path, method = 'GET', body = null) {
    try {
        console.log(`Testing ${name} (${method} ${path})...`);
        const options = { method, headers };
        if (body) options.body = JSON.stringify(body);

        const response = await fetch(`${BASE_URL}${path}`, options);
        const data = await response.json();

        if (response.ok && data.success !== false) {
            console.log(`✅ ${name} Passed.`);
            return data;
        } else {
            console.error(`❌ ${name} Failed (Status ${response.status}):`, data.message || data, data.error ? `(${data.error})` : '');
            return null;
        }
    } catch (error) {
        console.error(`❌ ${name} Error:`, error.message);
        return null;
    }
}

async function runAdminTests() {
    console.log('🚀 --- SoundSphere Admin API Integration Test --- 🚀\n');

    // 1. ANALYTICS TEST
    await testEndpoint('Dashboard Analytics', '/analytics');

    // 2. USER CRUD TEST
    console.log('\n--- Testing USER Management ---');
    const usersList = await testEndpoint('List Users', '/users');
    
    const newUser = await testEndpoint('Create Admin-created User', '/users', 'POST', {
        username: `testadmin_${Date.now()}`,
        email: `admin_test_${Date.now()}@example.com`,
        password: 'Password123!',
        full_name: 'Admin Test User',
        role: 'listener'
    });

    const newUserId = newUser?.data?.user_id;
    if (newUserId) {
        await testEndpoint('Get User by ID', `/users/${newUserId}`);
        await testEndpoint('Update User', `/users/${newUserId}`, 'PUT', { full_name: 'Updated Admin Test' });
        await testEndpoint('Delete User', `/users/${newUserId}`, 'DELETE');
    }

    // 3. ARTIST/SONG CRUD TEST
    console.log('\n--- Testing ARTIST Management ---');
    const artistsList = await testEndpoint('List Artists', '/artists');
    
    const newArtist = await testEndpoint('Create Artist', '/artists', 'POST', {
        artist_name: 'Admin Test Artist',
        bio: 'Created via admin test script',
        is_verified: true
    });

    const newArtistId = newArtist?.data?.artist_id;
    if (newArtistId) {
        console.log('\n--- Testing SONG Management ---');
        const songsList = await testEndpoint('List Songs', '/songs');
        
        const newSong = await testEndpoint('Create Song', '/songs', 'POST', {
            artist_id: newArtistId,
            song_title: 'Admin Test Song',
            audio_file: 'test.mp3',
            status: 'published'
        });

        const newSongId = newSong?.data?.song_id;
        if (newSongId) {
            await testEndpoint('Delete Song', `/songs/${newSongId}`, 'DELETE');
        }
        await testEndpoint('Delete Artist', `/artists/${newArtistId}`, 'DELETE');
    }

    // 4. SETTINGS TEST
    console.log('\n--- Testing Site Settings ---');
    await testEndpoint('List Settings', '/settings');
    await testEndpoint('Bulk Update Settings', '/settings', 'PUT', {
        settings: [
            { key: 'site_name', value: 'SoundSphere Admin' }
        ]
    });

    console.log('\n🏁 --- Admin CRUD Tests Complete ---');
}

runAdminTests();
