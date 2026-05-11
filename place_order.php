<?php
// ---------------------------------------------------------
// DEBUG MODE: ENABLE ALL ERROR REPORTING
// ---------------------------------------------------------
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);

session_start();
echo "<h3>1. Debug Mode Started</h3>";

include 'db_connect.php'; 
echo "Database Connected.<br>";

if (!isset($_POST['place_order'])) {
    die("❌ Error: Form was not submitted correctly. Please go back to checkout.");
}

// 1. VERIFY SESSION
if (!isset($_SESSION['user_id'])) {
    die("❌ Error: User is not logged in.");
}
if (empty($_SESSION['checkout_totals'])) {
    die("❌ Error: Cart totals are missing. Please go back to cart.");
}

echo "Session Verified. User ID: " . $_SESSION['user_id'] . "<br>";

$user_id = $_SESSION['user_id'];
$totals = $_SESSION['checkout_totals'];

// 2. CAPTURE ADDRESS DATA
echo "<h3>2. Processing Address...</h3>";

$full_name = $conn->real_escape_string($_POST['full_name']);
$phone = $conn->real_escape_string($_POST['phone']);
$pincode = $conn->real_escape_string($_POST['pincode']);

// Check which inputs are arriving
$addr1 = isset($_POST['address_line_1']) ? $conn->real_escape_string($_POST['address_line_1']) : 'N/A';
$addr2 = isset($_POST['address_line_2']) ? $conn->real_escape_string($_POST['address_line_2']) : '';
$city  = isset($_POST['city']) ? $conn->real_escape_string($_POST['city']) : '';
$state = isset($_POST['state']) ? $conn->real_escape_string($_POST['state']) : '';

// Combine City/State into Line 2 (Safety fallback)
$full_addr_2 = $addr2 . ", " . $city . ", " . $state;

echo "Input Data Received.<br>";

// 3. INSERT ADDRESS
// We use 'address_line_1' and 'address_line_2'. 
// IF THIS FAILS, YOUR DATABASE IS MISSING THESE COLUMNS.
$addr_sql = "INSERT INTO user_addresses (user_id, full_name, phone, pincode, address_line_1, address_line_2) 
             VALUES ('$user_id', '$full_name', '$phone', '$pincode', '$addr1', '$full_addr_2')";

echo "Attempting to save address...<br>";

if ($conn->query($addr_sql) === TRUE) {
    $address_id = $conn->insert_id;
    echo "✅ Address Saved! ID: $address_id<br>";
} else {
    echo "<h2 style='color:red'>❌ CRITICAL ERROR SAVING ADDRESS</h2>";
    echo "<strong>MySQL Error:</strong> " . $conn->error . "<br>";
    echo "<strong>The Query was:</strong> $addr_sql <br>";
    echo "<br><strong>FIX:</strong> This usually means your database table `user_addresses` is missing the column `address_line_1` or `address_line_2`.";
    exit(); // Stop here
}

// 4. GENERATE ORDER
echo "<h3>3. Creating Order...</h3>";
$order_number = "ORD-" . strtoupper(uniqid());
$payment_method = $_POST['payment_method'];
$payment_status = ($payment_method == 'COD') ? 'Pending' : 'Paid';

$order_sql = "INSERT INTO orders (order_number, user_id, address_id, total_amount, discount_amount, shipping_fee, tax_amount, final_amount, payment_method, payment_status) 
              VALUES ('$order_number', '$user_id', '$address_id', '{$totals['subtotal']}', '{$totals['discount']}', '{$totals['shipping']}', '{$totals['tax']}', '{$totals['grand_total']}', '$payment_method', '$payment_status')";

if ($conn->query($order_sql) === TRUE) {
    $order_id = $conn->insert_id;
    echo "✅ Order Record Created! ID: $order_id<br>";
} else {
    echo "<h2 style='color:red'>❌ CRITICAL ERROR SAVING ORDER</h2>";
    echo "<strong>MySQL Error:</strong> " . $conn->error . "<br>";
    exit();
}

// 5. SAVE ORDER ITEMS
echo "<h3>4. Saving Cart Items...</h3>";
$cart_sql = "SELECT c.*, p.name, p.price FROM cart c JOIN products p ON c.product_id = p.product_id WHERE user_id='$user_id'";
$cart_res = $conn->query($cart_sql);

if($cart_res->num_rows > 0) {
    while ($item = $cart_res->fetch_assoc()) {
        $p_id = $item['product_id'];
        $qty = $item['quantity'];
        $p_name = $conn->real_escape_string($item['name']);
        $size = isset($item['size']) ? $item['size'] : 'Standard';
        $qty = $item['quantity'];
        $price = $item['price'];
        $total = $price * $qty;

        $item_sql = "INSERT INTO order_items (order_id, product_id, product_name, size, price, quantity, total) 
                     VALUES ('$order_id', '$p_id', '$p_name', '$size', '$price', '$qty', '$total')";
        
        if($conn->query($item_sql)) {
            $conn->query("UPDATE products SET stock_quantity = stock_quantity - $qty WHERE product_id = '$p_id'");
            echo "Failed to save item: " . $p_name . " - " . $conn->error . "<br>";
        }
    }
    echo "✅ All Items Saved.<br>";
} else {
    echo "⚠️ Warning: Cart was empty?<br>";
}

// 6. CLEANUP
$conn->query("DELETE FROM cart WHERE user_id='$user_id'");
unset($_SESSION['checkout_totals']);
unset($_SESSION['applied_coupon']);

echo "<h3>✅ SUCCESS! Redirecting...</h3>";
// If you see this, everything worked.
echo "<script>window.location.href='order_success.php?order_id=$order_number';</script>";
?>