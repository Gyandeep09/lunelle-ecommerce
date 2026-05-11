<?php 
session_start();
include 'db_connect.php'; 
include 'header.php'; 

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    echo "<script>window.location.href='login.php';</script>";
    exit();
}

$user_id = $_SESSION['user_id'];
$orders_sql = "SELECT * FROM orders WHERE user_id = '$user_id' ORDER BY order_date DESC";
$orders = $conn->query($orders_sql);
?>

<style>
    .track-container { padding: 40px 80px; }
    .order-card { background: #fff; border: 1px solid #e1e1e1; border-radius: 8px; padding: 25px; margin-bottom: 30px; box-shadow: 0 5px 15px rgba(0,0,0,0.03); }
    
    .order-header { display: flex; justify-content: space-between; border-bottom: 1px solid #eee; padding-bottom: 15px; margin-bottom: 20px; }
    .oh-left h4 { margin: 0; color: #088178; font-size: 18px; }
    .oh-left span { font-size: 12px; color: #777; }
    .oh-right { text-align: right; }
    .oh-right h4 { margin: 0; font-size: 16px; }

    /* TRACKING BAR */
    .track-bar { display: flex; justify-content: space-between; position: relative; margin: 30px 0; }
    .track-bar::before { content: ''; position: absolute; top: 15px; left: 0; width: 100%; height: 3px; background: #ddd; z-index: 0; }
    
    .step { position: relative; z-index: 1; text-align: center; width: 25%; }
    .step-icon { width: 35px; height: 35px; background: #ddd; border-radius: 50%; margin: 0 auto 10px; display: flex; align-items: center; justify-content: center; color: white; transition: 0.3s; }
    .step-text { font-size: 12px; font-weight: 600; color: #999; }
    
    /* ACTIVE STATE */
    .step.active .step-icon { background: #088178; }
    .step.active .step-text { color: #088178; }
    
    /* Order Items Table */
    .order-items { width: 100%; border-collapse: collapse; margin-top: 15px; }
    .order-items td { padding: 10px; border-bottom: 1px solid #f0f0f0; font-size: 14px; }
    .order-items img { width: 50px; height: 50px; object-fit: cover; border-radius: 4px; }
    .deleted-item { opacity: 0.4; filter: grayscale(100%); }
    /* Modal CSS */
    .prod-modal { display: none; position: fixed; z-index: 10000; left: 0; top: 0; width: 100%; height: 100%; overflow: auto; background-color: rgba(0,0,0,0.6); }
    .prod-modal-content { background-color: #fefefe; margin: 10% auto; padding: 20px; border: 1px solid #888; width: 80%; max-width: 500px; border-radius: 10px; text-align: center; position: relative; }
    .close-mod { position: absolute; top: 10px; right: 20px; font-size: 28px; font-weight: bold; cursor: pointer; }

    @media (max-width: 477px) { .track-container { padding: 20px; } .step-text { display: none; } }
</style>

<section id="page-header" class="about-header">
    <h2>#tracking</h2>
    <p>Track your orders in real-time</p>
</section>
<div id="productViewModal" class="prod-modal">
    <div class="prod-modal-content">
        <span class="close-mod" onclick="document.getElementById('productViewModal').style.display='none'">&times;</span>
        <img id="modImg" src="" style="width: 200px; height: 200px; object-fit: cover; border-radius: 10px; margin-bottom: 15px;">
        <h3 id="modName"></h3>
        <button id="modBtn" class="normal" style="margin-top: 15px;">View Product Details</button>
    </div>
</div>
<div class="track-container">
    <?php if ($orders->num_rows > 0): ?>
        <?php while($ord = $orders->fetch_assoc()): 
            // Determine Status Index
            $status = $ord['order_status']; // Pending, Processing, Shipped, Delivered
            $s_index = 0;
            if($status == 'Processing') $s_index = 1;
            if($status == 'Shipped') $s_index = 2;
            if($status == 'Delivered') $s_index = 3;
        ?>
            <div class="order-card">
                <div class="order-header">
                    <div class="oh-left">
                        <h4><?php echo $ord['order_number']; ?></h4>
                        <span>Placed on: <?php echo date("d M Y, h:i A", strtotime($ord['order_date'])); ?></span>
                        <div style="border-top:1px solid #eee; padding-top:15px; margin-top:15px; text-align:right;">
    
    <?php 
    // Check if any request exists
    $req_check = $conn->query("SELECT * FROM order_requests WHERE order_id='".$ord['order_id']."'");
    $has_req = $req_check->fetch_assoc();
    ?>

    <?php if($status == 'Pending'): ?>
        <?php if(!$has_req): ?>
            <button onclick="openRequestModal('<?php echo $ord['order_id']; ?>', 'Cancel')" class="normal" style="background:#ff4757; color:white; border:none; padding:8px 15px; border-radius:4px; cursor:pointer;">Cancel Order</button>
        <?php else: ?>
            <span style="color:#ff4757;">Request Pending: <?php echo $has_req['request_type']; ?></span>
        <?php endif; ?>
    <?php endif; ?>

    <?php if($status == 'Delivered'): ?>
        <?php if(!$has_req): ?>
            <button onclick="openRequestModal('<?php echo $ord['order_id']; ?>', 'Return')" class="normal" style="background:#ffa502; color:white; border:none; padding:8px 15px; border-radius:4px; cursor:pointer; margin-right:10px;">Return</button>
            <button onclick="openRequestModal('<?php echo $ord['order_id']; ?>', 'Exchange')" class="normal" style="background:#2ed573; color:white; border:none; padding:8px 15px; border-radius:4px; cursor:pointer;">Exchange</button>
        <?php else: ?>
            <span style="color:#ffa502;">Request Status: <?php echo $has_req['request_status']; ?> (<?php echo $has_req['request_type']; ?>)</span>
        <?php endif; ?>
        
        <button onclick="toggleReviewPanel('<?php echo $ord['order_id']; ?>')" style="margin-left:10px; background:none; border:1px solid #088178; color:#088178; padding:7px 15px; border-radius:4px; cursor:pointer;">Write Review</button>
        
        <div id="review-panel-<?php echo $ord['order_id']; ?>" style="display:none; text-align:left; margin-top:15px; background:#f9f9f9; padding:15px; border-radius:8px;">
            <h6>Rate Products in this Order:</h6>
            <?php 
            // Re-fetch items for review links
            $items_rev = $conn->query("SELECT * FROM order_items WHERE order_id='".$ord['order_id']."'");
            while($ir = $items_rev->fetch_assoc()):
            ?>
                <form action="user_actions.php" method="POST" style="margin-bottom:10px; border-bottom:1px solid #ddd; padding-bottom:10px;">
                    <strong style="font-size:13px;"><?php echo $ir['product_name']; ?></strong>
                    <input type="hidden" name="product_id" value="<?php echo $ir['product_id']; ?>">
                    <input type="hidden" name="submit_review" value="1">
                    <div style="margin:5px 0;">
                        <select name="rating" required style="padding:5px;">
                            <option value="5">★★★★★ (5/5)</option>
                            <option value="4">★★★★☆ (4/5)</option>
                            <option value="3">★★★☆☆ (3/5)</option>
                            <option value="2">★★☆☆☆ (2/5)</option>
                            <option value="1">★☆☆☆☆ (1/5)</option>
                        </select>
                    </div>
                    <textarea name="comment" placeholder="Write your review..." required style="width:100%; height:40px; margin-bottom:5px;"></textarea>
                    <button type="submit" style="background:#088178; color:white; border:none; padding:4px 10px; font-size:12px; border-radius:3px;">Submit Review</button>
                </form>
            <?php endwhile; ?>
        </div>
    <?php endif; ?>

</div>
                    </div>
                    <div class="oh-right">
                        <h4>Total: ₹<?php echo number_format($ord['final_amount']); ?></h4>
                        <span style="display:inline-block; padding: 4px 10px; background: #e8f6ea; color: #088178; border-radius: 4px; font-size: 11px; font-weight: 600; margin-top: 5px;">
                            <?php echo strtoupper($status); ?>
                        </span>
                    </div>
                </div>

                <div class="track-bar">
                    <div class="step <?php echo ($s_index >= 0) ? 'active' : ''; ?>">
                        <div class="step-icon"><i class="fas fa-clipboard-list"></i></div>
                        <div class="step-text">Ordered</div>
                    </div>
                    <div class="step <?php echo ($s_index >= 1) ? 'active' : ''; ?>">
                        <div class="step-icon"><i class="fas fa-box-open"></i></div>
                        <div class="step-text">Processing</div>
                    </div>
                    <div class="step <?php echo ($s_index >= 2) ? 'active' : ''; ?>">
                        <div class="step-icon"><i class="fas fa-shipping-fast"></i></div>
                        <div class="step-text">Shipped</div>
                    </div>
                    <div class="step <?php echo ($s_index >= 3) ? 'active' : ''; ?>">
                        <div class="step-icon"><i class="fas fa-check-circle"></i></div>
                        <div class="step-text">Delivered</div>
                    </div>
                </div>

                <table class="order-items">
<?php 
    $oid = $ord['order_id'];
    // FIX: Fetch item details regardless of whether product still exists
    $items_sql = "SELECT * FROM order_items WHERE order_id = '$oid'";
    $items = $conn->query($items_sql);
    
    while($item = $items->fetch_assoc()):
        $pid = $item['product_id'];
        
        // Try to find current product details
        $prod_check = $conn->query("SELECT image_main, name FROM products WHERE product_id='$pid'");
        $prod_exists = ($prod_check->num_rows > 0);
        $prod_data = $prod_exists ? $prod_check->fetch_assoc() : null;

        // LOGIC: Use live data if exists, otherwise fallback or placeholder
        // Note: order_items table usually stores product_name snapshots, so use that.
        $display_name = $item['product_name']; 
        $display_img = ($prod_exists) ? $prod_data['image_main'] : 'image/products/default_placeholder.jpg'; // Ensure this image exists
        $img_opacity = ($prod_exists) ? '1' : '0.5'; // Translucent if deleted
?>
    <tr>
        <td width="60">
            <img src="<?php echo $display_img; ?>" 
                 style="width: 60px; height: 60px; object-fit: cover; border-radius: 5px; cursor: pointer; opacity: <?php echo $img_opacity; ?>;"
                 onclick="viewProductModal('<?php echo $display_img; ?>', '<?php echo addslashes($display_name); ?>', '<?php echo $pid; ?>', <?php echo $prod_exists ? 'true' : 'false'; ?>)">
        </td>
        <td>
            <strong><?php echo $display_name; ?></strong> 
            <?php if(!$prod_exists): ?> <span style="font-size:10px; color:red;">(Discontinued)</span> <?php endif; ?>
            <br>
            <span style="font-size:12px; color:#555;">Size: <?php echo $item['size']; ?> | Qty: <?php echo $item['quantity']; ?></span>
        </td>
        <td align="right">₹<?php echo number_format($item['total']); ?></td>
    </tr>
<?php endwhile; ?>
                </table>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <div style="text-align: center; padding: 40px;">
            <h3>You haven't placed any orders yet.</h3>
            <a href="shop.php" class="normal" style="margin-top: 20px; display: inline-block;">Start Shopping</a>
        </div>
    <?php endif; ?>
</div>
<div id="reqModal" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); z-index:9999;">
    <div style="background:white; width:90%; max-width:400px; margin:100px auto; padding:20px; border-radius:8px; position:relative;">
        <span onclick="document.getElementById('reqModal').style.display='none'" style="position:absolute; right:15px; top:10px; cursor:pointer; font-size:20px;">&times;</span>
        <h4 id="reqTitle">Request</h4>
        <form action="user_actions.php" method="POST">
            <input type="hidden" name="order_id" id="reqOrderId">
            <input type="hidden" name="req_type" id="reqType">
            <input type="hidden" name="submit_request" value="1">
            
            <label style="display:block; margin:10px 0 5px; font-weight:bold;">Reason:</label>
            <select name="reason_subject" class="form-control" style="width:100%; padding:8px; margin-bottom:10px;" required>
                <option value="Changed my mind">Changed my mind</option>
                <option value="Found cheaper elsewhere">Found cheaper elsewhere</option>
                <option value="Size issue">Size issue</option>
                <option value="Defective Product">Defective Product</option>
                <option value="Late Delivery">Late Delivery</option>
                <option value="Other">Other</option>
            </select>
            
            <label style="display:block; margin:5px 0; font-weight:bold;">Detailed Explanation:</label>
            <textarea name="reason_details" placeholder="Please type details here..." style="width:100%; height:80px; padding:8px;" required></textarea>
            
            <button type="submit" style="width:100%; background:#088178; color:white; border:none; padding:12px; margin-top:15px; border-radius:4px; font-weight:bold;">SUBMIT REQUEST</button>
        </form>
    </div>
</div>

<script>
function openRequestModal(oid, type) {
    document.getElementById('reqModal').style.display = 'block';
    document.getElementById('reqOrderId').value = oid;
    document.getElementById('reqType').value = type;
    document.getElementById('reqTitle').innerText = type + " Request";
}
function toggleReviewPanel(oid) {
    var panel = document.getElementById('review-panel-' + oid);
    panel.style.display = (panel.style.display === 'block') ? 'none' : 'block';
}

function viewProductModal(img, name, pid, exists) {
    document.getElementById('productViewModal').style.display = 'block';
    document.getElementById('modImg').src = img;
    document.getElementById('modName').innerText = name;
    var btn = document.getElementById('modBtn');
    if(exists) {
        btn.style.display = 'inline-block';
        btn.onclick = function() { window.location.href = 'sproduct.php?product_id=' + pid; };
    } else {
        btn.style.display = 'none';
    }
}
</script>
<?php include 'footer.php'; ?>