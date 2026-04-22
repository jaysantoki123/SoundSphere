<!-- Sidebar -->
<div class="sidebar" id="sidebar">
    <!-- Logo Section -->
    <div class="d-flex align-items-center gap-3 p-4 mb-3">
        <div class="logo-box">
            <i class="fas fa-music text-white"></i>
        </div>
        <div>
            <h4 class="text-white mb-0 fw-bold">SoundSphere</h4>
            <small class="text-secondary">Music Platform</small>
        </div>
    </div>



    <nav>
        <a href="index.php"
            class="menu-item <?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>">
            <i class="fas fa-home"></i>
            <span>Home</span>
        </a>
        <a href="trending.php"
            class="menu-item <?php echo basename($_SERVER['PHP_SELF']) == 'trending.php' ? 'active' : ''; ?>">
            <i class="fas fa-fire"></i>
            <span>Trending</span>
        </a>
        <a href="album.php"
            class="menu-item <?php echo basename($_SERVER['PHP_SELF']) == 'album.php' ? 'active' : ''; ?>">
            <i class="fas fa-compact-disc"></i>
            <span>Albums</span>
        </a>
        <a href="artists.php"
            class="menu-item <?php echo basename($_SERVER['PHP_SELF']) == 'artist.php' ? 'active' : ''; ?>">
            <i class="fas fa-guitar"></i>
            <span>Artists</span>
        </a>
        <a href="playlist.php"
            class="menu-item <?php echo basename($_SERVER['PHP_SELF']) == 'playlist.php' ? 'active' : ''; ?>">
            <i class="fas fa-list"></i>
            <span>Playlists</span>
        </a>
        <a href="song.php"
            class="menu-item <?php echo basename($_SERVER['PHP_SELF']) == 'song.php' ? 'active' : ''; ?>">
            <i class="fas fa-music"></i>
            <span>Songs</span>
        </a>
        <a href="likedSong.php"
            class="menu-item <?php echo basename($_SERVER['PHP_SELF']) == 'likedSong.php' ? 'active' : ''; ?>">
            <i class="fas fa-heart"></i>
            <span>Liked Songs</span>
        </a>
    </nav>



    <!-- Profile Section -->
    <div class="profile">
        <?php if (isset($_SESSION['user'])): ?>
            <div class="avatar-box">
                <div class="flex-grow-1">
                    <div class="text-white fw-semibold sidebar-name" style="font-size: 16px;"><?php echo $_SESSION['user']['name']; ?></div>
                    <small class="text-secondary sidebar-email"><?php echo $_SESSION['user']['email']; ?></small>
                </div>
            </div>
            <button id="logoutBtn" class="menu-item mt-2 w-100 border-0 bg-transparent text-danger text-start">
                <i class="fas fa-sign-out-alt"></i>
                <span>Logout</span>
            </button>
        <?php else: ?>
            <a href="login.php" class="menu-item">
                <i class="fas fa-sign-in-alt"></i>
                <span>Login / Sign Up</span>
            </a>
            <div class="avatar-box">
                <div class="flex-grow-1">
                    <div class="text-white fw-semibold sidebar-name" style="font-size: 16px;">Guest</div>
                    <small class="text-secondary sidebar-email">Sign in to play music</small>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
   


        $(document).ajaxError(function (event, jqxhr, settings) {
       
            if (jqxhr.status === 401 && settings.url.includes('localhost:5000') && !settings.url.includes('/auth/refresh')) {

                console.log("Access token expired, attempting refresh...");

                $.ajax({
                    url: 'http://localhost:5000/auth/refresh',
                    type: 'POST',
                    xhrFields: { withCredentials: true },
                    success: function () {
                        console.log("Refresh success, retrying original request");
                        // Retry the original request that failed
                        $.ajax(settings);
                    },
                    error: function (xhr) {
                        console.log("Refresh failed, user session lost", xhr.status, xhr.responseText);
                        // Instead of redirecting immediately, we'll just show a toast or log
                        if (window.isLoggedIn) {
                            console.error("Session expired on backend. Status:", xhr.status);
                            if (typeof toast !== 'undefined') {
                                toast.error("Session expired. Please log in again.", "error");
                            }
                            setTimeout(() => {
                                // window.location.href = 'login.php';
                            }, 2000);
                        }
                    }
                });
            }
        });

        // Logout Handling
        $('#logoutBtn').on('click', function () {
            $.ajax({
                url: 'http://localhost:5000/auth/logout',
                type: 'GET',
                xhrFields: {
                    withCredentials: true
                },
                success: function (response) {
                    window.location.href = 'logout.php';
                },
                error: function (xhr) {
                    console.log(xhr.responseJSON);
                }
            });
        });
</script>


<div class="sidebar-overlay" id="sidebarOverlay"></div>
