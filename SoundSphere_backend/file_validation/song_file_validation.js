import multer from 'multer';
import path from 'path';
import fs from 'fs';

// ensure folders exist (because otherwise multer will cry)
const createFolder = (folderPath) => {
    if (!fs.existsSync(folderPath)) {
        fs.mkdirSync(folderPath, { recursive: true });
    }
};

createFolder('storage/audio');
createFolder('storage/lyrics');
createFolder('images/song_covers');

// STORAGE CONFIG
const storage = multer.diskStorage({
    destination: (req, file, cb) => {
        if (file.fieldname === 'audio') {
            cb(null, 'storage/audio_file/');
        } else if (file.fieldname === 'lyrics') {
            cb(null, 'storage/lyrics_file/');
        } else if (file.fieldname === 'cover') {
            cb(null, 'images/song_covers/');
        } else {
            cb(new Error('Invalid file field'), null);
        }
    },

    filename: (req, file, cb) => {
        const ext = path.extname(file.originalname);
        const uniqueName = Date.now() + '-' + Math.round(Math.random() * 1e9) + ext;
        cb(null, uniqueName);
    }
});


const fileFilter = (req, file, cb) => {
    const ext = path.extname(file.originalname).toLowerCase();

    if (file.fieldname === 'audio') {
        const allowedMime = [
            'audio/mpeg',
            'audio/mp3',
            'audio/wav',
            'application/octet-stream'
        ];
        const allowedExt = ['.mp3', '.wav'];

        if (!allowedExt.includes(ext)) {
            return cb(new Error('Only MP3 or WAV allowed'), false);
        }

        if (!allowedMime.includes(file.mimetype)) {
            return cb(new Error('Invalid audio file'), false);
        }
    }
    if (file.fieldname === 'lyrics') {
        const allowedMime = [
            'text/plain',
            'application/octet-stream'
        ];
        const allowedExt = ['.txt', '.lrc'];

        if (!allowedExt.includes(ext)) {
            return cb(new Error('Only TXT or LRC allowed'), false);
        }

        if (!allowedMime.includes(file.mimetype)) {
            return cb(new Error('Invalid lyrics file'), false);
        }
    }

    if (file.fieldname === 'cover') {
        const allowedMime = [
            'image/jpeg',
            'image/jpg',
            'image/png',
            'image/webp'
        ];
        const allowedExt = ['.jpg', '.jpeg', '.png', '.webp'];

        if (!allowedExt.includes(ext)) {
            return cb(new Error('Only JPG, PNG, WEBP allowed'), false);
        }

        if (!allowedMime.includes(file.mimetype)) {
            return cb(new Error('Invalid image file'), false);
        }
    }

    cb(null, true);
};


export const uploadSongAssets = multer({
    storage,
    fileFilter,
    limits: {
        fileSize: 10 * 1024 * 1024 // global max (10MB)
    }
}).fields([
    { name: 'audio', maxCount: 1 },
    { name: 'lyrics', maxCount: 1 },
    { name: 'cover', maxCount: 1 }
]);