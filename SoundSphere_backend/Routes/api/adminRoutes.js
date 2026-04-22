import express from 'express';
import { protect } from '../../middlewares/protect_route.js';
import { authorizeRole } from '../../middlewares/authorizeRole.js';
import { uploadSongAssets } from '../../file_validation/song_file_validation.js';
import { uploadArtistAssets } from '../../file_validation/artist_file_validation.js';
import { uploadPlaylistImage } from '../../file_validation/playlist_file_validation.js';
import { uploadAlbumAssets } from '../../file_validation/album_file_validation.js';

// Controllers
import { getAllUsers, getUserById, createUser, updateUser, deleteUser } from '../../Controllers/AdminController/adminUserController.js';
import { getAllArtists, getArtistById, createArtist, updateArtist, deleteArtist } from '../../Controllers/AdminController/adminArtistController.js';
import { getAllSongs, getSongById, createSong, updateSong, deleteSong } from '../../Controllers/AdminController/adminSongController.js';
import { getAllAlbums, getAlbumById, createAlbum, updateAlbum, deleteAlbum } from '../../Controllers/AdminController/adminAlbumController.js';
import { getAllGenres, getGenreById, createGenre, updateGenre, deleteGenre } from '../../Controllers/AdminController/adminGenreController.js';
import { getAllPlaylists, getPlaylistById, createPlaylist, updatePlaylist, deletePlaylist } from '../../Controllers/AdminController/adminPlaylistController.js';
import { getAllReports, getReportById, updateReport, deleteReport } from '../../Controllers/AdminController/adminReportController.js';
import { getAllSubscriptions, getSubscriptionById, updateSubscription, deleteSubscription, getAllPayments, getPaymentById } from '../../Controllers/AdminController/adminSubscriptionPaymentController.js';
import { getAllSettings, getSettingByKey, updateSettings, createSetting, deleteSetting, getAnalyticsOverview } from '../../Controllers/AdminController/adminSettingsController.js';
import { getAllComments, deleteComment, updateCommentStatus, getAllReviews, deleteReview, updateReviewStatus } from '../../Controllers/AdminController/adminCommentReviewController.js';
import { getAllEarnings, updateEarnings, getAllWithdrawals, updateWithdrawalStatus } from '../../Controllers/AdminController/adminFinanceController.js';
import { getAllNotifications, createNotification, deleteNotification } from '../../Controllers/AdminController/adminNotificationController.js';
import { getAllLikes, deleteLike, getAllFollows, deleteFollow, getGlobalPlayHistory, getActivityLogs } from '../../Controllers/AdminController/adminInteractionController.js';

export const adminRouter = express.Router();

// All admin routes require authentication + admin role
adminRouter.use(protect);
// adminRouter.use(authorizeRole('admin'));

// ============================================
// USERS
// ============================================

/**
 * @swagger
 * /api/admin/users:
 *   get:
 *     summary: Get all users (paginated, searchable)
 *     tags: [Admin - Users]
 *     security:
 *       - bearerAuth: []
 *     parameters:
 *       - in: query
 *         name: page
 *         schema: { type: integer, default: 1 }
 *       - in: query
 *         name: limit
 *         schema: { type: integer, default: 10 }
 *       - in: query
 *         name: search
 *         schema: { type: string }
 *     responses:
 *       200:
 *         description: Paginated list of users
 *   post:
 *     summary: Create a new user
 *     tags: [Admin - Users]
 *     security:
 *       - bearerAuth: []
 */
adminRouter.get('/users', getAllUsers);
adminRouter.post('/users', createUser);
adminRouter.get('/users/:id', getUserById);
adminRouter.put('/users/:id', updateUser);
adminRouter.delete('/users/:id', deleteUser);

// ============================================
// ARTISTS
// ============================================

/**
 * @swagger
 * /api/admin/artists:
 *   get:
 *     summary: Get all artists
 *     tags: [Admin - Artists]
 *     security:
 *       - bearerAuth: []
 */
adminRouter.get('/artists', getAllArtists);
adminRouter.post('/artists', uploadArtistAssets, createArtist);
adminRouter.get('/artists/:id', getArtistById);
adminRouter.put('/artists/:id', uploadArtistAssets, updateArtist);
adminRouter.delete('/artists/:id', deleteArtist);

// ============================================
// SONGS
// ============================================

/**
 * @swagger
 * /api/admin/songs:
 *   get:
 *     summary: Get all songs
 *     tags: [Admin - Songs]
 *     security:
 *       - bearerAuth: []
 */
adminRouter.get('/songs', getAllSongs);
adminRouter.post('/songs', uploadSongAssets, createSong);
adminRouter.get('/songs/:id', getSongById);
adminRouter.put('/songs/:id', uploadSongAssets, updateSong);
adminRouter.delete('/songs/:id', deleteSong);

// ============================================
// ALBUMS
// ============================================

/**
 * @swagger
 * /api/admin/albums:
 *   get:
 *     summary: Get all albums
 *     tags: [Admin - Albums]
 *     security:
 *       - bearerAuth: []
 */
adminRouter.get('/albums', getAllAlbums);
adminRouter.post('/albums', uploadAlbumAssets , createAlbum);
adminRouter.get('/albums/:id', getAlbumById);
adminRouter.put('/albums/:id', uploadAlbumAssets,  updateAlbum);
adminRouter.delete('/albums/:id', deleteAlbum);

// ============================================
// GENRES
// ============================================

/**
 * @swagger
 * /api/admin/genres:
 *   get:
 *     summary: Get all genres
 *     tags: [Admin - Genres]
 *     security:
 *       - bearerAuth: []
 */
adminRouter.get('/genres', getAllGenres);
adminRouter.post('/genres', createGenre);
adminRouter.get('/genres/:id', getGenreById);
adminRouter.put('/genres/:id', updateGenre);
adminRouter.delete('/genres/:id', deleteGenre);

// ============================================
// PLAYLISTS
// ============================================

/**
 * @swagger
 * /api/admin/playlists:
 *   get:
 *     summary: Get all playlists
 *     tags: [Admin - Playlists]
 *     security:
 *       - bearerAuth: []
 */
adminRouter.get('/playlists', protect, getAllPlaylists);
adminRouter.post('/playlists', protect, uploadPlaylistImage, createPlaylist);
adminRouter.get('/playlists/:id', protect, getPlaylistById);
adminRouter.put('/playlists/:id', protect, uploadPlaylistImage, updatePlaylist);
adminRouter.delete('/playlists/:id', protect, deletePlaylist);

// ============================================
// COMMENTS & REVIEWS
// ============================================

/**
 * @swagger
 * /api/admin/comments:
 *   get:
 *     summary: Get all comments
 *     tags: [Admin - Comments & Reviews]
 *     security:
 *       - bearerAuth: []
 */
adminRouter.get('/comments', getAllComments);
adminRouter.put('/comments/:id', updateCommentStatus);
adminRouter.delete('/comments/:id', deleteComment);

/**
 * @swagger
 * /api/admin/reviews:
 *   get:
 *     summary: Get all reviews
 *     tags: [Admin - Comments & Reviews]
 *     security:
 *       - bearerAuth: []
 */
adminRouter.get('/reviews', getAllReviews);
adminRouter.put('/reviews/:id', updateReviewStatus);
adminRouter.delete('/reviews/:id', deleteReview);

// ============================================
// FINANCE (Earnings & Withdrawals)
// ============================================

/**
 * @swagger
 * /api/admin/earnings:
 *   get:
 *     summary: Get all artist earnings
 *     tags: [Admin - Finance]
 *     security:
 *       - bearerAuth: []
 */
adminRouter.get('/earnings', getAllEarnings);
adminRouter.put('/earnings/:id', updateEarnings);

/**
 * @swagger
 * /api/admin/withdrawals:
 *   get:
 *     summary: Get all withdrawals
 *     tags: [Admin - Finance]
 *     security:
 *       - bearerAuth: []
 */
adminRouter.get('/withdrawals', getAllWithdrawals);
adminRouter.put('/withdrawals/:id', updateWithdrawalStatus);

// ============================================
// REPORTS
// ============================================

/**
 * @swagger
 * /api/admin/reports:
 *   get:
 *     summary: Get all content reports
 *     tags: [Admin - Reports]
 *     security:
 *       - bearerAuth: []
 */
adminRouter.get('/reports', getAllReports);
adminRouter.get('/reports/:id', getReportById);
adminRouter.put('/reports/:id', updateReport);
adminRouter.delete('/reports/:id', deleteReport);

// ============================================
// SUBSCRIPTIONS & PAYMENTS
// ============================================

/**
 * @swagger
 * /api/admin/subscriptions:
 *   get:
 *     summary: Get all subscriptions
 *     tags: [Admin - Subscriptions & Payments]
 *     security:
 *       - bearerAuth: []
 */
adminRouter.get('/subscriptions', getAllSubscriptions);
adminRouter.get('/subscriptions/:id', getSubscriptionById);
adminRouter.put('/subscriptions/:id', updateSubscription);
adminRouter.delete('/subscriptions/:id', deleteSubscription);

/**
 * @swagger
 * /api/admin/payments:
 *   get:
 *     summary: Get all payments
 *     tags: [Admin - Subscriptions & Payments]
 *     security:
 *       - bearerAuth: []
 */
adminRouter.get('/payments', getAllPayments);
adminRouter.get('/payments/:id', getPaymentById);

// ============================================
// NOTIFICATIONS
// ============================================

/**
 * @swagger
 * /api/admin/notifications:
 *   get:
 *     summary: Get all system notifications
 *     tags: [Admin - Notifications]
 *     security:
 *       - bearerAuth: []
 */
adminRouter.get('/notifications', getAllNotifications);
adminRouter.post('/notifications', createNotification);
adminRouter.delete('/notifications/:id', deleteNotification);

// ============================================
// UPDATED INTERACTIONS (Likes, Follows, History, Logs)
// ============================================

/**
 * @swagger
 * /api/admin/likes:
 *   get:
 *     summary: Get all user likes
 *     tags: [Admin - Interactions]
 *     security:
 *       - bearerAuth: []
 */
adminRouter.get('/likes', getAllLikes);
adminRouter.delete('/likes/:id', deleteLike);

/**
 * @swagger
 * /api/admin/follows:
 *   get:
 *     summary: Get all user follows
 *     tags: [Admin - Interactions]
 *     security:
 *       - bearerAuth: []
 */
adminRouter.get('/follows', getAllFollows);
adminRouter.delete('/follows/:id', deleteFollow);

/**
 * @swagger
 * /api/admin/history:
 *   get:
 *     summary: Get global play history
 *     tags: [Admin - Stats & Logs]
 *     security:
 *       - bearerAuth: []
 */
adminRouter.get('/history', getGlobalPlayHistory);

/**
 * @swagger
 * /api/admin/activity-logs:
 *   get:
 *     summary: Get global activity logs
 *     tags: [Admin - Stats & Logs]
 *     security:
 *       - bearerAuth: []
 */
adminRouter.get('/activity-logs', getActivityLogs);

// ============================================
// SETTINGS & ANALYTICS
// ============================================

/**
 * @swagger
 * /api/admin/settings:
 *   get:
 *     summary: Get all site settings
 *     tags: [Admin - Settings]
 *     security:
 *       - bearerAuth: []
 */
adminRouter.get('/settings', getAllSettings);
adminRouter.get('/analytics/overview', getAnalyticsOverview);
adminRouter.put('/settings', updateSettings);
adminRouter.post('/settings', createSetting);
adminRouter.get('/settings/:key', getSettingByKey);
adminRouter.delete('/settings/:key', deleteSetting);

/**
 * @swagger
 * /api/admin/analytics:
 *   get:
 *     summary: Get dashboard analytics overview
 *     tags: [Admin - Stats & Logs]
 *     security:
 *       - bearerAuth: []
 */
adminRouter.get('/analytics', getAnalyticsOverview);
