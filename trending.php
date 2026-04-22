<?php
$page_title = "Trending Now - MusicStream";
include 'header.php';
include 'check_session.php';
include 'layout-start.php';
?>

<?php include 'sidebar.php'; ?>

<!-- Main Content -->
<div class="main-content" id="mainContent">
    <?php include 'navbar.php'; ?>

    <!-- Trending Content -->
    <div class="container-fluid py-4">
        <div class="px-3 px-md-4">

            <!-- Page Header -->
            <div class="page-header-albums">
                <div class="header-content-albums">
                    <h1 class="page-title-albums"><i class="fas fa-fire me-2" style="color: #ff7a18;"></i>Trending Now</h1>
                    <p class="page-subtitle-albums">The hottest tracks playing right now</p>
                </div>
            </div>

            <!-- Filters & Actions Bar -->
            <div class="filters-bar-albums">
                <div class="filters-left-albums">
                    <div class="type-filters">
                        <button class="btn-type active" data-type="all">Top Tracks</button>
                    </div>
                </div>
                <div class="filters-right-albums">
                    <div class="search-box-albums">
                        <i class="fas fa-search"></i>
                        <input type="text" placeholder="Search trending..." id="searchTrending">
                    </div>
                    <div class="view-toggle-albums">
                        <button class="btn-view-albums active" data-view="grid" title="Grid View">
                            <i class="fas fa-th"></i>
                        </button>
                        <button class="btn-view-albums" data-view="list" title="List View">
                            <i class="fas fa-list"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Songs Container -->
            <div class="albums-container grid-view" id="trendingContainer">
                <div class="w-100 text-center py-5">
                    <div class="spinner-border" style="color: #ff7a18;" role="status"></div>
                </div>
            </div>

        </div>
    </div>
</div>

<?php include_once 'musicplayer.php' ?>

<style>
/* Trending rank badge toggling */
.badge-rank-list {
    display: none !important;
}
.list-view .badge-rank-list {
    display: flex !important;
}
.list-view .badge-rank-grid {
    display: none !important;
}

/* Premium rounded number badge for list view */
.list-view .badge-rank-list {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    left: 20px;
    width: 35px;
    height: 35px;
    border-radius: 50%;
    background: rgba(255, 122, 24, 0.15) !important;
    color: #ff7a18;
    align-items: center;
    justify-content: center;
    font-size: 16px;
    font-weight: 700;
    padding: 0;
    border: 1px solid rgba(255, 122, 24, 0.3);
    z-index: 20;
}

.list-view .album-card-image {
    padding-left: 50px; /* Make room for the badge */
}
</style>

<script>
    const API_BASE = 'http://localhost:5000/api';
    window.allTrendingSongs = [];

    function initTrending() {
        loadTrendingSongs();

        // Search Filter
        $('#searchTrending').off('input').on('input', function() {
            const query = $(this).val().toLowerCase();
            const filtered = window.allTrendingSongs.filter(s => 
                s.song_title.toLowerCase().includes(query) || 
                (s.artist_name || '').toLowerCase().includes(query)
            );
            renderSongs(filtered);
        });

        // View Toggle Logic - ensure only one listener
        const viewToggle = document.querySelector('.view-toggle-albums');
        if (viewToggle) {
            viewToggle.onclick = (e) => {
                const btn = e.target.closest('.btn-view-albums');
                if(!btn) return;
                
                const view = btn.getAttribute('data-view');
                const trendingContainer = document.getElementById('trendingContainer');

                document.querySelectorAll('.btn-view-albums').forEach(b => b.classList.remove('active'));
                btn.classList.add('active');

                if (view === 'grid') {
                    trendingContainer.classList.remove('list-view');
                    trendingContainer.classList.add('grid-view');
                } else {
                    trendingContainer.classList.remove('grid-view');
                    trendingContainer.classList.add('list-view');
                }
            };
        }
    }

    function loadTrendingSongs() {
        $.ajax({
            url: API_BASE + '/songs?limit=100', // Fetch more songs to filter on frontend
            type: 'GET',
            xhrFields: {
                withCredentials: true
            },
            success: function(response) {
                if (response.success && (response.songs || response.data)) {
                    const songs = response.songs || response.data;
                    
                    // Filter: Only show songs with 1+ plays OR featured status to keep it "Trending"
                    window.allTrendingSongs = songs.filter(s => (s.total_plays >= 1) || s.is_featured);
                    
                    // Sort by total_plays descending
                    window.allTrendingSongs.sort((a, b) => (b.total_plays || 0) - (a.total_plays || 0));
                    
                    renderSongs(window.allTrendingSongs);
                } else {
                    $('#trendingContainer').html('<p class="text-secondary text-center w-100 py-4">No trending songs found.</p>');
                }
            },
            error: function() {
                $('#trendingContainer').html('<p class="text-danger text-center w-100 py-4">Failed to fetch trending songs.</p>');
            }
        });
    }

    function renderSongs(songs) {
        if (!songs || songs.length === 0) {
            $('#trendingContainer').html('<p class="text-secondary text-center w-100 py-4">No songs match your search.</p>');
            return;
        }

        let html = '';
        songs.forEach((song, index) => {
            const coverUrl = song.cover_image 
                ? 'http://localhost:5000/images/song_covers/' + song.cover_image 
                : 'https://images.unsplash.com/photo-1514525253161-7a46d19cd819?w=300';
            
            const artistName = song.artist_name || 'Unknown Artist';
            const playsCount = song.total_plays || 0;
            const formattedPlays = (playsCount >= 1000) ? (playsCount / 1000).toFixed(1) + 'K' : playsCount;
            const label = song.is_featured ? 'Featured' : 'Trending';
            const badgeColor = song.is_featured 
                ? 'linear-gradient(135deg, #8f4bff, #b794f6)' 
                : 'linear-gradient(135deg, #ff7a18, #ff4d00)';

            html += `
            <div class="album-card ${window.currentPlayingSongId == song.song_id ? 'playing' : ''}" data-song-id="${song.song_id}" style="cursor:pointer;" onclick="window.location.href='songDetail.php?id=${song.song_id}'">
                <div class="album-card-image">
                    <img src="${coverUrl}" alt="Song" style="width:100%; height:100%; object-fit:cover;">
                    <div class="album-card-overlay">
                        <button class="btn-play-album" onclick="event.stopPropagation(); window.setQueue(window.allTrendingSongs, ${index});">
                            <i class="fas fa-play"></i>
                        </button>
                    </div>
                    <span class="album-type-badge trending badge-rank-grid" style="background: ${badgeColor};">#${index + 1} ${label}</span>
                    <span class="album-type-badge trending badge-rank-list">${index + 1}</span>
                </div>
                <div class="album-card-content">
                    <h3 class="album-card-title text-truncate" title="${song.song_title}">${song.song_title}</h3>
                    <p class="album-card-artist text-truncate">${artistName}</p>
                    <div class="album-card-meta">
                        <span class="album-year" style="color: #ff7a18; font-weight: 600;"><i class="fas fa-play me-1"></i>${formattedPlays} plays</span>
                    </div>
                </div>
                <!-- Card Actions for List View Compatibility -->
                <div class="album-card-actions">
                    <button class="btn-album-action like-btn ${song.isLiked ? 'active' : ''}" title="Like" onclick="event.stopPropagation(); toggleLike('${song.song_id}', this);">
                        <i class="${song.isLiked ? 'fas' : 'far'} fa-heart"></i>
                    </button>
                    <button class="btn-album-action" title="Add to Playlist" onclick="event.stopPropagation();">
                        <i class="fas fa-plus"></i>
                    </button>
                    <button class="btn-album-action" title="More Options" onclick="event.stopPropagation();">
                        <i class="fas fa-ellipsis-h"></i>
                    </button>
                </div>
            </div>`;
        });

        $('#trendingContainer').html(html);
    }

    // Listen for global song changes to update UI
    window.addEventListener('songChanged', (e) => {
        const playingSongId = e.detail.songId;
        $('.album-card').removeClass('playing');
        $(`.album-card[data-song-id="${playingSongId}"]`).addClass('playing');
    });

    // Listen for global like toggles to update UI
    window.addEventListener('songLikeToggled', (e) => {
        const { songId, isLiked } = e.detail;
        const likeBtn = $(`.album-card[data-song-id="${songId}"] .like-btn`);
        
        if (isLiked) {
            likeBtn.addClass('active');
            likeBtn.find('i').removeClass('far').addClass('fas');
        } else {
            likeBtn.removeClass('active');
            likeBtn.find('i').removeClass('fas').addClass('far');
        }

        // Update local data
        if (window.allTrendingSongs) {
            const song = window.allTrendingSongs.find(s => s.song_id == songId);
            if (song) song.isLiked = isLiked;
        }
    });

    function toggleLike(songId, btn) {
        const isLiked = $(btn).hasClass('active');
        const url = `${API_BASE}/songs/${songId}/like`;
        const type = isLiked ? 'DELETE' : 'POST';

        $.ajax({
            url: url,
            type: type,
            xhrFields: { withCredentials: true },
            success: function(response) {
                if (response.success) {
                    $(btn).toggleClass('active');
                    const icon = $(btn).find('i');
                    if (isLiked) {
                        icon.removeClass('fas').addClass('far');
                    } else {
                        icon.removeClass('far').addClass('fas');
                    }

                    // Dispatch global event to sync other components
                    window.dispatchEvent(new CustomEvent('songLikeToggled', { 
                        detail: { songId: songId, isLiked: !isLiked } 
                    }));
                }
            }
        });
    }

    if (document.readyState === 'loading') {
        $(document).ready(initTrending);
    } else {
        initTrending();
    }
</script>

<?php
include 'layout-end.php';
include 'footer.php'; 
?>
