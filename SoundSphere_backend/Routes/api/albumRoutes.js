import express from 'express';
import { 
    getAllAlbums, 
    getAlbumDetails, 
  
} from '../../Controllers/AlbumController/albumController.js';
import { getAutoAlbumByArtist } from '../../Controllers/AutoAlbumController/autoAlbumController.js';
import { 
    likeAlbum, 
    unlikeAlbum,
    getLikedAlbums
} from '../../Controllers/AlbumController/albumActionsController.js';
import { protect, optionalProtect } from '../../middlewares/protect_route.js';
import { authorizeRole } from '../../middlewares/authorizeRole.js';

export const albumRouter = express.Router();

// 4. Album Management
/**
 * @swagger
 * /albums:
 *   get:
 *     summary: Get all albums
 *     tags: [Albums]
 *     parameters:
 *       - in: query
 *         name: page
 *         schema:
 *           type: integer
 *       - in: query
 *         name: limit
 *         schema:
 *           type: integer
 *     responses:
 *       200:
 *         description: List of albums
 */
albumRouter.get('/', optionalProtect, getAllAlbums);
albumRouter.post('/', protect, authorizeRole('artist', 'admin'), (req, res) => res.status(200).json({ message: 'Create new album' }));

// Auto Album (public - get auto album by artist ID)
albumRouter.get('/auto/:artistId', getAutoAlbumByArtist);

/**
 * @swagger
 * /albums/{id}:
 *   get:
 *     summary: Get album details
 *     tags: [Albums]
 *     parameters:
 *       - in: path
 *         name: id
 *         required: true
 *         schema:
 *           type: integer
 *     responses:
 *       200:
 *         description: Album details
 *       404:
 *         description: Album not found
 */
albumRouter.get('/:id', getAlbumDetails);
albumRouter.put('/:id', protect, authorizeRole('artist', 'admin'), (req, res) => res.status(200).json({ message: 'Update album details' }));
albumRouter.delete('/:id', protect, authorizeRole('artist', 'admin'), (req, res) => res.status(200).json({ message: 'Delete album' }));

/**
 * @swagger
 * /albums/{id}/songs:
 *   get:
 *     summary: Get songs in album
 *     tags: [Albums]
 *     parameters:
 *       - in: path
 *         name: id
 *         required: true
 *         schema:
 *           type: integer
 *     responses:
 *       200:
 *         description: List of songs
 */
// albumRouter.get('/:id/songs', getAlbumSongs);

/**
 * @swagger
 * /albums/{id}/like:
 *   post:
 *     summary: Like an album
 *     tags: [Albums]
 *     parameters:
 *       - in: path
 *         name: id
 *         required: true
 *         schema:
 *           type: integer
 *     responses:
 *       201:
 *         description: Liked successfully
 *   delete:
 *     summary: Unlike an album
 *     tags: [Albums]
 *     parameters:
 *       - in: path
 *         name: id
 *         required: true
 *         schema:
 *           type: integer
 *     responses:
 *       200:
 *         description: Unliked successfully
 */
albumRouter.post('/:id/like', protect, likeAlbum);
albumRouter.delete('/:id/like', protect, unlikeAlbum);

albumRouter.post('/:id/cover', protect, authorizeRole('artist', 'admin'), (req, res) => res.status(200).json({ message: 'Upload album cover' }));
