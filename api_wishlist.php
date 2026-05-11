<?php
session_start();
include 'db_connect.php';
header('Content-Type: application/json');

if(!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'login_required']);
    exit();
}

$uid = $_SESSION['user_id'];
$pid = $_POST['product_id'];

// Check if item exists in wishlist
$check = $conn->query("SELECT * FROM wishlist WHERE user_id=$uid AND product_id=$pid");

if($check->num_rows > 0) {
    $conn->query("DELETE FROM wishlist WHERE user_id=$uid AND product_id=$pid");
    echo json_encode(['status' => 'removed']);
} else {
    $conn->query("INSERT INTO wishlist (user_id, product_id) VALUES ($uid, $pid)");
    echo json_encode(['status' => 'added']);
}
?>