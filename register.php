<?php 
include 'db_connect.php'; 
session_start();

$msg = ""; 
$show_otp_modal = false; 

// === HANDLE FORM SUBMISSIONS ===
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // --- CASE 1: USER CLICKS "GET OTP" ---
    if (isset($_POST['send_otp'])) {
        $name = $_POST['name'];
        $phone = $_POST['phone'];
        $email = isset($_POST['email']) ? $_POST['email'] : '';
        $age = $_POST['age'];
        $gender = $_POST['gender'];
        $otp_channel = $_POST['otp_channel']; 

        // 1. Check if Phone Already Exists
        $check = $conn->query("SELECT * FROM users WHERE phone='$phone'");
        if ($check->num_rows > 0) {
            $msg = "User already exists! Please Login.";
        } else {
            // 2. Generate OTP
            $otp = rand(100000, 999999);
            $identifier = ($otp_channel == 'email') ? $email : $phone;

            if(empty($identifier)) {
                $msg = "Error: Please provide a valid Email or Phone.";
            } else {
                // 3. Save to DB (Handle the SQL Error)
                // We use 'is_used' column. Make sure you ran the ALTER TABLE command!
                $stmt = $conn->prepare("INSERT INTO otp_verifications (identifier, otp_code, expiry_time, is_used) VALUES (?, ?, DATE_ADD(NOW(), INTERVAL 10 MINUTE), 0)");
                $stmt->bind_param("ss", $identifier, $otp);
                
                if($stmt->execute()) {
                    // 4. Store temp data
                    $_SESSION['temp_register_data'] = [
                        'name' => $name, 'email' => $email, 'phone' => $phone, 
                        'age' => $age, 'gender' => $gender, 'identifier' => $identifier
                    ];
                    
                    // 5. Show Modal
                    $show_otp_modal = true; 
                    
                    // 6. SIMULATE SENDING (Alert the code)
                    // *NOTE: Real SMS requires a paid API like Twilio/Fast2SMS. 
                    // *We can set up Real Email next if you want.*
                    echo "<script>alert('OTP sent to $identifier: $otp');</script>";
                } else {
                    $msg = "Database Error: " . $conn->error;
                }
            }
        }
    }

    // --- CASE 2: USER CLICKS "VERIFY" (INSIDE MODAL) ---
    if (isset($_POST['verify_otp_action'])) {
        $entered_otp = $_POST['otp_code'];
        $identifier = $_SESSION['temp_register_data']['identifier'];

        // Check OTP
        $check_otp = $conn->query("SELECT * FROM otp_verifications WHERE identifier='$identifier' AND otp_code='$entered_otp' AND is_used=0 AND expiry_time > NOW()");

        if ($check_otp && $check_otp->num_rows > 0) {
            // OTP VALID: Register User
            $data = $_SESSION['temp_register_data'];
            $stmt = $conn->prepare("INSERT INTO users (full_name, email, phone, age, gender) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("sssis", $data['name'], $data['email'], $data['phone'], $data['age'], $data['gender']);
            
            if ($stmt->execute()) {
                $_SESSION['user_id'] = $conn->insert_id;
                $_SESSION['user_name'] = $data['name'];
                
                // Mark OTP used
                $conn->query("UPDATE otp_verifications SET is_used=1 WHERE identifier='$identifier' AND otp_code='$entered_otp'");
                unset($_SESSION['temp_register_data']);

                // Redirect
                header("Location: account.php");
                exit();
            } else {
                $msg = "Registration Failed: " . $conn->error;
            }
        } else {
            $msg = "Invalid or Expired OTP!";
            $show_otp_modal = true; // Keep modal open
        }
    }
}
?>

<?php include 'header.php'; ?>

<style>
    /* Main Container */
    #login-form-container {
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 85vh;
        padding: 40px 20px;
        background-color: #f4f6f8;
        position: relative;
    }
    /* The Card */
    #login-form {
        background: #ffffff;
        width: 100%;
        max-width: 500px;
        padding: 40px;
        border-radius: 12px;
        box-shadow: 0 8px 30px rgba(0,0,0,0.08);
        display: flex;
        flex-direction: column;
    }
    #login-form h2 {
        font-size: 26px;
        font-weight: 700;
        margin-bottom: 10px;
        text-align: center;
        color: #222;
    }
    #login-form .desc {
        text-align: center;
        color: #666;
        margin-bottom: 30px;
    }
    /* Inputs */
    #login-form span {
        font-size: 13px;
        font-weight: 600;
        color: #444;
        margin-bottom: 6px;
        display: block;
    }
    #login-form input, #login-form select {
        width: 100%;
        height: 48px;
        padding: 0 15px;
        margin-bottom: 18px;
        border: 1px solid #e1e1e1;
        border-radius: 6px;
        font-size: 15px;
        background: #fff;
    }
    /* Fix for Huge Radio Buttons */
    #login-form input[type="radio"] {
        width: auto !important;
        height: auto !important;
        margin-right: 5px;
        vertical-align: middle;
    }
    /* Side by Side */
    .form-row {
        display: flex;
        justify-content: space-between;
        gap: 15px;
    }
    .form-col { width: 48%; }
    
    /* Buttons */
    #login-form button {
        width: 100%;
        height: 50px;
        background-color: #088178;
        color: #fff;
        border: none;
        border-radius: 6px;
        font-size: 16px;
        font-weight: 600;
        cursor: pointer;
        margin-top: 15px;
    }
    #login-form button:hover { background-color: #066660; }
    
    /* OTP Options */
    .otp-options {
        display: flex;
        gap: 20px;
        margin-bottom: 15px;
        padding: 10px;
        background: #f9f9f9;
        border-radius: 6px;
    }
    .otp-options label {
        display: flex;
        align-items: center;
        gap: 8px;
        cursor: pointer;
        font-size: 14px;
    }

    /* Modal Styles */
    #otp-modal-overlay {
        position: fixed;
        top: 0; left: 0;
        width: 100%; height: 100%;
        background: rgba(0,0,0,0.6);
        backdrop-filter: blur(5px);
        display: flex;
        justify-content: center;
        align-items: center;
        z-index: 9999;
    }
    #otp-box {
        background: white;
        padding: 30px;
        border-radius: 12px;
        width: 90%;
        max-width: 400px;
        text-align: center;
        box-shadow: 0 20px 50px rgba(0,0,0,0.3);
    }
    #otp-box input {
        font-size: 24px;
        letter-spacing: 5px;
        text-align: center;
        font-weight: bold;
    }
</style>

<section id="login-form-container">
    <form id="login-form" method="POST" action=""> 
        <h2>Create Account</h2>
        <p class="desc">Sign up for exclusive offers & tracking</p>
        
        <?php if($msg): ?>
            <div style="background:#ffebee; color:#c62828; padding:10px; margin-bottom:20px; border-radius:5px; font-size:14px; text-align:center;">
                <?php echo $msg; ?>
            </div>
        <?php endif; ?>

        <span>Full Name</span>
        <input type="text" name="name" required placeholder=" " value="<?php echo isset($_POST['name']) ? $_POST['name'] : ''; ?>">

        <span>Phone Number (Required)</span>
        <input type="text" name="phone" required placeholder="" value="<?php echo isset($_POST['phone']) ? $_POST['phone'] : ''; ?>">

        <span>Email Address (Optional)</span>
        <input type="email" name="email" placeholder="" value="<?php echo isset($_POST['email']) ? $_POST['email'] : ''; ?>">

        <div class="form-row">
            <div class="form-col">
                <span>Age</span>
                <input type="number" name="age" required placeholder="" value="<?php echo isset($_POST['age']) ? $_POST['age'] : ''; ?>">
            </div>
            <div class="form-col">
                <span>Gender</span>
                <select name="gender">
                    <option value="Male">Male</option>
                    <option value="Female">Female</option>
                    <option value="Other">Other</option>
                </select>
            </div>
        </div>

        <span>Send OTP via:</span>
        <div class="otp-options">
            <label><input type="radio" name="otp_channel" value="sms" checked> SMS (Phone)</label>
            <label><input type="radio" name="otp_channel" value="email"> Email</label>
        </div>

        <button type="submit" name="send_otp">Get OTP</button>
        <p style="text-align:center; margin-top:20px; font-size:14px;">Already have an account? <a href="login.php" style="color:#088178; font-weight:600;">Sign in</a></p>
    </form>

    <?php if ($show_otp_modal): ?>
    <div id="otp-modal-overlay">
        <div id="otp-box">
            <h3 style="color:#088178; margin-bottom:10px;">Verify Phone</h3>
            <p style="color:#666; margin-bottom:20px;">
                Enter code sent to <strong><?php echo $_SESSION['temp_register_data']['identifier']; ?></strong>
            </p>
            
            <form method="POST" action="" style="box-shadow:none; padding:0; width:100%;">
                <input type="text" name="otp_code" placeholder="123456" maxlength="6" required autofocus>
                <button type="submit" name="verify_otp_action">Verify & Register</button>
            </form>
            
            <a href="register.php" style="display:block; margin-top:15px; color:#999; text-decoration:none; font-size:13px;">Cancel / Resend</a>
        </div>
    </div>
    <?php endif; ?>

</section>

<?php include 'footer.php'; ?>