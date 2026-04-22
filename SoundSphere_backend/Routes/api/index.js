import express from 'express';

// Import all API routes
import { userRouter } from './userRoutes.js';
import { songRouter } from './songRoutes.js';
import { albumRouter } from './albumRoutes.js';
import { playlistRouter } from './playlistRoutes.js';
import { artistRouter } from './artistRoutes.js';
import { searchRouter } from './searchRoutes.js';
import { genreCategoryRouter } from './genreCategoryRoutes.js';
import { commentsReviewsRouter } from './commentsReviewsRoutes.js';
import { subscriptionPaymentRouter } from './subscriptionPaymentRoutes.js';
import { notificationRouter } from './notificationRoutes.js';
import { adminRouter } from './adminRoutes.js';
import { analyticsStatsRouter } from './analyticsStatsRoutes.js';
import { uploadRouter } from './uploadRoutes.js';

export const apiRouter = express.Router();

// Mount all routers
apiRouter.use('/users', userRouter);
apiRouter.use('/songs', songRouter);
apiRouter.use('/albums', albumRouter);
apiRouter.use('/playlists', playlistRouter);
apiRouter.use('/artists', artistRouter);
apiRouter.use('/search', searchRouter);
apiRouter.use('/', genreCategoryRouter); // genre & category has multiple root paths
apiRouter.use('/', commentsReviewsRouter); // comments & reviews has multiple root paths
apiRouter.use('/', subscriptionPaymentRouter); // subscriptions & payments
apiRouter.use('/notifications', notificationRouter);
apiRouter.use('/admin', adminRouter);
apiRouter.use('/analytics', analyticsStatsRouter);
apiRouter.use('/upload', uploadRouter);
