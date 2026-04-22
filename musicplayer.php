<style>
    /* Sticky Music Player */
    .music-player-bottom {
        position: fixed;
        bottom: 0;
        left: 0;
        right: 0;
        background: rgba(20, 20, 26, 0.95);
        backdrop-filter: blur(30px);
        border-top: 1px solid rgba(255, 255, 255, 0.1);
        z-index: 1000;
        transform: translateY(100%);
        transition: transform 0.3s ease;
    }

    .music-player-bottom.active {
        transform: translateY(0);
    }

    .player-content {
        display: grid;
        grid-template-columns: 1fr 2fr 1fr;
        align-items: center;
        gap: 2rem;
        padding: 1rem 2rem;
        max-width: 1920px;
        margin: 0 auto;
    }


    .player-song-info {
        display: flex;
        align-items: center;
        gap: 1rem;
        min-width: 0;
    }

    .player-thumbnail {
        width: 56px;
        height: 56px;
        border-radius: 8px;
        overflow: hidden;
        flex-shrink: 0;
    }

    .player-thumbnail img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .player-details {
        flex: 1;
        min-width: 0;
    }

    .player-song-name {
        font-size: 14px;
        font-weight: 600;
        color: white;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        margin-bottom: 0.25rem;
    }

    .player-artist-name {
        font-size: 12px;
        color: #888;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .btn-player-like {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        background: transparent;
        border: none;
        color: #888;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.3s ease;
        flex-shrink: 0;
    }

    .btn-player-like:hover {
        color: #ff7a18;
        transform: scale(1.1);
    }

    .btn-player-like.active {
        color: #ff7a18;
    }

    .btn-player-like.active i {
        font-weight: 900;
    }

    /* Player Controls Center */
    .player-controls-center {
        display: flex;
        flex-direction: column;
        gap: 0.75rem;
    }

    .player-buttons {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 1rem;
    }

    .btn-player-control {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        background: transparent;
        border: none;
        color: #aaa;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.3s ease;
        font-size: 14px;
    }

    .btn-player-control:hover {
        color: white;
        transform: scale(1.1);
    }

    .btn-player-control.active {
        color: #ff7a18;
    }

    .btn-player-play {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: white;
        border: none;
        color: #14141a;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.3s ease;
        font-size: 16px;
    }

    .btn-player-play:hover {
        transform: scale(1.1);
        box-shadow: 0 4px 12px rgba(255, 255, 255, 0.3);
    }

    /* Timeline */
    .player-timeline-container {
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .player-time {
        font-size: 11px;
        color: #888;
        min-width: 40px;
        text-align: center;
    }

    .player-timeline {
        flex: 1;
        height: 4px;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 2px;
        position: relative;
        cursor: pointer;
    }

    .player-timeline-progress {
        height: 100%;
        background: linear-gradient(90deg, #ff7a18, #ffb347);
        border-radius: 2px;
        position: relative;
        transition: width 0.1s linear;
    }

    .player-timeline-dot {
        position: absolute;
        right: -6px;
        top: 50%;
        transform: translateY(-50%);
        width: 12px;
        height: 12px;
        background: white;
        border-radius: 50%;
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    .player-timeline:hover .player-timeline-dot {
        opacity: 1;
    }

    /* Right Controls */
    .player-right-controls {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        gap: 0.75rem;
    }

    .btn-player-extra {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        background: transparent;
        border: none;
        color: #aaa;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.3s ease;
        font-size: 14px;
    }

    .btn-player-extra:hover {
        color: white;
    }

    /* Volume Container */
    .volume-container {
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .volume-slider-container {
        width: 0;
        overflow: hidden;
        transition: width 0.3s ease;
    }

    .volume-container:hover .volume-slider-container {
        width: 100px;
    }

    .volume-slider {
        width: 100px;
        height: 4px;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 2px;
        position: relative;
        cursor: pointer;
    }

    .volume-slider-fill {
        height: 100%;
        background: linear-gradient(90deg, #ff7a18, #ffb347);
        border-radius: 2px;
        transition: width 0.1s ease;
    }

    .volume-slider-dot {
        position: absolute;
        top: 50%;
        transform: translate(-50%, -50%);
        width: 12px;
        height: 12px;
        background: white;
        border-radius: 50%;
        transition: left 0.1s ease;
    }

    @media (max-width: 992px) {
        .player-content {
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
            padding: 0.75rem 1.5rem;
        }
        .player-right-controls {
            display: none; /* Hide volume/extra on tablets to focus on play */
        }
    }

    @media (max-width: 768px) {
        .player-content {
            grid-template-columns: auto 1fr;
            padding: 0.5rem 1rem;
        }
        
        .player-thumbnail {
            width: 48px;
            height: 48px;
        }

        .player-controls-center {
            align-items: flex-end;
            gap: 0.25rem;
        }

        .player-buttons {
            gap: 0.5rem;
        }

        /* Hide non-essential buttons on mobile */
        #btnShuffle, #btnRepeat {
            display: none !important;
        }

        .player-timeline-container {
            display: none; /* Hide timeline on very small player, or we can keep it slim */
        }

        .btn-player-play {
            width: 36px;
            height: 36px;
            font-size: 14px;
        }
    }

    @media (max-width: 480px) {
        .player-song-name { font-size: 13px; }
        .player-artist-name { font-size: 11px; }
    }

    /* ===== Recommendations Panel ===== */
    .recommendations-panel {
        position: fixed;
        bottom: 90px;
        left: 0;
        right: 0;
        background: rgba(15, 15, 20, 0.96);
        backdrop-filter: blur(40px);
        -webkit-backdrop-filter: blur(40px);
        border-top: 1px solid rgba(255, 138, 76, 0.15);
        z-index: 999;
        transform: translateY(calc(100% + 90px));
        transition: transform 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        padding: 0;
        max-height: 280px;
        box-shadow: 0 -8px 32px rgba(0, 0, 0, 0.5);
    }

    .recommendations-panel.open {
        transform: translateY(0);
    }

    .recommendations-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 14px 24px 8px 24px;
    }

    .recommendations-header h3 {
        font-size: 15px;
        font-weight: 700;
        color: #fff;
        display: flex;
        align-items: center;
        gap: 8px;
        letter-spacing: -0.01em;
    }

    .recommendations-header h3 i {
        color: #ff7a18;
        font-size: 16px;
    }

    .recommendations-close {
        background: transparent;
        border: none;
        color: #888;
        font-size: 18px;
        cursor: pointer;
        padding: 4px;
        transition: color 0.2s ease, transform 0.2s ease;
    }

    .recommendations-close:hover {
        color: #ff7a18;
        transform: scale(1.15);
    }

    .recommendations-scroll {
        display: flex;
        gap: 14px;
        overflow-x: auto;
        padding: 8px 24px 18px 24px;
        scroll-behavior: smooth;
        scrollbar-width: thin;
        scrollbar-color: rgba(255, 138, 76, 0.3) transparent;
    }

    .recommendations-scroll::-webkit-scrollbar {
        height: 4px;
    }

    .recommendations-scroll::-webkit-scrollbar-track {
        background: transparent;
    }

    .recommendations-scroll::-webkit-scrollbar-thumb {
        background: rgba(255, 138, 76, 0.3);
        border-radius: 2px;
    }

    .rec-card {
        flex-shrink: 0;
        width: 140px;
        cursor: pointer;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
    }

    .rec-card:hover {
        transform: translateY(-4px) scale(1.03);
    }

    .rec-card-cover {
        width: 140px;
        height: 140px;
        border-radius: 10px;
        overflow: hidden;
        position: relative;
        box-shadow: 0 4px 16px rgba(0, 0, 0, 0.4);
    }

    .rec-card-cover img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.4s ease;
    }

    .rec-card:hover .rec-card-cover img {
        transform: scale(1.1);
    }

    .rec-card-play {
        position: absolute;
        bottom: 8px;
        right: 8px;
        width: 32px;
        height: 32px;
        border-radius: 50%;
        background: linear-gradient(135deg, #ff7a18, #ffb347);
        border: none;
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 12px;
        box-shadow: 0 4px 12px rgba(255, 122, 24, 0.5);
        opacity: 0;
        transform: translateY(6px);
        transition: all 0.3s ease;
        cursor: pointer;
    }

    .rec-card:hover .rec-card-play {
        opacity: 1;
        transform: translateY(0);
    }

    .rec-card-info {
        padding: 8px 2px 0 2px;
    }

    .rec-card-title {
        font-size: 13px;
        font-weight: 600;
        color: #fff;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        margin-bottom: 2px;
    }

    .rec-card-artist {
        font-size: 11px;
        color: #888;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .rec-empty {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 100%;
        padding: 24px;
        color: #666;
        font-size: 13px;
    }

    .rec-loading {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 100%;
        padding: 24px;
        color: #888;
        font-size: 13px;
        gap: 8px;
    }

    .rec-loading i {
        animation: spin 1s linear infinite;
    }

    @keyframes spin {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }

    .btn-player-extra.rec-active {
        color: #ff7a18;
    }

    @media (max-width: 768px) {
        .recommendations-panel {
            bottom: 70px;
            max-height: 240px;
        }

        .rec-card {
            width: 120px;
        }

        .rec-card-cover {
            width: 120px;
            height: 120px;
        }
    }
</style>

<style>
    /* ===== Fullscreen Lyrics Overlay ===== */
    .lyrics-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: #000;
        z-index: 2000;
        display: none;
        flex-direction: column;
        color: white;
        overflow: hidden;
    }

    .lyrics-overlay.active {
        display: flex;
    }

    .lyrics-overlay-bg {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-size: cover;
        background-position: center;
        filter: blur(60px) brightness(0.4);
        opacity: 0.6;
        z-index: 0;
        transform: scale(1.1);
    }

    .lyrics-overlay-content {
        position: relative;
        z-index: 1;
        display: grid;
        grid-template-columns: 1fr 1fr;
        height: 100%;
        padding: 60px;
        gap: 60px;
        align-items: center;
    }

    .lyrics-left {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
    }

    .lyrics-poster {
        width: 400px;
        height: 400px;
        border-radius: 20px;
        box-shadow: 0 20px 60px rgba(0,0,0,0.8);
        object-fit: cover;
        margin-bottom: 30px;
        transition: transform 0.5s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .lyrics-poster.playing {
        transform: scale(1.02);
    }

    .lyrics-song-title {
        font-size: 42px;
        font-weight: 800;
        margin-bottom: 10px;
    }

    .lyrics-artist-name {
        font-size: 24px;
        color: rgba(255,255,255,0.7);
        font-weight: 500;
    }

    .lyrics-right {
        height: 80vh;
        overflow-y: auto;
        padding-right: 20px;
        mask-image: linear-gradient(to bottom, transparent 0%, black 15%, black 85%, transparent 100%);
        -webkit-mask-image: linear-gradient(to bottom, transparent 0%, black 15%, black 85%, transparent 100%);
        display: flex;
        flex-direction: column;
        /* Remove justify-content: center to avoid scrolling issues with many lines */
        padding-top: 40vh; /* Add padding to allow the first lines to be centered */
        padding-bottom: 40vh; /* Add padding to allow the last lines to be centered */
    }

    /* Hide scrollbar but keep functionality */
    .lyrics-right::-webkit-scrollbar {
        width: 0px;
    }

    .fullscreen-lyric-line {
        font-size: 42px;
        font-weight: 800;
        color: rgba(255, 255, 255, 0.2);
        margin-bottom: 30px;
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        cursor: pointer;
        line-height: 1.2;
        margin-left: 20px;
    }

    .fullscreen-lyric-line.active {
        color: #fff;
        transform: scale(1.05);
        text-shadow: 0 0 30px rgba(255, 255, 255, 0.3);
    }

    .btn-close-lyrics {
        position: absolute;
        top: 30px;
        right: 30px;
        width: 50px;
        height: 50px;
        border-radius: 50%;
        background: rgba(255,255,255,0.1);
        border: none;
        color: white;
        font-size: 24px;
        cursor: pointer;
        z-index: 10;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s;
    }

    .btn-close-lyrics:hover {
        background: rgba(255,255,255,0.2);
        transform: scale(1.1);
    }

    @media (max-width: 992px) {
        .lyrics-overlay-content {
            grid-template-columns: 1fr;
            padding: 40px;
            gap: 30px;
        }
        .lyrics-poster {
            width: 250px;
            height: 250px;
        }
        .lyrics-song-title { font-size: 28px; }
        .fullscreen-lyric-line { font-size: 32px; }
    }
</style>

<!-- Fullscreen Lyrics Overlay -->
<div class="lyrics-overlay" id="lyricsOverlay">
    <div class="lyrics-overlay-bg" id="lyricsOverlayBg"></div>
    <button class="btn-close-lyrics" id="btnCloseLyrics">
        <i class="fas fa-times"></i>
    </button>
    <div class="lyrics-overlay-content">
        <div class="lyrics-left">
            <img src="" alt="" class="lyrics-poster" id="lyricsPoster">
            <div class="lyrics-info">
                <h1 class="lyrics-song-title" id="lyricsOverlayTitle">Song Title</h1>
                <p class="lyrics-artist-name" id="lyricsOverlayArtist">Artist Name</p>
            </div>
        </div>
        <div class="lyrics-right" id="lyricsOverlayContent">
            <!-- Lyrics injected here -->
            <div class="fullscreen-lyric-line">Lyrics pending...</div>
        </div>
    </div>
</div>

<!-- Recommendations Panel -->
<div class="recommendations-panel" id="recommendationsPanel">
    <div class="recommendations-header">
        <h3><i class="fas fa-magic"></i> Recommended For You</h3>
        <button class="recommendations-close" id="btnCloseRec" title="Close">
            <i class="fas fa-times"></i>
        </button>
    </div>
    <div class="recommendations-scroll" id="recommendationsScroll">
        <div class="rec-empty">Play a song to get recommendations</div>
    </div>
</div>

<div class="music-player-bottom" id="musicPlayer">
    <div class="player-content">
        <!-- Song Info -->
        <div class="player-song-info">
            <div class="player-thumbnail">
                <a href="songDetail.php" id="playerThumbnailLink" style="display: block; width: 100%; height: 100%;">
                    <img src="https://images.unsplash.com/photo-1514525253161-7a46d19cd819?w=100" alt="Now Playing" id="playerThumbnail">
                </a>
            </div>
            <div class="player-details">
                <a href="songDetail.php" id="playerSongLink" style="text-decoration:none;">
                    <div class="player-song-name" id="playerSongName">Summer Vibes</div>
                </a>
                <a href="#" id="playerArtistLink" style="text-decoration:none;">
                    <div class="player-artist-name" id="playerArtistName">DJ Cool</div>
                </a>
            </div>
            <button class="btn-player-like" id="btnLike">
                <i class="far fa-heart"></i>
            </button>
        </div>

        <!-- Player Controls -->
        <div class="player-controls-center">
            <div class="player-buttons">
                <button class="btn-player-control" id="btnShuffle" title="Shuffle">
                    <i class="fas fa-random"></i>
                </button>
                <button class="btn-player-control" id="btnPrevious" title="Previous">
                    <i class="fas fa-step-backward"></i>
                </button>
                <button class="btn-player-play" id="btnPlayPause">
                    <i class="fas fa-play"></i>
                </button>
                <button class="btn-player-control" id="btnNext" title="Next">
                    <i class="fas fa-step-forward"></i>
                </button>
                <button class="btn-player-control" id="btnRepeat" title="Repeat">
                    <i class="fas fa-redo"></i>
                </button>
            </div>

            <div class="player-timeline-container">
                <span class="player-time" id="currentTime">0:00</span>
                <div class="player-timeline" id="playerTimeline">
                    <div class="player-timeline-progress" id="timelineProgress" style="width: 0%;">
                        <div class="player-timeline-dot"></div>
                    </div>
                </div>
                <span class="player-time" id="totalTime">0:00</span>
            </div>
        </div>


        <div class="player-right-controls">
            <button class="btn-player-extra" id="btnQueue" title="Queue">
                <i class="fas fa-list-ul"></i>
            </button>
            <div class="volume-container">
                <button class="btn-player-extra" id="btnVolume" title="Mute/Unmute">
                    <i class="fas fa-volume-up"></i>
                </button>
                <div class="volume-slider-container">
                    <div class="volume-slider" id="volumeSlider">
                        <div class="volume-slider-fill" id="volumeFill" style="width: 70%;"></div>
                        <div class="volume-slider-dot" style="left: 70%;"></div>
                    </div>
                </div>
            </div>
            <button class="btn-player-extra" id="btnFullscreen" title="Fullscreen">
                <i class="fas fa-expand"></i>
            </button>
            <button class="btn-player-extra" id="btnRecommendations" title="Recommendations">
                <i class="fas fa-magic"></i>
            </button>
            <button class="btn-player-extra" id="btnAddToPlaylist" title="Add to Playlist">
                <i class="fas fa-folder-plus"></i>
            </button>
        </div>
    </div>
</div>

<!-- Add To Playlist Modal -->
<div class="modal-overlay" id="addToPlaylistModalOverlay" style="display:none; align-items:center; justify-content:center;">
    <div class="modal-container" style="max-width: 400px; padding: 0;">
        <div class="modal-header">
            <h5 class="modal-title" style="font-size:18px;">Add to Playlist</h5>
            <button class="btn-close-modal" id="btnCloseAddToPlaylist">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="modal-body" style="padding: 1.5rem;">
            <div id="addToPlaylistContainer">
                <div class="w-100 text-center py-3">
                    <div class="spinner-border text-primary" role="status"></div>
                </div>
            </div>
            <div class="mt-4 text-center">
                <a href="playlist.php" class="btn btn-sm btn-outline-light" style="border-radius: 50px;">
                    <i class="fas fa-plus me-1"></i> Create New Playlist
                </a>
            </div>
        </div>
    </div>
</div>

<style>
/* Add to Playlist ListItem */
.atp-list-item {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 10px;
    border-radius: 10px;
    background: rgba(255,255,255,0.03);
    border: 1px solid rgba(255,255,255,0.05);
    margin-bottom: 8px;
    cursor: pointer;
    transition: all 0.2s ease;
}
.atp-list-item:hover {
    background: rgba(255,122,24,0.1);
    border-color: rgba(255,122,24,0.3);
}
.atp-cover {
    width: 46px;
    height: 46px;
    border-radius: 8px;
    background: linear-gradient(135deg, #ff7a18, #ffb347);
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    overflow: hidden;
}
.atp-cover img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}
.atp-info {
    flex: 1;
    min-width: 0;
}
.atp-name {
    font-size: 14px;
    font-weight: 600;
    color: white;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
.atp-meta {
    font-size: 12px;
    color: #888;
}
</style>

<audio id="audio"></audio>
<script>
(function() {
    // ===== DOM References =====
    const audio = document.getElementById('audio');
    const musicPlayer = document.getElementById('musicPlayer');
    const playerSongName = document.getElementById('playerSongName');
    const playerArtistName = document.getElementById('playerArtistName');
    const playerThumbnail = document.getElementById('playerThumbnail');
    const btnPlayPause = document.getElementById('btnPlayPause');
    const btnLike = document.getElementById('btnLike');
    const btnVolume = document.getElementById('btnVolume');
    const volumeSliderEl = document.getElementById('volumeSlider');
    const volumeFill = document.getElementById('volumeFill');
    const volumeDot = document.querySelector('.volume-slider-dot');
    const playerTimeline = document.getElementById('playerTimeline');
    const timelineProgress = document.getElementById('timelineProgress');
    const currentTimeEl = document.getElementById('currentTime');
    const totalTimeEl = document.getElementById('totalTime');

    let isPlaying = false;
    let isMuted = false;
    let volume = 70;
    let previousVolume = 70;
    window.currentPlayingSongId = null;

  
    window.playerQueue = [];
    window.currentQueueIndex = -1;
    window.isShuffle = false;
    window.repeatMode = 'none'; // none, one, all
    window.currentPlaylistId = null;
    window.listenedSongsInPlaylist = new Set();

    function updateQueueUI() {
        const btnShuffle = document.getElementById('btnShuffle');
        const btnRepeat = document.getElementById('btnRepeat');
        
        if (btnShuffle) {
            btnShuffle.classList.toggle('active', window.isShuffle);
        }
        if (btnRepeat) {
            if (window.repeatMode === 'one') {
                btnRepeat.classList.add('active');
                btnRepeat.innerHTML = '<i class="fas fa-redo-alt"></i><span style="font-size:8px;position:absolute;">1</span>';
            } else if (window.repeatMode === 'all') {
                btnRepeat.classList.add('active');
                btnRepeat.innerHTML = '<i class="fas fa-redo"></i>';
            } else {
                btnRepeat.classList.remove('active');
                btnRepeat.innerHTML = '<i class="fas fa-redo"></i>';
            }
        }
    }

    window.setQueue = function(songs, startIndex = 0, playlistId = null) {
        if (!songs || !Array.isArray(songs) || songs.length === 0) return;
        
        window.playerQueue = songs;
        window.currentQueueIndex = startIndex;
        window.currentPlaylistId = playlistId;
        window.listenedSongsInPlaylist = new Set();
        
        const songToPlay = songs[startIndex];
        const songId = songToPlay.song_id || songToPlay.id || songToPlay;
        
        if (songId) {
            window.playSong(songId);
        }
    };

    window.nextSong = function() {
        console.log("Next song requested. Queue length:", window.playerQueue.length);
        if (window.playerQueue.length === 0) return false;

        if (window.repeatMode === 'one') {
            audio.currentTime = 0;
            audio.play();
            return true;
        }

        if (window.isShuffle) {
            window.currentQueueIndex = Math.floor(Math.random() * window.playerQueue.length);
        } else {
            window.currentQueueIndex++;
            if (window.currentQueueIndex >= window.playerQueue.length) {
                if (window.repeatMode === 'all') {
                    window.currentQueueIndex = 0;
                } else {
                    window.currentQueueIndex = window.playerQueue.length - 1;
                    console.log("End of queue reached.");
                    return false;
                }
            }
        }
        
        const nextSong = window.playerQueue[window.currentQueueIndex];
        if (!nextSong) {
            console.error("Next song not found in queue at index:", window.currentQueueIndex);
            return false;
        }
        const nextSongId = nextSong.song_id || nextSong.id || nextSong;
        console.log("Playing next song index:", window.currentQueueIndex, "ID:", nextSongId);
        window.playSong(nextSongId);
        return true;
    };

    window.previousSong = function() {
        console.log("Previous song requested. Queue length:", window.playerQueue.length);
        if (window.playerQueue.length === 0) return false;

        // If song is more than 3 seconds in, just restart it
        if (audio.currentTime > 3) {
            audio.currentTime = 0;
            return true;
        }

        window.currentQueueIndex--;
        if (window.currentQueueIndex < 0) {
            if (window.repeatMode === 'all') {
                window.currentQueueIndex = window.playerQueue.length - 1;
            } else {
                window.currentQueueIndex = 0;
                // If already at 0, just restart the song
                audio.currentTime = 0;
                return true;
            }
        }
        
        const prevSong = window.playerQueue[window.currentQueueIndex];
        if (!prevSong) {
            console.error("Previous song not found in queue at index:", window.currentQueueIndex);
            return false;
        }
        const prevSongId = prevSong.song_id || prevSong.id || prevSong;
        console.log("Playing previous song index:", window.currentQueueIndex, "ID:", prevSongId);
        window.playSong(prevSongId);
        return true;
    };

    // Button Listeners for Queue
    document.getElementById('btnNext').addEventListener('click', window.nextSong);
    document.getElementById('btnPrevious').addEventListener('click', window.previousSong);
    document.getElementById('btnShuffle').addEventListener('click', () => {
        window.isShuffle = !window.isShuffle;
        updateQueueUI();
    });
    document.getElementById('btnRepeat').addEventListener('click', () => {
        if (window.repeatMode === 'none') window.repeatMode = 'all';
        else if (window.repeatMode === 'all') window.repeatMode = 'one';
        else window.repeatMode = 'none';
        updateQueueUI();
    });

    // Handle song ended
    audio.addEventListener('ended', () => {
        if (window.repeatMode === 'one') {
            audio.currentTime = 0;
            audio.play();
        } else {
            const hasNext = window.nextSong();
            if (!hasNext) {
                isPlaying = false;
                btnPlayPause.innerHTML = '<i class="fas fa-play"></i>';
            }
        }
    });

    // ===== PERSISTENCE: Save state to localStorage =====
    function savePlayerState() {
        if (!window.currentPlayingSongId) return;
        
        const state = {
            songId: window.currentPlayingSongId,
            currentTime: audio.currentTime,
            isPlaying: !audio.paused,
            volume: volume,
            isMuted: isMuted,
            queue: window.playerQueue,
            queueIndex: window.currentQueueIndex,
            isShuffle: window.isShuffle,
            repeatMode: window.repeatMode,
            playlistId: window.currentPlaylistId,
            timestamp: Date.now()
        };
        localStorage.setItem('soundsphere_player_state', JSON.stringify(state));
    }

    // ===== Helper: Safe Fetch JSON =====
    async function safeFetchJson(url, options = {}) {
        options.credentials = 'include';
        if (window.authToken) {
            options.headers = {
                ...options.headers,
                'Authorization': 'Bearer ' + window.authToken
            };
        }
        try {
            const response = await fetch(url, options);
            const contentType = response.headers.get("content-type");
            if (contentType && contentType.indexOf("application/json") !== -1) {
                return await response.json();
            } else {
                const text = await response.text();
                console.error("Expected JSON but received non-JSON response from " + url, text.substring(0, 100));
                return { success: false, message: "Invalid server response" };
            }
        } catch (error) {
            console.error("Fetch error for " + url, error);
            return { success: false, message: error.message };
        }
    }

    // Save state frequently
    audio.addEventListener('timeupdate', () => {
        // Save every 2 seconds or if it's the last second
        if (Math.floor(audio.currentTime) % 2 === 0 || audio.duration - audio.currentTime < 1) {
            savePlayerState();
        }

        if (audio.duration) {
            const percent = (audio.currentTime / audio.duration) * 100;
            timelineProgress.style.width = percent + '%';
            currentTimeEl.textContent = formatTime(audio.currentTime);
            totalTimeEl.textContent = formatTime(audio.duration);
        }

        if (!playRecorded && window.currentPlayingSongId && audio.currentTime >= 5) {
            playRecorded = true;
            safeFetchJson(`http://localhost:5000/api/songs/${window.currentPlayingSongId}/play`, {
                method: 'POST',
                credentials: 'include',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ played_duration: 5, device_type: 'web' })
            })
            .then(data => {
                if (data.success && !data.spam_prevented) {
                    console.log('Play recorded successfully.');
                    window.dispatchEvent(new CustomEvent('songPlayRecorded', { detail: { songId: window.currentPlayingSongId } }));
                } else if (data.spam_prevented) {
                    console.log('Play not recorded - spam prevention active.');
                }
            });
        }
    });
    audio.addEventListener('play', savePlayerState);
    audio.addEventListener('pause', savePlayerState);
    audio.addEventListener('volumechange', savePlayerState);

    // ===== PERSISTENCE: Load state from localStorage =====
    async function loadPlayerState() {
        const savedState = localStorage.getItem('soundsphere_player_state');
        if (!savedState) return;

        try {
            const state = JSON.parse(savedState);
            // Only restore if the state is relatively fresh (e.g., within 1 hour)
            if (Date.now() - state.timestamp > 3600000) return;

            if (state.songId) {
                // We use a modified version of playSong that doesn't necessarily start playing
                await restoreSong(state.songId, state.currentTime, state.isPlaying);
            }
            
            if (state.volume !== undefined) {
                volume = state.volume;
                isMuted = state.isMuted;
                updateVolume(volume);
            }
        } catch (e) {
            console.error('Error restoring player state:', e);
        }
    }

    async function restoreSong(songId, seekTime, shouldPlay) {
        try {
            const data = await safeFetchJson(`http://localhost:5000/api/songs/${songId}`);

            if (data.success) {
                const song = data.song;
                window.currentPlayingSongId = songId;
                playRecorded = false;

                // Update UI metadata
                playerSongName.textContent = song.song_title;
                playerArtistName.textContent = song.artist_name || 'Various Artists';

                let coverUrl = 'https://images.unsplash.com/photo-1514525253161-7a46d19cd819?w=100';
                if (song.album_cover) {
                    coverUrl = `http://localhost:5000/images/album_cover_image/${song.album_cover}`;
                } else if (song.cover_image) {
                    coverUrl = `http://localhost:5000/images/song_covers/${song.cover_image}`;
                }
                playerThumbnail.src = coverUrl;

                const thumbnailLink = document.getElementById('playerThumbnailLink');
                const songLink = document.getElementById('playerSongLink');
                const artistLink = document.getElementById('playerArtistLink');
                
                if (thumbnailLink) thumbnailLink.href = `songDetail.php?id=${songId}`;
                if (songLink) songLink.href = `songDetail.php?id=${songId}`;
                if (artistLink && song.artist_id) artistLink.href = `artist_detail.php?id=${song.artist_id}`;

                // Set source
                audio.src = `http://localhost:5000/api/songs/${songId}/stream`;
                audio.load();
                
                // Seek to saved time
                audio.currentTime = seekTime || 0;

                // Update Like Button State
                if (song.isLiked) {
                    btnLike.classList.add('active');
                    btnLike.innerHTML = '<i class="fas fa-heart"></i>';
                } else {
                    btnLike.classList.remove('active');
                    btnLike.innerHTML = '<i class="far fa-heart"></i>';
                }

                // Show player
                musicPlayer.classList.add('active');

                if (shouldPlay) {
                    // Try to play (might be blocked by browser)
                    audio.play().then(() => {
                        isPlaying = true;
                        btnPlayPause.innerHTML = '<i class="fas fa-pause"></i>';
                    }).catch(err => {
                        console.log('Autoplay blocked or failed:', err);
                        isPlaying = false;
                        btnPlayPause.innerHTML = '<i class="fas fa-play"></i>';
                    });
                } else {
                    isPlaying = false;
                    btnPlayPause.innerHTML = '<i class="fas fa-play"></i>';
                }

                fetchRecommendations(songId);

                // Update lyrics if overlay is active
                if (lyricsOverlay && lyricsOverlay.classList.contains('active')) {
                    openFullscreenLyrics();
                }
            }
        } catch (error) {
            console.error('Error restoring song:', error);
        }
    }

    // Call loadPlayerState on init
    document.addEventListener('DOMContentLoaded', loadPlayerState);

    // ===== Helper: Format time =====
    function formatTime(time) {
        if (!time || isNaN(time)) return '0:00';
        const mins = Math.floor(time / 60);
        const secs = Math.floor(time % 60).toString().padStart(2, '0');
        return `${mins}:${secs}`;
    }

    // ===== Play / Pause Toggle =====
    function togglePlayPause() {
        if (!audio.src || audio.src === '') return;

        if (audio.paused) {
            audio.play();
            isPlaying = true;
            btnPlayPause.innerHTML = '<i class="fas fa-pause"></i>';
        } else {
            audio.pause();
            isPlaying = false;
            btnPlayPause.innerHTML = '<i class="fas fa-play"></i>';
        }
    }

    btnPlayPause.addEventListener('click', togglePlayPause);

    // ===== Play Count Tracking =====
    let playRecorded = false;

    // ===== Timeline: Click to seek =====
    playerTimeline.addEventListener('click', (e) => {
        if (!audio.duration) return;
        const rect = playerTimeline.getBoundingClientRect();
        const clickX = e.clientX - rect.left;
        const percentage = clickX / rect.width;
        audio.currentTime = percentage * audio.duration;
    });

    // ===== Timeline: Drag to seek =====
    let isDraggingTimeline = false;

    playerTimeline.addEventListener('mousedown', () => {
        isDraggingTimeline = true;
    });

    document.addEventListener('mousemove', (e) => {
        if (isDraggingTimeline && audio.duration) {
            const rect = playerTimeline.getBoundingClientRect();
            const clickX = Math.max(0, Math.min(e.clientX - rect.left, rect.width));
            const percentage = clickX / rect.width;
            audio.currentTime = percentage * audio.duration;
        }
    });

    document.addEventListener('mouseup', () => {
        isDraggingTimeline = false;
    });

    // ===== Volume: Update UI + audio =====
    function updateVolume(newVolume) {
        volume = Math.max(0, Math.min(100, newVolume));
        audio.volume = volume / 100;
        volumeFill.style.width = volume + '%';
        if (volumeDot) volumeDot.style.left = volume + '%';

        // Update volume icon
        const volumeIcon = btnVolume.querySelector('i');
        if (volume === 0 || isMuted) {
            volumeIcon.className = 'fas fa-volume-mute';
        } else if (volume < 50) {
            volumeIcon.className = 'fas fa-volume-down';
        } else {
            volumeIcon.className = 'fas fa-volume-up';
        }
    }

    // ===== Volume: Click =====
    volumeSliderEl.addEventListener('click', (e) => {
        const rect = volumeSliderEl.getBoundingClientRect();
        const clickX = e.clientX - rect.left;
        const percentage = (clickX / rect.width) * 100;
        isMuted = false;
        updateVolume(percentage);
    });

    // ===== Volume: Drag =====
    let isDraggingVolume = false;

    volumeSliderEl.addEventListener('mousedown', () => {
        isDraggingVolume = true;
    });

    document.addEventListener('mousemove', (e) => {
        if (isDraggingVolume) {
            const rect = volumeSliderEl.getBoundingClientRect();
            const clickX = Math.max(0, Math.min(e.clientX - rect.left, rect.width));
            const percentage = (clickX / rect.width) * 100;
            isMuted = false;
            updateVolume(percentage);
        }
    });

    document.addEventListener('mouseup', () => {
        isDraggingVolume = false;
    });

    // ===== Add to Playlist Functionality =====
    const btnAddToPlaylist = document.getElementById('btnAddToPlaylist');
    const addToPlaylistModalOverlay = document.getElementById('addToPlaylistModalOverlay');
    const btnCloseAddToPlaylist = document.getElementById('btnCloseAddToPlaylist');
    const addToPlaylistContainer = document.getElementById('addToPlaylistContainer');

    let targetAddToPlaylistSongId = null;

    window.openAddToPlaylistModal = function(targetSongId = null) {
        targetAddToPlaylistSongId = targetSongId || window.currentPlayingSongId;
        
        if (!targetAddToPlaylistSongId) {
            if (typeof toast !== 'undefined') toast.error("No song selected or playing");
            return;
        }
        if (!window.isLoggedIn) {
            if (typeof toast !== 'undefined') toast.error("Please login to add to playlist");
            window.location.href = 'login.php';
            return;
        }

        addToPlaylistModalOverlay.style.display = 'flex';
        addToPlaylistContainer.innerHTML = '<div class="w-100 text-center py-3"><div class="spinner-border text-primary" role="status" style="width:1.5rem;height:1.5rem;border-color:#ff7a18;border-right-color:transparent;"></div></div>';

        // Fetch user's playlists
        $.ajax({
            url: 'http://localhost:5000/api/playlists/me',
            type: 'GET',
            xhrFields: { withCredentials: true },
            headers: window.authToken ? { 'Authorization': 'Bearer ' + window.authToken } : {},
            success: function(response) {
                if (response.success && response.playlists && response.playlists.length > 0) {
                    let html = '';
                    response.playlists.forEach(pl => {
                        const coverRaw = pl.cover_image 
                            ? `<img src="http://localhost:5000/${pl.cover_image}" alt="cover">` 
                            : `<i class="fas fa-music" style="color:white;opacity:0.6;"></i>`;
                        
                        html += `
                        <div class="atp-list-item" onclick="addSongToSelectedPlaylist(${pl.playlist_id})">
                            <div class="atp-cover">${coverRaw}</div>
                            <div class="atp-info">
                                <div class="atp-name">${pl.playlist_name}</div>
                                <div class="atp-meta">${pl.total_songs || 0} songs</div>
                            </div>
                        </div>`;
                    });
                    addToPlaylistContainer.innerHTML = html;
                } else {
                    addToPlaylistContainer.innerHTML = '<p class="text-secondary text-center">You have no playlists.</p>';
                }
            },
            error: function() {
                addToPlaylistContainer.innerHTML = '<p class="text-danger text-center">Failed to load playlists.</p>';
            }
        });
    }

    // Accessible globally so the onclick above works
    window.addSongToSelectedPlaylist = function(playlistId) {
        let songIdToAdd = targetAddToPlaylistSongId || window.currentPlayingSongId;
        if (!songIdToAdd) return;

        $.ajax({
            url: 'http://localhost:5000/api/playlists/' + playlistId + '/songs',
            type: 'POST',
            contentType: 'application/json',
            xhrFields: { withCredentials: true },
            headers: window.authToken ? { 'Authorization': 'Bearer ' + window.authToken } : {},
            data: JSON.stringify({ song_id: songIdToAdd }),
            success: function(response) {
                if (response.success) {
                    addToPlaylistModalOverlay.style.display = 'none';
                    if (typeof toast !== 'undefined') toast.success("Added to playlist!");
                }
            },
            error: function(xhr) {
                const msg = xhr.responseJSON ? xhr.responseJSON.message : "Error adding song";
                if (typeof toast !== 'undefined') toast.error(msg);
                else alert(msg);
            }
        });
    };

    if (btnAddToPlaylist) {
        btnAddToPlaylist.addEventListener('click', () => openAddToPlaylistModal(window.currentPlayingSongId));
    }
    
    if (btnCloseAddToPlaylist) {
        btnCloseAddToPlaylist.addEventListener('click', () => {
            addToPlaylistModalOverlay.style.display = 'none';
        });
    }
    
    if (addToPlaylistModalOverlay) {
        addToPlaylistModalOverlay.addEventListener('click', (e) => {
            if (e.target === addToPlaylistModalOverlay) {
                addToPlaylistModalOverlay.style.display = 'none';
            }
        });
    }


    // ===== Mute / Unmute =====
    btnVolume.addEventListener('click', () => {
        isMuted = !isMuted;
        if (isMuted) {
            previousVolume = volume;
            updateVolume(0);
        } else {
            updateVolume(previousVolume);
        }
    });

    // ===== Keyboard Shortcuts =====
    document.addEventListener('keydown', (e) => {
        if (!musicPlayer.classList.contains('active')) return;
        if (e.target.tagName === 'INPUT' || e.target.tagName === 'TEXTAREA') return;

        if (e.code === 'Space') {
            e.preventDefault();
            togglePlayPause();
        }
    });

    // ===== Like Button Handler =====
    btnLike.addEventListener('click', async () => {
        if (!window.isLoggedIn) {
            if (typeof toast !== 'undefined' && toast.error) {
                toast.error('Please login to like music.', 'Authentication Required');
            } else if (typeof showToast === 'function') {
                showToast('Please login to like music.', 'error');
            } else {
                alert('Please login to like music.');
            }
            setTimeout(() => { window.location.href = 'login.php'; }, 1500);
            return;
        }

        if (!window.currentPlayingSongId) return;

        const isLiked = btnLike.classList.contains('active');
        const type = isLiked ? 'DELETE' : 'POST';
        const url = `http://localhost:5000/api/songs/${window.currentPlayingSongId}/like`;
        if (typeof $ !== 'undefined') {
            $.ajax({
                url: url,
                type: type,
                xhrFields: { withCredentials: true },
                headers: window.authToken ? { 'Authorization': 'Bearer ' + window.authToken } : {},
                success: function(response) {
                    if (response.success) {
                        window.dispatchEvent(new CustomEvent('songLikeToggled', { 
                            detail: { songId: window.currentPlayingSongId, isLiked: !isLiked } 
                        }));

                        if (typeof showToast === 'function') {
                            showToast(isLiked ? "Removed from Liked Songs" : "Added to Liked Songs", isLiked ? "info" : "success");
                        }
                    }
                },
                error: function(xhr) {
                    console.error("Error toggling like:", xhr);
                }
            });
        }
    });

   
    window.addEventListener('songLikeToggled', (e) => {
        const { songId, isLiked } = e.detail;
        if (songId == window.currentPlayingSongId) {
            if (isLiked) {
                btnLike.classList.add('active');
                btnLike.innerHTML = '<i class="fas fa-heart"></i>';
            } else {
                btnLike.classList.remove('active');
                btnLike.innerHTML = '<i class="far fa-heart"></i>';
            }
        }
    });

    // ===== Initialize volume =====
    updateVolume(70);

    // ===== GLOBAL: playSong =====
    window.playSong = async function(songId) {
        if (!window.isLoggedIn) {
            toast.error('Please login to play music.', 'Authentication Required');
            setTimeout(() => {
                window.location.href = 'login.php';
            }, 1500);
            return;
        }

        // Try to update currentQueueIndex if the song is already in the queue
        if (window.playerQueue && window.playerQueue.length > 0) {
            const index = window.playerQueue.findIndex(s => (s.song_id || s.id || s) == songId);
            if (index !== -1) {
                window.currentQueueIndex = index;
            }
        }

        try {
            const data = await safeFetchJson(`http://localhost:5000/api/songs/${songId}`);

            if (data.success) {
                const song = data.song;
                window.currentPlayingSongId = songId;
                playRecorded = false; // Reset play tracking for the new song

                // Track playlist playback
                if (window.currentPlaylistId) {
                    window.listenedSongsInPlaylist.add(songId);
                    
                    // Check if all songs in queue have been played
                    const totalInQueue = window.playerQueue.length;
                    if (totalInQueue > 0 && window.listenedSongsInPlaylist.size === totalInQueue) {
                        // All songs played! Increment playlist play count
                        safeFetchJson(`http://localhost:5000/api/playlists/${window.currentPlaylistId}/play`, {
                            method: 'POST',
                            credentials: 'include'
                        }).then(resData => {
                              if (resData.success) {
                                  console.log('Playlist play count incremented!');
                                  // Reset tracking so it can be incremented again if re-played
                                  window.listenedSongsInPlaylist.clear();
                              }
                          }).catch(err => console.error('Error updating playlist play count:', err));
                    }
                }

                // Update UI metadata
                playerSongName.textContent = song.song_title;
                playerArtistName.textContent = song.artist_name || 'Various Artists';

                // Cover image priority: song-specific cover > album cover > fallback
                let coverUrl = 'https://images.unsplash.com/photo-1514525253161-7a46d19cd819?w=100';
                
                // If the song is part of an album in the queue, it might have a context-specific cover
                const currentSongInQueue = window.playerQueue[window.currentQueueIndex];
                
                if (currentSongInQueue && currentSongInQueue.cover_image) {
                    // Use the cover from the queue (which is already mapped correctly in album_detail.php)
                    coverUrl = `http://localhost:5000/images/song_covers/${currentSongInQueue.cover_image.trim()}`;
                } else if (song.cover_image) {
                    coverUrl = `http://localhost:5000/images/song_covers/${song.cover_image.trim()}`;
                } else if (song.album_cover) {
                    coverUrl = `http://localhost:5000/images/album_cover_image/${song.album_cover}`;
                }
                
                playerThumbnail.src = coverUrl;

                // Update Links
                const thumbnailLink = document.getElementById('playerThumbnailLink');
                const songLink = document.getElementById('playerSongLink');
                const artistLink = document.getElementById('playerArtistLink');
                
                if (thumbnailLink) thumbnailLink.href = `songDetail.php?id=${songId}`;
                if (songLink) songLink.href = `songDetail.php?id=${songId}`;
                if (artistLink && song.artist_id) artistLink.href = `artist_detail.php?id=${song.artist_id}`;

                // Set audio source to streaming API and play
                audio.src = `http://localhost:5000/api/songs/${songId}/stream`;
                audio.load();
                audio.play();

                // Update Like Button State
                if (song.isLiked) {
                    btnLike.classList.add('active');
                    btnLike.innerHTML = '<i class="fas fa-heart"></i>';
                } else {
                    btnLike.classList.remove('active');
                    btnLike.innerHTML = '<i class="far fa-heart"></i>';
                }

                // Show player + update button state
                musicPlayer.classList.add('active');
                isPlaying = true;
                btnPlayPause.innerHTML = '<i class="fas fa-pause"></i>';

                // Dispatch global event for other components to sync
                window.dispatchEvent(new CustomEvent('songChanged', { 
                    detail: { 
                        songId: songId,
                        song: song,
                        index: window.currentQueueIndex
                    } 
                }));

                // Fetch recommendations for the new song
                fetchRecommendations(songId);

                // Update lyrics if overlay is active
                if (lyricsOverlay && lyricsOverlay.classList.contains('active')) {
                    openFullscreenLyrics();
                }
            }
        } catch (error) {
            console.error('Error playing song:', error);
        }
    };

    // ===== GLOBAL: playAlbum =====
    window.playAlbum = async function(albumId, type = 'regular') {
        if (!window.isLoggedIn) {
            toast.error('Please login to play music.', 'Authentication Required');
            setTimeout(() => {
                window.location.href = 'login.php';
            }, 1500);
            return;
        }

        try {
            const data = await safeFetchJson(`http://localhost:5000/api/albums/${albumId}?type=${type}`);

            if (data.success && data.songs && data.songs.length > 0) {
                // Set the entire album as the queue and play the first song
                window.setQueue(data.songs, 0, albumId);
            } else {
                console.warn('No songs found in this album');
            }
        } catch (error) {
            console.error('Error playing album:', error);
        }
    };

    // ===== GLOBAL: playPlaylist =====
    window.playPlaylist = async function(playlistId) {
        if (!window.isLoggedIn) {
            toast.error('Please login to play music.', 'Authentication Required');
            setTimeout(() => {
                window.location.href = 'login.php';
            }, 1500);
            return;
        }

        try {
            const data = await safeFetchJson(`http://localhost:5000/api/playlists/${playlistId}`);

            if (data.success && data.songs && data.songs.length > 0) {
                // Set the entire playlist as the queue and play the first song
                window.setQueue(data.songs, 0, null, playlistId);
            } else {
                if (typeof toast !== 'undefined') toast.info('No songs in this playlist');
                console.warn('No songs found in this playlist');
            }
        } catch (error) {
            console.error('Error playing playlist:', error);
        }
    };

    // ===== Fullscreen Lyrics Logic =====
    const btnFullscreen = document.getElementById('btnFullscreen');
    const lyricsOverlay = document.getElementById('lyricsOverlay');
    const btnCloseLyrics = document.getElementById('btnCloseLyrics');
    const lyricsOverlayContent = document.getElementById('lyricsOverlayContent');
    const lyricsOverlayTitle = document.getElementById('lyricsOverlayTitle');
    const lyricsOverlayArtist = document.getElementById('lyricsOverlayArtist');
    const lyricsPoster = document.getElementById('lyricsPoster');
    const lyricsOverlayBg = document.getElementById('lyricsOverlayBg');

    let parsedLyrics = [];

    async function openFullscreenLyrics() {
        if (!window.currentPlayingSongId) return;

        // Show overlay
        lyricsOverlay.classList.add('active');
        document.body.style.overflow = 'hidden';

        // Update basic info from the main player UI to ensure consistency
        lyricsOverlayTitle.textContent = playerSongName.textContent;
        lyricsOverlayArtist.textContent = playerArtistName.textContent;
        
        // Explicitly set the source from playerThumbnail to match perfectly
        lyricsPoster.src = playerThumbnail.src;
        lyricsOverlayBg.style.backgroundImage = `url('${playerThumbnail.src}')`;

        // Fetch lyrics
        lyricsOverlayContent.innerHTML = '<div class="fullscreen-lyric-line">Loading lyrics...</div>';
        try {
            const response = await fetch(`http://localhost:5000/api/songs/${window.currentPlayingSongId}/lyrics`);
            if (!response.ok) throw new Error('Lyrics not found');
            
            const lrcText = await response.text();
            parsedLyrics = parseLRC(lrcText);
            renderFullscreenLyrics(parsedLyrics);
        } catch (error) {
            console.error('Error loading lyrics:', error);
            lyricsOverlayContent.innerHTML = '<div class="fullscreen-lyric-line">Lyrics not available for this track</div>';
            parsedLyrics = [];
        }
    }

    function parseLRC(lrc) {
        const lines = lrc.split('\n');
        const result = [];
        // Support [mm:ss.xx], [mm:ss.x], [mm:ss]
        const timeReg = /\[(\d+):(\d+(\.\d+)?)]/;

        lines.forEach(line => {
            const match = timeReg.exec(line);
            if (match) {
                const minutes = parseInt(match[1]);
                const seconds = parseFloat(match[2]);
                const time = minutes * 60 + seconds;
                const text = line.replace(timeReg, '').trim();
                if (text) result.push({ time, text });
            }
        });
        // Sort by time just in case
        result.sort((a, b) => a.time - b.time);
        return result;
    }

    function renderFullscreenLyrics(lyrics) {
        if (lyrics.length === 0) return;
        lyricsOverlayContent.innerHTML = lyrics.map((line, index) => `
            <div class="fullscreen-lyric-line" data-index="${index}" data-time="${line.time}">
                ${line.text}
            </div>
        `).join('');

        // Add click to seek functionality
        document.querySelectorAll('.fullscreen-lyric-line').forEach(el => {
            el.addEventListener('click', () => {
                const time = parseFloat(el.getAttribute('data-time'));
                audio.currentTime = time;
            });
        });

        // Sync immediately after rendering
        syncFullscreenLyrics();
    }

    function syncFullscreenLyrics() {
        if (!lyricsOverlay.classList.contains('active') || parsedLyrics.length === 0) return;

        const currentTime = audio.currentTime;
        let activeIndex = -1;

        for (let i = 0; i < parsedLyrics.length; i++) {
            if (currentTime >= parsedLyrics[i].time) {
                activeIndex = i;
            } else {
                break;
            }
        }

        const lines = document.querySelectorAll('.fullscreen-lyric-line');
        lines.forEach((line, index) => {
            if (index === activeIndex) {
                if (!line.classList.contains('active')) {
                    line.classList.add('active');
                    // Scroll active line to center
                    line.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
            } else {
                line.classList.remove('active');
            }
        });
    }

    // Connect Fullscreen Button
    if (btnFullscreen) {
        btnFullscreen.addEventListener('click', openFullscreenLyrics);
    }

    // Close Button
    if (btnCloseLyrics) {
        btnCloseLyrics.addEventListener('click', () => {
            lyricsOverlay.classList.remove('active');
            document.body.style.overflow = '';
        });
    }

    // Escape key to close
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && lyricsOverlay.classList.contains('active')) {
            btnCloseLyrics.click();
        }
    });

    // Update sync on timeupdate
    audio.addEventListener('timeupdate', () => {
        if (lyricsOverlay.classList.contains('active')) {
            syncFullscreenLyrics();
        }
    });

    // ===== Recommendations Panel Logic =====
    const recPanel = document.getElementById('recommendationsPanel');
    const recScroll = document.getElementById('recommendationsScroll');
    const btnRec = document.getElementById('btnRecommendations');
    const btnCloseRec = document.getElementById('btnCloseRec');
    let currentRecSongId = null;

    // Toggle panel open/close
    if (btnRec) {
        btnRec.addEventListener('click', () => {
            const isOpen = recPanel.classList.toggle('open');
            btnRec.classList.toggle('rec-active', isOpen);
        });
    }

    // Close panel
    if (btnCloseRec) {
        btnCloseRec.addEventListener('click', () => {
            recPanel.classList.remove('open');
            if (btnRec) btnRec.classList.remove('rec-active');
        });
    }

    // Fetch & render recommendations
    async function fetchRecommendations(songId) {
        if (!songId || songId === currentRecSongId) return;
        currentRecSongId = songId;

        // Show loading state
        recScroll.innerHTML = '<div class="rec-loading"><i class="fas fa-spinner"></i> Finding similar tracks...</div>';

        try {
            const response = await fetch(`http://localhost:5000/api/songs/${songId}/recommendations?limit=10`);
            const data = await response.json();

            if (data.success && data.songs && data.songs.length > 0) {
                renderRecommendations(data.songs);
            } else {
                recScroll.innerHTML = '<div class="rec-empty">No recommendations found for this track</div>';
            }
        } catch (error) {
            console.error('Error fetching recommendations:', error);
            recScroll.innerHTML = '<div class="rec-empty">Could not load recommendations</div>';
        }
    }

    function renderRecommendations(songs) {
        recScroll.innerHTML = '';

        songs.forEach(song => {
            let coverSrc = 'https://images.unsplash.com/photo-1514525253161-7a46d19cd819?w=200';
            if (song.cover_image) {
                coverSrc = `http://localhost:5000/images/song_covers/${song.cover_image}`;
            }

            const card = document.createElement('div');
            card.className = 'rec-card';
            card.setAttribute('data-song-id', song.song_id);
            card.innerHTML = `
                <div class="rec-card-cover">
                    <img src="${coverSrc}" alt="${song.song_title}" loading="lazy">
                    <button class="rec-card-play" title="Play">
                        <i class="fas fa-play"></i>
                    </button>
                </div>
                <div class="rec-card-info">
                    <div class="rec-card-title" title="${song.song_title}">${song.song_title}</div>
                    <div class="rec-card-artist">${song.artist_name || 'Unknown Artist'}</div>
                </div>
            `;

            // Click on card or play button to play the recommended song
            card.addEventListener('click', () => {
                window.playSong(song.song_id);
            });

            recScroll.appendChild(card);
        });
    }

})();
</script>
