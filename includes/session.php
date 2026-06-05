<?php
session_start();

// Prevent browser from caching admin pages
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
header("Expires: 0");

if (!isset($_SESSION['admin_username'])) {
    header("Location: ../logs/login.php");
    exit();
}
?>