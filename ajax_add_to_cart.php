<?php
session_start();
include 'db_connect.php';

if(isset($_POST['product_id'])) {
    $p_id = $_POST['product_id'];
    $user_id = $_SESSION['user_id'] ?? null;
    $p_size = "One Size"; // Default for accessories
    $p_qty = 1;

    if (!$user_id) { echo json_encode(['status' => 'login_required']); exit(); }

    // Check existing
    $check = $conn->query("SELECT * FROM cart WHERE user_id='$user_id' AND product_id='$p_id' AND size='$p_size'");
    if ($check->num_rows > 0) {
        $conn->query("UPDATE cart SET quantity = quantity + 1 WHERE user_id='$user_id' AND product_id='$p_id' AND size='$p_size'");
    } else {
        $conn->query("INSERT INTO cart (user_id, product_id, size, quantity) VALUES ('$user_id', '$p_id', '$p_size', '$p_qty')");
    }
    echo json_encode(['status' => 'success']);
}
?>