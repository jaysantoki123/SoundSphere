import mjml2html from 'mjml';

export const verificationTemplate = (name, verifyLink) => {
    const mjml = `
<mjml>
    <mj-head>
        <mj-title>Verify Your Email - MusicStream</mj-title>
        <mj-preview>Welcome to MusicStream! Please verify your email address to get started.</mj-preview>
        <mj-attributes>
            <mj-all font-family="'Segoe UI', Tahoma, Geneva, Verdana, sans-serif" />
            <mj-text font-size="16px" color="#e2e8f0" line-height="24px" />
            <mj-section background-color="#0f172a" padding="20px 0" />
        </mj-attributes>
        <mj-style>
            .gradient-text {
                background: linear-gradient(135deg, #ff7a18, #ffb347);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
      }
            .cosmic-card {
                background: rgba(255, 255, 255, 0.04);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 16px;
      }
        </mj-style>
    </mj-head>
    <mj-body background-color="#0f172a">

       
        <mj-section background-color="#1e293b" padding="30px 20px">
            <mj-column>
                <mj-text align="center" font-size="32px" font-weight="bold" color="#ffffff" padding="0">
                    🎵 MusicStream
                </mj-text>
                <mj-text align="center" font-size="14px" color="#94a3b8" padding="5px 0 0 0">
                    Your Music, Your Vibe
                </mj-text>
            </mj-column>
        </mj-section>

       
        <mj-section padding="20px 0">
            <mj-column></mj-column>
        </mj-section>

      
        <mj-section background-color="rgba(255, 255, 255, 0.04)" border="1px solid rgba(255, 255, 255, 0.1)" border-radius="16px" padding="40px 30px">
            <mj-column>

             
                <mj-image
                    src="https://img.icons8.com/fluency/96/null/email-open.png"
                    alt="Email Verification"
                    width="80px"
                    padding="0 0 20px 0"
                />

              
                <mj-text align="center" font-size="28px" font-weight="bold" color="#ffffff" padding="0 0 15px 0">
                    Verify Your Email Address
                </mj-text>

               
                <mj-text align="center" font-size="16px" color="#e2e8f0" padding="0 0 20px 0">
                    Hi ${ name },
                </mj-text>

               
                <mj-text align="center" font-size="16px" color="#cbd5e1" line-height="26px" padding="0 0 30px 0">
                    Welcome to MusicStream! We're excited to have you join our community of music lovers. To get started and unlock all features, please verify your email address by clicking the button below.
                </mj-text>

             
                <mj-button
                    background-color="#ff7a18"
                    color="#ffffff"
                    font-size="18px"
                    font-weight="bold"
                    border-radius="12px"
                    padding="15px 50px"
                    href="${verifyLink}"
                    inner-padding="16px 40px"
                >
                    Verify Email Address
                </mj-button>

             
                <mj-text padding="30px 0 10px 0"></mj-text>

              
                <mj-divider border-color="rgba(255, 255, 255, 0.1)" border-width="1px" padding="0 0 20px 0" />

              
                <mj-text align="center" font-size="14px" color="#94a3b8" padding="0 0 10px 0">
                    Or copy and paste this link into your browser:
                </mj-text>

                <mj-text align="center" font-size="12px" color="#60a5fa" padding="0 0 30px 0" css-class="link-text">
                    {{ verifyLink }}
                </mj-text>

               
                <mj-text align="center" font-size="13px" color="#94a3b8" line-height="20px" padding="20px 30px" background-color="rgba(59, 130, 246, 0.1)" border-radius="8px">
                    🔒 This link will expire in 24 hours. If you didn't create a MusicStream account, please ignore this email.
                </mj-text>

            </mj-column>
        </mj-section>

       
        <mj-section padding="30px 0">
            <mj-column></mj-column>
        </mj-section>

      
        <mj-section background-color="rgba(255, 255, 255, 0.02)" border-radius="16px" padding="30px 20px">
            <mj-column>
                <mj-text align="center" font-size="20px" font-weight="bold" color="#ffffff" padding="0 0 25px 0">
                    What You'll Get With MusicStream
                </mj-text>
            </mj-column>
        </mj-section>

        <mj-section background-color="rgba(255, 255, 255, 0.02)" padding="0 20px 30px 20px">
            <mj-column width="33.33%">
                <mj-text align="center" font-size="32px" padding="0 0 10px 0">
                    🎧
                </mj-text>
                <mj-text align="center" font-size="14px" font-weight="bold" color="#ffffff" padding="0 0 5px 0">
                    Unlimited Music
                </mj-text>
                <mj-text align="center" font-size="12px" color="#94a3b8">
                    Stream millions of songs
                </mj-text>
            </mj-column>

            <mj-column width="33.33%">
                <mj-text align="center" font-size="32px" padding="0 0 10px 0">
                    📱
                </mj-text>
                <mj-text align="center" font-size="14px" font-weight="bold" color="#ffffff" padding="0 0 5px 0">
                    Any Device
                </mj-text>
                <mj-text align="center" font-size="12px" color="#94a3b8">
                    Mobile, web & desktop
                </mj-text>
            </mj-column>

            <mj-column width="33.33%">
                <mj-text align="center" font-size="32px" padding="0 0 10px 0">
                    ⚡
                </mj-text>
                <mj-text align="center" font-size="14px" font-weight="bold" color="#ffffff" padding="0 0 5px 0">
                    HD Quality
                </mj-text>
                <mj-text align="center" font-size="12px" color="#94a3b8">
                    Crystal clear audio
                </mj-text>
            </mj-column>
        </mj-section>

       
        <mj-section padding="20px 0">
            <mj-column></mj-column>
        </mj-section>

        <mj-section background-color="#1e293b" padding="30px 20px">
            <mj-column>
                <mj-text align="center" font-size="14px" color="#94a3b8" padding="0 0 15px 0">
                    Need help? Contact our support team
                </mj-text>

                <mj-text align="center" font-size="14px" color="#60a5fa" padding="0 0 20px 0">
                    support@musicstream.com
                </mj-text>

                <mj-divider border-color="rgba(255, 255, 255, 0.1)" border-width="1px" padding="0 0 20px 0" />

              
                <mj-social font-size="15px" icon-size="30px" mode="horizontal" padding="0 0 20px 0" align="center">
                    <mj-social-element name="facebook" href="https://facebook.com/musicstream" background-color="#3b5998" />
                    <mj-social-element name="twitter" href="https://twitter.com/musicstream" background-color="#1da1f2" />
                    <mj-social-element name="instagram" href="https://instagram.com/musicstream" background-color="#E4405F" />
                    <mj-social-element name="youtube" href="https://youtube.com/musicstream" background-color="#FF0000" />
                </mj-social>

                <mj-text align="center" font-size="12px" color="#64748b" line-height="18px" padding="10px 0 0 0">
                    © 2024 MusicStream. All rights reserved.<br />
                    123 Music Street, Sound City, SC 12345<br />
                    <br />
                    You received this email because you signed up for MusicStream.<br />
                    <a href="{{unsubscribe_link}}" style="color: #60a5fa; text-decoration: none;">Unsubscribe</a> | <a href="{{privacy_policy_link}}" style="color: #60a5fa; text-decoration: none;">Privacy Policy</a>
                </mj-text>
            </mj-column>
        </mj-section>

    </mj-body>
</mjml>`;

    return mjml2html(mjml).html;
}