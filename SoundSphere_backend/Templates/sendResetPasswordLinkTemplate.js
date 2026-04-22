import mjml2html from 'mjml';

export const resetPasswordTemplate = (name , resetLink) =>{
    const mjml = `<mjml>
  <mj-head>
    <mj-title>Reset Your Password - MusicStream</mj-title>
    <mj-preview>Reset your MusicStream password to regain access to your account.</mj-preview>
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

    Card
    <mj-section background-color="rgba(255, 255, 255, 0.04)" border="1px solid rgba(255, 255, 255, 0.1)" border-radius="16px" padding="40px 30px">
      <mj-column>
        
       
        <mj-image 
          src="https://img.icons8.com/fluency/96/null/forgot-password.png" 
          alt="Reset Password" 
          width="80px" 
          padding="0 0 20px 0"
        />
        
       
        <mj-text align="center" font-size="28px" font-weight="bold" color="#ffffff" padding="0 0 15px 0">
          Reset Your Password
        </mj-text>
        
       
        <mj-text align="center" font-size="16px" color="#e2e8f0" padding="0 0 20px 0">
          Hi ${name},
        </mj-text>
        
       
        <mj-text align="center" font-size="16px" color="#cbd5e1" line-height="26px" padding="0 0 30px 0">
          We received a request to reset the password for your MusicStream account. Click the button below to create a new password. If you didn't make this request, you can safely ignore this email.
        </mj-text>
        
       
        <mj-button 
          background-color="#ff7a18" 
          color="#ffffff" 
          font-size="18px" 
          font-weight="bold" 
          border-radius="12px" 
          padding="15px 50px"
          href="${resetLink}"
          inner-padding="16px 40px"
        >
          Reset Password
        </mj-button>
        
       
        <mj-text padding="30px 0 10px 0"></mj-text>
        
       
        <mj-divider border-color="rgba(255, 255, 255, 0.1)" border-width="1px" padding="0 0 20px 0" />
        
       
        <mj-text align="center" font-size="14px" color="#94a3b8" padding="0 0 10px 0">
          Or copy and paste this link into your browser:
        </mj-text>
        
        <mj-text align="center" font-size="12px" color="#60a5fa" padding="0 0 30px 0" css-class="link-text">
          ${resetLink}
        </mj-text>
        
       
        <mj-text align="center" font-size="13px" color="#fbbf24" line-height="20px" padding="20px 30px" background-color="rgba(251, 191, 36, 0.1)" border-radius="8px" border-left="3px solid #fbbf24">
          ⚠️ This password reset link will expire in 1 hour for security reasons.
        </mj-text>
        
       
        <mj-text padding="20px 0 0 0"></mj-text>
        
       
        <mj-text align="center" font-size="13px" color="#94a3b8" line-height="20px" padding="20px 30px" background-color="rgba(59, 130, 246, 0.1)" border-radius="8px">
          🔒 <strong style="color: #e2e8f0;">Security Tips:</strong><br/>
          • Never share your password with anyone<br/>
          • Use a strong, unique password<br/>
          • Enable two-factor authentication<br/>
          • If you didn't request this, secure your account immediately
        </mj-text>
        
      </mj-column>
    </mj-section>

   
    <mj-section padding="30px 0">
      <mj-column></mj-column>
    </mj-section>

   
    <mj-section background-color="rgba(255, 255, 255, 0.02)" border-radius="16px" padding="30px 20px">
      <mj-column>
        <mj-text align="center" font-size="20px" font-weight="bold" color="#ffffff" padding="0 0 15px 0">
          Need Help?
        </mj-text>
        
        <mj-text align="center" font-size="15px" color="#cbd5e1" line-height="24px" padding="0 0 20px 0">
          If you're having trouble resetting your password or didn't request this change, our support team is here to help 24/7.
        </mj-text>
        
        <mj-button 
          background-color="transparent" 
          color="#60a5fa" 
          font-size="16px" 
          font-weight="600" 
          border-radius="10px" 
          border="2px solid #60a5fa"
          padding="12px 30px"
          href="mailto:support@musicstream.com"
          inner-padding="12px 30px"
        >
          Contact Support
        </mj-button>
      </mj-column>
    </mj-section>

   
    <mj-section padding="30px 0 10px 0">
      <mj-column></mj-column>
    </mj-section>

   
    <mj-section background-color="rgba(255, 255, 255, 0.02)" border-radius="12px" padding="20px">
      <mj-column>
        <mj-text align="center" font-size="13px" color="#94a3b8" padding="0">
          <strong style="color: #e2e8f0;">Account:</strong> {{user_email}}<br/>
          <strong style="color: #e2e8f0;">Request Time:</strong> {{request_time}}<br/>
          <strong style="color: #e2e8f0;">IP Address:</strong> {{ip_address}}
        </mj-text>
      </mj-column>
    </mj-section>

   
    <mj-section padding="20px 0">
      <mj-column></mj-column>
    </mj-section>

   
    <mj-section background-color="#1e293b" padding="30px 20px">
      <mj-column>
        <mj-text align="center" font-size="14px" color="#94a3b8" padding="0 0 15px 0">
          Questions? We're here to help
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
          © 2024 MusicStream. All rights reserved.<br/>
          123 Music Street, Sound City, SC 12345<br/>
          <br/>
          This is an automated security email. Please do not reply.<br/>
         
        </mj-text>
      </mj-column>
    </mj-section>

  </mj-body>
</mjml>`

  return mjml2html(mjml).html;
}