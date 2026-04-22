import { z } from 'zod'

export const registerScehma = z.object({
    name: z.string().min(3, 'Name is too short'),
    email: z.email('invalid email'),
    password: z.string().regex(/^(?=.*[A-Z])(?=.*[a-z])(?=.*\d)(?=.*[@$!%*?&]).{8,}$/, {
        message: "Password must be 8+ characters, with upper, lower, number, and special char",
    }),
})