import { googleLogin } from '../auth_controller/loginWithGoogle.js';
import { registerUser, verifyEmail } from '../auth_controller/register.js';
import { LoginUser , refreshToken} from '../auth_controller/login.js';
import { logout } from '../auth_controller/logout.js';
import { sendPasswordResetLink, resetPassword } from '../auth_controller/forgot_password.js'
import { getUserProfile  , updateProfile} from '../user_profile/Profile.js'
import { registerScehma } from '../validation_schema/registerSchema.js';
import { loginScehma } from '../validation_schema/loginSchema.js';
import { validate } from '../middlewares/validation.js';
import { protect } from '../middlewares/protect_route.js'
import express from 'express'

export const auth_router = express.Router();

auth_router.post('/login',   LoginUser);
auth_router.post('/google-login', googleLogin);
auth_router.post('/register' , registerUser);
auth_router.get('/verify-email', verifyEmail);
auth_router.get('/logout' , logout);
auth_router.post('/reset-password' , sendPasswordResetLink)
auth_router.post('/reset-password-final' , resetPassword)
auth_router.post('/refresh' , refreshToken)

//user profile
auth_router.get('/profile', protect, getUserProfile);
auth_router.post('/profile-update', protect, updateProfile);