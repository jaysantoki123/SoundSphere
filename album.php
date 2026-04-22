<?php
$page_title = "Albums - MusicStream";
include 'header.php';
include 'layout-start.php';
?>

<?php include 'sidebar.php'; ?>

<!-- Main Content -->
<div class="main-content" id="mainContent">
    <?php include 'navbar.php'; ?>

    <!-- Albums Content -->
    <div class="container-fluid py-4">
        <div class="px-3 px-md-4">

            <!-- Page Header -->
            <div class="page-header-albums">
                <div class="header-content-albums">
                    <h1 class="page-title-albums">Albums</h1>
                    <p class="page-subtitle-albums">Explore complete albums from your favorite artists</p>
                </div>
            </div>

            <!-- Filters & Actions Bar -->
            <div class="filters-bar-albums">
                <div class="filters-left-albums">
                    <div class="type-filters">
                        <button class="btn-type active" data-type="all">All Albums</button>
                        <button class="btn-type" data-type="album">Albums</button>
                        <button class="btn-type" data-type="ep">EPs</button>
                        <button class="btn-type" data-type="single">Singles</button>
                        <button class="btn-type" data-type="compilation">Compilations</button>
                        <button class="btn-type" data-type="auto-generated">Auto-generated</button>
                    </div>
                </div>
                <div class="filters-right-albums">
                    <div class="search-box-albums">
                        <i class="fas fa-search"></i>
                        <input type="text" placeholder="Search albums..." id="searchAlbums">
                    </div>
                    <div class="view-toggle-albums">
                        <button class="btn-view-albums active" data-view="grid" title="Grid View">
                            <i class="fas fa-th"></i>
                        </button>
                        <button class="btn-view-albums" data-view="list" title="List View">
                            <i class="fas fa-list"></i>
                        </button>
                    </div>
                    <div class="dropdown">
                        <button class="btn-sort-albums">
                            <i class="fas fa-sort-amount-down me-2"></i>
                            Sort
                        </button>
                    </div>
                </div>
            </div>

            <!-- Albums Container -->
            <div class="albums-container grid-view" id="albumsContainer">
                <div class="w-100 text-center py-5">
                    <div class="spinner-border text-primary" role="status"></div>
                </div>
            </div>

        </div>
    </div>
</div>

<?php include_once 'musicplayer.php' ?>

<script>
    (function() {
        const LOCAL_API = window.API_BASE ? window.API_BASE + '/api' : 'http://localhost:5000/api';
        let albumsData = [];

        function initAlbum() {
            console.log("Initializing Album Page...");
            fetchAlbums();

            // View Toggle
            const viewButtons = document.querySelectorAll('.btn-view-albums');
            const albumsContainer = document.getElementById('albumsContainer');

            if (viewButtons.length && albumsContainer) {
                viewButtons.forEach(btn => {
                    btn.onclick = (e) => {
                        e.preventDefault();
                        const view = btn.getAttribute('data-view');
                        viewButtons.forEach(b => b.classList.remove('active'));
                        btn.classList.add('active');

                        if (view === 'grid') {
                            albumsContainer.classList.remove('list-view');
                            albumsContainer.classList.add('grid-view');
                        } else {
                            albumsContainer.classList.remove('grid-view');
                            albumsContainer.classList.add('list-view');
                        }
                    };
                });
            }

            // Type Filter
            const typeButtons = document.querySelectorAll('.btn-type');
            if (typeButtons.length) {
                typeButtons.forEach(btn => {
                    btn.onclick = (e) => {
                        e.preventDefault();
                        typeButtons.forEach(b => b.classList.remove('active'));
                        btn.classList.add('active');
                        applyFilters();
                    };
                });
            }

            // Search Filter
            const searchInput = document.getElementById('searchAlbums');
            if (searchInput) {
                $(searchInput).off('input').on('input', applyFilters);
            }
        }

        function fetchAlbums() {
            console.log("Fetching albums from:", LOCAL_API + '/albums');
            $.ajax({
                url: LOCAL_API + '/albums?limit=50',
                type: 'GET',
                xhrFields: { withCredentials: true },
                success: function(response) {
                    console.log("Albums response:", response);
                    if (response.success) {
                        albumsData = response.albums || response.data || [];
                        renderAlbumsList(albumsData);
                    } else {
                        $('#albumsContainer').html('<p class="text-secondary text-center w-100 py-4">No albums found.</p>');
                    }
                },
                error: function(xhr) {
                    console.error("Failed to fetch albums:", xhr);
                    $('#albumsContainer').html('<p class="text-danger text-center w-100 py-4">Failed to fetch albums. Check console for details.</p>');
                }
            });
        }

        function renderAlbumsList(albums) {
            const container = $('#albumsContainer');
            if (!container.length) return;

            if (!albums || albums.length === 0) {
                container.html('<p class="text-secondary text-center w-100 py-4">No albums match your criteria.</p>');
                return;
            }

            let html = '';
            albums.forEach(al => {
                const coverUrl = al.cover_image 
                    ? `http://localhost:5000/images/album_cover_image/${al.cover_image}` 
                    : 'http://localhost:5000/images/album_cover_image/default_album.jpg';
                
                const year = al.release_date ? new Date(al.release_date).getFullYear() : '2024';
                const type = (al.album_type || 'Album').toLowerCase();
                const typeDisplay = type.charAt(0).toUpperCase() + type.slice(1);

                html += `
                <div class="album-card" data-type="${type}" style="cursor:pointer;" onclick="window.location.href='album_detail.php?id=${al.album_id}&type=${al.source_type}'">
                    <div class="album-card-image">
                        <img src="${coverUrl}" alt="${al.album_title}" onerror="if (this.src != 'http://localhost:5000/images/album_cover_image/default_album.jpg') this.src='http://localhost:5000/images/album_cover_image/default_album.jpg';" style="width:100%; height:100%; object-fit:cover;">
                        <div class="album-card-overlay">
                            <button class="btn-play-album" onclick="event.stopPropagation(); window.playAlbum(${al.album_id}, '${al.source_type}');">
                                <i class="fas fa-play"></i>
                            </button>
                        </div>
                        <span class="album-type-badge ${type}">${typeDisplay}</span>
                    </div>
                    <div class="album-card-content">
                        <h3 class="album-card-title text-truncate">${al.album_title}</h3>
                        <p class="album-card-artist text-truncate">${al.artist_name || al.username || 'Unknown Artist'}</p>
                        <div class="album-card-meta">
                            <span class="album-year">${year}</span>
                        </div>
                    </div>
                    <div class="album-card-actions">
                        <button class="btn-album-action" title="Add to Library" onclick="event.stopPropagation();">
                            <i class="fas fa-plus"></i>
                        </button>
                        <button class="btn-album-action like-btn ${al.isLiked ? 'active' : ''}" data-album-id="${al.album_id}" title="Like" onclick="event.stopPropagation(); toggleLikeAlbum('${al.album_id}', this);">
                            <i class="${al.isLiked ? 'fas' : 'far'} fa-heart"></i>
                        </button>
                    </div>
                </div>`;
            });

            container.html(html);
        }

        window.toggleLikeAlbum = function(albumId, btn) {
            if (!window.isLoggedIn) {
                window.location.href = 'login.php';
                return;
            }

            const isLiked = $(btn).hasClass('active');
            const url = `${LOCAL_API}/albums/${albumId}/like`;
            const method = isLiked ? 'DELETE' : 'POST';

            $.ajax({
                url: url,
                type: method,
                xhrFields: { withCredentials: true },
                success: function(data) {
                    if (data.success) {
                        // Dispatch global event
                        window.dispatchEvent(new CustomEvent('albumLikeToggled', { 
                            detail: { albumId: albumId, isLiked: !isLiked } 
                        }));

                        if (typeof showToast === 'function') {
                            showToast(isLiked ? "Removed from Liked Albums" : "Added to Liked Albums", isLiked ? "info" : "success");
                        }
                    }
                },
                error: function(xhr) {
                    console.error('Error toggling album like:', xhr.responseJSON);
                }
            });
        };

        // Global listener for album like toggles
        window.addEventListener('albumLikeToggled', (e) => {
            const { albumId, isLiked } = e.detail;
            const likeBtns = $(`.btn-album-action.like-btn[data-album-id="${albumId}"]`);
            
            likeBtns.each(function() {
                const btn = $(this);
                if (isLiked) {
                    btn.addClass('active');
                    btn.find('i').removeClass('far').addClass('fas');
                } else {
                    btn.removeClass('active');
                    btn.find('i').removeClass('fas').addClass('far');
                }
            });

            // Update local data
            const album = albumsData.find(al => al.album_id == albumId);
            if (album) album.isLiked = isLiked;
        });

        function applyFilters() {
            const searchInput = document.getElementById('searchAlbums');
            const activeTypeBtn = document.querySelector('.btn-type.active');
            const activeType = activeTypeBtn ? activeTypeBtn.getAttribute('data-type').toLowerCase() : 'all';
            const searchTerm = searchInput ? searchInput.value.toLowerCase() : '';

            const filtered = albumsData.filter(al => {
                const title = (al.album_title || '').toLowerCase();
                const artist = (al.artist_name || al.username || '').toLowerCase();
                const matchesSearch = title.includes(searchTerm) || artist.includes(searchTerm);
                
                const type = (al.album_type || '').toLowerCase();
                const matchesType = activeType === 'all' || type === activeType;
                
                return matchesSearch && matchesType;
            });

            renderAlbumsList(filtered);
        }

        // Run initialization
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', initAlbum);
        } else {
            initAlbum();
        }
    })();
</script>

<?php
include 'layout-end.php';
include 'footer.php'; ?>
