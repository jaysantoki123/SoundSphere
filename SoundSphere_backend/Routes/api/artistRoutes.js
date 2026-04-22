import express from 'express';
import { getAllArtists, getArtistProfile, getArtistSongs, getArtistAlbums } from '../../Controllers/ArtistController/artistController.js';
import { getArtistFollowers, getArtistAnalytics, getArtistEarnings, getMyDashboard, getMyEarnings } from '../../Controllers/ArtistController/artistActionsController.js';
import { protect } from '../../middlewares/protect_route.js';
import { authorizeRole } from '../../middlewares/authorizeRole.js';
import { uploadPlaylistImage } from '../../file_validation/playlist_file_validation.js';
import { uploadAlbumAssets } from '../../file_validation/album_file_validation.js';
import { getArtistPlaylists, getArtistPlaylistById, createArtistPlaylist, updateArtistPlaylist, deleteArtistPlaylist} from '../../Controllers/ArtistController/artistPlaylistController.js';
import { getArtistAlbumById, createArtistAlbum, updateArtistAlbum, deleteArtistAlbum} from '../../Controllers/ArtistController/artistAlbumController.js';
import { addSong, getArtistSongById, updateSong, deleteSong } from '../../Controllers/ArtistController/artistSongController.js';
import { uploadSongAssets } from '../../file_validation/song_file_validation.js';
import { generateAutoAlbum, getMyAutoAlbum } from '../../Controllers/AutoAlbumController/autoAlbumController.js';
export const artistRouter = express.Router();

// 6. Artist Management
/**
 * @swagger
 * /artists:
 *   get:
 *     summary: Get all artists
 *     tags: [Artists]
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
 *         description: List of artists
 */
artistRouter.get('/', getAllArtists);

// --- Secure Dashboard & Earnings for logged-in artist ---
artistRouter.get('/my-dashboard', protect, authorizeRole('artist'), getMyDashboard);
artistRouter.get('/my-earnings', protect, authorizeRole('artist'), getMyEarnings);

// --- Artist Playlists (Secured for logged-in user) ---
artistRouter.get('/my-playlists', protect, authorizeRole('artist'), getArtistPlaylists);
artistRouter.post('/my-playlists', protect, authorizeRole('artist'), uploadPlaylistImage, createArtistPlaylist);
artistRouter.get('/my-playlists/:id', protect, authorizeRole('artist'), getArtistPlaylistById);
artistRouter.put('/my-playlists/:id', protect, authorizeRole('artist'), uploadPlaylistImage, updateArtistPlaylist);
artistRouter.delete('/my-playlists/:id', protect, authorizeRole('artist'), deleteArtistPlaylist);


// --- Auto Album (generated from most-played songs) ---
artistRouter.get('/my-auto-album', protect, authorizeRole('artist'), getMyAutoAlbum);
artistRouter.post('/my-auto-album/generate', protect, authorizeRole('artist'), generateAutoAlbum);

artistRouter.get('/my-albums' , protect , authorizeRole('artist') , getArtistAlbums);
artistRouter.post('/my-albums' , protect , authorizeRole('artist') , uploadAlbumAssets , createArtistAlbum);
artistRouter.get('/my-albums/:id' , protect , authorizeRole('artist') , getArtistAlbumById);
artistRouter.put('/my-albums/:id' , protect , authorizeRole('artist') , uploadAlbumAssets , updateArtistAlbum);
artistRouter.delete('/my-albums/:id' , protect , authorizeRole('artist') , deleteArtistAlbum);


artistRouter.get('/my-songs' , protect , authorizeRole('artist') , getArtistSongs);
artistRouter.post('/songs' , protect , authorizeRole('artist') , uploadSongAssets , addSong);
artistRouter.get('/songs/:id' , protect , authorizeRole('artist') , getArtistSongById);
artistRouter.put('/songs/:id' , protect , authorizeRole('artist') , uploadSongAssets , updateSong);
artistRouter.delete('/songs/:id' , protect , authorizeRole('artist') , deleteSong);
/**
 * @swagger
 * /artists/{id}:
 *   get:
 *     summary: Get artist profile
 *     tags: [Artists]
 *     parameters:
 *       - in: path
 *         name: id
 *         required: true
 *         schema:
 *           type: integer
 *     responses:
 *       200:
 *         description: Artist profile details
 *       404:
 *         description: Artist not found
 */
artistRouter.get('/:id', getArtistProfile);
artistRouter.put('/:id', (req, res) => res.status(200).json({ message: 'Update artist profile' }));

/**
 * @swagger
 * /artists/{id}/songs:
 *   get:
 *     summary: Get artist songs
 *     tags: [Artists]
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
artistRouter.get('/:id/songs', getArtistSongs);

/**
 * @swagger
 * /artists/{id}/albums:
 *   get:
 *     summary: Get artist albums
 *     tags: [Artists]
 *     parameters:
 *       - in: path
 *         name: id
 *         required: true
 *         schema:
 *           type: integer
 *     responses:
 *       200:
 *         description: List of albums
 */
artistRouter.get('/:id/albums', getArtistAlbums);

/**
 * @swagger
 * /artists/{id}/followers:
 *   get:
 *     summary: Get artist followers
 *     tags: [Artists]
 *     parameters:
 *       - in: path
 *         name: id
 *         required: true
 *         schema:
 *           type: integer
 *     responses:
 *       200:
 *         description: List of followers
 */
artistRouter.get('/:id/followers', getArtistFollowers);

artistRouter.post('/:id/follow', (req, res) => res.status(200).json({ message: 'Follow an artist' }));
artistRouter.delete('/:id/follow', (req, res) => res.status(200).json({ message: 'Unfollow an artist' }));

/**
 * @swagger
 * /artists/{id}/analytics:
 *   get:
 *     summary: Get artist analytics
 *     tags: [Artists]
 *     security:
 *       - bearerAuth: []
 *     parameters:
 *       - in: path
 *         name: id
 *         required: true
 *         schema:
 *           type: integer
 *     responses:
 *       200:
 *         description: Analytics data
 */
artistRouter.get('/:id/analytics', protect, authorizeRole('artist', 'admin'), getArtistAnalytics);

/**
 * @swagger
 * /artists/{id}/earnings:
 *   get:
 *     summary: Get artist earnings
 *     tags: [Artists]
 *     security:
 *       - bearerAuth: []
 *     parameters:
 *       - in: path
 *         name: id
 *         required: true
 *         schema:
 *           type: integer
 *     responses:
 *       200:
 *         description: Earnings data
 */
artistRouter.get('/:id/earnings', protect, authorizeRole('artist', 'admin'), getArtistEarnings);
artistRouter.post('/:id/withdraw', protect, authorizeRole('artist', 'admin'), (req, res) => res.status(200).json({ message: 'Request withdrawal' }));

artistRouter.post('/:id/avatar', (req, res) => res.status(200).json({ message: 'Upload artist profile image' }));
artistRouter.post('/:id/cover', (req, res) => res.status(200).json({ message: 'Upload artist cover image' }));
