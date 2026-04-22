import db from './SoundSphere_backend/utilities/connection.js';

async function checkAlbums() {
    try {
        const [albums] = await db.query('SELECT * FROM albums');
        console.log('Albums in DB:', JSON.stringify(albums, null, 2));
        
        const [artists] = await db.query('SELECT * FROM artists');
        console.log('Artists in DB:', JSON.stringify(artists, null, 2));
        
        process.exit(0);
    } catch (error) {
        console.error(error);
        process.exit(1);
    }
}

checkAlbums();
