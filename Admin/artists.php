<?php
$page_title = "Artists - Admin Panel";
include 'check_session.php';
include 'header.php';
include '../layout-start.php';
?>

<?php include 'sidebar.php'; ?>

<!-- Main Content -->
<div class="main-content" id="mainContent">
    <?php include 'navbar.php'; ?>

    <!-- Artists Content -->
    <div class="container-fluid py-4">
        <div class="px-3 px-md-4">
            <!-- Page Header -->
            <div
                class="mb-4 d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3">
                <div>
                    <h2 class="text-white fw-bold mb-1">
                        <span class="gradient-text">Artists Management</span>
                    </h2>
                    <p class="text-secondary mb-0">Manage all artists on your music platform.</p>
                </div>
                <div class="d-flex gap-2">
                    <a href="add_artist.php" class="btn px-4 py-2 rounded-3 fw-semibold"
                        style="background: linear-gradient(135deg, #ff7a18, #ffb347); color: white; border: none;">
                        <i class="fas fa-plus me-2"></i>Add Artist
                    </a>
                </div>
            </div>

            <!-- Search & Filter Bar -->
            <div class="dashboard-card rounded-4 p-3 mb-4">
                <div class="row g-3 align-items-center">
                    <div class="col-md-4">
                        <div class="search-box-user">
                            <i class="fas fa-search"></i>
                            <input type="text" id="searchArtist" placeholder="Search by artist name or country...">
                        </div>
                    </div>
                    <div class="col-6 col-md-2">
                        <select class="form-select custom-input" id="filterVerified">
                            <option value="">All Status</option>
                            <option value="verified">Verified</option>
                            <option value="unverified">Unverified</option>
                        </select>
                    </div>
                    <div class="col-6 col-md-2">
                        <select class="form-select custom-input" id="filterActive">
                            <option value="">Active Status</option>
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                    <div class="col-6 col-md-2">
                        <select class="form-select custom-input" id="sortBy">
                            <option value="recent">Recent</option>
                            <option value="name">Name A-Z</option>
                            <option value="songs">Most Songs</option>
                            <option value="plays">Most Plays</option>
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

            <!-- Artists Container (Grid View - Default) -->
            <div class="artist-grid" id="artistsContainer">
                <div class="text-center py-5" style="grid-column: 1 / -1;">
                    <div class="spinner-border text-secondary" role="status"></div>
                    <p class="text-secondary mt-2">Loading artists...</p>
                </div>
            </div>

            <div class="mt-4">
                <hr class="border-secondary">
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-between align-items-center mt-4">
                <p class="text-secondary mb-0" id="paginationInfo">Showing 0-0 of 0 artists</p>
                <nav>
                    <ul class="pagination mb-0" id="paginationList">
                        <!-- Dynamic Pagination Here -->
                    </ul>
                </nav>
            </div>
        </div>
    </div>
</div>


<!-- View Artist Modal -->
<div class="modal fade" id="viewArtistModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content" style="background: #1a1a2e; border: 1px solid rgba(255,255,255,0.1); border-radius: 16px;">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title text-white fw-semibold"><i class="fas fa-user-music me-2" style="color: #ff7a18;"></i>Artist Details</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="viewArtistBody">
                <!-- Dynamic content -->
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    const API_URL = 'http://localhost:5000/api/admin/artists';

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
    let currentLimit = 12;
    let currentView = 'cards';

    $(document).ready(function () {
        loadArtists();

        // Search
        $('#searchArtist').on('input', debounce(function () {
            currentPage = 1;
            loadArtists();
        }, 500));

        // Filters
        $('#filterVerified, #filterActive, #sortBy').on('change', function () {
            currentPage = 1;
            loadArtists();
        });

        // View Toggles
        $('#viewCards').on('click', function () {
            currentView = 'cards';
            $(this).addClass('active');
            $('#viewTable').removeClass('active');
            loadArtists();
        });

        $('#viewTable').on('click', function () {
            currentView = 'table';
            $(this).addClass('active');
            $('#viewCards').removeClass('active');
            loadArtists();
        });
    });

    function loadArtists() {
        const search = $('#searchArtist').val();
        const verified = $('#filterVerified').val();
        const active = $('#filterActive').val();
        const sort = $('#sortBy').val();

        $.ajax({
            url: API_URL,
            type: 'GET',
            data: {
                page: currentPage,
                limit: currentLimit,
                search: search,
                verified: verified,
                active: active,
                sort: sort
            },
            xhrFields: {
                withCredentials: true
            },
            success: function (response) {
                if (response.success) {
                    if (currentView === 'cards') {
                        renderArtistCards(response.data);
                    } else {
                        renderArtistTable(response.data);
                    }
                    renderPagination(response.pagination);
                }
            },
            error: function (err) {
                console.error('Error fetching artists:', err);
                $('#artistsContainer').html('<div class="text-center py-5" style="grid-column: 1 / -1;"><h4 class="text-secondary">Error loading artists</h4></div>');
            }
        });
    }

    function renderArtistCards(artists) {
        const container = $('#artistsContainer');
        container.empty();
        container.removeClass('artist-list').addClass('artist-grid');

        if (artists.length === 0) {
            container.append('<div class="text-center py-5" style="grid-column: 1 / -1;"><h4 class="text-secondary">No artists found</h4></div>');
            return;
        }

        artists.forEach(artist => {
            const profileImg = artist.profile_image
                ? `../SoundSphere_backend/images/artist_profile_image/${artist.profile_image}`
                : 'https://images.unsplash.com/photo-1511367461989-f85a21fda167?w=400';
            const genres = artist.genres || 'N/A';
            const verifiedBadge = artist.is_verified
                ? `<div class="verified-badge"><i class="fas fa-check-circle" style="color: #22C55E;"></i></div>`
                : '';
            const activeBadge = artist.is_active === 0 || artist.is_active === false
                ? `<div style="position: absolute; top: 12px; left: 12px; background: rgba(255,79,109,0.9); color: white; padding: 4px 10px; border-radius: 20px; font-size: 11px; font-weight: 600;">Inactive</div>`
                : '';

            const cardHtml = `
            <div class="artist-card rounded-4 overflow-hidden">
                <div class="position-relative artist-cover-wrapper">
                    <img src="${profileImg}" alt="${artist.artist_name}" class="artist-cover">
                    <div class="artist-overlay">
                        <button class="btn btn-sm rounded-circle"
                            style="background: rgba(255, 122, 24, 0.9); color: white; width: 40px; height: 40px;"
                            onclick="viewArtist(${artist.artist_id})">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                    ${verifiedBadge}
                    ${activeBadge}
                </div>
                <div class="artist-info">
                    <div class="artist-main-info">
                        <h5 class="artist-name text-white mb-1">${artist.artist_name}</h5>
                        <p class="artist-genre text-secondary mb-3">${genres}</p>
                    </div>
                    <div class="artist-stats">
                        <div class="text-center">
                            <div class="text-white fw-semibold">${artist.total_songs || 0}</div>
                            <small class="text-secondary">Songs</small>
                        </div>
                        <div class="text-center">
                            <div class="text-white fw-semibold">${formatNumber(artist.total_plays || 0)}</div>
                            <small class="text-secondary">Plays</small>
                        </div>
                        <div class="text-center">
                            <div class="text-white fw-semibold">${formatNumber(artist.total_followers || 0)}</div>
                            <small class="text-secondary">Followers</small>
                        </div>
                    </div>
                    <div class="artist-actions">
                        <button class="btn btn-sm flex-grow-1 rounded-3"
                            style="background: rgba(255, 122, 24, 0.15); color: #ff7a18; border: none;"
                            onclick="viewArtist(${artist.artist_id})">
                            <i class="fas fa-eye me-1"></i>View
                        </button>
                        <button class="btn btn-sm flex-grow-1 rounded-3"
                            style="background: rgba(143, 75, 255, 0.15); color: #8f4bff; border: none;"
                            onclick="editArtist(${artist.artist_id})">
                            <i class="fas fa-edit me-1"></i>Edit
                        </button>
                        <button class="btn btn-sm rounded-3"
                            style="background: rgba(255, 79, 109, 0.15); color: #ff4f6d; border: none;"
                            onclick="deleteArtist(${artist.artist_id})">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>
            </div>`;
            container.append(cardHtml);
        });
    }

    function renderArtistTable(artists) {
        const container = $('#artistsContainer');
        container.empty();
        container.removeClass('artist-grid').addClass('artist-list');

        if (artists.length === 0) {
            container.append('<div class="text-center py-5"><h4 class="text-secondary">No artists found</h4></div>');
            return;
        }

        artists.forEach(artist => {
            const profileImg = artist.profile_image
                ? `../SoundSphere_backend/images/artist_profile_image/${artist.profile_image}`
                : 'https://images.unsplash.com/photo-1511367461989-f85a21fda167?w=400';
            const genres = artist.genres || 'N/A';
            const verifiedBadge = artist.is_verified
                ? `<div class="verified-badge"><i class="fas fa-check-circle" style="color: #22C55E;"></i></div>`
                : '';

            const rowHtml = `
            <div class="artist-card rounded-4 overflow-hidden">
                <div class="position-relative artist-cover-wrapper">
                    <img src="${profileImg}" alt="${artist.artist_name}" class="artist-cover">
                    ${verifiedBadge}
                </div>
                <div class="artist-info">
                    <div class="artist-main-info">
                        <h5 class="artist-name text-white mb-1">${artist.artist_name}</h5>
                        <p class="artist-genre text-secondary mb-0">${genres}</p>
                    </div>
                    <div class="artist-stats">
                        <div class="text-center">
                            <div class="text-white fw-semibold">${artist.total_songs || 0}</div>
                            <small class="text-secondary">Songs</small>
                        </div>
                        <div class="text-center">
                            <div class="text-white fw-semibold">${formatNumber(artist.total_plays || 0)}</div>
                            <small class="text-secondary">Plays</small>
                        </div>
                        <div class="text-center">
                            <div class="text-white fw-semibold">${formatNumber(artist.total_followers || 0)}</div>
                            <small class="text-secondary">Followers</small>
                        </div>
                    </div>
                    <div class="artist-actions">
                        <button class="btn btn-sm flex-grow-1 rounded-3"
                            style="background: rgba(255, 122, 24, 0.15); color: #ff7a18; border: none;"
                            onclick="viewArtist(${artist.artist_id})">
                            <i class="fas fa-eye me-1"></i>View
                        </button>
                        <button class="btn btn-sm flex-grow-1 rounded-3"
                            style="background: rgba(143, 75, 255, 0.15); color: #8f4bff; border: none;"
                            onclick="editArtist(${artist.artist_id})">
                            <i class="fas fa-edit me-1"></i>Edit
                        </button>
                        <button class="btn btn-sm rounded-3"
                            style="background: rgba(255, 79, 109, 0.15); color: #ff4f6d; border: none;"
                            onclick="deleteArtist(${artist.artist_id})">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>
            </div>`;
            container.append(rowHtml);
        });
    }

    function renderPagination(pagination) {
        const container = $('#paginationList');
        const info = $('#paginationInfo');
        container.empty();

        const start = (pagination.page - 1) * pagination.limit + 1;
        const end = Math.min(pagination.page * pagination.limit, pagination.total);
        info.text(`Showing ${pagination.total === 0 ? 0 : start}-${end} of ${pagination.total} artists`);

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
        loadArtists();
    }

    // VIEW artist details
    function viewArtist(id) {
        $.ajax({
            url: API_URL + '/' + id,
            type: 'GET',
            xhrFields: { withCredentials: true },
            success: function (response) {
                if (response.success) {
                    const a = response.data;
                    const profileImg = a.profile_image
                        ? `../SoundSphere_backend/images/artist_profile_image/${a.profile_image}`
                        : 'https://images.unsplash.com/photo-1511367461989-f85a21fda167?w=400';
                    const coverImg = a.cover_image
                        ? `../SoundSphere_backend/images/artist_covers/${a.cover_image}`
                        : '';
                    const joinDate = a.created_at ? new Date(a.created_at).toLocaleDateString('en-US', { year: 'numeric', month: 'long', day: 'numeric' }) : 'N/A';

                    const html = `
                    <div class="text-center mb-4">
                        ${coverImg ? `<div style="height: 140px; border-radius: 12px; overflow: hidden; margin-bottom: -50px;"><img src="${coverImg}" style="width: 100%; height: 100%; object-fit: cover;" alt="Cover"></div>` : ''}
                        <img src="${profileImg}" alt="${a.artist_name}"
                            style="width: 100px; height: 100px; border-radius: 50%; object-fit: cover; border: 3px solid #ff7a18; position: relative; z-index: 1; ${coverImg ? 'margin-top: 0;' : ''}">
                        <h4 class="text-white fw-bold mt-2 mb-0">${a.artist_name}
                            ${a.is_verified ? '<i class="fas fa-check-circle ms-2" style="color: #22C55E; font-size: 18px;"></i>' : ''}
                        </h4>
                        <p class="text-secondary mb-0">${a.genres || 'No genre specified'}</p>
                        <span class="badge mt-2 ${a.is_active ? 'bg-success' : 'bg-danger'}">${a.is_active ? 'Active' : 'Inactive'}</span>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-3 text-center">
                            <div class="p-3 rounded-3" style="background: rgba(255,122,24,0.1);">
                                <div class="text-white fw-bold fs-5">${a.total_songs || 0}</div>
                                <small class="text-secondary">Songs</small>
                            </div>
                        </div>
                        <div class="col-3 text-center">
                            <div class="p-3 rounded-3" style="background: rgba(143,75,255,0.1);">
                                <div class="text-white fw-bold fs-5">${a.total_albums || 0}</div>
                                <small class="text-secondary">Albums</small>
                            </div>
                        </div>
                        <div class="col-3 text-center">
                            <div class="p-3 rounded-3" style="background: rgba(34,197,94,0.1);">
                                <div class="text-white fw-bold fs-5">${formatNumber(a.total_followers || 0)}</div>
                                <small class="text-secondary">Followers</small>
                            </div>
                        </div>
                        <div class="col-3 text-center">
                            <div class="p-3 rounded-3" style="background: rgba(59,130,246,0.1);">
                                <div class="text-white fw-bold fs-5">${formatNumber(a.total_plays || 0)}</div>
                                <small class="text-secondary">Plays</small>
                            </div>
                        </div>
                    </div>

                    ${a.bio ? `<div class="mb-3"><label class="text-secondary small d-block mb-1">Bio</label><p class="text-white mb-0" style="font-size: 0.9rem;">${a.bio}</p></div>` : ''}

                    <div class="row g-2">
                        <div class="col-6"><label class="text-secondary small d-block">Country</label><span class="text-white">${a.country || 'N/A'}</span></div>
                        <div class="col-6"><label class="text-secondary small d-block">Joined</label><span class="text-white">${joinDate}</span></div>
                        ${a.email ? `<div class="col-6"><label class="text-secondary small d-block">Email</label><span class="text-white">${a.email}</span></div>` : ''}
                        ${a.username ? `<div class="col-6"><label class="text-secondary small d-block">Username</label><span class="text-white">${a.username}</span></div>` : ''}
                    </div>

                    ${(a.website || a.instagram || a.facebook || a.twitter || a.youtube) ? `
                    <div class="mt-3 pt-3" style="border-top: 1px solid rgba(255,255,255,0.1);">
                        <label class="text-secondary small d-block mb-2">Social Links</label>
                        <div class="d-flex gap-2 flex-wrap">
                            ${a.website ? `<a href="${a.website}" target="_blank" class="btn btn-sm rounded-3" style="background: rgba(255,255,255,0.06); color: white; border: 1px solid rgba(255,255,255,0.1);"><i class="fas fa-globe me-1"></i>Website</a>` : ''}
                            ${a.instagram ? `<a href="${a.instagram}" target="_blank" class="btn btn-sm rounded-3" style="background: rgba(255,255,255,0.06); color: #E1306C; border: 1px solid rgba(255,255,255,0.1);"><i class="fab fa-instagram me-1"></i>Instagram</a>` : ''}
                            ${a.facebook ? `<a href="${a.facebook}" target="_blank" class="btn btn-sm rounded-3" style="background: rgba(255,255,255,0.06); color: #4267B2; border: 1px solid rgba(255,255,255,0.1);"><i class="fab fa-facebook me-1"></i>Facebook</a>` : ''}
                            ${a.twitter ? `<a href="${a.twitter}" target="_blank" class="btn btn-sm rounded-3" style="background: rgba(255,255,255,0.06); color: #1DA1F2; border: 1px solid rgba(255,255,255,0.1);"><i class="fab fa-twitter me-1"></i>Twitter</a>` : ''}
                            ${a.youtube ? `<a href="${a.youtube}" target="_blank" class="btn btn-sm rounded-3" style="background: rgba(255,255,255,0.06); color: #FF0000; border: 1px solid rgba(255,255,255,0.1);"><i class="fab fa-youtube me-1"></i>YouTube</a>` : ''}
                        </div>
                    </div>` : ''}
                    `;
                    $('#viewArtistBody').html(html);
                    new bootstrap.Modal(document.getElementById('viewArtistModal')).show();
                }
            },
            error: function () {
                toast.error('Failed to load artist details.', 'Error');
            }
        });
    }

    // EDIT artist - navigate to edit page
    function editArtist(id) {
        window.location.href = 'edit_artist.php?id=' + id;
    }

    // DELETE artist
    function deleteArtist(id) {
        if (!confirm('Are you sure you want to delete this artist? This action cannot be undone.')) return;

        $.ajax({
            url: API_URL + '/' + id,
            type: 'DELETE',
            xhrFields: { withCredentials: true },
            success: function (response) {
                if (response.success) {
                    toast.success('Artist deleted successfully!', 'Success');
                    loadArtists();
                } else {
                    toast.error(response.message || 'Failed to delete artist.', 'Error');
                }
            },
            error: function (xhr) {
                const msg = xhr.responseJSON ? xhr.responseJSON.message : 'Failed to delete artist.';
                toast.error(msg, 'Error');
            }
        });
    }

    // Helper: Format numbers (1000 -> 1K)
    function formatNumber(num) {
        if (num >= 1000000) return (num / 1000000).toFixed(1) + 'M';
        if (num >= 1000) return (num / 1000).toFixed(1) + 'K';
        return num.toString();
    }

    // Helper: Debounce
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
