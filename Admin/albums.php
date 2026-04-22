<?php
$page_title = "Albums - Admin Panel";
include 'check_session.php';
include 'header.php';
include '../layout-start.php';
?>

<?php include 'sidebar.php'; ?>

<!-- Main Content -->
<div class="main-content" id="mainContent">
    <?php include 'navbar.php'; ?>

    <!-- Albums Content -->
    <div class="container-fluid py-4">
        <div class="px-3 px-md-4">
            <!-- Page Header -->
            <div
                class="mb-4 d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3">
                <div>
                    <h2 class="text-white fw-bold mb-1">
                        <span class="gradient-text">Albums Collection</span>
                    </h2>
                    <p class="text-secondary mb-0">Browse and manage all albums in your music catalog.</p>
                </div>
                <div class="d-flex gap-2">
                    <button class="btn px-4 py-2 rounded-3 fw-semibold"
                        style="background: transparent; color: white; border: 1px solid rgba(255, 255, 255, 0.2);">
                        <i class="fas fa-filter me-2"></i>Filters
                    </button>
                    <button class="btn px-4 py-2 rounded-3 fw-semibold"
                        style="background: linear-gradient(135deg, #ff7a18, #ffb347); color: white; border: none;"
                        onclick="window.location.href='add_album.php'">
                        <i class="fas fa-plus me-2"></i>Add Album
                    </button>
                </div>
            </div>

            <!-- Stats Row -->
            <!-- <div class="row g-3 mb-4">
                <div class="col-6 col-md-3">
                    <div class="album-stat-card">
                        <div class="stat-number gradient-text">1,256</div>
                        <div class="stat-label">Total Albums</div>
                        <div class="stat-trend positive">
                            <i class="fas fa-arrow-up me-1"></i>+5%
                        </div>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="album-stat-card">
                        <div class="stat-number"
                            style="background: linear-gradient(135deg, #22C55E, #4ade80); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">
                            1,184</div>
                        <div class="stat-label">Published</div>
                        <div class="stat-trend positive">
                            <i class="fas fa-arrow-up me-1"></i>+12
                        </div>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="album-stat-card">
                        <div class="stat-number"
                            style="background: linear-gradient(135deg, #8f4bff, #b794f6); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">
                            248</div>
                        <div class="stat-label">Artists</div>
                        <div class="stat-trend positive">
                            <i class="fas fa-arrow-up me-1"></i>+8
                        </div>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="album-stat-card">
                        <div class="stat-number"
                            style="background: linear-gradient(135deg, #3B82F6, #60A5FA); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">
                            4.2M</div>
                        <div class="stat-label">Total Streams</div>
                        <div class="stat-trend positive">
                            <i class="fas fa-arrow-up me-1"></i>+23%
                        </div>
                    </div>
                </div>
            </div> -->



            <!-- Search and View Options -->
            <!-- <div class="dashboard-card rounded-4 p-3 mb-4">
                <div class="row g-3 align-items-center">
                    <div class="col-md-3">
                        <div class="search-box-album">
                            <i class="fas fa-search"></i>
                            <input type="text" id="searchAlbum" placeholder="Search albums or artists...">
                        </div>
                    </div>
                    <div class="col-6 col-md-2">
                        <select class="form-select custom-input" id="filterYear">
                            <option value="">All Years</option>
                            <option value="2024">2024</option>
                            <option value="2023">2023</option>
                            <option value="2022">2022</option>
                            <option value="2021">2021</option>
                        </select>
                    </div>
                    <div class="col-6 col-md-2">
                        <select class="form-select custom-input" id="filterGenre">
                            <option value="">All Genres</option>
                            <option value="pop">Pop</option>
                            <option value="rock">Rock</option>
                            <option value="electronic">Electronic</option>
                            <option value="hiphop">Hip Hop</option>
                        </select>
                    </div>
                    <div class="col-6 col-md-2">
                        <select class="form-select custom-input" id="sortBy">
                            <option value="recent">Recent</option>
                            <option value="popular">Popular</option>
                            <option value="az">A-Z</option>
                            <option value="year">Year</option>
                        </select>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="view-toggle-group">
                            <button class="view-toggle-btn active" id="viewLarge">
                                <i class="fas fa-th-large"></i>
                             
                            </button>
                            <button class="view-toggle-btn" id="viewCompact">
                                <i class="fas fa-list"></i>
                            
                            </button>
                        </div>
                    </div>
                </div>
            </div> -->

            <div class="dashboard-card rounded-4 p-3 mb-4">
                <div class="row g-3 align-items-center">
                    <div class="col-md-4">
                        <div class="search-box-user">
                            <i class="fas fa-search"></i>
                            <input type="text" id="searchAlbum" placeholder="Search by album title or artist...">
                        </div>
                    </div>
                    <div class="col-6 col-md-2">
                        <select class="form-select custom-input" id="filterPlan">
                            <option value="">All Plans</option>
                            <option value="free">Free</option>
                            <option value="premium">Premium</option>
                            <option value="pro">Pro</option>
                        </select>
                    </div>
                    <div class="col-6 col-md-2">
                        <select class="form-select custom-input" id="filterStatus">
                            <option value="">All Status</option>
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                            <option value="suspended">Suspended</option>
                        </select>
                    </div>
                    <div class="col-6 col-md-2">
                        <select class="form-select custom-input" id="sortBy">
                            <option value="recent">Recent</option>
                            <option value="name">Name A-Z</option>
                            <option value="activity">Most Active</option>
                            <option value="revenue">Top Revenue</option>
                        </select>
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

            <!-- Albums Grid (Large View - Default) -->
            <div class="albums-large-view" id="albumsContainer"></div>

            <!-- Albums Compact View (List) -->
            <div class="albums-compact-view d-none" id="albumsCompactContainer"></div>

            <div class="mt-4">
                <hr class="border-secondary">
            </div>


            <!-- Pagination -->
            <div class="d-flex justify-content-between align-items-center mt-4">
                <p class="text-secondary mb-0" id="paginationInfo">Showing 0-0 of 0 albums</p>
                <nav>
                    <ul class="pagination mb-0" id="paginationList">
                        <!-- Dynamic Pagination Here -->
                    </ul>
                </nav>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    const API_URL = 'http://localhost:5000/api/admin/albums';
    let currentPage = 1;
    let currentLimit = 10;
    let currentView = 'cards'; // 'cards' or 'table'

    $(document).ready(function () {
        loadAlbums();

        // Search Input
        $('#searchAlbum').on('input', debounce(function () {
            currentPage = 1;
            loadAlbums();
        }, 500));

        // Filters
        $('#filterStatus, #sortBy').on('change', function () {
            currentPage = 1;
            loadAlbums();
        });

        // View Toggles
        $('#viewCards').on('click', function () {
            currentView = 'cards';
            $(this).addClass('active');
            $('#viewTable').removeClass('active');
            $('#albumsContainer').css('display', 'grid');
            $('#albumsCompactContainer').addClass('d-none').css('display', 'none');
        });

        $('#viewTable').on('click', function () {
            currentView = 'table';
            $(this).addClass('active');
            $('#viewCards').removeClass('active');
            $('#albumsContainer').css('display', 'none');
            $('#albumsCompactContainer').removeClass('d-none').css('display', 'block');
        });
    });

    function loadAlbums() {
        const search = $('#searchAlbum').val();
        const status = $('#filterStatus').val();
        const sort = $('#sortBy').val();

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
            success: function (response) {
                if (response.success) {
                    renderAlbums(response.data);
                    renderPagination(response.pagination);
                }
            },
            error: function (err) {
                console.error('Error fetching albums:', err);
                if (err.status === 401 || err.status === 403) {
                    showToast('Unauthorized access. Please log in as Admin.', 'error');
                } else {
                    showToast('Error loading albums.', 'error');
                }
            }
        });
    }

    function renderAlbums(albums) {
        const largeContainer = $('#albumsContainer');
        const compactContainer = $('#albumsCompactContainer');

        largeContainer.empty();
        compactContainer.empty();

        if (albums.length === 0) {
            const noData = `<div class="text-center py-5" style="grid-column: 1 / -1;"><h4 class="text-secondary">No albums found</h4></div>`;
            largeContainer.append(noData);
            compactContainer.append(noData);
            return;
        }

        albums.forEach(album => {
            const coverImage = album.cover_image ? `../SoundSphere_backend/images/album_cover_image/${album.cover_image}` : 'https://images.unsplash.com/photo-1514525253161-7a46d19cd819?w=600';
            const year = album.release_date ? new Date(album.release_date).getFullYear() : 'N/A';
            const duration = album.total_tracks ? `${album.total_tracks * 3} min` : '0 min'; // Rough calc if not present

            // Large Card
            const cardHtml = `
            <div class="album-large-card" data-genre="${album.genre || ''}" data-year="${year}">
                <div class="album-cover-large">
                    <img src="${coverImage}" alt="${album.album_title}">
                    <div class="album-overlay-large">
                        <button class="play-album-btn"><i class="fas fa-play"></i></button>
                        <div class="overlay-actions">
                            <button class="overlay-action-btn" title="Like"><i class="fas fa-heart"></i></button>
                            <button class="overlay-action-btn" title="Share"><i class="fas fa-share-alt"></i></button>
                        </div>
                    </div>
                </div>
                <div class="album-info-large">
                    <div class="album-meta-badges">
                        <span class="year-badge">${year}</span>
                        <span class="type-badge ${album.album_type === 'single' ? 'single' : ''}">${album.album_type || 'Album'}</span>
                        ${album.status === 'draft' ? '<span class="type-badge" style="background: rgba(255, 193, 7, 0.25); color: #ffc107;">Draft</span>' : ''}
                    </div>
                    <h5 class="album-title-large">${album.album_title}</h5>
                    <p class="album-artist-large">${album.artist_name || 'Unknown Artist'}</p>
                    <div class="album-stats-large">
                        <span><i class="fas fa-music me-1"></i>${album.total_tracks || 0} songs</span>
                        <span><i class="fas fa-clock me-1"></i>${duration}</span>
                    </div>
                    <div class="album-actions-large">
                        <button class="btn-album-action primary" onclick="window.location.href='edit_album.php?id=${album.album_id}'">
                            <i class="fas fa-edit me-1"></i>Edit
                        </button>
                        <button class="btn-album-action danger" onclick="deleteAlbum(${album.album_id})">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>
            </div>`;
            largeContainer.append(cardHtml);

            // Compact Row
            const rowHtml = `
            <div class="album-row" data-genre="${album.genre || ''}" data-year="${year}">
                <div class="album-cover-small">
                    <img src="${coverImage}" alt="${album.album_title}">
                    <div class="play-overlay-small"><i class="fas fa-play"></i></div>
                </div>
                <div class="album-details-row">
                    <h6 class="album-title-row mb-0">${album.album_title}</h6>
                    <p class="album-artist-row mb-0">${album.artist_name || 'Unknown Artist'}</p>
                </div>
                <div class="album-type-row">
                    <span class="type-badge-small ${album.album_type === 'single' ? 'single' : ''}">${album.album_type || 'Album'}</span>
                </div>
                <div class="album-year-row">${year}</div>
                <div class="album-songs-row"><i class="fas fa-music me-1"></i>${album.total_tracks || 0} songs</div>
                <div class="album-duration-row">${duration}</div>
                <div class="album-actions-row">
                    <button class="action-btn-row edit" title="Edit" onclick="window.location.href='edit_album.php?id=${album.album_id}'">
                        <i class="fas fa-edit"></i>
                    </button>
                    <button class="action-btn-row delete" title="Delete" onclick="deleteAlbum(${album.album_id})">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            </div>`;
            compactContainer.append(rowHtml);
        });
    }

    function renderPagination(pagination) {
        const container = $('#paginationList');
        const info = $('#paginationInfo');

        container.empty();

        const start = (pagination.page - 1) * pagination.limit + 1;
        const end = Math.min(pagination.page * pagination.limit, pagination.total);
        info.text(`Showing ${pagination.total === 0 ? 0 : start}-${end} of ${pagination.total} albums`);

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
        loadAlbums();
    }

    function debounce(func, wait) {
        let timeout;
        return function () {
            const context = this, args = arguments;
            clearTimeout(timeout);
            timeout = setTimeout(() => func.apply(context, args), wait);
        };
    }

    function deleteAlbum(id) {
        if (!confirm('Are you sure you want to delete this album?')) return;

        $.ajax({
            url: API_URL + '/' + id,
            type: 'DELETE',
            xhrFields: {
                withCredentials: true
            },
            success: function (response) {
                if (response.success) {
                    showToast('Album deleted successfully', 'success');
                    loadAlbums();
                } else {
                    showToast(response.message || 'Failed to delete album.', 'error');
                }
            },
            error: function (xhr) {
                const msg = xhr.responseJSON ? xhr.responseJSON.message : 'Failed to delete album.';
                showToast(msg, 'error');
            }
        });
    }
</script>

<!-- Add Toast Utilities -->
<link rel="stylesheet" href="../css/toast.css">
<script src="../js/toast.js"></script>

<?php include '../musicplayer.php'; ?>
<?php include 'footer.php'; ?>
