import mysql from "mysql2/promise";
import dotenv from 'dotenv';
import path from 'path';
import { fileURLToPath } from 'url';

const __filename = fileURLToPath(import.meta.url);
const __dirname = path.dirname(__filename);

// Ensure .env is loaded from the backend root
dotenv.config({ path: path.join(__dirname, '../.env') });

const db = mysql.createPool({
    host: process.env.DB_HOST || "localhost",
    user: process.env.DB_USER || "root",
    password: process.env.DB_PASSWORD || "",
    database: process.env.DB_NAME || "musicstream_db",
    port: parseInt(process.env.DB_PORT) || 3306,
    waitForConnections: true,
    connectionLimit: 10,
});

try {
    const connection = await db.getConnection();
    if (connection) {
        console.log("Database connected successfully (utilities)");
        connection.release();
    }
} catch (error) {
    console.error("Database connection failed. Error details:", error.message);
    console.error(error);
}

export default db;