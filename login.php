<?php
$page_title = "Login - MusicStream";
include 'header.php';
include 'layout-start.php';

?>
<link rel="stylesheet" href="login.css">

<div class="login-container">
    <div class="login-card">
        <!-- Logo -->
        <div class="login-logo">
            <div class="logo-icon">
                <i class="fas fa-music"></i>
            </div>
            <h1>Welcome Back</h1>
            <p>Login to continue to MusicStream</p>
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


            <div class="form-group">
                <label class="form-label">Password</label>
                <div class="input-wrapper">
                    <i class="fas fa-lock input-icon"></i>
                    <input type="password" class="form-input" placeholder="Enter your password" id="password"
                        name="password">
                    <button type="button" class="password-toggle" onclick="togglePassword('password')">
                        <i class="fas fa-eye" id="password-icon"></i>
                    </button>
                </div>
                <span id="password_error"></span>
            </div>


            <div class="form-options">
                <div class="remember-me">
                    <a href="forgot_password.php" class="forgot-link">Forgot Password?</a>
                </div>
            </div>


            <button type="submit" class="btn-submit" id="login_btn">

                <span>Login</span>
                <i class="fas fa-arrow-right"></i>
            </button>
        </form>


        <div class="divider">
            <div class="divider-line"></div>
            <span class="divider-text">OR</span>
            <div class="divider-line"></div>
        </div>

        

        <div class="register-link">
            Don't have an account? <a href="register.php">Sign Up</a>
        </div>
    </div>
</div>

<script>
    window.onload = function () {
        google.accounts.id.initialize({
            client_id: "602850848367-tssnldslujlhkkei23iedefmp6pjvstk.apps.googleusercontent.com", // Replace with your actual Client ID
            callback: handleGoogleResponse
        });
        google.accounts.id.renderButton(
            document.getElementById("googleBtn"),
            { theme: "outline", size: "large", width: "100%", text: "continue_with" }
        );
    };

    function handleGoogleResponse(response) {
        console.log("Google response received:", response);
        $.ajax({
            url: 'http://localhost:5000/auth/google-login',
            type: 'POST',
            contentType: 'application/json',
            data: JSON.stringify({
                tokenId: response.credential
            }),
            xhrFields: {
                withCredentials: true
            },
            success: function (res) {
                console.log("Backend Google response:", res);
                if (res.success) {
                    toast.success(res.message, 'Success');
                    
                    // Set session via PHP
                    fetch('set_session.php', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({
                            user: res.user,
                            token: res.token
                        })
                    })
                    .then(response => response.json())
                    .then(data => {
                        console.log("PHP session response:", data);
                        if (data.success) {
                            window.location.href = 'index.php';
                        } else {
                            toast.error('Failed to initialize session: ' + (data.error || 'Unknown error'), 'Error');
                        }
                    })
                    .catch(err => {
                        console.error('Session error:', err);
                        toast.error('Session error', 'Error');
                    });
                }
            },
            error: function (xhr) {
                console.error("Google Login Backend Error:", xhr.status, xhr.responseText);
                toast.error('Google Login failed: ' + (xhr.responseJSON ? xhr.responseJSON.message : 'Unknown error'), 'Error');
            }
        });
    }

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


    toast.configure({
        closeButton: true,
        progressBar: true,
        position: 'top-right',
        duration: 3000,
        pauseOnHover: true,
        newestOnTop: true,
        maxToasts: 5
    });

    $('#loginForm').submit(function (e) {
        e.preventDefault();

        $.ajax({
            url: 'http://localhost:5000/auth/login',
            type: 'POST',
            contentType: 'application/json',
            data: JSON.stringify({
                email: $('#email').val(),
                password: $('#password').val()
            }),
            xhrFields: {
                withCredentials: true
            },
            success: function (response) {
                toast.success(response.message, 'success', {
                    duration: 3000
                });

                if (response.message === "Login successful") {
                    console.log("Sending data:", response);

                    fetch('set_session.php', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        credentials: 'include',
                        body: JSON.stringify({
                            user: response.user,
                            token: response.token
                        })
                    })
                        .then(res => {
                            const contentType = res.headers.get("content-type");
                            if (contentType && contentType.indexOf("application/json") !== -1) {
                                return res.json();
                            }
                            throw new Error("Invalid session response");
                        })
                        .then(data => {
                            console.log("PHP response:", data);

                            if (!data.success) {
                                console.error("Session failed:", data);
                                return;
                            }

                            // redirect AFTER session set
                            if (response.user.role == 'admin') {
                                window.location.href = 'Admin/dashboard.php';
                            } else if (response.user.role == 'listener') {
                                window.location.href = 'index.php';
                            } else if (response.user.role == 'artist') {
                                window.location.href = 'Artist/artist.php';
                            } else {
                                window.location.href = 'index.php';
                            }
                        })
                        .catch(err => console.error("Session set failed", err));
                }
            },
            error: function (xhr) {
                const errMsg = (xhr.responseJSON && xhr.responseJSON.message)
                    ? xhr.responseJSON.message
                    : 'Login failed. Please check your credentials.';
                toast.error(errMsg, 'Error', {
                    duration: 3000
                });
            }
        });
    });
</script>

<?php
include 'layout-end.php';
include 'footer.php';
?>
