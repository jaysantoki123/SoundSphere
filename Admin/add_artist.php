<?php
$page_title = "Add Artist - Admin Panel";
include 'check_session.php';
include 'header.php';
include '../layout-start.php';
?>

<?php include 'sidebar.php'; ?>
<script src="../validation/validation.js"></script>
<link rel="stylesheet" href="Admin css/add_artist.css">

<div class="main-content" id="mainContent">
    <?php include 'navbar.php'; ?>

    <!-- Add Artist Content -->
    <div class="container-fluid py-4">
        <div class="px-3 px-md-4">
            <!-- Page Header -->
            <div class="mb-4">

                <h2 class="text-white fw-bold mb-1">
                    <span class="gradient-text">Add New Artist</span>
                </h2>
                <p class="text-secondary mb-0">Add a new artist profile to your music platform.</p>
            </div>

            <div class="row g-4">
                <!-- Main Form -->
                <div class="col-lg-8">
                    <!-- Artist Profile -->
                    <div class="dashboard-card rounded-4 p-4 mb-4">
                        <div class="form-card-header">
                            <h5 class="mb-0 text-white fw-semibold"><i class="fas fa-microphone me-2"></i>Artist Profile
                            </h5>
                        </div>
                        <div class="form-card-body">
                            <form id="addArtistForm">
                                <!-- Images Section -->
                                <div class="row g-3 mb-4">
                                    <div class="col-md-6 ">
                                        <label class="form-label text-white mt-2">Profile Picture *</label>
                                        <div class="artist-image-upload ">
                                            <div class="artist-image-preview" id="profilePicPreview">
                                                <i class="fas fa-user-music"></i>
                                            </div>
                                            <input type="file" id="profileImage" accept="image/*" style="display: none;"
                                                data-validation="required fileSize fileType" data-filesize="100"
                                                data-filetype="jpg,jpeg,png,webp" name="profileImage">
                                            <p class="text-secondary mb-0 mt-2">Recommended: 500x500px, Max 5MB</p>
                                            <button type="button" class="btn-upload-profile"
                                                onclick="document.getElementById('profileImage').click()">
                                                <i class="fas fa-camera me-2"></i>Upload Photo
                                            </button>
                                            <span id="profileImage_error"></span>
                                        </div>

                                    </div>

                                    <div class="col-md-6 ">
                                        <label class="form-label text-white mt-2">Cover Image</label>
                                        <div class="artist-image-upload">
                                            <div class="artist-cover-preview" id="coverImagePreview">
                                                <i class="fas fa-image"></i>
                                            </div>

                                            <input type="file" id="coverImage" accept="image/*" style="display: none;"
                                                data-validation="required fileSize fileType" data-filesize="100"
                                                data-filetype="jpg,jpeg,png,webp" name="coverImage">
                                            <p class="text-secondary mb-0 mt-2">Recommended: 500x500px, Max 5MB</p>
                                            <button type="button" class="btn-upload-profile"
                                                onclick="document.getElementById('coverImage').click()">
                                                <i class="fas fa-camera me-2"></i>Upload Photo
                                            </button>
                                            <span id="coverImage_error"></span>
                                        </div>
                                    </div>
                                </div>

                                    <div class="row g-3">
                                        <!-- Artist Name -->
                                        <div class="col-md-8">
                                            <label class="form-label text-white fw-semibold">Artist Name *</label>
                                            <input type="text" class="form-control custom-input"
                                                placeholder="Enter artist name" data-validation="required alphabetic"
                                                name="artist_name" id="artist_name">
                                            <span id="artist_name_error"></span>
                                        </div>

                                        <!-- Stage Name -->
                                        <div class="col-md-4">
                                            <label class="form-label text-white fw-semibold">Stage Name</label>
                                            <input type="text" class="form-control custom-input" placeholder="aka..."
                                                data-validation="required alphabetic" name="stage">
                                            <span id="stage_error"></span>
                                        </div>

                                        <div class="col-md-12">
                                            <label class="form-label text-white fw-semibold">Genre *</label>
                                            <select class="form-select custom-input" id="primary_genre"
                                                name="primary_genre" data-validation="required select">
                                                <option value="">Select genre</option>
                                                <option value="pop">Pop</option>
                                                <option value="rock">Rock</option>
                                                <option value="electronic">Electronic</option>
                                                <option value="hiphop">Hip Hop</option>
                                                <option value="jazz">Jazz</option>
                                                <option value="classical">Classical</option>
                                                <option value="rnb">R&B</option>
                                                <option value="country">Country</option>
                                                <option value="indie">Indie</option>
                                            </select>
                                            <span id="primary_genre_error"></span>
                                        </div>


                                        <div class="col-md-6">
                                            <label class="form-label text-white fw-semibold">Country *</label>
                                            <select class="form-select custom-input" id="country" name="country"
                                                data-validation="required select">
                                                <option value="">Select country</option>
                                                <option value="US">United States</option>
                                                <option value="UK">United Kingdom</option>
                                                <option value="CA">Canada</option>
                                                <option value="AU">Australia</option>
                                                <option value="JP">Japan</option>
                                                <option value="KR">South Korea</option>
                                                <option value="IN">India</option>
                                            </select>
                                            <span id="country_error"></span>
                                        </div>

                                        <!-- City -->
                                        <div class="col-md-6">
                                            <label class="form-label text-white fw-semibold">City</label>
                                            <input type="text" class="form-control custom-input" id="city" name="city"
                                                placeholder="Enter city" data-validation="required alphabetic min max"
                                                data-min="2" data-max="50">
                                            <span id="city_error"></span>
                                        </div>

                                        <!-- Birth Date -->
                                        <div class="col-md-6">
                                            <label class="form-label text-white fw-semibold">Birth Date</label>
                                            <input type="date" class="form-control custom-input" id="birth_date"
                                                name="birth_date" data-validation="required">
                                            <span id="birthdate_error"></span>
                                        </div>

                                        <!-- Active Since -->
                                        <div class="col-md-6">
                                            <label class="form-label text-white fw-semibold">Active Since</label>
                                            <input type="number" class="form-control custom-input" id="active_since"
                                                name="active_since" placeholder="2020"
                                                data-validation="required number min max" 
                                                data-max="2024">
                                            <span id="active_since_error"></span>
                                        </div>

                                        <!-- Bio -->
                                        <div class="col-12">
                                            <label class="form-label text-white fw-semibold">Biography *</label>
                                            <textarea class="form-control custom-input" id="biography" name="biography"
                                                rows="5"
                                                placeholder="Write artist biography, background story, achievements..."
                                                data-validation="required min max" data-min="20"
                                                data-max="1000"></textarea>
                                            <span id="biography_error"></span>
                                        </div>

                                        <!-- Tags -->
                                        <div class="col-12">
                                            <label class="form-label text-white fw-semibold">Tags</label>
                                            <input type="text" class="form-control custom-input" id="tags" name="tags"
                                                placeholder="indie, alternative, singer-songwriter"
                                                data-validation="required max" data-max="150">
                                            <span id="tags_error"></span>
                                            <small class="text-secondary">Comma separated tags</small>
                                        </div>
                                    </div>

                                    <div class="d-flex gap-3 mt-4">
                                        <button type="submit" class="btn px-4 py-2 rounded-3 fw-semibold"
                                            style="background: linear-gradient(135deg, #ff7a18, #ffb347); color: white; border: none;">
                                            <i class="fas fa-plus me-2"></i>Add Artist
                                        </button>
                                        <button type="reset" class="btn px-4 py-2 rounded-3 fw-semibold"
                                            style="background: rgba(255, 255, 255, 0.06); color: white; border: 1px solid rgba(255, 255, 255, 0.1);">
                                            <i class="fas fa-redo me-2"></i>Reset
                                        </button>
                                        <a href="artists.php" class="btn px-4 py-2 rounded-3 fw-semibold"
                                            style="background: transparent; color: #aaa; border: 1px solid rgba(255, 255, 255, 0.1);">
                                            <i class="fas fa-times me-2"></i>Cancel
                                        </a>
                                    </div>
                            </form>
                        </div>
                    </div>

                    <!-- Social Media -->

                </div>

                <!-- Sidebar -->
                <div class="col-lg-4">
                    <!-- Verification -->
                    <div class="dashboard-card rounded-4 p-4 mb-4">
                        <div class="form-card-header">
                            <h5 class="mb-0 text-white fw-semibold"><i class="fas fa-check-circle me-2"></i>Verification
                            </h5>
                        </div>
                        <div class="form-card-body">
                            <div class="setting-item-compact">
                                <div>
                                    <label class="mb-2 mt-2 text-white">Verified Artist</label>
                                    <small class="text-secondary d-block">Show verified badge</small>
                                </div>
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" id="verifiedArtist">
                                </div>
                            </div>

                            <div class="setting-item-compact">
                                <div>
                                    <label class="mb-0 text-white">Featured</label>
                                    <small class="text-secondary d-block">Show in featured section</small>
                                </div>
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" id="featuredArtist">
                                </div>
                            </div>

                            <div class="setting-item-compact">
                                <div>
                                    <label class="mb-0 text-white">Active</label>
                                    <small class="text-secondary d-block">Artist is currently active</small>
                                </div>
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" id="activeArtist" checked>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Statistics (Read-only) -->
                    <div class="dashboard-card rounded-4 p-4 mb-4 mb-3">
                        <div class="form-card-header">
                            <h5 class="mb-0 text-white fw-semibold mb-3"><i
                                    class="fas fa-chart-line me-2"></i>Statistics</h5>
                        </div>
                        <div class="form-card-body">
                            <div class="stat-item-sidebar">
                                <div class="stat-icon-sidebar"
                                    style="background: linear-gradient(135deg, #ff7a18, #ffb347);">
                                    <i class="fas fa-music"></i>
                                </div>
                                <div>
                                    <div class="stat-value-sidebar">0</div>
                                    <div class="stat-label-sidebar">Total Songs</div>
                                </div>
                            </div>

                            <div class="stat-item-sidebar">
                                <div class="stat-icon-sidebar"
                                    style="background: linear-gradient(135deg, #8f4bff, #b794f6);">
                                    <i class="fas fa-compact-disc"></i>
                                </div>
                                <div>
                                    <div class="stat-value-sidebar">0</div>
                                    <div class="stat-label-sidebar">Albums</div>
                                </div>
                            </div>

                            <div class="stat-item-sidebar">
                                <div class="stat-icon-sidebar"
                                    style="background: linear-gradient(135deg, #22C55E, #4ade80);">
                                    <i class="fas fa-users"></i>
                                </div>
                                <div>
                                    <div class="stat-value-sidebar">0</div>
                                    <div class="stat-label-sidebar">Followers</div>
                                </div>
                            </div>

                            <div class="stat-item-sidebar">
                                <div class="stat-icon-sidebar"
                                    style="background: linear-gradient(135deg, #3B82F6, #60A5FA);">
                                    <i class="fas fa-play-circle"></i>
                                </div>
                                <div>
                                    <div class="stat-value-sidebar">0</div>
                                    <div class="stat-label-sidebar">Total Plays</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Additional Info -->

                </div>
            </div>

         
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>

    // Profile image preview
    document.getElementById('profileImage').addEventListener('change', function (e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function (e) {
                const preview = document.getElementById('profilePicPreview');
                preview.innerHTML = `<img src="${e.target.result}" alt="Profile" style="width:100%;height:100%;object-fit:cover;border-radius:inherit;">`;
            };
            reader.readAsDataURL(file);
        }
    });

    // Cover image preview
    document.getElementById('coverImage').addEventListener('change', function (e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function (e) {
                const preview = document.getElementById('coverImagePreview');
                preview.innerHTML = `<img src="${e.target.result}" alt="Cover" style="width:100%;height:100%;object-fit:cover;border-radius:inherit;">`;
            };
            reader.readAsDataURL(file);
        }
    });

    // Make previews clickable
    document.getElementById('profilePicPreview').addEventListener('click', function () {
        document.getElementById('profileImage').click();
    });

    document.getElementById('coverImagePreview').addEventListener('click', function () {
        document.getElementById('coverImage').click();
    });

    // Form Submission
    $('#addArtistForm').on('submit', function (e) {
        e.preventDefault();

        const formData = new FormData();
        formData.append('artist_name', $('#artist_name').val());
        formData.append('bio', $('#biography').val());
        formData.append('country', $('#country').val());
        formData.append('genres', $('#primary_genre').val());
        formData.append('is_verified', $('#verifiedArtist').is(':checked') ? 1 : 0);
        formData.append('is_active', $('#activeArtist').is(':checked') ? 1 : 0);

        // Append file uploads
        const profileFile = document.getElementById('profileImage').files[0];
        const coverFile = document.getElementById('coverImage').files[0];
        if (profileFile) formData.append('profileImage', profileFile);
        if (coverFile) formData.append('coverImage', coverFile);

        $.ajax({
            url: 'http://localhost:5000/api/admin/artists',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            xhrFields: {
                withCredentials: true
            },
            success: function (response) {
                if (response.success) {
                    alert(response.message || 'Artist added successfully!');
                    window.location.href = 'artists.php';
                } else {
                    alert(response.message || 'Error adding artist.');
                }
            },
            error: function (xhr) {
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    alert(xhr.responseJSON.message);
                } else {
                    alert('An error occurred while adding the artist.');
                }
            }
        });
    });

</script>

<?php include '../musicplayer.php'; ?>
<?php include 'footer.php'; ?>
