// SoundSphere Backend - Main Server (v1.0.1 - Dashboard Fixes)
import express from 'express';
import cors from 'cors';
import cookieParser from 'cookie-parser';
import dotenv from 'dotenv';
import { auth_router } from './Routes/auth_routes.js';
import { admin_routes } from './Routes/admin_routes.js';
import { streamMusic, listSong, syncLyrics, songDetails } from './streammusic.js'
import { LikeSong, ListenCount } from './like and count/like.js'

const app = express();
const PORT = 5000;
const allowedOrigins = [
    'http://localhost',
    'http://localhost:5173',
    'http://localhost:3000',
    'http://127.0.0.1',
    'http://127.0.0.1:5173',
    'http://127.0.0.1:3000',
    'http://soundsphere_frountend-main.test',
    'http://soundsphere.test'
];


dotenv.config()
app.use(express.json());

app.use(cors({
    origin: function (origin, callback) {
        // allow requests with no origin 
        // (like mobile apps or curl requests)
        if (!origin) return callback(null, true);
        
        if (allowedOrigins.indexOf(origin) !== -1 || origin.startsWith('http://localhost') || origin.startsWith('http://127.0.0.1')) {
            callback(null, true);
        } else {
            console.error(`[CORS Error] Origin ${origin} not allowed`);
            callback(new Error('Not allowed by CORS'));
        }
    },
    credentials: true
}));

app.use(cookieParser())
import { apiRouter } from './Routes/api/index.js';
import setupSwagger from './utilities/swagger.js';

app.use("/auth", auth_router);
app.use("/admin", admin_routes);
app.use("/api", apiRouter);

// Initialize Swagger
setupSwagger(app);

// Serve static files for uploaded assets
app.use("/images", express.static("images"));
app.use("/music", express.static("music"));
// app.get('/stream/:id', streamMusic);
// app.get('/songs', listSong)
// app.get('/lyrics/:id', syncLyrics);
// app.get('/song/:id', songDetails);
// Global error logging middleware
app.use((err, req, res, next) => {
    console.error(`[Error] ${req.method} ${req.url} - ${err.message}`);
    console.error(err.stack);

    const status = err.status || 500;
    res.status(status).json({
        success: false,
        message: err.message || 'Internal Server Error'
    });
});

app.listen(PORT, () => {
    console.log(`Server is running on port ${PORT}`);
});