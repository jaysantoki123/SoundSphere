<?php 
// List of pages where the music player should NOT be shown
$exclude_pages = ['login.php', 'register.php', 'forgot_password.php' , 'reset_password.php'];
$current_page = basename($_SERVER['PHP_SELF']);

if (!in_array($current_page, $exclude_pages)) {
    include_once 'musicplayer.php';
}
?>
