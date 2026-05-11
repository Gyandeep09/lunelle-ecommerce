<?php include 'admin_header.php'; 

// 1. HANDLE STATUS UPDATE
if(isset($_POST['update_status'])) {
    $oid = $_POST['order_id'];
    $status = $_POST['status'];
    $conn->query("UPDATE orders SET order_status='$status' WHERE order_id='$oid'");
    echo "<script>alert('Order Status Updated!');</script>";
}

// 2. HANDLE REQUEST ACTION
if(isset($_POST['handle_request'])) {
    $req_id = $_POST['req_id'];
    $action = $_POST['action']; 
    $conn->query("UPDATE order_requests SET request_status='$action' WHERE request_id='$req_id'");
    
    if($action == 'Approved') {
        $r = $conn->query("SELECT order_id, request_type FROM order_requests WHERE request_id='$req_id'")->fetch_assoc();
        if($r['request_type'] == 'Cancel') {
            $conn->query("UPDATE orders SET order_status='Cancelled' WHERE order_id='".$r['order_id']."'");
        }
    }
    echo "<script>alert('Request Processed!');</script>";
}

// 3. FETCH ORDERS
$status_filter = "";
if(isset($_GET['sort_status']) && $_GET['sort_status'] != '') {
    $status_filter = "WHERE o.order_status = '".$conn->real_escape_string($_GET['sort_status'])."'";
}

// Using LEFT JOIN for addresses in case an old order has deleted address data
$orders = $conn->query("SELECT o.*, u.full_name, a.address_line_1, a.address_line_2, a.city, a.state, a.pincode, a.phone 
                        FROM orders o 
                        JOIN users u ON o.user_id = u.user_id 
                        LEFT JOIN user_addresses a ON o.address_id = a.address_id 
                        $status_filter 
                        ORDER BY o.order_date DESC");
?>

<div class="container-fluid">
    <h2 class="fw-bold mb-4">Order Management</h2>

    <div class="card p-4 mb-4 border-0 shadow-sm">
        <h5 class="fw-bold text-danger">⚠️ Pending Requests (Cancel/Return)</h5>
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead><tr><th>Order ID</th><th>User ID</th><th>Type</th><th>Reason</th><th>Details</th><th>Action</th></tr></thead>
                <tbody>
                    <?php 
                    $reqs = $conn->query("SELECT * FROM order_requests WHERE request_status='Pending'");
                    if($reqs->num_rows == 0) echo "<tr><td colspan='6' class='text-center text-muted'>No pending requests</td></tr>";
                    while($row = $reqs->fetch_assoc()): ?>
                    <tr>
                        <td>#<?php echo $row['order_id']; ?></td>
                        <td>User #<?php echo $row['user_id']; ?></td>
                        <td><span class="badge bg-warning text-dark"><?php echo $row['request_type']; ?></span></td>
                        <td><?php echo $row['reason_subject']; ?></td>
                        <td><small><?php echo $row['reason_details']; ?></small></td>
                        <td>
                            <form method="POST" class="d-flex gap-2">
                                <input type="hidden" name="req_id" value="<?php echo $row['request_id']; ?>">
                                <button type="submit" name="handle_request" value="1" class="btn btn-sm btn-success">Approve</button>
                                <input type="hidden" name="action" value="Approved">
                                <button type="submit" onclick="this.form.action.value='Rejected'" name="handle_request" value="1" class="btn btn-sm btn-danger">Reject</button>
                            </form>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="card p-4 border-0 shadow-sm">
        <div class="d-flex justify-content-between mb-3">
            <h5 class="fw-bold">All Orders</h5>
            <form method="GET">
                <select name="sort_status" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">Filter by Status</option>
                    <option value="Pending" <?php if(isset($_GET['sort_status']) && $_GET['sort_status']=='Pending') echo 'selected'; ?>>Pending</option>
                    <option value="Processing" <?php if(isset($_GET['sort_status']) && $_GET['sort_status']=='Processing') echo 'selected'; ?>>Processing</option>
                    <option value="Shipped" <?php if(isset($_GET['sort_status']) && $_GET['sort_status']=='Shipped') echo 'selected'; ?>>Shipped</option>
                    <option value="Delivered" <?php if(isset($_GET['sort_status']) && $_GET['sort_status']=='Delivered') echo 'selected'; ?>>Delivered</option>
                    <option value="Cancelled" <?php if(isset($_GET['sort_status']) && $_GET['sort_status']=='Cancelled') echo 'selected'; ?>>Cancelled</option>
                </select>
            </form>
        </div>
        
        <table class="table align-middle table-hover">
            <thead class="bg-light">
                <tr><th>Order No</th><th>Date</th><th>Customer</th><th>Total</th><th>Status</th><th>Action</th></tr>
            </thead>
            <tbody>
                <?php while($o = $orders->fetch_assoc()): ?>
                <tr>
                    <td><strong><?php echo $o['order_number']; ?></strong></td>
                    <td><?php echo date("d M Y", strtotime($o['order_date'])); ?></td>
                    <td><?php echo $o['full_name']; ?><br><small class="text-muted"><?php echo $o['phone'] ?? ''; ?></small></td>
                    <td>₹<?php echo number_format($o['final_amount']); ?></td>
                    <td>
                        <span class="badge bg-<?php echo ($o['order_status']=='Delivered')?'success':(($o['order_status']=='Cancelled')?'danger':'info'); ?>">
                            <?php echo $o['order_status']; ?>
                        </span>
                    </td>
                    <td>
                        <div class="d-flex gap-2">
                            <form method="POST" class="d-flex">
                                <input type="hidden" name="order_id" value="<?php echo $o['order_id']; ?>">
                                <select name="status" class="form-select form-select-sm me-2" style="width:110px;">
                                    <option value="Pending" <?php if($o['order_status']=='Pending') echo 'selected'; ?>>Pending</option>
                                    <option value="Processing" <?php if($o['order_status']=='Processing') echo 'selected'; ?>>Processing</option>
                                    <option value="Shipped" <?php if($o['order_status']=='Shipped') echo 'selected'; ?>>Shipped</option>
                                    <option value="Delivered" <?php if($o['order_status']=='Delivered') echo 'selected'; ?>>Delivered</option>
                                    <option value="Cancelled" <?php if($o['order_status']=='Cancelled') echo 'selected'; ?>>Cancelled</option>
                                </select>
                                <button type="submit" name="update_status" class="btn btn-sm btn-primary" title="Update Status"><i class="fas fa-save"></i></button>
                            </form>
                            
                            <button class="btn btn-sm btn-info text-white" data-bs-toggle="modal" data-bs-target="#orderModal<?php echo $o['order_id']; ?>" title="View Full Details"><i class="fas fa-eye"></i></button>
                        </div>

                        <div class="modal fade" id="orderModal<?php echo $o['order_id']; ?>" tabindex="-1" aria-hidden="true">
                          <div class="modal-dialog modal-lg"> <div class="modal-content">
                              <div class="modal-header bg-light">
                                <h5 class="modal-title fw-bold">Order #<?php echo $o['order_number']; ?> Details</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                              </div>
                              <div class="modal-body">
                                <div class="row mb-4">
                                    <div class="col-md-6">
                                        <h6 class="fw-bold text-primary">Shipping & Customer Info</h6>
                                        <p class="mb-1"><strong>Name:</strong> <?php echo $o['full_name']; ?></p>
                                        <p class="mb-1"><strong>Phone:</strong> <?php echo $o['phone'] ?? 'N/A'; ?></p>
                                        <p class="mb-1"><strong>Address:</strong><br>
                                           <?php echo $o['address_line_1'] ?? ''; ?>, <?php echo $o['address_line_2'] ?? ''; ?><br>
                                           <?php echo $o['city'] ?? ''; ?>, <?php echo $o['state'] ?? ''; ?> - <?php echo $o['pincode'] ?? ''; ?></p>
                                    </div>
                                    <div class="col-md-6">
                                        <h6 class="fw-bold text-primary">Payment Info</h6>
                                        <p class="mb-1"><strong>Method:</strong> <?php echo $o['payment_method']; ?></p>
                                        <p class="mb-1"><strong>Status:</strong> 
                                            <span class="badge bg-<?php echo ($o['payment_status']=='Paid')?'success':'warning'; ?>">
                                                <?php echo $o['payment_status']; ?>
                                            </span>
                                        </p>
                                        <p class="mb-1"><strong>Order Date:</strong> <?php echo date("F j, Y, g:i a", strtotime($o['order_date'])); ?></p>
                                    </div>
                                </div>

                                <h6 class="fw-bold text-primary mb-3">Order Items</h6>
                                <div class="table-responsive">
                                    <table class="table table-sm table-bordered align-middle">
                                        <thead class="bg-light"><tr><th>Image</th><th>Product Name</th><th>Size</th><th>Price</th><th>Qty</th><th>Total</th></tr></thead>
                                        <tbody>
                                            <?php 
                                            // FETCH ITEMS FOR THIS SPECIFIC ORDER
                                            $oid_for_items = $o['order_id'];
                                            // Join with products table to get current image handle deleted products
                                            $i_sql = "SELECT oi.*, p.image_main FROM order_items oi LEFT JOIN products p ON oi.product_id = p.product_id WHERE oi.order_id = '$oid_for_items'";
                                            $i_res = $conn->query($i_sql);
                                            while($item = $i_res->fetch_assoc()):
                                                // Check if image exists, add '../' because admin is in subfolder
                                                $img_path = !empty($item['image_main']) ? '../' . $item['image_main'] : '../image/products/default_placeholder.jpg';
                                                $is_deleted = empty($item['image_main']);
                                            ?>
                                            <tr>
                                                <td width="60"><img src="<?php echo $img_path; ?>" style="width: 50px; height: 50px; object-fit: cover; border-radius: 4px; opacity: <?php echo $is_deleted?0.5:1; ?>;"></td>
                                                <td>
                                                    <?php echo $item['product_name']; ?>
                                                    <?php if($is_deleted): ?><br><small class="text-danger">(Item Unavailable)</small><?php endif; ?>
                                                </td>
                                                <td><?php echo $item['size']; ?></td>
                                                <td>₹<?php echo number_format($item['price']); ?></td>
                                                <td><?php echo $item['quantity']; ?></td>
                                                <td><strong>₹<?php echo number_format($item['total']); ?></strong></td>
                                            </tr>
                                            <?php endwhile; ?>
                                        </tbody>
                                    </table>
                                </div>

                                <div class="row justify-content-end mt-3">
                                    <div class="col-md-5 text-end">
                                        <p class="mb-1">Subtotal: ₹<?php echo number_format($o['total_amount'] ?? 0); ?></p>
                                        <p class="mb-1">Tax / Fees: ₹<?php echo number_format($o['tax_amount'] ?? 0); ?></p>
                                        <p class="mb-1 pb-2 border-bottom">Shipping: ₹<?php echo number_format($o['shipping_cost'] ?? 0); ?></p>
                                        <h5 class="fw-bold text-success">Grand Total: ₹<?php echo number_format($o['final_amount']); ?></h5>
                                    </div>
                                </div>

                              </div> <div class="modal-footer bg-light">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                              </div>
                            </div>
                          </div>
                        </div>
                        </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>
<?php include 'admin_footer.php'; ?>