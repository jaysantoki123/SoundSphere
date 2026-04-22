<?php
// This script assumes a session has already been started (e.g., by header.php).
// It only checks if the user is logged in and redirects if not.

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}
?>
