<?php
$page_title = "Edit User - Admin Panel";
include 'check_session.php';
include 'header.php';
include '../layout-start.php'
?>

<?php include 'sidebar.php'; ?>
<script src="../validation/validation.js"></script>
<link rel="stylesheet" href="Admin css/add_user.css">

<!-- Main Content -->
<div class="main-content" id="mainContent">
    <?php include 'navbar.php'; ?>

    <!-- Edit User Content -->
    <div class="container-fluid py-4">
        <div class="px-3 px-md-4">
            <!-- Page Header -->
            <div class="mb-4">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <a href="users.php" class="text-secondary">
                        <i class="fas fa-arrow-left"></i> Back to Users
                    </a>
                </div>
                <h2 class="text-white fw-bold mb-1">
                    <span class="gradient-text">Edit User</span>
                </h2>
                <p class="text-secondary mb-0">Update the user's information and permissions.</p>
            </div>

            <div class="row g-4">
                <!-- Main Form -->
                <div class="col-lg-8">
                    <div class="form-card">
                        <div class="form-card-header">
                            <h5 class="mb-0"><i class="fas fa-user me-2"></i>User Information</h5>
                        </div>
                        <div class="form-card-body">
                            <form id="editUserForm">
                                <div class="row g-3">
                                    <!-- Profile Image -->
                                    <div class="col-12">
                                        <label class="form-label">Profile Picture</label>
                                        <div class="profile-upload-area">
                                            <div class="profile-preview" id="profilePreview">
                                                <i class="fas fa-user"></i>
                                            </div>
                                            <div class="profile-upload-info">
                                                <button type="button" class="btn-upload-profile"
                                                    onclick="document.getElementById('profileImage').click()">
                                                    <i class="fas fa-camera me-2"></i>Upload Photo
                                                </button>
                                                <input type="file" id="profileImage" accept="image/*"
                                                    style="display: none;"
                                                    data-filetype="jpg,jpeg,png,webp"
                                                    name="profileImage">
                                                <p class="text-secondary mb-0 mt-2">Recommended: 500x500px, Max 5MB</p>
                                                <span id="profileImage_error"></span>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- First Name -->
                                    <div class="col-md-6">
                                        <label class="form-label">First Name *</label>
                                        <input type="text" class="form-control custom-input"
                                            placeholder="Enter first name" data-validation="required alphabetic min max"
                                            data-min="2" data-max="100" name="firstName" id="firstName">
                                        <span id="firstName_error"></span>
                                    </div>

                                    <!-- Last Name -->
                                    <div class="col-md-6">
                                        <label class="form-label">Last Name *</label>
                                        <input type="text" class="form-control custom-input"
                                            placeholder="Enter last name" data-validation="required alphabetic min max"
                                            data-min="2" data-max="100" name="lastName" id="lastName">
                                        <span id="lastName_error"></span>
                                    </div>

                                    <!-- Email -->
                                    <div class="col-md-6">
                                        <label class="form-label">Email Address *</label>
                                        <input type="email" class="form-control custom-input"
                                            placeholder="user@example.com" data-validation="required email"
                                            name="email" id="email">
                                        <span id="email_error"></span>
                                    </div>

                                    <!-- Username -->
                                    <div class="col-md-6">
                                        <label class="form-label">Username *</label>
                                        <input type="text" class="form-control custom-input" placeholder="username"
                                            data-validation="required" name="username" id="username">
                                        <span id="username_error"></span>
                                    </div>

                                    <!-- Password (optional on edit) -->
                                    <div class="col-md-6">
                                        <label class="form-label">New Password <small class="text-secondary">(leave blank to keep current)</small></label>
                                        <div class="password-input-wrapper">
                                            <input type="password" class="form-control custom-input" id="password"
                                                placeholder="Enter new password"
                                                name="password">
                                            <button type="button" class="password-toggle"
                                                onclick="togglePassword('password')">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                        </div>
                                        <span id="password_error"></span>
                                    </div>

                                    <!-- Confirm Password -->
                                    <div class="col-md-6">
                                        <label class="form-label">Confirm Password</label>
                                        <div class="password-input-wrapper">
                                            <input type="password" class="form-control custom-input"
                                                id="confirmPassword" placeholder="Confirm new password"
                                                name="confirmPassword">
                                            <button type="button" class="password-toggle"
                                                onclick="togglePassword('confirmPassword')">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                        </div>
                                        <span id="confirmPassword_error"></span>
                                    </div>

                                    <!-- Phone Number -->
                                    <div class="col-md-6">
                                        <label class="form-label">Phone Number</label>
                                        <input type="tel" class="form-control custom-input"
                                            placeholder="+1 (555) 000-0000" data-validation="required number min max"
                                            data-min="10" data-max="10" name="phone" id="phone">
                                        <span id="phone_error"></span>
                                    </div>

                                    <div class="mb-4 col-md-6">
                                        <label class="form-label text-white fw-semibold">Select Role</label>
                                        <select class="form-select custom-input" data-validation="required select" name="role" id="role">
                                            <option value="">Select Role</option>
                                            <option value="listener">Listener</option>
                                            <option value="artist">Artist</option>
                                            <option value="admin">Admin</option>
                                        </select>
                                        <span id="role_error"></span>
                                    </div>

                                    <div class="mt-4 d-flex gap-3 justify-content-start">
                                        <button type="submit" class="btn btn-primary-custom px-4 py-2"
                                            form="editUserForm">
                                            <i class="fas fa-save me-2"></i>Update User
                                        </button>
                                        <button type="button" class="btn btn-secondary-custom px-4 py-2"
                                            onclick="window.location.href='users.php'">
                                            <i class="fas fa-times me-2"></i>Cancel
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Sidebar -->
                <div class="col-lg-4">
                    <!-- Subscription Plan -->
                    <div class="form-card mb-3">
                        <div class="form-card-header">
                            <h5 class="mb-0"><i class="fas fa-crown me-2"></i>Subscription Plan</h5>
                        </div>
                        <div class="form-card-body">
                            <div class="plan-option" data-plan="free">
                                <input type="radio" name="plan" id="planFree" value="free" checked>
                                <label for="planFree">
                                    <div class="plan-header">
                                        <span class="plan-name">Free</span>
                                        <span class="plan-price">$0/mo</span>
                                    </div>
                                    <ul class="plan-features">
                                        <li><i class="fas fa-check"></i> Basic features</li>
                                        <li><i class="fas fa-check"></i> Limited playlists</li>
                                        <li><i class="fas fa-check"></i> Standard quality</li>
                                    </ul>
                                </label>
                            </div>

                            <div class="plan-option" data-plan="premium">
                                <input type="radio" name="plan" id="planPremium" value="premium">
                                <label for="planPremium">
                                    <div class="plan-header">
                                        <span class="plan-name"><i class="fas fa-crown me-1"></i> Premium</span>
                                        <span class="plan-price">$9.99/mo</span>
                                    </div>
                                    <ul class="plan-features">
                                        <li><i class="fas fa-check"></i> All features</li>
                                        <li><i class="fas fa-check"></i> Unlimited playlists</li>
                                        <li><i class="fas fa-check"></i> High quality audio</li>
                                        <li><i class="fas fa-check"></i> Ad-free experience</li>
                                    </ul>
                                </label>
                            </div>

                            <div class="plan-option" data-plan="pro">
                                <input type="radio" name="plan" id="planPro" value="pro">
                                <label for="planPro">
                                    <div class="plan-header">
                                        <span class="plan-name"><i class="fas fa-star me-1"></i> Pro</span>
                                        <span class="plan-price">$19.99/mo</span>
                                    </div>
                                    <ul class="plan-features">
                                        <li><i class="fas fa-check"></i> Everything in Premium</li>
                                        <li><i class="fas fa-check"></i> Lossless audio</li>
                                        <li><i class="fas fa-check"></i> Early access features</li>
                                        <li><i class="fas fa-check"></i> Priority support</li>
                                    </ul>
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- Account Settings -->
                    <div class="form-card mb-3">
                        <div class="form-card-header">
                            <h5 class="mb-0"><i class="fas fa-cog me-2"></i>Account Settings</h5>
                        </div>
                        <div class="form-card-body">
                            <div class="setting-item">
                                <div class="setting-info">
                                    <label class="mb-0">Email Verified</label>
                                    <small class="text-secondary">Mark email as verified</small>
                                </div>
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" id="emailVerified">
                                </div>
                            </div>

                            <div class="setting-item">
                                <div class="setting-info">
                                    <label class="mb-0">Account Active</label>
                                    <small class="text-secondary">User can login</small>
                                </div>
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" id="accountActive" checked>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<script>

    toast.configure({
        closeButton: true,
        progressBar: true,
        position: 'top-right',
        duration: 3000,
        pauseOnHover: true,
        newestOnTop: true,
        maxToasts: 5
    });

  
    const urlParams = new URLSearchParams(window.location.search);
    const userId = urlParams.get('id');

    if (!userId) {
        toast.error('No user ID provided.', 'Error');
        setTimeout(() => window.location.href = 'users.php', 2000);
    }

    // Load existing user data
    function loadUserData() {
        const token = localStorage.getItem('token');
        $.ajax({
            url: `http://localhost:5000/api/admin/users/${userId}`,
            type: 'GET',
            xhrFields: {
                withCredentials: true
            },
            success: function (response) {
                if (response.success) {
                    const user = response.data;
                    $('#firstName').val(user.firstname);
                    $('#lastName').val(user.lastname);
                    $('#email').val(user.email);
                    $('#username').val(user.username);
                    $('#phone').val(user.phone);
                    $('#role').val(user.role);

                    // Account settings toggles
                    $('#emailVerified').prop('checked', !!user.email_verified);
                    $('#accountActive').prop('checked', !!user.is_active);

                    // Subscription plan
                    if (user.subscription_plan) {
                        $(`input[name="plan"][value="${user.subscription_plan}"]`).prop('checked', true);
                    }

                    // Profile image preview
                    if (user.profile_picture) {
                        const avatar = `http://localhost:5000/images/profile_pictures/${user.profile_picture}`;
                        $('#profilePreview').html(`<img src="${avatar}" alt="Profile" onerror="this.src='https://ui-avatars.com/api/?name=${user.username}&background=random'">`);
                    }
                } else {
                    toast.error('Failed to load user data.', 'Error');
                }
            },
            error: function (xhr) {
                const msg = xhr.responseJSON ? xhr.responseJSON.message : 'Failed to load user data.';
                toast.error(msg, 'Error');
            }
        });
    }

    loadUserData();

    // Profile image preview
    document.getElementById('profileImage').addEventListener('change', function (e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function (e) {
                const preview = document.getElementById('profilePreview');
                preview.innerHTML = `<img src="${e.target.result}" alt="Profile">`;
            };
            reader.readAsDataURL(file);
        }
    });

    // Password toggle
    function togglePassword(inputId) {
        const input = document.getElementById(inputId);
        const button = input.nextElementSibling;
        const icon = button.querySelector('i');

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

    // Submit — Update user
    $('#editUserForm').submit(function (e) {
        e.preventDefault();

        const password = $('#password').val();
        const confirmPassword = $('#confirmPassword').val();

        // Validate passwords match if provided
        if (password && password !== confirmPassword) {
            toast.error('Passwords do not match.', 'Error');
            return;
        }

        const payload = {
            firstname: $('#firstName').val(),
            lastname: $('#lastName').val(),
            email: $('#email').val(),
            username: $('#username').val(),
            phone: $('#phone').val(),
            role: $('#role').val(),
            email_verified: $('#emailVerified').is(':checked'),
            is_active: $('#accountActive').is(':checked'),
            subscription_plan: $('input[name="plan"]:checked').val()
        };

        // Only include password if user entered one
        if (password) {
            payload.password = password;
        }

        const token = localStorage.getItem('token');

        $.ajax({
            url: `http://localhost:5000/api/admin/users/${userId}`,
            type: 'PUT',
            contentType: 'application/json',
            xhrFields: {
                withCredentials: true
            },
            data: JSON.stringify(payload),
            success: function (response) {
                toast.success(response.message || 'User updated successfully', 'Success', {
                    duration: 3000
                });
                setTimeout(() => window.location.href = 'users.php', 2000);
            },
            error: function (xhr) {
                const msg = xhr.responseJSON ? xhr.responseJSON.message : 'Something went wrong';
                toast.error(msg, 'Error', {
                    duration: 3000
                });
            }
        });
    });

</script>

<?php include 'footer.php'; ?>
