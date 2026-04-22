import db from '../../utilities/connection.js'


export const DeleteUser = async (req, res) => {
    const { id } = req.body;
    try {
        const [user] = await db.query('DELETE FROM users WHERE id = ?', [id])
        res.status(200).json({
            message: "User deleted successfully",
        })
    } catch (error) {
        console.log(error)
        res.status(500).json({
            message: "Internal server error"
        })
    }
}