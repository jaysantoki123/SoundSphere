<?php
$page_title = "My Albums - MusicStream";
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
            <div class="mb-4 d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3">
                <div>
                    <h2 class="text-white fw-bold mb-1">
                        <span class="gradient-text">My Albums</span>
                    </h2>
                    <p class="text-secondary mb-0">Manage your album collections</p>
                </div>
                <div class="d-flex gap-2">
                    <button class="btn px-4 py-2 rounded-3 fw-semibold"
                        style="background: transparent; color: white; border: 1px solid rgba(255, 255, 255, 0.2);">
                        <i class="fas fa-filter me-2"></i>Filters
                    </button>
                    <a href="add_album.php" class="btn px-4 py-2 rounded-3 fw-semibold text-decoration-none"
                        style="background: linear-gradient(135deg, #ff7a18, #ffb347); color: white; border: none; display: flex; align-items: center;">
                        <i class="fas fa-plus me-2"></i>Create Album
                    </a>
                </div>
            </div>

            <!-- ===== AUTO ALBUM SECTION ===== -->
            <div class="dashboard-card rounded-4 p-4 mb-4" id="autoAlbumSection">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-3">
                    <div class="d-flex align-items-center gap-3">
                        <div style="width: 50px; height: 50px; border-radius: 12px; background: linear-gradient(135deg, #f97316, #ec4899); display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-fire" style="color: white; font-size: 22px;"></i>
                        </div>
                        <div>
                            <h5 class="text-white fw-bold mb-0">
                                Auto Album <span class="badge rounded-pill ms-2" style="background: linear-gradient(135deg, #f97316, #ec4899); font-size: 0.65rem; vertical-align: middle;">AI Generated</span>
                            </h5>
                            <p class="text-secondary mb-0" style="font-size: 0.85rem;">Automatically curated from your most played songs</p>
                        </div>
                    </div>
                    <button class="btn px-4 py-2 rounded-3 fw-semibold mt-3 mt-md-0" id="generateAutoAlbumBtn"
                        style="background: linear-gradient(135deg, #f97316, #ec4899); color: white; border: none; transition: all 0.3s ease;">
                        <i class="fas fa-sync-alt me-2"></i><span id="generateBtnText">Generate Auto Album</span>
                    </button>
                </div>

                <!-- Auto Album Content -->
                <div id="autoAlbumContent">
                    <div class="text-center py-4">
                        <div class="spinner-border text-secondary" role="status" style="width: 2rem; height: 2rem;">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                        <p class="text-secondary mt-2 mb-0">Loading auto album...</p>
                    </div>
                </div>
            </div>

            <style>
                /* Auto Album Styles */
                .auto-album-track {
                    display: flex;
                    align-items: center;
                    padding: 10px 14px;
                    border-radius: 10px;
                    transition: all 0.25s ease;
                    cursor: default;
                    border: 1px solid transparent;
                }
                .auto-album-track:hover {
                    background: rgba(255, 255, 255, 0.04);
                    border-color: rgba(255, 255, 255, 0.06);
                }
                .auto-album-rank {
                    width: 30px;
                    text-align: center;
                    font-weight: 700;
                    font-size: 1rem;
                    margin-right: 14px;
                }
                .auto-album-rank.gold { color: #FFD700; }
                .auto-album-rank.silver { color: #C0C0C0; }
                .auto-album-rank.bronze { color: #CD7F32; }
                .auto-album-rank.normal { color: #6B7280; }
                .auto-album-cover {
                    width: 44px;
                    height: 44px;
                    border-radius: 8px;
                    object-fit: cover;
                    margin-right: 14px;
                    flex-shrink: 0;
                }
                .auto-album-info {
                    flex: 1;
                    min-width: 0;
                }
                .auto-album-info .title {
                    color: white;
                    font-weight: 500;
                    font-size: 0.95rem;
                    margin-bottom: 2px;
                    white-space: nowrap;
                    overflow: hidden;
                    text-overflow: ellipsis;
                }
                .auto-album-info .genre {
                    color: #9CA3AF;
                    font-size: 0.78rem;
                }
                .auto-album-plays {
                    display: flex;
                    align-items: center;
                    gap: 6px;
                    color: #9CA3AF;
                    font-size: 0.82rem;
                    white-space: nowrap;
                }
                .auto-album-plays i { color: #f97316; font-size: 0.7rem; }
                .auto-album-empty {
                    text-align: center;
                    padding: 40px 20px;
                }
                .auto-album-empty i {
                    font-size: 48px;
                    margin-bottom: 16px;
                    background: linear-gradient(135deg, #f97316, #ec4899);
                    -webkit-background-clip: text;
                    -webkit-text-fill-color: transparent;
                }
                .auto-album-header-card {
                    display: flex;
                    gap: 20px;
                    margin-bottom: 16px;
                    padding: 16px;
                    border-radius: 14px;
                    background: linear-gradient(135deg, rgba(249,115,22,0.08), rgba(236,72,153,0.08));
                    border: 1px solid rgba(249,115,22,0.15);
                }
                .auto-album-header-cover {
                    width: 100px;
                    height: 100px;
                    border-radius: 12px;
                    object-fit: cover;
                    flex-shrink: 0;
                    box-shadow: 0 4px 20px rgba(0,0,0,0.3);
                }
                .auto-album-header-info {
                    display: flex;
                    flex-direction: column;
                    justify-content: center;
                }
                .auto-album-header-info .album-label {
                    font-size: 0.7rem;
                    text-transform: uppercase;
                    letter-spacing: 1.5px;
                    color: #f97316;
                    font-weight: 600;
                    margin-bottom: 4px;
                }
                .auto-album-header-info h4 {
                    color: white;
                    font-weight: 700;
                    margin-bottom: 4px;
                }
                .auto-album-header-info .meta {
                    color: #9CA3AF;
                    font-size: 0.82rem;
                }
                #generateAutoAlbumBtn:hover {
                    transform: translateY(-1px);
                    box-shadow: 0 4px 20px rgba(249,115,22,0.3);
                }
            </style>

            <!-- Search and View Options -->
            <div class="dashboard-card rounded-4 p-3 mb-4">
                <div class="row g-3 align-items-center">
                    <div class="col-md-3">
                        <div class="search-box-album">
                            <i class="fas fa-search"></i>
                            <input type="text" id="searchAlbum" placeholder="Search albums...">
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

            <!-- Albums Grid (Large View - Default) -->
            <div class="albums-large-view active" id="gridView">
                <!-- Dynamic Content Loaded Here -->
            </div>

            <!-- Albums Compact View (List) -->
            <div class="albums-compact-view" id="tableView" style="display: none;">
                <!-- Dynamic Content Loaded Here -->
            </div>
        </div>
    </div>
</div>
<script>
    window.API_BASE = 'http://localhost:5000';
    window.authToken = '<?php echo isset($_SESSION['token']) ? $_SESSION['token'] : ''; ?>';

    const API_URL = `${window.API_BASE}/api/artists/my-albums`;
    const AUTO_ALBUM_API = `${window.API_BASE}/api/artists/my-auto-album`;
    let allAlbums = [];
    let currentView = 'grid';

    $(document).ready(function() {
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

        // Load all albums (including auto album)
        loadAlbums();

        // Generate button
        $('#generateAutoAlbumBtn').on('click', generateAutoAlbum);

        // Search Input
        $('#searchAlbum').on('input', renderAlbums);

        // Filters
        $('#filterYear').on('change', renderAlbums);
        $('#filterGenre').on('change', renderAlbums);
        $('#sortBy').on('change', renderAlbums);

        // View Toggles
        $('#viewCards').on('click', function() {
            currentView = 'grid';
            $(this).addClass('active');
            $('#viewTable').removeClass('active');
            $('#gridView').show();
            $('#tableView').hide();
        });

        $('#viewTable').on('click', function() {
            currentView = 'list';
            $(this).addClass('active');
            $('#viewCards').removeClass('active');
            $('#gridView').hide();
            $('#tableView').show();
        });
    });

    async function loadAlbums() {
        try {
            // Fetch regular albums
            const albumsResponse = await $.ajax({
                url: `${window.API_BASE}/api/artists/my-albums`,
                type: 'GET',
                xhrFields: { withCredentials: true }
            });

            let combinedAlbums = [];
            if (albumsResponse.success && albumsResponse.albums) {
                combinedAlbums = [...albumsResponse.albums];
            }

            // Fetch auto album
            try {
                const autoResponse = await $.ajax({
                    url: `${window.API_BASE}/api/artists/my-auto-album`,
                    type: 'GET',
                    xhrFields: { withCredentials: true }
                });

                if (autoResponse.success && autoResponse.exists && autoResponse.album) {
                    // Mark as auto album for rendering logic
                    const autoAlbum = { 
                        ...autoResponse.album, 
                        isAuto: true,
                        album_id: `auto-${autoResponse.album.auto_album_id}` 
                    };
                    combinedAlbums.push(autoAlbum);
                    
                    // Also render the top section
                    renderAutoAlbum(autoResponse.album, autoResponse.songs);
                    $('#generateBtnText').text('Refresh Auto Album');
                } else {
                    renderAutoAlbumEmpty();
                    $('#generateBtnText').text('Generate Auto Album');
                }
            } catch (e) {
                console.warn('Auto album fetch failed:', e);
            }

            allAlbums = combinedAlbums;
            renderAlbums();

        } catch (err) {
            console.error('Error fetching albums:', err);
            toast.error('Failed to load albums.', 'Error');
        }
    }

    function renderAlbums() {
        const gridContainer = $('#gridView');
        const listContainer = $('#tableView');
        
        gridContainer.empty();
        listContainer.empty();

        const search = $('#searchAlbum').val().toLowerCase();
        const year = $('#filterYear').val();
        const genre = $('#filterGenre').val();
        const sort = $('#sortBy').val();

        // Map data to match view requirements
        let filteredAlbums = allAlbums.map(album => {
            const isAuto = album.isAuto || false;
            return {
                id: album.album_id,
                title: album.album_title || album.title || 'Untitled',
                artist: album.artist_name || 'Me',
                cover: album.cover_image 
                    ? (isAuto 
                        ? `${window.API_BASE}/images/song_covers/${album.cover_image}`
                        : `${window.API_BASE}/images/album_cover_image/${album.cover_image}`)
                    : 'https://images.unsplash.com/photo-1514525253161-7a46d19cd819?w=600',
                year: album.release_date ? new Date(album.release_date).getFullYear().toString() : (isAuto ? 'Auto' : 'Unknown'),
                genre: album.genre || 'Various',
                type: album.album_type || (isAuto ? 'Top Hits' : 'Album'),
                songCount: album.total_tracks || album.song_count || 0,
                duration: album.duration || '0 min',
                date: new Date(album.release_date || album.generated_at || album.created_at),
                isAuto: isAuto
            };
        });

        // Apply filters
        if (search) {
            filteredAlbums = filteredAlbums.filter(a => a.title.toLowerCase().includes(search));
        }
        if (year) {
            filteredAlbums = filteredAlbums.filter(a => a.year === year);
        }
        if (genre) {
            filteredAlbums = filteredAlbums.filter(a => a.genre.toLowerCase() === genre.toLowerCase());
        }

        // Apply sorting
        if (sort === 'az') {
            filteredAlbums.sort((a, b) => a.title.localeCompare(b.title));
        } else if (sort === 'year') {
            filteredAlbums.sort((a, b) => b.year - a.year);
        } else {
            // Default 'recent'
            filteredAlbums.sort((a, b) => b.date - a.date);
        }

        if (filteredAlbums.length === 0) {
            const emptyHtml = `<div class="text-center py-5 w-100"><h4 class="text-secondary">No albums found.</h4></div>`;
            gridContainer.append(emptyHtml);
            listContainer.append(emptyHtml);
            return;
        }

        filteredAlbums.forEach(album => {
            // -- Grid Card HTML --
            const gridHtml = `
                <div class="album-large-card" data-genre="${album.genre.toLowerCase()}" data-year="${album.year}">
                    <div class="album-cover-large">
                        <img src="${album.cover}" alt="${album.title}">
                        <div class="album-overlay-large">
                            <button class="play-album-btn">
                                <i class="fas fa-play"></i>
                            </button>
                            <div class="overlay-actions">
                                <button class="overlay-action-btn" title="Like"><i class="fas fa-heart"></i></button>
                                <button class="overlay-action-btn" title="Share"><i class="fas fa-share-alt"></i></button>
                            </div>
                        </div>
                    </div>
                    <div class="album-info-large">
                        <div class="album-meta-badges">
                            <span class="year-badge">${album.year}</span>
                            <span class="type-badge">${album.type}</span>
                        </div>
                        <h5 class="album-title-large">${album.title}</h5>
                        <p class="album-artist-large">${album.artist}</p>
                        <div class="album-stats-large">
                            <span><i class="fas fa-music me-1"></i>${album.songCount} songs</span>
                        </div>
                        <div class="album-actions-large">
                            ${album.isAuto ? 
                                `<button class="btn-album-action secondary w-100" onclick="generateAutoAlbum()">
                                    <i class="fas fa-sync-alt me-1"></i>Refresh
                                 </button>` : 
                                `<button class="btn-album-action secondary" onclick="window.location.href='edit_album.php?id=${album.id}'">
                                    <i class="fas fa-edit me-1"></i>Edit
                                 </button>
                                 <button class="btn-album-action danger" onclick="deleteAlbum(${album.id})">
                                    <i class="fas fa-trash"></i>
                                 </button>`
                            }
                        </div>
                    </div>
                </div>
            `;
            gridContainer.append(gridHtml);

            // -- List Row HTML --
            const listHtml = `
                <div class="album-row" data-genre="${album.genre.toLowerCase()}" data-year="${album.year}">
                    <div class="album-cover-small">
                        <img src="${album.cover}" alt="${album.title}">
                        <div class="play-overlay-small"><i class="fas fa-play"></i></div>
                    </div>
                    <div class="album-details-row">
                        <h6 class="album-title-row mb-0">${album.title}</h6>
                        <p class="album-artist-row mb-0">${album.artist}</p>
                    </div>
                    <div class="album-type-row">
                        <span class="type-badge-small">${album.type}</span>
                    </div>
                    <div class="album-year-row">${album.year}</div>
                    <div class="album-songs-row">
                        <i class="fas fa-music me-1"></i>${album.songCount} songs
                    </div>
                    <div class="album-actions-row">
                        ${album.isAuto ? 
                            `<button class="action-btn-row edit" title="Refresh" onclick="generateAutoAlbum()">
                                <i class="fas fa-sync-alt"></i>
                             </button>` :
                            `<button class="action-btn-row edit" title="Edit" onclick="window.location.href='edit_album.php?id=${album.id}'">
                                <i class="fas fa-edit"></i>
                             </button>
                             <button class="action-btn-row delete" title="Delete" onclick="deleteAlbum(${album.id})">
                                <i class="fas fa-trash"></i>
                             </button>`
                        }
                    </div>
                </div>
            `;
            listContainer.append(listHtml);
        });
    }

    function deleteAlbum(albumId) {
        
        if (!confirm('Are you sure you want to delete this album?')) return;
        
        $.ajax({
            url: `${window.API_BASE}/api/artists/my-albums/${albumId}`,
            type: 'DELETE',
            xhrFields: {
                withCredentials: true
            },
            success: function(response) {
                if (response.success) {
                    toast.success(response.message || 'Album deleted successfully!', 'Success');
                    loadAlbums();
                } else {
                    toast.error(response.message || 'Failed to delete album.', 'Error');
                }
            },
            error: function(xhr) {
                const msg = xhr.responseJSON ? xhr.responseJSON.message : 'Something went wrong. Please try again.';
                toast.error(msg, 'Error');
            }
        });
    }

    // ===== AUTO ALBUM FUNCTIONS =====
    function generateAutoAlbum() {
        const btn = $('#generateAutoAlbumBtn');
        const btnText = $('#generateBtnText');
        
        btn.prop('disabled', true);
        btnText.html('<i class="fas fa-spinner fa-spin me-2"></i>Generating...');

        $.ajax({
            url: `${window.API_BASE}/api/artists/my-auto-album/generate`,
            type: 'POST',
            xhrFields: { withCredentials: true },
            success: function(response) {
                if (response.success) {
                    toast.success(response.message || 'Auto album generated!', 'Success');
                    loadAutoAlbum();
                } else {
                    toast.error(response.message || 'Failed to generate.', 'Error');
                }
            },
            error: function(xhr) {
                const msg = xhr.responseJSON?.message || 'Failed to generate auto album. Make sure you have published songs.';
                toast.error(msg, 'Error');
            },
            complete: function() {
                btn.prop('disabled', false);
                btnText.html('Refresh Auto Album');
            }
        });
    }

    function renderAutoAlbum(album, songs) {
        const container = $('#autoAlbumContent');
        const coverUrl = album.cover_image 
            ? `${window.API_BASE}/images/song_covers/${album.cover_image}` 
            : 'https://images.unsplash.com/photo-1514525253161-7a46d19cd819?w=400';
        
        const generatedDate = new Date(album.generated_at).toLocaleDateString('en-US', {
            year: 'numeric', month: 'short', day: 'numeric'
        });

        let html = `
            <div class="auto-album-header-card">
                <img src="${coverUrl}" class="auto-album-header-cover" alt="Auto Album"
                     onerror="this.src='https://images.unsplash.com/photo-1514525253161-7a46d19cd819?w=400'">
                <div class="auto-album-header-info">
                    <span class="album-label">🔥 Auto Generated Album</span>
                    <h4>${album.album_title}</h4>
                    <div class="meta">
                        <i class="fas fa-music me-1"></i>${album.total_tracks} tracks
                        <span class="mx-2">·</span>
                        <i class="fas fa-clock me-1"></i>Updated ${generatedDate}
                    </div>
                </div>
            </div>
            <div class="auto-album-tracks">
        `;

        if (songs && songs.length > 0) {
            songs.forEach(song => {
                const rank = song.rank_position;
                let rankClass = 'normal';
                if (rank === 1) rankClass = 'gold';
                else if (rank === 2) rankClass = 'silver';
                else if (rank === 3) rankClass = 'bronze';

                const songCover = song.cover_image 
                    ? `${window.API_BASE}/images/song_covers/${song.cover_image}` 
                    : 'https://images.unsplash.com/photo-1511379938547-c1f69419868d?w=100';

                const duration = song.duration 
                    ? `${Math.floor(song.duration / 60)}:${String(song.duration % 60).padStart(2, '0')}` 
                    : '--:--';

                html += `
                    <div class="auto-album-track">
                        <div class="auto-album-rank ${rankClass}">${rank <= 3 ? ['🥇','🥈','🥉'][rank-1] : '#' + rank}</div>
                        <img src="${songCover}" class="auto-album-cover" alt=""
                             onerror="this.src='https://images.unsplash.com/photo-1511379938547-c1f69419868d?w=100'">
                        <div class="auto-album-info">
                            <div class="title">${song.song_title}</div>
                            <div class="genre">${song.genre || 'Unknown'} · ${duration}</div>
                        </div>
                        <div class="auto-album-plays">
                            <i class="fas fa-play-circle"></i>
                            ${(song.play_count || 0).toLocaleString()} plays
                        </div>
                    </div>
                `;
            });
        }

        html += `</div>`;
        container.html(html);
    }

    function renderAutoAlbumEmpty() {
        const container = $('#autoAlbumContent');
        container.html(`
            <div class="auto-album-empty">
                <i class="fas fa-compact-disc"></i>
                <h5 class="text-white fw-semibold">No Auto Album Yet</h5>
                <p class="text-secondary mb-0" style="max-width: 400px; margin: 0 auto;">
                    Click <strong>Generate Auto Album</strong> to automatically create an album from your most played songs.
                </p>
            </div>
        `);
    }
</script>

<!-- Add Toast Utilities -->
<link rel="stylesheet" href="../css/toast.css">
<script src="../js/toast.js"></script>

<?php include '../musicplayer.php'; ?>
<?php include 'footer.php'; ?>
