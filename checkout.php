<?php 
session_start();
include 'db_connect.php'; 

if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }

$set_res = $conn->query("SELECT * FROM settings WHERE id=1");
$settings = $set_res->fetch_assoc();
$shipping_charge = $settings['shipping_charge'];
$free_ship_limit = $settings['free_shipping_threshold'];
$platform_fee = $settings['platform_fee'];

$user_id = $_SESSION['user_id'];
$cart_res = $conn->query("SELECT c.*, p.price, p.discount_percent FROM cart c JOIN products p ON c.product_id = p.product_id WHERE c.user_id = $user_id");

$total_mrp = 0; $total_selling_price = 0; $cart_count = 0;
while($item = $cart_res->fetch_assoc()) {
    $qty = $item['quantity'];
    $mrp = $item['price'];
    $selling_price = $mrp - ($mrp * ($item['discount_percent'] / 100));
    $total_mrp += ($mrp * $qty);
    $total_selling_price += ($selling_price * $qty);
    $cart_count += $qty;
}

if($cart_count == 0) { header("Location: cart.php"); exit(); }

$shipping_fee = ($total_selling_price >= $free_ship_limit) ? 0 : $shipping_charge;
$final_amount = $total_selling_price + $shipping_fee + $platform_fee;

$saved_addresses = $conn->query("SELECT * FROM user_addresses WHERE user_id = $user_id");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Checkout</title>
    <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://pro.fontawesome.com/releases/v5.10.0/css/all.css">
    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
    <style>
        body { background-color: #f4f6f8; font-family: 'Spartan', sans-serif; }
        .checkout-container { display: flex; max-width: 1200px; margin: 30px auto; gap: 20px; padding: 0 20px; }
        .left-col { flex: 2.5; } .right-col { flex: 1.2; }
        .section-box { background: #fff; padding: 25px; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); margin-bottom: 15px; }
        .section-title { font-size: 16px; font-weight: 700; margin-bottom: 20px; color: #333; text-transform: uppercase; }
        .price-row { display: flex; justify-content: space-between; margin-bottom: 12px; font-size: 14px; color: #555; }
        .price-row.total { border-top: 1px solid #ddd; padding-top: 15px; margin-top: 15px; font-weight: 700; font-size: 18px; color: #333; }
        .form-input { width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 4px; margin-bottom: 10px; font-size: 14px; }
        .action-btn { width: 100%; background: #088178; color: white; padding: 15px; border: none; font-weight: 700; cursor: pointer; border-radius: 4px; }
        .pay-option { border: 1px solid #e0e0e0; border-radius: 4px; margin-bottom: 10px; overflow: hidden; }
        .pay-header { padding: 15px; background: #fff; cursor: pointer; display: flex; align-items: center; gap: 15px; }
        .pay-body { display: none; padding: 15px; border-top: 1px solid #e0e0e0; background: #f9f9f9; }
        input[type="radio"]:checked ~ .pay-body { display: block !important; }
        @media(max-width: 800px) { .checkout-container { flex-direction: column; } }
    </style>
</head>
<body>

<?php include 'header.php'; ?>

<form action="place_order.php" method="POST" class="checkout-container" id="checkoutForm">
    <input type="hidden" name="place_order" value="1">
    <div class="left-col">
        
        <div class="section-box">
            <h3 class="section-title"><i class="fas fa-map-marker-alt"></i> Delivery Address</h3>
            
            <?php if($saved_addresses->num_rows > 0): ?>
                <div style="margin-bottom: 20px;">
                    <label style="font-size:13px; color:#555;">Choose Saved Address:</label>
                    <select id="saved-addr-dropdown" class="form-input" onchange="fillAddressFromDropdown()">
                        <option value="">-- Select Saved Address --</option>
                        <?php while($addr = $saved_addresses->fetch_assoc()): 
                            $full_addr_str = $addr['address_line_1'] . ', ' . $addr['address_line_2'];
                        ?>
                            <option value="<?php echo $addr['address_id']; ?>"
                                data-name="<?php echo htmlspecialchars($addr['full_name']); ?>"
                                data-phone="<?php echo htmlspecialchars($addr['phone']); ?>"
                                data-pin="<?php echo htmlspecialchars($addr['pincode']); ?>"
                                data-addr1="<?php echo htmlspecialchars($addr['address_line_1']); ?>"
                                data-addr2="<?php echo htmlspecialchars($addr['address_line_2']); ?>">
                                <?php echo htmlspecialchars($addr['full_name']); ?> (<?php echo htmlspecialchars($full_addr_str); ?>)
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
            <?php endif; ?>

            <div id="addr-form-container">
                <div class="price-row">
                    <input type="text" name="full_name" id="fname" class="form-input" placeholder="Full Name" required style="width:48%;">
                    <input type="text" name="phone" id="phone" class="form-input" placeholder="Phone Number" required style="width:48%;">
                </div>
                <div class="price-row">
                    <input type="text" name="pincode" id="pin" class="form-input" placeholder="Pincode" required style="width:30%;">
                    <input type="text" name="city" id="city" class="form-input" placeholder="City" required style="width:30%;">
                    <input type="text" name="state" id="state" class="form-input" placeholder="State" required style="width:30%;">
                </div>
                
                <input type="text" name="address_line_1" id="addr1" class="form-input" placeholder="Address Line 1 (House No, Building)" required>
                <input type="text" name="address_line_2" id="addr2" class="form-input" placeholder="Address Line 2 (Street, Area, Landmark)" required>
            </div>
        </div>

        <div class="section-box">
            <h3 class="section-title">Payment Options</h3>
            <div class="pay-option">
                <label class="pay-header">
                    <input type="radio" name="payment_method" value="Online" checked onclick="togglePaymentBody(this)">
                    <img src="image/pay/gpay.png" style="height:25px;" alt=""> 
                    <span>Pay Online (UPI, Card, Netbanking)</span>
                </label>
                <div class="pay-body" style="display:block;">
                    <p style="font-size:13px; color:green;">Secured by Razorpay.</p>
                </div>
            </div>
            <div class="pay-option">
                <label class="pay-header">
                    <input type="radio" name="payment_method" value="COD" onclick="togglePaymentBody(this)">
                    <i class="fas fa-money-bill-wave"></i>
                    <span>Cash on Delivery</span>
                </label>
                <div class="pay-body">
                    <p style="font-size:13px; color:#555;">Pay using Cash or UPI on delivery.</p>
                </div>
            </div>
        </div>
    </div>

    <div class="right-col">
        <div class="section-box">
            <h3 class="section-title">Order Summary</h3>
            <div class="price-row"><span>Total MRP</span><span>₹<?php echo number_format($total_mrp); ?></span></div>
            <div class="price-row"><span>Shipping</span><span><?php echo ($shipping_fee==0)?'FREE':'₹'.$shipping_fee; ?></span></div>
            <div class="price-row"><span>Platform Fee</span><span>₹<?php echo number_format($platform_fee); ?></span></div>
            <div class="price-row total"><span>Total</span><span>₹<?php echo number_format($final_amount); ?></span></div>
            <button type="button" onclick="initiatePayment()" class="action-btn">PLACE ORDER</button>
        </div>
    </div>
</form>

<script>
    function fillAddressFromDropdown() {
        var select = document.getElementById("saved-addr-dropdown");
        var selectedOption = select.options[select.selectedIndex];

        if(selectedOption.value !== "") {
            document.getElementById('fname').value = selectedOption.getAttribute('data-name');
            document.getElementById('phone').value = selectedOption.getAttribute('data-phone');
            document.getElementById('pin').value = selectedOption.getAttribute('data-pin');
            // Fill both lines
            document.getElementById('addr1').value = selectedOption.getAttribute('data-addr1');
            document.getElementById('addr2').value = selectedOption.getAttribute('data-addr2');
        } else {
            document.getElementById('fname').value = '';
            document.getElementById('phone').value = '';
            document.getElementById('pin').value = '';
            document.getElementById('addr1').value = '';
            document.getElementById('addr2').value = '';
        }
    }

    function togglePaymentBody(radio) {
        document.querySelectorAll('.pay-body').forEach(el => el.style.display = 'none');
        radio.closest('.pay-option').querySelector('.pay-body').style.display = 'block';
    }

    function initiatePayment() {
        var form = document.getElementById('checkoutForm');
        var payMethod = document.querySelector('input[name="payment_method"]:checked').value;

        if(document.getElementById('fname').value === "" || document.getElementById('addr1').value === "") {
            alert("Please fill in address details.");
            return;
        }

        if(payMethod === 'COD') {
            form.submit();
        } else {
            var options = {
                "key": "rzp_test_123456789", // YOUR RAZORPAY KEY ID
                "amount": "<?php echo $final_amount * 100; ?>", 
                "currency": "INR",
                "name": "LUNELLE",
                "description": "Order Payment",
                "handler": function (response){
                    var input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = 'razorpay_payment_id';
                    input.value = response.razorpay_payment_id;
                    form.appendChild(input);
                    form.submit();
                },
                "prefill": {
                    "name": document.getElementById('fname').value,
                    "contact": document.getElementById('phone').value
                },
                "theme": { "color": "#088178" }
            };
            var rzp1 = new Razorpay(options);
            rzp1.open();
        }
    }
</script>

<?php include 'footer.php'; ?>
</body>
</html>