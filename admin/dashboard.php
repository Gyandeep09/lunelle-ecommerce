<?php include 'admin_header.php'; 
// Fetch stats for the dashboard
$total_products = $conn->query("SELECT count(*) as total FROM products")->fetch_assoc()['total'];
$total_orders = $conn->query("SELECT count(*) as total FROM orders")->fetch_assoc()['total'];
?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">Business Overview</h2>
        <span class="text-muted"><?php echo date('D, d M Y'); ?></span>
    </div>

    <div class="row g-4 mb-5">
        <div class="col-md-4">
            <div class="card p-4 border-0 shadow-sm" style="border-left: 5px solid var(--primary);">
                <h6 class="text-muted small fw-bold">TOTAL INVENTORY</h6>
                <h2 class="fw-bold"><?php echo $total_products; ?></h2>
                <a href="view_products.php" class="text-decoration-none small" style="color: var(--primary);">Manage Stock →</a>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card p-4 border-0 shadow-sm" style="border-left: 5px solid #ffa502;">
                <h6 class="text-muted small fw-bold">ACTIVE ORDERS</h6>
                <h2 class="fw-bold"><?php echo $total_orders; ?></h2>
                <a href="manage_orders.php" class="text-decoration-none small text-warning">View Details →</a>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card p-4 border-0 shadow-sm" style="border-left: 5px solid #ff4757;">
                <h6 class="text-muted small fw-bold">SITE SETTINGS</h6>
                <h2 class="fw-bold"><i class="fas fa-tools"></i></h2>
                <a href="settings.php" class="text-decoration-none small text-danger">Adjust Fees →</a>
            </div>
        </div>
    </div>

    <div class="card p-4 border-0 shadow-sm">
        <h5 class="fw-bold mb-3">Quick Actions</h5>
        <div class="d-flex gap-2">
            <button class="btn btn-primary" onclick="window.location.href='add_product.php'"><i class="fas fa-plus"></i> New Product</button>
            <button class="btn btn-outline-secondary" onclick="window.location.href='manage_pages.php'"><i class="fas fa-file-alt"></i> Edit Content</button>
        </div>
    </div>
</div>

<?php include 'admin_footer.php'; ?>