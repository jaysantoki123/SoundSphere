import express from 'express';
import { protect } from '../../middlewares/protect_route.js';
import { getUserProfile, updateUserProfile, deleteUserAccount, getUserPlaylists, getUserLikedSongs, changePassword } from '../../Controllers/UserController/userController.js';
import { followUserArtist, unfollowUserArtist, checkFollowStatus } from '../../Controllers/UserController/userActionsController.js';

export const userRouter = express.Router();

// All user routes require authentication
userRouter.use(protect);

// Follow/Unfollow
userRouter.post('/follow', followUserArtist);
userRouter.post('/unfollow', unfollowUserArtist);
userRouter.get('/follow-status', checkFollowStatus);

// User profile
userRouter.get('/:id', getUserProfile);
userRouter.put('/:id', updateUserProfile);
userRouter.put('/:id/change-password', changePassword);
userRouter.delete('/:id', deleteUserAccount);

// User content
userRouter.get('/:id/playlists', getUserPlaylists);
userRouter.get('/:id/liked-songs', getUserLikedSongs);
