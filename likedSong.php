<?php 
$page_title = "Liked Songs - MusicStream";
include 'header.php'; 
include 'check_session.php';
include 'layout-start.php';
?>

<?php include 'sidebar.php'; ?>

<!-- Main Content -->
<div class="main-content" id="mainContent">
    <?php include 'navbar.php'; ?>

    <!-- Liked Songs Content -->
    <div class="container-fluid py-4">
        <div class="px-3 px-md-4">
            
            <!-- Header with Hero -->
            <div class="liked-songs-hero">
                <div class="hero-gradient-bg">
                    <div class="hero-icon">
                        <i class="fas fa-heart"></i>
                    </div>
                </div>
                <div class="hero-content">
                    <span class="hero-label">PLAYLIST</span>
                    <h1 class="hero-title">Liked Songs</h1>
                    <div class="hero-meta">
                        <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($_SESSION['user']['name']); ?>&background=8B5CF6&color=fff" alt="User" class="hero-avatar">
                        <span class="hero-username"><?php echo htmlspecialchars($_SESSION['user']['name']); ?></span>
                        <span class="hero-dot">•</span>
                        <span class="hero-count">0 songs</span>
                    </div>
                </div>
            </div>

            <!-- Actions Bar -->
            <div class="actions-bar flex-column align-items-stretch gap-3">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                    <div class="actions-left">
                        <button class="btn-play-all">
                            <i class="fas fa-play"></i>
                            Play All
                        </button>
                        <button class="btn-shuffle-all">
                            <i class="fas fa-random me-2"></i>
                            Shuffle
                        </button>
                    </div>
                    <div class="actions-right">
                        <div class="search-box">
                            <i class="fas fa-search"></i>
                            <input type="text" placeholder="Search in liked songs..." id="searchInput">
                        </div>
                        <div class="view-toggle">
                            <button class="btn-view active" data-view="grid" title="Grid View">
                                <i class="fas fa-th"></i>
                            </button>
                            <button class="btn-view" data-view="list" title="List View">
                                <i class="fas fa-list"></i>
                            </button>
                        </div>
                    </div>
                </div>
                
                <!-- Category/Genre Filter Bar -->
                <div class="genre-filter-bar d-flex gap-2 flex-wrap" id="genreFilterBar">
                    <button class="btn-genre-filter active" data-genre="all">All</button>
                    <!-- Dynamic Genres will appear here -->
                </div>
            </div>

            <!-- Songs Container - Grid View (Default) -->
            <div class="songs-container grid-view" id="songsContainer">
                <!-- Dynamic Content -->
                <div class="text-center p-5" id="loadingSpinner">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <p class="mt-2 text-secondary">Loading your favorites...</p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Pass PHP session data to JavaScript safely
    if (typeof window.userData === 'undefined' || !window.userData) {
        window.userData = {
            id: <?php echo json_encode($_SESSION['user']['id'] ?? null); ?>,
            name: <?php echo json_encode($_SESSION['user']['name'] ?? 'Guest'); ?>
        };
    }
</script>

<script>
    function initLikedSongs() {
        const userId = window.userData ? window.userData.id : null;
        const API_BASE = "http://localhost:5000/api";
        let allLikedSongs = [];

        if (!userId) {
            $('#loadingSpinner').html('<p class="text-danger">Could not identify user. Please <a href="login.php">log in</a> again.</p>');
            return;
        }

        function fetchLikedSongs() {
            $.ajax({
                url: `${API_BASE}/users/${userId}/liked-songs`,
                type: 'GET',
                xhrFields: { withCredentials: true },
                success: function(response) {
                    if (response.success) {
                        allLikedSongs = response.likedSongs;
                        renderGenres(allLikedSongs);
                        renderLikedSongs(allLikedSongs);
                    } else {
                        $('#songsContainer').html('<div class="text-center p-5"><p class="text-danger">Failed to load liked songs</p></div>');
                    }
                },
                error: function(xhr) {
                    console.error("Error fetching liked songs:", xhr);
                    if (xhr.status !== 401) {
                        $('#songsContainer').html('<div class="text-center p-5"><p class="text-danger">Error loading songs</p></div>');
                    }
                }
            });
        }

        function renderGenres(songs) {
            const genreBar = $('#genreFilterBar');
            const genres = [...new Set(songs.map(s => s.genre).filter(g => g))];
            
            // Clear existing dynamic genres (keep 'All')
            genreBar.find('.btn-genre-filter:not([data-genre="all"])').remove();
            
            genres.forEach(genre => {
                genreBar.append(`<button class="btn-genre-filter" data-genre="${genre}">${genre}</button>`);
            });

            // Genre Filter Click Event
            $('.btn-genre-filter').off('click').on('click', function() {
                const selectedGenre = $(this).data('genre');
                $('.btn-genre-filter').removeClass('active');
                $(this).addClass('active');

                if (selectedGenre === 'all') {
                    renderLikedSongs(allLikedSongs);
                } else {
                    const filtered = allLikedSongs.filter(s => s.genre === selectedGenre);
                    renderLikedSongs(filtered);
                }
            });
        }

        function renderLikedSongs(songs) {
            const container = $('#songsContainer');
            container.empty();

            if (!songs || songs.length === 0) {
                container.html('<div class="text-center p-5"><i class="fas fa-heart-broken fa-3x mb-3 text-secondary"></i><p>No songs found in this category.</p></div>');
                return;
            }

            songs.forEach((song, index) => {
                const coverImg = song.cover_image ? `http://localhost:5000/images/song_covers/${song.cover_image.trim()}` : 'images/default_cover.jpg';
                const genreBadge = song.genre ? `<span class="badge genre-badge">${song.genre}</span>` : '';
                const card = `
                    <div class="song-card" data-song-id="${song.song_id}">
                        <div class="song-card-image">
                            <img src="${coverImg}" alt="${song.song_title}">
                            <div class="song-card-overlay">
                                <button class="btn-play-card" onclick="playLikedSong(${index})">
                                    <i class="fas fa-play"></i>
                                </button>
                            </div>
                            <button class="btn-like-card active" onclick="toggleLike(${song.song_id}, this)">
                                <i class="fas fa-heart"></i>
                            </button>
                        </div>
                        <div class="song-card-content">
                            <div class="d-flex justify-content-between align-items-start mb-1">
                                <h3 class="song-card-title mb-0 text-truncate">${song.song_title}</h3>
                                ${genreBadge}
                            </div>
                            <p class="song-card-artist text-truncate">${song.artist_name || 'Unknown Artist'}</p>
                            <div class="song-card-footer">
                                <span class="song-duration">${formatDuration(song.duration)}</span>
                                <button class="btn-more">
                                    <i class="fas fa-ellipsis-h"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                `;
                container.append(card);
            });

            // Bind Global play function
            window.playLikedSong = function(index) {
                if (typeof window.setQueue === 'function') {
                    window.setQueue(songs, index, 'liked');
                } else {
                    window.playSong(songs[index].song_id);
                }
            };
            
            if ($('.btn-genre-filter[data-genre="all"]').hasClass('active')) {
                $('.hero-count').text(`${songs.length} songs`);
            }
        }

        // Search Filter
        $('#searchInput').off('input').on('input', function() {
            const query = $(this).val().toLowerCase();
            const activeGenre = $('.btn-genre-filter.active').data('genre');
            
            let filtered = allLikedSongs.filter(s => 
                s.song_title.toLowerCase().includes(query) || 
                (s.artist_name || '').toLowerCase().includes(query)
            );

            if (activeGenre !== 'all') {
                filtered = filtered.filter(s => s.genre === activeGenre);
            }

            renderLikedSongs(filtered);
        });

        // View Toggle
        const viewButtons = document.querySelectorAll('.btn-view');
        const songsContainer = document.getElementById('songsContainer');

        if (viewButtons.length && songsContainer) {
            viewButtons.forEach(btn => {
                btn.onclick = () => {
                    const view = btn.getAttribute('data-view');
                    viewButtons.forEach(b => b.classList.remove('active'));
                    btn.classList.add('active');
                    if (view === 'grid') {
                        songsContainer.classList.remove('list-view');
                        songsContainer.classList.add('grid-view');
                    } else {
                        songsContainer.classList.remove('grid-view');
                        songsContainer.classList.add('list-view');
                    }
                };
            });
        }

        // Actions
        $('.btn-play-all').off('click').on('click', function() {
            if (allLikedSongs.length > 0) {
                if (typeof window.setQueue === 'function') {
                    window.setQueue(allLikedSongs, 0, 'liked');
                } else {
                    window.playSong(allLikedSongs[0].song_id);
                }
            }
        });

        $('.btn-shuffle-all').off('click').on('click', function() {
            if (allLikedSongs.length > 0) {
                window.isShuffle = true;
                const randomIndex = Math.floor(Math.random() * allLikedSongs.length);
                if (typeof window.setQueue === 'function') {
                    window.setQueue(allLikedSongs, randomIndex, 'liked');
                } else {
                    window.playSong(allLikedSongs[randomIndex].song_id);
                }
            }
        });

        function formatDuration(seconds) {
            if (!seconds) return "0:00";
            const mins = Math.floor(seconds / 60);
            const secs = Math.floor(seconds % 60);
            return `${mins}:${secs.toString().padStart(2, '0')}`;
        }

        fetchLikedSongs();
    }

    window.toggleLike = function(songId, btn) {
        const isLiked = $(btn).hasClass('active');
        const url = `http://localhost:5000/api/songs/${songId}/like`;
        const type = isLiked ? 'DELETE' : 'POST';

        $.ajax({
            url: url,
            type: type,
            xhrFields: { withCredentials: true },
            success: function(response) {
                if (response.success) {
                    // Dispatch global event
                    window.dispatchEvent(new CustomEvent('songLikeToggled', { 
                        detail: { songId: songId, isLiked: !isLiked } 
                    }));

                    if (type === 'DELETE') {
                        $(btn).closest('.song-card').fadeOut(300, function() {
                            $(this).remove();
                            const count = $('.song-card').length;
                            $('.hero-count').text(`${count} songs`);
                            if (count === 0) {
                                $('#songsContainer').html('<div class="text-center p-5"><i class="fas fa-heart-broken fa-3x mb-3 text-secondary"></i><p>No liked songs yet. Go find some music!</p></div>');
                            }
                        });
                    }
                }
            }
        });
    }

    // Global listener for song like toggles to keep UI in sync
    window.addEventListener('songLikeToggled', (e) => {
        const { songId, isLiked } = e.detail;
        
        if (!isLiked) {
            // If unliked, we should remove it from the liked songs page
            const card = $(`.song-card[data-song-id="${songId}"]`);
            if (card.length) {
                card.fadeOut(300, function() {
                    $(this).remove();
                    const count = $('.song-card').length;
                    $('.hero-count').text(`${count} songs`);
                    if (count === 0) {
                        $('#songsContainer').html('<div class="text-center p-5"><i class="fas fa-heart-broken fa-3x mb-3 text-secondary"></i><p>No liked songs yet. Go find some music!</p></div>');
                    }
                });
            }
        }
    });

    // Support both normal load and PJAX
    if (document.readyState === 'loading') {
        $(document).ready(initLikedSongs);
    } else {
        initLikedSongs();
    }
</script>

<?php include_once 'musicplayer.php';?>

<style>
 .genre-badge {
     font-size: 0.65rem;
     padding: 3px 8px;
     border-radius: 50px;
     background: rgba(139, 92, 246, 0.2) !important;
     color: #8B5CF6;
     border: 1px solid rgba(139, 92, 246, 0.3);
     text-transform: uppercase;
     letter-spacing: 0.5px;
     font-weight: 600;
 }

 .btn-genre-filter {
     background: rgba(255, 255, 255, 0.05);
     border: 1px solid rgba(255, 255, 255, 0.1);
     color: #aaa;
     padding: 6px 16px;
     border-radius: 50px;
     font-size: 0.85rem;
     transition: all 0.3s ease;
     cursor: pointer;
 }

 .btn-genre-filter:hover {
     background: rgba(255, 255, 255, 0.1);
     color: white;
 }

 .btn-genre-filter.active {
     background: #8B5CF6;
     color: white;
     border-color: #8B5CF6;
     box-shadow: 0 4px 15px rgba(139, 92, 246, 0.3);
 }
 </style>
<?php 
include 'layout-end.php';
include 'footer.php'; 
?>
