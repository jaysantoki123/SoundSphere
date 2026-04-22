<!-- Top Navbar -->
<nav class="top-navbar sticky-top">
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center py-3 px-3">
            <button class="btn btn-link text-white p-0" id="toggleSidebar">
                <i class="fas fa-bars fs-4"></i>
            </button>
            <div class="d-flex align-items-center gap-3">

                <?php if (isset($_SESSION['user']['id'])): ?>
                    <div class="dropdown">
                        <button class="btn btn-link text-white p-0 d-flex align-items-center gap-2" type="button"
                            data-bs-toggle="dropdown">
                            <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($_SESSION['user']['name']); ?>&background=8B5CF6&color=fff" alt="User"
                                class="rounded-circle nav-user-img" width="35" height="35">
                            <span class="d-none d-md-inline nav-user-name"><?php echo $_SESSION['user']['name']; ?></span>
                            <i class="fas fa-chevron-down" style="font-size: 12px;"></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end" style="background: #1a1a1a; border: 1px solid rgba(255, 255, 255, 0.1);">
                            <li><a class="dropdown-item text-white" href="profile.php"><i class="fas fa-user me-2"></i>Profile</a></li>
                        
                            <li>
                                <hr class="dropdown-divider" style="border-color: rgba(255, 255, 255, 0.1);">
                            </li>
                            <li><button class="dropdown-item text-danger" id="logoutBtn" onclick="logout()"><i
                                        class="fas fa-sign-out-alt me-2"></i>Logout</button></li>
                            </li>
                        </ul>
                    </div>
                <?php else: ?>
                    <a href="login.php" class="btn btn-primary px-4 py-2" style="background: #ff7a18; border: none; border-radius: 10px; font-weight: 600; color: black;">
                        Login
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>


<script>
    function logout() {

        $.ajax({
            url: 'http://localhost:5000/auth/logout',
            type: 'GET',
            xhrFields: {
                withCredentials: true
            },
            success: function(response) {
                window.location.href = 'logout.php';
            },
            error: function(xhr) {
                console.log(xhr.responseJSON);
            }
        });

    }
</script>
