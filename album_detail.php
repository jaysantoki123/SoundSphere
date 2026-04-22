<?php
$page_title = "Album Detail - SoundSphere";
include 'header.php'; 
include 'layout-start.php';
?>

<?php include 'sidebar.php'; ?>

<link rel="stylesheet" href="css/album_detail.css">

<!-- Main Content -->
<div class="main-content" id="mainContent">
    <?php include 'navbar.php'; ?>

    <div class="album-detail-container">
        
        <!-- Dynamic Hero Background -->
        <div class="hero-background-wrapper">
            <img src="" id="heroBgImg" class="hero-background-image" alt="">
            <div class="hero-gradient-overlay"></div>
        </div>

        <!-- Hero Section -->
        <div class="album-hero" id="albumHero">
            <div class="album-cover-wrapper">
                <img src="" id="heroCoverImg" class="album-cover-img" alt="Album Cover">
            </div>
            
            <div class="album-info-wrapper">
                <div class="album-type-label" id="albumTypeLabel">Album</div>
                <h1 class="album-title" id="alTitle">Loading Album...</h1>
                
                <div class="album-artist-row">
                    <img src="https://ui-avatars.com/api/?name=Artist&background=random" id="artistAvatar" class="artist-avatar-sm" alt="">
                    <a href="#" class="album-artist-name" id="alArtist">Artist Name</a>
                    <span class="meta-dot">•</span>
                    <div class="album-meta-row">
                        <span id="metaDate">2024</span>
                        <span class="meta-dot">•</span>
                        <span id="metaSongs">0 songs</span>
                        <span class="metaLikes">•</span>
                        <span id="metaDuration">0 min</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Action Row -->
        <div class="album-actions-row">
            <button class="btn-play-album-large" id="btnPlayMain" title="Play Album">
                <i class="fas fa-play"></i>
            </button>
            <button class="btn-circle-album" id="btnLikeAlbum" title="Like Album">
                <i class="far fa-heart"></i>
            </button>
            <button class="btn-circle-album" title="More Options">
                <i class="fas fa-ellipsis-h"></i>
            </button>
        </div>

        <!-- Main Two-Column Layout -->
        <div class="album-main-layout">
            
            <!-- Tracks Column -->
            <div class="tracks-column">
                <table class="album-tracks-table">
                    <thead>
                        <tr>
                            <th class="track-num">#</th>
                            <th>Title</th>
                            <th class="col-plays">Plays</th>
                            <th class="col-time"><i class="far fa-clock"></i></th>
                            <th class="col-actions"></th>
                        </tr>
                    </thead>
                    <tbody id="songsTableBody">
                        <!-- Tracks injected here -->
                    </tbody>
                </table>
            </div>

            <!-- Sidebar Column -->
            <div class="sidebar-column">
                
                <!-- About Panel -->
                <div class="sidebar-panel">
                    <h3 class="sidebar-title">About this Album</h3>
                    <div class="about-text" id="aboutDesc">
                        Loading description...
                    </div>
                    <div class="about-meta-grid">
                        <div class="about-label">Genre</div>
                        <div class="about-value" id="aboutGenre">-</div>
                        
                        <div class="about-label">Release Date</div>
                        <div class="about-value" id="aboutDate">-</div>
                        
                        <div class="about-label">Label</div>
                        <div class="about-value" id="aboutLabel">SoundSphere Records</div>
                    </div>
                </div>

                <!-- More by Artist Panel -->
                <div class="sidebar-panel">
                    <h3 class="sidebar-title">
                        <span>More by <span id="artistFirstName">Artist</span></span>
                        <a href="#" id="seeAllArtist" class="see-all">See All</a>
                    </h3>
                    <div class="more-by-grid" id="moreByContainer">
                        <!-- More albums injected here -->
                    </div>
                </div>

            </div>
        </div>

    </div>
</div>

<?php include_once 'musicplayer.php'; ?>

<script>
    const API_BASE = 'http://localhost:5000/api';
    const params = new URLSearchParams(window.location.search);
    const albumId = params.get('id');
    const sourceType = params.get('type') || 'regular';

    if (!albumId) {
        window.location.href = 'index.php';
    }

    let albumSongs = [];

    document.addEventListener('DOMContentLoaded', () => {
        loadAlbumFullData(sourceType);
    });

    function formatTime(seconds) {
        if (!seconds) return '0:00';
        const mins = Math.floor(seconds / 60);
        const secs = Math.floor(seconds % 60);
        return `${mins}:${secs.toString().padStart(2, '0')}`;
    }

    function formatDate(rawDateStr) {
        if(!rawDateStr) return 'Unknown';
        const dateObj = new Date(rawDateStr);
        return dateObj.toLocaleDateString('en-US', { year: 'numeric', month: 'long', day: 'numeric' });
    }

    function formatDurationString(totalSeconds) {
        if (!totalSeconds) return '0 min';
        const hours = Math.floor(totalSeconds / 3600);
        const minutes = Math.floor((totalSeconds % 3600) / 60);
        if (hours > 0) return `${hours} hr ${minutes} min`;
        return `${minutes} min`;
    }

    function formatCount(num) {
        if (!num) return '0';
        if (num >= 1000000) return (num / 1000000).toFixed(1) + 'M';
        if (num >= 1000) return (num / 1000).toFixed(1) + 'K';
        return num.toLocaleString();
    }

    function loadAlbumFullData(type = 'regular') {
        $.ajax({
            url: `${API_BASE}/albums/${albumId}?type=${type}`,
            type: 'GET',
            xhrFields: { withCredentials: true },
            success: function(data) {
                if (data.success && data.album) {
                    albumSongs = data.songs || [];
                    renderAlbumInfo(data.album, data.totalLikes, data.isLiked, type);
                    renderAlbumSongs(albumSongs);
                    
                    if(data.album.artist_id) {
                        loadMoreByArtist(data.album.artist_id, albumId);
                        document.getElementById('alArtist').href = `artist_detail.php?id=${data.album.artist_id}`;
                        document.getElementById('seeAllArtist').href = `artist_detail.php?id=${data.album.artist_id}`;
                        document.getElementById('artistFirstName').textContent = (data.album.artist_name || 'Artist').split(' ')[0];
                    }
                } else {
                    showError();
                }
            },
            error: function(xhr) {
                console.error('Error loading album:', xhr.responseJSON);
                showError();
            }
        });
    }

    function showError() {
        document.getElementById('alTitle').textContent = 'Album Not Found';
        document.getElementById('songsTableBody').innerHTML = '<tr><td colspan="5" class="text-center py-5">Unable to load album tracks.</td></tr>';
    }

    function renderAlbumInfo(album, totalLikes = 0, isLiked = false, type = 'regular') {
        const coverImg = album.cover_image 
            ? (type === 'auto' 
                ? `http://localhost:5000/images/song_covers/${album.cover_image}` 
                : `http://localhost:5000/images/album_cover_image/${album.cover_image}`)
            : 'https://ui-avatars.com/api/?name=Music&background=1a1a2e&color=ff7a18&size=300';
            
        document.getElementById('heroCoverImg').src = coverImg;
        document.getElementById('heroBgImg').src = coverImg;
        document.getElementById('alTitle').textContent = album.album_title || 'Untitled Album';
        document.getElementById('alArtist').textContent = album.artist_name || 'Unknown Artist';
        document.getElementById('artistAvatar').src = `https://ui-avatars.com/api/?name=${encodeURIComponent(album.artist_name || 'Artist')}&background=random`;
        
        const year = new Date(album.release_date || album.created_at).getFullYear();
        document.getElementById('metaDate').textContent = year;
        document.getElementById('aboutDate').textContent = formatDate(album.release_date || album.created_at);
        document.getElementById('aboutGenre').textContent = album.genre || 'Various';
        
        const desc = album.description || "A glowing journey through retro-futuristic sounds and melodic compositions.";
        document.getElementById('aboutDesc').textContent = desc;

        const likeBtn = document.getElementById('btnLikeAlbum');
        if (isLiked) {
            likeBtn.innerHTML = '<i class="fas fa-heart"></i>';
            likeBtn.classList.add('active');
        } else {
            likeBtn.innerHTML = '<i class="far fa-heart"></i>';
            likeBtn.classList.remove('active');
        }
        likeBtn.onclick = () => toggleLikeAlbum(albumId, likeBtn);

        document.getElementById('btnPlayMain').onclick = () => {
            if (albumSongs.length > 0) {
                window.setQueue(albumSongs, 0, albumId);
            }
        };
    }

    function renderAlbumSongs(songs) {
        document.getElementById('metaSongs').textContent = `${songs.length} songs`;
        document.getElementById('metaLikes').textContent = `${totalLikes} likes`;
        document.getElementById('metaPlays').textContent = `${totalPlays} plays`;
        
        let totalSecs = 0;
        songs.forEach(s => totalSecs += (s.duration || 0));
        document.getElementById('metaDuration').textContent = formatDurationString(totalSecs);

        const container = document.getElementById('songsTableBody');
        if (!songs || songs.length === 0) {
            container.innerHTML = '<tr><td colspan="5" class="text-center py-4 text-muted">No tracks available.</td></tr>';
            return;
        }

        container.innerHTML = songs.map((song, index) => {
            const thumb = song.cover_image 
                ? `http://localhost:5000/images/song_covers/${song.cover_image.trim()}` 
                : document.getElementById('heroCoverImg').src;

            return `
                <tr class="track-row" onclick="window.setQueue(albumSongs, ${index}, '${albumId}')">
                    <td class="track-num">
                        <span class="track-num-val">${index + 1}</span>
                        <i class="fas fa-play play-icon-row"></i>
                    </td>
                    <td>
                        <div class="track-info">
                            <img src="${thumb}" class="track-thumb" alt="">
                            <div class="track-details">
                                <span class="track-name">${song.song_title}</span>
                                <span class="track-artist">${song.artist_name || 'Artist'}</span>
                            </div>
                        </div>
                    </td>
                    <td class="col-plays">${formatCount(song.total_plays || 0)}</td>
                    <td class="col-time">${formatTime(song.duration)}</td>
                    <td class="col-actions">
                        <button class="btn-track-action like-btn ${song.isLiked ? 'active' : ''}" onclick="event.stopPropagation(); toggleLike('${song.song_id}', this)">
                            <i class="${song.isLiked ? 'fas' : 'far'} fa-heart"></i>
                        </button>
                    </td>
                </tr>
            `;
        }).join('');
    }

    function toggleLike(songId, btn) {
        if (!window.isLoggedIn) {
            window.location.href = 'login.php';
            return;
        }

        const isLiked = btn.classList.contains('active');
        const method = isLiked ? 'DELETE' : 'POST';

        $.ajax({
            url: `${API_BASE}/songs/${songId}/like`,
            type: method,
            xhrFields: { withCredentials: true },
            success: function(data) {
                if (data.success) {
                    btn.classList.toggle('active');
                    btn.innerHTML = `<i class="${!isLiked ? 'fas' : 'far'} fa-heart"></i>`;
                    if (typeof showToast === 'function') {
                        showToast(!isLiked ? "Added to Liked Songs" : "Removed from Liked Songs", !isLiked ? "success" : "info");
                    }
                }
            }
        });
    }

    function toggleLikeAlbum(albumId, btn) {
        if (!window.isLoggedIn) {
            window.location.href = 'login.php';
            return;
        }

        const isLiked = btn.classList.contains('active');
        const method = isLiked ? 'DELETE' : 'POST';

        $.ajax({
            url: `${API_BASE}/albums/${albumId}/like`,
            type: method,
            xhrFields: { withCredentials: true },
            success: function(data) {
                if (data.success) {
                    btn.classList.toggle('active');
                    btn.innerHTML = `<i class="${!isLiked ? 'fas' : 'far'} fa-heart"></i>`;
                    if (typeof showToast === 'function') {
                        showToast(!isLiked ? "Added to Liked Albums" : "Removed from Liked Albums", !isLiked ? "success" : "info");
                    }
                }
            }
        });
    }

    function loadMoreByArtist(artistId, currentAlbumId) {
        $.ajax({
            url: `${API_BASE}/artists/${artistId}/albums?exclude=${currentAlbumId}&limit=5`,
            type: 'GET', 
            xhrFields: { withCredentials: true },
            success: function(data) {
                if (data.success && data.albums) {
                    renderMoreByArtist(data.albums);
                }
            }
        });
    }

    function renderMoreByArtist(albums) {
        const container = document.getElementById('moreByContainer');
        if (!albums || albums.length === 0) {
            container.innerHTML = '<p class="text-muted small">No other albums found.</p>';
            return;
        }

        container.innerHTML = albums.map(al => {
            const img = al.cover_image 
                ? `http://localhost:5000/images/album_cover_image/${al.cover_image}` 
                : 'https://ui-avatars.com/api/?name=Music&background=random';
            const year = new Date(al.release_date || al.created_at).getFullYear();
            
            return `
                <a href="album_detail.php?id=${al.album_id}" class="more-album-card">
                    <img src="${img}" alt="">
                    <div class="more-album-info">
                        <div class="more-album-title">${al.album_title}</div>
                        <div class="more-album-year">${year}</div>
                    </div>
                </a>
            `;
        }).join('');
    }
</script>

<?php 
include 'layout-end.php';
include 'footer.php'; 
?>
