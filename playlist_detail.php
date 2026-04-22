<?php
$page_title = "Playlist - SoundSphere";
include 'header.php';
include 'check_session.php';
include 'layout-start.php';
?>

<?php include 'sidebar.php'; ?>

<link rel="stylesheet" href="css/playlist_detail.css">

<!-- Main Content -->
<div class="main-content" id="mainContent">
    <?php include 'navbar.php'; ?>

    <div class="container-fluid py-4">
        <div class="px-3 px-md-4">

            <!-- ═══ HERO ═══════════════════════════════════════════ -->
            <div class="pl-hero" id="plHero">
                <!-- blurred bg filled via JS -->
                <div class="pl-hero-bg" id="plHeroBg"></div>
                <div class="pl-hero-vignette"></div>

                <!-- cover art -->
                <div class="pl-cover-wrap">
                    <div class="pl-cover-placeholder" id="plCoverPlaceholder">
                        <i class="fas fa-music"></i>
                    </div>
                    <img id="plCoverImg" class="pl-cover" src="" alt="Playlist Cover" style="display:none;">
                </div>

                <!-- details -->
                <div class="pl-info">
                    <span class="pl-type-badge">Playlist</span>
                    <h1 class="pl-title" id="plTitle">Loading…</h1>
                    <p class="pl-description" id="plDescription"></p>

                    <!-- creator -->
                    <div class="pl-creator-chip">
                        <img src="https://ui-avatars.com/api/?name=User&background=ff7a18&color=fff&size=60" id="plCreatorAvatar" alt="Creator">
                        <span id="plCreator">—</span>
                    </div>

                    <!-- stats -->
                    <div class="pl-meta-row" id="plStats">
                        <span><i class="fas fa-music"></i><span id="statSongs">0</span> songs</span>
                        <span><i class="far fa-clock"></i><span id="statDuration">0 min</span></span>
                        <span><i class="far fa-heart"></i><span id="statLikes">0</span> likes</span>
                        <span><i class="fas fa-play-circle"></i><span id="statPlays">0</span> plays</span>
                    </div>

                    <!-- actions -->
                    <div class="pl-actions">
                        <button class="btn-pl-play" id="btnPlayAll" title="Play All">
                            <i class="fas fa-play"></i>
                        </button>
                        <button class="btn-pl-icon" id="btnLike" title="Like Playlist">
                            <i class="far fa-heart"></i>
                        </button>
                        <button class="btn-pl-icon" title="Share">
                            <i class="fas fa-share-alt"></i>
                        </button>
                        <button class="btn-pl-icon" title="More Options">
                            <i class="fas fa-ellipsis-h"></i>
                        </button>
                        <button class="btn-pl-icon" id="btnEditPlaylist" title="Edit Playlist" style="display:none; color: #ff7a18; border-color: #ff7a18;">
                            <i class="fas fa-pen"></i>
                        </button>
                        <button class="btn-pl-icon" id="btnAddSongs" title="Add Songs" style="display:none; color: #17a2b8; border-color: #17a2b8;">
                            <i class="fas fa-plus"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- ═══ CONTROLS BAR ════════════════════════════════════ -->
            <div class="pl-controls-bar">
                <div class="pl-controls-left">
                    <button class="ctrl-btn active" id="btnSortNum" title="Sort by track #">
                        <i class="fas fa-hashtag"></i>
                    </button>
                    <button class="ctrl-btn" id="btnSortTitle" title="Sort by title">
                        <i class="fas fa-font"></i>
                    </button>
                    <button class="ctrl-btn" id="btnSortArtist" title="Sort by artist">
                        <i class="fas fa-user-music"></i>
                    </button>
                </div>
                <div class="pl-controls-right">
                    <div class="pl-search-wrap">
                        <i class="fas fa-search"></i>
                        <input type="text" class="pl-search-input"
                               id="songSearch" placeholder="Search in playlist…">
                    </div>
                    <button class="ctrl-btn" id="btnShuffle" title="Shuffle">
                        <i class="fas fa-random"></i>
                    </button>
                </div>
            </div>

            <!-- ═══ SONGS TABLE ═════════════════════════════════════ -->
            <div class="songs-table-wrap">
                <table class="songs-table">
                    <thead>
                        <tr>
                            <th class="th-num">#</th>
                            <th>Title</th>
                            <th>Artist</th>
                            <th class="col-album-hide">Album</th>
                            <th>Duration</th>
                            <th class="th-actions"></th>
                        </tr>
                    </thead>
                    <tbody id="songsTableBody">
                        <!-- skeleton rows -->
                        <?php for($i=0;$i<6;$i++): ?>
                        <tr class="pl-skeleton-row">
                            <td><div class="skeleton-block" style="width:24px;margin:0 auto;"></div></td>
                            <td>
                                <div style="display:flex;align-items:center;gap:1.2rem;">
                                    <div class="skeleton-block" style="width:46px;height:46px;border-radius:10px;flex-shrink:0;"></div>
                                    <div class="skeleton-block" style="width:<?= 100+$i*20 ?>px;height:14px;"></div>
                                </div>
                            </td>
                            <td><div class="skeleton-block" style="width:80px;height:13px;"></div></td>
                            <td class="col-album-hide"><div class="skeleton-block" style="width:100px;height:13px;"></div></td>
                            <td><div class="skeleton-block" style="width:40px;height:13px;"></div></td>
                            <td></td>
                        </tr>
                        <?php endfor; ?>
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</div>

<!-- Edit Playlist Modal -->
<div class="modal-overlay" id="editPlaylistModalOverlay" style="display:none; align-items:center; justify-content:center; position: fixed; inset: 0; background: rgba(0, 0, 0, 0.8); backdrop-filter: blur(10px); z-index: 2000;">
    <div class="modal-container" style="background: rgba(30, 30, 40, 0.98); border: 1px solid rgba(255, 255, 255, 0.1); border-radius: 20px; max-width: 600px; width: 100%; max-height: 90vh; overflow-y: auto;">
        <div class="modal-header" style="display: flex; justify-content: space-between; align-items: center; padding: 2rem 2rem 1rem; border-bottom: 1px solid rgba(255, 255, 255, 0.1);">
            <h5 class="modal-title" style="font-size: 24px; font-weight: 700; color: white; margin: 0;">Edit Playlist</h5>
            <button class="btn-close-modal" id="btnCloseEditPlaylist" style="width: 40px; height: 40px; border-radius: 50%; background: rgba(255, 255, 255, 0.1); border: none; color: #aaa; cursor: pointer; display: flex; align-items: center; justify-content: center;">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="modal-body" style="padding: 2rem;">
            <form id="editPlaylistForm">
                <div class="d-flex gx-4 mb-4" style="gap: 20px;">
                    <!-- Cover Upload -->
                    <div class="playlist-cover-upload" style="width: 150px; height: 150px; flex-shrink: 0; border-radius: 12px; background: rgba(255,255,255,0.05); border: 2px dashed rgba(255,255,255,0.2); display: flex; align-items: center; justify-content: center; cursor: pointer; transition: all 0.3s ease; position: relative; overflow: hidden;">
                        <input type="file" id="editPlaylistCover" accept="image/*" style="opacity: 0; position: absolute; inset: 0; cursor: pointer; z-index: 2;">
                        <div class="text-center text-secondary" style="position: relative; z-index: 1;">
                            <i class="fas fa-camera fa-2x mb-2"></i>
                            <span class="d-block" style="font-size: 0.8rem;">Change Image</span>
                        </div>
                        <img id="editCoverPreview" style="position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; display: none; z-index: 1;">
                    </div>
                    
                    <!-- Inputs -->
                    <div class="flex-grow-1">
                        <div class="mb-3">
                            <input type="text" class="form-control" id="editPlaylistName" placeholder="Playlist Name" required style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); color: white; border-radius: 10px; padding: 12px; width: 100%;">
                        </div>
                        <div class="mb-3">
                            <textarea class="form-control" id="editPlaylistDescription" rows="3" placeholder="Add an optional description" style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); color: white; border-radius: 10px; padding: 12px; resize: none; width: 100%;"></textarea>
                        </div>
                    </div>
                </div>
                
                <!-- Privacy Toggle -->
                <div class="d-flex align-items-center justify-content-between p-3 mb-4" style="background: rgba(255,255,255,0.05); border-radius: 10px; border: 1px solid rgba(255,255,255,0.05);">
                    <div>
                        <div class="text-white fw-semibold mb-1">Public Playlist</div>
                        <div class="text-secondary" style="font-size: 0.85rem;">Let everyone discover and listen to your playlist</div>
                    </div>
                    <div class="form-check form-switch" style="font-size: 1.5rem; margin: 0;">
                        <input class="form-check-input" type="checkbox" role="switch" id="editPlaylistPrivacy" style="cursor: pointer; background-color: rgba(255,255,255,0.2); border-color: transparent;">
                    </div>
                </div>
                
                <!-- Submit -->
                <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 1rem;">
                    <button type="button" class="btn btn-danger" id="btnDeletePlaylist" style="background: transparent; color: #ff4444; border: 1px solid #ff4444; padding: 8px 16px; border-radius: 8px;">Delete Playlist</button>
                    <div>
                        <button type="button" class="btn btn-link text-secondary text-decoration-none me-3" id="btnCancelEditPlaylist">Cancel</button>
                        <button type="submit" class="btn btn-primary px-4 py-2" style="background: linear-gradient(135deg, #8B5CF6, #ff7a18); border: none; border-radius: 50px; font-weight: 600; color: white;">Save Changes</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Add Songs Modal -->
<div class="modal-overlay" id="addSongsModalOverlay" style="display:none; align-items:center; justify-content:center; position: fixed; inset: 0; background: rgba(0, 0, 0, 0.8); backdrop-filter: blur(10px); z-index: 2000;">
    <div class="modal-container" style="background: rgba(30, 30, 40, 0.98); border: 1px solid rgba(255, 255, 255, 0.1); border-radius: 20px; max-width: 600px; width: 100%; max-height: 90vh; display: flex; flex-direction: column;">
        <div class="modal-header" style="display: flex; justify-content: space-between; align-items: center; padding: 2rem 2rem 1rem; border-bottom: 1px solid rgba(255, 255, 255, 0.1);">
            <h5 class="modal-title" style="font-size: 24px; font-weight: 700; color: white; margin: 0;">Add Songs to Playlist</h5>
            <button class="btn-close-modal" id="btnCloseAddSongs" style="width: 40px; height: 40px; border-radius: 50%; background: rgba(255, 255, 255, 0.1); border: none; color: #aaa; cursor: pointer; display: flex; align-items: center; justify-content: center;">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="modal-body" style="padding: 1.5rem; overflow-y: auto; flex-grow: 1;">
            <div class="pl-search-wrap mb-3" style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); border-radius: 10px; padding: 10px 15px; display: flex; align-items: center; gap: 10px;">
                <i class="fas fa-search text-secondary"></i>
                <input type="text" id="addSongsSearch" placeholder="Search for songs..." style="background: transparent; border: none; color: white; width: 100%; outline: none;">
            </div>
            <div id="addSongsListContainer" style="display: flex; flex-direction: column; gap: 10px;">
                <!-- Output generated exactly like ATP list item but with add button -->
                <div class="w-100 text-center py-4">
                    <div class="spinner-border text-primary" role="status"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* Add Songs List Item */
.add-song-item {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 10px 15px;
    border-radius: 10px;
    background: rgba(255,255,255,0.03);
    border: 1px solid rgba(255,255,255,0.05);
    transition: all 0.2s ease;
}
.add-song-item:hover {
    background: rgba(255,122,24,0.1);
    border-color: rgba(255,122,24,0.3);
}
.add-song-cover {
    width: 46px;
    height: 46px;
    border-radius: 8px;
    background: #1a1a2e;
    overflow: hidden;
    flex-shrink: 0;
}
.add-song-cover img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}
.add-song-info {
    flex: 1;
    min-width: 0;
}
</style>

<!-- Sticky Music Player -->
<?php include_once 'musicplayer.php'; ?>

<script>
/* ── Config ──────────────────────────────────────────────── */
const PL_API = 'http://localhost:5000/api';
const urlParams = new URLSearchParams(window.location.search);
const playlistId = urlParams.get('id');

if (!playlistId) window.location.href = 'playlist.php';

let playlistSongs   = [];
let filteredSongs   = [];
let currentSortMode = 'number';
let currentPlayingId = null;
let currentPlaylistData = null;

/* ── Boot ─────────────────────────────────────────────────── */
function initPlaylistDetail() {
    loadPlaylistDetails();
    bindControls();

    // Sync with global player
    const audio = document.getElementById('audio');
    if (audio) {
        const updatePlaylistSync = () => {
            if (window.currentPlayingSongId && window.currentPlayingSongId != currentPlayingId) {
                currentPlayingId = parseInt(window.currentPlayingSongId);
                renderSongs(filteredSongs);
            }
        };
        audio.addEventListener('play', updatePlaylistSync);
        // Initial sync
        setTimeout(updatePlaylistSync, 500);
    }

    // Listen for song like toggles from the player
    window.addEventListener('songLikeToggled', (e) => {
        const { songId, isLiked } = e.detail;
        const row = document.querySelector(`.song-row[data-song-id="${songId}"]`);
        if (row) {
            const likeBtn = row.querySelector('.btn-song-like');
            if (likeBtn) {
                likeBtn.classList.toggle('active', isLiked);
                likeBtn.innerHTML = isLiked ? '<i class="fas fa-heart"></i>' : '<i class="far fa-heart"></i>';
            }
        }
    });
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initPlaylistDetail);
} else {
    initPlaylistDetail();
}

/* ── Formatters ───────────────────────────────────────────── */
function fmtTime(sec) {
    if (!sec) return '0:00';
    const m = Math.floor(sec / 60);
    const s = sec % 60;
    return `${m}:${String(s).padStart(2,'0')}`;
}
function fmtCount(n) {
    if (!n) return '0';
    if (n >= 1000000) return (n/1e6).toFixed(1)+'M';
    if (n >= 1000)    return (n/1e3).toFixed(1)+'K';
    return n.toString();
}
function fmtDur(totalSec) {
    if (!totalSec) return '0 min';
    const h = Math.floor(totalSec / 3600);
    const m = Math.floor((totalSec % 3600) / 60);
    return h > 0 ? `${h} hr ${m} min` : `${m} min`;
}

/* ── Load playlist from API ───────────────────────────────── */
async function loadPlaylistDetails() {
    try {
        const res  = await fetch(`${PL_API}/playlists/${playlistId}`, {
            credentials: 'include'
        });
        
        // Safety check for non-JSON response
        const contentType = res.headers.get("content-type");
        if (!contentType || contentType.indexOf("application/json") === -1) {
            throw new Error("Expected JSON from server but received " + (contentType || "unknown content type"));
        }
        
        const data = await res.json();

        if (data.success && data.playlist) {
            currentPlaylistData = data.playlist;
            playlistSongs  = data.songs || [];
            filteredSongs  = [...playlistSongs];
            renderHero(data);
            renderSongs(filteredSongs);
        } else {
            showError('Playlist not found.');
        }
    } catch (err) {
        console.error('Load error:', err);
        showError('Could not connect to the server.');
    }
}

/* ── Render Hero ──────────────────────────────────────────── */
function renderHero(data) {
    const pl = data.playlist;

    // title + description
    document.getElementById('plTitle').textContent  = pl.playlist_name  || 'Untitled';
    document.getElementById('plDescription').textContent = pl.description || '';

    // creator
    document.getElementById('plCreator').textContent = pl.creator_name || 'SoundSphere';
    document.getElementById('plCreatorAvatar').src =
        `https://ui-avatars.com/api/?name=${encodeURIComponent(pl.creator_name||'S')}&background=ff7a18&color=fff&size=60`;

    // stats
    document.getElementById('statSongs').textContent    = fmtCount(data.totalSongs   || playlistSongs.length);
    document.getElementById('statDuration').textContent = fmtDur(data.totalDuration);
    document.getElementById('statLikes').textContent    = fmtCount(data.totalLikes);
    document.getElementById('statPlays').textContent    = fmtCount(data.totalPlays);

    // cover
    const coverUrl = pl.cover_image
        ? `http://localhost:5000/${pl.cover_image}`
        : null;

    if (coverUrl) {
        const img = document.getElementById('plCoverImg');
        img.src = coverUrl;
        img.style.display = 'block';
        document.getElementById('plCoverPlaceholder').style.display = 'none';
        document.getElementById('plHeroBg').style.backgroundImage = `url('${coverUrl}')`;
    } else {
        // use accent gradient as bg
        document.getElementById('plHeroBg').style.background =
            'linear-gradient(135deg,#8f4bff,#ff7a18)';
    }

    // page title
    document.title = `${pl.playlist_name} – SoundSphere`;

    // like state
    if (data.isLiked) {
        document.getElementById('btnLike').classList.add('liked');
        document.getElementById('btnLike').innerHTML = '<i class="fas fa-heart"></i>';
    }

    // owner logic
    const userId = window.userData ? (window.userData.id || window.userData.user_id) : null;
    const isOwner = window.isLoggedIn && userId && (userId == pl.user_id);
    if (isOwner) {
        document.getElementById('btnEditPlaylist').style.display = 'inline-flex';
        document.getElementById('btnAddSongs').style.display = 'inline-flex';
    }

    // play all
    document.getElementById('btnPlayAll').onclick = () => {
        if (playlistSongs.length > 0) {
            window.setQueue(playlistSongs, 0, playlistId);
        }
    };
}

/* ── Render Songs ─────────────────────────────────────────── */
function renderSongs(songs) {
    const tbody = document.getElementById('songsTableBody');

    if (!songs || songs.length === 0) {
        tbody.innerHTML = `
            <tr><td colspan="6">
                <div class="pl-empty">
                    <i class="fas fa-music"></i>
                    <p>No songs in this playlist yet.</p>
                </div>
            </td></tr>`;
        return;
    }

    tbody.innerHTML = songs.map((song, i) => {
        const cover = song.cover_image
            ? `http://localhost:5000/images/song_covers/${song.cover_image}`
            : `https://ui-avatars.com/api/?name=${encodeURIComponent(song.song_title||'S')}&background=1a1a2e&color=ff7a18&size=80`;

        const isPlaying = song.song_id === currentPlayingId;

        const userId = window.userData ? (window.userData.id || window.userData.user_id) : null;
        const isOwner = window.isLoggedIn && userId && (userId == currentPlaylistData?.user_id);

        return `
        <tr class="song-row${isPlaying ? ' playing' : ''}" data-song-id="${song.song_id}"
            onclick="handleRowClick(${song.song_id}, ${i})">
            <td class="td-num">
                <span class="song-num">${i + 1}</span>
                <span class="song-play-icon">
                    ${isPlaying ? '<i class="fas fa-volume-up"></i>' : '<i class="fas fa-play"></i>'}
                </span>
            </td>
            <td>
                <div class="song-title-cell">
                    <img src="${cover}"
                         class="song-cover-sm"
                         alt="Cover"
                         onerror="this.src='https://ui-avatars.com/api/?name=Music&background=1a1a2e&color=ff7a18&size=80'">
                    <div class="song-text">
                        <span class="song-name">${escHtml(song.song_title)}</span>
                        <span class="song-album-tag">${escHtml(song.album_name || '')}</span>
                    </div>
                </div>
            </td>
            <td class="td-artist">${escHtml(song.artist_name || 'Unknown')}</td>
            <td class="td-time col-album-hide">${escHtml(song.album_name || '—')}</td>
            <td class="td-time">${fmtTime(song.duration)}</td>
            <td class="td-actions">
                <div class="song-actions-wrap">
                    <span class="like-count">${fmtCount(song.total_likes)}</span>
                    <button class="action-sm btn-song-like${song.isLiked ? ' active' : ''}" 
                            title="Like" 
                            onclick="event.stopPropagation(); toggleSongLike(${song.song_id}, this)">
                        <i class="${song.isLiked ? 'fas' : 'far'} fa-heart"></i>
                    </button>
                    <button class="action-sm" title="Add to Queue" onclick="event.stopPropagation();">
                        <i class="fas fa-list-ul"></i>
                    </button>
                    ${isOwner ? `
                    <button class="action-sm text-danger" title="Remove from Playlist" onclick="event.stopPropagation(); removeSongFromPlaylist(${song.song_id})">
                        <i class="fas fa-trash"></i>
                    </button>` : ''}
                    <button class="action-sm" title="More" onclick="event.stopPropagation();">
                        <i class="fas fa-ellipsis-h"></i>
                    </button>
                </div>
            </td>
        </tr>`;
    }).join('');
}

/* ── Row click ────────────────────────────────────────────── */
function handleRowClick(songId, index) {
    currentPlayingId = songId;
    renderSongs(filteredSongs);
    if (typeof window.setQueue === 'function') {
        window.setQueue(filteredSongs, index, playlistId);
    } else if (typeof playSong === 'function') {
        playSong(songId);
    }
}

/* ── Controls binding ─────────────────────────────────────── */
function bindControls() {
    // search
    document.getElementById('songSearch').addEventListener('input', function() {
        const q = this.value.toLowerCase();
        filteredSongs = playlistSongs.filter(s =>
            (s.song_title  && s.song_title.toLowerCase().includes(q))  ||
            (s.artist_name && s.artist_name.toLowerCase().includes(q)) ||
            (s.album_name  && s.album_name.toLowerCase().includes(q))
        );
        renderSongs(filteredSongs);
    });

    // sort #
    document.getElementById('btnSortNum').addEventListener('click', function() {
        setActiveCtrl(this);
        filteredSongs = [...filteredSongs].sort((a,b) => a.song_id - b.song_id);
        renderSongs(filteredSongs);
    });

    // sort title
    document.getElementById('btnSortTitle').addEventListener('click', function() {
        setActiveCtrl(this);
        filteredSongs = [...filteredSongs].sort((a,b) =>
            (a.song_title||'').localeCompare(b.song_title||''));
        renderSongs(filteredSongs);
    });

    // sort artist
    document.getElementById('btnSortArtist').addEventListener('click', function() {
        setActiveCtrl(this);
        filteredSongs = [...filteredSongs].sort((a,b) =>
            (a.artist_name||'').localeCompare(b.artist_name||''));
        renderSongs(filteredSongs);
    });

    // shuffle
    document.getElementById('btnShuffle').addEventListener('click', function() {
        this.classList.toggle('active');
        filteredSongs = [...filteredSongs].sort(() => Math.random() - .5);
        renderSongs(filteredSongs);
    });

    // like playlist
    document.getElementById('btnLike').addEventListener('click', function() {
        if (!window.isLoggedIn) {
            if (typeof toast !== 'undefined') toast.error('Please log in to like playlists');
            else alert('Please log in to like playlists');
            return;
        }

        const btn = this;
        const isLiked = btn.classList.contains('liked');
        const method = isLiked ? 'DELETE' : 'POST';
        
        btn.disabled = true;

        $.ajax({
            url: `${PL_API}/playlists/${playlistId}/like`,
            type: method,
            xhrFields: { withCredentials: true },
            headers: window.authToken ? { 'Authorization': 'Bearer ' + window.authToken } : {},
            success: function(response) {
                if (response.success) {
                    btn.classList.toggle('liked');
                    btn.innerHTML = btn.classList.contains('liked')
                        ? '<i class="fas fa-heart"></i>'
                        : '<i class="far fa-heart"></i>';
                    
                    // Update statLikes UI locally
                    const likesEl = document.getElementById('statLikes');
                    let currentLikes = parseInt(likesEl.textContent.replace(/K|M/g, '')) || 0;
                    likesEl.textContent = fmtCount(isLiked ? currentLikes - 1 : currentLikes + 1);
                    
                    if (typeof toast !== 'undefined') toast.success(isLiked ? 'Removed from library' : 'Added to library');
                }
            },
            error: function(xhr) {
                const msg = xhr.responseJSON ? xhr.responseJSON.message : 'Error';
                if (typeof toast !== 'undefined') toast.error(msg);
            },
            complete: function() {
                btn.disabled = false;
            }
        });
    });

    // Edit Playlist logic
    const editModalOverlay = document.getElementById('editPlaylistModalOverlay');
    document.getElementById('btnEditPlaylist').addEventListener('click', () => {
        if (!currentPlaylistData) return;
        document.getElementById('editPlaylistName').value = currentPlaylistData.playlist_name || '';
        document.getElementById('editPlaylistDescription').value = currentPlaylistData.description || '';
        document.getElementById('editPlaylistPrivacy').checked = currentPlaylistData.visibility === 'public';
        
        if (currentPlaylistData.cover_image) {
            document.getElementById('editCoverPreview').src = `http://localhost:5000/images/playlist_cover_image/${currentPlaylistData.cover_image}`;
            document.getElementById('editCoverPreview').style.display = 'block';
        } else {
            document.getElementById('editCoverPreview').style.display = 'none';
            document.getElementById('editCoverPreview').src = '';
        }
        
        editModalOverlay.style.display = 'flex';
    });

    document.getElementById('btnCloseEditPlaylist').addEventListener('click', () => editModalOverlay.style.display = 'none');
    document.getElementById('btnCancelEditPlaylist').addEventListener('click', () => editModalOverlay.style.display = 'none');

    document.getElementById('editPlaylistCover').addEventListener('change', function(e) {
        if(e.target.files && e.target.files[0]) {
            const reader = new FileReader();
            reader.onload = function(evt) {
                document.getElementById('editCoverPreview').src = evt.target.result;
                document.getElementById('editCoverPreview').style.display = 'block';
            }
            reader.readAsDataURL(e.target.files[0]);
        }
    });

    document.getElementById('editPlaylistForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const btn = this.querySelector('button[type="submit"]');
        const originalText = btn.innerHTML;
        btn.innerHTML = 'Saving...';
        btn.disabled = true;

        const formData = new FormData();
        formData.append('playlist_name', document.getElementById('editPlaylistName').value);
        formData.append('description', document.getElementById('editPlaylistDescription').value);
        formData.append('visibility', document.getElementById('editPlaylistPrivacy').checked ? 'public' : 'private');
        
        const coverInput = document.getElementById('editPlaylistCover');
        if (coverInput.files && coverInput.files[0]) {
            formData.append('playlistImage', coverInput.files[0]);
        }

        $.ajax({
            url: PL_API + '/playlists/' + playlistId,
            type: 'PUT',
            data: formData,
            processData: false,
            contentType: false,
            xhrFields: { withCredentials: true },
            headers: window.authToken ? { 'Authorization': 'Bearer ' + window.authToken } : {},
            success: function(response) {
                if (response.success) {
                    if (typeof toast !== 'undefined') toast.success('Playlist updated!');
                    editModalOverlay.style.display = 'none';
                    loadPlaylistDetails(); // reload
                } else {
                    alert('Update failed: ' + response.message);
                }
            },
            error: function() {
                alert('An error occurred during update.');
            },
            complete: function() {
                btn.innerHTML = originalText;
                btn.disabled = false;
            }
        });
    });

    document.getElementById('btnDeletePlaylist').addEventListener('click', () => {
        if (!confirm('Are you sure you want to delete this playlist? This action cannot be undone.')) return;
        
        const btn = document.getElementById('btnDeletePlaylist');
        btn.disabled = true;
        btn.innerText = 'Deleting...';

        $.ajax({
            url: PL_API + '/playlists/' + playlistId,
            type: 'DELETE',
            xhrFields: { withCredentials: true },
            headers: window.authToken ? { 'Authorization': 'Bearer ' + window.authToken } : {},
            success: function(response) {
                if (response.success) {
                    if (typeof toast !== 'undefined') toast.success('Playlist deleted!');
                    window.location.href = 'playlist.php';
                } else {
                    alert('Deletion failed');
                    btn.disabled = false;
                    btn.innerText = 'Delete Playlist';
                }
            },
            error: function() {
                alert('An error occurred during deletion.');
                btn.disabled = false;
                btn.innerText = 'Delete Playlist';
            }
        });
    });
}

window.removeSongFromPlaylist = function(songId) {
    if (!confirm('Remove this song from the playlist?')) return;
    $.ajax({
        url: `${PL_API}/playlists/${playlistId}/songs/${songId}`,
        type: 'DELETE',
        xhrFields: { withCredentials: true },
        headers: window.authToken ? { 'Authorization': 'Bearer ' + window.authToken } : {},
        success: function(response) {
            if (response.success) {
                if (typeof toast !== 'undefined') toast.success('Song removed');
                loadPlaylistDetails(); // reload current state
            }
        },
        error: function() {
            if (typeof toast !== 'undefined') toast.error('Failed to remove song');
        }
    });
};

window.toggleSongLike = function(songId, btn) {
    if (!window.isLoggedIn) {
        if (typeof toast !== 'undefined') toast.error('Please login to like music.');
        return;
    }

    const isLiked = btn.classList.contains('active');
    const type = isLiked ? 'DELETE' : 'POST';
    const url = `http://localhost:5000/api/songs/${songId}/like`;

    $.ajax({
        url: url,
        type: type,
        xhrFields: { withCredentials: true },
        success: function(response) {
            if (response.success) {
                btn.classList.toggle('active');
                btn.innerHTML = isLiked ? '<i class="far fa-heart"></i>' : '<i class="fas fa-heart"></i>';
                
                // If this is the currently playing song, update the player's like button too
                if (window.currentPlayingSongId == songId) {
                    const playerLikeBtn = document.getElementById('btnLike'); // song like btn in player
                    if (playerLikeBtn) {
                        playerLikeBtn.classList.toggle('active', !isLiked);
                        playerLikeBtn.innerHTML = !isLiked ? '<i class="fas fa-heart"></i>' : '<i class="far fa-heart"></i>';
                    }
                }
                
                if (typeof toast !== 'undefined') {
                    toast.success(isLiked ? "Removed from Liked Songs" : "Added to Liked Songs");
                }
            }
        }
    });
};

/* ── Add Songs Modal ──────────────────────────────────────── */
let allAvailableSongs = [];

const addSongsModalOverlay = document.getElementById('addSongsModalOverlay');
const addSongsListContainer = document.getElementById('addSongsListContainer');

document.getElementById('btnAddSongs').addEventListener('click', () => {
    addSongsModalOverlay.style.display = 'flex';
    
    // Fetch all songs
    $.ajax({
        url: PL_API + '/songs',
        type: 'GET',
        success: function(res) {
            if (res.success) {
                allAvailableSongs = res.songs;
                renderAddSongsList(allAvailableSongs);
            }
        }
    });
});

document.getElementById('btnCloseAddSongs').addEventListener('click', () => {
    addSongsModalOverlay.style.display = 'none';
});

document.getElementById('addSongsSearch').addEventListener('input', function(e) {
    const term = e.target.value.toLowerCase();
    const filtered = allAvailableSongs.filter(s => 
        (s.song_title && s.song_title.toLowerCase().includes(term)) ||
        (s.artist_name && s.artist_name.toLowerCase().includes(term))
    );
    renderAddSongsList(filtered);
});

function renderAddSongsList(songsList) {
    if (!songsList || songsList.length === 0) {
        addSongsListContainer.innerHTML = '<p class="text-secondary text-center py-4">No songs found.</p>';
        return;
    }
    
    let html = '';
    songsList.forEach(song => {
        const cover = song.cover_image
            ? `http://localhost:5000/images/song_covers/${song.cover_image.trim()}`
            : `https://ui-avatars.com/api/?name=${encodeURIComponent(song.song_title||'S')}&background=1a1a2e&color=ff7a18&size=80`;
            
        // Check if already in playlist
        const inPlaylist = playlistSongs.some(ps => ps.song_id === song.song_id);
        const btnHtml = inPlaylist 
            ? `<button class="btn btn-sm btn-secondary rounded-pill pe-none" disabled><i class="fas fa-check"></i> Added</button>`
            : `<button class="btn btn-sm btn-outline-info rounded-pill add-btn-specific" data-song-id="${song.song_id}"><i class="fas fa-plus"></i> Add</button>`;

        html += `
            <div class="add-song-item">
                <div class="add-song-cover"><img src="${cover}" alt="cover"></div>
                <div class="add-song-info">
                    <div style="font-size: 14px; font-weight: 600; color: white;">${escHtml(song.song_title)}</div>
                    <div style="font-size: 12px; color: #888;">${escHtml(song.artist_name || 'Unknown')}</div>
                </div>
                <div>${btnHtml}</div>
            </div>
        `;
    });
    addSongsListContainer.innerHTML = html;
    
    // Bind Add buttons
    document.querySelectorAll('.add-btn-specific').forEach(btn => {
        btn.addEventListener('click', function() {
            const sid = this.getAttribute('data-song-id');
            const originalText = this.innerHTML;
            this.innerHTML = '<div class="spinner-border spinner-border-sm" role="status"></div>';
            this.disabled = true;
            
            $.ajax({
                url: PL_API + '/playlists/' + playlistId + '/songs',
                type: 'POST',
                contentType: 'application/json',
                xhrFields: { withCredentials: true },
                headers: window.authToken ? { 'Authorization': 'Bearer ' + window.authToken } : {},
                data: JSON.stringify({ song_id: sid }),
                success: (response) => {
                    if (response.success) {
                        this.className = 'btn btn-sm btn-secondary rounded-pill pe-none';
                        this.innerHTML = '<i class="fas fa-check"></i> Added';
                        loadPlaylistDetails(); // background refresh
                    } else {
                        this.innerHTML = originalText;
                        this.disabled = false;
                        if (typeof toast !== 'undefined') toast.error(response.message || 'Failed to add song');
                    }
                },
                error: (xhr) => {
                    this.innerHTML = originalText;
                    this.disabled = false;
                    const err = xhr.responseJSON ? xhr.responseJSON.message : 'Error';
                    if (typeof toast !== 'undefined') toast.error(err);
                }
            });
        });
    });
}

function setActiveCtrl(el) {
    document.querySelectorAll('.ctrl-btn').forEach(b => b.classList.remove('active'));
    el.classList.add('active');
}

/* ── Error state ──────────────────────────────────────────── */
function showError(msg = 'Failed to load playlist.') {
    document.getElementById('plTitle').textContent = 'Oops!';
    document.getElementById('songsTableBody').innerHTML = `
        <tr><td colspan="6">
            <div class="pl-empty">
                <i class="fas fa-exclamation-circle"></i>
                <p>${msg}</p>
            </div>
        </td></tr>`;
}

/* ── Escape HTML ──────────────────────────────────────────── */
function escHtml(str) {
    if (!str) return '';
    return String(str)
        .replace(/&/g,'&amp;').replace(/</g,'&lt;')
        .replace(/>/g,'&gt;').replace(/"/g,'&quot;');
}
</script>

<?php
include 'layout-end.php';
include 'footer.php';
?>
