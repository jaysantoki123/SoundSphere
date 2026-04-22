<?php
$page_title = "My Playlists - MusicStream";
include 'check_session.php';
include 'header.php';
include '../layout-start.php';
?>

<?php include 'sidebar.php'; ?>

<!-- Main Content -->
<div class="main-content" id="mainContent">
    <?php include 'navbar.php'; ?>

    <!-- Playlists Content -->
    <div class="container-fluid py-4">
        <div class="px-3 px-md-4">
            <!-- Page Header -->
            <div class="mb-4 d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3">
                <div>
                    <h2 class="text-white fw-bold mb-1">
                        <span class="gradient-text">My Playlists</span>
                    </h2>
                    <p class="text-secondary mb-0">Manage your custom playlists</p>
                </div>
                <div class="d-flex gap-2">
                    <button class="btn px-4 py-2 rounded-3 fw-semibold"
                        style="background: transparent; color: white; border: 1px solid rgba(255, 255, 255, 0.2);">
                        <i class="fas fa-filter me-2"></i>Filters
                    </button>
                    <a href="add_playlist.php" class="btn px-4 py-2 rounded-3 fw-semibold text-decoration-none"
                        style="background: linear-gradient(135deg, #ff7a18, #ffb347); color: white; border: none; display: flex; align-items: center;">
                        <i class="fas fa-plus me-2"></i>Create Playlist
                    </a>
                </div>
            </div>

            <!-- Search and View Options -->
            <div class="dashboard-card rounded-4 p-3 mb-4">
                <div class="row g-3 align-items-center">
                    <div class="col-md-3">
                        <div class="search-box-album">
                            <i class="fas fa-search"></i>
                            <input type="text" id="searchPlaylist" placeholder="Search playlists...">
                        </div>
                    </div>
                    <div class="col-6 col-md-2">
                        <select class="form-select custom-input" id="filterVisibility">
                            <option value="">All Visibility</option>
                            <option value="public">Public</option>
                            <option value="private">Private</option>
                        </select>
                    </div>
                    <div class="col-6 col-md-2">
                        <select class="form-select custom-input" id="filterMood">
                            <option value="">All Moods</option>
                            <option value="chill">Chill</option>
                            <option value="party">Party</option>
                            <option value="workout">Workout</option>
                            <option value="focus">Focus</option>
                        </select>
                    </div>
                    <div class="col-6 col-md-2">
                        <select class="form-select custom-input" id="sortBy">
                            <option value="recent">Recent</option>
                            <option value="popular">Popular</option>
                            <option value="az">A-Z</option>
                            <option value="songs">Song Count</option>
                        </select>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="view-toggle-group">
                            <button class="view-toggle-btn active" id="viewCards">
                                <i class="fas fa-th-large"></i>
                            </button>
                            <button class="view-toggle-btn" id="viewTable">
                                <i class="fas fa-list"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Playlists Grid (Large View - Default) -->
            <div class="albums-large-view active" id="gridView">
                <!-- Playlist Card 1 -->
                <div class="album-large-card" data-mood="chill" data-visibility="public">
                    <div class="album-cover-large">
                        <img src="https://images.unsplash.com/photo-1470225620780-dba8ba36b745?w=600" alt="Playlist Cover">
                        <div class="album-overlay-large">
                            <button class="play-album-btn">
                                <i class="fas fa-play"></i>
                            </button>
                            <div class="overlay-actions">
                                <button class="overlay-action-btn" title="Like">
                                    <i class="fas fa-heart"></i>
                                </button>
                                <button class="overlay-action-btn" title="Share">
                                    <i class="fas fa-share-alt"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="album-info-large">
                        <div class="album-meta-badges">
                            <span class="year-badge">Public</span>
                            <span class="type-badge">Playlist</span>
                        </div>
                        <h5 class="album-title-large">Chill Vibes</h5>
                        <p class="album-artist-large">Created by You</p>
                        <div class="album-stats-large">
                            <span><i class="fas fa-music me-1"></i>24 songs</span>
                            <span><i class="fas fa-clock me-1"></i>1h 12m</span>
                        </div>
                        <div class="album-actions-large">
                            <button class="btn-album-action primary">
                                <i class="fas fa-eye me-1"></i>View
                            </button>
                            <button class="btn-album-action secondary">
                                <i class="fas fa-edit me-1"></i>Edit
                            </button>
                            <button class="btn-album-action danger">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </div>
                </div>

       
                <!-- Playlist Card 3 -->
          

         
            </div>

            <!-- Playlists Compact View (List) -->
            <div class="albums-compact-view" id="tableView">
                <!-- Playlist Row 1 -->
       

             
             

            
            </div>
        </div>
    </div>
</div>

<script>
    const API_URL = 'http://localhost:5000/api/artists/my-playlists';
    let currentPlaylists = [];

    $(document).ready(function () {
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

        loadPlaylists();

        // Search
        $('#searchPlaylist').on('input', debounce(function () {
            loadPlaylists();
        }, 500));

        // View toggle
        $('#viewCards').on('click', function () {
            $(this).addClass('active');
            $('#viewTable').removeClass('active');
            $('#gridView').addClass('active').show();
            $('#tableView').removeClass('active').hide();
        });

        $('#viewTable').on('click', function () {
            $(this).addClass('active');
            $('#viewCards').removeClass('active');
            $('#tableView').addClass('active').show();
            $('#gridView').removeClass('active').hide();
        });
    });

    function loadPlaylists() {
        const search = $('#searchPlaylist').val();

        $.ajax({
            url: API_URL,
            type: 'GET',
            data: { search: search, limit: 50 },
            xhrFields: { withCredentials: true },
            success: function (response) {
                if (response.success) {
                    currentPlaylists = response.data;
                    renderGridView(response.data);
                    renderTableView(response.data);
                }
            },
            error: function (err) {
                console.error('Error fetching playlists:', err);
                $('#gridView').html('<div class="text-center py-5 w-100"><p class="text-danger">Failed to load playlists.</p></div>');
                $('#tableView').html('<div class="text-center py-5 w-100"><p class="text-danger">Failed to load playlists.</p></div>');
            }
        });
    }

    function renderGridView(playlists) {
        const container = $('#gridView');
        container.empty();

        if (playlists.length === 0) {
            container.html('<div class="text-center py-5 w-100"><h5 class="text-secondary">No playlists found</h5></div>');
            return;
        }

        playlists.forEach(playlist => {
            const coverImg = playlist.cover_image 
                ? `../SoundSphere_backend/${playlist.cover_image}`
                : 'https://images.unsplash.com/photo-1470225620780-dba8ba36b745?w=600';
            
            const visibilityStr = (playlist.visibility || 'public').charAt(0).toUpperCase() + (playlist.visibility || 'public').slice(1);
            const songCount = playlist.total_songs || 0;

            let html = `
                <div class="album-large-card" data-visibility="${playlist.visibility}">
                    <div class="album-cover-large">
                        <img src="${coverImg}" alt="${playlist.playlist_name}">
                        <div class="album-overlay-large">
                            <button class="play-album-btn">
                                <i class="fas fa-play"></i>
                            </button>
                        </div>
                    </div>
                    <div class="album-info-large">
                        <div class="album-meta-badges">
                            <span class="year-badge">${visibilityStr}</span>
                            <span class="type-badge">Playlist</span>
                        </div>
                        <h5 class="album-title-large">${playlist.playlist_name}</h5>
                        <p class="album-artist-large">Created by You</p>
                        <div class="album-stats-large">
                            <span><i class="fas fa-music me-1"></i>${songCount} songs</span>
                        </div>
                        <div class="album-actions-large">
                            <button class="btn-album-action secondary" onclick="window.location.href='edit_playlist.php?id=${playlist.playlist_id}'">
                                <i class="fas fa-edit me-1"></i>Edit
                            </button>
                            <button class="btn-album-action danger" onclick="deletePlaylist(${playlist.playlist_id})">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </div>
                </div>`;
            container.append(html);
        });
    }

    function renderTableView(playlists) {
        const container = $('#tableView');
        container.empty();

        if (playlists.length === 0) {
            return;
        }

        playlists.forEach(playlist => {
            const coverImg = playlist.cover_image 
                ? `../SoundSphere_backend/${playlist.cover_image}`
                : 'https://images.unsplash.com/photo-1470225620780-dba8ba36b745?w=600';
            
            const visibilityStr = (playlist.visibility || 'public').charAt(0).toUpperCase() + (playlist.visibility || 'public').slice(1);
            const songCount = playlist.total_songs || 0;
            const dateStr = playlist.created_at ? new Date(playlist.created_at).toLocaleDateString() : 'N/A';

            let html = `
                <div class="album-row">
                    <div class="album-cover-small">
                        <img src="${coverImg}" alt="${playlist.playlist_name}">
                        <div class="play-overlay-small">
                            <i class="fas fa-play"></i>
                        </div>
                    </div>
                    <div class="album-details-row">
                        <h6 class="album-title-row mb-0">${playlist.playlist_name}</h6>
                        <p class="album-artist-row mb-0">Created by You</p>
                    </div>
                    <div class="album-type-row">
                        <span class="type-badge-small">${visibilityStr}</span>
                    </div>
                    <div class="album-year-row">${dateStr}</div>
                    <div class="album-songs-row">
                        <i class="fas fa-music me-1"></i>${songCount} songs
                    </div>
                    <div class="album-actions-row">
                        <button class="action-btn-row edit" title="Edit" onclick="window.location.href='edit_playlist.php?id=${playlist.playlist_id}'">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button class="action-btn-row delete" title="Delete" onclick="deletePlaylist(${playlist.playlist_id})">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>`;
            container.append(html);
        });
    }

    function deletePlaylist(id) {
        if (!confirm('Are you sure you want to delete this playlist?')) return;

        $.ajax({
            url: API_URL + '/' + id,
            type: 'DELETE',
            xhrFields: { withCredentials: true },
            success: function (response) {
                if (response.success) {
                    toast.success('Playlist deleted', 'Success');
                    loadPlaylists();
                }
            },
            error: function(err) {
                console.error(err);
                toast.error('Failed to delete playlist', 'Error');
            }
        });
    }

    function debounce(func, wait) {
        let timeout;
        return function () {
            const context = this, args = arguments;
            clearTimeout(timeout);
            timeout = setTimeout(() => func.apply(context, args), wait);
        };
    }
</script>

<?php include '../musicplayer.php'; ?>
<?php include 'footer.php'; ?>
