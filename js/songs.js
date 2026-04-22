function initSongs() {
    const API_BASE = "http://localhost:5000/api";
    let currentView = localStorage.getItem('songView') || 'table';
    
    // Define songsData globally within the script's initialization to support onclick handlers
    window.songsData = [];

    // Initialize View
    updateViewButtons();
    fetchSongs();

    // Event Listeners - Use unbind to prevent duplicate listeners if re-initialized
    $('#tableViewBtn').off('click').on('click', () => switchView('table'));
    $('#cardViewBtn').off('click').on('click', () => switchView('card'));

    function fetchSongs() {
        showLoading();
        $.ajax({
            url: `${API_BASE}/songs`,
            type: 'GET',
            xhrFields: { withCredentials: true },
            success: function(response) {
                if (response.success) {
                    window.songsData = response.songs;
                    renderSongs();
                } else {
                    showError("Failed to load songs");
                }
            },
            error: function(xhr) {
                console.error("Error fetching songs:", xhr);
                showError("Error connecting to server");
            }
        });
    }

    function switchView(view) {
        currentView = view;
        localStorage.setItem('songView', view);
        updateViewButtons();
        renderSongs();
    }

    function updateViewButtons() {
        $('.view-btn').removeClass('active');
        if (currentView === 'table') {
            $('#tableViewBtn').addClass('active');
        } else {
            $('#cardViewBtn').addClass('active');
        }
    }

    function renderSongs() {
        const container = $('#songsContainer');
        if (!container.length) return; // Guard for PJAX transitions
        
        container.empty();

        if (window.songsData.length === 0) {
            container.html('<div class="text-center p-5"><i class="fas fa-music fa-3x mb-3 text-secondary"></i><p>No songs found</p></div>');
            return;
        }

        if (currentView === 'table') {
            renderTableView(container);
        } else {
            renderCardView(container);
        }
    }

    function renderTableView(container) {
        let html = `
            <div class="songs-table-container animate-in">
                <table class="custom-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Title</th>
                            <th>Album</th>
                            <th>Artist</th>
                            <th>Duration</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
        `;

        window.songsData.forEach((song, index) => {
            const isPlaying = window.currentPlayingSongId == song.song_id;
            const coverImg = song.cover_image ? `http://localhost:5000/images/song_covers/${song.cover_image.trim()}` : 'images/default_cover.jpg';
            html += `
                <tr data-song-id="${song.song_id}" class="${isPlaying ? 'playing' : ''}">
                    <td>${index + 1}</td>
                    <td>
                        <div class="d-flex align-items-center">
                            <img src="${coverImg}" class="song-img" alt="${song.song_title}">
                            <div>
                                <div class="fw-bold">${song.song_title}</div>
                                <small class="text-secondary">${song.artist_name || 'Unknown Artist'}</small>
                            </div>
                        </div>
                    </td>
                    <td>${song.album_title || 'Single'}</td>
                    <td>${song.artist_name || 'Unknown'}</td>
                    <td>${formatDuration(song.duration)}</td>
                    <td>
                        <div class="d-flex gap-2">
                            <button class="btn btn-sm btn-outline-light rounded-circle" onclick="window.setQueue(window.songsData, ${index})" title="Play">
                                <i class="fas fa-play"></i>
                            </button>
                            <button class="btn btn-sm btn-outline-danger rounded-circle like-btn ${song.isLiked ? 'active' : ''}" onclick="toggleLike('${song.song_id}', this, event)" title="Like/Unlike">
                                <i class="${song.isLiked ? 'fas' : 'far'} fa-heart"></i>
                            </button>
                            <button class="btn btn-sm btn-outline-info rounded-circle" onclick="openAddToPlaylistModal('${song.song_id}'); event.stopPropagation();" title="Add to Playlist">
                                <i class="fas fa-folder-plus"></i>
                            </button>
                        </div>
                    </td>
                </tr>
            `;
        });

        html += `
                    </tbody>
                </table>
            </div>
        `;
        container.html(html);
    }

    function renderCardView(container) {
        let html = '<div class="songs-grid">';
        
        window.songsData.forEach((song, index) => {
            const isPlaying = window.currentPlayingSongId == song.song_id;
            const coverImg = song.cover_image ? `http://localhost:5000/images/song_covers/${song.cover_image.trim()}` : 'images/default_cover.jpg';
            html += `
                <div class="song-card animate-in ${isPlaying ? 'playing' : ''}" data-song-id="${song.song_id}" onclick="window.setQueue(window.songsData, ${index})">
                    <div class="card-img-container">
                        <img src="${coverImg}" class="card-img" alt="${song.song_title}">
                        <div class="play-overlay">
                            <div class="play-btn-circle">
                                <i class="fas fa-play"></i>
                            </div>
                        </div>
                        <button class="card-playlist-btn" onclick="openAddToPlaylistModal('${song.song_id}'); event.stopPropagation();" title="Add to Playlist" style="position: absolute; top: 10px; right: 55px; background: rgba(0,0,0,0.5); backdrop-filter: blur(5px); color: white; border: none; border-radius: 50%; width: 35px; height: 35px; z-index: 5; opacity: 0; transform: translateY(-10px); transition: all 0.3s ease; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-folder-plus"></i>
                        </button>
                        <button class="card-action-btn card-like-btn ${song.isLiked ? 'active' : ''}" onclick="toggleLike('${song.song_id}', this, event)" title="Like/Unlike">
                            <i class="${song.isLiked ? 'fas' : 'far'} fa-heart"></i>
                        </button>
                    </div>
                    <div class="song-info">
                        <h6>${song.song_title}</h6>
                        <p>${song.artist_name || 'Unknown Artist'}</p>
                    </div>
                </div>
            `;
        });

        html += '</div>';
        container.html(html);
    }

    window.toggleLike = function(songId, btn, event) {
        if (event) event.stopPropagation();
        
        if (!window.isLoggedIn) {
            window.location.href = 'login.php';
            return;
        }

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
                    
                    if (typeof showToast === 'function') {
                        showToast(isLiked ? "Removed from Liked Songs" : "Added to Liked Songs", isLiked ? "info" : "success");
                    }

                    // Dispatch global event to sync other components (like the music player)
                    window.dispatchEvent(new CustomEvent('songLikeToggled', { 
                        detail: { songId: songId, isLiked: !isLiked } 
                    }));
                }
            },
            error: function(xhr) {
                console.error("Error toggling like:", xhr);
            }
        });
    };

    function formatDuration(seconds) {
        if (!seconds) return "0:00";
        const mins = Math.floor(seconds / 60);
        const secs = Math.floor(seconds % 60);
        return `${mins}:${secs.toString().padStart(2, '0')}`;
    }

    function showLoading() {
        $('#songsContainer').html(`
            <div class="text-center p-5">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <p class="mt-2">Loading your library...</p>
            </div>
        `);
    }

    function showError(msg) {
        $('#songsContainer').html(`
            <div class="alert alert-danger bg-dark text-danger border-danger">
                <i class="fas fa-exclamation-circle me-2"></i> ${msg}
            </div>
        `);
    }

    // Listen for global song changes to update UI
    window.addEventListener('songChanged', (e) => {
        const playingSongId = e.detail.songId;
        
        // Update Table View
        $('.custom-table tr').removeClass('playing');
        $(`.custom-table tr[data-song-id="${playingSongId}"]`).addClass('playing');
        
        // Update Card View
        $('.song-card').removeClass('playing');
        $(`.song-card[data-song-id="${playingSongId}"]`).addClass('playing');
    });

    // Listen for global like toggles to update UI
    window.addEventListener('songLikeToggled', (e) => {
        const { songId, isLiked } = e.detail;
        
        // Find all like buttons for this song (could be in table or cards)
        const likeBtns = $(`.like-btn[onclick*="'${songId}'"], .card-like-btn[onclick*="'${songId}'"]`);
        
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

        // Also update the underlying data if needed
        if (window.songsData) {
            const song = window.songsData.find(s => s.song_id == songId);
            if (song) song.isLiked = isLiked;
        }
    });
}

// Support both normal load and PJAX
if (document.readyState === 'loading') {
    $(document).ready(initSongs);
} else {
    initSongs();
}
