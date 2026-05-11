<?php
session_start();
include 'db_connect.php';

if(isset($_SESSION['user_id']) && isset($_POST['wishlist_id']) && isset($_POST['folder_id'])) {
    $uid = $_SESSION['user_id'];
    $wid = $_POST['wishlist_id'];
    $fid = $_POST['folder_id'];
    
    // Verify ownership before moving
    $conn->query("UPDATE wishlist SET folder_id = '$fid' WHERE wishlist_id = '$wid' AND user_id = '$uid'");
}

header("Location: wishlist.php");
exit();
?>