import { db } from './utils/connection.js';

async function diagnose() {
    try {
        console.log('--- Database Diagnosis ---');
        
        const [usersColumns] = await db.query('SHOW COLUMNS FROM users');
        console.log('Users Columns:', JSON.stringify(usersColumns.map(c => c.Field)));

        const [sessionsColumns] = await db.query('SHOW COLUMNS FROM sessions');
        console.log('Sessions Columns:', JSON.stringify(sessionsColumns.map(c => c.Field)));

        const [admins] = await db.query('SELECT user_id, id, username, role FROM users WHERE role = "admin" LIMIT 1');
        console.log('Admin User:', JSON.stringify(admins));

        process.exit(0);
    } catch (error) {
        console.log('Diagnosis Error:', error.message);
        process.exit(1);
    }
}

diagnose();
