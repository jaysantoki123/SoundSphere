import db from '../../utilities/connection.js';
import bcrypt from 'bcrypt';

// GET /admin/users — List all users (paginated + search)
export const getAllUsers = async (req, res, next) => {
    try {
        const page = parseInt(req.query.page) || 1;
        const limit = parseInt(req.query.limit) || 10;
        const search = req.query.search || '';
        const plan = req.query.plan || '';
        const status = req.query.status || '';
        const sort = req.query.sort || 'recent';
        const offset = (page - 1) * limit;

        let query = `
            SELECT u.*, 
                   up.listening_hours,
                   (SELECT COUNT(*) FROM playlists WHERE user_id = u.user_id) as total_playlists,
                   (SELECT COUNT(*) FROM songs WHERE artist_id = (SELECT artist_id FROM artists WHERE user_id = u.user_id)) as total_songs
            FROM users u
            LEFT JOIN user_profiles up ON u.user_id = up.user_id
        `;
        let countQuery = 'SELECT COUNT(*) as total FROM users u';
        const conditions = [];
        const params = [];
        const countParams = [];

        if (search) {
            conditions.push('(u.firstname LIKE ? OR u.lastname LIKE ? OR u.email LIKE ? OR u.username LIKE ?)');
            const searchVal = `%${search}%`;
            params.push(searchVal, searchVal, searchVal, searchVal);
            countParams.push(searchVal, searchVal, searchVal, searchVal);
        }

        if (plan) {
            conditions.push('u.subscription_plan = ?');
            params.push(plan);
            countParams.push(plan);
        }

        if (status === 'active') {
            conditions.push('u.is_active = 1');
        } else if (status === 'inactive') {
            conditions.push('u.is_active = 0');
        }

        if (conditions.length > 0) {
            const whereClause = ' WHERE ' + conditions.join(' AND ');
            query += whereClause;
            countQuery += whereClause;
        }

        // Sorting
        let orderBy = 'u.created_at DESC';
        if (sort === 'name') {
            orderBy = 'u.username ASC';
        } else if (sort === 'activity') {
            orderBy = 'u.last_login DESC';
        } else if (sort === 'revenue') {
            // Placeholder for revenue if needed, sorting by created_at for now
            orderBy = 'u.created_at DESC';
        }

        query += ` ORDER BY ${orderBy} LIMIT ? OFFSET ?`;
        params.push(limit, offset);

        const [users] = await db.query(query, params);
        const [totalResult] = await db.query(countQuery, countParams);
        const total = totalResult[0].total;

        res.status(200).json({
            success: true,
            data: users,
            pagination: {
                page,
                limit,
                total,
                totalPages: Math.ceil(total / limit)
            }
        });
    } catch (error) {
        next(error);
    }
};

// GET /admin/users/:id — Get single user
export const getUserById = async (req, res, next) => {
    try {
        const [user] = await db.query(
            `SELECT u.*, up.* 
             FROM users u 
             LEFT JOIN user_profiles up ON u.user_id = up.user_id
             WHERE u.user_id = ?`,
            [req.params.id]
        );

        if (user.length === 0) {
            return res.status(404).json({ success: false, message: 'User not found' });
        }

        res.status(200).json({ success: true, data: user[0] });
    } catch (error) {
        next(error);
    }
};

// POST /admin/users — Create new user
export const createUser = async (req, res, next) => {
    try {
        const { username, firstname, lastname, email, password, phone, role, subscription_plan, is_active, email_verified } = req.body;

        // Check duplicates
        const [existing] = await db.query(
            'SELECT user_id FROM users WHERE email = ? OR username = ?',
            [email, username]
        );
        if (existing.length > 0) {
            return res.status(409).json({ success: false, message: 'Email or Username already exists' });
        }

        const hashedPassword = await bcrypt.hash(password, 12);

        const [result] = await db.query(
            `INSERT INTO users (username, firstname, lastname, email, password_hash, phone, role, subscription_plan, is_active, email_verified)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)`,
            [username, firstname, lastname, email, hashedPassword, phone, role || 'listener', subscription_plan || 'free', is_active !== undefined ? is_active : 1, email_verified !== undefined ? email_verified : 0]
        );

        // Create profile
        await db.query('INSERT INTO user_profiles (user_id) VALUES (?)', [result.insertId]);

        res.status(201).json({
            success: true,
            message: 'User created successfully',
            data: { user_id: result.insertId }
        });
    } catch (error) {
        next(error);
    }
};

// PUT /admin/users/:id — Update user
export const updateUser = async (req, res, next) => {
    try {
        const { username, firstname, lastname, email, password, phone, role, subscription_plan, is_active, email_verified } = req.body;
        const userId = req.params.id;

        // Check user exists
        const [existing] = await db.query('SELECT user_id, password_hash FROM users WHERE user_id = ?', [userId]);
        if (existing.length === 0) {
            return res.status(404).json({ success: false, message: 'User not found' });
        }

        // Only update password if a new one was provided
        const hashedPassword = password
            ? await bcrypt.hash(password, 12)
            : existing[0].password_hash;

        await db.query(
            `UPDATE users SET username = ?, firstname = ?, lastname = ?, email = ?, password_hash = ?, phone = ?, role = ?, subscription_plan = ?, is_active = ?, email_verified = ? WHERE user_id = ?`,
            [username, firstname, lastname, email, hashedPassword, phone, role, subscription_plan, is_active, email_verified, userId]
        );

        res.status(200).json({ success: true, message: 'User updated successfully' });
    } catch (error) {
        next(error);
    }
};

// DELETE /admin/users/:id — Delete user
export const deleteUser = async (req, res, next) => {
    try {
        const [result] = await db.query('DELETE FROM users WHERE user_id = ?', [req.params.id]);

        if (result.affectedRows === 0) {
            return res.status(404).json({ success: false, message: 'User not found' });
        }

        res.status(200).json({ success: true, message: 'User deleted successfully' });
    } catch (error) {
        next(error);
    }
};
