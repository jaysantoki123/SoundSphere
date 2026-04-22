import express from 'express';
import * as adminUserController from '../Controllers/AdminController/adminUserController.js';
import { authorizeRole } from '../middlewares/authorizeRole.js';
import { protect } from '../middlewares/protect_route.js';

export const admin_routes = express.Router();

admin_routes.get('/users', protect, authorizeRole('admin'), adminUserController.getAllUsers);
admin_routes.get('/users/:id', protect, authorizeRole('admin'), adminUserController.getUserById);
admin_routes.post('/users', protect, authorizeRole('admin'), adminUserController.createUser);
admin_routes.put('/users/:id', protect, authorizeRole('admin'), adminUserController.updateUser);
admin_routes.delete('/users/:id', protect, authorizeRole('admin'), adminUserController.deleteUser);

