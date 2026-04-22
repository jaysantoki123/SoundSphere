<?php
$page_title = "Artist Profile - MusicStream";
include 'header.php';
include 'check_session.php';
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

    <div id="loadingState" class="text-center py-5">
        <div class="spinner-border text-orange" role="status">
            <span class="visually-hidden">Loading...</span>
        </div>
        <p class="mt-3 text-muted">Loading artist profile...</p>
    </div>

    <div id="artistContent" style="display: none;">
        <!-- Artist Hero Section -->
        <div class="artist-hero-section" id="artistHero">
            <div class="artist-hero-bg" id="artistHeroBg"></div>
            <div class="artist-hero-overlay"></div>
            <div class="container-fluid">
                <div class="artist-hero-content">
                    <div class="artist-avatar-wrapper">
                        <img src="" alt="Artist" class="artist-avatar-main" id="artistImage">
                    </div>
                    <div class="artist-info-hero">
                        <div class="verified-badge" id="verifiedBadge" style="display: none;">
                            <i class="fas fa-check-circle"></i> Verified Artist
                        </div>
                        <h1 class="artist-name-hero" id="artistName">Artist Name</h1>
                        <div class="artist-stats-hero">
                            <span id="artistFollowers">0 followers</span>
                            <div class="meta-dot"></div>
                            <span id="artistPlays">0 plays</span>
                        </div>
                        <div class="artist-actions-hero mt-4">
                            <button class="btn-play-hero-artist" id="playTopSong" title="Play top track">
                                <i class="fas fa-play"></i>
                            </button>
                            <button class="btn-follow-hero" id="btnFollow">Follow</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="container-fluid py-4">
            <div class="px-3 px-md-4">
                
                <div class="artist-grid-layout">
                    <!-- Left Column: Songs & Albums -->
                    <div class="main-column">
                        <!-- Popular Songs -->
                        <section class="content-section mb-5">
                            <div class="section-header">
                                <h3 class="section-title">Popular Tracks</h3>
                            </div>
                            <table class="songs-table">
                                <tbody id="topSongsList">
                                    <!-- Songs will be injected here -->
                                </tbody>
                            </table>
                        </section>

                        <!-- Discography -->
                        <section class="content-section mb-5">
                            <div class="section-header">
                                <h3 class="section-title">Discography</h3>
                            </div>
                            <div class="albums-grid" id="albumsGrid">
                                <!-- Albums will be injected here -->
                            </div>
                        </section>
                    </div>

                    <!-- Right Column: About -->
                    <div class="sidebar-column">
                        <section class="content-section">
                            <div class="section-header">
                                <h3 class="section-title">About</h3>
                            </div>
                            <div class="about-card">
                                <p class="about-bio" id="artistBio">No biography available for this artist.</p>
                                <button class="btn-more" id="btnReadMore">Read More</button>
                                <div class="artist-genres mt-4" id="artistGenres">
                                    <!-- Genres will be injected here -->
                                </div>
                            </div>
                        </section>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<?php include_once 'musicplayer.php'; ?>

<style>
    /* Modern Artist Page Styles */
    .artist-hero-section {
        position: relative;
        height: 450px;
        display: flex;
        align-items: flex-end;
        padding: 40px 0;
        overflow: hidden;
        background: #121212;
    }

    .artist-hero-bg {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        z-index: 0;
        background-size: cover;
        background-position: center 20%;
        filter: brightness(0.6);
    }

    .artist-hero-overlay {
        position: absolute;
        bottom: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(transparent 0%, rgba(5, 5, 7, 0.8) 70%, rgba(5, 5, 7, 1) 100%);
        z-index: 1;
    }

    .artist-hero-content {
        position: relative;
        z-index: 2;
        display: flex;
        align-items: center;
        gap: 32px;
        width: 100%;
    }

    .artist-avatar-wrapper {
        flex-shrink: 0;
    }

    .artist-avatar-main {
        width: 240px;
        height: 240px;
        border-radius: 50%;
        object-fit: cover;
        box-shadow: 0 12px 40px rgba(0, 0, 0, 0.5);
        border: 2px solid rgba(255, 255, 255, 0.1);
    }

    .artist-info-hero {
        flex: 1;
    }

    .verified-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        color: #3d91ff;
        font-weight: 600;
        font-size: 14px;
        margin-bottom: 8px;
    }

    .artist-name-hero {
        font-size: 96px;
        font-weight: 900;
        margin: 0 0 16px 0;
        letter-spacing: normal;
        line-height: 1.1;
        color: white;
    }

    .artist-stats-hero {
        display: flex;
        align-items: center;
        gap: 12px;
        color: rgba(255, 255, 255, 0.8);
        font-weight: 500;
        font-size: 16px;
    }

    .meta-dot {
        width: 4px;
        height: 4px;
        background: rgba(255, 255, 255, 0.3);
        border-radius: 50%;
    }

    .artist-actions-hero {
        display: flex;
        align-items: center;
        gap: 16px;
    }

    .btn-play-hero-artist {
        width: 56px;
        height: 56px;
        border-radius: 50%;
        background: #ff7a18;
        border: none;
        color: white;
        font-size: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        box-shadow: 0 8px 20px rgba(255, 122, 24, 0.3);
    }

    .btn-play-hero-artist:hover {
        transform: scale(1.08);
        background: #ff8a28;
    }

    .btn-follow-hero {
        background: transparent;
        border: 1px solid rgba(255, 255, 255, 0.3);
        color: white;
        padding: 8px 24px;
        border-radius: 20px;
        font-weight: 600;
        font-size: 14px;
        text-transform: uppercase;
        letter-spacing: 1px;
        transition: all 0.3s;
    }

    .btn-follow-hero:hover {
        border-color: white;
        background: rgba(255, 255, 255, 0.1);
    }

    .btn-follow-hero.following {
        background: white;
        color: black;
        border-color: white;
    }

    /* Content Layout */
    .artist-grid-layout {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 40px;
        margin-top: 20px;
    }

    .section-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 24px;
    }

    .section-title {
        font-size: 24px;
        font-weight: 700;
        color: white;
        margin: 0;
    }

    /* Songs List */
    .songs-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0 8px;
    }

    .song-row {
        background: rgba(255, 255, 255, 0.02);
        border-radius: 8px;
        transition: all 0.2s;
        cursor: pointer;
    }

    .song-row:hover {
        background: rgba(255, 255, 255, 0.08);
    }

    .song-row td {
        padding: 12px 16px;
        color: #b3b3b3;
        font-size: 14px;
    }

    .song-row td:first-child {
        border-radius: 8px 0 0 8px;
        width: 50px;
        text-align: center;
    }

    .song-row td:last-child {
        border-radius: 0 8px 8px 0;
        text-align: right;
    }

    .song-row:hover .song-index {
        display: none;
    }

    .song-row:hover .play-icon-row {
        display: block;
    }

    .play-icon-row {
        display: none;
        color: #ff7a18;
    }

    .song-info-cell {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .song-img {
        width: 40px;
        height: 40px;
        border-radius: 4px;
        object-fit: cover;
    }

    .song-name {
        color: white;
        font-weight: 500;
        display: block;
    }

    .song-plays {
        font-size: 13px;
    }

    /* Albums Grid */
    .albums-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(230px, 1fr));
        gap: 25px;
    }

    .album-card {
        background: rgba(255, 255, 255, 0.03);
        padding: 16px;
        border-radius: 12px;
        transition: all 0.3s;
        cursor: pointer;
        border: 1px solid rgba(255, 255, 255, 0.05);
        width: 320px;
       
    }

    .album-card:hover {
        background: rgba(255, 255, 255, 0.08);
        transform: translateY(-4px);
    }

    .album-cover-wrapper {
        position: relative;
        aspect-ratio: 1;
        margin-bottom: 12px;
        border-radius: 8px;
        overflow: hidden;
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.3);
    }

    .album-cover {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .album-title {
        color: white;
        font-weight: 600;
        font-size: 15px;
        margin-bottom: 4px;
        letter-spacing: 0.3px;
        white-space: normal;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .album-year {
        color: #b3b3b3;
        font-size: 13px;
    }

    /* About Card */
    .about-card {
        background: linear-gradient(135deg, rgba(255, 255, 255, 0.05) 0%, rgba(255, 255, 255, 0.02) 100%);
        border-radius: 16px;
        padding: 32px;
        border: 1px solid rgba(255, 255, 255, 0.1);
        position: relative;
        overflow: hidden;
    }

    .about-bio {
        font-size: 15px;
        line-height: 1.6;
        color: #d1d1d1;
        margin-bottom: 24px;
        display: -webkit-box;
        -webkit-line-clamp: 4;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .about-bio.expanded {
        display: block;
    }

    .btn-more {
        background: none;
        border: none;
        color: white;
        font-weight: 700;
        font-size: 12px;
        text-transform: uppercase;
        padding: 0;
        cursor: pointer;
    }

    @media (max-width: 1200px) {
        .artist-grid-layout {
            grid-template-columns: 1fr;
        }
        .artist-name-hero {
            font-size: 72px;
        }
    }

    @media (max-width: 768px) {
        .artist-hero-section {
            height: auto;
            padding-top: 80px;
        }
        .artist-hero-content {
            flex-direction: column;
            text-align: center;
        }
        .artist-avatar-main {
            width: 180px;
            height: 180px;
        }
        .artist-name-hero {
            font-size: 48px;
            letter-spacing: -2px;
        }
        .artist-actions-hero {
            justify-content: center;
        }
    }
</style>

<script>
    const API_BASE = 'http://localhost:5000/api/artists';
    const artistId = new URLSearchParams(window.location.search).get('id');

    if (!artistId) {
        window.location.href = 'index.php';
    }

    const formatCount = (num) => {
        if (!num) return '0';
        if (num >= 1000000) return (num / 1000000).toFixed(1) + 'M';
        if (num >= 1000) return (num / 1000).toFixed(1) + 'K';
        return num;
    };

    async function loadArtistProfile() {
        try {
            const [profileRes, songsRes, albumsRes] = await Promise.all([
                fetch(`${API_BASE}/${artistId}`),
                fetch(`${API_BASE}/${artistId}/songs`),
                fetch(`${API_BASE}/${artistId}/albums`)
            ]);

            const profileData = await profileRes.json();
            const songsData = await songsRes.json();
            const albumsData = await albumsRes.json();

            if (profileData.success) {
                const artist = profileData.artist;
                
                // Update Hero
                document.getElementById('artistName').textContent = artist.artist_name;
                document.getElementById('artistFollowers').textContent = `${formatCount(artist.total_followers)} followers`;
                document.getElementById('artistPlays').textContent = `${formatCount(artist.total_plays)} plays`;
                document.getElementById('artistBio').textContent = artist.bio || "No biography available for this artist.";
                
                const profileImg = artist.profile_image 
                    ? `http://localhost:5000/images/artist_profile_image/${artist.profile_image}` 
                    : `https://ui-avatars.com/api/?name=${encodeURIComponent(artist.artist_name)}&background=random&size=300`;
                document.getElementById('artistImage').src = profileImg;

                if (artist.is_verified) {
                    document.getElementById('verifiedBadge').style.display = 'flex';
                }

                // Update Hero Background
                const heroBg = document.getElementById('artistHeroBg');
                if (artist.cover_image) {
                    heroBg.style.backgroundImage = `url('http://localhost:5000/images/artist_cover_image/${artist.cover_image}')`;
                } else {
                    heroBg.style.backgroundImage = `url('${profileImg}')`;
                    heroBg.style.filter = 'brightness(0.4) blur(40px)';
                }

                // Render Genres
                const genreCont = document.getElementById('artistGenres');
                if (artist.genres) {
                    genreCont.innerHTML = artist.genres.split(',').map(g => `<span class="genre-tag-artist">${g.trim()}</span>`).join('');
                }

                // Render Songs
                const songsCont = document.getElementById('topSongsList');
                if (songsData.success && songsData.songs.length > 0) {
                    songsCont.innerHTML = songsData.songs.map((song, i) => `
                        <tr class="song-row" onclick="window.setQueue(JSON.parse('${JSON.stringify(songsData.songs).replace(/'/g, "\\'")}'), ${i})">
                            <td class="text-center" style="width: 50px;">
                                <span class="song-index">${i + 1}</span>
                                <i class="fas fa-play play-icon-row"></i>
                            </td>
                            <td>
                                <div class="song-info-cell">
                                    <img src="http://localhost:5000/images/song_covers/${song.cover_image}" alt="" class="song-img" onerror="this.src='https://ui-avatars.com/api/?name=Music&background=1a1a2e&color=ff7a18&size=80'">
                                    <div>
                                        <span class="song-name">${song.song_title}</span>
                                        <span class="song-plays text-muted">${formatCount(song.total_plays)} plays</span>
                                    </div>
                                </div>
                            </td>
                            <td class="d-none d-md-table-cell text-muted">${song.album_title || 'Single'}</td>
                            <td class="text-end text-muted">${song.duration || '3:45'}</td>
                        </tr>
                    `).join('');
                    
                    // Set top song for hero button
                    document.getElementById('playTopSong').onclick = () => window.setQueue(songsData.songs, 0);
                } else {
                    songsCont.innerHTML = '<tr><td colspan="4" class="text-muted py-4">No tracks found.</td></tr>';
                }

                // Render Albums
                const albumsCont = document.getElementById('albumsGrid');
                if (albumsData.success && albumsData.albums.length > 0) {
                    albumsCont.innerHTML = albumsData.albums.map(album => `
                        <div class="album-card" onclick="window.location.href='album_detail.php?id=${album.album_id}'">
                            <div class="album-cover-wrapper">
                                <img src="http://localhost:5000/images/album_cover_image/${album.cover_image}" alt="${album.album_title}" class="album-cover" onerror="this.src='https://ui-avatars.com/api/?name=Album&background=1a1a2e&color=ff7a18&size=200'">
                            </div>
                            <div class="album-title text-truncate">${album.album_title}</div>
                            <div class="album-year">${album.release_year || ''} • ${album.album_type || 'Album'}</div>
                        </div>
                    `).join('');
                } else {
                    albumsCont.innerHTML = '<p class="text-muted">No albums released yet.</p>';
                }

                // Read More Logic
                const bioEl = document.getElementById('artistBio');
                const btnReadMore = document.getElementById('btnReadMore');
                if (bioEl.scrollHeight > 100) {
                    btnReadMore.style.display = 'block';
                    btnReadMore.onclick = () => {
                        bioEl.classList.toggle('expanded');
                        btnReadMore.textContent = bioEl.classList.contains('expanded') ? 'Show Less' : 'Read More';
                    };
                } else {
                    btnReadMore.style.display = 'none';
                }

                // UI Final Prep
                document.getElementById('loadingState').style.display = 'none';
                document.getElementById('artistContent').style.display = 'block';
            }
        } catch (error) {
            console.error('Error loading artist profile:', error);
            document.getElementById('loadingState').innerHTML = '<p class="text-danger">Failed to load content.</p>';
        }
    }

    // Follow Logic
    const btnFollow = document.getElementById('btnFollow');
    let isFollowing = false;

    async function checkFollowStatus() {
        if (!window.authToken) return;
        try {
            const response = await fetch(`${window.API_BASE}/api/users/follow-status?following_id=${artistId}&following_type=artist`, {
                headers: {
                    'Authorization': `Bearer ${window.authToken}`
                }
            });
            const data = await response.json();
            if (data.success) {
                isFollowing = data.isFollowing;
                updateFollowButton();
            }
        } catch (error) {
            console.error('Error checking follow status:', error);
        }
    }

    function updateFollowButton() {
        if (isFollowing) {
            btnFollow.textContent = 'Following';
            btnFollow.classList.add('following');
        } else {
            btnFollow.textContent = 'Follow';
            btnFollow.classList.remove('following');
        }
    }

    btnFollow.onclick = async () => {
        if (!window.isLoggedIn) {
            window.location.href = 'login.php';
            return;
        }

        const endpoint = isFollowing ? 'unfollow' : 'follow';
        const method = 'POST';

        try {
            const response = await fetch(`${window.API_BASE}/api/users/${endpoint}`, {
                method: method,
                headers: {
                    'Content-Type': 'application/json',
                    'Authorization': `Bearer ${window.authToken}`
                },
                body: JSON.stringify({
                    following_id: artistId,
                    following_type: 'artist'
                })
            });

            const data = await response.json();
            if (data.success) {
                isFollowing = !isFollowing;
                updateFollowButton();
                
                // Update follower count in UI
                const followerCountEl = document.getElementById('artistFollowers');
                let count = parseInt(followerCountEl.textContent.replace(/,/g, ''));
                if (isFollowing) count++;
                else count--;
                followerCountEl.textContent = `${formatCount(count)} followers`;

                if (window.toast) {
                    window.toast.success(data.message);
                }
            } else {
                if (window.toast) {
                    window.toast.error(data.message);
                }
            }
        } catch (error) {
            console.error(`Error during ${endpoint}:`, error);
            if (window.toast) {
                window.toast.error(`Failed to ${endpoint} artist`);
            }
        }
    };

    function initArtistDetail() {
        loadArtistProfile();
        checkFollowStatus();
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initArtistDetail);
    } else {
        initArtistDetail();
    }
</script>

<?php
include 'layout-end.php'; 
include 'footer.php'; ?>
