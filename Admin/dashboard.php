<?php
$page_title = "Dashboard - Admin Panel";
include 'check_session.php';
include 'header.php';
include '../layout-start.php';
?>

<?php include 'sidebar.php'; ?>

<!-- Main Content -->
<div class="main-content" id="mainContent">
    <?php include 'navbar.php'; ?>

    <!-- Dashboard Content -->
    <div class="container-fluid py-4">
        <div class="px-3 px-md-4">
            <!-- Page Header -->
            <div class="mb-4">
                <h2 class="text-white fw-bold mb-1">
                    <span class="gradient-text">Dashboard Overview</span>
                </h2>
                <p class="text-secondary mb-0">Welcome back! Here's what's happening with your music platform today.</p>
            </div>

            <!-- Dashboard Cards -->
            <div class="row g-3 g-md-4 mb-5">
                <!-- Card 1 - Total Users -->
                <div class="col-12 col-sm-6 col-lg-3">
                    <div class="dashboard-card rounded-4 p-3 p-md-4 position-relative shadow-sm">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div class="card-icon rounded-3 d-flex align-items-center justify-content-center"
                                style="background: rgba(255, 122, 24, 0.15);">
                                <i class="fas fa-users" style="color: #ff7a18; font-size: 24px;"></i>
                            </div>
                            <span id="userGrowth" class="percentage badge rounded-pill px-2 px-md-3 py-2"
                                style="background: rgba(34, 197, 94, 0.15); color: #22C55E;">+0%</span>
                        </div>
                        <h2 id="totalUsers" class="card-value fw-bold text-white mb-1">...</h2>
                        <p class="text-secondary mb-0">Total Users</p>
                    </div>
                </div>

                <!-- Card 2 - Total Songs -->
                <div class="col-12 col-sm-6 col-lg-3">
                    <div class="dashboard-card rounded-4 p-3 p-md-4 position-relative shadow-sm">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div class="card-icon rounded-3 d-flex align-items-center justify-content-center"
                                style="background: rgba(143, 75, 255, 0.15);">
                                <i class="fas fa-music" style="color: #8f4bff; font-size: 24px;"></i>
                            </div>
                            <span id="songGrowth" class="percentage badge rounded-pill px-2 px-md-3 py-2"
                                style="background: rgba(34, 197, 94, 0.15); color: #22C55E;">+0%</span>
                        </div>
                        <h2 id="totalSongs" class="card-value fw-bold text-white mb-1">...</h2>
                        <p class="text-secondary mb-0">Total Songs</p>
                    </div>
                </div>

                <!-- Card 3 - Albums -->
                <div class="col-12 col-sm-6 col-lg-3">
                    <div class="dashboard-card rounded-4 p-3 p-md-4 position-relative shadow-sm">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div class="card-icon rounded-3 d-flex align-items-center justify-content-center"
                                style="background: rgba(38, 183, 242, 0.15);">
                                <i class="fas fa-compact-disc" style="color: #26b7f2; font-size: 24px;"></i>
                            </div>
                            <span id="albumGrowth" class="percentage badge rounded-pill px-2 px-md-3 py-2"
                                style="background: rgba(34, 197, 94, 0.15); color: #22C55E;">+0%</span>
                        </div>
                        <h2 id="totalAlbums" class="card-value fw-bold text-white mb-1">...</h2>
                        <p class="text-secondary mb-0">Total Albums</p>
                    </div>
                </div>

                <!-- Card 4 - Playlists -->
                <div class="col-12 col-sm-6 col-lg-3">
                    <div class="dashboard-card rounded-4 p-3 p-md-4 position-relative shadow-sm">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div class="card-icon rounded-3 d-flex align-items-center justify-content-center"
                                style="background: rgba(255, 79, 109, 0.15);">
                                <i class="fas fa-list" style="color: #ff4f6d; font-size: 24px;"></i>
                            </div>
                            <span id="playlistGrowth" class="percentage badge rounded-pill px-2 px-md-3 py-2"
                                style="background: rgba(34, 197, 94, 0.15); color: #22C55E;">+0%</span>
                        </div>
                        <h2 id="totalPlaylists" class="card-value fw-bold text-white mb-1">...</h2>
                        <p class="text-secondary mb-0">Total Playlists</p>
                    </div>
                </div>
            </div>

            <!-- Recent Activity Section -->
            <div class="row g-4">
                <div class="col-lg-8">
                    <div class="dashboard-card rounded-4 p-4">
                        <div class="activity-header">
                            <h3>Recent Activity</h3>
                        </div>
                        <div id="recentActivityList">
                            <div class="text-center py-5">
                                <i class="fas fa-spinner fa-spin text-secondary" style="font-size: 24px;"></i>
                                <p class="text-secondary mt-2 mb-0">Loading activity...</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="dashboard-card rounded-4 p-4">
                        <h5 class="text-white mb-4 fw-semibold">
                            <i class="fas fa-fire me-2" style="color: #ff4f6d;"></i>
                            Top Songs
                        </h5>
                        <div id="topSongsList" class="d-flex flex-column gap-3">
                            <div class="text-center py-5">
                                <i class="fas fa-spinner fa-spin text-secondary" style="font-size: 24px;"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .activity-list {
        background: rgba(30, 41, 59, 0.8);
        border-radius: 16px;
        padding: 1.5rem;
        border: 1px solid rgba(255, 255, 255, 0.1);
    }

    .activity-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1.5rem;
    }

    .activity-header h3 {
        font-size: 18px;
        font-weight: 700;
        color: white;
        margin: 0;
    }

    .view-all {
        color: #f97316;
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
    }

    .view-all:hover {
        text-decoration: underline;
    }

    .activity-item {
        display: flex;
        gap: 1rem;
        padding: 1rem 0;
        border-bottom: 1px solid rgba(255, 255, 255, 0.05);
    }

    .activity-item:last-child {
        border-bottom: none;
    }

    .activity-icon {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        font-size: 16px;
        color: white;
    }

    .activity-content {
        flex: 1;
    }

    .activity-text {
        color: #e2e8f0;
        font-size: 14px;
        margin-bottom: 0.25rem;
    }

    .activity-time {
        color: #64748b;
        font-size: 12px;
    }
</style>

<script>
    const API_BASE = 'http://localhost:5000/api';

    $(document).ready(function() {
        loadDashboardStats();
        loadRecentActivity();
        loadTopSongs();
    });

    function loadDashboardStats() {
        $.ajax({
            url: API_BASE + '/admin/analytics/overview',
            type: 'GET',
            xhrFields: { withCredentials: true },
            success: function(response) {
                if (response.success) {
                    const stats = response.data;
                    
                    // Update Values
                    updateStatCard('totalUsers', 'userGrowth', stats.users.total_users, 12); // Mock growth for now
                    updateStatCard('totalSongs', 'songGrowth', stats.songs.total_songs, 8);
                    updateStatCard('totalAlbums', 'albumGrowth', stats.albums.total_albums, 5);
                    updateStatCard('totalPlaylists', 'playlistGrowth', stats.total_playlists, 15);
                }
            },
            error: function() {
                // Fallback to static if API fails
                $('#totalUsers').text('0');
                $('#totalSongs').text('0');
                $('#totalAlbums').text('0');
                $('#totalPlaylists').text('0');
            }
        });
    }

    function updateStatCard(valueId, growthId, value, growth) {
        $(`#${valueId}`).text((value || 0).toLocaleString());
        
        const growthEl = $(`#${growthId}`);
        const growthVal = parseFloat(growth || 0);
        const isPositive = growthVal >= 0;
        
        growthEl.text((isPositive ? '+' : '') + growthVal + '%');
        
        if (isPositive) {
            growthEl.css({
                'background': 'rgba(34, 197, 94, 0.15)',
                'color': '#22C55E'
            });
        } else {
            growthEl.css({
                'background': 'rgba(239, 68, 68, 0.15)',
                'color': '#EF4444'
            });
        }
    }

    function loadRecentActivity() {
        $.ajax({
            url: API_BASE + '/admin/activity-logs',
            type: 'GET',
            xhrFields: { withCredentials: true },
            success: function(response) {
                if (response.success && response.data) {
                    const logs = response.data;
                    const activityList = $('#recentActivityList');
                    activityList.empty();

                    if (logs.length === 0) {
                        activityList.html('<p class="text-secondary text-center py-4">No recent activity</p>');
                        return;
                    }

                    const html = logs.slice(0, 5).map(log => {
                        let icon = 'fa-info-circle';
                        let color = '#8f4bff';
                        
                        if (log.action_type === 'create') { icon = 'fa-plus-circle'; color = '#22C55E'; }
                        else if (log.action_type === 'delete') { icon = 'fa-trash'; color = '#ff4f6d'; }
                        else if (log.action_type === 'update') { icon = 'fa-edit'; color = '#26b7f2'; }

                        const timeAgo = formatTimeAgo(log.created_at);

                        return `
                            <div class="activity-item">
                                <div class="activity-icon" style="background: ${color}26; color: ${color};">
                                    <i class="fas ${icon}"></i>
                                </div>
                                <div class="activity-content">
                                    <div class="activity-text">
                                        <span class="text-white fw-semibold">${log.username || 'System'}</span> 
                                        ${log.description}
                                    </div>
                                    <div class="activity-time">${timeAgo}</div>
                                </div>
                            </div>
                        `;
                    }).join('');
                    activityList.html(html);
                }
            },
            error: function() {
                $('#recentActivityList').html('<p class="text-danger text-center py-4">Failed to load activity</p>');
            }
        });
    }

    function loadTopSongs() {
        $.ajax({
            url: API_BASE + '/admin/songs?sort=plays&limit=5',
            type: 'GET',
            xhrFields: { withCredentials: true },
            success: function(response) {
                if (response.success && response.data) {
                    const songs = response.data;
                    const songsList = $('#topSongsList');
                    songsList.empty();

                    const html = songs.map(song => {
                        const cover = song.cover_image 
                            ? `http://localhost:5000/images/song_covers/${song.cover_image}`
                            : 'https://images.unsplash.com/photo-1514525253161-7a46d19cd819?w=400';

                        return `
                            <div class="d-flex align-items-center gap-3">
                                <img src="${cover}" class="rounded-3" style="width: 48px; height: 48px; object-fit: cover;">
                                <div class="flex-grow-1">
                                    <h6 class="text-white mb-0 text-truncate" style="max-width: 150px;">${song.song_title}</h6>
                                    <small class="text-secondary">${song.artist_name || 'Unknown Artist'}</small>
                                </div>
                                <div class="text-end">
                                    <div class="text-white small fw-bold">${(song.total_plays || 0).toLocaleString()}</div>
                                    <small class="text-secondary" style="font-size: 10px;">Plays</small>
                                </div>
                            </div>
                        `;
                    }).join('');
                    songsList.html(html);
                }
            },
            error: function() {
                $('#topSongsList').html('<p class="text-danger text-center">Failed to load top songs</p>');
            }
        });
    }

    function formatTimeAgo(date) {
        const seconds = Math.floor((new Date() - new Date(date)) / 1000);
        let interval = seconds / 31536000;
        if (interval > 1) return Math.floor(interval) + " years ago";
        interval = seconds / 2592000;
        if (interval > 1) return Math.floor(interval) + " months ago";
        interval = seconds / 86400;
        if (interval > 1) return Math.floor(interval) + " days ago";
        interval = seconds / 3600;
        if (interval > 1) return Math.floor(interval) + " hours ago";
        interval = seconds / 60;
        if (interval > 1) return Math.floor(interval) + " minutes ago";
        return Math.floor(seconds) + " seconds ago";
    }
</script>

<?php include '../musicplayer.php'; ?>
<?php include 'footer.php'; ?>
