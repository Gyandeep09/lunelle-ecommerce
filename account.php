<?php 
include 'db_connect.php'; 
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// --- 1. HANDLE ADDRESS SAVE (Two Lines) ---
if(isset($_POST['save_address'])) {
    $full_name = $conn->real_escape_string($_POST['full_name']);
    $phone = $conn->real_escape_string($_POST['phone']);
    $pincode = $conn->real_escape_string($_POST['pincode']);
    
    // Capture both lines
    $addr1 = $conn->real_escape_string($_POST['address_line_1']); 
    $addr2 = $conn->real_escape_string($_POST['address_line_2']); 
    
    $conn->query("INSERT INTO user_addresses (user_id, full_name, phone, pincode, address_line_1, address_line_2) VALUES ($user_id, '$full_name', '$phone', '$pincode', '$addr1', '$addr2')");
    echo "<script>alert('Address Saved Successfully!'); window.location.href='account.php';</script>";
}

// --- 2. HANDLE ADDRESS DELETE ---
if(isset($_GET['delete_addr'])) {
    $del_id = intval($_GET['delete_addr']);
    $conn->query("DELETE FROM user_addresses WHERE address_id=$del_id AND user_id=$user_id");
    header("Location: account.php");
    exit();
}

$user = $conn->query("SELECT * FROM users WHERE user_id = $user_id")->fetch_assoc();
$orders = $conn->query("SELECT * FROM orders WHERE user_id = $user_id ORDER BY order_date DESC");
$addresses = $conn->query("SELECT * FROM user_addresses WHERE user_id = $user_id");
?>

<?php include 'header.php'; ?>

<style>
    :root { --primary: #088178; --bg: #f0f2f5; --card-bg: #ffffff; }
    .dashboard-container { display: flex; padding: 40px 80px; gap: 30px; background-color: var(--bg); min-height: 85vh; }
    .dashboard-menu { flex: 1; background: var(--card-bg); padding: 25px; border-radius: 15px; height: fit-content; box-shadow: 0 10px 25px rgba(0,0,0,0.05); }
    .dashboard-menu h3 { font-size: 18px; margin-bottom: 20px; padding-bottom: 10px; border-bottom: 1px solid #eee; }
    .dashboard-menu ul { list-style: none; padding: 0; }
    .dashboard-menu li a { display: flex; align-items: center; padding: 12px 15px; text-decoration: none; color: #4a5568; border-radius: 10px; margin-bottom: 5px; transition: 0.3s; }
    .dashboard-menu li a:hover, .dashboard-menu li a.active-link { background: var(--primary); color: white; }
    .dashboard-content { flex: 3; background: var(--card-bg); padding: 40px; border-radius: 15px; box-shadow: 0 10px 25px rgba(0,0,0,0.05); }
    
    .address-card { border: 2px solid #edf2f7; padding: 20px; border-radius: 12px; margin-bottom: 15px; position: relative; }
    .gps-btn { background: #2d3748; color: white; padding: 10px 15px; border: none; border-radius: 8px; cursor: pointer; font-size: 13px; margin-bottom: 15px; display: inline-flex; align-items: center; gap: 8px; }
    .form-group { margin-bottom: 15px; }
    .form-group input, .form-group textarea { width: 100%; padding: 12px; border: 1px solid #e2e8f0; border-radius: 8px; outline: none; }
    .save-btn { background: var(--primary); color: white; padding: 12px 25px; border: none; border-radius: 8px; font-weight: 700; cursor: pointer; }
    @media (max-width: 799px) { .dashboard-container { flex-direction: column; padding: 20px; } }
</style>

<div class="dashboard-container">
    <aside class="dashboard-menu">
        <h3>Dashboard</h3>
        <ul>
            <li><a href="javascript:void(0)" class="active-link" onclick="showTab('profile', this)"><i class="fas fa-user"></i> Profile</a></li>
            <li><a href="javascript:void(0)" onclick="showTab('orders', this)"><i class="fas fa-shopping-bag"></i> Orders</a></li>
            <li><a href="javascript:void(0)" onclick="showTab('address', this)"><i class="fas fa-map-marker-alt"></i> Addresses</a></li>
            <li><a href="logout.php" style="color: #e53e3e;"><i class="fas fa-sign-out-alt"></i> Sign Out</a></li>
        </ul>
    </aside>

    <main class="dashboard-content">
        <div id="tab-profile">
            <h2 style="margin-bottom: 25px;">Personal Information</h2>
            <div style="background:#f8fafc; padding:20px; border-radius:12px; border:1px solid #edf2f7; margin-bottom:20px;">
                <p><strong>Name:</strong> <?php echo htmlspecialchars($user['full_name']); ?></p>
                <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
                <p><strong>Phone:</strong> <?php echo htmlspecialchars($user['phone']); ?></p>
            </div>
        </div>

        <div id="tab-orders" style="display:none;">
            <h2 style="margin-bottom: 25px;">My Orders</h2>
            <?php if($orders->num_rows > 0): while($ord = $orders->fetch_assoc()): ?>
                <div class="address-card" style="display:flex; justify-content:space-between; align-items:center;">
                    <div><strong>#<?php echo $ord['order_number']; ?></strong><br><small><?php echo $ord['order_status']; ?></small></div>
                    <span style="color:var(--primary); font-weight:700;">₹<?php echo number_format($ord['final_amount']); ?></span>
                </div>
            <?php endwhile; else: echo "<p>No orders yet.</p>"; endif; ?>
        </div>

        <div id="tab-address" style="display:none;">
            <h2 style="margin-bottom: 25px;">Shipping Addresses</h2>
            <?php while($addr = $addresses->fetch_assoc()): ?>
                <div class="address-card">
                    <a href="account.php?delete_addr=<?php echo $addr['address_id']; ?>" 
                       onclick="return confirm('Delete?')" 
                       style="position:absolute; top:15px; right:15px; color:#ef4444;"><i class="fas fa-trash"></i></a>
                    
                    <div style="display:flex; gap:12px;">
                        <i class="fas fa-map-marker-alt" style="color:var(--primary); font-size:20px; margin-top:3px;"></i>
                        <div>
                            <strong><?php echo htmlspecialchars($addr['full_name']); ?></strong><br>
                            <?php echo htmlspecialchars($addr['address_line_1']); ?><br>
                            <?php if(!empty($addr['address_line_2'])) echo htmlspecialchars($addr['address_line_2']) . "<br>"; ?>
                            Pincode: <?php echo htmlspecialchars($addr['pincode']); ?><br>
                            <small>Phone: <?php echo htmlspecialchars($addr['phone']); ?></small>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>

            <button class="gps-btn" onclick="useLiveGPS()"><i class="fas fa-location-arrow"></i> Use Live GPS Location</button>

            <form method="POST" id="addressForm">
                <div class="form-group"><input type="text" name="full_name" placeholder="Recipient Name" required></div>
                <div class="form-group"><input type="text" name="phone" placeholder="Phone Number" required></div>
                <div class="form-group"><input type="text" id="pincode" name="pincode" placeholder="Pincode" required></div>
                <div class="form-group">
                    <input type="text" id="live_addr_1" name="address_line_1" placeholder="Address Line 1 (House No, Building)" required>
                </div>
                <div class="form-group">
                    <input type="text" id="live_addr_2" name="address_line_2" placeholder="Address Line 2 (Street, Area, Landmark)" required>
                </div>
                <button type="submit" name="save_address" class="save-btn">Save Address</button>
            </form>
        </div>
    </main>
</div>

<script>
    function showTab(tabName, el) {
        ['profile', 'orders', 'address'].forEach(t => document.getElementById('tab-' + t).style.display = 'none');
        document.getElementById('tab-' + tabName).style.display = 'block';
        document.querySelectorAll('.dashboard-menu a').forEach(a => a.classList.remove('active-link'));
        el.classList.add('active-link');
    }
    function useLiveGPS() {
        if(navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(async (pos) => {
                const { latitude: lat, longitude: lon } = pos.coords;
                try {
                    const res = await fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lon}`);
                    const data = await res.json();
                    
                    // Auto-split address roughly for demo
                    document.getElementById('live_addr_1').value = data.name || ""; 
                    document.getElementById('live_addr_2').value = data.address.road || data.display_name;
                    document.getElementById('pincode').value = data.address.postcode || "";
                } catch(e) { 
                    document.getElementById('live_addr_2').value = `Lat: ${lat}, Lon: ${lon}`; 
                }
            });
        } else { alert("GPS not supported"); }
    }
</script>

<?php include 'footer.php'; ?>