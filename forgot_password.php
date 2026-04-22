<?php
$page_title = "Login - MusicStream";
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
                <i class="fas fa-music"></i>
            </div>
          
            <p>Forgot Password</p>
        </div>


        <form class="login-form" id="loginForm">

            <div class="form-group">
                <label class="form-label">Email Address</label>
                <div class="input-wrapper">
                    <i class="fas fa-envelope input-icon"></i>
                    <input type="email" class="form-input" placeholder="Enter your email" id="email"
                        data-validation="required email" name="email">
                </div>
                <span id="email_error"></span>
            </div>
            <button type="submit" class="btn-submit" id="login_btn">

                <span>Send Link</span>
                <i class="fas fa-arrow-right"></i>
            </button>
        </form>


    


       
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
        $('#loginForm').on('submit', function (e) {
            e.preventDefault();

            const email = $('#email').val();
            if (!email) {
                toast.error("Please enter your email address");
                return;
            }

            const submitBtn = $('#login_btn');
            const originalBtnText = submitBtn.html();
            submitBtn.prop('disabled', true).html('<span>Sending...</span><i class="fas fa-spinner fa-spin"></i>');

            $.ajax({
                url: 'http://localhost:5000/auth/reset-password',
                method: 'POST',
                contentType: 'application/json',
                data: JSON.stringify({ email: email }),
                success: function (response) {
                    toast.success(response.message);
                    $('#email').val(''); // Clear input
                    submitBtn.prop('disabled', false).html(originalBtnText);
                },
                error: function (xhr) {
                    const message = xhr.responseJSON ? xhr.responseJSON.message : "Request failed. Please try again.";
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
