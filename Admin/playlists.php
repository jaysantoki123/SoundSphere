<?php
$page_title = "Playlists - Admin Panel";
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
            <div
                class="mb-4 d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3">
                <div>
                    <h2 class="text-white fw-bold mb-1">
                        <span class="gradient-text">Playlists Collection</span>
                    </h2>
                    <p class="text-secondary mb-0">Create and manage curated playlists for your users.</p>
                </div>
                <div class="d-flex gap-2">
                    <a href="add_playlist.php" class="btn px-4 py-2 rounded-3 fw-semibold"
                        style="background: linear-gradient(135deg, #ff7a18, #ffb347); color: white; border: none;">
                        <i class="fas fa-plus me-2"></i>Create Playlist
                    </a>
                </div>
            </div>

            <!-- Search and Filter Bar -->
            <div class="dashboard-card rounded-4 p-3 mb-4">
                <div class="row g-3 align-items-center">
                    <div class="col-md-4">
                        <div class="search-box-user">
                            <i class="fas fa-search"></i>
                            <input type="text" id="searchPlaylist" placeholder="Search playlists...">
                        </div>
                    </div>
                    <div class="col-6 col-md-2">
                        <select class="form-select custom-input" id="filterVisibility">
                            <option value="">All Visibility</option>
                            <option value="public">Public</option>
                            <option value="private">Private</option>
                            <option value="unlisted">Unlisted</option>
                        </select>
                    </div>
                    <div class="col-6 col-md-2">
                        <!-- Spacer -->
                    </div>
                    <div class="col-6 col-md-2">
                        <!-- Spacer -->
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

            <!-- Card View -->
            <div class="playlists-grid" id="playlistsCardView">
                <div class="text-center py-5 w-100">
                    <i class="fas fa-spinner fa-spin text-secondary" style="font-size: 32px;"></i>
                    <p class="text-secondary mt-3">Loading playlists...</p>
                </div>
            </div>

            <!-- Table View (hidden by default) -->
            <div class="d-none" id="playlistsTableView">
                <div class="dashboard-card rounded-4 overflow-hidden">
                    <div class="table-responsive">
                        <table class="table custom-table mb-0">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Cover</th>
                                    <th>Name</th>
                                    <th>Type</th>
                                    <th>Category</th>
                                    <th>Songs</th>
                                    <th>Visibility</th>
                                    <th>Featured</th>
                                    <th>Created</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="playlistsTableBody">
                                <!-- Dynamic rows -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="mt-4">
                <hr class="border-secondary">
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-between align-items-center mt-4">
                <p class="text-secondary mb-0" id="paginationInfo">Showing 0-0 of 0 playlists</p>
                <nav>
                    <ul class="pagination mb-0" id="paginationList">
                        <!-- Dynamic Pagination -->
                    </ul>
                </nav>
            </div>
        </div>
    </div>
</div>

<style>
    /* Playlist Table Styles */
    .custom-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
    }

    .custom-table thead th {
        background: rgba(255, 255, 255, 0.05);
        color: #888;
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        padding: 14px 16px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        white-space: nowrap;
    }

    .custom-table tbody tr {
        transition: all 0.3s ease;
    }

    .custom-table tbody tr:hover {
        background: rgba(255, 255, 255, 0.04);
    }

    .custom-table tbody td {
        padding: 14px 16px;
        color: #ccc;
        font-size: 14px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.04);
        vertical-align: middle;
    }

    .table-cover-img {
        width: 48px;
        height: 48px;
        border-radius: 10px;
        object-fit: cover;
        border: 1px solid rgba(255, 255, 255, 0.1);
    }

    .table-cover-gradient {
        width: 48px;
        height: 48px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        color: rgba(255, 255, 255, 0.5);
    }

    .table-playlist-name {
        font-weight: 600;
        color: white;
        font-size: 14px;
    }

    .table-playlist-desc {
        font-size: 12px;
        color: #888;
        max-width: 200px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .type-badge {
        font-size: 11px;
        padding: 4px 10px;
        border-radius: 6px;
        font-weight: 600;
        text-transform: capitalize;
    }

    .type-badge.admin {
        background: rgba(143, 75, 255, 0.15);
        color: #b794f6;
    }

    .type-badge.featured {
        background: rgba(255, 122, 24, 0.15);
        color: #ffb347;
    }

    .type-badge.trending {
        background: rgba(255, 79, 109, 0.15);
        color: #ff7b8f;
    }

    .type-badge.mood {
        background: rgba(34, 197, 94, 0.15);
        color: #4ade80;
    }

    .type-badge.genre {
        background: rgba(59, 130, 246, 0.15);
        color: #60A5FA;
    }

    .type-badge.user {
        background: rgba(107, 114, 128, 0.15);
        color: #9CA3AF;
    }

    .visibility-badge {
        font-size: 11px;
        padding: 4px 10px;
        border-radius: 6px;
        font-weight: 600;
        text-transform: capitalize;
    }

    .visibility-badge.public {
        background: rgba(34, 197, 94, 0.15);
        color: #22C55E;
    }

    .visibility-badge.private {
        background: rgba(255, 193, 7, 0.15);
        color: #ffc107;
    }

    .visibility-badge.unlisted {
        background: rgba(107, 114, 128, 0.15);
        color: #9CA3AF;
    }

    .featured-icon {
        font-size: 16px;
    }

    .featured-icon.yes {
        color: #ffb347;
    }

    .featured-icon.no {
        color: #444;
    }

    .table-action-btns {
        display: flex;
        gap: 6px;
    }

    .table-action-btn {
        width: 34px;
        height: 34px;
        border-radius: 8px;
        border: none;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 13px;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .table-action-btn.edit {
        background: rgba(255, 122, 24, 0.12);
        color: #ff7a18;
    }

    .table-action-btn.edit:hover {
        background: rgba(255, 122, 24, 0.25);
    }

    .table-action-btn.delete {
        background: rgba(255, 79, 109, 0.12);
        color: #ff4f6d;
    }

    .table-action-btn.delete:hover {
        background: rgba(255, 79, 109, 0.25);
    }

    /* Card cover image support */
    .playlist-cover img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
</style>


<script>
    const API_URL = 'http://localhost:5000/api/admin/playlists';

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
    let currentLimit = 12;
    let currentView = 'cards'; // 'cards' or 'table'

    $(document).ready(function () {
        loadPlaylists();

        // Search
        $('#searchPlaylist').on('input', debounce(function () {
            currentPage = 1;
            loadPlaylists();
        }, 500));

        // Filter
        $('#filterVisibility').on('change', function () {
            currentPage = 1;
            loadPlaylists();
        });

        // View Toggle
        $('#viewCards').on('click', function () {
            currentView = 'cards';
            $(this).addClass('active');
            $('#viewTable').removeClass('active');
            $('#playlistsCardView').removeClass('d-none');
            $('#playlistsTableView').addClass('d-none');
        });

        $('#viewTable').on('click', function () {
            currentView = 'table';
            $(this).addClass('active');
            $('#viewCards').removeClass('active');
            $('#playlistsCardView').addClass('d-none');
            $('#playlistsTableView').removeClass('d-none');
        });
    });

    function loadPlaylists() {
        const search = $('#searchPlaylist').val();

        $.ajax({
            url: API_URL,
            type: 'GET',
            data: {
                page: currentPage,
                limit: currentLimit,
                search: search
            },
            xhrFields: { withCredentials: true },
            success: function (response) {
                if (response.success) {
                    renderCardView(response.data);
                    renderTableView(response.data);
                    renderPagination(response.pagination);
                }
            },
            error: function (err) {
                console.error('Error fetching playlists:', err);
                if (err.status === 401 || err.status === 403) {
                    toast.error('Unauthorized access. Please log in as Admin.', 'Error');
                }
                $('#playlistsCardView').html('<div class="text-center py-5 w-100"><p class="text-danger">Failed to load playlists.</p></div>');
                $('#playlistsTableBody').html('<tr><td colspan="10" class="text-center text-danger py-4">Failed to load playlists.</td></tr>');
            }
        });
    }

    function getCoverHtml(playlist, type) {
        if (playlist.cover_image) {
            const imgSrc = `../SoundSphere_backend/${playlist.cover_image}`;
            if (type === 'card') {
                return `<img src="${imgSrc}" alt="${playlist.playlist_name}" style="width:100%;height:100%;object-fit:cover;">`;
            } else {
                return `<img src="${imgSrc}" alt="${playlist.playlist_name}" class="table-cover-img">`;
            }
        } else {
            // Fallback plain dark background
            if (type === 'card') {
                return `<div class="playlist-icon"><i class="fas fa-music"></i></div>`;
            } else {
                return `<div class="table-cover-gradient" style="background: rgba(255,255,255,0.05);"><i class="fas fa-music"></i></div>`;
            }
        }
    }

    function getCardGradient(playlist) {
        return '';
    }

    // ===== Card View =====
    function renderCardView(playlists) {
        const container = $('#playlistsCardView');
        container.empty();

        if (playlists.length === 0) {
            container.html('<div class="text-center py-5 w-100"><h5 class="text-secondary">No playlists found</h5><p class="text-secondary">Create your first playlist to get started.</p></div>');
            return;
        }

        playlists.forEach(playlist => {
            const coverContent = getCoverHtml(playlist, 'card');
            const coverStyle = playlist.cover_image ? '' : `style="background: ${getCardGradient(playlist)};"`;
            const featuredStar = playlist.is_featured
                ? `<div class="featured-star"><i class="fas fa-star"></i></div>`
                : '';
            const description = playlist.description || 'No description provided.';
            const totalSongs = playlist.total_songs || 0;
            const totalPlays = formatCount(playlist.total_plays || 0);
            const totalLikes = formatCount(playlist.total_likes || 0);
            const visibility = playlist.visibility || 'public';

            const card = `
                <div class="playlist-card" data-id="${playlist.playlist_id}">
                    <div class="playlist-cover-wrapper">
                        <div class="playlist-cover" ${coverStyle}>
                            ${coverContent}
                        </div>
                        <div class="playlist-overlay">
                            <button class="play-playlist-btn">
                                <i class="fas fa-play"></i>
                            </button>
                        </div>
                        ${featuredStar}
                    </div>
                    <div class="playlist-info">
                        <h5 class="playlist-title">${playlist.playlist_name}</h5>
                        <p class="playlist-meta">
                            <span class="song-count"><i class="fas fa-music me-1"></i>${totalSongs} songs</span>
                            <span class="visibility-badge ${visibility}">${visibility}</span>
                        </p>
                        <p class="playlist-description">${description}</p>
                        <div class="playlist-stats">
                            <span><i class="fas fa-play-circle me-1"></i>${totalPlays} plays</span>
                            <span><i class="fas fa-heart me-1"></i>${totalLikes} likes</span>
                        </div>
                        <div class="playlist-actions">
                            <button class="btn-action btn-action-primary" onclick="window.location.href='edit_playlist.php?id=${playlist.playlist_id}'">
                                <i class="fas fa-edit me-1"></i>Edit
                            </button>
                            <button class="btn-action btn-action-danger" onclick="deletePlaylist(${playlist.playlist_id})">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </div>
                </div>`;
            container.append(card);
        });
    }

    // ===== Table View =====
    function renderTableView(playlists) {
        const tbody = $('#playlistsTableBody');
        tbody.empty();

        if (playlists.length === 0) {
            tbody.html('<tr><td colspan="10" class="text-center text-secondary py-5">No playlists found</td></tr>');
            return;
        }

        playlists.forEach((playlist, index) => {
            const rowNum = (currentPage - 1) * currentLimit + index + 1;
            const coverHtml = getCoverHtml(playlist, 'table');
            const type = playlist.playlist_type || 'admin';
            const category = playlist.category || '—';
            const totalSongs = playlist.total_songs || 0;
            const visibility = playlist.visibility || 'public';
            const isFeatured = playlist.is_featured;
            const createdAt = playlist.created_at ? new Date(playlist.created_at).toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' }) : '—';

            const row = `
                <tr>
                    <td class="text-secondary">${rowNum}</td>
                    <td>${coverHtml}</td>
                    <td>
                        <div class="table-playlist-name">${playlist.playlist_name}</div>
                        <div class="table-playlist-desc">${playlist.description || 'No description'}</div>
                    </td>
                    <td><span class="type-badge ${type}">${type}</span></td>
                    <td class="text-secondary" style="text-transform: capitalize;">${category}</td>
                    <td><span class="text-white fw-semibold">${totalSongs}</span></td>
                    <td><span class="visibility-badge ${visibility}">${visibility}</span></td>
                    <td><i class="fas fa-star featured-icon ${isFeatured ? 'yes' : 'no'}"></i></td>
                    <td class="text-secondary">${createdAt}</td>
                    <td>
                        <div class="table-action-btns">
                            <button class="table-action-btn edit" title="Edit" onclick="window.location.href='edit_playlist.php?id=${playlist.playlist_id}'">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="table-action-btn delete" title="Delete" onclick="deletePlaylist(${playlist.playlist_id})">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </td>
                </tr>`;
            tbody.append(row);
        });
    }

    // ===== Pagination =====
    function renderPagination(pagination) {
        const container = $('#paginationList');
        const info = $('#paginationInfo');

        container.empty();

        const start = (pagination.page - 1) * pagination.limit + 1;
        const end = Math.min(pagination.page * pagination.limit, pagination.total);
        info.text(`Showing ${pagination.total === 0 ? 0 : start}-${end} of ${pagination.total} playlists`);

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
        loadPlaylists();
    }

    // ===== Delete Playlist =====
    function deletePlaylist(id) {
        if (!confirm('Are you sure you want to delete this playlist? This action cannot be undone.')) return;

        $.ajax({
            url: `${API_URL}/${id}`,
            type: 'DELETE',
            xhrFields: { withCredentials: true },
            success: function (response) {
                if (response.success) {
                    toast.success(response.message || 'Playlist deleted successfully!', 'Deleted');
                    loadPlaylists();
                } else {
                    toast.error(response.message || 'Failed to delete playlist.', 'Error');
                }
            },
            error: function (xhr) {
                const msg = xhr.responseJSON ? xhr.responseJSON.message : 'Failed to delete playlist.';
                toast.error(msg, 'Error');
            }
        });
    }

    // ===== Helpers =====
    function formatCount(count) {
        if (count >= 1000000) return (count / 1000000).toFixed(1) + 'M';
        if (count >= 1000) return (count / 1000).toFixed(1) + 'K';
        return count;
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
