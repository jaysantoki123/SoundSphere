<?php 
$page_title = "Songs - Admin Panel";
include 'check_session.php';
include 'header.php';
include '../layout-start.php';
?>

<?php include 'sidebar.php'; ?>

<!-- Main Content -->
<div class="main-content" id="mainContent">
    <?php include 'navbar.php'; ?>

    <!-- Songs Content -->
    <div class="container-fluid py-4">
        <div class="px-3 px-md-4">
            <!-- Page Header -->
            <div class="mb-4 d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3">
                <div>
                    <h2 class="text-white fw-bold mb-1">
                        <span class="gradient-text">Songs Library</span>
                    </h2>
                    <p class="text-secondary mb-0">Browse and manage your complete music catalog.</p>
                </div>
                <div class="d-flex gap-2">
                   
                    <button class="btn px-4 py-2 rounded-3 fw-semibold" style="background: linear-gradient(135deg, #ff7a18, #ffb347); color: white; border: none;" onclick="window.location.href='add_song.php'">
                        <i class="fas fa-plus me-2"></i>Add Song
                    </button>
                </div>
            </div>

            <!-- Stats Overview -->
            <div class="row g-4 mb-4">
                <div class="col-12 col-md-4">
                    <div class="stats-card">
                        <div class="stats-icon" style="background: rgba(255, 122, 24, 0.15); color: #ff7a18;">
                            <i class="fas fa-music"></i>
                        </div>
                        <div class="stats-info">
                            <p class="text-secondary mb-0">Total Songs</p>
                            <h3 class="text-white mb-0" id="statTotalSongs">0</h3>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-4">
                    <div class="stats-card">
                        <div class="stats-icon" style="background: rgba(143, 75, 255, 0.15); color: #8f4bff;">
                            <i class="fas fa-play-circle"></i>
                        </div>
                        <div class="stats-info">
                            <p class="text-secondary mb-0">Total Play Count</p>
                            <h3 class="text-white mb-0" id="statTotalPlays">0</h3>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-4">
                    <div class="stats-card">
                        <div class="stats-icon" style="background: rgba(34, 197, 94, 0.15); color: #22C55E;">
                            <i class="fas fa-fire"></i>
                        </div>
                        <div class="stats-info">
                            <p class="text-secondary mb-0">Featured Songs</p>
                            <h3 class="text-white mb-0" id="statFeaturedSongs">0</h3>
                        </div>
                    </div>
                </div>
            </div>

              <!-- Search and Filter Bar -->
              <div class="dashboard-card rounded-4 p-3 mb-4">
                <div class="row g-3 align-items-center">
                    <div class="col-md-4">
                        <div class="search-box-user">
                            <i class="fas fa-search"></i>
                            <input type="text" id="searchSong" placeholder="Search by title or artist...">
                        </div>
                    </div>
                    <div class="col-6 col-md-2">
                        <select class="form-select custom-input" id="filterStatus">
                            <option value="">All Status</option>
                            <option value="published">Published</option>
                            <option value="draft">Draft</option>
                            <option value="archived">Archived</option>
                        </select>
                    </div>
                    <div class="col-6 col-md-2">
                        <select class="form-select custom-input" id="sortSongs">
                            <option value="newest">Newest First</option>
                            <option value="oldest">Oldest First</option>
                            <option value="plays">Most Played</option>
                            <option value="alphabetical">Alphabetical</option>
                        </select>
                    </div>
                    <div class="col-6 col-md-2">
                        <!-- Spacer for alignment -->
                    </div>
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

            <!-- Songs List View (Default) -->
            <div class="songs-list-view" id="songsContainer">
                <!-- Dynamic Content Loaded Here -->
            </div>
            
            <!-- Songs Grid View -->
            <div class="songs-grid-view d-none" id="songsGridContainer">
                <!-- Dynamic Content Loaded Here -->
            </div>

            <div class="mt-4">
                <hr class="border-secondary">
            </div>


            <!-- Pagination -->
            <div class="d-flex justify-content-between align-items-center mt-4" id="paginationContainer">
                <p class="text-secondary mb-0" id="paginationInfo">Showing 0-0 of 0 songs</p>
                <nav>
                    <ul class="pagination mb-0" id="paginationList">
                        <!-- Dynamic Pagination Here -->
                    </ul>
                </nav>
            </div>
        </div>
    </div>
</div>



<script>
    const API_URL = 'http://localhost:5000/api/admin/songs';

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

    let currentPage = 1;
    let currentLimit = 10;
    let currentView = 'list'; // 'list' or 'grid'

    $(document).ready(function() {
        loadSongs();

        // Search Input
        $('#searchSong').on('input', debounce(function() {
            currentPage = 1;
            loadSongs();
        }, 500));

        // Filters
        $('#filterStatus, #sortSongs').on('change', function() {
            currentPage = 1;
            loadSongs();
        });

        // View Toggles
        $('#viewCards').on('click', function() {
            currentView = 'list';
            $(this).addClass('active');
            $('#viewTable').removeClass('active');
            $('#songsContainer').removeClass('d-none');
            $('#songsGridContainer').addClass('d-none');
        });

        $('#viewTable').on('click', function() {
            currentView = 'grid';
            $(this).addClass('active');
            $('#viewCards').removeClass('active');
            $('#songsContainer').addClass('d-none');
            $('#songsGridContainer').removeClass('d-none');
        });
    });

    function loadSongs() {
        const search = $('#searchSong').val();
        const status = $('#filterStatus').val();
        const sort = $('#sortSongs').val();

        $.ajax({
            url: API_URL,
            type: 'GET',
            data: {
                page: currentPage,
                limit: currentLimit,
                search: search,
                status: status,
                sort: sort
            },
            xhrFields: {
                withCredentials: true
            },
            success: function(response) {
                if (response.success) {
                    renderSongs(response.data);
                    renderPagination(response.pagination);
                    
                    // Update stats
                    if (response.summary) {
                        $('#statTotalSongs').text(response.summary.total_songs.toLocaleString());
                        $('#statTotalPlays').text(formatPlayCount(response.summary.total_plays));
                        $('#statFeaturedSongs').text(response.summary.featured_count.toLocaleString());
                    } else if (response.data) {
                        // Fallback: calculate from current page data
                        const totalPlays = response.data.reduce((acc, song) => acc + (song.total_plays || 0), 0);
                        const featuredCount = response.data.filter(song => song.is_featured).length;
                        
                        $('#statTotalSongs').text(response.pagination.total.toLocaleString());
                        $('#statTotalPlays').text(formatPlayCount(totalPlays) + '+');
                        $('#statFeaturedSongs').text(featuredCount + '+');
                    }
                }
            },
            error: function(err) {
                console.error('Error fetching songs:', err);
                if (err.status === 401 || err.status === 403) {
                    toast.error('Unauthorized access. Please log in as Admin.', 'Error');
                }
            }
        });
    }

    function formatDuration(seconds) {
        if (!seconds) return '--:--';
        const mins = Math.floor(seconds / 60);
        const secs = Math.floor(seconds % 60);
        return `${mins}:${secs.toString().padStart(2, '0')}`;
    }

    function renderSongs(songs) {
        const listContainer = $('#songsContainer');
        const gridContainer = $('#songsGridContainer');
        
        listContainer.empty();
        gridContainer.empty();

        if (songs.length === 0) {
            const noData = `<div class="text-center py-5"><h4 class="text-secondary">No songs found</h4></div>`;
            listContainer.append(noData);
            gridContainer.append(noData);
            return;
        }

        songs.forEach((song, index) => {
            const songNumber = (currentPage - 1) * currentLimit + index + 1;
            const coverImageUrl = song.cover_image ? `../SoundSphere_backend/images/song_covers/${song.cover_image}` : 'https://images.unsplash.com/photo-1511379938547-c1f69419868d?w=400';
            const artistName = song.artist_name || 'Unknown Artist';
            const albumTitle = song.album_title || 'No Album';
            const genre = song.genre || 'Unknown';
            const duration = formatDuration(song.duration);
            const status = song.status || 'draft';
            const playCount = song.total_plays || 0;
            const isFeatured = song.is_featured;
            const isTrending = playCount >= 500 || isFeatured; // Define trending as 500+ plays or featured

            // Status badge styling
            let statusBadgeClass = '';
            let statusBadgeStyle = '';
            if (status === 'published') {
                statusBadgeStyle = 'background: rgba(34, 197, 94, 0.15); color: #22C55E;';
            } else if (status === 'draft') {
                statusBadgeStyle = 'background: rgba(255, 193, 7, 0.15); color: #ffc107;';
            } else if (status === 'archived') {
                statusBadgeStyle = 'background: rgba(107, 114, 128, 0.15); color: #9CA3AF;';
            }

            // Row class for featured/trending
            const rowClass = isTrending ? 'song-row trending' : 'song-row';
            const numberHtml = isTrending 
                ? `<div class="song-number trending-badge"><i class="fas fa-fire"></i></div>` 
                : `<div class="song-number">#${songNumber}</div>`;

            // List View Row
            const rowHtml = `
                <div class="${rowClass}" data-genre="${genre.toLowerCase()}" data-status="${status}">
                    ${numberHtml}
                    <div class="song-thumbnail">
                        <img src="${coverImageUrl}" alt="${song.song_title}">
                        <div class="play-overlay">
                            <i class="fas fa-play"></i>
                        </div>
                    </div>
                    <div class="song-details">
                        <div class="song-title-artist">
                            <h6 class="song-title mb-0">${song.song_title}</h6>
                            <p class="song-artist mb-0">${artistName}</p>
                        </div>
                    </div>
                    <div class="song-album">${albumTitle}</div>
                    <div class="song-genre">
                        <span class="genre-badge" style="${status === 'draft' ? statusBadgeStyle : ''}">${status === 'draft' ? 'Draft' : genre}</span>
                    </div>
                    <div class="song-duration">${duration}</div>
                    <div class="song-plays" style="color: #ff7a18; font-weight: 600;">
                        <i class="fas fa-play-circle me-1"></i>${formatPlayCount(playCount)} plays
                    </div>
                    <div class="song-actions-row">
                        <button class="action-btn" title="Edit" onclick="window.location.href='edit_song.php?id=${song.song_id}'">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button class="action-btn delete-btn" title="Delete" onclick="deleteSong(${song.song_id})">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>
            `;
            listContainer.append(rowHtml);

            // Grid View Card
            let cardBadge = '';
            if (isTrending) {
                const label = isFeatured ? 'Featured' : 'Trending';
                cardBadge = `<div class="card-badge trending-badge-card" style="background: linear-gradient(135deg, #ff7a18, #ffb347);"><i class="fas fa-fire me-1"></i>${label}</div>`;
            } else if (status === 'draft') {
                cardBadge = `<div class="card-badge" style="background: rgba(255, 193, 7, 0.25); color: #ffc107;">Draft</div>`;
            } else if (status === 'published') {
                cardBadge = `<div class="card-badge" style="background: linear-gradient(135deg, #22C55E, #4ade80);">Published</div>`;
            }

            const cardHtml = `
                <div class="song-card">
                    <div class="song-card-image">
                        <img src="${coverImageUrl}" alt="${song.song_title}">
                        <div class="card-play-overlay">
                            <button class="card-play-btn">
                                <i class="fas fa-play"></i>
                            </button>
                        </div>
                        ${cardBadge}
                    </div>
                    <div class="song-card-content">
                        <h5 class="song-card-title">${song.song_title}</h5>
                        <p class="song-card-artist">${artistName}</p>
                        <div class="song-card-meta">
                            <span class="genre-badge-card">${genre}</span>
                            <span class="plays-badge" style="color: #ff7a18; font-weight: 600;">
                                <i class="fas fa-play-circle me-1"></i>${formatPlayCount(playCount)} plays
                            </span>
                        </div>
                    </div>
                    <div class="song-card-footer">
                        <button class="btn-user-action" onclick="window.location.href='edit_song.php?id=${song.song_id}'">
                            <i class="fas fa-eye me-1"></i>Edit Song
                        </button>
                        <div class="song-actions-dropdown">
                            <button class="btn-user-more" onclick=deleteSong(${song.song_id})>
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </div>
                </div>
            `;
            gridContainer.append(cardHtml);
        });
    }

    function formatPlayCount(count) {
        if (count >= 1000000) return (count / 1000000).toFixed(1) + 'M';
        if (count >= 1000) return (count / 1000).toFixed(1) + 'K';
        return count;
    }

    function renderPagination(pagination) {
        const container = $('#paginationList');
        const info = $('#paginationInfo');
        
        container.empty();
        
        const start = (pagination.page - 1) * pagination.limit + 1;
        const end = Math.min(pagination.page * pagination.limit, pagination.total);
        info.text(`Showing ${pagination.total === 0 ? 0 : start}-${end} of ${pagination.total} songs`);

        // Prev
        container.append(`
            <li class="page-item ${pagination.page === 1 ? 'disabled' : ''}">
                <a class="page-link" href="javascript:void(0)" onclick="changePage(${pagination.page - 1})">
                    <i class="fas fa-chevron-left"></i>
                </a>
            </li>
        `);

        // Pages
        for (let i = 1; i <= pagination.totalPages; i++) {
            if (i === 1 || i === pagination.totalPages || (i >= pagination.page - 2 && i <= pagination.page + 2)) {
                container.append(`
                    <li class="page-item ${i === pagination.page ? 'active' : ''}">
                        <a class="page-link" href="javascript:void(0)" onclick="changePage(${i})">${i}</a>
                    </li>
                `);
            } else if (i === pagination.page - 3 || i === pagination.page + 3) {
                container.append(`<li class="page-item"><span class="page-link">...</span></li>`);
            }
        }

        // Next
        container.append(`
            <li class="page-item ${pagination.page === pagination.totalPages || pagination.totalPages === 0 ? 'disabled' : ''}">
                <a class="page-link" href="javascript:void(0)" onclick="changePage(${pagination.page + 1})">
                    <i class="fas fa-chevron-right"></i>
                </a>
            </li>
        `);
    }

    function changePage(page) {
        if (page < 1) return;
        currentPage = page;
        loadSongs();
    }

    function debounce(func, wait) {
        let timeout;
        return function() {
            const context = this, args = arguments;
            clearTimeout(timeout);
            timeout = setTimeout(() => func.apply(context, args), wait);
        };
    }

    function deleteSong(songId) {
        if (!confirm('Are you sure you want to delete this song?')) return;
        
        $.ajax({
            url: `${API_URL}/${songId}`,
            type: 'DELETE',
            xhrFields: {
                withCredentials: true
            },
            success: function(response) {
                if (response.success) {
                    toast.success(response.message, 'Success');
                    loadSongs();
                } else {
                    toast.error('Failed to delete song.', 'Error');
                }
            },
            error: function(xhr) {
                const msg = xhr.responseJSON ? xhr.responseJSON.message : 'Failed to delete song.';
                toast.error(msg, 'Error');
            }
        });
    }
</script>

<?php include '../musicplayer.php'; ?>
<?php include 'footer.php'; ?>
