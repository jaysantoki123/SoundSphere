import db from "../utilities/connection.js"

export const LikeSong = async (req, res) => {
    try {
        const userId = req.user.userId;
        const songId = req.params.id;

        const [liked] = await db.query(
            "SELECT * FROM song_likes WHERE user_id=? AND songs_id=?",
            [userId, songId]
        );

        const isCurrentlyLiked = liked.length > 0;

        if (isCurrentlyLiked) {
            // Unlike the song
            await db.query(
                "DELETE FROM song_likes WHERE user_id=? AND songs_id=?",
                [userId, songId]
            );
            await db.query(
                "UPDATE songs SET likes = GREATEST(0, likes - 1) WHERE song_id=?",
                [songId]
            );
        } else {
            // Like the song
            await db.query(
                "INSERT INTO song_likes (user_id, songs_id) VALUES (?, ?)",
                [userId, songId]
            );
            await db.query(
                "UPDATE songs SET likes = likes + 1 WHERE song_id=?",
                [songId]
            );
        }

        const [[song]] = await db.query(
            "SELECT likes FROM songs WHERE song_id=?",
            [songId]
        );

        res.json({
            likes: song.likes,
            isLiked: !isCurrentlyLiked
        });

    } catch (error) {
        console.error("Like action failed:", error);
        res.status(500).json({ message: "Like action failed" });
    }
};


export const ListenCount = async (req, res) => {
    const songId = req.params.id

    await db.query(
        "UPDATE songs SET play_count = play_count + 1 WHERE song_id=?",
        [songId]
    )

    const [[song]] = await db.query(
        "SELECT listens FROM songs WHERE id=?",
        [songId]
    )

    res.json({ listens: song.play_count })
}

