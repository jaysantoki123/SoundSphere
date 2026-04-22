import db from './utilities/connection.js';

async function seedFollows() {
    console.log('🌱 --- SoundSphere Dummy Follows Seeding Started --- 🌱\n');
    
    try {
        console.log('Cleaning up old dummy follows...');
        // We delete follows where the follower or following is one of our dummy users
        await db.query("DELETE FROM user_follows WHERE follower_id BETWEEN 3 AND 12");
        console.log('✅ Cleanup complete.\n');

        console.log('Creating 10 dummy follow records...');
        const follows = [
            [3, 4, 'user'],
            [4, 5, 'user'],
            [5, 6, 'user'],
            [6, 7, 'user'],
            [7, 8, 'user'],
            [8, 9, 'user'],
            [9, 10, 'user'],
            [10, 11, 'user'],
            [11, 12, 'user'],
            [12, 3, 'user']
        ];
        
        for (const f of follows) {
             await db.query(
                 "INSERT INTO user_follows (follower_id, following_id, following_type) VALUES (?, ?, ?)",
                 f
             );
        }
        console.log(`✅ Created 10 dummy follows.`);
        console.log('\n🏆 --- Seeding Successfully Completed! --- 🏆');
        
        process.exit(0);

    } catch (error) {
        console.error('\n❌ SEEDING FAILED!');
        console.error('Error Details:', error.message);
        process.exit(1);
    }
}

seedFollows();
