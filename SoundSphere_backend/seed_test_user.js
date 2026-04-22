import { db } from './utils/connection.js';
import bcrypt from 'bcrypt';

async function seedTestUser() {
    try {
        const password = 'Password@123';
        const hash = await bcrypt.hash(password, 12);
        const email = 'test@example.com';
        const name = 'Test User';

        // Check if exists
        const [existing] = await db.query('SELECT * FROM users WHERE email = ?', [email]);
        if (existing.length > 0) {
            await db.query('UPDATE users SET password_hash = ?, is_verified = 1, is_active = 1 WHERE email = ?', [hash, email]);
            console.log('Test user updated.');
        } else {
            await db.query(
                'INSERT INTO users (name, email, password_hash, role, subscription_plan, is_verified, is_active) VALUES (?, ?, ?, "listener", "premium", 1, 1)',
                [name, email, hash]
            );
            console.log('Test user created.');
        }
        process.exit(0);
    } catch (err) {
        console.error(err);
        process.exit(1);
    }
}

seedTestUser();
