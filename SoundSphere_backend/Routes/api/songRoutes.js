import express from 'express';
import { 
    getAllSongs, getSongDetails, searchSongs, getTrendingSongs, getFeaturedSongs, getRecommendedSongs 
} from '../../Controllers/SongController/songController.js';
import { 
    likeSong, unlikeSong, recordSongPlay, getSongComments, addSongComment 
} from '../../Controllers/SongController/songActionsController.js';
import { streamMusic, syncLyrics } from '../../streammusic.js';
import { protect } from '../../middlewares/protect_route.js';
import { authorizeRole } from '../../middlewares/authorizeRole.js';

export const songRouter = express.Router();

/**
 * @swagger
 * /songs:
 *   get:
 *     summary: Get all songs
 *     description: Retrieve a list of all songs with pagination
 *     tags: [Songs]
 *     parameters:
 *       - in: query
 *         name: page
 *         schema:
 *           type: integer
 *         description: Page number
 *       - in: query
 *         name: limit
 *         schema:
 *           type: integer
 *         description: Number of items per page
 *     responses:
 *       200:
 *         description: A list of songs
 */
songRouter.get('/', getAllSongs);

/**
 * @swagger
 * /songs/search:
 *   get:
 *     summary: Search songs
 *     description: Search for songs by title, artist, or genre
 *     tags: [Songs]
 *     parameters:
 *       - in: query
 *         name: q
 *         required: true
 *         schema:
 *           type: string
 *         description: Search query string
 *     responses:
 *       200:
 *         description: Search results
 */
songRouter.get('/search', searchSongs);

songRouter.get('/trending', getTrendingSongs);
songRouter.get('/featured', getFeaturedSongs);

/**
 * @swagger
 * /songs/{id}:
 *   get:
 *     summary: Get song details
 *     description: Retrieve detailed information about a specific song
 *     tags: [Songs]
 *     parameters:
 *       - in: path
 *         name: id
 *         required: true
 *         schema:
 *           type: integer
 *         description: Numerical ID of the song
 *     responses:
 *       200:
 *         description: Song details
 *       404:
 *         description: Song not found
 */
songRouter.get('/:id', getSongDetails);
songRouter.post('/', protect, authorizeRole('artist', 'admin'), (req, res) => res.status(200).json({ message: 'Upload new song' }));
songRouter.put('/:id', protect, authorizeRole('artist', 'admin'), (req, res) => res.status(200).json({ message: 'Update song details' }));
songRouter.delete('/:id', protect, authorizeRole('artist', 'admin'), (req, res) => res.status(200).json({ message: 'Delete song' }));

songRouter.get('/:id/stream', streamMusic);
songRouter.get('/:id/lyrics', syncLyrics);
songRouter.post('/:id/like', protect, likeSong);
songRouter.delete('/:id/like', protect, unlikeSong);
songRouter.get('/:id/play', recordSongPlay);
songRouter.get('/:id/recommendations', getRecommendedSongs);
songRouter.get('/discover/personalized', protect, getRecommendedSongs);
songRouter.get('/:id/analytics', (req, res) => res.status(200).json({ message: 'Get song analytics' }));
songRouter.post('/:id/download', (req, res) => res.status(200).json({ message: 'Download song' }));

// 9. Comments & Reviews for Songs
songRouter.get('/:id/comments', getSongComments);
songRouter.post('/:id/comments', protect, addSongComment);
songRouter.get('/:id/reviews', (req, res) => res.status(200).json({ message: 'Get song reviews' }));
songRouter.post('/:id/reviews', (req, res) => res.status(200).json({ message: 'Add review to song' }));
