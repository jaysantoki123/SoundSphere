import mysql from "mysql2/promise";
import 'dotenv/config';

export const db = mysql.createPool({
    host: process.env.DB_HOST || "localhost",
    user: process.env.DB_USER || "root",
    password: process.env.DB_PASSWORD || "",
    database: process.env.DB_NAME || "musicstream_db",
    port: process.env.DB_PORT || 3307,
    waitForConnections: true,
    connectionLimit: 10,
});

try {
    const connection = await db.getConnection();
    if (connection) {
        console.log("Database connected successfully (utils)");
        connection.release();
    }
} catch (error) {
    console.error("Database connection failed. Error details:", error.message);
    console.error(error);
}
