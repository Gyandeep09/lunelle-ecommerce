<?php 
include 'db_connect.php'; 
session_start();

$msg = "";
$show_otp_modal = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 1. Send OTP
    if (isset($_POST['send_login_otp'])) {
        $input = $_POST['login_input']; 
        $check = $conn->query("SELECT * FROM users WHERE email='$input' OR phone='$input'");
        
        if ($check->num_rows > 0) {
            $user = $check->fetch_assoc();
            $otp = rand(100000, 999999);
            
            // Insert OTP (ensure 'is_used' column exists)
            $stmt = $conn->prepare("INSERT INTO otp_verifications (identifier, otp_code, expiry_time, is_used) VALUES (?, ?, DATE_ADD(NOW(), INTERVAL 10 MINUTE), 0)");
            $stmt->bind_param("ss", $input, $otp);
            
            if($stmt->execute()) {
                $_SESSION['login_identifier'] = $input;
                $_SESSION['temp_user_id'] = $user['user_id'];
                $_SESSION['temp_user_name'] = $user['full_name'];
                $show_otp_modal = true;
                echo "<script>alert('Login OTP: $otp');</script>";
            } else {
                $msg = "System Error: " . $conn->error;
            }
        } else {
            $msg = "User not found! Please create an account.";
        }
    }

    // 2. Verify OTP
    if (isset($_POST['verify_login_action'])) {
        $entered_otp = $_POST['otp_code'];
        $identifier = $_SESSION['login_identifier'];

        $check_otp = $conn->query("SELECT * FROM otp_verifications WHERE identifier='$identifier' AND otp_code='$entered_otp' AND is_used=0 AND expiry_time > NOW()");

        if ($check_otp && $check_otp->num_rows > 0) {
            $_SESSION['user_id'] = $_SESSION['temp_user_id'];
            $_SESSION['user_name'] = $_SESSION['temp_user_name'];
            $conn->query("UPDATE otp_verifications SET is_used=1 WHERE identifier='$identifier' AND otp_code='$entered_otp'");
            unset($_SESSION['login_identifier']);
            unset($_SESSION['temp_user_id']);
            header("Location: account.php");
            exit();
        } else {
            $msg = "Invalid or Expired OTP!";
            $show_otp_modal = true;
        }
    }
}
?>

<?php include 'header.php'; ?>

<style>
    /* --- Main Container --- */
    #login-form-container {
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 85vh;
        padding: 40px 20px;
        background-color: #f4f6f8;
        position: relative;
    }
    #login-form {
        background: #ffffff;
        width: 100%;
        max-width: 450px;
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
    #login-form span {
        font-size: 13px;
        font-weight: 600;
        color: #444;
        margin-bottom: 6px;
        display: block;
    }
    
    /* Input Styling */
    #login-form input[type="text"],
    #login-form input[type="email"],
    #login-form input[type="number"] {
        width: 100%;
        height: 48px;
        padding: 0 15px;
        margin-bottom: 18px;
        border: 1px solid #e1e1e1;
        border-radius: 6px;
        font-size: 15px;
        background: #fff;
    }

    /* Main Button Styling */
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
        transition: 0.3s;
    }
    #login-form button:hover { background-color: #066660; }

    /* --- FIX: Radio Buttons Size --- */
    #login-form input[type="radio"] {
        width: auto !important;
        height: auto !important;
        margin-right: 5px;
        transform: scale(1.2); /* Make them slightly visible but not huge */
    }

    /* --- FIX: OTP Modal Styling --- */
    #otp-modal-overlay {
        position: fixed;
        top: 0; left: 0;
        width: 100%; height: 100%;
        background: rgba(0,0,0,0.6);
        backdrop-filter: blur(4px);
        display: flex;
        justify-content: center;
        align-items: center;
        z-index: 9999;
    }
    #otp-box {
        background: white;
        padding: 35px;
        border-radius: 12px;
        width: 90%;
        max-width: 400px;
        text-align: center;
        box-shadow: 0 20px 50px rgba(0,0,0,0.2);
    }
    #otp-box h3 { color: #088178; margin-bottom: 15px; font-size: 22px; }
    #otp-box p { color: #555; margin-bottom: 25px; line-height: 1.5; }
    
    /* Modal Input */
    #otp-box input {
        width: 100%;
        height: 50px;
        font-size: 24px;
        letter-spacing: 8px;
        text-align: center;
        font-weight: bold;
        border: 2px solid #eee;
        border-radius: 8px;
        margin-bottom: 20px;
    }
    #otp-box input:focus { border-color: #088178; outline: none; }

    /* Modal Button */
    #otp-box button {
        width: 100%;
        height: 50px;
        background-color: #088178;
        color: #fff;
        border: none;
        border-radius: 8px;
        font-size: 16px;
        font-weight: 600;
        cursor: pointer;
    }
    #otp-box button:hover { background-color: #066660; }
</style>

<section id="login-form-container">
    
    <form id="login-form" method="POST" action=""> 
        <h2>Welcome Back</h2>
        <p class="desc">Enter your Phone or Email to login instantly</p>
        
        <?php if($msg): ?>
            <div style="background:#ffebee; color:#c62828; padding:10px; margin-bottom:15px; border-radius:5px; font-size:13px; text-align:center;">
                <?php echo $msg; ?>
            </div>
        <?php endif; ?>

        <span>Email or Phone Number</span>
        <input type="text" name="login_input" required placeholder="" value="<?php echo isset($_POST['login_input']) ? $_POST['login_input'] : ''; ?>">

        <button type="submit" name="send_login_otp">Send OTP</button>
        <p style="text-align:center; margin-top:20px; font-size:14px;">Don't have an account? <a href="register.php" style="color:#088178; font-weight:600;">Create Account</a></p>
    </form>

    <?php if ($show_otp_modal): ?>
    <div id="otp-modal-overlay">
        <div id="otp-box">
            <h3>Login Verification</h3>
            <p>Enter the 6-digit code sent to<br><strong><?php echo $_SESSION['login_identifier']; ?></strong></p>
            
            <form method="POST" action="" style="box-shadow:none; padding:0; width:100%;">
                <input type="text" name="otp_code" placeholder="" maxlength="6" required autofocus>
                <button type="submit" name="verify_login_action">Verify Login</button>
            </form>
            <a href="login.php" style="display:block; margin-top:20px; color:#999; text-decoration:none; font-size:14px;">Cancel</a>
        </div>
    </div>
    <?php endif; ?>

</section>

<?php include 'footer.php'; ?>