import multer from 'multer';
import path from 'path';
import fs from 'fs';


const storage = multer.diskStorage({
    destination: (req, file, cb) => {
        if (file.fieldname === 'profileImage') {
            cb(null, 'images/artist_profile_image/');
        } else if (file.fieldname === 'coverImage') {
            cb(null, 'images/artist_cover_image/');
        } else {
            cb(new Error('Invalid file field'), null);
        }
    },

    filename: (req, file, cb) => {
        const ext = path.extname(file.originalname);
        const uniqueSuffix = Date.now() + '-' + Math.round(Math.random() * 1E9) + ext;
        cb(null, uniqueSuffix);
    }
});


const fileFilter = (req,file,cb) => {
    const ext = path.extname(file.originalname).toLowerCase();

    if(file.fieldname === 'profileImage'){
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

    if(file.fieldname === 'coverImage'){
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

export const uploadArtistAssets = multer({
    storage,
    fileFilter,
    limits: {
        fileSize: 10 * 1024 * 1024 // global max (10MB)
    }
}).fields([
    { name: 'profileImage', maxCount: 1 },
    { name: 'coverImage', maxCount: 1 }
]);
