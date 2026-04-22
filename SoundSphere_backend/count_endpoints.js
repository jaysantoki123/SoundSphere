import express from 'express';
import { apiRouter } from './Routes/api/index.js';
import { auth_router } from './Routes/auth_routes.js';
import { admin_routes } from './Routes/admin_routes.js';

const app = express();
app.use('/api', apiRouter);
app.use('/auth', auth_router);
app.use('/admin', admin_routes);

function countRoutes(stack, prefix = '') {
    let count = 0;
    stack.forEach(layer => {
        if (layer.route) {
            count++;
            // console.log(`${prefix}${layer.route.path}`);
        } else if (layer.name === 'router' && layer.handle.stack) {
            count += countRoutes(layer.handle.stack, prefix + (layer.regexp.source.replace('\\/?(?=\\/|$)', '').replace('^', '').replace(/\\\//g, '/')));
        }
    });
    return count;
}

const total = countRoutes(app._router.stack);
console.log(`TOTAL_ENDPOINTS_FOUND: ${total}`);
