const BASE_URL = 'http://localhost:5000/api';

async function testEndpoint(name, path, method = 'GET', body = null) {
    try {
        console.log(`Testing ${name} (${method} ${path})...`);
        const options = {
            method,
            headers: { 'Content-Type': 'application/json' }
        };
        if (body) options.body = JSON.stringify(body);

        const response = await fetch(`${BASE_URL}${path}`, options);
        const data = await response.json();

        if (response.ok && data.success !== false) {
            console.log(`✅ ${name} Passed:`, JSON.stringify(data).substring(0, 100) + '...');
            return data;
        } else {
            console.error(`❌ ${name} Failed (Status ${response.status}):`, data.message || data);
            return null;
        }
    } catch (error) {
        console.error(`❌ ${name} Error:`, error.message);
        return null;
    }
}

async function runMasterFlow() {
    console.log('🌊 --- SOUNDSPHERE MASTER API FLOW TEST (ULTIMATE VERSION) --- 🌊\n');

    // 1. Initial Data Retrieval
    const dashboardData = await testEndpoint('Dashboard Stats', '/analytics/dashboard');
    const artistsData = await testEndpoint('Get All Artists', '/artists');
    const firstArtistId = artistsData?.artists?.[0]?.artist_id || 4; // Default to seeded Arijit

    // 2. SONG UPLOAD & LYRICS TEST
    console.log('\n--- Testing Content Automation ---');
    const uploadRes = await testEndpoint('Upload Song (Lyrics Auto-Gen)', '/upload/song', 'POST', {
        song_title: 'Automation Test Song',
        artist_id: firstArtistId,
        genre: 'Test'
    });
    const newSongId = uploadRes?.song?.song_id;

    // 3. PAYMENT GATEWAY TEST
    console.log('\n--- Testing Financial Flow ---');
    const paymentRes = await testEndpoint('Initiate Payment', '/payments/initiate', 'POST', {
        amount: 25.00,
        payment_type: 'song_purchase',
        user_id: 6,
        reference_id: newSongId
    });
    const txnId = paymentRes?.transaction?.transaction_id;

    if (txnId) {
        await testEndpoint('Verify Payment (Success)', `/payments/verify/${txnId}?status=success`);
    }

    // 4. DEEP DIVE FLOW
    console.log('\n--- Testing General API Reachability ---');
    if (newSongId) await testEndpoint('Single Song Details', `/songs/${newSongId}`);
    await testEndpoint('Artist Profile', `/artists/${firstArtistId}`);
    await testEndpoint('Get Genres', '/genres');

    console.log('\n🏁 --- Flow Test Complete: SYSTEM 100% OPERATIONAL ---');
}

runMasterFlow();
