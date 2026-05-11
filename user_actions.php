<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['user_id'])) { die("Please login first."); }
$user_id = $_SESSION['user_id'];

// --- 1. HANDLE CANCELLATION & RETURN/EXCHANGE ---
if (isset($_POST['submit_request'])) {
    $order_id = $_POST['order_id'];
    $type = $_POST['req_type']; // Cancel, Return, Exchange
    $reason_sub = $conn->real_escape_string($_POST['reason_subject']);
    $reason_msg = $conn->real_escape_string($_POST['reason_details']);

    // Prevent duplicate requests
    $check = $conn->query("SELECT * FROM order_requests WHERE order_id='$order_id' AND request_type='$type'");
    if ($check->num_rows > 0) {
        echo "<script>alert('You have already submitted a request for this order.'); window.location.href='track_order.php';</script>";
        exit();
    }

    $sql = "INSERT INTO order_requests (order_id, user_id, request_type, reason_subject, reason_details) 
            VALUES ('$order_id', '$user_id', '$type', '$reason_sub', '$reason_msg')";
    
    if ($conn->query($sql)) {
        // If cancellation, update order status immediately to 'Cancelled' (Optional, or wait for admin approval)
        // For now, we mark status as 'Pending Cancellation' in admin view, or let admin decide.
        // Let's just notify user.
        echo "<script>alert('Request Submitted Successfully!'); window.location.href='track_order.php';</script>";
    } else {
        echo "Error: " . $conn->error;
    }
}

// --- 2. HANDLE REVIEWS ---
if (isset($_POST['submit_review'])) {
    $pid = $_POST['product_id'];
    $rating = $_POST['rating'];
    $comment = $conn->real_escape_string($_POST['comment']);

    $sql = "INSERT INTO reviews (product_id, user_id, rating, comment) VALUES ('$pid', '$user_id', '$rating', '$comment')";
    if ($conn->query($sql)) {
        echo "<script>alert('Review Published!'); window.location.href='track_order.php';</script>";
    }
}
?>