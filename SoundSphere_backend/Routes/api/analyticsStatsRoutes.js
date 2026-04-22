import express from 'express';
import { 
    getDashboardStats, 
    getTopSongs 
} from '../../Controllers/AnalyticsController/analyticsController.js';

export const analyticsStatsRouter = express.Router();

// 13. Analytics & Stats
/**
 * @swagger
 * /analytics/dashboard:
 *   get:
 *     summary: Get dashboard statistics
 *     tags: [Analytics]
 *     responses:
 *       200:
 *         description: Global stats (users, songs, plays)
 */
analyticsStatsRouter.get('/dashboard', getDashboardStats);

analyticsStatsRouter.get('/songs/:id', (req, res) => res.status(200).json({ message: 'Get song analytics' }));
analyticsStatsRouter.get('/albums/:id', (req, res) => res.status(200).json({ message: 'Get album analytics' }));
analyticsStatsRouter.get('/listening-history', (req, res) => res.status(200).json({ message: 'Get listening stats' }));

/**
 * @swagger
 * /analytics/top-songs:
 *   get:
 *     summary: Get top played songs
 *     tags: [Analytics]
 *     parameters:
 *       - in: query
 *         name: limit
 *         schema:
 *           type: integer
 *     responses:
 *       200:
 *         description: List of top songs
 */
analyticsStatsRouter.get('/top-songs', getTopSongs);
analyticsStatsRouter.get('/top-artists', (req, res) => res.status(200).json({ message: 'Get users top artists' }));
