import express from 'express';
import { 
    getAllGenres, 
    getGenreDetails, 
    getSongsByGenre 
} from '../../Controllers/GenreCategoryController/genreCategoryController.js';

export const genreCategoryRouter = express.Router();

// 8. Genre & Category
/**
 * @swagger
 * /genres:
 *   get:
 *     summary: Get all genres
 *     tags: [Genres]
 *     responses:
 *       200:
 *         description: List of genres
 */
genreCategoryRouter.get('/genres', getAllGenres);

/**
 * @swagger
 * /genres/{id}:
 *   get:
 *     summary: Get genre details
 *     tags: [Genres]
 *     parameters:
 *       - in: path
 *         name: id
 *         required: true
 *         schema:
 *           type: integer
 *     responses:
 *       200:
 *         description: Genre details
 */
genreCategoryRouter.get('/genres/:id', getGenreDetails);

/**
 * @swagger
 * /genres/{id}/songs:
 *   get:
 *     summary: Get songs by genre
 *     tags: [Genres]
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
genreCategoryRouter.get('/genres/:id/songs', getSongsByGenre);

genreCategoryRouter.get('/genres/:id/albums', (req, res) => res.status(200).json({ message: 'Get albums by genre' }));
genreCategoryRouter.get('/genres/:id/artists', (req, res) => res.status(200).json({ message: 'Get artists by genre' }));

genreCategoryRouter.get('/categories', (req, res) => res.status(200).json({ message: 'Get all categories' }));
