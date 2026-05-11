<?php 
session_start();
include 'db_connect.php'; 
include 'header.php'; 

// FIX 3: Initialize Variables
$discount_amount = 0;
$coupon_msg = "";
$subtotal = 0;
$tax_amount = 0;
$grand_total = 0;
$cart_items = [];

// --- 1. HANDLE REMOVE ITEM ---
if (isset($_GET['remove'])) {
    $remove_id = $_GET['remove'];
    if(isset($_SESSION['user_id'])) {
        $conn->query("DELETE FROM cart WHERE cart_id = '$remove_id'");
    } else {
        if(isset($_SESSION['cart'])) {
            foreach($_SESSION['cart'] as $key => $value) {
                if($value['cart_id'] == $remove_id) {
                    unset($_SESSION['cart'][$key]);
                    $_SESSION['cart'] = array_values($_SESSION['cart']); 
                }
            }
        }
    }
    echo "<script>window.location.href='cart.php';</script>"; 
    exit();
}

// --- 2. FETCH ADMIN SETTINGS ---
$settings_sql = "SELECT * FROM settings WHERE id=1";
$settings_res = $conn->query($settings_sql);
$settings = $settings_res->fetch_assoc();

$shipping_charge = $settings['shipping_charge'] ?? 50;
$free_ship_limit = $settings['free_shipping_threshold'] ?? 1000;
$tax_rate = $settings['tax_rate'] ?? 0; 

// --- 4. FETCH CART ITEMS FIRST (To calc subtotal for coupon) ---
if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    $sql = "SELECT c.cart_id, c.quantity, c.size, p.product_id, p.name, p.price, p.image_main 
            FROM cart c 
            JOIN products p ON c.product_id = p.product_id 
            WHERE c.user_id = $user_id";
    $result = $conn->query($sql);
    while($row = $result->fetch_assoc()) {
        $cart_items[] = $row;
        $subtotal += ($row['price'] * $row['quantity']);
    }
} else {
    if(isset($_SESSION['cart'])) {
        foreach($_SESSION['cart'] as $item) {
            $cart_items[] = $item;
            $subtotal += ($item['price'] * $item['quantity']);
        }
    }
}

// --- 3. HANDLE COUPON (UPDATED) ---
if (isset($_POST['apply_coupon'])) {
    if($_POST['apply_coupon'] == 'remove') {
        unset($_SESSION['applied_coupon']);
        $coupon_msg = "<span style='color:orange;'>Coupon Removed.</span>";
    } else {
        $code = $conn->real_escape_string($_POST['coupon_code']);
        $cpn_sql = "SELECT * FROM coupons WHERE code='$code' AND status=1 AND expiry_date >= CURDATE()";
        $cpn_res = $conn->query($cpn_sql);
        
        if ($cpn_res->num_rows > 0) {
            $coupon = $cpn_res->fetch_assoc();
            // Validate against newly calculated subtotal
            if($subtotal >= $coupon['min_order_amount']) {
                $_SESSION['applied_coupon'] = $coupon; 
                $coupon_msg = "<span style='color:green;'>Coupon Applied!</span>";
            } else {
                 $coupon_msg = "<span style='color:red;'>Cart total must be ₹".$coupon['min_order_amount']." to use this coupon.</span>";
            }
        } else {
            $coupon_msg = "<span style='color:red;'>Invalid Coupon</span>";
        }
    }
}

// --- 5. CALCULATE TOTALS ---
if (isset($_SESSION['applied_coupon'])) {
    $cpn = $_SESSION['applied_coupon'];
    if ($subtotal >= $cpn['min_order_amount']) {
        if ($cpn['discount_type'] == 'percent') {
            $discount_amount = ($subtotal * $cpn['discount_value']) / 100;
        } else {
            $discount_amount = $cpn['discount_value'];
        }
    } else {
         unset($_SESSION['applied_coupon']); 
    }
}

// --- HANDLE QUANTITY UPDATE ---
if(isset($_POST['update_qty_id'])) {
    $qid = $_POST['update_qty_id'];
    $qval = $_POST['qty_val'];
    $conn->query("UPDATE cart SET quantity='$qval' WHERE cart_id='$qid'");
    exit(); 
}

// --- FETCH ALL COUPONS ---
$all_coupons = $conn->query("SELECT * FROM coupons WHERE status=1 AND expiry_date >= CURDATE()");

// Final Calcs
$final_shipping = ($subtotal >= $free_ship_limit || $subtotal == 0) ? 0 : $shipping_charge;
$tax_amount = ($subtotal - $discount_amount) * ($tax_rate / 100);
$grand_total = ($subtotal - $discount_amount) + $final_shipping + $tax_amount;

$_SESSION['checkout_totals'] = [
    'subtotal' => $subtotal,
    'discount' => $discount_amount,
    'shipping' => $final_shipping,
    'tax' => $tax_amount,
    'grand_total' => $grand_total
];
?>

<style>
    .remove-btn { color: #ff4757; font-size: 18px; transition: all 0.3s ease; display: inline-block; padding: 5px; border-radius: 50%; }
    .remove-btn:hover { color: #d63031; background-color: #ffe0e3; transform: scale(1.2) rotate(90deg); box-shadow: 0 0 10px rgba(255, 71, 87, 0.2); }
    .dynamic-link { display: inline-block; font-family: 'Spartan', sans-serif; font-size: 14px; font-weight: 600; color: #088178; text-decoration: none; position: relative; margin-top: 15px; transition: 0.3s; }
    .dynamic-link:after { content: ''; width: 0%; height: 2px; background: #088178; position: absolute; bottom: -4px; left: 0; transition: 0.3s; }
    .dynamic-link:hover:after { width: 100%; }
    .dynamic-link:hover { color: #066660; letter-spacing: 0.5px; }
    
    /* TOAST OVERRIDE */
    #toast-box {
        visibility: hidden; min-width: 250px; background-color: rgba(255, 255, 255, 0.95);
        color: #000; text-align: left; border-radius: 4px; padding: 12px 15px;
        position: fixed; z-index: 10000; right: 30px; bottom: 30px; font-size: 13px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.15); border: 1px solid #e1e1e1;
        display: flex; align-items: center; justify-content: space-between; opacity: 0; transition: opacity 0.3s, bottom 0.3s;
    }
    #toast-box.show { visibility: visible; opacity: 1; bottom: 50px; }
    .toast-close { color: #999; cursor: pointer; font-size: 16px; margin-left: 10px; }
</style>

<div id="toast-box">
    <span id="toast-msg">Notification</span>
    <i class="fas fa-times toast-close" onclick="hideToast()"></i>
</div>

<section id="page-header" class="about-header">
    <h2>#cart</h2>
    <p>Add your coupon code & SAVE upto 70%!</p>
</section>

<section id="cart" class="section-p1">
    <table width="100%">
        <thead>
            <tr>
                <td>Action</td>
                <td>Image</td>
                <td>Product</td>
                <td>Price</td>
                <td>Quantity</td>
                <td>Subtotal</td>
            </tr>
        </thead>
        <tbody>
            <?php if(count($cart_items) > 0): ?>
                <?php foreach ($cart_items as $item): 
                    $line_total = $item['price'] * $item['quantity'];
                ?>
                <tr id="cart-row-<?php echo $item['cart_id']; ?>" style="transition: all 0.5s ease;">
                    <td>
                        <a href="javascript:void(0);" onclick="removeItem(<?php echo $item['cart_id']; ?>)" style="color:#333; font-size:20px; text-decoration:none;">
                            <i class="fas fa-minus"></i>
                        </a>
                    </td>
                    <td><img src="<?php echo $item['image_main'] ?? $item['image']; ?>" alt=""></td>
                    <td><?php echo $item['name']; ?> <br><small>Size: <?php echo $item['size']; ?></small></td>
                    <td>₹<?php echo number_format($item['price']); ?></td>
                    <td>
                        <input type="number" value="<?php echo $item['quantity']; ?>" min="1" 
                               onchange="updateQuantity(<?php echo $item['cart_id']; ?>, this.value)" 
                               style="width: 60px; padding: 5px;">
                    </td>
                    <td>₹<?php echo number_format($line_total); ?></td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6" style="text-align:center; padding: 30px;">
                        <h4>Your cart is empty!</h4>
                        <a href="shop.php" class="dynamic-link">← Continue Shopping</a>
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</section>

<section id="cart-add" class="section-p1">
    <div id="coupon">
        <h3>Apply Coupon</h3>
        <div style="position:relative;">
            <form method="POST" class="d-flex" style="display:flex; gap:10px;">
                <input type="text" name="coupon_code" placeholder="Enter Your Coupon" value="<?php echo isset($_SESSION['applied_coupon']) ? $_SESSION['applied_coupon']['code'] : ''; ?>">
                <?php if(isset($_SESSION['applied_coupon'])): ?>
                    <button class="normal" type="submit" name="apply_coupon" value="remove" style="background:#ff4757;">Remove</button>
                <?php else: ?>
                    <button class="normal" type="submit" name="apply_coupon">Apply</button>
                <?php endif; ?>
            </form>
            <a href="javascript:void(0);" onclick="toggleCouponList()" style="font-size:12px; color:#088178; text-decoration:underline; margin-top:5px; display:block;">View Available Coupons</a>
            
            <div id="coupon-list" style="display:none; position:absolute; background:#fff; border:1px solid #ddd; padding:15px; width:100%; z-index:100; box-shadow:0 10px 20px rgba(0,0,0,0.1); border-radius:5px;">
                <h5 style="font-size:14px; margin-bottom:10px;">Available Coupons</h5>
                <?php 
                if($all_coupons->num_rows > 0): 
                    while($c = $all_coupons->fetch_assoc()):
                        $needed = $c['min_order_amount'] - $subtotal;
                        $is_eligible = ($needed <= 0);
                ?>
                    <div style="padding:10px; border-bottom:1px solid #eee; <?php echo !$is_eligible ? 'opacity:0.6;' : ''; ?>">
                        <strong style="color:#088178;"><?php echo $c['code']; ?></strong> 
                        <span style="font-size:12px;">(<?php echo $c['discount_type']=='percent' ? $c['discount_value'].'%' : '₹'.$c['discount_value']; ?> OFF)</span>
                        <?php if($is_eligible): ?>
                            <br><small style="color:green; cursor:pointer;" onclick="fillCoupon('<?php echo $c['code']; ?>')">Click to Apply</small>
                        <?php else: ?>
                            <br><small style="color:#d63031;">Add products worth ₹<?php echo $needed; ?> more</small>
                        <?php endif; ?>
                    </div>
                <?php endwhile; else: ?>
                    <p style="font-size:12px;">No active coupons available.</p>
                <?php endif; ?>
            </div>
        </div>
        <?php echo $coupon_msg; ?>
    </div>

    <div id="subtotal">
        <h3>Cart Totals</h3>
        <table>
            <tr>
                <td>Cart Subtotal</td>
                <td>₹<?php echo number_format($subtotal, 2); ?></td>
            </tr>
            <?php if($discount_amount > 0): ?>
            <tr>
                <td>Discount</td>
                <td style="color:green;">- ₹<?php echo number_format($discount_amount, 2); ?></td>
            </tr>
            <?php endif; ?>
            <tr>
                <td>Shipping</td>
                <td><?php echo ($final_shipping == 0) ? "Free" : "₹" . number_format($final_shipping, 2); ?></td>
            </tr>
            <tr>
                <td>Tax (<?php echo $tax_rate; ?>%)</td>
                <td>₹<?php echo number_format($tax_amount, 2); ?></td>
            </tr>
            <tr>
                <td><strong>Total</strong></td>
                <td><strong>₹<?php echo number_format($grand_total, 2); ?></strong></td>
            </tr>
        </table>
        
        <?php if($grand_total > 0): ?>
            <button class="normal" onclick="window.location.href='checkout.php'">Proceed to Checkout</button>
        <?php endif; ?>
    </div>
</section>

<script>
    function toggleCouponList() {
        var list = document.getElementById("coupon-list");
        list.style.display = (list.style.display === "none") ? "block" : "none";
    }
    function fillCoupon(code) {
        document.querySelector('input[name="coupon_code"]').value = code;
        toggleCouponList();
    }
    function updateQuantity(cartId, qty) {
        if(qty < 1) return;
        var formData = new FormData();
        formData.append('update_qty_id', cartId);
        formData.append('qty_val', qty);
        fetch('cart.php', { method: 'POST', body: formData }).then(() => window.location.reload()); 
    }
    function removeItem(cartId) {
        if(confirm('Remove item?')) {
            var row = document.getElementById('cart-row-' + cartId);
            row.style.opacity = '0';
            row.style.transform = 'translateX(50px)';
            setTimeout(function(){ window.location.href = 'cart.php?remove=' + cartId; }, 500); 
            showToast("🗑️ Item Removed");
        }
    }
    function showToast(message) {
        var toast = document.getElementById("toast-box");
        var msg = document.getElementById("toast-msg");
        if(toast && msg) {
            msg.innerText = message; 
            toast.className = "show"; 
            setTimeout(function(){ toast.className = toast.className.replace("show", ""); }, 3000); 
        }
    }
    function hideToast() {
        var toast = document.getElementById("toast-box");
        if(toast) toast.className = toast.className.replace("show", ""); 
    }
</script>
<?php include 'footer.php'; ?>