<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user'])) {
    header("Location: ../login.php");
    exit();
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title : 'Artist Dashboard'; ?></title>
    <script>
        window.isLoggedIn = <?php echo isset($_SESSION['user']) ? 'true' : 'false'; ?>;
        window.userData = <?php echo isset($_SESSION['user']) ? json_encode($_SESSION['user']) : 'null'; ?>;
        window.authToken = '<?php echo isset($_SESSION['token']) ? $_SESSION['token'] : ''; ?>';
        window.API_BASE = 'http://localhost:5000';
    </script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-4.0.0.js"></script>
    <script src="../js/toast.js"></script>
    <link rel="stylesheet" href="../css/toast.css">
    <link rel="stylesheet" href="Artist css/artist.css">
    <link rel="stylesheet" href="Artist css/song.css">
    <link rel="stylesheet" href="Artist css/album.css">
    <link rel="stylesheet" href="Artist css/cursor.css">
    <link rel="stylesheet" href="Artist css/wave.css">
    <link rel="stylesheet" href="Artist css/layout.css">
    <link rel="stylesheet" href="/soundsphere_frountend-main/Admin/Admin css/add_album.css">
    <link rel="stylesheet" href="/soundsphere_frountend-main/Admin/Admin css/add_playlist.css">
    <link rel="stylesheet" href="/soundsphere_frountend-main/Admin/Admin css/add_song.css">
</head>

