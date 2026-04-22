import { z } from 'zod'

export const loginScehma = z.object({
    email: z.email('invalid email'),
    password: z.string().regex(/^(?=.*[A-Z])(?=.*[a-z])(?=.*\d)(?=.*[@$!%*?&]).{8,}$/, {
        message: "Password must be 8+ characters, with upper, lower, number, and special char",
    }),
})