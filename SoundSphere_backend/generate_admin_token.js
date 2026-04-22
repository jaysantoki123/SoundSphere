import jwt from 'jsonwebtoken';
import { db } from './utils/connection.js';
import 'dotenv/config';
import crypto from 'crypto';

async function generate() {
    console.log('--- SoundSphere Admin Token Generator ---');
    
    try {
        // 1. Find an admin user
        const [users] = await db.query('SELECT * FROM users WHERE role = "admin" LIMIT 1');
        
        let adminUser;
        if (users.length === 0) {
            console.log('No admin user found. Creating a temporary admin...');
            const [result] = await db.query(
                'INSERT INTO users (username, email, password_hash, full_name, role) VALUES (?, ?, ?, ?, ?)',
                ['test_admin', 'admin@soundsphere.com', '$2b$10$temporary_hash', 'Test Admin', 'admin']
            );
            adminUser = { user_id: result.insertId, email: 'admin@soundsphere.com', role: 'admin' };
            console.log(`✅ Created admin with ID: ${adminUser.user_id}`);
        } else {
            adminUser = users[0];
            const userId = adminUser.user_id || adminUser.id;
            console.log(`✅ Found existing admin: ${adminUser.username} (ID: ${userId})`);
        }

        const userId = adminUser.user_id || adminUser.id;

        // 2. Create a test session (Matching schema: user_sessions with session_id)
        const [sessionResult] = await db.query(
            'INSERT INTO user_sessions (user_id, session_token, expires_at, is_active) VALUES (?, ?, DATE_ADD(NOW(), INTERVAL 1 HOUR), ?)',
            [userId, crypto.randomBytes(32).toString('hex'), true]
        );
        const sessionId = sessionResult.insertId;
        console.log(`✅ Created test session ID: ${sessionId}`);

        // 3. Generate token
        const token = jwt.sign(
            {
                id: userId,
                email: adminUser.email,
                role: 'admin',
                sessionId: sessionId
            },
            process.env.JWT_SECRET,
            { expiresIn: '1h' }
        );

        console.log('\nTOKEN GENERATED SUCCESSFULLY:\n');
        console.log(token);
        console.log('\n--- COMMAND TO RUN TEST ---');
        console.log(`node admin_api_test.js ${token}`);

        process.exit(0);
    } catch (error) {
        console.error('\n❌ ERROR:', error.message);
        process.exit(1);
    }
}

generate();
