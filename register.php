<?php
$page_title = "Register - MusicStream";
include 'header.php';
include 'layout-start.php';
?>
<link rel="stylesheet" href="register.css">
<script src="validation/validation.js"></script>


<div class="register-container">
    <div class="register-card">
        <!-- Logo -->
        <div class="register-logo">
            <div class="logo-icon">
                <i class="fas fa-music"></i>
            </div>
            <h1>Create Account</h1>
            <p>Join MusicStream and start your musical journey</p>
        </div>

        <!-- Account Type Selection -->
        <div class="account-type">
            <label class="type-card active">
                <input type="radio" name="accountType" value="listener" checked>
                <div class="type-icon">
                    <i class="fas fa-headphones"></i>
                </div>
                <div class="type-title">Listener</div>
                <div class="type-desc">Discover and enjoy music</div>
            </label>
            <label class="type-card">
                <input type="radio" name="accountType" value="artist">
                <div class="type-icon">
                    <i class="fas fa-microphone"></i>
                </div>
                <div class="type-title">Artist</div>
                <div class="type-desc">Share your music with the world</div>
            </label>
        </div>

        <!-- Register Form -->
        <form class="register-form" id="registerForm" action="login.php">
            <div class="form-row">
                <!-- Full Name -->
                <div class="form-group">
                    <label class="form-label">First Name</label>
                    <div class="input-wrapper">
                        <i class="fas fa-user input-icon"></i>
                        <input type="text" class="form-input" placeholder="Enter your first name"
                            data-validation="required min max alphabetic" data-min="2" data-max="100" id="firstName"
                            name="firstName">
                    </div>
                    <span id="firstName_error"></span>
                </div>

                <!-- Username -->
                <div class="form-group">
                    <label class="form-label">Last Name</label>
                    <div class="input-wrapper">
                        <i class="fas fa-user input-icon"></i>
                        <input type="text" class="form-input" placeholder="Enter your last name"
                            data-validation="required min max alphabetic" data-min="2" data-max="100" id="lastName"
                            name="lastName">
                    </div>
                    <span id="lastName_error"></span>
                </div>
            </div>

            <div class="form-row">
                <!-- Email -->
                <div class="form-group">
                    <label class="form-label">Email Address</label>
                    <div class="input-wrapper">
                        <i class="fas fa-envelope input-icon"></i>
                        <input type="email" class="form-input" placeholder="Enter your email" id="email"
                            data-validation="required email" name="email">
                    </div>
                    <span id="email_error"></span>
                </div>

                <!-- Phone -->
                <div class="form-group">
                    <label class="form-label">Phone Number</label>
                    <div class="input-wrapper">
                        <i class="fas fa-phone input-icon"></i>
                        <input type="tel" class="form-input" placeholder="Enter your phone" id="phone" name="phone"
                            data-validation="required number min max" data-min="10" data-max="10">
                    </div>
                    <span id="phone_error"></span>
                </div>
            </div>

            <div class="form-row">
                <!-- Password -->
                <div class="form-group">
                    <label class="form-label">Password</label>
                    <div class="input-wrapper">
                        <i class="fas fa-lock input-icon"></i>
                        <input type="password" class="form-input" placeholder="Create a password" 
                            oninput="checkPasswordStrength()" name="password" data-validation="required strongPassword">
                        <button type="button" class="password-toggle" onclick="togglePassword('password')">
                            <i class="fas fa-eye" id="password-icon"></i>
                        </button>
                    </div>
                    <span id="password_error"></span>
                </div>

                <!-- Confirm Password -->
                <div class="form-group">
                    <label class="form-label">Confirm Password</label>
                    <div class="input-wrapper">
                        <i class="fas fa-lock input-icon"></i>
                        <input type="password" class="form-input" placeholder="Confirm your password"
                            id="confirmPassword" name="confirmPassword" data-validation="required ">
                        <button type="button" class="password-toggle" onclick="togglePassword('confirmPassword')">
                            <i class="fas fa-eye" id="confirmPassword-icon"></i>
                        </button>
                    </div>
                    <span id="confirmPassword_error"></span>
                </div>
            </div>

            <!-- Genre (Artist Only) -->
            <div class="form-group artist-only" style="display: none;">
                <label class="form-label">Primary Genre</label>
                <div class="input-wrapper">
                    <i class="fas fa-music input-icon"></i>
                    <select class="form-select" id="genre">
                        <option style="color:red"  value="">Select your primary genre</option>
                        <option style="color:red"  value="pop">Pop</option>
                        <option style="color:red"  value="rock">Rock</option>
                        <option style="color:red"  value="hip-hop">Hip Hop</option>
                        <option style="color:red"  value="electronic">Electronic</option>
                        <option style="color:red"  value="jazz">Jazz</option>
                        <option style="color:red"  value="classical">Classical</option>
                        <option style="color:red"  value="country">Country</option>
                        <option style="color:red"  value="r&b">R&B</option>
                    </select>
                </div>
            </div>

            <!-- Terms & Conditions -->
            <div class="terms-check">
                <input type="checkbox" id="terms">
                <label for="terms">
                    I agree to the <a href="#">Terms & Conditions</a> and <a>Privacy Policy</a>
                </label>
            </div>

            <!-- Submit Button -->
            <button type="submit" class="btn-submit">
                Create Account
            </button>
        </form>

        <!-- Divider -->
        <div class="divider">
            <div class="divider-line"></div>
            <span class="divider-text">OR</span>
            <div class="divider-line"></div>
        </div>

        <!-- Social Register -->
        <div class="social-register">
            <div id="googleBtn"></div>
        </div>


        <!-- Login Link -->
        <div class="login-link">
            Already have an account? <a href="login.php">Login</a>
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
                toast.error('Google registration failed: ' + (xhr.responseJSON ? xhr.responseJSON.message : 'Unknown error'), 'Error');
            }
        });
    }

    document.querySelectorAll('.type-card').forEach(card => {
        card.addEventListener('click', function () {
            document.querySelectorAll('.type-card').forEach(c => c.classList.remove('active'));
            this.classList.add('active');
            this.querySelector('input').checked = true;

            // Show/hide artist fields
            const accountType = this.querySelector('input').value;
            const artistFields = document.querySelectorAll('.artist-only');
            if (accountType === 'artist') {
                artistFields.forEach(field => field.style.display = 'block');
            } else {
                artistFields.forEach(field => field.style.display = 'none');
            }
        });
    });

    // Toggle Password Visibility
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

    $(document).ready(function() {
        $('#registerForm').on('submit', function(e) {
            e.preventDefault();
            
            // Basic validation check (assuming validation.js handles the inline errors)
            // If you have a global check like validation.isValid(), use it here.
            
            const formData = {
                firstname: $('#firstName').val(),
                lastname: $('#lastName').val(),
                email: $('#email').val(),
                phone: $('#phone').val(),
                password: $('input[name="password"]').val(),
                role: $('input[name="accountType"]:checked').val()
            };

            // Check passwords match
            if (formData.password !== $('#confirmPassword').val()) {
                toast.error("Passwords do not match");
                return;
            }

            const submitBtn = $(this).find('.btn-submit');
            const originalBtnText = submitBtn.text();
            submitBtn.prop('disabled', true).text('Creating Account...');

            $.ajax({
                url: 'http://localhost:5000/auth/register',
                method: 'POST',
                contentType: 'application/json',
                data: JSON.stringify(formData),
                success: function(response) {
                    toast.success(response.message);
                    setTimeout(() => {
                        window.location.href = 'login.php';
                    }, 3000);
                },
                error: function(xhr) {
                    const message = xhr.responseJSON ? xhr.responseJSON.message : "Registration failed. Please try again.";
                    toast.error(message);
                    submitBtn.prop('disabled', false).text(originalBtnText);
                }
            });
        });
    });
</script>

<?php include 'footer.php';
include 'layout-end.php'; ?>
