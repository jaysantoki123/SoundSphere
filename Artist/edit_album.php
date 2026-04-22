<?php
$page_title = "Edit Album - Artist Panel";
include 'check_session.php';
include 'header.php';
include '../layout-start.php';
?>

<?php include 'sidebar.php'; ?>
<script src="../validation/validation.js"></script>
<link rel="stylesheet" href="Artist css/add_album.css">
<!-- Main Content -->
<div class="main-content" id="mainContent">
    <?php include 'navbar.php'; ?>

    <!-- Edit Album Content -->
    <div class="container-fluid py-4">
        <div class="px-3 px-md-4">
            <!-- Page Header -->
            <div class="mb-4">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <a href="albums.php" class="text-secondary">
                        <i class="fas fa-arrow-left"></i> Back to Albums
                    </a>
                </div>
                <h2 class="text-white fw-bold mb-1">
                    <span class="gradient-text">Edit Album</span>
                </h2>
                <p class="text-secondary mb-0">Update your album details and tracklist.</p>
            </div>

            <form id="editAlbumForm">
                <div class="row g-4">
                    <!-- Main Form -->
                    <div class="col-lg-8">
                        <!-- Basic Information -->
                        <div class="dashboard-card rounded-4 p-4 mb-4">
                            <div class="form-card-header">
                                <h5 class="mb-0 text-white fw-semibold"><i class="fas fa-compact-disc me-2"></i>Album Information</h5>
                            </div>
                            <div class="form-card-body">
                                <div class="row g-3">

                                    <div class="col-12">
                                        <label class="form-label text-white mt-2">Album Cover *</label>

                                        <div class="album-cover-upload">
                                            <div class="cover-preview" id="coverPreview">
                                                <i class="fas fa-image"></i>
                                            </div>
                                            <div class="d-flex flex-column">
                                                <button type="button" class="btn-upload-profile"
                                                    onclick="document.getElementById('albumCover').click()">
                                                    <i class="fas fa-camera me-2"></i>Upload New Photo
                                                </button>
                                                <p class="text-secondary mb-0 mt-2">Recommended: 500x500px, Max 5MB. Leave empty to keep existing.</p>
                                            </div>

                                            <input type="file" id="albumCover" name="albumCover" accept="image/*"
                                                style="display:none" data-filetype="jpg,jpeg,png">
                                        </div>

                                        <span id="albumCover_error"></span>
                                    </div>

                                    <!-- Album Title -->
                                    <div class="col-md-8">
                                        <label class="form-label text-white fw-semibold">Album Title *</label>
                                        <input type="text" class="form-control custom-input"
                                            placeholder="Enter album title" id="album_title" name="album_title"
                                            data-validation="required min max" data-min="2" data-max="150">
                                        <span id="album_title_error"></span>
                                    </div>

                                    <!-- Album Type -->
                                    <div class="col-md-4">
                                        <label class="form-label text-white fw-semibold">Album Type *</label>
                                        <select class="form-select custom-input" id="album_type" name="album_type"
                                            data-validation="required select">
                                            <option value="">Select type</option>
                                            <option value="album">Album</option>
                                            <option value="ep">EP</option>
                                            <option value="single">Single</option>
                                            <option value="compilation">Compilation</option>
                                        </select>
                                        <span id="album_type_error"></span>
                                    </div>

                                    <!-- Artist -->
                                    <div class="col-md-6">
                                        <label class="form-label text-white fw-semibold">Artist</label>
                                        <input type="text" class="form-control custom-input" id="artist_name" name="artist_name" readonly>
                                        <input type="hidden" id="artist_id" name="artist_id">
                                    </div>

                                    <!-- Genre -->
                                    <div class="col-md-6">
                                        <label class="form-label text-white fw-semibold">Genre *</label>
                                        <select class="form-select custom-input" id="genre" name="genre"
                                            data-validation="required select">
                                            <option value="">Select genre</option>
                                            <option value="pop">Pop</option>
                                            <option value="rock">Rock</option>
                                            <option value="electronic">Electronic</option>
                                            <option value="hiphop">Hip Hop</option>
                                            <option value="jazz">Jazz</option>
                                            <option value="classical">Classical</option>
                                            <option value="rnb">R&B</option>
                                        </select>
                                        <span id="genre_error"></span>
                                    </div>

                                    <!-- Release Date -->
                                    <div class="col-md-6">
                                        <label class="form-label text-white fw-semibold">Release Date *</label>
                                        <input type="date" class="form-control custom-input" id="releaseDate"
                                            name="releaseDate" data-validation="required">
                                        <span id="releaseDate_error"></span>
                                    </div>

                                    <!-- Record Label -->
                                    <div class="col-md-6">
                                        <label class="form-label text-white fw-semibold">Record Label</label>
                                        <input type="text" class="form-control custom-input" id="recordLabel"
                                            name="recordLabel" placeholder="Enter record label"
                                            data-validation="required min max" data-min="1" data-max="100">
                                        <span id="recordLabel_error"></span>
                                    </div>

                                    <!-- Language -->
                                    <div class="col-md-6">
                                        <label class="form-label text-white fw-semibold">Language</label>
                                        <select class="form-select custom-input" id="language" name="language">
                                            <option value="english">English</option>
                                            <option value="spanish">Spanish</option>
                                            <option value="french">French</option>
                                            <option value="german">German</option>
                                            <option value="japanese">Japanese</option>
                                            <option value="korean">Korean</option>
                                            <option value="hindi">Hindi</option>
                                        </select>
                                    </div>

                                    <!-- Description -->
                                    <div class="col-12">
                                        <label class="form-label text-white fw-semibold">Description</label>
                                        <textarea class="form-control custom-input" id="description" name="description"
                                            rows="4" data-validation="required"
                                            placeholder="Write album description, story, or background..."></textarea>
                                        <span id="description_error"></span>
                                    </div>
                                </div>

                                <div class="form-card mt-3">
                                    <div class="form-card-header d-flex justify-content-between align-items-center">
                                        <h5 class="mb-2 text-white fw-semibold"><i class="fas fa-list align-middle me-2"></i>Select Your Songs for the Album</h5>
                                    </div>
                                    <div class="form-card-body">
                                        <div class="custom-song-selector">
                                            <div class="search-box-user mb-3 position-relative">
                                                <i class="fas fa-search position-absolute top-50 start-0 translate-middle-y ms-3 text-secondary"></i>
                                                <input type="text" id="songSelectorSearch"
                                                    class="form-control custom-input ps-5"
                                                    placeholder="Search your songs...">
                                            </div>
                                            <div class="song-checkbox-list" id="songCheckboxList"
                                                style="max-height: 300px; overflow-y: auto; border: 1px solid rgba(255,255,255,0.1); border-radius: 8px; padding: 10px;">
                                                <div class="text-secondary text-center py-3">Loading your songs...</div>
                                            </div>
                                            <div class="selected-songs-count mt-3 text-secondary d-flex justify-content-between align-items-center">
                                                <small class="fw-semibold text-white"><span id="selectedCount"
                                                        class="badge bg-primary">0</span> songs selected</small>
                                                <button type="button" class="btn btn-sm btn-outline-secondary"
                                                    onclick="clearSongSelection()">Clear Selection</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="d-flex gap-3 mt-4">
                                    <button type="submit" class="btn px-4 py-2 rounded-3 fw-semibold"
                                        style="background: linear-gradient(135deg, #ff7a18, #ffb347); color: white; border: none;">
                                        <i class="fas fa-save me-2"></i>Save Changes
                                    </button>
                                    <a href="albums.php" class="btn px-4 py-2 rounded-3 fw-semibold"
                                        style="background: transparent; color: #aaa; border: 1px solid rgba(255, 255, 255, 0.1);">
                                        <i class="fas fa-times me-2"></i>Cancel
                                    </a>
                                </div>
                            </div>
                        </div>

                    </div>

                    <!-- Sidebar Section  -->
                    <div class="col-lg-4">
                        <!-- Publishing Options -->
                        <div class="dashboard-card rounded-4 p-4 mb-4">
                            <div class="form-card-header">
                                <h5 class="mb-0 text-white fw-semibold"><i class="fas fa-rocket me-2"></i>Publishing</h5>
                            </div>
                            <div class="form-card-body">
                                <div class="mb-3">
                                    <label class="form-label">Status</label>
                                    <select class="form-select custom-input" id="status" name="status">
                                        <option value="draft">Draft</option>
                                        <option value="published">Published</option>
                                        <option value="scheduled">Scheduled</option>
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label text-white">Visibility</label>
                                    <select class="form-select custom-input" id="visibility" name="visibility">
                                        <option value="public">Public</option>
                                        <option value="private">Private</option>
                                        <option value="unlisted">Unlisted</option>
                                    </select>
                                </div>

                                <div class="setting-item-compact">
                                    <label>Featured Album</label>
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" id="featuredAlbum">
                                    </div>
                                </div>

                                <div class="setting-item-compact">
                                    <label>Explicit Content</label>
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" id="explicitContent">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Pricing -->
                        <div class="dashboard-card rounded-4 p-4 mb-4 mb-3">
                            <div class="form-card-header">
                                <h5 class="mb-0 text-white fw-semibold"><i class="fas fa-dollar-sign me-2"></i>Pricing</h5>
                            </div>
                            <div class="form-card-body">
                                <div class="mb-3">
                                    <label class="form-label text-white">Price Type</label>
                                    <select class="form-select custom-input" id="price_type" name="price_type">
                                        <option value="free">Free</option>
                                        <option value="premium">Premium Only</option>
                                        <option value="purchase">Purchase Required</option>
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label text-white">Price (USD)</label>
                                    <input type="number" class="form-control custom-input" id="price" name="price"
                                        placeholder="0.00" step="0.01" min="0">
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
    document.getElementById('albumCover').addEventListener('change', function (e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function (e) {
                const preview = document.getElementById('coverPreview');
                preview.innerHTML = `<img src="${e.target.result}" alt="Album Cover">`;
            };
            reader.readAsDataURL(file);
        }
    });

    document.getElementById('coverPreview').addEventListener('click', function () {
        document.getElementById('albumCover').click();
    });
</script>

<style>
    .song-checkbox-item {
        display: flex;
        align-items: center;
        padding: 10px 12px;
        border-radius: 6px;
        margin-bottom: 6px;
        background-color: rgba(255, 255, 255, 0.02);
        transition: all 0.2s ease;
        cursor: pointer;
        border: 1px solid transparent;
    }

    .song-checkbox-item:hover {
        background-color: rgba(255, 255, 255, 0.05);
    }

    .song-checkbox-item.selected {
        border-color: #ff7a18;
        background-color: rgba(255, 122, 24, 0.05);
    }

    .song-checkbox-item input[type="checkbox"] {
        margin-right: 14px;
        accent-color: #ff7a18;
        width: 18px;
        height: 18px;
        cursor: pointer;
    }

    .song-checkbox-item .song-title {
        color: white;
        font-weight: 500;
        margin-bottom: 2px;
        font-size: 0.95rem;
    }

    .song-checkbox-item .song-artist {
        color: #9CA3AF;
        font-size: 0.8rem;
        margin-bottom: 0;
    }

    .song-thumbnail-circle {
        width: 40px;
        height: 40px;
        border-radius: 6px;
        object-fit: cover;
        margin-right: 14px;
    }

    .song-checkbox-list::-webkit-scrollbar {
        width: 6px;
    }

    .song-checkbox-list::-webkit-scrollbar-track {
        background: rgba(255, 255, 255, 0.02);
        border-radius: 8px;
    }

    .song-checkbox-list::-webkit-scrollbar-thumb {
        background: rgba(255, 255, 255, 0.1);
        border-radius: 8px;
    }

    .song-checkbox-list::-webkit-scrollbar-thumb:hover {
        background: rgba(255, 255, 255, 0.2);
    }
</style>

<!-- Add jQuery & Toast -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    const urlParams = new URLSearchParams(window.location.search);
    const ALBUM_ID = urlParams.get('id');

    let currentAlbumSongIds = [];

    $(document).ready(function () {
        if (!ALBUM_ID) {
            toast.error('No album ID provided.', 'error');
            setTimeout(() => window.location.href = 'albums.php', 2000);
            return;
        }

        if (window.isLoggedIn && window.userData) {
            $('#artist_name').val(window.userData.name || window.userData.username);
            $('#artist_id').val(window.userData.id);
            loadAlbumData();
        } else {
            toast.error('Please log in to continue.', 'error');
            setTimeout(() => window.location.href = '../login.php', 2000);
        }
    });

    function loadAlbumData() {
        $.ajax({
            url: `${window.API_BASE}/api/artists/my-albums/${ALBUM_ID}`,
            type: 'GET',
            xhrFields: {
                withCredentials: true
            },
            success: function(response) {
                if (response.success && response.album) {
                    populateForm(response.album);
                    currentAlbumSongIds = response.album.song_ids || [];
                    loadArtistSongs(); // load all songs and preselect the album's songs
                } else {
                    toast.error('Album not found.', 'error');
                    setTimeout(() => window.location.href = 'albums.php', 2000);
                }
            },
            error: function(err) {
                console.error(err);
                toast.error('Failed to load album data.', 'error');
                setTimeout(() => window.location.href = 'albums.php', 2000);
            }
        });
    }

    function populateForm(album) {
        $('#album_title').val(album.album_title || album.title || '');
        $('#album_type').val(album.album_type || 'album');
        $('#genre').val(album.genre || '');
        
        if (album.release_date) {
            const dateStr = new Date(album.release_date).toISOString().split('T')[0];
            $('#releaseDate').val(dateStr);
        }
        
        $('#recordLabel').val(album.record_label || '');
        $('#language').val(album.language || 'english');
        $('#description').val(album.description || '');
        
        $('#status').val(album.status || 'draft');
        $('#visibility').val(album.visibility || 'public');
        
        $('#featuredAlbum').prop('checked', !!album.is_featured);
        $('#explicitContent').prop('checked', !!album.is_explicit);
        
        $('#price_type').val(album.price_type || 'free');
        $('#price').val(album.price || 0);

        if (album.cover_image) {
            const preview = document.getElementById('coverPreview');
            preview.innerHTML = `<img src="${window.API_BASE}/images/album_cover_image/${album.cover_image}" alt="Album Cover">`;
        }
    }

    function loadArtistSongs() {
        $.ajax({
            url: `${window.API_BASE}/api/artists/my-songs`,
            type: 'GET',
            xhrFields: {
                withCredentials: true
            },
            success: function (response) {
                if (response.success && response.songs) {
                    renderSongCheckboxes(response.songs);
                } else {
                    $('#songCheckboxList').html('<div class="text-secondary text-center py-3">You have not uploaded any songs yet.</div>');
                }
            },
            error: function () {
                $('#songCheckboxList').html('<div class="text-secondary text-center py-3">Error loading your songs.</div>');
            }
        });
    }

    function renderSongCheckboxes(songs) {
        const list = $('#songCheckboxList');
        list.empty();
        if (songs.length === 0) {
            list.append('<div class="text-secondary text-center py-3">No songs found.</div>');
            return;
        }

        songs.forEach(song => {
            const cover = song.cover_image ? `${window.API_BASE}/images/song_covers/${song.cover_image}` : 'https://images.unsplash.com/photo-1511379938547-c1f69419868d?w=100';
            const isChecked = currentAlbumSongIds.includes(song.song_id) ? 'checked' : '';
            const isSelectedClass = isChecked ? 'selected' : '';

            const html = `
                <label class="song-checkbox-item ${isSelectedClass}" data-title="${(song.song_title || '').toLowerCase()}">
                    <input type="checkbox" class="song-cb" value="${song.song_id}" onchange="updateSelectedCount(this)" ${isChecked}>
                    <img src="${cover}" class="song-thumbnail-circle" alt="">
                    <div>
                        <p class="song-title">${song.song_title}</p>
                    </div>
                </label>
            `;
            list.append(html);
        });

        // initial count update
        updateSelectedCount();
    }

    function updateSelectedCount(cb) {
        if (cb && cb.checked) {
            $(cb).closest('.song-checkbox-item').addClass('selected');
        } else if (cb) {
            $(cb).closest('.song-checkbox-item').removeClass('selected');
        }
        const count = $('.song-cb:checked').length;
        $('#selectedCount').text(count);
    }

    // Search filter
    $('#songSelectorSearch').on('input', function () {
        const term = $(this).val().toLowerCase();
        $('.song-checkbox-item').each(function () {
            const title = $(this).data('title').toLowerCase();
            if (title.includes(term)) {
                $(this).show();
            } else {
                $(this).hide();
            }
        });
    });

    function clearSongSelection() {
        $('.song-cb').prop('checked', false);
        $('.song-checkbox-item').removeClass('selected');
        updateSelectedCount();
    }
    
    $('#editAlbumForm').on('submit', function (e) {
        e.preventDefault();

        const formData = new FormData();
        formData.append('artist_id', $('#artist_id').val());
        formData.append('album_title', $('#album_title').val());
        formData.append('album_type', $('#album_type').val());
        
        const coverFile = $('#albumCover')[0].files[0];
        if (coverFile) {
            formData.append('coverImage', coverFile);
        }
        
        formData.append('genre', $('#genre').val());
        formData.append('release_date', $('#releaseDate').val());
        formData.append('record_label', $('#recordLabel').val());
        formData.append('language', $('#language').val());
        formData.append('description', $('#description').val());
        
        formData.append('status', $('#status').val());
        formData.append('visibility', $('#visibility').val());
        formData.append('is_featured', $('#featuredAlbum').is(':checked') ? 1 : 0);
        formData.append('is_explicit', $('#explicitContent').is(':checked') ? 1 : 0);
        formData.append('price_type', $('#price_type').val());
        formData.append('price', $('#price').val() || 0.00);

        const song_ids = $('.song-cb:checked').map(function () { return $(this).val(); }).get();
        formData.append('song_ids', JSON.stringify(song_ids));

        $.ajax({
            url: `${window.API_BASE}/api/artists/my-albums/${ALBUM_ID}`,
            type: 'PUT',
            data: formData,
            processData: false,
            contentType: false,
            xhrFields: {
                withCredentials: true
            },
            success: function (response) {
                if (response.success) {
                    toast.success(response.message || 'Album updated successfully!', 'success');
                    setTimeout(() => {
                        window.location.href = 'albums.php';
                    }, 1500);
                } else {
                    toast.error(response.message || 'Error updating album', 'error');
                }
            },
            error: function (xhr) {
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    toast.error(xhr.responseJSON.message, 'error');
                } else {
                    toast.error('An error occurred while updating the album.', 'error');
                }
            }
        });
    });
</script>

<!-- Add Toast Utilities -->
<link rel="stylesheet" href="../css/toast.css">
<script src="../js/toast.js"></script>

<?php include '../musicplayer.php'; ?>
<?php include 'footer.php'; ?>
