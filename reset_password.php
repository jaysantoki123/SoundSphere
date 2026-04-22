<?php
$page_title = "Reset Password - MusicStream";
include 'header.php';
include 'layout-start.php';
?>

<link rel="stylesheet" href="login.css">
<script src="validation/validation.js"></script>

<div class="login-container">
    <div class="login-card">
        <!-- Logo -->
        <div class="login-logo">
            <div class="logo-icon">
                <i class="fas fa-key"></i>
            </div>
            <h1>Reset Password</h1>
            <p>Enter your new password below</p>
        </div>

        <form class="login-form" id="resetPasswordForm">
            <!-- Hidden token from URL -->
            <input type="hidden" id="resetToken" value="<?php echo isset($_GET['token']) ? htmlspecialchars($_GET['token']) : ''; ?>">

            <div class="form-group">
                <label class="form-label">New Password</label>
                <div class="input-wrapper">
                    <i class="fas fa-lock input-icon"></i>
                    <input type="password" class="form-input" placeholder="Enter new password" id="password"
                        data-validation="required strongPassword" name="password">
                    <button type="button" class="password-toggle" onclick="togglePassword('password')">
                        <i class="fas fa-eye" id="password-icon"></i>
                    </button>
                </div>
                <span id="password_error"></span>
            </div>

            <div class="form-group">
                <label class="form-label">Confirm Password</label>
                <div class="input-wrapper">
                    <i class="fas fa-lock input-icon"></i>
                    <input type="password" class="form-input" placeholder="Confirm new password" id="confirmPassword"
                        data-validation="required confirmPassword" name="confirmPassword">
                    <button type="button" class="password-toggle" onclick="togglePassword('confirmPassword')">
                        <i class="fas fa-eye" id="confirmPassword-icon"></i>
                    </button>
                </div>
                <span id="confirmPassword_error"></span>
            </div>

            <button type="submit" class="btn-submit" id="reset_btn">
                <span>Reset Password</span>
                <i class="fas fa-check"></i>
            </button>
        </form>

        <div class="login-link">
            Remembered your password? <a href="login.php">Back to Login</a>
        </div>
    </div>
</div>

<script>
    function togglePassword(inputId) {
        const input = document.getElementById(inputId);
        const icon = document.getElementById(inputId + '-icon');

        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    }

    $(document).ready(function () {
        const urlParams = new URLSearchParams(window.location.search);
        const token = urlParams.get('token') || $('#resetToken').val();

        if (!token) {
            toast.error("Invalid or missing reset token.");
            $('#reset_btn').prop('disabled', true);
        }

        $('#resetPasswordForm').on('submit', function (e) {
            e.preventDefault();

            const password = $('#password').val();
            const confirmPassword = $('#confirmPassword').val();

            if (!password || !confirmPassword) {
                toast.error("Please fill in all fields");
                return;
            }

            if (password !== confirmPassword) {
                toast.error("Passwords do not match");
                return;
            }

            const submitBtn = $('#reset_btn');
            const originalBtnText = submitBtn.html();
            submitBtn.prop('disabled', true).html('<span>Updating...</span><i class="fas fa-spinner fa-spin"></i>');

            $.ajax({
                url: `http://localhost:5000/auth/reset-password-final?resetToken=${token}`,
                method: 'POST',
                contentType: 'application/json',
                data: JSON.stringify({ password: password }),
                success: function (response) {
                    toast.success(response.message);
                    setTimeout(() => {
                        window.location.href = 'login.php';
                    }, 3000);
                },
                error: function (xhr) {
                    const message = xhr.responseJSON ? xhr.responseJSON.message : "Reset failed. The token may be expired.";
                    toast.error(message);
                    submitBtn.prop('disabled', false).html(originalBtnText);
                }
            });
        });
    });
</script>

<?php
include 'layout-end.php';
include 'footer.php';
?>
