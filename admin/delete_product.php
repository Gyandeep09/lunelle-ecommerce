<?php
session_start();
include '../db_connect.php';
if(!isset($_SESSION['admin_logged_in'])) { header("Location: login.php"); exit(); }

if(isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // Optional: Delete the image file from server folder too
    // $res = $conn->query("SELECT image_main FROM products WHERE product_id=$id");
    // $row = $res->fetch_assoc();
    // unlink("../" . $row['image_main']); 

    $sql = "DELETE FROM products WHERE product_id = $id";

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Product Deleted!'); window.location.href='view_products.php';</script>";
    } else {
        echo "Error deleting record: " . $conn->error;
    }
}
?>