<?php
$page_title = "Loading... - MusicStream";
include 'header.php';
include 'layout-start.php';
?>

<?php include 'sidebar.php'; ?>

<!-- Main Content -->
<div class="main-content" id="mainContent">
    <?php include 'navbar.php'; ?>

    <!-- Spotify Atmosphere: Background Blobs -->
    <div class="bg-blobs-container">
        <div class="bg-blob blob-1"></div>
        <div class="bg-blob blob-2"></div>
        <div class="bg-blob blob-3"></div>
    </div>

    <style>
    .lyrics-content-spotify {
        max-height: 400px;
        overflow-y: auto;
        padding: 20px;
        scroll-behavior: smooth;
        position: relative;
        mask-image: linear-gradient(to bottom, transparent 0%, black 15%, black 85%, transparent 100%);
    }

    .lyric-line {
        font-size: 28px;
        font-weight: 700;
        color: rgba(255, 255, 255, 0.15); /* Dimmer inactive lines */
        margin-bottom: 24px;
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        cursor: pointer;
        line-height: 1.4;
        filter: blur(1px); 
       
        text-align: center;/* Subtly blur inactive lines */
    }

    .lyric-line:hover {
        color: rgba(255, 255, 255, 0.8);
        filter: blur(0px);
    }

    .lyric-line.active {
        color: #ff7a18; /* Themed color for active line */
        transform: scale(1.1);
        filter: blur(0px);
        text-shadow: 0 0 30px rgba(255, 122, 24, 0.4);
    }

    /* Hide scrollbar but keep functionality */
    .lyrics-content-spotify::-webkit-scrollbar {
        width: 0px;
    }
</style>

    <!-- Sticky Play Header (Spotify Desktop Style) -->
    <div class="sticky-play-header" id="stickyHeader">
        <div class="sticky-header-content">
            <button class="btn-sticky-play" id="btnStickyPlay">
                <i class="fas fa-play"></i>
            </button>
            <img src="" alt="" class="sticky-thumbnail" id="stickyThumbnail">
            <span class="sticky-title" id="stickyTitle">...</span>
            <button class="btn-action-icon" id="btnStickyLike">
                <i class="far fa-heart"></i>
            </button>
        </div>
    </div>

    <!-- Song Detail Content -->
    <div class="song-detail-page">
        <!-- Desktop Hero Backdrop -->
        <div class="hero-backdrop-container">
            <img src="" alt="" class="hero-backdrop-image" id="heroBackdrop">
        </div>

        <!-- Hero Section with Dynamic Background -->
        <div class="song-hero-section">
            <div class="container-fluid">
                <div class="song-hero-content">
                    <div class="song-hero-left">
                        <div class="album-art-wrapper">
                            <img src=""
                                alt="Loading..." class="album-art-hero" id="songCoverArt">
                            <div class="album-art-shadow"></div>
                        </div>
                    </div>
                    <div class="song-hero-right">
                        <span class="song-type-label">SONG</span>
                        <h1 class="song-title-hero" id="songTitleHero">
                            <div class="skeleton" style="width: 80%; height: 60px;"></div>
                        </h1>
                        <div class="song-meta-hero">
                            <div class="skeleton" style="width: 300px; height: 20px;"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Content Section -->
        <div class="song-content-section">
            <div class="container-fluid">
                
                <!-- 2-Column Grid for Desktop -->
                <div class="song-content-grid">
                    
                    <!-- Left Column: Main Actions & Lyrics -->
                    <div class="main-column-desktop">
                        <!-- Action Buttons -->
                        <div class="action-buttons-row">
                            <button class="btn-play-hero" id="btnPlayHero">
                                <i class="fas fa-play"></i>
                            </button>
                            <button class="btn-action-icon" id="btnLikeSong" title="Like this song">
                                <i class="far fa-heart"></i>
                            </button>
                            <button class="btn-action-icon" id="btnAddToPlaylistDetail" title="Add to playlist">
                                <i class="fas fa-plus"></i>
                            </button>
                            <button class="btn-action-icon" title="More options">
                                <i class="fas fa-ellipsis-h"></i>
                            </button>
                        </div>

                        <!-- Lyrics Section -->
                        <div class="lyrics-section-spotify">
                            <div class="section-header-spotify" style="display: flex; justify-content: space-between; align-items: center;">
                                <h2>Lyrics</h2>
                                <button id="btnRefreshLyrics" class="btn-action-icon" title="Refresh or Search Lyrics Again" style="font-size: 14px; opacity: 0.7; border: none; background: transparent; cursor: pointer;">
                                    <i class="fas fa-sync-alt"></i> Refresh
                                </button>
                            </div>
                            <div class="lyrics-content-spotify" id="lyricsContent">
                                <div class="skeleton" style="width: 100%; height: 300px; border-radius: 12px;"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Right Column: Artist & Credits (Sticky on Desktop) -->
                    <div class="sidebar-content-desktop">
                        <!-- Artist Section -->
                        <div class="artist-section-spotify">
                            <div class="section-header-spotify">
                                <h2>Artist</h2>
                            </div>
                            <div class="artist-card-spotify" id="artistCard" style="cursor: pointer;">
                                <img src="" alt="Artist" class="artist-image-spotify" id="artistImage">
                                <div class="artist-info-spotify">
                                    <h3 class="artist-name-spotify" id="artistName">...</h3>
                                    <p class="artist-followers" id="artistFollowers">...</p>
                                    <p class="artist-bio" id="artistBio">Explore more tracks from this artist.</p>
                                    <button class="btn-follow-artist">Follow</button>
                                </div>
                            </div>
                        </div>

                        <!-- Song Credits -->
                        <div class="credits-section">
                            <div class="section-header-spotify">
                                <h2>Credits</h2>
                            </div>
                            <div class="credits-grid">
                                <div class="credit-item-spotify">
                                    <span class="credit-role">Written by</span>
                                    <span class="credit-name" id="songComposer"><div class="skeleton" style="width: 120px; height: 16px;"></div></span>
                                </div>
                                <div class="credit-item-spotify">
                                    <span class="credit-role">Produced by</span>
                                    <span class="credit-name" id="songProducer"><div class="skeleton" style="width: 100px; height: 16px;"></div></span>
                                </div>
                                <div class="credit-item-spotify">
                                    <span class="credit-role">Label</span>
                                    <span class="credit-name" id="songLabel"><div class="skeleton" style="width: 80px; height: 16px;"></div></span>
                                </div>
                                <div class="credit-item-spotify">
                                    <span class="credit-role">Released</span>
                                    <span class="credit-name" id="songReleaseFull"><div class="skeleton" style="width: 140px; height: 16px;"></div></span>
                                </div>
                            </div>
                        </div>
                    </div>

                </div> <!-- End Grid -->

                <!-- Recommended Songs (Full Width Below Grid) -->
                <div class="recommended-section">
                    <div class="section-header-spotify">
                        <h2>More from this Artist</h2>
                    </div>
                    <div class="recommended-grid" id="moreFromArtist">
                        <!-- Dynamic Content will load here -->
                    </div>
                </div>

                <div class="recommended-section" style="margin-top: 2rem;">
                    <div class="section-header-spotify">
                        <h2>Similar by Genre</h2>
                    </div>
                    <div class="recommended-grid" id="moreFromGenre">
                        <!-- Dynamic Content will load here -->
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<?php include_once 'musicplayer.php'; ?>


<script>
(function() {
    const songId = new URLSearchParams(window.location.search).get('id');
    if (!songId) {
        document.getElementById('songTitleHero').textContent = 'Song not found';
        return;
    }

    function formatCount(num) {
        if (!num) return '0';
        if (num >= 1000000) return (num / 1000000).toFixed(1) + 'M';
        if (num >= 1000) return (num / 1000).toFixed(1) + 'K';
        return num;
    }

    function formatDuration(seconds) {
        if (!seconds) return '0:00';
        const mins = Math.floor(seconds / 60);
        const secs = Math.floor(seconds % 60).toString().padStart(2, '0');
        return `${mins}:${secs}`;
    }

    // Load song details
    $.ajax({
        url: `http://localhost:5000/api/songs/${songId}`,
        type: 'GET',
        xhrFields: { withCredentials: true },
        success: function(data) {
            if (!data.success) return;
            const song = data.song;
            let currentSongLikes = parseInt(song.total_likes) || 0;

            // Title
            document.title = `${song.song_title} - SoundSphere`;
            document.getElementById('songTitleHero').textContent = song.song_title;

            // Re-populate meta now that data is ready
            const metaContainer = document.querySelector('.song-meta-hero');
            metaContainer.innerHTML = `
                <img src="${song.artist_image ? 'http://localhost:5000/images/artist_profile_image/' + song.artist_image : 'https://i.pravatar.cc/200'}" alt="Artist" class="artist-avatar-small" id="songArtistAvatar">
                <a href="artist_detail.php?id=${song.artist_id}" class="artist-link-hero" id="songArtistLink">${song.artist_name || 'Artist'}</a>
                <span class="meta-dot">•</span>
                <span class="meta-item" id="songYear">${song.release_date ? new Date(song.release_date).getFullYear() : '2024'}</span>
                <span class="meta-dot">•</span>
                <span class="meta-item" id="songDuration">${formatDuration(song.duration)}</span>
                <span class="meta-dot">•</span>
                <span class="meta-item" id="songPlays">${formatCount(song.total_plays)} plays</span>
                <span class="meta-dot">•</span>
                <span class="meta-item" id="songLikes">${formatCount(currentSongLikes)} likes</span>
            `;

            // Cover image
            let coverUrl = 'https://images.unsplash.com/photo-1514525253161-7a46d19cd819?w=600';
            if (song.cover_image) {
                coverUrl = `http://localhost:5000/images/song_covers/${song.cover_image}`;
            } else if (song.album_cover) {
                coverUrl = `http://localhost:5000/images/album_cover_image//${song.album_cover}`;
            }
            document.getElementById('songCoverArt').src = coverUrl;
            document.getElementById('heroBackdrop').src = coverUrl;
            document.getElementById('stickyThumbnail').src = coverUrl;
            document.getElementById('stickyTitle').textContent = song.song_title;

            // Shining Theme: Update blobs color to match song cover (Subtle hint)
            const root = document.documentElement;
            // Root colors can be set here if we had color extraction, 
            // but for now we rely on the CSS presets.

            // Meta
            document.getElementById('songArtistLink').textContent = song.artist_name || 'Unknown Artist';
            if (song.artist_id) {
                document.getElementById('songArtistLink').href = `artist_detail.php?id=${song.artist_id}`;
            }
            document.getElementById('songDuration').textContent = formatDuration(song.duration);
            document.getElementById('songPlays').textContent = formatCount(song.total_plays) + ' plays';
            
            // Credits Section
            document.getElementById('songComposer').textContent = song.composer || song.artist_name || 'Unknown';
            document.getElementById('songProducer').textContent = song.producer || 'Independent';
            
            if (song.release_date) {
                const date = new Date(song.release_date);
                const options = { year: 'numeric', month: 'long', day: 'numeric' };
                document.getElementById('songReleaseFull').textContent = date.toLocaleDateString('en-US', options);
                document.getElementById('songYear').textContent = date.getFullYear();
            } else {
                document.getElementById('songReleaseFull').textContent = "January 2024";
                document.getElementById('songYear').textContent = "2024";
            }

            // Like button initialization & logic
            const likeBtn = document.getElementById('btnLikeSong');
            if (song.isLiked) {
                likeBtn.classList.add('liked');
                likeBtn.style.color = '#ff4d4d';
                likeBtn.innerHTML = '<i class="fas fa-heart"></i>';
            }

            likeBtn.addEventListener('click', function() {
                if (!window.isLoggedIn) {
                    window.location.href = 'login.php';
                    return;
                }
                const isCurrentlyLiked = this.classList.contains('liked');
                const method = isCurrentlyLiked ? 'DELETE' : 'POST';
                const url = `http://localhost:5000/api/songs/${songId}/like`;

                $.ajax({
                    url: url,
                    type: method,
                    xhrFields: { withCredentials: true },
                    success: function(response) {
                        if (response.success) {
                            if (isCurrentlyLiked) {
                                likeBtn.classList.remove('liked');
                                likeBtn.style.color = '';
                                likeBtn.innerHTML = '<i class="far fa-heart"></i>';
                                currentSongLikes = Math.max(0, currentSongLikes - 1);
                            } else {
                                likeBtn.classList.add('liked');
                                likeBtn.style.color = '#ff4d4d';
                                likeBtn.innerHTML = '<i class="fas fa-heart"></i>';
                                currentSongLikes++;
                            }
                            const songLikesEl = document.getElementById('songLikes');
                            if (songLikesEl) songLikesEl.textContent = formatCount(currentSongLikes) + ' likes';
                        }
                    },
                    error: function() {
                        if(typeof toast !== 'undefined') toast.error('Error updating like status');
                    }
                });
            });

            // Artist section
            if (song.artist_name) {
                document.getElementById('artistName').textContent = song.artist_name;
                document.getElementById('artistFollowers').textContent = formatCount(song.artist_followers || 0) + ' monthly listeners';
                if (song.artist_image) {
                    const artistImgUrl = `http://localhost:5000/images/artist_profile_image/${song.artist_image}`;
                    document.getElementById('artistImage').src = artistImgUrl;
                    document.getElementById('songArtistAvatar').src = artistImgUrl;
                } else {
                    const fallback = `https://i.pravatar.cc/200?img=${(song.artist_id || 0) % 70}`;
                    document.getElementById('artistImage').src = fallback;
                    document.getElementById('songArtistAvatar').src = fallback;
                }
            }
            if (song.artist_id) {
                document.getElementById('artistCard').onclick = () => window.location.href = `artist_detail.php?id=${song.artist_id}`;
            }

            document.getElementById('btnPlayHero').addEventListener('click', () => {
                if(window.playSong) {
                    if (window.currentPlayingSongId == songId && !audio.paused) {
                        audio.pause();
                    } else if (window.currentPlayingSongId == songId && audio.paused) {
                        audio.play();
                    } else {
                        window.playSong(songId);
                    }
                }
            });

            // Sync global player state with local buttons
            const audio = document.getElementById('audio');
            if (audio) {
                const updateLocalButtons = () => {
                    const playHeroBtn = document.getElementById('btnPlayHero');
                    const stickyPlayBtn = document.getElementById('btnStickyPlay');
                    
                    if (window.currentPlayingSongId == songId && !audio.paused) {
                        if (playHeroBtn) playHeroBtn.innerHTML = '<i class="fas fa-pause"></i>';
                        if (stickyPlayBtn) stickyPlayBtn.innerHTML = '<i class="fas fa-pause"></i>';
                    } else {
                        if (playHeroBtn) playHeroBtn.innerHTML = '<i class="fas fa-play"></i>';
                        if (stickyPlayBtn) stickyPlayBtn.innerHTML = '<i class="fas fa-play"></i>';
                    }
                };

                audio.addEventListener('play', updateLocalButtons);
                audio.addEventListener('pause', updateLocalButtons);
                // Initial sync
                setTimeout(updateLocalButtons, 500);
            }

            document.getElementById('btnStickyPlay').addEventListener('click', () => {
                document.getElementById('btnPlayHero').click();
            });

            // Add to Playlist Button Logic
            const btnAddToPlaylistDetail = document.getElementById('btnAddToPlaylistDetail');
            if (btnAddToPlaylistDetail) {
                btnAddToPlaylistDetail.addEventListener('click', () => {
                    if (!window.isLoggedIn) {
                        window.location.href = 'login.php';
                        return;
                    }
                    if (typeof window.openAddToPlaylistModal === 'function') {
                        window.openAddToPlaylistModal(songId);
                    }
                });
            }

            // Sticky Header Scroll Logic
            const stickyHeader = document.getElementById('stickyHeader');
            const heroSection = document.querySelector('.song-hero-section');
            
            window.addEventListener('scroll', () => {
                if (window.scrollY > heroSection.offsetHeight - 64) {
                    stickyHeader.classList.add('visible');
                } else {
                    stickyHeader.classList.remove('visible');
                }
            });

            // Sync Sticky Like Button
            const stickyLikeBtn = document.getElementById('btnStickyLike');
            stickyLikeBtn.addEventListener('click', () => {
                document.getElementById('btnLikeSong').click();
                setTimeout(() => {
                    if (document.getElementById('btnLikeSong').classList.contains('liked')) {
                        stickyLikeBtn.style.color = '#ff4d4d';
                        stickyLikeBtn.innerHTML = '<i class="fas fa-heart"></i>';
                    } else {
                        stickyLikeBtn.style.color = '';
                        stickyLikeBtn.innerHTML = '<i class="far fa-heart"></i>';
                    }
                }, 100);
            });

            // Load recommendations
            if (songId) {
                loadRecommendations(songId);
            }
            
            // Load lyrics
            loadLyricsData(songId);
        },
        error: function(err) {
            console.error('Failed to load song details:', err);
            document.getElementById('songTitleHero').textContent = 'Failed to load song';
        }
    });

    function loadRecommendations(currentSongId) {
        $.ajax({
            url: `http://localhost:5000/api/songs/${currentSongId}/recommendations?limit=6`,
            type: 'GET',
            success: function(data) {
                const artistContainer = document.getElementById('moreFromArtist');
                const genreContainer = document.getElementById('moreFromGenre');
                
                if (data.success) {
                    renderRecommendations(data.byArtist, artistContainer, 'No other songs from this artist yet.');
                    renderRecommendations(data.byGenre, genreContainer, 'No similar songs found by genre.');
                } else {
                    renderRecommendations([], artistContainer, 'No other recommendations available.');
                    renderRecommendations([], genreContainer, 'No other recommendations available.');
                }
            }
        });
    }

    function renderRecommendations(songsList, container, emptyMsg) {
        if (!songsList || songsList.length === 0) {
            container.innerHTML = `<p style="color: #888; padding: 20px;">${emptyMsg}</p>`;
            return;
        }
        
        container.innerHTML = songsList.slice(0, 6).map((song, index) => `
            <div class="recommended-card" onclick="window.location.href='songDetail.php?id=${song.song_id}'" style="cursor:pointer;">
                <div class="recommended-image">
                    <img src="${song.cover_image ? 'http://localhost:5000/images/song_covers/' + song.cover_image : 'https://images.unsplash.com/photo-1493225457124-a3eb161ffa5f?w=300'}" alt="${song.song_title}">
                    <button class="btn-play-recommended" onclick="event.stopPropagation(); window.setQueue(songsList, ${index})">
                        <i class="fas fa-play"></i>
                    </button>
                </div>
                <h4 class="recommended-title">${song.song_title}</h4>
                <p class="recommended-artist">${song.artist_name || 'Artist'}</p>
            </div>
        `).join('');
    }

    let lyricsArray = [];
    const lyricsContainer = document.getElementById('lyricsContent');

    function parseTime(timeStr) {
        const parts = timeStr.split(':');
        const min = parseInt(parts[0]);
        const sec = parseFloat(parts[1]);
        return min * 60 + sec;
    }

    function loadLyricsData(songId, forceRefresh = false) {
        let url = `http://localhost:5000/api/songs/${songId}/lyrics`;
        if (forceRefresh) {
            url += `?refresh=true`;
            lyricsContainer.innerHTML = '<div style="display: flex; justify-content: center; align-items: center; height: 100px;"><i class="fas fa-spinner fa-spin" style="font-size: 24px; color: #ff7a18;"></i></div>';
        }

        $.ajax({
            url: url,
            type: 'GET',
            success: function(lrc) {
                if(!lrc || typeof lrc !== 'string') {
                    lyricsContainer.innerHTML = '<p style="color: #888; padding: 20px;">No lyrics available.</p>';
                    return;
                }
                
                const lines = lrc.split('\n');
                lyricsArray = [];
                let html = '';
                
                lines.forEach((line, index) => {
                    const match = line.match(/^\[(\d{1,2}:\d{2}(?:\.\d{1,3})?)\](.*)/);
                    if(match) {
                        const time = parseTime(match[1]);
                        const text = match[2].trim();
                        
                        if (text !== '') {
                            lyricsArray.push({ time, text, index });
                            html += `<div class="lyric-line" data-time="${time}" id="lyric-${index}">${text}</div>`;
                        }
                    }
                });
                
                if(html === '') {
                    lyricsContainer.innerHTML = '<p style="color: #888; padding: 20px;">Instrumental or no lyrics found.</p>';
                } else {
                    lyricsContainer.innerHTML = html;
                    setupLyricsSync();
                }
            },
            error: function() {
                lyricsContainer.innerHTML = '<p style="color: #888; padding: 20px;">Lyrics not available for this song.</p>';
            }
        });
    }

    // Bind Refresh Lyrics Button
    const btnRefreshLyrics = document.getElementById('btnRefreshLyrics');
    if (btnRefreshLyrics) {
        btnRefreshLyrics.addEventListener('click', () => {
            loadLyricsData(songId, true);
        });
    }

    let lastActiveIndex = -1;

    function setupLyricsSync() {
        const audio = document.getElementById('audio');
        if (!audio) return;

        // Click to seek functionality
        const allLines = lyricsContainer.querySelectorAll('.lyric-line');
        allLines.forEach((line, index) => {
            line.addEventListener('click', () => {
                const time = parseFloat(line.getAttribute('data-time'));
                if (!isNaN(time)) {
                    audio.currentTime = time;
                    if (audio.paused) audio.play();
                }
            });
        });

        audio.addEventListener('timeupdate', () => {
            const currentTime = audio.currentTime;
            
            // Find the active lyric
            let activeIndex = -1;
            for (let i = 0; i < lyricsArray.length; i++) {
                if (currentTime >= lyricsArray[i].time) {
                    activeIndex = i;
                } else {
                    break;
                }
            }

            // Only update if the active line changed
            if (activeIndex !== -1 && activeIndex !== lastActiveIndex) {
                lastActiveIndex = activeIndex;
                const activeLyric = lyricsArray[activeIndex];
                
                allLines.forEach(l => l.classList.remove('active'));
                
                const activeEl = document.getElementById(`lyric-${activeLyric.index}`);
                if (activeEl) {
                    activeEl.classList.add('active');
                    
                    // Center the active line in the container
                    const containerHeight = lyricsContainer.clientHeight;
                    const lineOffset = activeEl.offsetTop;
                    const lineHeight = activeEl.clientHeight;
                    
                    // Scroll smoothly to center
                    lyricsContainer.scrollTo({
                        top: lineOffset - (containerHeight / 2) + (lineHeight / 2),
                        behavior: 'smooth'
                    });
                }
            }
        });
    }

})();
</script>

<?php 
include 'layout-end.php';
include 'footer.php'; ?>
