import db from './SoundSphere_backend/utilities/connection.js';
import fs from 'fs';
import path from 'path';

async function runMigration() {
    try {
        const sqlPath = path.resolve('SoundSphere_backend/migrations/auto_albums.sql');
        const sql = fs.readFileSync(sqlPath, 'utf8');
        
        // Split by semicolon, but handle potential issues with triggers or procedures if they existed
        // In this case, it's just CREATE TABLE statements.
        const statements = sql
            .split(';')
            .map(s => s.trim())
            .filter(s => s.length > 0);

        console.log(`Running ${statements.length} migration statements...`);

        for (const statement of statements) {
            await db.query(statement);
            console.log("Executed: " + statement.substring(0, 50) + "...");
        }

        console.log("Migration completed successfully!");
        process.exit(0);
    } catch (error) {
        console.error("Migration failed:", error);
        process.exit(1);
    }
}

runMigration();
