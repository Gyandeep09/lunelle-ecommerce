<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
if(!isset($_SESSION['admin_logged_in'])) { header("Location: login.php"); exit(); }
include '../db_connect.php'; 

// Fetch site settings once for global use
$settings = $conn->query("SELECT * FROM settings WHERE id=1")->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LUNELLE | Admin Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://pro.fontawesome.com/releases/v5.10.0/css/all.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        :root { --primary: #088178; --sidebar-bg: #1a1a1a; --bg-light: #f8f9fa; }
        body { font-family: 'Inter', sans-serif; background: var(--bg-light); overflow-x: hidden; }
        #sidebar { width: 260px; min-height: 100vh; background: var(--sidebar-bg); position: fixed; transition: 0.3s; z-index: 1000; }
        #sidebar .nav-link { color: #adb5bd; padding: 12px 25px; margin: 4px 15px; border-radius: 8px; transition: 0.2s; }
        #sidebar .nav-link:hover, #sidebar .nav-link.active { background: var(--primary); color: white; }
        #sidebar .nav-link i { width: 25px; margin-right: 10px; }
        #main-content { margin-left: 260px; width: calc(100% - 260px); transition: 0.3s; padding: 40px; }
        .card { border: none; border-radius: 15px; box-shadow: 0 4px 20px rgba(0,0,0,0.05); }
        .btn-primary { background: var(--primary); border: none; padding: 10px 20px; border-radius: 8px; font-weight: 600; }
        @media (max-width: 991px) { #sidebar { margin-left: -260px; } #sidebar.active { margin-left: 0; } #main-content { margin-left: 0; width: 100%; } }
        /* Add this to your <style> section to remove manual resizing */
textarea {
    resize: none; /* Removes the manual length increaser handle */
    overflow-y: auto; /* Ensures scrollbar appears if text exceeds box */
}
    </style>
</head>
<body>
<div class="d-flex">
    <nav id="sidebar">
        <div class="p-4 text-center"><h3 class="text-white fw-bold">LUNELLE</h3><span class="text-muted small">ADMIN PANEL</span></div>
        <ul class="nav flex-column">
    <li><a href="dashboard.php" class="nav-link"><i class="fas fa-chart-line"></i> Dashboard</a></li>
    <li><a href="manage_orders.php" class="nav-link"><i class="fas fa-shipping-fast"></i> Manage Orders</a></li>
    <li><a href="view_products.php" class="nav-link"><i class="fas fa-boxes"></i> Inventory</a></li>
    <li><a href="add_product.php" class="nav-link"><i class="fas fa-plus-circle"></i> Add Product</a></li>
    <li><a href="manage_pages.php" class="nav-link"><i class="fas fa-file-alt"></i> Manage Pages</a></li>
    <li><a href="settings.php" class="nav-link"><i class="fas fa-cog"></i> Site Settings</a></li>
    <li><a href="manage_coupons.php" class="nav-link"><i class="fas fa-ticket-alt"></i> Manage Coupons</a></li>
    <li class="mt-5"><a href="../index.php" target="_blank" class="nav-link text-info"><i class="fas fa-eye"></i> View Site</a></li>
    <li><a href="logout.php" class="nav-link text-danger"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
    </ul>
    </nav>
    <div id="main-content">