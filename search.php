<?php
$page_title = "Search - SoundSphere";
include 'header.php';
include 'layout-start.php';
?>

<?php include 'sidebar.php'; ?>

<!-- Main Content -->
<div class="main-content" id="mainContent">
    <?php include 'navbar.php'; ?>

    <div class="container-fluid py-4">
        <div class="px-3 px-md-4">
            
            <!-- Search Bar Area -->
            <div class="search-header mb-4">
                <div class="position-relative w-100" style="max-width: 600px;">
                    <i class="fas fa-search position-absolute top-50 start-0 translate-middle-y ms-3 text-secondary"></i>
                    <input type="text" id="searchInput" class="search-input w-100" placeholder="What do you want to listen to?" autocomplete="off">
                </div>
            </div>

            <!-- Styles for search -->
            <style>
                .search-input {
                    background: rgba(255, 255, 255, 0.05);
                    border: 1px solid rgba(255, 255, 255, 0.1);
                    border-radius: 50px;
                    padding: 15px 20px 15px 45px;
                    color: white;
                    font-size: 1.1rem;
                    backdrop-filter: blur(10px);
                    transition: all 0.3s ease;
                }
                .search-input:focus {
                    background: rgba(255, 255, 255, 0.1);
                    border-color: #8B5CF6;
                    outline: none;
                    box-shadow: 0 0 15px rgba(139, 92, 246, 0.3);
                }
                .search-input::placeholder {
                    color: rgba(255, 255, 255, 0.5);
                }
                
                .results-section {
                    display: none;
                    margin-bottom: 2rem;
                }
                .song-row {
                    border-radius: 10px;
                    padding: 10px;
                    transition: background 0.3s;
                    cursor: pointer;
                    margin-bottom: 8px;
                }
                .song-row:hover {
                    background: rgba(255,255,255,0.05);
                }
                .play-mini-btn {
                    width: 35px;
                    height: 35px;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    background: linear-gradient(135deg, #8B5CF6, #6D28D9);
                    border: none;
                    opacity: 0;
                    transform: scale(0.8);
                    transition: all 0.3s ease;
                }
                .song-row:hover .play-mini-btn {
                    opacity: 1;
                    transform: scale(1);
                }
            </style>

            <div id="loadingIndicator" class="text-center py-5" style="display: none;">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
            </div>

            <div id="noResults" class="text-center py-5" style="display: none;">
                <i class="fas fa-search fa-3x text-secondary mb-3"></i>
                <h4 class="text-white">No results found</h4>
                <p class="text-secondary">Please try spelling it differently or use other keywords.</p>
            </div>

            <div id="searchResultsArea">
                <!-- Songs -->
                <section class="results-section" id="songsSection">
                    <h2 class="section-title-home mb-3"><i class="fas fa-music me-2"></i>Songs</h2>
                    <div class="list-group list-group-flush bg-transparent" id="songsList">
                        <!-- Dynamic Song Rows -->
                    </div>
                </section>

                <!-- Albums -->
                <section class="results-section" id="albumsSection">
                    <h2 class="section-title-home mb-3"><i class="fas fa-compact-disc me-2"></i>Albums</h2>
                    <div class="albums-scroll" id="albumsGrid" style="display: flex; overflow-x: auto; gap: 20px; padding-bottom: 15px;">
                        <!-- Dynamic Album Cards -->
                    </div>
                </section>

                <!-- Artists -->
                <section class="results-section" id="artistsSection">
                    <h2 class="section-title-home mb-3"><i class="fas fa-microphone me-2"></i>Artists</h2>
                    <div class="artists-grid" id="artistsGrid">
                        <!-- Dynamic Artist Cards -->
                    </div>
                </section>
                
                <!-- Playlists -->
                <section class="results-section" id="playlistsSection">
                    <h2 class="section-title-home mb-3"><i class="fas fa-list-music me-2"></i>Playlists</h2>
                    <div class="playlist-scroll" id="playlistsGrid" style="display: flex; overflow-x: auto; gap: 20px; padding-bottom: 15px;">
                        <!-- Dynamic Playlist Cards -->
                    </div>
                </section>
            </div>

        </div>
    </div>
</div>

<script>
    let searchTimeout;
    const urlParams = new URLSearchParams(window.location.search);
    const initialQuery = urlParams.get('q');
    
    $(document).ready(function() {
        if(initialQuery) {
            $('#searchInput').val(initialQuery);
            performSearch(initialQuery);
            if(urlParams.get('autoplay') === 'true') {
                setTimeout(() => {
                    const firstSongBtn = document.querySelector('.play-mini-btn');
                    if (firstSongBtn) {
                        firstSongBtn.click();
                    }
                }, 1000);
            }
        }

        $('#searchInput').on('input', function() {
            clearTimeout(searchTimeout);
            const query = $(this).val().trim();
            
            if (query.length > 0) {
                searchTimeout = setTimeout(() => {
                    performSearch(query);
                }, 400); 
            } else {
                clearResults();
            }
        }).focus();
    });

    function clearResults() {
        $('.results-section').hide();
        $('#noResults').hide();
        $('#songsList').empty();
        $('#albumsGrid').empty();
        $('#artistsGrid').empty();
        $('#playlistsGrid').empty();
    }

    function performSearch(query) {
        $('#loadingIndicator').show();
        clearResults();
        
        $.ajax({
            url: `http://localhost:5000/api/search?q=${encodeURIComponent(query)}&limit=10`,
            type: 'GET',
            success: function(response) {
                $('#loadingIndicator').hide();
                if(response.success && response.results) {
                    const { songs, albums, artists, playlists } = response.results;
                    window.currentSearchSongs = songs; // Store globally for onclick handlers
                    let hasResults = false;

                    if (songs && songs.length > 0) {
                        hasResults = true;
                        $('#songsSection').show();
                        $('#songsList').html(songs.map((song, index) => `
                            <div class="list-group-item bg-transparent border-0 d-flex align-items-center song-row" onclick="window.location.href='songDetail.php?id=${song.song_id}'">
                                <img src="${song.cover_image ? 'http://localhost:5000/images/song_covers/' + song.cover_image : 'https://images.unsplash.com/photo-1470225620780-dba8ba36b745?w=56'}" alt="${song.song_title}" width="56" height="56" style="border-radius: 8px; object-fit: cover; box-shadow: 0 4px 10px rgba(0,0,0,0.3);">
                                <div class="ms-3 flex-grow-1">
                                    <div class="text-white fw-bold mb-1">${song.song_title}</div>
                                </div>
                                <button class="btn btn-primary rounded-circle play-mini-btn" onclick="event.stopPropagation(); window.setQueue(window.currentSearchSongs, ${index})" title="Play">
                                    <i class="fas fa-play text-white" style="font-size: 14px; margin-left: 2px;"></i>
                                </button>
                            </div>
                        `).join(''));
                    }

                    if (albums && albums.length > 0) {
                        hasResults = true;
                        $('#albumsSection').show();
                        $('#albumsGrid').html(albums.map(album => `
                            <div class="music-card" onclick="window.location.href='album_detail.php?id=${album.album_id}'" style="min-width: 180px; flex-shrink: 0;">
                                <div class="music-card-image">
                                    <img src="${album.cover_image ? 'http://localhost:5000/images/album_cover_image/' + album.cover_image : 'https://images.unsplash.com/photo-1514525253161-7a46d19cd819?w=300'}" alt="${album.album_title}">
                                </div>
                                <div class="music-card-content p-3">
                                    <h3 class="music-card-title text-truncate mb-0" style="font-size: 1rem;">${album.album_title}</h3>
                                </div>
                            </div>
                        `).join(''));
                    }

                    if (artists && artists.length > 0) {
                        hasResults = true;
                        $('#artistsSection').show();
                        $('#artistsGrid').html(artists.map(artist => `
                            <div class="artist-card-home" onclick="window.location.href='artist_detail.php?id=${artist.artist_id}'">
                                <div class="artist-image-home">
                                    <img src="${artist.profile_image ? 'http://localhost:5000/images/artist_profile_image/' + artist.profile_image : 'https://i.pravatar.cc/300?img=' + (artist.artist_id % 70)}" alt="${artist.artist_name}">
                                </div>
                                <h4 class="artist-name-home text-truncate mt-3">${artist.artist_name}</h4>
                            </div>
                        `).join(''));
                    }

                    if (playlists && playlists.length > 0) {
                        hasResults = true;
                        $('#playlistsSection').show();
                        const gradients = [
                            'linear-gradient(135deg, #ff7a18, #ffb347)',
                            'linear-gradient(135deg, #8f4bff, #b794f6)',
                            'linear-gradient(135deg, #22C55E, #4ade80)'
                        ];
                        $('#playlistsGrid').html(playlists.map((pl, i) => `
                            <div class="playlist-card-home" onclick="window.location.href='playlist_detail.php?id=${pl.playlist_id}'" style="min-width: 180px; flex-shrink: 0;">
                                <div class="playlist-icon-home" style="background: ${gradients[i % gradients.length]}; width: 100%; height: 160px; border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                                    <i class="fas fa-music fa-3x text-white opacity-50"></i>
                                </div>
                                <h4 class="playlist-title-home text-truncate mt-3 mb-0" style="font-size: 1rem;">${pl.playlist_name}</h4>
                            </div>
                        `).join(''));
                    }

                    if (!hasResults) {
                        $('#noResults').show();
                    }
                } else {
                    $('#noResults').show();
                }
            },
            error: function(err) {
                $('#loadingIndicator').hide();
                console.error("Search fetch error:", err);
            }
        });
    }

    // Scroll listeners for horizontal scrolling
    document.querySelectorAll('#albumsGrid, #playlistsGrid').forEach(container => {
        let isDown = false;
        let startX;
        let scrollLeft;

        container.addEventListener('mousedown', (e) => {
            isDown = true;
            startX = e.pageX - container.offsetLeft;
            scrollLeft = container.scrollLeft;
        });
        container.addEventListener('mouseleave', () => { isDown = false; });
        container.addEventListener('mouseup', () => { isDown = false; });
        container.addEventListener('mousemove', (e) => {
            if (!isDown) return;
            e.preventDefault();
            const x = e.pageX - container.offsetLeft;
            const walk = (x - startX) * 2;
            container.scrollLeft = scrollLeft - walk;
        });
    });
</script>

<?php
include_once 'musicplayer.php';
include 'layout-end.php';
include 'footer.php'; 
?>
