
<!-- Sidebar -->
<div class="sidebar" id="sidebar">
    <!-- Logo Section -->
    <div class="d-flex align-items-center gap-3 p-4 mb-3">
        <div class="logo-box">
            <i class="fas fa-music text-white"></i>
        </div>
        <div>
            <h4 class="text-white mb-0 fw-bold">Admin Panel</h4>
            <small class="text-secondary">Music Platform</small>
        </div>
    </div>

    <!-- Navigation Menu -->
    <div class="muted-text text-uppercase">Main Menu</div>
    <nav>
        <a href="dashboard.php"
            class="menu-item <?php echo basename($_SERVER['PHP_SELF']) == 'Adm_index.php' ? 'active' : ''; ?>">
            <i class="fas fa-home"></i>
            <span>Dashboard</span>
        </a>
        <a href="users.php"
            class="menu-item <?php echo basename($_SERVER['PHP_SELF']) == 'Users.php' ? 'active' : ''; ?>">
            <i class="fas fa-users"></i>
            <span>Users</span>
        </a>
        <a href="songs.php"
            class="menu-item <?php echo basename($_SERVER['PHP_SELF']) == 'songs.php' ? 'active' : ''; ?>">
            <i class="fas fa-music"></i>
            <span>Songs</span>
        </a>
        <a href="albums.php"
            class="menu-item <?php echo basename($_SERVER['PHP_SELF']) == 'album.php' ? 'active' : ''; ?>">
            <i class="fas fa-compact-disc"></i>
            <span>Albums</span>
        </a>
        <a href="artists.php"
            class="menu-item <?php echo basename($_SERVER['PHP_SELF']) == 'artist.php' ? 'active' : ''; ?>">
            <i class="fas fa-guitar"></i>
            <span>Artists</span>
        </a>
        <a href="playlists.php"
            class="menu-item <?php echo basename($_SERVER['PHP_SELF']) == 'playlist.php' ? 'active' : ''; ?>">
            <i class="fas fa-list"></i>
            <span>Playlists</span>
        </a>
    </nav>


    <!-- Profile Section -->
    <div class="profile">
        <div class="avatar-box">
            <div class="avatar">
                <i class="fas fa-user"></i>
            </div>
            <div class="flex-grow-1">
                <div class="text-white fw-semibold sidebar-name" style="font-size: 16px;">
                    <?php echo $_SESSION['user']['role'] ?></div>
                <small class="text-secondary sidebar-email"><?php echo $_SESSION['user']['email'] ?></small>
            </div>

        </div>
    </div>
</div>




<!-- Sidebar Overlay for Mobile -->
<div class="sidebar-overlay" id="sidebarOverlay"></div>


<script>



    $(document).ready(function () {
        $.ajax({
            url: 'http://localhost:5000/auth/profile',
            type: 'GET',
            xhrFields: { withCredentials: true },
            success: function (response) {
                if (response.profile_picture) {
                    $('.nav-user-img').attr('src', `http://localhost:5000/images/profile_pictures/${response.profile_picture}`);
                } else {
                    $('.nav-user-img').attr(
                        'src',
                        'https://ui-avatars.com/api/?name=' +
                        encodeURIComponent(response.name) +
                        '&background=8B5CF6&color=fff'
                    );
                }
                $('.nav-user-name').text(response.name);
                $('.sidebar-name').text(response.name);
                $('.sidebar-email').text(response.email);
            },
            error: function (err) {
                console.log("Not logged in or session expired via API");
            }
        });

        $(document).ajaxError(function (event, jqxhr, settings) {
            if (jqxhr.status === 401 && !settings.url.includes('/auth/refresh')) {
                console.log("401 Unauthorized detected, calling refresh API...");
                $.ajax({
                    url: 'http://localhost:5000/auth/refresh',
                    type: 'POST',
                    xhrFields: { withCredentials: true },
                    success: function () {
                        console.log("Refresh success, retrying original request");
                        $.ajax(settings);
                    },
                    error: function () {
                        console.log("Refresh failed, redirecting to login");
                        window.location.href = '../login.php';
                    }
                });
            }
        });
    });
</script>
