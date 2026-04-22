<?php
$page_title = "My Songs - MusicStream";
include 'check_session.php';
include 'header.php';
include '../layout-start.php';
?>

<?php include 'sidebar.php'; ?>

<!-- Main Content -->
<div class="main-content" id="mainContent">
    <?php include 'navbar.php'; ?>

    <!-- My Songs Content -->
    <div class="container-fluid py-4">
        <div class="px-3 px-md-4">

            <!-- Page Header -->
            <div class="page-header">
                <div class="header-left">
                    <h1>My Songs</h1>
                    <p>Manage and track your music collection</p>
                </div>
                <div class="header-right">
                    <a href="upload.php" class="btn-action btn-upload">
                        <i class="fas fa-plus"></i>
                        Upload New Song
                    </a>
                </div>
            </div>

            <!-- Stats Overview -->
            <div class="stats-overview">
                <div class="stat-card">
                    <div class="stat-label">Total Songs</div>
                    <div class="stat-value" id="stat-total">0</div>
                </div>
                <div class="stat-card">
                    <div class="stat-label">Published</div>
                    <div class="stat-value" id="stat-published">0</div>
                </div>
                <div class="stat-card">
                    <div class="stat-label">Drafts</div>
                    <div class="stat-value" id="stat-drafts">0</div>
                </div>
                <div class="stat-card">
                    <div class="stat-label">Total Likes</div>
                    <div class="stat-value" id="stat-likes">0</div>
                </div>
            </div>

            <!-- Filter Section -->
            <div class="dashboard-card rounded-4 p-3 mb-4">
                <div class="row g-3 align-items-center">
                    <div class="col-md-4">
                        <div class="search-box-user">
                            <i class="fas fa-search"></i>
                            <input type="text" id="searchSong" placeholder="Search your songs...">
                        </div>
                    </div>
                    <!-- Status Filter -->
                    <div class="col-6 col-md-3">
                        <select class="form-select custom-input" id="filterStatus">
                            <option value="">All Status</option>
                            <option value="published">Published</option>
                            <option value="draft">Draft</option>
                        </select>
                    </div>
                    <!-- Sort By -->
                    <div class="col-6 col-md-3">
                        <select class="form-select custom-input" id="sortBy">
                            <option value="newest">Newest First</option>
                            <option value="oldest">Oldest First</option>
                            <option value="name">Name A-Z</option>
                        </select>
                    </div>
                    <!-- View Toggle -->
                    <div class="col-6 col-md-2">
                        <div class="view-toggle-user">
                            <button class="view-btn active" id="viewCards">
                                <i class="fas fa-th"></i>
                            </button>
                            <button class="view-btn" id="viewTable">
                                <i class="fas fa-list"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Songs Grid View -->
            <div class="songs-grid active" id="gridView">
                <!-- Dynamic Content Loading -->
            </div>

            <!-- Songs List View -->
            <div class="songs-list" id="listView" style="display: none;">
                <div class="list-table">
                    <table class="table" style="color: white;">
                        <thead>
                            <tr>
                                <th>Song</th>
                                <th>Status</th>
                                <th>Visibility</th>
                                <th>Duration</th>
                                <th>Date</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="tableBody">
                            <!-- Dynamic Content Loading -->
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="mt-4">
                <hr class="border-secondary">
            </div>

            <!-- Empty State Container -->
            <div id="emptyState" class="text-center py-5" style="display: none;">
                <h4 class="text-secondary">No songs found.</h4>
            </div>

        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    // Configure toast
    if (typeof toast !== 'undefined') {
        toast.configure({
            closeButton: true,
            progressBar: true,
            position: 'top-right',
            duration: 3000,
            pauseOnHover: true,
            newestOnTop: true,
            maxToasts: 5
        });
    }

    // View Toggles
    $('#viewCards').on('click', function () {
        $(this).addClass('active');
        $('#viewTable').removeClass('active');
        $('#gridView').css('display', 'grid');
        $('#listView').hide();
    });

    $('#viewTable').on('click', function () {
        $(this).addClass('active');
        $('#viewCards').removeClass('active');
        $('#gridView').hide();
        $('#listView').show();
    });

    // Main App Logic
    let allSongs = [];
    let currentArtistName = "Me";

    $(document).ready(function() {
        // Fetch User Profile First
        $.ajax({
            url: 'http://localhost:5000/auth/profile',
            type: 'GET',
            xhrFields: { withCredentials: true },
            success: function(profileResponse) {
                if (profileResponse && profileResponse.name) {
                    currentArtistName = profileResponse.name;
                }
                loadSongs();
            },
            error: function() {
                loadSongs(); // Proceed anyway
            }
        });

        // Filter events
        $('#searchSong, #filterStatus, #sortBy').on('input change', function() {
            renderSongs();
        });
    });

    function loadSongs() {
        $.ajax({
            url: 'http://localhost:5000/api/artists/my-songs',
            type: 'GET',
            xhrFields: {
                withCredentials: true
            },
            success: function(response) {
                if (response.success && response.songs) {
                    allSongs = response.songs;
                    updateStats();
                    renderSongs();
                }
            },
            error: function(err) {
                console.error('Error fetching songs:', err);
                if (typeof toast !== 'undefined') {
                    toast.error('Failed to load songs.', 'Error');
                }
            }
        });
    }

    function updateStats() {
        $('#stat-total').text(allSongs.length);
        const published = allSongs.filter(s => s.status === 'published').length;
        $('#stat-published').text(published);
        const drafts = allSongs.filter(s => s.status === 'draft').length;
        $('#stat-drafts').text(drafts);
        
        // Calculate total likes from all songs
        const totalLikes = allSongs.reduce((sum, s) => sum + (parseInt(s.total_likes) || 0), 0);
        $('#stat-likes').text(totalLikes.toLocaleString());
    }

    function formatDuration(sec) {
        if (!sec) return '0:00';
        const mins = Math.floor(sec / 60);
        const secs = sec % 60;
        return `${mins}:${secs < 10 ? '0' : ''}${secs}`;
    }

    function renderSongs() {
        const gridView = $('#gridView');
        const tableBody = $('#tableBody');
        const emptyState = $('#emptyState');

        gridView.empty();
        tableBody.empty();

        const searchTerm = $('#searchSong').val().toLowerCase();
        const statusFilter = $('#filterStatus').val();
        const sortBy = $('#sortBy').val();

        let filteredSongs = [...allSongs];

        // Search text
        if (searchTerm) {
            filteredSongs = filteredSongs.filter(song => 
                (song.song_title || '').toLowerCase().includes(searchTerm)
            );
        }

        // Status filter
        if (statusFilter) {
            filteredSongs = filteredSongs.filter(song => song.status === statusFilter);
        }

        // Sorting
        filteredSongs.sort((a, b) => {
            if (sortBy === 'newest') return new Date(b.created_at) - new Date(a.created_at);
            if (sortBy === 'oldest') return new Date(a.created_at) - new Date(b.created_at);
            if (sortBy === 'name') return (a.song_title || '').localeCompare(b.song_title || '');
            return 0;
        });

        if (filteredSongs.length === 0) {
            gridView.hide();
            listView.style.display === 'block' ? null : $('#listView').hide();
            emptyState.show();
            return;
        }

        emptyState.hide();
        // Restore active view display
        if ($('#viewCards').hasClass('active')) {
            gridView.css('display', 'grid');
        } else {
            $('#listView').show();
        }

        filteredSongs.forEach(song => {
            const dateStr = new Date(song.created_at).toLocaleDateString('en-US', {
                month: 'short', day: 'numeric', year: 'numeric'
            });
            const coverImage = song.cover_image 
                ? `../SoundSphere_backend/images/song_covers/${song.cover_image}` 
                : 'https://images.unsplash.com/photo-1514525253161-7a46d19cd819?w=400';

            const statusClass = song.status === 'published' ? 'status-published' : 'status-draft';
            const statusLabel = (song.status || 'draft').charAt(0).toUpperCase() + (song.status || 'draft').slice(1);
            const durationStr = formatDuration(song.duration);

            // GRID CARD
            const cardHtml = `
                <div class="song-card">
                    <div class="song-cover">
                        <img src="${coverImage}" alt="Song">
                        <div class="song-status ${statusClass}">${statusLabel}</div>
                        <div class="song-plays">
                            <i class="fas fa-play"></i> ${song.total_plays || 0}
                        </div>
                    </div>
                    <div class="song-info">
                        <div class="song-title">${song.song_title || 'Untitled'}</div>
                        <div class="song-artist">${currentArtistName}</div>
                        <div class="song-meta">
                            <div class="song-date">${dateStr}</div>
                            <div class="song-likes">
                                <i class="fas fa-heart"></i> ${song.total_likes || 0}
                            </div>
                        </div>
                        <div class="d-flex gap-2 mt-3 pt-3 border-top border-secondary border-opacity-25">
                            <a href="edit_song.php?id=${song.song_id}" class="btn btn-sm flex-fill" style="background: rgba(255,255,255,0.1); color: white;"><i class="fas fa-edit me-1"></i> Edit</a>
                            <button onclick="deleteSong(${song.song_id})" class="btn btn-sm flex-fill" style="background: rgba(255,79,109,0.1); color: #ff4f6d;"><i class="fas fa-trash me-1"></i> Delete</button>
                        </div>
                    </div>
                </div>
            `;
            gridView.append(cardHtml);

            // LIST ROW
            const rowClassStatus = song.status === 'published' ? 'badge-published' : 'badge-draft';
            const rowHtml = `
                <tr>
                    <td>
                        <div class="table-song-info">
                            <img src="${coverImage}" alt="Song" class="table-song-thumb" style="width:50px; height:50px; border-radius:8px; object-fit:cover; margin-right:15px;">
                            <div class="table-song-details">
                                <h6 style="margin-bottom:2px; font-weight:600;">${song.song_title || 'Untitled'}</h6>
                                <p style="margin-bottom:0; color:#9CA3AF; font-size:13px;">${currentArtistName}</p>
                            </div>
                        </div>
                    </td>
                    <td><span class="badge ${rowClassStatus}">${statusLabel}</span></td>
                    <td>${song.visibility || 'Public'}</td>
                    <td>${durationStr}</td>
                    <td>${dateStr}</td>
                    <td class="text-end">
                        <a href="edit_song.php?id=${song.song_id}" class="btn btn-sm" style="background: rgba(255,255,255,0.1); color: white;"><i class="fas fa-edit"></i></a>
                        <button onclick="deleteSong(${song.song_id})" class="btn btn-sm" style="background: rgba(255,79,109,0.1); color: #ff4f6d;"><i class="fas fa-trash"></i></button>
                    </td>
                </tr>
            `;
            tableBody.append(rowHtml);
        });
    }
    
    function deleteSong(id) {
        if (!confirm('Are you sure you want to delete this song?')) return;
        $.ajax({
            url: 'http://localhost:5000/api/artists/songs/' + id,
            type: 'DELETE',
            xhrFields: { withCredentials: true },
            success: function(response) {
                if (response.success) {
                    if (typeof toast !== 'undefined') toast.success('Song deleted successfully!');
                    loadSongs();
                } else {
                    if (typeof toast !== 'undefined') toast.error(response.message || 'Failed to delete song.');
                }
            },
            error: function(xhr) {
                const msg = xhr.responseJSON ? xhr.responseJSON.message : 'Error deleting song';
                if (typeof toast !== 'undefined') toast.error(msg);
            }
        });
    }
</script>

<!-- Add Toast Utilities -->
<link rel="stylesheet" href="../css/toast.css">
<script src="../js/toast.js"></script>

<?php include '../musicplayer.php'; ?>
<?php include 'footer.php'; ?>
