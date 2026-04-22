<?php
$page_title = "Edit Song - Admin Panel";
include 'check_session.php';
include 'header.php';
include '../layout-start.php'
?>

<?php include 'sidebar.php'; ?>
<script src="../validation/validation.js"></script>
<link rel="stylesheet" href="Admin css/add_song.css">

<div class="main-content" id="mainContent">
    <?php include 'navbar.php'; ?>

    <div class="container-fluid py-4">
        <div class="px-3 px-md-4">
            <div class="mb-4">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <a href="songs.php" class="text-secondary">
                        <i class="fas fa-arrow-left"></i> Back to Songs
                    </a>
                </div>
                <h2 class="text-white fw-bold mb-1">
                    <span class="gradient-text">Edit Song</span>
                </h2>
                <p class="text-secondary mb-0">Update song details and files.</p>
            </div>

            <form id="addSongForm" enctype="multipart/form-data">
                <div class="row">
                    <div class="col-lg-8">
                        <div class="dashboard-card rounded-4 p-4 mb-4">
                            <h5 class="text-white mb-4 fw-semibold">
                                <i class="fas fa-music me-2 gradient-text"></i>
                                Song Information
                            </h5>

                            <div class="mb-4">
                                <label class="form-label text-white fw-semibold">Song Title *</label>
                                <input type="text" name="songTitle" id="songTitle" class="form-control custom-input"
                                    placeholder="Enter song title" data-validation="required">
                                <span id="songTitle_error"></span>
                            </div>

                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <label class="form-label text-white fw-semibold">Artist *</label>
                                    <select name="artist_id" id="artistId" class="form-select custom-input"
                                        data-validation="required select">
                                        <option value="">Select Artist</option>
                                        <!-- Populated dynamically -->
                                    </select>
                                    <span id="artistId_error"></span>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label text-white fw-semibold">Album</label>
                                    <select class="form-select custom-input" name="album_id" id="albumId">
                                        <option value="">Select Album (Optional)</option>
                                        <!-- Populated dynamically -->
                                    </select>
                                    <span id="albumId_error"></span>
                                </div>
                            </div>

                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <label class="form-label text-white fw-semibold">Genre</label>
                                    <select name="genre" id="genre" class="form-select custom-input">
                                        <option value="">Select Genre</option>
                                        <option value="pop">Pop</option>
                                        <option value="rock">Rock</option>
                                        <option value="jazz">Jazz</option>
                                        <option value="electronic">Electronic</option>
                                        <option value="hiphop">Hip Hop</option>
                                        <option value="classical">Classical</option>
                                        <option value="country">Country</option>
                                        <option value="rnb">R&B</option>
                                    </select>
                                    <span id="genre_error"></span>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label text-white fw-semibold">Duration (seconds)</label>
                                    <input type="number" name="duration" id="duration" class="form-control custom-input"
                                        placeholder="e.g. 225">
                                    <span id="duration_error"></span>
                                </div>
                            </div>

                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <label class="form-label text-white fw-semibold">Language</label>
                                    <input type="text" name="language" id="language" class="form-control custom-input"
                                        placeholder="e.g. English" value="English">
                                    <span id="language_error"></span>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label text-white fw-semibold">Track Number</label>
                                    <input type="number" name="track_number" id="trackNumber" class="form-control custom-input"
                                        placeholder="e.g. 1">
                                    <span id="trackNumber_error"></span>
                                </div>
                            </div>

                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <label class="form-label text-white fw-semibold">Mood</label>
                                    <select name="mood" id="mood" class="form-select custom-input">
                                        <option value="">Select Mood</option>
                                        <option value="happy">Happy</option>
                                        <option value="sad">Sad</option>
                                        <option value="energetic">Energetic</option>
                                        <option value="calm">Calm</option>
                                        <option value="romantic">Romantic</option>
                                        <option value="dark">Dark</option>
                                        <option value="uplifting">Uplifting</option>
                                    </select>
                                    <span id="mood_error"></span>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label text-white fw-semibold">Price Type</label>
                                    <select name="price_type" id="priceType" class="form-select custom-input">
                                        <option value="free">Free</option>
                                        <option value="premium">Premium</option>
                                        <option value="paid">Paid</option>
                                    </select>
                                    <span id="priceType_error"></span>
                                </div>
                            </div>

                            <div class="row mb-4" id="priceRow" style="display: none;">
                                <div class="col-md-6">
                                    <label class="form-label text-white fw-semibold">Price ($)</label>
                                    <input type="number" step="0.01" name="price" id="price" class="form-control custom-input"
                                        placeholder="e.g. 1.99" value="0.00">
                                    <span id="price_error"></span>
                                </div>
                            </div>

                             <div class="dashboard-card rounded-4 p-4 mb-4">
                            <h5 class="text-white mb-4 fw-semibold">
                                <i class="fas fa-cog me-2" style="color: #22C55E;"></i>
                                Song Settings
                            </h5>

                            <div class="mb-3">
                                <label class="form-label text-white fw-semibold">Status</label>
                                <select name="status" id="status" class="form-select custom-input">
                                    <option value="draft">Draft</option>
                                    <option value="published">Published</option>
                                    <option value="archived">Archived</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label text-white fw-semibold">Visibility</label>
                                <select name="visibility" id="visibility" class="form-select custom-input">
                                    <option value="public">Public</option>
                                    <option value="private">Private</option>
                                    <option value="unlisted">Unlisted</option>
                                </select>
                            </div>

                            <div class="d-flex justify-content-between align-items-center mb-3 p-2 rounded" style="background: rgba(255,255,255,0.03);">
                                <div>
                                    <label class="text-white mb-0 fw-semibold">Featured</label>
                                    <small class="text-secondary d-block">Show in featured section</small>
                                </div>
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" id="isFeatured">
                                </div>
                            </div>

                            <div class="d-flex justify-content-between align-items-center p-2 rounded" style="background: rgba(255,255,255,0.03);">
                                <div>
                                    <label class="text-white mb-0 fw-semibold">Explicit</label>
                                    <small class="text-secondary d-block">Contains explicit content</small>
                                </div>
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" id="isExplicit">
                                </div>
                            </div>
                        </div>

                            <div class="d-flex gap-3 mt-4">
                                <button type="submit" class="btn px-4 py-2 rounded-3 fw-semibold"
                                    style="background: linear-gradient(135deg, #ff7a18, #ffb347); color: white; border: none;"
                                    id="submitBtn">
                                    <i class="fas fa-save me-2"></i>Update Song
                                </button>
                                <button type="reset" class="btn px-4 py-2 rounded-3 fw-semibold"
                                    style="background: rgba(255, 255, 255, 0.06); color: white; border: 1px solid rgba(255, 255, 255, 0.1);"
                                    onclick="resetAllUploads()">
                                    <i class="fas fa-redo me-2"></i>Reset
                                </button>
                                <a href="songs.php" class="btn px-4 py-2 rounded-3 fw-semibold"
                                    style="background: transparent; color: #aaa; border: 1px solid rgba(255, 255, 255, 0.1);">
                                    <i class="fas fa-times me-2"></i>Cancel
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4">
                        <!-- Audio File Upload -->
                        <div class="dashboard-card rounded-4 p-4 mb-4">
                            <h5 class="text-white mb-4 fw-semibold">
                                <i class="fas fa-file-audio me-2" style="color: #8f4bff;"></i>
                                Audio File *
                            </h5>

                            <div class="upload-area text-center p-4 rounded-3 mb-3" id="audioUploadArea">
                                <i class="fas fa-cloud-upload-alt mb-3" style="font-size: 48px; color: #8f4bff;"></i>
                                <p class="text-white mb-2">Drag & Drop or Click to Upload</p>
                                <p class="text-secondary small mb-3">MP3, WAV, FLAC (Max 50MB)</p>
                                <input type="file" name="audio_file" id="audioFile" accept="audio/*" class="d-none">
                                <button type="button" class="btn btn-sm px-3 py-2 rounded-3"
                                    style="background: rgba(143, 75, 255, 0.15); color: #8f4bff; border: none;"
                                    onclick="document.getElementById('audioFile').click()">
                                    Choose File
                                </button>
                            </div>
                            <span id="audio_file_error" class="text-danger small"></span>
                            <div id="audioFileInfo"
                                class="d-none align-items-center justify-content-between p-2 rounded"
                                style="background: rgba(143, 75, 255, 0.1);">
                                <div class="text-success small text-truncate" id="audioFileName"></div>
                                <button type="button" class="btn btn-link text-danger p-0 ms-2" onclick="removeAudio()">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Cover Image Upload -->
                        <div class="dashboard-card rounded-4 p-4 mb-4">
                            <h5 class="text-white mb-4 fw-semibold">
                                <i class="fas fa-image me-2" style="color: #ff4f6d;"></i>
                                Cover Image
                            </h5>

                            <div class="upload-area text-center p-4 rounded-3 mb-3" id="imageUploadArea">
                                <div id="imagePreview" class="position-relative mb-3" style="display: none;">
                                    <img id="previewImg" src="" alt="Preview" class="img-fluid rounded-3"
                                        style="max-height: 200px;">
                                    <button type="button"
                                        class="btn btn-danger btn-sm position-absolute top-0 end-0 m-2 rounded-circle shadow-sm"
                                        style="width: 30px; height: 30px; padding: 0;" onclick="removeImage(event)">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </div>

                                <div id="imagePlaceholder">
                                    <i class="fas fa-image mb-3" style="font-size: 48px; color: #ff4f6d;"></i>
                                    <p class="text-white mb-2">Drag & Drop or Click to Upload</p>
                                    <p class="text-secondary small mb-3">JPG, PNG (Recommended: 1000x1000px)</p>
                                    <input type="file" name="cover_image" id="coverImage" accept="image/*"
                                        class="d-none">
                                    <button type="button" class="btn btn-sm px-3 py-2 rounded-3"
                                        style="background: rgba(255, 79, 109, 0.15); color: #ff4f6d; border: none;"
                                        onclick="document.getElementById('coverImage').click()">
                                        Choose Image
                                    </button>
                                </div>
                            </div>
                            <span id="cover_image_error" class="text-danger small"></span>
                        </div>

                        <div class="dashboard-card rounded-4 p-4 mb-4">
                            <h5 class="text-white mb-4 fw-semibold">
                                <i class="fas fa-file-alt me-2" style="color: #0dcaf0;"></i>
                                Lyrics File
                            </h5>

                            <div class="upload-area text-center p-4 rounded-3 mb-3" id="lyricsUploadArea">
                                <i class="fas fa-file-upload mb-3" style="font-size: 48px; color: #0dcaf0;"></i>
                                <p class="text-white mb-2">Drag & Drop or Click to Upload</p>
                                <p class="text-secondary small mb-3">LRC, TXT (Max 5MB)</p>
                                <input type="file" name="lyrics_file" id="lyricsFile" accept=".lrc,.txt" class="d-none"
                                    data-validation="required">
                                <button type="button" class="btn btn-sm px-3 py-2 rounded-3"
                                    style="background: rgba(13, 202, 240, 0.15); color: #0dcaf0; border: none;"
                                    onclick="document.getElementById('lyricsFile').click()">
                                    Choose File
                                </button>
                            </div>
                            <span id="lyrics_file_error"></span>
                            <div id="lyricsFileInfo"
                                class="d-none align-items-center justify-content-between p-2 rounded"
                                style="background: rgba(13, 202, 240, 0.1);">
                                <div class="text-info small text-truncate" id="lyricsFileName"></div>
                                <button type="button" class="btn btn-link text-danger p-0 ms-2"
                                    onclick="removeLyrics()">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Song Settings -->
                       

                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    /* Custom Input Styles */
    .custom-input {
        background: rgba(255, 255, 255, 0.06);
        border: 1px solid rgba(255, 255, 255, 0.1);
        color: white;
        padding: 12px 16px;
        border-radius: 10px;
        transition: all 0.3s ease;
    }

    .custom-input:focus {
        background: rgba(255, 255, 255, 0.08);
        border-color: #ff7a18;
        color: white;
        box-shadow: 0 0 0 0.2rem rgba(255, 122, 24, 0.25);
    }

    .custom-input::placeholder {
        color: #666;
    }

    .custom-input option {
        background: #1a1a1a;
        color: white;
    }

    /* Upload Area */
    .upload-area {
        background: rgba(255, 255, 255, 0.03);
        border: 2px dashed rgba(255, 255, 255, 0.2);
        transition: all 0.3s ease;
        cursor: pointer;
    }

    .upload-area:hover {
        background: rgba(255, 255, 255, 0.06);
        border-color: #ff7a18;
    }

    .upload-area.dragover {
        background: rgba(255, 122, 24, 0.1);
        border-color: #ff7a18;
    }

    /* Form Check */
    .form-check-input:checked {
        background-color: #ff7a18;
        border-color: #ff7a18;
    }

    /* Buttons Hover */
    .btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(255, 122, 24, 0.3);
    }
</style>

<script>
    const API_URL = 'http://localhost:5000/api/admin/songs';
    const currentSongId = new URLSearchParams(window.location.search).get('id');

    // Configure toast
    toast.configure({
        closeButton: true,
        progressBar: true,
        position: 'top-right',
        duration: 3000,
        pauseOnHover: true,
        newestOnTop: true,
        maxToasts: 5
    });

    // ===========================
    // Load Data on page load
    // ===========================
    $(document).ready(function() {
        if (!currentSongId) {
            toast.error('Invalid Song ID', 'Error');
            setTimeout(() => window.location.href = 'songs.php', 1500);
            return;
        }

        Promise.all([loadArtists(), loadAlbums()]).finally(() => {
            fetchSongDetails();
        });

        // Show/hide price field based on price_type
        $('#priceType').on('change', function() {
            if ($(this).val() === 'paid') {
                $('#priceRow').show();
            } else {
                $('#priceRow').hide();
                $('#price').val('0.00');
            }
        });
    });

    function loadArtists() {
        return $.ajax({
            url: 'http://localhost:5000/api/artists',
            type: 'GET',
            data: { limit: 1000 },
            success: function(response) {
                if (response.success && response.artists) {
                    const select = $('#artistId');
                    response.artists.forEach(function(artist) {
                        select.append(`<option value="${artist.artist_id}">${artist.artist_name}</option>`);
                    });
                }
            },
            error: function(err) {
                console.error('Error loading artists:', err);
            }
        });
    }

    function loadAlbums() {
        return $.ajax({
            url: 'http://localhost:5000/api/albums',
            type: 'GET',
            data: { limit: 1000 },
            success: function(response) {
                if (response.success && response.albums) {
                    const select = $('#albumId');
                    response.albums.forEach(function(album) {
                        select.append(`<option value="${album.album_id}">${album.album_title}</option>`);
                    });
                }
            },
            error: function(err) {
                console.error('Error loading albums:', err);
            }
        });
    }

    function fetchSongDetails() {
        $.ajax({
            url: `${API_URL}/${currentSongId}`,
            type: 'GET',
            xhrFields: { withCredentials: true },
            success: function(response) {
                if (response.success && response.data) {
                    const song = response.data;
                    $('#songTitle').val(song.song_title);
                    $('#artistId').val(song.artist_id);
                    $('#albumId').val(song.album_id);
                    $('#genre').val(song.genre);
                    $('#duration').val(song.duration);
                    $('#language').val(song.language);
                    $('#trackNumber').val(song.track_number);
                    $('#mood').val(song.mood);
                    $('#status').val(song.status);
                    $('#visibility').val(song.visibility);
                    $('#priceType').val(song.price_type).trigger('change');
                    $('#price').val(song.price);
                    
                    $('#isFeatured').prop('checked', song.is_featured == 1);
                    $('#isExplicit').prop('checked', song.is_explicit == 1);

                    // Pre-fill existing files UI correctly
                    if (song.audio_file) {
                        $('#audioFileName').html(`<i class="fas fa-file-audio me-2"></i>${song.audio_file}`);
                        $('#audioFileInfo').removeClass('d-none').addClass('d-flex');
                        $('#audioUploadArea').hide();
                    }
                    if (song.cover_image) {
                        $('#previewImg').attr('src', `../SoundSphere_backend/images/song_covers/${song.cover_image}`);
                        $('#imagePreview').show();
                        $('#imagePlaceholder').hide();
                    }
                    if (song.lyrics_file) {
                        $('#lyricsFileName').html(`<i class="fas fa-file-alt me-2"></i>${song.lyrics_file}`);
                        $('#lyricsFileInfo').removeClass('d-none').addClass('d-flex');
                        $('#lyricsUploadArea').hide();
                    }
                }
            },
            error: function(err) {
                toast.error('Failed to load song details', 'Error');
            }
        });
    }

    // ===========================
    // Form Submit - Edit Song
    // ===========================
    $('#addSongForm').submit(function(e) {
        e.preventDefault();

        const songTitle = $('#songTitle').val().trim();
        const artistId = $('#artistId').val();
        const audioFile = $('#audioFile')[0].files[0];

        // Basic validation
        if (!songTitle) {
            toast.error('Song title is required.', 'Validation Error');
            return;
        }
        if (!artistId) {
            toast.error('Please select an artist.', 'Validation Error');
            return;
        }

        const formData = new FormData();
        formData.append('song_title', songTitle);
        formData.append('artist_id', artistId);
        if ($('#albumId').val()) formData.append('album_id', $('#albumId').val());
        if ($('#duration').val()) formData.append('duration', $('#duration').val());
        if ($('#trackNumber').val()) formData.append('track_number', $('#trackNumber').val());
        if ($('#genre').val()) formData.append('genre', $('#genre').val());
        if ($('#mood').val()) formData.append('mood', $('#mood').val());
        formData.append('language', $('#language').val() || 'English');
        formData.append('status', $('#status').val() || 'draft');
        formData.append('visibility', $('#visibility').val() || 'public');
        formData.append('is_featured', $('#isFeatured').is(':checked'));
        formData.append('is_explicit', $('#isExplicit').is(':checked'));
        formData.append('price_type', $('#priceType').val() || 'free');
        if ($('#price').val()) formData.append('price', $('#price').val());

        if (audioFile) formData.append('audio', audioFile);
        if ($('#coverImage')[0].files[0]) formData.append('cover', $('#coverImage')[0].files[0]);
        if ($('#lyricsFile')[0].files[0]) formData.append('lyrics', $('#lyricsFile')[0].files[0]);

        // Disable submit button
        const submitBtn = $('#submitBtn');
        submitBtn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin me-2"></i>Updating Song...');

        $.ajax({
            url: `${API_URL}/${currentSongId}`,
            type: 'PUT',
            data: formData,
            processData: false,
            contentType: false,
            xhrFields: {
                withCredentials: true
            },
            success: function(response) {
                if (response.success) {
                    toast.success(response.message || 'Song updated successfully!', 'Success');
                    // Reset form after short delay
                    setTimeout(function() {
                        window.location.href = 'songs.php';
                    }, 1500);
                } else {
                    toast.error(response.message || 'Failed to update song.', 'Error');
                }
                submitBtn.prop('disabled', false).html('<i class="fas fa-save me-2"></i>Update Song');
            },
            error: function(xhr) {
                const msg = xhr.responseJSON ? xhr.responseJSON.message : 'Something went wrong. Please try again.';
                toast.error(msg, 'Error');
                submitBtn.prop('disabled', false).html('<i class="fas fa-save me-2"></i>Update Song');
            }
        });
    });

    // ===========================
    // Audio File Upload Handler
    // ===========================
    const audioFile = document.getElementById('audioFile');
    const audioUploadArea = document.getElementById('audioUploadArea');
    const audioFileName = document.getElementById('audioFileName');
    const audioFileInfo = document.getElementById('audioFileInfo');

    audioFile.addEventListener('change', function () {
        if (this.files && this.files[0]) {
            const fileName = this.files[0].name;
            const fileSize = (this.files[0].size / (1024 * 1024)).toFixed(2);

            audioFileName.innerHTML = `<i class="fas fa-check-circle me-2"></i>${fileName} (${fileSize} MB)`;

            audioFileInfo.classList.remove('d-none');
            audioFileInfo.classList.add('d-flex');
            audioUploadArea.style.display = 'none';
            $('#audio_file_error').text('');
        }
    });

    function removeAudio() {
        audioFile.value = '';
        audioFileName.innerHTML = '';

        audioFileInfo.classList.add('d-none');
        audioFileInfo.classList.remove('d-flex');
        audioUploadArea.style.display = 'block';
    }

    // ===========================
    // Cover Image Upload Handler
    // ===========================
    const coverImage = document.getElementById('coverImage');
    const imageUploadArea = document.getElementById('imageUploadArea');
    const imagePreview = document.getElementById('imagePreview');
    const previewImg = document.getElementById('previewImg');
    const imagePlaceholder = document.getElementById('imagePlaceholder');

    coverImage.addEventListener('change', function () {
        if (this.files && this.files[0]) {
            const reader = new FileReader();
            reader.onload = function (e) {
                previewImg.src = e.target.result;
                imagePreview.style.display = 'block';
                imagePlaceholder.style.display = 'none';
            }
            reader.readAsDataURL(this.files[0]);
        }
    });

    function removeImage(event) {
        if (event) event.stopPropagation();

        coverImage.value = '';
        previewImg.src = '';
        imagePreview.style.display = 'none';
        imagePlaceholder.style.display = 'block';
    }

    // ===========================
    // Lyrics File Upload Handler
    // ===========================
    const lyricsFile = document.getElementById('lyricsFile');
    const lyricsUploadArea = document.getElementById('lyricsUploadArea');
    const lyricsFileName = document.getElementById('lyricsFileName');
    const lyricsFileInfo = document.getElementById('lyricsFileInfo');

    if (lyricsFile) {
        lyricsFile.addEventListener('change', function () {
            if (this.files && this.files[0]) {
                const fileName = this.files[0].name;
                const fileSize = (this.files[0].size / 1024).toFixed(2);

                lyricsFileName.innerHTML = `<i class="fas fa-check-circle me-2"></i>${fileName} (${fileSize} KB)`;

                lyricsFileInfo.classList.remove('d-none');
                lyricsFileInfo.classList.add('d-flex');
                lyricsUploadArea.style.display = 'none';
                $('#lyrics_file_error').text('');
            }
        });
    }

    function removeLyrics() {
        if (!lyricsFile) return;
        lyricsFile.value = '';
        lyricsFileName.innerHTML = '';

        lyricsFileInfo.classList.add('d-none');
        lyricsFileInfo.classList.remove('d-flex');
        lyricsUploadArea.style.display = 'block';
    }

    // ===========================
    // Reset all uploads
    // ===========================
    function resetAllUploads() {
        removeAudio();
        removeImage();
        removeLyrics();
    }
</script>

<?php include 'footer.php'; ?>
