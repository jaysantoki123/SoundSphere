<?php
$page_title = "Albums - Admin Panel";
include 'check_session.php';
include 'header.php';
include '../layout-start.php';
?>

<?php include 'sidebar.php'; ?>
<link rel="stylesheet" href="../css/profile.css">
<script src="../validation/validation.js"></script>
<!-- Main Content -->
<div class="main-content" id="mainContent">
    <?php include 'navbar.php'; ?>

    <!-- Profile Content -->
    <div class="container-fluid py-4">
        <div class="px-3 px-md-4">

            <!-- Settings Tabs -->
            <div class="settings-tabs-container">
                <div class="settings-tabs">
                    <button class="settings-tab active" data-tab="profile-view">
                        <i class="fas fa-user me-2"></i>Profile
                    </button>
                    <button class="settings-tab" data-tab="edit-profile">
                        <i class="fas fa-edit me-2"></i>Edit Profile
                    </button>
                    <button class="settings-tab" data-tab="change-password">
                        <i class="fas fa-lock me-2"></i>Change Password
                    </button>
                </div>
            </div>

            <!-- Tab Content Container -->
            <div class="settings-tab-content">

                <!-- Profile View Tab -->
                <div class="settings-panel active" id="profile-view">
                    <!-- Profile Header -->
                    <div class="profile-header-simple">
                        <div class="profile-card">
                            <div class="profile-avatar-simple">
                                <img id="displayAvatar" src="https://i.pravatar.cc/200?img=33" alt="John Doe">
                            </div>
                            <div class="profile-details">
                                <h1 id="displayName" class="profile-name-simple">John Doe</h1>
                                <p id="displayUsername" class="text-secondary mb-2" style="font-size: 1rem;">johndoe</p>
                                <p id="displayBio" class="text-secondary mb-3"
                                    style="font-size: 0.9rem; font-style: italic;">No bio yet</p>
                                <div class="profile-info-items">
                                    <div class="info-item">
                                        <i class="fas fa-envelope"></i>
                                        <span id="displayEmail">john.doe@example.com</span>
                                    </div>
                                    <div class="info-item">
                                        <i class="fas fa-phone"></i>
                                        <span id="displayPhone">+1 (555) 123-4567</span>
                                    </div>
                                    <div class="info-item">
                                        <i class="fas fa-map-marker-alt"></i>
                                        <span id="displayLocation">New York, USA</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Stats Cards -->
                        <div class="stats-cards">
                            <div class="stat-card">
                                <div class="stat-icon">
                                    <i class="fas fa-heart"></i>
                                </div>
                                <div class="stat-content">
                                    <div class="stat-number-simple" id="totalLikedCount">0</div>
                                    <div class="stat-label-simple">Liked Songs</div>
                                </div>
                            </div>

                            <div class="stat-card">
                                <div class="stat-icon playlist-icon">
                                    <i class="fas fa-list"></i>
                                </div>
                                <div class="stat-content">
                                    <div class="stat-number-simple" id="totalPlaylistCount">0</div>
                                    <div class="stat-label-simple">Playlists</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Content Sections -->
                    <div class="row g-4 mt-3">
                        <!-- Liked Songs -->
                        <div class="col-lg-6">
                            <div class="content-section">
                                <div class="section-title">
                                    <h2>
                                        <i class="fas fa-heart me-2"></i>
                                        Recently Liked Songs
                                    </h2>
                                    <a href="likedSong.php" class="view-all-link">View All</a>
                                </div>
                                <div class="songs-list" id="recentlyLikedSongs">
                                    <div class="text-center py-4 text-secondary">Loading liked songs...</div>
                                </div>
                            </div>
                        </div>

                        <!-- My Playlists -->
                        <div class="col-lg-6">
                            <div class="content-section">
                                <div class="section-title">
                                    <h2>
                                        <i class="fas fa-list me-2"></i>
                                        My Playlists
                                    </h2>
                                    <a href="playlist.php" class="view-all-link">View All</a>
                                </div>
                                <div class="playlists-list" id="myPlaylists">
                                    <div class="text-center py-4 text-secondary">Loading playlists...</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- End Content Sections -->

                </div>
                <!-- End Profile View Tab -->

                <!-- Edit Profile Tab -->
                <div class="settings-panel" id="edit-profile">
                    <div class="row g-4">
                        <!-- Edit Profile Form -->
                        <div class="col-lg-8">
                            <div class="settings-card">
                                <div class="settings-card-header">
                                    <h2><i class="fas fa-user-edit me-2"></i>Edit Profile</h2>
                                    <p>Update your profile information</p>
                                </div>
                                <form id="editProfileForm" class="settings-form">
                                    <div class="row g-3">
                                        <!-- Profile Picture -->
                                        <div class="col-12">
                                            <label class="settings-label">Profile Picture</label>
                                            <div class="avatar-upload">
                                                <img src="https://i.pravatar.cc/200?img=33" alt="Profile"
                                                    id="avatarPreview" class="avatar-upload-preview">
                                                <div class="avatar-upload-actions">
                                                    <input type="file" id="profileImage" accept="image/*"
                                                        style="display: none;" data-validation="fileSize fileType"
                                                        data-filesize="5120" data-filetype="jpg,jpeg,png,webp"
                                                        name="profileImage">
                                                    <button type="button" class="btn-upload"
                                                        onclick="document.getElementById('profileImage').click()">
                                                        <i class="fas fa-camera me-2"></i>Change
                                                        Photo
                                                    </button>
                                                    <p class="avatar-upload-hint">JPG, PNG or GIF. Max 5MB</p>
                                                    <span id="profileImage_error"></span>
                                                </div>
                                            </div>
                                        </div>


                                        <div class="col-md-6">
                                            <label for="fullName" class="settings-label">First Name</label>
                                            <input type="text" id="fullName" class="settings-input"
                                                placeholder="John Doe" data-validation="required min max alphabetic"
                                                data-min="2" data-max="100" name="firstName">
                                            <span id="firstName_error"></span>
                                        </div>


                                        <div class="col-md-6">
                                            <label for="lastName" class="settings-label">Last Name</label>
                                            <input type="text" id="lastName" class="settings-input"
                                                placeholder="johndoe" data-validation="required min max alphabetic"
                                                data-min="2" data-max="100" name="lastName">
                                            <span id="lastName_error"></span>
                                        </div>

                                        <div class="col-md-6">
                                            <label for="username" class="settings-label">Username</label>
                                            <input type="text" id="username" class="settings-input"
                                                placeholder="johndoe" data-validation="required min max alphabetic"
                                                data-min="2" data-max="100" name="username">
                                            <span id="username_error"></span>
                                        </div>

                                        <!-- Email -->
                                        <div class="col-md-6">
                                            <label for="emailEdit" class="settings-label">Email Address</label>
                                            <input type="email" id="emailEdit" class="settings-input" name="email"
                                                placeholder="john.doe@example.com" data-validation="required email">
                                            <span id="email_error"></span>
                                        </div>

                                        <!-- Phone -->
                                        <div class="col-md-6">
                                            <label for="phoneEdit" class="settings-label">Phone Number</label>
                                            <input type="tel" id="phoneEdit" class="settings-input" name="phone"
                                                placeholder="+1 (555) 123-4567"
                                                data-validation="required number min max" data-min="10" data-max="10">
                                            <span id="phone_error"></span>
                                        </div>

                                        <div class="col-md-6">
                                            <label for="bio" class="settings-label">Bio</label>
                                            <input type="text" id="bio" class="settings-input" name="bio"
                                                placeholder="Bio" data-validation="required min max" data-min="10"
                                                data-max="10">
                                            <span id="bio_error"></span>
                                        </div>

                                        <div class="col-md-6">
                                            <label class="settings-label">Date of Birth *</label>
                                            <input type="date" class="settings-input" id="date_of_birth"
                                                name="date_of_birth" data-validation="required">
                                            <span id="date_of_birth_error"></span>
                                        </div>


                                        <div class="col-md-6">
                                            <label class="settings-label">Gender *</label>
                                            <select class="settings-input" id="gender" name="gender"
                                                data-validation="required select">
                                                <option value="">Select Gender</option>
                                                <option value="Male">Male</option>
                                                <option value="Female">Female</option>
                                                <option value="Other">Other</option>
                                            </select>
                                            <span id="gender_error"></span>
                                        </div>

                                        <div class="col-md-6">
                                            <label class="settings-label">Country *</label>
                                            <select class="settings-input" id="country" name="country"
                                                data-validation="required select">
                                                <option value="">Select Country</option>
                                                <option value="India">India</option>
                                                <option value="USA">USA</option>
                                                <option value="UK">UK</option>
                                                <option value="Canada">Canada</option>
                                                <option value="Australia">Australia</option>
                                                <option value="New Zealand">New Zealand</option>
                                                <option value="Other">Other</option>
                                            </select>
                                            <span id="country_error"></span>
                                        </div>



                                        <div class="col-md-6">
                                            <label class="form-label text-white fw-semibold">City *</label>
                                            <input type="text" id="city" class="settings-input" name="city"
                                                placeholder="Enter your city" data-validation="required">
                                            <span id="city_error"></span>
                                        </div>


                                        <div class="col-12">
                                            <div class="settings-actions">
                                                <button type="submit" class="btn-settings-save">
                                                    <i class="fas fa-save me-2"></i>Save Changes
                                                </button>
                                                <button type="button" class="btn-settings-cancel"
                                                    onclick="switchTab('profile-view')">Cancel</button>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>

                        <!-- Profile Tips Sidebar -->
                        <div class="col-lg-4">
                            <div class="info-sidebar">
                                <div class="info-card">
                                    <div class="info-icon">
                                        <i class="fas fa-lightbulb"></i>
                                    </div>
                                    <h3>Profile Tips</h3>
                                    <ul class="info-list">
                                        <li>
                                            <i class="fas fa-check-circle"></i>
                                            <span>Use a clear profile photo that represents you</span>
                                        </li>
                                        <li>
                                            <i class="fas fa-check-circle"></i>
                                            <span>Keep your email updated for notifications</span>
                                        </li>
                                        <li>
                                            <i class="fas fa-check-circle"></i>
                                            <span>Add a bio to tell others about your music taste</span>
                                        </li>
                                        <li>
                                            <i class="fas fa-check-circle"></i>
                                            <span>Complete all fields for better profile visibility</span>
                                        </li>
                                    </ul>
                                </div>

                                <div class="info-card mt-3">
                                    <div class="info-icon purple">
                                        <i class="fas fa-user-shield"></i>
                                    </div>
                                    <h3>Privacy & Security</h3>
                                    <p class="info-text">Your email and phone number are private and will never be
                                        shared with other users.</p>
                                    <p class="info-text">Only your name, username, and bio are visible to others.</p>
                                </div>

                                <div class="info-card mt-3">
                                    <div class="info-icon green">
                                        <i class="fas fa-chart-line"></i>
                                    </div>
                                    <h3>Your Stats</h3>
                                    <div class="mini-stats">
                                        <div class="mini-stat-item">
                                            <span class="mini-stat-value" id="displayListeningTime">0h</span>
                                            <span class="mini-stat-label">Listening Time</span>
                                        </div>
                                        <div class="mini-stat-item">
                                            <span class="mini-stat-value" id="displaySongsPlayed">0</span>
                                            <span class="mini-stat-label">Songs Played</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- End Edit Profile Tab -->

                <!-- Change Password Tab -->
                <div class="settings-panel" id="change-password">
                    <div class="row g-4">
                        <!-- Change Password Form -->
                        <div class="col-lg-8">
                            <div class="settings-card">
                                <div class="settings-card-header">
                                    <h2><i class="fas fa-key me-2"></i>Change Password</h2>
                                    <p>Update your password to keep your account secure</p>
                                </div>
                                <form id="changePasswordForm" class="settings-form">
                                    <div class="row g-3">
                                        <!-- Current Password -->
                                        <div class="col-12">
                                            <label for="currentPassword" class="settings-label">Current Password</label>
                                            <div class="password-input-group">
                                                <input type="password" id="currentPassword" class="settings-input"
                                                    placeholder="Enter current password"
                                                    data-validation="required strongPassword" name="oldPassword">
                                                <button type="button" class="btn-toggle-password"
                                                    onclick="togglePassword('currentPassword')">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                            </div>
                                            <span id="oldPassword_error"></span>
                                        </div>

                                        <!-- New Password -->
                                        <div class="col-12">
                                            <label for="newPassword" class="settings-label">New Password</label>
                                            <div class="password-input-group">
                                                <input type="password" id="newPassword" class="settings-input"
                                                    placeholder="Enter new password"
                                                    data-validation="required strongPassword" name="password">
                                                <button type="button" class="btn-toggle-password"
                                                    onclick="togglePassword('newPassword')">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                            </div>
                                            <div class="password-requirements">
                                                <p class="password-req-title">Password must contain:</p>
                                                <ul class="password-req-list">
                                                    <li id="req-length"><i class="fas fa-circle"></i> At least 8
                                                        characters</li>
                                                    <li id="req-uppercase"><i class="fas fa-circle"></i> One uppercase
                                                        letter</li>
                                                    <li id="req-lowercase"><i class="fas fa-circle"></i> One lowercase
                                                        letter</li>
                                                    <li id="req-number"><i class="fas fa-circle"></i> One number</li>
                                                    <li id="req-special"><i class="fas fa-circle"></i> One special
                                                        character</li>
                                                </ul>
                                            </div>
                                            <span id="password_error"></span>
                                        </div>

                                        <!-- Confirm Password -->
                                        <div class="col-12">
                                            <label for="confirmPassword" class="settings-label">Confirm New
                                                Password</label>
                                            <div class="password-input-group">
                                                <input type="password" id="confirmPassword" class="settings-input"
                                                    placeholder="Confirm new password" name="confirmPassword"
                                                    data-validation="required confirmPassword">
                                                <button type="button" class="btn-toggle-password"
                                                    onclick="togglePassword('confirmPassword')">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                            </div>

                                            <span id="confirmPassword_error"></span>
                                        </div>

                                        <!-- Submit Buttons -->
                                        <div class="col-12">
                                            <div class="settings-actions">
                                                <button type="submit" class="btn-settings-save">
                                                    <i class="fas fa-lock me-2"></i>Update Password
                                                </button>
                                                <button type="button" class="btn-settings-cancel"
                                                    onclick="switchTab('profile-view')">Cancel</button>

                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>

                        <!-- Security Tips Sidebar -->
                        <div class="col-lg-4">
                            <div class="info-sidebar">
                                <div class="info-card">
                                    <div class="info-icon red">
                                        <i class="fas fa-shield-alt"></i>
                                    </div>
                                    <h3>Security Tips</h3>
                                    <ul class="info-list">
                                        <li>
                                            <i class="fas fa-check-circle"></i>
                                            <span>Use a unique password you don't use elsewhere</span>
                                        </li>
                                        <li>
                                            <i class="fas fa-check-circle"></i>
                                            <span>Mix uppercase, lowercase, numbers & symbols</span>
                                        </li>
                                        <li>
                                            <i class="fas fa-check-circle"></i>
                                            <span>Avoid using personal information</span>
                                        </li>
                                        <li>
                                            <i class="fas fa-check-circle"></i>
                                            <span>Change your password regularly</span>
                                        </li>
                                    </ul>
                                </div>



                                <div class="info-card mt-3">
                                    <div class="info-icon blue">
                                        <i class="fas fa-info-circle"></i>
                                    </div>
                                    <h3>Need Help?</h3>
                                    <p class="info-text">If you've forgotten your current password, you can reset it
                                        using the "Forgot Password" option on the login page.</p>
                                    <a href="#" class="info-link">
                                        <i class="fas fa-arrow-right me-2"></i>Reset Password
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- End Change Password Tab -->

            </div>
            <!-- End Tab Content Container -->
        </div>
        <script>
            const currentUserId = <?php echo isset($_SESSION['user']['id']) ? $_SESSION['user']['id'] : 'null'; ?>;
            const currentUserToken = '<?php echo isset($_SESSION['token']) ? $_SESSION['token'] : ''; ?>';
        </script>
        <script src="profile.js"></script>
        <?php include_once '../musicplayer.php'; ?>
        <?php include 'footer.php'; ?>