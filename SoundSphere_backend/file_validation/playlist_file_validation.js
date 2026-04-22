import multer from  'multer';
import path from 'path';

const storage = multer.diskStorage({
    destination: (req, file, cb) => {
        cb(null, 'images/playlist_cover_image/');
    },
    filename: (req, file, cb) => {
        const ext = path.extname(file.originalname);
        const uniqueSuffix = Date.now() + '-' + Math.round(Math.random() * 1E9) + ext;
        cb(null, uniqueSuffix);
    }
});

const fileFilter = (req,file,cb) => {
    const ext = path.extname(file.originalname).toLowerCase();

    if(file.fieldname === 'playlistImage'){
        const allowedMime = [
            'image/jpeg',
            'image/jpg',
            'image/png',
            'image/webp'
        ];
        const allowedExt = ['.jpg', '.jpeg', '.png', '.webp'];

        if(!allowedExt.includes(ext)){
            return cb(new Error('Only JPG, PNG, WEBP allowed'), false);
        }

        if(!allowedMime.includes(file.mimetype)){
            return cb(new Error('Invalid image file'), false);
        }
    }

    cb(null, true);
}

export const uploadPlaylistImage = multer({
    storage,
    fileFilter,
    limits: {
        fileSize: 10 * 1024 * 1024 // global max (10MB)
    }
}).fields([
    { name: 'playlistImage', maxCount: 1 }
]);