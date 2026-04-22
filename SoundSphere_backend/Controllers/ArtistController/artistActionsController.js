import db from '../../utilities/connection.js';

// ── SECURE: Get logged-in artist's dashboard data ──────────────────────────────
export const getMyDashboard = async (req, res, next) => {
    try {
        const artistId = req.user.artistId;
        if (!artistId) {
            return res.status(403).json({ success: false, message: 'Not an artist' });
        }

        // Artist profile + stats
        const [[artist]] = await db.query(
            `SELECT artist_name, profile_image, total_followers, total_plays, total_songs
             FROM artists WHERE artist_id = ?`,
            [artistId]
        );

        // Count songs and sum likes
        const [[songStats]] = await db.query(
            `SELECT COUNT(*) AS total_songs,
                    SUM(total_plays) AS total_plays,
                    SUM(total_likes) AS total_likes
             FROM songs WHERE artist_id = ?`,
            [artistId]
        );

        // Recent 4 songs with likes
        const [recentSongs] = await db.query(
            `SELECT s.song_id, s.song_title, s.cover_image, s.total_plays, s.total_likes, s.created_at
             FROM songs s WHERE s.artist_id = ?
             ORDER BY s.created_at DESC LIMIT 4`,
            [artistId]
        );

        // Earnings  
        const [earningsRows] = await db.query(
            `SELECT total_revenue, available_balance, withdrawn_amount, pending_amount
             FROM artist_earnings WHERE artist_id = ?`,
            [artistId]
        );
        const earnings = earningsRows[0] || { total_revenue: 0, available_balance: 0, withdrawn_amount: 0, pending_amount: 0 };

        return res.status(200).json({
            success: true,
            artist: {
                artist_name: artist?.artist_name || '',
                profile_image: artist?.profile_image || null,
                total_followers: artist?.total_followers || 0,
                total_plays: songStats?.total_plays || 0,
                total_songs: songStats?.total_songs || 0,
                total_likes: songStats?.total_likes || 0
            },
            recent_songs: recentSongs,
            earnings
        });
    } catch (error) {
        next(error);
    }
};

// ── SECURE: Get logged-in artist's earnings + transactions ────────────────────
export const getMyEarnings = async (req, res, next) => {
    try {
        const artistId = req.user.artistId;
        if (!artistId) {
            return res.status(403).json({ success: false, message: 'Not an artist' });
        }

        const [earningsRows] = await db.query(
            `SELECT total_revenue, available_balance, withdrawn_amount, pending_amount,
                    last_payout_date, next_payout_date
             FROM artist_earnings WHERE artist_id = ?`,
            [artistId]
        );

        const earnings = earningsRows[0] || null;

        // Recent withdrawals as transactions
        const [transactions] = await db.query(
            `SELECT withdrawal_id, amount, status, payment_method, requested_at, completed_at
             FROM artist_withdrawals WHERE artist_id = ?
             ORDER BY requested_at DESC LIMIT 10`,
            [artistId]
        );

        return res.status(200).json({
            success: true,
            earnings,
            transactions
        });
    } catch (error) {
        next(error);
    }
};

// Get artist followers
export const getArtistFollowers = async (req, res, next) => {
    try {
        const artistId = req.params.id;
        const [followers] = await db.query(
            `SELECT u.user_id, u.username, u.full_name, u.profile_picture
             FROM user_follows uf
             JOIN users u ON uf.follower_id = u.user_id
             WHERE uf.following_id = ? AND uf.following_type = 'artist'`,
            [artistId]
        );

        res.status(200).json({ success: true, count: followers.length, followers });
    } catch (error) {
        next(error);
    }
};

// Get artist analytics
export const getArtistAnalytics = async (req, res, next) => {
    try {
        const artistId = req.params.id;
        // Mock query for analytics joining multiple tables
        const [stats] = await db.query(
            `SELECT 
                (SELECT COUNT(*) FROM songs WHERE artist_id = ?) as total_songs,
                (SELECT COUNT(*) FROM albums WHERE artist_id = ?) as total_albums,
                (SELECT total_followers FROM artists WHERE artist_id = ?) as current_followers,
                (SELECT SUM(total_plays) FROM songs WHERE artist_id = ?) as total_plays_all_time`,
            [artistId, artistId, artistId, artistId]
        );

        res.status(200).json({ success: true, analytics: stats[0] });
    } catch (error) {
        next(error);
    }
};

// Get artist earnings
export const getArtistEarnings = async (req, res, next) => {
    try {
        const artistId = req.params.id;
        const [earnings] = await db.query(
            `SELECT total_revenue, available_balance, withdrawn_amount, pending_amount, last_payout_date 
             FROM artist_earnings 
             WHERE artist_id = ?`,
            [artistId]
        );

        if (earnings.length === 0) {
            return res.status(404).json({ success: false, message: 'Earnings records not found' });
        }

        res.status(200).json({ success: true, earnings: earnings[0] });
    } catch (error) {
        next(error);
    }
};
