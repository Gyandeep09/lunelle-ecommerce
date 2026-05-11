<?php include 'admin_header.php'; 

// 1. ADD COUPON
if(isset($_POST['add_coupon'])) {
    $code = strtoupper($conn->real_escape_string($_POST['code']));
    $type = $_POST['type'];
    $val = $_POST['value'];
    $min = $_POST['min_order'];
    $exp = $_POST['expiry'];
    
    $conn->query("INSERT INTO coupons (code, discount_type, discount_value, min_order_amount, expiry_date) VALUES ('$code', '$type', '$val', '$min', '$exp')");
    echo "<script>alert('Coupon Created Successfully!');</script>";
}

// 2. DELETE COUPON
if(isset($_GET['del'])) {
    $id = $_GET['del'];
    $conn->query("DELETE FROM coupons WHERE id=$id");
    echo "<script>window.location.href='manage_coupons.php';</script>";
}
?>

<div class="container-fluid">
    <h2 class="fw-bold mb-4">Coupon Management</h2>
    <div class="row">
        <div class="col-md-4">
            <div class="card p-4 border-0 shadow-sm">
                <h5 class="fw-bold mb-3">Create New Coupon</h5>
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Coupon Code</label>
                        <input type="text" name="code" class="form-control" placeholder="e.g. WINTER50" required>
                    </div>
                    <div class="row">
                        <div class="col-6 mb-3">
                            <label class="form-label">Type</label>
                            <select name="type" class="form-select">
                                <option value="percent">Percentage (%)</option>
                                <option value="fixed">Fixed Amount (₹)</option>
                            </select>
                        </div>
                        <div class="col-6 mb-3">
                            <label class="form-label">Value</label>
                            <input type="number" name="value" class="form-control" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Min. Order Amount (Price Range)</label>
                        <input type="number" name="min_order" class="form-control" value="0">
                        <small class="text-muted">Coupon valid only if cart total exceeds this.</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Expiry Date</label>
                        <input type="date" name="expiry" class="form-control" required>
                    </div>
                    <button type="submit" name="add_coupon" class="btn btn-primary w-100">Create Coupon</button>
                </form>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card p-4 border-0 shadow-sm">
                <h5 class="fw-bold mb-3">Active Coupons</h5>
                <table class="table table-hover align-middle">
                    <thead class="bg-light">
                        <tr><th>Code</th><th>Discount</th><th>Min Spend</th><th>Expires</th><th>Action</th></tr>
                    </thead>
                    <tbody>
                        <?php 
                        $res = $conn->query("SELECT * FROM coupons ORDER BY expiry_date DESC");
                        while($row = $res->fetch_assoc()): 
                            $is_expired = (strtotime($row['expiry_date']) < time());
                            // FIX: Handle both 'id' and 'coupon_id' or missing key
                            $cid = isset($row['id']) ? $row['id'] : (isset($row['coupon_id']) ? $row['coupon_id'] : 0);
                        ?>
                        <tr class="<?php echo $is_expired ? 'text-muted' : ''; ?>">
                            <td class="fw-bold"><?php echo $row['code']; ?></td>
                            <td><?php echo $row['discount_type']=='percent' ? $row['discount_value'].'%' : '₹'.$row['discount_value']; ?></td>
                            <td>₹<?php echo number_format($row['min_order_amount']); ?></td>
                            <td><?php echo date('d M Y', strtotime($row['expiry_date'])); ?></td>
                            <td>
                                <a href="manage_coupons.php?del=<?php echo $cid; ?>" class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php include 'admin_footer.php'; ?>