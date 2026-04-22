<?php
$page_title = "Verify Email - SoundSphere";
include 'header.php';
include 'layout-start.php';
?>
<link rel="stylesheet" href="css/verify.css">

<div class="verify-container">
    <div class="verify-card" id="verifyCard">
        <!-- Status Icon -->
        <div class="status-icon loading" id="statusIcon">
            <div class="spinner" id="spinner"></div>
            <i class="fas fa-check" id="successIcon" style="display: none;"></i>
            <i class="fas fa-times" id="errorIcon" style="display: none;"></i>
        </div>

        <h1 class="verify-title" id="verifyTitle">Verifying Your Email</h1>
        <p class="verify-message" id="verifyMessage">
            Please wait while we verify your account. This will only take a moment...
        </p>

        <!-- Action Buttons -->
        <a href="login.php" class="btn-verify-action" id="loginBtn">
            <i class="fas fa-sign-in-alt"></i>
            Go to Login
        </a>
        
        <a href="register.php" class="btn-verify-action" id="retryBtn">
            <i class="fas fa-redo"></i>
            Try Registering Again
        </a>
    </div>
</div>

<script>
$(document).ready(function() {
    const urlParams = new URLSearchParams(window.location.search);
    const token = urlParams.get('token');

    const statusIcon = $('#statusIcon');
    const spinner = $('#spinner');
    const successIcon = $('#successIcon');
    const errorIcon = $('#errorIcon');
    const verifyTitle = $('#verifyTitle');
    const verifyMessage = $('#verifyMessage');
    const loginBtn = $('#loginBtn');
    const retryBtn = $('#retryBtn');

    if (!token) {
        updateUI('error', 'Token Missing', 'The verification link is invalid or missing a token. Please check your email and try again.');
        return;
    }

    // Call Backend API
    $.ajax({
        url: 'http://localhost:5000/auth/verify-email',
        method: 'GET',
        data: { token: token },
        success: function(response) {
            updateUI('success', 'Email Verified!', response.message || 'Your account has been successfully activated. You can now log in and start using SoundSphere.');
            
            // Auto redirect after 5 seconds
            let countdown = 5;
            const originalMessage = verifyMessage.text();
            const interval = setInterval(() => {
                countdown--;
                if (countdown <= 0) {
                    clearInterval(interval);
                    window.location.href = 'login.php';
                } else {
                    verifyMessage.text(originalMessage + ` Redirecting to login in ${countdown}s...`);
                }
            }, 1000);
        },
        error: function(xhr) {
            const message = xhr.responseJSON ? xhr.responseJSON.message : 'The verification link is invalid or has expired. Please request a new verification email.';
            updateUI('error', 'Verification Failed', message);
        }
    });

    function updateUI(status, title, message) {
        // Reset
        statusIcon.removeClass('loading success error');
        spinner.hide();
        successIcon.hide();
        errorIcon.hide();
        loginBtn.removeClass('visible');
        retryBtn.removeClass('visible');

        // Update based on status
        if (status === 'success') {
            statusIcon.addClass('success');
            successIcon.show();
            verifyTitle.text(title);
            verifyMessage.text(message);
            loginBtn.addClass('visible');
        } else if (status === 'error') {
            statusIcon.addClass('error');
            errorIcon.show();
            verifyTitle.text(title);
            verifyMessage.text(message);
            retryBtn.addClass('visible');
        }
    }
});
</script>

<?php 
include 'footer.php';
include 'layout-end.php'; 
?>
