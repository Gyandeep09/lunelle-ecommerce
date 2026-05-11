<?php include 'admin_header.php'; 
if(isset($_POST['update_settings'])) {
    $ship = $_POST['shipping']; $tax = $_POST['tax']; $free = $_POST['free_threshold']; $fee = $_POST['platform_fee'];
    $conn->query("UPDATE settings SET shipping_charge='$ship', tax_rate='$tax', free_shipping_threshold='$free', platform_fee='$fee' WHERE id=1");
    echo "<script>alert('Settings Updated');</script>";
}
?>
<div class="container-fluid">
    <h2 class="fw-bold mb-4">Global Site Settings</h2>
    <div class="card p-4" style="max-width: 700px;">
        <form method="POST">
            <div class="row g-3">
                <div class="col-md-6 mb-3"><label class="fw-bold">Shipping Charge (₹)</label><input type="number" name="shipping" value="<?php echo $settings['shipping_charge']; ?>" class="form-control"></div>
                <div class="col-md-6 mb-3"><label class="fw-bold">Platform Fee (₹)</label><input type="number" name="platform_fee" value="<?php echo $settings['platform_fee']; ?>" class="form-control"></div>
                <div class="col-md-6 mb-3"><label class="fw-bold">Free Shipping Above (₹)</label><input type="number" name="free_threshold" value="<?php echo $settings['free_shipping_threshold']; ?>" class="form-control"></div>
                <div class="col-md-6 mb-3"><label class="fw-bold">Tax Rate (%)</label><input type="number" step="0.01" name="tax" value="<?php echo $settings['tax_rate']; ?>" class="form-control"></div>
            </div>
            <button type="submit" name="update_settings" class="btn btn-primary mt-3 px-5">Save Configuration</button>
        </form>
    </div>
</div>
<?php include 'admin_footer.php'; ?>