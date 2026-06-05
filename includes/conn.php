<?php
$server   = "localhost";
$username = "root";
$password = "";
$dbname   = "db_2ne1";

$tbl_admins  = "admins";
$tbl_members = "members";
$tbl_albums  = "albums";
$tbl_songs   = "songs";
$tbl_events  = "events";
$tbl_legacy  = "legacy";
$tbl_photos  = "photos";
$tbl_member_stats   = 'member_stats';
$tbl_member_trivia  = 'member_trivia';
$tbl_member_socials = 'member_socials';
$tbl_timeline       = 'timeline';
$tbl_messages = 'messages';

$conn = mysqli_connect($server, $username, $password, $dbname)
    or die("Cannot connect to database.");

mysqli_set_charset($conn, "utf8mb4");
?>