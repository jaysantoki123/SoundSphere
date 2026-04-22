import express from 'express';
import { uploadSong, uploadAvatar, getUploadProgress } from '../../Controllers/UploadController/uploadController.js';
import { upload as avatarUpload } from '../../file_validation/register_picture.js';
import { protect } from '../../middlewares/protect_route.js';
import { authorizeRole } from '../../middlewares/authorizeRole.js';

export const uploadRouter = express.Router();

// 14. File Upload
/**
 * @swagger
 * /upload/song:
 *   post:
 *     summary: Upload a new song
 *     description: Upload audio file and automatically generate lyrics file (.lrc)
 *     tags: [Upload]
 *     security:
 *       - bearerAuth: []
 *     requestBody:
 *       required: true
 *       content:
 *         application/json:
 *           schema:
 *             type: object
 *             properties:
 *               song_title:
 *                 type: string
 *               artist_id:
 *                 type: integer
 *               album_id:
 *                 type: integer
 *               genre:
 *                 type: string
 *     responses:
 *       201:
 *         description: Song uploaded and lyrics generated
 */
uploadRouter.post('/song', protect, authorizeRole('artist', 'admin'), uploadSong);

uploadRouter.post('/cover', (req, res) => res.status(200).json({ message: 'Upload cover image' }));
uploadRouter.post('/avatar', protect, avatarUpload.single('profileImage'), uploadAvatar);

/**
 * @swagger
 * /upload/progress/{uploadId}:
 *   get:
 *     summary: Get upload progress
 *     tags: [Upload]
 *     parameters:
 *       - in: path
 *         name: uploadId
 *         required: true
 *         schema:
 *           type: string
 *     responses:
 *       200:
 *         description: Current progress status
 */
uploadRouter.get('/progress/:uploadId', getUploadProgress);
uploadRouter.delete('/cancel/:uploadId', (req, res) => res.status(200).json({ message: 'Cancel upload' }));
