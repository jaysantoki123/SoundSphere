import db from '../../utilities/connection.js'

export const getAllUsers = async (req, res) => {
    try {
        const [users] = await db.query('SELECT * FROM users')
        res.status(200).json({
            message: "Users fetched successfully",
            users
        })
    } catch (error) {
        console.log(error)
        res.status(500).json({
            message: "Internal server error"
        })
    }
}