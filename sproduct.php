<?php 
session_start();
include 'db_connect.php'; 

// 1. AJAX ADD TO CART LOGIC (No Reload)
if (isset($_POST['ajax_add'])) {
    if (!isset($_SESSION['user_id'])) {
        echo json_encode(['status' => 'login_required']); exit();
    }
    
    $p_id = $_POST['product_id'];
    $p_size = $_POST['size']; 
    $p_qty = $_POST['quantity'];

    if (empty($p_size)) {
        echo json_encode(['status' => 'error', 'message' => 'Size not selected']); exit();
    }

    $user_id = $_SESSION['user_id'];
    $check = $conn->query("SELECT * FROM cart WHERE user_id='$user_id' AND product_id='$p_id' AND size='$p_size'");
    if ($check->num_rows > 0) {
        $conn->query("UPDATE cart SET quantity = quantity + $p_qty WHERE user_id='$user_id' AND product_id='$p_id' AND size='$p_size'");
    } else {
        $conn->query("INSERT INTO cart (user_id, product_id, size, quantity) VALUES ('$user_id', '$p_id', '$p_size', '$p_qty')");
    }
    echo json_encode(['status' => 'success']);
    exit();
}

// 2. FETCH PRODUCT
if(isset($_GET['product_id'])) {
    $product_id = $_GET['product_id'];
    $result = $conn->query("SELECT * FROM products WHERE product_id = $product_id");
    $product = $result->fetch_assoc();
    if(!$product) { header("Location: shop.php"); exit(); }
    
    $current_brand = $product['brand'];
    $current_cat_id = $product['category_id'];
    $gallery = $conn->query("SELECT * FROM product_images WHERE product_id = $product_id");

    // SIZE LOGIC
    $size_options = [];
    $size_label = "Select Size";
    
    if(!empty($product['available_sizes'])) {
        $raw_sizes = explode(',', $product['available_sizes']);
        $size_options = array_map('trim', $raw_sizes);
        $size_type = 'custom';
    } else {
        $cat_q = $conn->query("SELECT * FROM categories WHERE category_id = '$current_cat_id'");
        $cat_row = $cat_q->fetch_assoc();
        $cat_name = strtolower($cat_row['name']);
        $parent_id = $cat_row['parent_id'];
        
        $size_type = 'clothes';
        if($parent_id == 100 || strpos($cat_name, 'shoe') !== false || strpos($cat_name, 'footwear') !== false) {
            $size_type = 'footwear';
            $size_options = ['6', '7', '8', '9', '10', '11'];
            $size_label = "Select UK Size";
        } elseif($parent_id == 5 || strpos($cat_name, 'accessor') !== false || strpos($cat_name, 'bag') !== false) {
            $size_type = 'accessory';
            $size_options = ['One Size'];
        } else {
            $size_options = ['S', 'M', 'L', 'XL', 'XXL'];
        }
    }
} else {
    header("Location: shop.php"); exit();
}
?>

<?php include 'header.php'; ?>

<style>
    /* === PROFESSIONAL TOAST FOR PRODUCT PAGE === */
    #toast-box {
        visibility: hidden;
        min-width: 280px;
        max-width: 350px;
        background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
        color: #2d3436;
        text-align: left;
        border-radius: 10px;
        padding: 14px 18px;
        position: fixed;
        z-index: 10001; 
        right: 30px;
        bottom: 30px;
        font-size: 13px;
        font-weight: 500;
        box-shadow: 0 8px 20px rgba(0,0,0,0.15), 0 2px 6px rgba(0,0,0,0.08);
        border-left: 4px solid #088178;
        display: flex;
        align-items: center;
        justify-content: space-between;
        opacity: 0;
        transform: translateX(400px);
        transition: all 0.4s cubic-bezier(0.68, -0.55, 0.265, 1.55);
    }
    #toast-box.show { 
        visibility: visible; 
        opacity: 1; 
        transform: translateX(0);
    }
    
    /* Toast Type Variants */
    #toast-box.success {
        border-left-color: #088178;
    }
    #toast-box.warning {
        border-left-color: #f39c12;
        color: #8b6914;
    }
    #toast-box.error {
        border-left-color: #d63031;
        color: #8b1f20;
    }
    
    .toast-close { 
        color: #999; 
        cursor: pointer; 
        font-size: 18px; 
        margin-left: 12px;
        transition: color 0.2s;
    }
    .toast-close:hover {
        color: #666;
    }


    #prodetails { display: flex; margin-top: 20px; padding-top: 40px; }
    .single-pro-image { width: 40%; margin-right: 50px; }
    #MainImg { width: 100%; height: 500px; object-fit: cover; border-radius: 10px; margin-bottom: 10px; border: 1px solid #e1e1e1; }
    
    .small-img-group { display: flex; gap: 10px; overflow-x: auto; padding-bottom: 5px; }
    .small-img-col { flex-shrink: 0; width: 60px; cursor: pointer; } 
    .small-img { width: 100%; height: 60px; object-fit: cover; border-radius: 4px; opacity: 0.7; transition: 0.3s; border: 1px solid #ddd; }
    .small-img:hover { opacity: 1; border-color: #088178; }
    
    .single-pro-details { width: 50%; padding-top: 30px; }
    .single-pro-details h4 { font-size: 24px; font-weight: 700; margin-bottom: 10px; color: #1a1a1a; }
    .single-pro-details h2 { font-size: 28px; font-weight: 700; color: #088178; margin-bottom: 20px; }
    
    .size-container { margin-bottom: 20px; }
    .size-label { font-size: 13px; font-weight: 600; margin-bottom: 8px; display: block; color: #555; }
    .size-options { display: flex; gap: 8px; flex-wrap: wrap; }
    .size-radio { display: none; }
    
    .size-box {
        display: inline-block; min-width: 35px; height: 35px; line-height: 33px; text-align: center;
        border: 1px solid #ddd; border-radius: 4px; cursor: pointer; font-size: 13px; font-weight: 600;
        color: #333; padding: 0 8px; transition: 0.2s; background: #fff;
    }
    .size-box:hover { border-color: #088178; }
    .size-radio:checked + .size-box { background-color: #088178; color: #fff; border-color: #088178; box-shadow: 0 2px 5px rgba(8, 129, 120, 0.2); }

    .action-row { display: flex; gap: 10px; align-items: center; margin-bottom: 30px; margin-top: 20px; }
    .quantity-input { width: 50px; height: 35px; padding-left: 10px; font-size: 14px; border: 1px solid #ddd; border-radius: 4px; outline: none; }
    .quantity-input:focus { border-color: #088178; }

    /* === ULTRA SMOOTH ANIMATED BUTTON (FIXED COLOR SCHEME) === */
    .add-cart-btn {
        position: relative;
        background: linear-gradient(135deg, #088178 0%, #0a9d91 100%);
        color: #fff;
        font-size: 14px;
        font-weight: 600;
        padding: 0 25px;
        height: 50px;
        min-width: 160px;
        border: none;
        border-radius: 25px;  /* Start with rounded edges */
        cursor: pointer;
        overflow: hidden;
        box-shadow: 0 4px 15px rgba(8, 129, 120, 0.2);
        
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 10px;
        
        /* ULTRA SMOOTH transition - 60fps guaranteed */
        transition: all 0.5s cubic-bezier(0.34, 1.56, 0.64, 1);
        will-change: transform, width, height;  /* GPU acceleration hint */
        transform: translateZ(0);  /* Force GPU rendering */
        backface-visibility: hidden;  /* Prevents flickering */
    }

    .add-cart-btn:hover {
        background: linear-gradient(135deg, #066660 0%, #088178 100%);
        transform: translateY(-2px) translateZ(0);
        box-shadow: 0 6px 20px rgba(8, 129, 120, 0.35);
    }

    /* STATE: LOADING (Smooth morph - WHITE background to match video) */
    .add-cart-btn.loading {
        width: 100px !important;     /* Wider oval for full icon visibility */
        height: 55px !important;     /* Taller for better proportions */
        padding: 0 !important;
        border-radius: 28px;         /* Perfectly smooth oval */
        
        /* WHITE/CREAM background - matches video background perfectly */
        background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%) !important;
        border: 2px solid #088178;   /* Keep green border for brand identity */
        
        pointer-events: none;
        box-shadow: 0 0 0 0 rgba(8, 129, 120, 0.6);
        animation: smooth-pulse 2s ease-in-out infinite;
    }
    
    /* Smooth pulsing glow - no jarring animations */
    @keyframes smooth-pulse {
        0%, 100% { 
            box-shadow: 0 0 0 0 rgba(8, 129, 120, 0.4),
                        0 4px 15px rgba(8, 129, 120, 0.2);
        }
        50% { 
            box-shadow: 0 0 0 10px rgba(8, 129, 120, 0),
                        0 6px 20px rgba(8, 129, 120, 0.3);
        }
    }
    
    /* TEXT STYLING - Fade out smoothly */
    .btn-text {
        white-space: nowrap;
        transition: opacity 0.3s ease, transform 0.3s ease;
        transform: translateZ(0);  /* GPU acceleration */
    }

    /* VIDEO CONTAINER - Clean transparent background */
    .btn-video-overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        display: flex;
        justify-content: center;
        align-items: center;
        opacity: 0;
        transition: opacity 0.4s ease;
        transform: translateZ(0);
        background: transparent;
    }

    /* VIDEO STYLING - Show cart clearly on white background */
    .btn-video-overlay video {
        width: 50px;
        height: 50px;
        object-fit: contain;
        
        /* Show video naturally on white background */
        mix-blend-mode: normal;
        opacity: 1;
        
        /* GPU acceleration for smooth playback */
        transform: translateZ(0);
        -webkit-transform: translateZ(0);
    }

    /* Animation State Transitions */
    .add-cart-btn.loading .btn-text { 
        opacity: 0; 
        transform: scale(0.9) translateZ(0);
    }
    
    .add-cart-btn.loading .btn-video-overlay { 
        opacity: 1;
        transition-delay: 0.15s;
    }

    @media (max-width: 800px) {
        #prodetails { flex-direction: column; }
        .single-pro-image { width: 100%; margin-right: 0px; margin-bottom: 30px;}
        .single-pro-details { width: 100%; }
        #MainImg { height: 350px; }
    }
</style>

<div id="toast-box">
    <span id="toast-msg">Notification</span>
    <i class="fas fa-times toast-close" onclick="hideToast()"></i>
</div>

<section id="prodetails" class="section-p1">
    <div class="single-pro-image">
        <img src="<?php echo $product['image_main']; ?>" id="MainImg" alt="">
        <div class="small-img-group">
            <div class="small-img-col"><img src="<?php echo $product['image_main']; ?>" class="small-img" onclick="changeImage(this)"></div>
            <?php while($img = $gallery->fetch_assoc()): ?>
            <div class="small-img-col"><img src="<?php echo $img['image_path']; ?>" class="small-img" onclick="changeImage(this)"></div>
            <?php endwhile; ?>
        </div>
    </div>

    <div class="single-pro-details">
        <h6 style="font-size:13px; color:#888;"> <?php echo $product['brand']; ?></h6>
        <h4><?php echo $product['name']; ?></h4>
        <h2>₹<?php echo number_format($product['price']); ?></h2>

        <form id="addToCartForm" onsubmit="return false;">
            <input type="hidden" name="product_id" value="<?php echo $product['product_id']; ?>">
            <input type="hidden" name="ajax_add" value="1">
            
            <?php if($size_type != 'accessory'): ?>
                <div class="size-container">
                    <span class="size-label"><?php echo $size_label; ?>:</span>
                    <div class="size-options">
                        <?php foreach($size_options as $opt): ?>
                            <label>
                                <input type="radio" name="size" value="<?php echo $opt; ?>" class="size-radio" required>
                                <span class="size-box"><?php echo $opt; ?></span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php else: ?>
                <input type="hidden" name="size" value="One Size">
                <p style="color:#555; margin-bottom:20px; font-size:13px;"><i class="fas fa-check-circle" style="color:#088178;"></i> One Size Fits All</p>
            <?php endif; ?>

            <div class="action-row">
                <input type="number" name="quantity" value="1" min="1" class="quantity-input">
                
                <button class="add-cart-btn" type="button" onclick="submitCart(this)">
                    <span class="btn-text">Add To Cart</span>
                    <div class="btn-video-overlay">
                        <video 
                            src="cart_fill.mp4" 
                            muted 
                            playsinline 
                            preload="auto"
                            webkit-playsinline
                            x5-playsinline
                            style="pointer-events: none;"
                        ></video>
                    </div>
                </button>
            </div>
        </form>
        
        <h4 style="font-size:16px; margin-bottom:10px;">Product Details</h4>
        <span style="font-size:13px; line-height:24px; color:#666;">
            <?php echo !empty($product['description']) ? nl2br($product['description']) : 'No description available.'; ?>
        </span>
    </div>
</section>

<section id="product1" class="section-p1">
    <h2>Related Products</h2>
    <div class="pro-container">
        <?php
        $rel_sql = "SELECT * FROM products WHERE brand = '$current_brand' AND category_id = '$current_cat_id' AND product_id != $product_id LIMIT 4";
        $rel_res = $conn->query($rel_sql);
        if($rel_res->num_rows > 0):
            while($row = $rel_res->fetch_assoc()):
        ?>
            <div class="pro" onclick="window.location.href='sproduct.php?product_id=<?php echo $row['product_id']; ?>';">
                <img src="<?php echo $row['image_main']; ?>" style="height:250px; width:100%; object-fit:cover; border-radius:15px;" alt="">
                <div class="des">
                    <span><?php echo $row['brand']; ?></span>
                    <h5><?php echo $row['name']; ?></h5>
                    <h4>₹<?php echo number_format($row['price']); ?></h4>
                </div>
                <a href="sproduct.php?product_id=<?php echo $row['product_id']; ?>"><i class="fal fa-shopping-cart cart"></i></a>
            </div>
        <?php endwhile; endif; ?>
    </div>
</section>

<script>
    function changeImage(element) { document.getElementById("MainImg").src = element.src; }

    // === FIXED TOAST FUNCTION (With Type Support) ===
    function showToast(message, type = "success") {
        var toast = document.getElementById("toast-box");
        var msg = document.getElementById("toast-msg");
        if(toast && msg) {
            msg.innerText = message;
            
            // Remove existing type classes
            toast.classList.remove('success', 'error', 'warning', 'show');
            
            // Add appropriate type class
            toast.classList.add(type);
            
            // Show toast
            toast.classList.add('show');
            
            // Auto hide after 3 seconds
            setTimeout(function(){ 
                toast.classList.remove('show'); 
            }, 3000); 
        }
    }
    
    function hideToast() {
        var toast = document.getElementById("toast-box");
        if(toast) toast.classList.remove('show');
    }

    // === ULTRA SMOOTH ANIMATED SUBMIT HANDLER ===
    function submitCart(btnElement) {
        var form = document.getElementById('addToCartForm');
        var formData = new FormData(form);
        
        // 1. VALIDATION: Check Size Selection
        var sizeContainer = document.querySelector('.size-options');
        if(sizeContainer) {
            var sizeChecked = document.querySelector('input[name="size"]:checked');
            if(!sizeChecked) {
                showToast("⚠️ Please select your size!", "warning");
                // Visual Shake
                sizeContainer.style.transition = "0.1s";
                sizeContainer.style.transform = "translateX(5px)";
                setTimeout(() => sizeContainer.style.transform = "translateX(-5px)", 100);
                setTimeout(() => sizeContainer.style.transform = "translateX(0)", 200);
                return;
            }
        }

        // 2. SETUP ANIMATION ELEMENTS
        if(!btnElement) btnElement = document.querySelector('.add-cart-btn');
        var textSpan = btnElement.querySelector('.btn-text');
        var videoOverlay = btnElement.querySelector('.btn-video-overlay');
        var video = videoOverlay ? videoOverlay.querySelector('video') : null;

        // 3. SMOOTH MORPH ANIMATION
        // Get current dimensions for smooth transition
        var originalWidth = btnElement.offsetWidth;
        var originalHeight = btnElement.offsetHeight;
        
        // Set explicit dimensions for smooth morphing
        btnElement.style.width = originalWidth + 'px';
        btnElement.style.height = originalHeight + 'px';
        
        // Force browser reflow for smooth animation
        void btnElement.offsetWidth;
        
        // Small delay for ultra-smooth transition
        setTimeout(() => {
            // Add loading class to morph the button
            btnElement.classList.add('loading');
            
            // Prepare and play video smoothly
            if(video) {
                // Preload and reset video
                video.load();
                video.currentTime = 0;
                
                // Play video with smooth fade-in
                setTimeout(() => {
                    video.play().catch(e => console.log('Video autoplay prevented'));
                }, 100); // Small delay for smooth fade-in
            }
        }, 50);

        // 4. AJAX REQUEST
        fetch('sproduct.php', {
            method: 'POST',
            body: formData
        })
        .then(res => res.json())
        .then(data => {
            // Wait for animation to complete (match video duration)
            setTimeout(() => {
                if(data.status === 'success') {
                    showToast("✅ Added to Cart!", "success");
                    
                    // Smooth reset after success
                    setTimeout(() => {
                        btnElement.classList.remove('loading');
                        // Remove inline styles for clean reset
                        btnElement.style.width = '';
                        btnElement.style.height = '';
                    }, 600);
                    
                } else if(data.status === 'login_required') {
                    showToast("Please log in first", "warning");
                    setTimeout(() => {
                        window.location.href = 'login.php';
                    }, 1200);
                } else if(data.status === 'error') {
                    showToast(data.message || "Failed to add item", "error");
                    // Reset button smoothly on error
                    btnElement.classList.remove('loading');
                    btnElement.style.width = '';
                    btnElement.style.height = '';
                } else {
                    showToast("Something went wrong", "error");
                    btnElement.classList.remove('loading');
                    btnElement.style.width = '';
                    btnElement.style.height = '';
                }
            }, 2000); // Increased timing for smoother experience
        })
        .catch(error => {
            setTimeout(() => {
                showToast("Connection error. Try again.", "error");
                btnElement.classList.remove('loading');
                btnElement.style.width = '';
                btnElement.style.height = '';
            }, 2000);
        });
    }
</script>
<?php include 'footer.php'; ?>