import db from './utilities/connection.js';

async function seedUsers() {
    console.log('🌱 --- SoundSphere Dummy User Seeding Started --- 🌱\n');
    
    try {
        console.log('Cleaning up old dummy users...');
        await db.query("DELETE FROM users WHERE name LIKE 'dummy_%'");
        console.log('✅ Cleanup complete.\n');

        console.log('Creating 10 dummy users...');
        const users = [
            ['dummy_user1', 'user1@example.com', 'hash123', 'Alice Johnson', 'listener', 'free'],
            ['dummy_user2', 'user2@example.com', 'hash123', 'Bob Smith', 'listener', 'premium'],
            ['dummy_user3', 'user3@example.com', 'hash123', 'Charlie Brown', 'artist', 'pro'],
            ['dummy_user4', 'user4@example.com', 'hash123', 'Diana Prince', 'listener', 'free'],
            ['dummy_user5', 'user5@example.com', 'hash123', 'Evan Wright', 'listener', 'premium'],
            ['dummy_user6', 'user6@example.com', 'hash123', 'Fiona Glenanne', 'artist', 'free'],
            ['dummy_user7', 'user7@example.com', 'hash123', 'George Costanza', 'listener', 'pro'],
            ['dummy_user8', 'user8@example.com', 'hash123', 'Hannah Montana', 'artist', 'premium'],
            ['dummy_user9', 'user9@example.com', 'hash123', 'Ian Malcolm', 'listener', 'free'],
            ['dummy_user10', 'user10@example.com', 'hash123', 'Jane Doe', 'admin', 'pro']
        ];
        
        for (const u of users) {
             await db.query(
                 "INSERT INTO users (name, email, password_hash, full_name, role, subscription_plan) VALUES (?, ?, ?, ?, ?, ?)",
                 u
             );
        }
        console.log(`✅ Created 10 dummy users.`);
        console.log('\n🏆 --- Seeding Successfully Completed! --- 🏆');
        
        process.exit(0);

    } catch (error) {
        console.error('\n❌ SEEDING FAILED!');
        console.error('Error Details:', error.message);
        process.exit(1);
    }
}

seedUsers();
