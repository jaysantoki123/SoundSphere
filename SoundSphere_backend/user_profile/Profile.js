import db from '../utilities/connection.js'

export const getUserProfile = async (req, res) => {
    try {

        if (!req.user || !req.user.email) {
            return res.status(401).json({
                message: "Unauthorized"
            });
        }

        const [user] = await db.query(
            'SELECT user_id, firstname, email, profile_picture FROM users WHERE email = ?',
            [req.user.email]
        );

        if (user.length === 0) {
            return res.status(404).json({
                message: "User not found"
            });
        }


        return res.status(200).json({
            message: "User profile fetched successfully",
            user_id: user[0].user_id,
            name: user[0].firstname,
            email: user[0].email,
            profile_picture: user[0].profile_picture
        });


    } catch (error) {
        console.error("PROFILE ERROR:", error);
        return res.status(500).json({
            message: "Internal server error"
        });
    }
}

export const updateProfile = async (req, res) => {
    const email = req.user.email
    const { name, profile_picture } = req.body;
    try {
        const [user] = await db.query('UPDATE users SET name = ? , profile_picture = ? WHERE email = ?', [name, profile_picture, email])
        res.status(200).json({
            message: "User profile updated successfully",
            name: name,
            profile_picture: profile_picture
        })
    } catch (error) {
        console.log(error)
        res.status(401).json({
            message: "Unauthorized"
        })
    }
}
