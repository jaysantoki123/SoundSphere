import fs from 'fs/promises';
import path from 'path';

const BASE_URL = 'http://localhost:5000/api';
const LYRICS_DIR = path.join(process.cwd(), 'lyrics');

async function testLyricsAutomation() {
    console.log('🧪 --- SoundSphere Lyrics Filesystem Automation Test --- 🧪\n');

    const testTitle = `Lyrics Automation Test ${Date.now()}`;
    const expectedSlug = testTitle.toLowerCase().replace(/ /g, '-');
    const expectedFile = `${expectedSlug}.lrc`;
    const fullPath = path.join(LYRICS_DIR, expectedFile);

    try {
        // 1. Trigger the upload via API
        console.log(`[1/4] Uploading song: "${testTitle}"...`);
        const response = await fetch(`${BASE_URL}/upload/song`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                song_title: testTitle,
                artist_id: 4, // Arijit Singh from seeds
                genre: 'Test'
            })
        });

        const data = await response.json();
        if (!response.ok) throw new Error(`Upload failed: ${data.message}`);
        console.log(`✅ API Response: "${data.song.lyrics_file}" generated.`);

        // 2. Verify Filesystem Existence
        console.log(`[2/4] Checking filesystem for: ${expectedFile}...`);
        try {
            await fs.access(fullPath);
            console.log('✅ File EXISTS in lyrics/ folder.');
        } catch {
            throw new Error(`CRITICAL: File ${expectedFile} was NOT found on disk!`);
        }

        // 3. Verify File Content
        console.log('[3/4] Verifying .lrc content integrity...');
        const content = await fs.readFile(fullPath, 'utf-8');
        if (content.includes(`[ti:${testTitle}]`) && content.includes('[00:00.00]')) {
            console.log('✅ Content Verified: Correct tags and timestamp found.');
        } else {
            throw new Error('File content is invalid or corrupted!');
        }

        // 4. Cleanup
        console.log('[4/4] Cleaning up test file...');
        await fs.unlink(fullPath);
        console.log('✅ Cleanup successful.');

        console.log('\n🏆 --- FILESYSTEM AUTOMATION TEST PASSED! --- 🏆');
        process.exit(0);

    } catch (error) {
        console.error('\n❌ TEST FAILED!');
        console.error('Error Details:', error.message);
        process.exit(1);
    }
}

testLyricsAutomation();
