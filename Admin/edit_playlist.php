<?php
$page_title = "Edit Playlist - Admin Panel";
include 'check_session.php';
include 'header.php';
include '../layout-start.php'

?>

<?php include 'sidebar.php'; ?>
<script src="../validation/validation.js"></script>
<link rel="stylesheet" href="Admin css/add_playlist.css">

<!-- Main Content -->
<div class="main-content" id="mainContent">
    <?php include 'navbar.php'; ?>

    <!-- Edit Playlist Content -->
    <div class="container-fluid py-4">
        <div class="px-3 px-md-4">
            <!-- Page Header -->
            <div class="mb-4">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <a href="playlists.php" class="text-secondary">
                        <i class="fas fa-arrow-left"></i> Back to Playlists
                    </a>
                </div>
                <h2 class="text-white fw-bold mb-1">
                    <span class="gradient-text">Edit Playlist</span>
                </h2>
                <p class="text-secondary mb-0">Curate a perfect collection of songs for your audience.</p>
            </div>

            <form id="editPlaylistForm" enctype="multipart/form-data">
                <div class="row g-4">
                    <!-- Main Form -->
                    <div class="col-lg-8">
                        <!-- Playlist Details -->
                        <div class="dashboard-card rounded-4 p-4 mb-4">
                            <div class="row g-3">

                                <!-- Cover Image Upload -->
                                <div class="col-12">
                                    <label class="form-label text-white fw-semibold">Cover Image</label>
                                    <div class="style-mode-content" id="tab-custom-image" style="display: block;">
                                        <!-- Upload Zone -->
                                        <div class="image-upload-zone" id="imageUploadZone">
                                            <input type="file" id="playlistImageInput" name="playlistImage"
                                                accept="image/jpeg,image/png,image/webp"
                                                style="display: none;">
                                            <div class="upload-icon-wrapper">
                                                <i class="fas fa-cloud-upload-alt"></i>
                                            </div>
                                            <div class="upload-title">Drop your image here</div>
                                            <div class="upload-subtitle">or <span class="upload-browse-link">browse
                                                    files</span> from your device</div>
                                            <div class="upload-formats">Supports: JPG, PNG, WebP • Max 5MB</div>
                                        </div>

                                        <!-- Image Preview (shown after upload) -->
                                        <div class="image-preview-container" id="imagePreviewContainer">
                                            <div class="image-preview-wrapper">
                                                <img src="" alt="Playlist cover" class="image-preview-thumb"
                                                    id="imagePreviewThumb">
                                                <div class="image-preview-info">
                                                    <div class="image-preview-name" id="imagePreviewName">image.jpg
                                                    </div>
                                                    <div class="image-preview-size" id="imagePreviewSize">2.4 MB</div>
                                                    <div class="image-preview-actions">
                                                        <button type="button" class="btn-change-image"
                                                            id="btnChangeImage">
                                                            <i class="fas fa-exchange-alt"></i> Change
                                                        </button>
                                                        <button type="button" class="btn-remove-image"
                                                            id="btnRemoveImage">
                                                            <i class="fas fa-trash-alt"></i> Remove
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Playlist Name -->
                                <div class="col-12">
                                    <label class="form-label text-white fw-semibold">Playlist Name *</label>
                                    <input type="text" class="form-control custom-input"
                                        placeholder="Enter playlist name" data-validation="required min max"
                                        data-min="2" data-max="100" name="playlist_name" id="playlistName">
                                    <span id="playlist_name_error"></span>
                                </div>

                                <!-- Description -->
                                <div class="col-12">
                                    <label class="form-label text-white fw-semibold">Description</label>
                                    <textarea class="form-control custom-input" rows="3"
                                        placeholder="Describe your playlist, its mood, or purpose..."
                                        name="description" id="playlistDescription"></textarea>
                                </div>

                                <!-- Category & Playlist Type -->
                                <div class="col-md-6">
                                    <label class="form-label text-white fw-semibold">Category</label>
                                    <select class="form-select custom-input" name="category" id="playlistCategory">
                                        <option value="">Select category</option>
                                        <option value="featured">Featured</option>
                                        <option value="trending">Trending</option>
                                        <option value="mood">Mood & Activity</option>
                                        <option value="genre">Genre</option>
                                        <option value="decade">Decade</option>
                                        <option value="workout">Workout</option>
                                        <option value="party">Party</option>
                                        <option value="chill">Chill</option>
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label text-white fw-semibold">Playlist Type</label>
                                    <select class="form-select custom-input" name="playlist_type" id="playlistType">
                                        <option value="admin">Admin</option>
                                        <option value="featured">Featured</option>
                                        <option value="trending">Trending</option>
                                        <option value="mood">Mood</option>
                                        <option value="genre">Genre</option>
                                    </select>
                                </div>

                                <!-- Mood & Tags -->
                                <div class="col-md-6">
                                    <label class="form-label text-white fw-semibold">Mood</label>
                                    <select class="form-select custom-input" name="mood" id="playlistMood">
                                        <option value="">Select mood</option>
                                        <option value="happy">Happy</option>
                                        <option value="sad">Sad</option>
                                        <option value="energetic">Energetic</option>
                                        <option value="calm">Calm</option>
                                        <option value="romantic">Romantic</option>
                                        <option value="dark">Dark</option>
                                        <option value="uplifting">Uplifting</option>
                                        <option value="focus">Focus</option>
                                        <option value="party">Party</option>
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label text-white fw-semibold">Tags</label>
                                    <input type="text" class="form-control custom-input"
                                        placeholder="e.g. summer, chill, road-trip" name="tags" id="playlistTags">
                                    <small class="text-secondary">Comma-separated tags</small>
                                </div>
                            </div>
                        </div>

                        <!-- Songs Section -->
                        <div class="dashboard-card rounded-4 p-4 mb-4">
                            <div class="form-card-header d-flex justify-content-between align-items-center">
                                <h5 class="mb-0 text-white fw-semibold"><i class="fas fa-music me-2"></i>Songs (<span
                                        id="songCount">0</span>)</h5>
                                <div class="d-flex gap-2">
                                    <input type="text" class="search-songs-input" id="searchSongs"
                                        placeholder="Search songs...">
                                </div>
                            </div>
                            <div class="form-card-body">
                                <!-- Selected Songs List -->
                                <div id="selectedSongsList" class="selected-songs-area">
                                    <div class="empty-state">
                                        <i class="fas fa-music"></i>
                                        <p>No songs added yet</p>
                                        <small>Browse available songs below and click to add</small>
                                    </div>
                                </div>

                                <!-- Divider -->
                                <div class="songs-divider">
                                    <span>Available Songs</span>
                                </div>

                                <!-- Available Songs (loaded dynamically) -->
                                <div class="available-songs-list" id="availableSongsList">
                                    <div class="text-center py-4">
                                        <i class="fas fa-spinner fa-spin text-secondary" style="font-size: 24px;"></i>
                                        <p class="text-secondary mt-2 mb-0">Loading songs...</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="d-flex gap-3 mt-4 mb-4">
                            <button type="submit" class="btn px-4 py-2 rounded-3 fw-semibold" id="submitBtn"
                                style="background: linear-gradient(135deg, #ff7a18, #ffb347); color: white; border: none;">
                                <i class="fas fa-save me-2"></i>Update Playlist
                            </button>
                            <button type="reset" class="btn px-4 py-2 rounded-3 fw-semibold"
                                style="background: rgba(255, 255, 255, 0.06); color: white; border: 1px solid rgba(255, 255, 255, 0.1);">
                                <i class="fas fa-redo me-2"></i>Reset
                            </button>
                            <a href="playlists.php" class="btn px-4 py-2 rounded-3 fw-semibold"
                                style="background: transparent; color: #aaa; border: 1px solid rgba(255, 255, 255, 0.1);">
                                <i class="fas fa-times me-2"></i>Cancel
                            </a>
                        </div>
                    </div>

                    <!-- Sidebar -->
                    <div class="col-lg-4">
                        <!-- Settings -->
                        <div class="dashboard-card rounded-4 p-4 mb-4">
                            <div class="form-card-header">
                                <h5 class="mb-0 text-white fw-semibold"><i class="fas fa-cog me-2"></i>Settings</h5>
                            </div>
                            <div class="form-card-body">
                                <div class="mb-3">
                                    <label class="form-label text-white fw-semibold mt-3">Visibility</label>
                                    <select class="form-select custom-input" name="visibility" id="playlistVisibility">
                                        <option value="public" selected>Public</option>
                                        <option value="private">Private</option>
                                        <option value="unlisted">Unlisted</option>
                                    </select>
                                </div>

                                <div class="setting-item-compact">
                                    <div>
                                        <label class="mb-0 text-white">Featured Playlist</label>
                                        <small class="text-secondary d-block">Show in featured section</small>
                                    </div>
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" id="featuredPlaylist">
                                    </div>
                                </div>

                                <div class="setting-item-compact">
                                    <div>
                                        <label class="mb-0 text-white">Collaborative</label>
                                        <small class="text-secondary d-block">Allow others to add songs</small>
                                    </div>
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" id="collaborative">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Summary -->
                        <div class="dashboard-card rounded-4 p-4 mb-4">
                            <div class="form-card-header">
                                <h5 class="mb-0 text-white fw-semibold"><i class="fas fa-info-circle me-2"></i>Summary
                                </h5>
                            </div>
                            <div class="form-card-body">
                                <div class="summary-item">
                                    <span class="summary-label">Total Songs</span>
                                    <span class="summary-value" id="totalSongs">0</span>
                                </div>
                                <div class="summary-item">
                                    <span class="summary-label">Total Duration</span>
                                    <span class="summary-value" id="totalDuration">0:00</span>
                                </div>
                                <div class="summary-item">
                                    <span class="summary-label">Created By</span>
                                    <span class="summary-value">Admin</span>
                                </div>
                                <div class="summary-item">
                                    <span class="summary-label">Status</span>
                                    <span class="summary-value">
                                        <span class="status-badge-small active">Active</span>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>


<script>
    const API_BASE = 'http://localhost:5000/api';
    const urlParams = new URLSearchParams(window.location.search);
    const playlistId = urlParams.get('id');

    if (!playlistId) {
        window.location.href = 'playlists.php';
    }

    let selectedSongs = [];
    let allSongs = [];
    let uploadedImageFile = null;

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

    // ===== Image Upload =====
    const uploadZone = document.getElementById('imageUploadZone');
    const fileInput = document.getElementById('playlistImageInput');
    const previewContainer = document.getElementById('imagePreviewContainer');
    const previewThumb = document.getElementById('imagePreviewThumb');
    const previewName = document.getElementById('imagePreviewName');
    const previewSize = document.getElementById('imagePreviewSize');
    const btnChange = document.getElementById('btnChangeImage');
    const btnRemove = document.getElementById('btnRemoveImage');

    uploadZone.addEventListener('click', () => fileInput.click());

    fileInput.addEventListener('change', function () {
        if (this.files && this.files[0]) {
            handleImageFile(this.files[0]);
        }
    });

    uploadZone.addEventListener('dragover', (e) => {
        e.preventDefault();
        e.stopPropagation();
        uploadZone.classList.add('drag-over');
    });

    uploadZone.addEventListener('dragleave', (e) => {
        e.preventDefault();
        e.stopPropagation();
        uploadZone.classList.remove('drag-over');
    });

    uploadZone.addEventListener('drop', (e) => {
        e.preventDefault();
        e.stopPropagation();
        uploadZone.classList.remove('drag-over');
        const files = e.dataTransfer.files;
        if (files && files[0]) {
            handleImageFile(files[0]);
        }
    });

    function handleImageFile(file) {
        const validTypes = ['image/jpeg', 'image/png', 'image/webp'];
        if (!validTypes.includes(file.type)) {
            toast.error('Please upload a valid image file (JPG, PNG, or WebP).', 'Invalid File');
            return;
        }
        if (file.size > 5 * 1024 * 1024) {
            toast.error('Image size must be less than 5MB.', 'File Too Large');
            return;
        }

        uploadedImageFile = file;

        const reader = new FileReader();
        reader.onload = function (e) {
            previewThumb.src = e.target.result;
            previewName.textContent = file.name;
            previewSize.textContent = formatFileSize(file.size);
            uploadZone.style.display = 'none';
            previewContainer.classList.add('has-image');
        };
        reader.readAsDataURL(file);
    }

    function formatFileSize(bytes) {
        if (bytes === 0) return '0 Bytes';
        const k = 1024;
        const sizes = ['Bytes', 'KB', 'MB', 'GB'];
        const i = Math.floor(Math.log(bytes) / Math.log(k));
        return parseFloat((bytes / Math.pow(k, i)).toFixed(1)) + ' ' + sizes[i];
    }

    btnChange.addEventListener('click', (e) => {
        e.stopPropagation();
        fileInput.click();
    });

    btnRemove.addEventListener('click', (e) => {
        e.stopPropagation();
        uploadedImageFile = null;
        fileInput.value = '';
        previewThumb.src = '';
        previewContainer.classList.remove('has-image');
        uploadZone.style.display = '';
    });

    // ===== Load Playlist Details =====
    $(document).ready(function () {
        loadPlaylistDetails();
        loadAvailableSongs();

        // Search filter
        $('#searchSongs').on('input', function () {
            const query = $(this).val().toLowerCase();
            filterSongs(query);
        });
    });

    function loadPlaylistDetails() {
        $.ajax({
            url: API_BASE + '/admin/playlists/' + playlistId,
            type: 'GET',
            xhrFields: { withCredentials: true },
            success: function (response) {
                if (response.success && response.data) {
                    const playlist = Array.isArray(response.data) ? response.data[0] : response.data;
                    populateForm(playlist);
                }
            },
            error: function () {
                toast.error('Failed to load playlist details.');
            }
        });
    }

    function populateForm(playlist) {
        $('#playlistName').val(playlist.playlist_name);
        $('#playlistDescription').val(playlist.description);
        $('#playlistCategory').val(playlist.category || '');
        $('#playlistType').val(playlist.playlist_type || 'admin');
        $('#playlistMood').val(playlist.mood || '');
        $('#playlistTags').val(playlist.tags || '');
        $('#playlistVisibility').val(playlist.visibility || 'public');
        $('#featuredPlaylist').prop('checked', playlist.is_featured);
        $('#collaborative').prop('checked', playlist.is_collaborative);

        if (playlist.cover_image) {
            previewThumb.src = '../SoundSphere_backend/' + playlist.cover_image;
            previewName.textContent = 'Current Cover Image';
            previewSize.textContent = '';
            uploadZone.style.display = 'none';
            previewContainer.classList.add('has-image');
        }

        // We aren't doing the songs rendering right now from the db since the post wasn't saving them yet
        // However, we mock it below if the backend ever returns songs[]
        if(playlist.songs && Array.isArray(playlist.songs)) {
            selectedSongs = playlist.songs.map(s => ({
                id: s.song_id,
                title: s.song_title,
                artist: s.artist_name,
                duration: s.duration || '--:--'
            }));
            updateSelectedSongs();
            updateSummary();
        }
    }

    function loadAvailableSongs() {
        $.ajax({
            url: API_BASE + '/admin/songs',
            type: 'GET',
            data: { limit: 200 },
            xhrFields: { withCredentials: true },
            success: function (response) {
                if (response.success && response.data) {
                    allSongs = response.data;
                    renderAvailableSongs(allSongs);
                } else {
                    $('#availableSongsList').html('<p class="text-secondary text-center py-3">No songs found.</p>');
                }
            },
            error: function (err) {
                console.error('Error loading songs:', err);
                $('#availableSongsList').html('<p class="text-danger text-center py-3">Failed to load songs.</p>');
            }
        });
    }

    function renderAvailableSongs(songs) {
        const container = $('#availableSongsList');
        if (songs.length === 0) {
            container.html('<p class="text-secondary text-center py-3">No songs found.</p>');
            return;
        }

        let html = '';
        songs.forEach(song => {
            const isAdded = selectedSongs.find(s => s.id === song.song_id);
            const durationFormatted = song.duration ? formatDuration(song.duration) : '--:--';
            const coverImg = song.cover_image
                ? `../SoundSphere_backend/images/song_covers/${song.cover_image}`
                : 'https://images.unsplash.com/photo-1514525253161-7a46d19cd819?w=100';

            html += `
                <div class="available-song-item" data-song-id="${song.song_id}"
                     data-title="${(song.song_title || '').toLowerCase()}"
                     data-artist="${(song.artist_name || '').toLowerCase()}">
                    <div class="song-info-compact">
                        <img src="${coverImg}" alt="Song">
                        <div>
                            <div class="song-title-compact">${song.song_title}</div>
                            <div class="song-artist-compact">${song.artist_name || 'Unknown Artist'}</div>
                        </div>
                    </div>
                    <div class="song-meta-compact">
                        <span class="song-duration">${durationFormatted}</span>
                        <button type="button" class="btn-add-song ${isAdded ? 'disabled' : ''}"
                            ${isAdded ? 'disabled' : ''}
                            onclick="addSong(this, ${song.song_id}, '${escapeSingleQuote(song.song_title)}', '${escapeSingleQuote(song.artist_name || 'Unknown')}', '${durationFormatted}')">
                            <i class="fas fa-${isAdded ? 'check' : 'plus'}"></i>
                        </button>
                    </div>
                </div>`;
        });
        container.html(html);
    }

    function escapeSingleQuote(str) {
        return (str || '').replace(/'/g, "\\'");
    }

    function formatDuration(seconds) {
        if (!seconds) return '--:--';
        const mins = Math.floor(seconds / 60);
        const secs = seconds % 60;
        return `${mins}:${secs.toString().padStart(2, '0')}`;
    }

    function filterSongs(query) {
        if (!query) {
            renderAvailableSongs(allSongs);
            return;
        }
        const filtered = allSongs.filter(s =>
            (s.song_title || '').toLowerCase().includes(query) ||
            (s.artist_name || '').toLowerCase().includes(query)
        );
        renderAvailableSongs(filtered);
    }

    // ===== Songs Management =====
    function addSong(button, id, title, artist, duration) {
        if (selectedSongs.find(s => s.id === id)) return;

        selectedSongs.push({ id, title, artist, duration });
        button.disabled = true;
        button.innerHTML = '<i class="fas fa-check"></i>';

        updateSelectedSongs();
        updateSummary();
    }

    function updateSelectedSongs() {
        const container = document.getElementById('selectedSongsList');

        if (selectedSongs.length === 0) {
            container.innerHTML = `
            <div class="empty-state">
                <i class="fas fa-music"></i>
                <p>No songs added yet</p>
                <small>Browse available songs below and click to add</small>
            </div>`;
            return;
        }

        container.innerHTML = selectedSongs.map((song, index) => `
        <div class="selected-song-item">
            <div class="d-flex align-items-center">
                <i class="fas fa-grip-vertical drag-handle"></i>
                <div class="song-number-selected">${index + 1}</div>
                <div class="song-info-compact">
                    <div>
                        <div class="song-title-compact">${song.title}</div>
                        <div class="song-artist-compact">${song.artist}</div>
                    </div>
                </div>
            </div>
            <div class="d-flex align-items-center gap-2">
                <span class="song-duration">${song.duration}</span>
                <button type="button" class="btn-remove-song" onclick="removeSong(${song.id})">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </div>`).join('');
    }

    function removeSong(id) {
        selectedSongs = selectedSongs.filter(s => s.id !== id);

        const addBtn = document.querySelector(`[data-song-id="${id}"] .btn-add-song`);
        if (addBtn) {
            addBtn.disabled = false;
            addBtn.innerHTML = '<i class="fas fa-plus"></i>';
        }

        updateSelectedSongs();
        updateSummary();
    }

    function updateSummary() {
        document.getElementById('songCount').textContent = selectedSongs.length;
        document.getElementById('totalSongs').textContent = selectedSongs.length;

        let totalSeconds = 0;
        selectedSongs.forEach(song => {
            const parts = song.duration.split(':');
            if (parts.length === 2) {
                totalSeconds += parseInt(parts[0]) * 60 + parseInt(parts[1]);
            }
        });

        const hours = Math.floor(totalSeconds / 3600);
        const minutes = Math.floor((totalSeconds % 3600) / 60);
        document.getElementById('totalDuration').textContent = hours > 0 ? `${hours}h ${minutes}m` : `${minutes}m`;
    }

    // ===== Form Submission =====
    $('#createPlaylistForm').submit(function (e) {
        e.preventDefault();

        const playlistName = $('#playlistName').val().trim();

        // Validate
        if (!playlistName) {
            toast.error('Playlist name is required.', 'Validation Error');
            return;
        }

        const formData = new FormData();
        formData.append('playlist_name', playlistName);

        // Optional fields
        if ($('#playlistDescription').val()) formData.append('description', $('#playlistDescription').val());
        if ($('#playlistCategory').val()) formData.append('category', $('#playlistCategory').val());
        if ($('#playlistType').val()) formData.append('playlist_type', $('#playlistType').val());
        if ($('#playlistMood').val()) formData.append('mood', $('#playlistMood').val());
        if ($('#playlistTags').val()) formData.append('tags', $('#playlistTags').val());
        formData.append('visibility', $('#playlistVisibility').val() || 'public');
        formData.append('is_featured', $('#featuredPlaylist').is(':checked'));
        formData.append('is_collaborative', $('#collaborative').is(':checked'));
        formData.append('total_songs', selectedSongs.length);
        formData.append('songs', JSON.stringify(selectedSongs));

        // Cover image
        if (uploadedImageFile) {
            formData.append('playlistImage', uploadedImageFile);
        }

        // Disable submit button
        const submitBtn = $('#submitBtn');
        submitBtn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin me-2"></i>Updating...');

        $.ajax({
            url: API_BASE + '/admin/playlists/' + playlistId,
            type: 'PUT',
            data: formData,
            processData: false,
            contentType: false,
            xhrFields: {
                withCredentials: true
            },
            success: function (response) {
                if (response.success) {
                    toast.success(response.message || 'Playlist updated successfully!', 'Success');
                    setTimeout(function () {
                        window.location.href = 'playlists.php';
                    }, 1500);
                } else {
                    toast.error(response.message || 'Failed to update playlist.', 'Error');
                }
                submitBtn.prop('disabled', false).html('<i class="fas fa-save me-2"></i>Update Playlist');
            },
            error: function (xhr) {
                const msg = xhr.responseJSON ? xhr.responseJSON.message : 'Something went wrong. Please try again.';
                toast.error(msg, 'Error');
                submitBtn.prop('disabled', false).html('<i class="fas fa-save me-2"></i>Update Playlist');
            }
        });
    });
</script>

<?php include 'footer.php'; ?>
