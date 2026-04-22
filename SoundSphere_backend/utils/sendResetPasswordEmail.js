import nodemailer from 'nodemailer';
import { resetPasswordTemplate } from '../Templates/sendResetPasswordLinkTemplate.js';

export const sendResetPasswordEmail = async (name, email, token) => {
    const tranpoter = nodemailer.createTransport({
        host: process.env.HOST,
        service: process.env.SERVICE,
        port: process.env.PORT,
        auth: {
            user: process.env.EMAIL,
            pass: process.env.EMAIL_PASSWORD,
        }
    })

    const resetUrl = `http://localhost/soundsphere_frountend-main/reset_password.php?token=${token}`;

    const html = resetPasswordTemplate(name, resetUrl);

    await tranpoter.sendMail({
        from: process.env.EMAIL,
        to: email,
        subject: 'Password Reset Link',
        html
    })
}