<?php
$page_title = "Songs - SoundSphere";
include 'header.php';
include 'check_session.php';
include 'layout-start.php';
?>

<link rel="stylesheet" href="css/song.css">
<?php include 'sidebar.php'; ?>

<div class="main-content" id="mainContent">
    <?php include 'navbar.php'; ?>

    <div class="container-fluid py-4">
        <div class="px-3 px-md-4">
            <div class="songs-container">
                <!-- Header Section -->
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h2 class="fw-bold gradient-text mb-1">My Music Library</h2>
                        <p class="text-secondary mb-0">Discover and manage all your songs in one place.</p>
                    </div>

                    <div class="view-controls">
                        <button id="tableViewBtn" class="view-btn" title="Table View">
                            <i class="fas fa-list"></i>
                        </button>
                        <button id="cardViewBtn" class="view-btn" title="Grid View">
                            <i class="fas fa-th-large"></i>
                        </button>
                    </div>
                </div>

                <!-- Songs Content -->
                <div id="songsContainer">
                    <!-- Content will be injected by js/songs.js -->
                </div>
            </div>
        </div>
    </div>
</div>

<script src="js/songs.js"></script>

<?php 
include_once 'musicplayer.php';
include 'layout-end.php';
include 'footer.php'; 
?>

