import express from 'express';
import { 
    getAllPlaylists, 
    getPlaylistDetails, 
    createPlaylist,
    getMyPlaylists,
    updateUserPlaylist,
    deleteUserPlaylist
} from '../../Controllers/PlaylistController/playlistController.js';
import { 
    addSongToPlaylist, 
    removeSongFromPlaylist, 
    likePlaylist,
    unlikePlaylist,
    incrementPlaylistPlayCount
} from '../../Controllers/PlaylistController/playlistActionsController.js';
import { protect } from '../../middlewares/protect_route.js';
import { uploadPlaylistImage } from '../../file_validation/playlist_file_validation.js';

export const playlistRouter = express.Router();

// 5. Playlist Management
/**
 * @swagger
 * /playlists:
 *   get:
 *     summary: Get all playlists
 *     tags: [Playlists]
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
 *         description: List of playlists
 *   post:
 *     summary: Create new playlist
 *     tags: [Playlists]
 *     requestBody:
 *       required: true
 *       content:
 *         application/json:
 *           schema:
 *             type: object
 *             properties:
 *               name:
 *                 type: string
 *               description:
 *                 type: string
 *     responses:
 *       201:
 *         description: Playlist created
 */
playlistRouter.get('/', getAllPlaylists);
playlistRouter.post('/', protect, uploadPlaylistImage, createPlaylist);
playlistRouter.get('/featured', (req, res) => res.status(200).json({ message: 'Get featured playlists' }));

/**
 * @swagger
 * /playlists/{id}:
 *   get:
 *     summary: Get playlist details
 *     tags: [Playlists]
 *     parameters:
 *       - in: path
 *         name: id
 *         required: true
 *         schema:
 *           type: integer
 *     responses:
 *       200:
 *         description: Playlist details
 *   put:
 *     summary: Update playlist details
 *     tags: [Playlists]
 *     parameters:
 *       - in: path
 *         name: id
 *         required: true
 *         schema:
 *           type: integer
 *     responses:
 *       200:
 *         description: Playlist updated
 *   delete:
 *     summary: Delete playlist
 *     tags: [Playlists]
 *     parameters:
 *       - in: path
 *         name: id
 *         required: true
 *         schema:
 *           type: integer
 *     responses:
 *       200:
 *         description: Playlist deleted
 */
playlistRouter.get('/me', protect, getMyPlaylists);
playlistRouter.get('/:id', getPlaylistDetails);
playlistRouter.put('/:id', protect, uploadPlaylistImage, updateUserPlaylist);
playlistRouter.delete('/:id', protect, deleteUserPlaylist);

/**
 * @swagger
 * /playlists/{id}/songs:
 *   post:
 *     summary: Add song to playlist
 *     tags: [Playlists]
 *     parameters:
 *       - in: path
 *         name: id
 *         required: true
 *         schema:
 *           type: integer
 *     requestBody:
 *       required: true
 *       content:
 *         application/json:
 *           schema:
 *             type: object
 *             properties:
 *               songId:
 *                 type: integer
 *     responses:
 *       201:
 *         description: Song added
 */
playlistRouter.post('/:id/songs', protect, addSongToPlaylist);

/**
 * @swagger
 * /playlists/{id}/songs/{songId}:
 *   delete:
 *     summary: Remove song from playlist
 *     tags: [Playlists]
 *     parameters:
 *       - in: path
 *         name: id
 *         required: true
 *         schema:
 *           type: integer
 *       - in: path
 *         name: songId
 *         required: true
 *         schema:
 *           type: integer
 *     responses:
 *       200:
 *         description: Song removed
 */
playlistRouter.delete('/:id/songs/:songId', protect, removeSongFromPlaylist);

playlistRouter.put('/:id/reorder', protect, (req, res) => res.status(200).json({ message: 'Reorder playlist songs' }));

/**
 * @swagger
 * /playlists/{id}/like:
 *   post:
 *     summary: Like/Follow a playlist
 *     tags: [Playlists]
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
 *     summary: Unlike a playlist
 *     tags: [Playlists]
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
playlistRouter.post('/:id/like', protect, likePlaylist);
playlistRouter.delete('/:id/like', protect, unlikePlaylist);
playlistRouter.post('/:id/follow', protect, likePlaylist);
playlistRouter.delete('/:id/follow', protect, unlikePlaylist);
playlistRouter.post('/:id/play', incrementPlaylistPlayCount);
playlistRouter.post('/:id/cover', protect, (req, res) => res.status(200).json({ message: 'Upload playlist cover' }));
