import nodemailer from 'nodemailer';
import { verificationTemplate } from '../Templates/sendVerificationMailTemplate.js';

export const sendVerificationMail = async (name , email, token) => {
    const transpoter = nodemailer.createTransport({
        host: process.env.HOST,
        service: process.env.SERVICE,
        port: Number(process.env.EMAIL_PORT),
        secure: Boolean(process.env.SECURE),
        auth: {
            user: process.env.EMAIL,
            pass: process.env.EMAIL_PASSWORD,
        }
    })

    const verifyUrl = `http://localhost/soundsphere_frountend-main/verify.php?token=${token}`;

    const html = verificationTemplate(name, verifyUrl);

    await transpoter.sendMail({
        from: process.env.EMAIL,
        to: email,
        subject: 'Email Verification',
        html
    })
}