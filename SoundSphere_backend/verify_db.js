import { db } from './utils/connection.js';
import fs from 'fs';

async function verify() {
    try {
        const [tables] = await db.query('SHOW TABLES');
        const list = tables.map(t => Object.values(t)[0]);
        fs.writeFileSync('db_tables.txt', list.join('\n'));
        console.log('Tables written to db_tables.txt');
        process.exit(0);
    } catch (e) {
        fs.writeFileSync('db_tables.txt', 'ERROR: ' + e.message);
        process.exit(1);
    }
}
verify();
