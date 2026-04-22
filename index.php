<?php
$page_title = "Home - MusicStream";
include 'header.php';
include 'layout-start.php';
?>

<?php include 'sidebar.php'; ?>

<!-- Main Content -->
<div class="main-content" id="mainContent">
    <?php include 'navbar.php'; ?>

    <!-- Home Content -->
    <div class="container-fluid py-4">
        <div class="px-3 px-md-4">

            <!-- Welcome Banner -->
            <div class="welcome-banner">
                <div class="welcome-content">
                    <div class="welcome-icon" id="welcomeIcon">
                        <i class="fas fa-sun"></i>
                    </div>
                    <div>
                        <h1 class="welcome-title" id="welcomeGreeting">Welcome back!</h1>
                        <p class="welcome-subtitle">Ready to discover some amazing music?</p>
                    </div>
                </div>
                <div class="welcome-actions">
                    <button class="btn-search-music" onclick="window.location.href='search.php'">
                        <i class="fas fa-search me-2"></i>Search Music
                    </button>
                    <button class="btn-voice-search" id="voiceSearchBtn" title="Search by Voice">
                        <i class="fas fa-microphone"></i>
                    </button>
                </div>
            </div>

            <!-- Voice Search Modal -->
            <div class="modal fade" id="voiceSearchModal" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content bg-dark text-white border-0" style="border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.5);">
                        <div class="modal-body text-center p-5">
                            <div class="voice-wave-container mb-4">
                                <div class="voice-wave"></div>
                                <div class="voice-wave"></div>
                                <div class="voice-wave"></div>
                                <i class="fas fa-microphone fa-3x text-primary position-relative" style="z-index: 2;"></i>
                            </div>
                            <h3 class="mb-3" id="voiceStatus">Listening...</h3>
                            <p class="text-secondary" id="voiceResult">Try saying "Play Summer Vibes"</p>
                            <button type="button" class="btn btn-outline-light mt-4 px-4" data-bs-dismiss="modal">Cancel</button>
                        </div>
                    </div>
                </div>
            </div>

            <style>
                .btn-voice-search {
                    background: rgba(255, 255, 255, 0.1);
                    border: 1px solid rgba(255, 255, 255, 0.2);
                    color: white;
                    width: 45px;
                    height: 45px;
                    border-radius: 50%;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    transition: all 0.3s ease;
                    margin-left: 10px;
                }
                .btn-voice-search:hover {
                    background: #8B5CF6;
                    border-color: #8B5CF6;
                    transform: scale(1.1);
                }
                .voice-wave-container {
                    position: relative;
                    height: 100px;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                }
                .voice-wave {
                    position: absolute;
                    width: 60px;
                    height: 60px;
                    background: #8B5CF6;
                    border-radius: 50%;
                    opacity: 0.5;
                    animation: pulse 1.5s infinite;
                }
                .voice-wave:nth-child(2) { animation-delay: 0.5s; }
                .voice-wave:nth-child(3) { animation-delay: 1s; }
                @keyframes pulse {
                    0% { transform: scale(1); opacity: 0.5; }
                    100% { transform: scale(2.5); opacity: 0; }
                }
            </style>

            <!-- Quick Access -->
            <section class="content-section">
                <h2 class="section-title-home mb-3">Quick Access</h2>
                <div class="quick-access-grid" id="quickAccessGrid">
                    <!-- Dynamic Featured Songs -->
                </div>
            </section>

            <!-- Personalized Recommendations -->
            <section class="content-section" id="personalizedSection" style="display: none;">
                <div class="section-header-home">
                    <h2 class="section-title-home">
                        <i class="fas fa-magic me-2"></i>Made For You
                    </h2>
                    <p class="text-secondary mb-0">Based on your unique taste</p>
                </div>
                <div class="music-cards-grid" id="personalizedGrid">
                    <!-- Dynamic Personalized Songs -->
                </div>
            </section>

            <!-- Trending Now -->
            <section class="content-section">
                <div class="section-header-home">
                    <h2 class="section-title-home">
                        <i class="fas fa-fire me-2"></i>Trending Now
                    </h2>
                    <a href="trending.php" class="see-all-link">See All</a>
                </div>
                <div class="music-cards-grid" id="trendingGrid">
                    <!-- Dynamic Trending Songs -->
                </div>
            </section>

            <!-- Popular  -->
            <section class="content-section">
                <div class="section-header-home">
                    <h2 class="section-title-home">
                        <i class="fas fa-list-music me-2"></i>Popular Playlists
                    </h2>
                    <a href="playlist.php" class="see-all-link">See All</a>
                </div>
                <div class="playlist-scroll" id="playlistScroll">
                    <!-- Dynamic Playlists -->
                </div>
            </section>

            <!-- New Releases -->
            <section class="content-section">
                <div class="section-header-home">
                    <h2 class="section-title-home">
                        <i class="fas fa-compact-disc me-2"></i>New Releases
                    </h2>
                    <a href="album.php" class="see-all-link">See All</a>
                </div>
                <div class="albums-scroll" id="albumsScroll">
                    <!-- Dynamic New Albums -->
                </div>
            </section>

            <!-- Top Artists -->
            <section class="content-section">
                <div class="section-header-home">
                    <h2 class="section-title-home">
                        <i class="fas fa-microphone me-2"></i>Top Artists
                    </h2>
                    <a href="artists.php" class="see-all-link">See All</a>
                </div>
                <div class="artists-grid" id="artistsGrid">
                    <!-- Dynamic Top Artists -->
                </div>
            </section>

        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    const voiceSearchBtn = document.getElementById('voiceSearchBtn');
    const voiceModal = new bootstrap.Modal(document.getElementById('voiceSearchModal'));
    const voiceStatus = document.getElementById('voiceStatus');
    const voiceResult = document.getElementById('voiceResult');

    if ('webkitSpeechRecognition' in window) {
        const recognition = new webkitSpeechRecognition();
        recognition.continuous = false;
        recognition.interimResults = false;
        recognition.lang = 'en-US';

        voiceSearchBtn.addEventListener('click', () => {
            voiceModal.show();
            recognition.start();
        });

        recognition.onstart = () => {
            voiceStatus.innerText = "Listening...";
            voiceResult.innerText = "Say something like 'Play trending songs'";
        };

        recognition.onresult = (event) => {
            const transcript = event.results[0][0].transcript;
            voiceStatus.innerText = "I heard:";
            voiceResult.innerText = `"${transcript}"`;
            
            setTimeout(() => {
                voiceModal.hide();
                handleVoiceCommand(transcript.toLowerCase());
            }, 1500);
        };

        recognition.onerror = (event) => {
            voiceStatus.innerText = "Error occurred";
            voiceResult.innerText = "Sorry, I couldn't hear you. Please try again.";
        };

        recognition.onend = () => {
            // voiceModal.hide();
        };

        function handleVoiceCommand(command) {
            console.log("Voice Command:", command);
            
            if (command.includes('play')) {
                const query = command.replace('play', '').trim();
                if (query) {
                    window.location.href = `search.php?q=${encodeURIComponent(query)}&autoplay=true`;
                } else {
                    // Just play current song if any
                    const playBtn = document.getElementById('playPauseBtn');
                    if (playBtn) playBtn.click();
                }
            } else if (command.includes('home')) {
                window.location.href = 'index.php';
            } else if (command.includes('trending')) {
                window.location.href = 'trending.php';
            } else if (command.includes('liked')) {
                window.location.href = 'likedSong.php';
            } else if (command.includes('next')) {
                if (window.nextSong) window.nextSong();
            } else if (command.includes('previous')) {
                if (window.prevSong) window.prevSong();
            } else {
                // Default to search
                window.location.href = `search.php?q=${encodeURIComponent(command)}`;
            }
        }
    } else {
        voiceSearchBtn.style.display = 'none';
    }
});
</script>




<script>


    // Update Welcome Banner
    function updateGreeting() {
        const greetingEl = document.getElementById('welcomeGreeting');
        const iconEl = document.getElementById('welcomeIcon');
        
        // Use the session-provided name if logged in, otherwise fallback
        const displayName = (window.userData && window.userData.name) ? window.userData.name : 'Music Lover';

        const hour = new Date().getHours();
        let greeting = 'Good Evening';
        let icon = 'fa-moon';

        if (hour >= 5 && hour < 12) {
            greeting = 'Good Morning';
            icon = 'fa-sun';
        } else if (hour >= 12 && hour < 17) {
            greeting = 'Good Afternoon';
            icon = 'fa-cloud-sun';
        } else if (hour >= 17 && hour < 21) {
            greeting = 'Good Evening';
            icon = 'fa-cloud-moon';
        }

        greetingEl.textContent = `${greeting}, ${displayName}!`;
        iconEl.innerHTML = `<i class="fas ${icon}"></i>`;
    }

    function formatCount(num) {
        if (!num) return '0';
        if (num >= 1000000) {
            return (num / 1000000).toFixed(1) + 'M';
        }
        if (num >= 1000) {
            return (num / 1000).toFixed(1) + 'K';
        }
        return num;
    }

    // Store data globally for play buttons
    window.homeData = {
        personalized: [],
        featured: [],
        trending: []
    };

    async function loadHomeData() {
        // 0. Personalized Recommendations
        if (window.isLoggedIn) {
            $.ajax({
                url: 'http://localhost:5000/api/songs/discover/personalized?limit=5',
                type: 'GET',
                xhrFields: { withCredentials: true },
                headers: window.authToken ? { 'Authorization': 'Bearer ' + window.authToken } : {},
                success: function (data) {
                    const section = document.getElementById('personalizedSection');
                    const container = document.getElementById('personalizedGrid');
                    if (data.success && data.songs.length > 0) {
                        window.homeData.personalized = data.songs;
                        section.style.display = 'block';
                        container.innerHTML = data.songs.map((song, index) => `
                            <div class="music-card" onclick="window.location.href='songDetail.php?id=${song.song_id}'">
                                <div class="music-card-image">
                                    <img src="${song.cover_image ? 'http://localhost:5000/images/song_covers/' + song.cover_image : 'https://images.unsplash.com/photo-1514525253161-7a46d19cd819?w=400'}" alt="${song.song_title}">
                                    <div class="music-overlay">
                                        <button class="play-overlay-btn" onclick="event.stopPropagation(); window.setQueue(window.homeData.personalized, ${index})">
                                            <i class="fas fa-play"></i>
                                        </button>
                                    </div>
                                    <div class="trending-badge" style="background: linear-gradient(135deg, #8B5CF6, #6D28D9);">
                                        <i class="fas fa-sparkles me-1"></i> FOR YOU
                                    </div>
                                </div>
                                <div class="music-card-content">
                                    <h3 class="music-card-title">${song.song_title}</h3>
                                    <p class="music-card-artist">${song.artist_name || 'Artist'}</p>
                                    <div class="music-card-meta">
                                        <span><i class="fas fa-music me-1"></i>${song.genre || 'Music'}</span>
                                    </div>
                                </div>
                            </div>
                        `).join('');
                    }
                }
            });
        }

        // 1. Featured Songs (Quick Access)
        $.ajax({
            url: 'http://localhost:5000/api/songs/featured?limit=6',
            type: 'GET',
            success: function (data) {
                const container = document.getElementById('quickAccessGrid');
                if (data.success && data.songs.length > 0) {
                    window.homeData.featured = data.songs;
                    container.innerHTML = data.songs.map((song, index) => `
                        <div class="quick-card" onclick="window.location.href='songDetail.php?id=${song.song_id}'">
                            <img src="${song.cover_image ? 'http://localhost:5000/images/song_covers/' + song.cover_image : 'https://images.unsplash.com/photo-1470225620780-dba8ba36b745?w=300'}" alt="${song.song_title}">
                            <div class="quick-info">
                                <div class="quick-name">${song.song_title}</div>
                                <div class="quick-artist">${song.artist_name || 'Various Artists'}</div>
                            </div>
                            <button class="quick-play-btn" onclick="event.stopPropagation(); window.setQueue(window.homeData.featured, ${index})">
                                <i class="fas fa-play"></i>
                            </button>
                        </div>
                    `).join('');
                } else {
                    container.innerHTML = '<p class="text-muted px-3">No featured songs found.</p>';
                }
            },
            error: function (err) {
                console.error("Featured songs fetch error:", err);
            }
        }); 

        // 2. Trending Songs
        $.ajax({
            url: 'http://localhost:5000/api/songs?limit=50', // Fetch all songs to find trending ones
            type: 'GET',
            success: function (data) {
                const container = document.getElementById('trendingGrid');
                let songs = [];
                if (data.success && (data.songs || data.data)) {
                    songs = data.songs || data.data;
                    
                    // Filter: At least 1 play OR featured, then sort by plays
                    const trendingSongs = songs
                        .filter(s => (s.total_plays > 0) || s.is_featured)
                        .sort((a, b) => (b.total_plays || 0) - (a.total_plays || 0))
                        .slice(0, 5); // Show top 5

                    if (trendingSongs.length > 0) {
                        window.homeData.trending = trendingSongs;
                        container.innerHTML = trendingSongs.map((song, index) => `
                            <div class="music-card" onclick="window.location.href='songDetail.php?id=${song.song_id}'">
                                <div class="music-card-image">
                                    <img src="${song.cover_image ? 'http://localhost:5000/images/song_covers/' + song.cover_image : 'https://images.unsplash.com/photo-1514525253161-7a46d19cd819?w=400'}" alt="${song.song_title}">
                                    <div class="music-overlay">
                                        <button class="play-overlay-btn" onclick="event.stopPropagation(); window.setQueue(window.homeData.trending, ${index})">
                                            <i class="fas fa-play"></i>
                                        </button>
                                    </div>
                                    <span class="trending-badge">#${index + 1} TRENDING</span>
                                </div>
                                <div class="music-card-content">
                                    <h3 class="music-card-title">${song.song_title}</h3>
                                    <p class="music-card-artist">${song.artist_name || 'Artist'}</p>
                                    <div class="music-card-meta">
                                        <span><i class="fas fa-play-circle me-1"></i>${formatCount(song.total_plays)} Plays</span>
                                    </div>
                                </div>
                            </div>
                        `).join('');
                        return;
                    }
                }
                container.innerHTML = '<p class="text-muted px-3">No trending songs found.</p>';
            },
            error: function (err) {
                console.error("Trending songs fetch error:", err);
            }
        });
    
        // 3. New Releases
        $.ajax({
            url: 'http://localhost:5000/api/search/new-releases?limit=6',
            type: 'GET',
            success: function (data) {
                const container = document.getElementById('albumsScroll');
                if (data.success && data.releases && data.releases.length > 0) {
                    window.homeData.newReleases = data.releases;
                    container.innerHTML = data.releases.map((item, index) => {
                        let clickUrl = '';
                        let playFunc = '';
                        let imgPath = '';
                        let typeLabel = '';

                        switch(item.item_type) {
                            case 'song':
                                clickUrl = `songDetail.php?id=${item.item_id}`;
                                playFunc = `window.setQueue(window.homeData.newReleases.filter(r => r.item_type === 'song'), ${window.homeData.newReleases.filter(r => r.item_type === 'song').indexOf(item)})`;
                                imgPath = item.cover_image ? 'http://localhost:5000/images/song_covers/' + item.cover_image : 'https://images.unsplash.com/photo-1514525253161-7a46d19cd819?w=300';
                                typeLabel = 'SONG';
                                break;
                            case 'album':
                                clickUrl = `album_detail.php?id=${item.item_id}`;
                                playFunc = `playAlbum(${item.item_id})`;
                                imgPath = item.cover_image ? 'http://localhost:5000/images/album_cover_image/' + item.cover_image : 'https://images.unsplash.com/photo-1514525253161-7a46d19cd819?w=300';
                                typeLabel = 'ALBUM';
                                break;
                            case 'playlist':
                                clickUrl = `playlist_detail.php?id=${item.item_id}`;
                                playFunc = `playPlaylist(${item.item_id})`;
                                imgPath = item.cover_image ? 'http://localhost:5000/images/playlist_covers/' + item.cover_image : 'https://images.unsplash.com/photo-1514525253161-7a46d19cd819?w=300';
                                typeLabel = 'PLAYLIST';
                                break;
                            case 'auto_album':
                                clickUrl = `album_detail.php?id=${item.item_id}&source_type=auto`;
                                playFunc = `playAlbum(${item.item_id}, 'auto')`;
                                imgPath = item.cover_image ? 'http://localhost:5000/images/album_cover_image/' + item.cover_image : 'https://images.unsplash.com/photo-1514525253161-7a46d19cd819?w=300';
                                typeLabel = 'AUTO ALBUM';
                                break;
                        }

                        return `
                            <div class="music-card" onclick="window.location.href='${clickUrl}'" style="min-width: 210px;">
                                <div class="music-card-image">
                                    <img src="${imgPath}" alt="${item.title}">
                                    <div class="music-overlay">
                                        <button class="play-overlay-btn" onclick="event.stopPropagation(); ${playFunc}">
                                            <i class="fas fa-play"></i>
                                        </button>
                                    </div>
                                    <span class="trending-badge" style="background: linear-gradient(135deg, #ff7a18, #ff4d00);">${typeLabel}</span>
                                </div>
                                <div class="music-card-content">
                                    <h3 class="music-card-title text-truncate" title="${item.title}">${item.title}</h3>
                                    <p class="music-card-artist text-truncate">${item.artist_name || 'Various Artists'}</p>
                                    <div class="music-card-meta">
                                        <span><i class="fas fa-calendar-alt me-1"></i>Just Released</span>
                                    </div>
                                </div>
                            </div>
                        `;
                    }).join('');
                } else {
                    container.innerHTML = '<p class="text-muted px-3">No new releases found.</p>';
                }
            },
            error: function (err) {
                console.error("New releases fetch error:", err);
            }
        });

        // 4. Popular Playlists
        $.ajax({
            url: 'http://localhost:5000/api/playlists?limit=6',
            type: 'GET',
            success: function (data) {
                const container = document.getElementById('playlistScroll');
                const gradients = [
                    'linear-gradient(135deg, #ff7a18, #ffb347)',
                    'linear-gradient(135deg, #8f4bff, #b794f6)',
                    'linear-gradient(135deg, #22C55E, #4ade80)',
                    'linear-gradient(135deg, #3B82F6, #60A5FA)',
                    'linear-gradient(135deg, #ec4899, #f472b6)',
                    'linear-gradient(135deg, #f59e0b, #fbbf24)'
                ];

                if (data.success && data.playlists.length > 0) {
                    container.innerHTML = data.playlists.map((pl, i) => `
                        <div class="playlist-card-home" onclick="window.location.href='playlist_detail.php?id=${pl.playlist_id}'">
                            <div class="playlist-icon-home" style="background: ${gradients[i % gradients.length]};">
                                <i class="fas fa-music"></i>
                            </div>
                            <h4 class="playlist-title-home text-truncate">${pl.playlist_name}</h4>
                            <p class="playlist-desc-home text-truncate">${pl.description || 'Curated for you'}</p>
                            <div class="playlist-meta-home" style="color: #ff7a18; font-weight: 600;">
                                <span>${pl.song_count || 0} Tracks</span>
                            </div>
                        </div>
                    `).join('');
                }
            },
            error: function (err) {
                console.error("Playlists fetch error:", err);
            }
        });

        // 5. Top Artists
        $.ajax({
            url: 'http://localhost:5000/api/artists?limit=6',
            type: 'GET',
            success: function (data) {
                const container = document.getElementById('artistsGrid');
                if (data.success && data.artists.length > 0) {
                    container.innerHTML = data.artists.map(artist => `
                        <div class="artist-card-home" onclick="window.location.href='artist_detail.php?id=${artist.artist_id}'">
                            <div class="artist-image-home">
                                <img src="${artist.profile_image ? 'http://localhost:5000/images/artist_profile_image/' + artist.profile_image : 'https://i.pravatar.cc/300?img=' + (artist.artist_id % 70)}" alt="${artist.artist_name}">
                            </div>
                            <h4 class="artist-name-home text-truncate">${artist.artist_name}</h4>
                            <p class="artist-genre-home text-truncate">${artist.genres || 'Musician'}</p>
                            <div class="artist-stats-home">
                                <span><i class="fas fa-users me-1"></i>${formatCount(artist.total_followers)} Followers</span>
                            </div>
                        </div>
                    `).join('');
                }
            },
            error: function (err) {
                console.error("Artists fetch error:", err);
            }
        });
    }

    // Initialize
    function initHome() {
        updateGreeting();
        loadHomeData();

        // Listen for global song changes to update playing state in home grids
        window.addEventListener('songChanged', (e) => {
            const playingSongId = e.detail.songId;
            $('.music-card, .quick-card').removeClass('playing');
            $(`.music-card[onclick*="id=${playingSongId}"], .quick-card[onclick*="id=${playingSongId}"]`).addClass('playing');
        });

        document.querySelectorAll('.playlist-scroll, .albums-scroll').forEach(container => {
            let isDown = false;
            let startX;
            let scrollLeft;

            container.addEventListener('mousedown', (e) => {
                isDown = true;
                startX = e.pageX - container.offsetLeft;
                scrollLeft = container.scrollLeft;
            });

            container.addEventListener('mouseleave', () => {
                isDown = false;
            });

            container.addEventListener('mouseup', () => {
                isDown = false;
            });

            container.addEventListener('mousemove', (e) => {
                if (!isDown) return;
                e.preventDefault();
                const x = e.pageX - container.offsetLeft;
                const walk = (x - startX) * 2;
                container.scrollLeft = scrollLeft - walk;
            });
        });
    }

    // Support both normal load and PJAX
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initHome);
    } else {
        initHome();
    }
</script>



<?php
include_once 'musicplayer.php';
include 'layout-end.php';
include 'footer.php'; ?>
