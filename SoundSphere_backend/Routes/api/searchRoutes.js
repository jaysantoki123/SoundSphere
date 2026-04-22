import express from 'express';
import { 
    globalSearch, 
    getSearchSuggestions, 
    getNewReleases 
} from '../../Controllers/SearchController/searchController.js';

export const searchRouter = express.Router();

// 7. Search & Discovery
/**
 * @swagger
 * /search:
 *   get:
 *     summary: Global search
 *     tags: [Search]
 *     parameters:
 *       - in: query
 *         name: q
 *         required: true
 *         schema:
 *           type: string
 *     responses:
 *       200:
 *         description: Search results (songs, albums, artists)
 */
searchRouter.get('/', globalSearch);

searchRouter.get('/songs', (req, res) => res.status(200).json({ message: 'Search songs only' }));
searchRouter.get('/albums', (req, res) => res.status(200).json({ message: 'Search albums only' }));
searchRouter.get('/artists', (req, res) => res.status(200).json({ message: 'Search artists only' }));
searchRouter.get('/playlists', (req, res) => res.status(200).json({ message: 'Search playlists only' }));

/**
 * @swagger
 * /search/suggestions:
 *   get:
 *     summary: Get search suggestions
 *     tags: [Search]
 *     parameters:
 *       - in: query
 *         name: q
 *         required: true
 *         schema:
 *           type: string
 *     responses:
 *       200:
 *         description: List of suggestions
 */
searchRouter.get('/suggestions', getSearchSuggestions);

searchRouter.get('/recommended', (req, res) => res.status(200).json({ message: 'Get personalized recommendations' }));

/**
 * @swagger
 * /search/new-releases:
 *   get:
 *     summary: Get new releases
 *     tags: [Search]
 *     responses:
 *       200:
 *         description: List of new albums
 */
searchRouter.get('/new-releases', getNewReleases);

searchRouter.get('/trending', (req, res) => res.status(200).json({ message: 'Get trending content' }));
