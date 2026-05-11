<?php 
if (session_status() === PHP_SESSION_NONE) { session_start(); }
include 'db_connect.php'; 
include 'header.php'; 

// 1. FETCH FEATURED PRODUCTS (Random 8 items)
$sql_featured = "SELECT * FROM products ORDER BY RAND() LIMIT 8";
$featured_products = $conn->query($sql_featured);

// 2. FETCH NEW ARRIVALS (Latest 8 items)
$sql_new = "SELECT * FROM products ORDER BY created_at DESC LIMIT 8";
$new_products = $conn->query($sql_new);
?>
<style>
    /* Fix Product Layout Size matching Shop.php */
    .pro-container .pro {
        width: 23%;
        min-width: 230px;
        padding: 10px 12px;
        border: 1px solid #eaeaec;
        border-radius: 25px;
        cursor: pointer;
        box-shadow: 20px 20px 30px rgba(0, 0, 0, 0.02);
        margin: 15px 0;
        transition: 0.2s ease;
        position: relative;
    }
    .pro-container .pro img {
        width: 100%;
        height: 250px; 
        object-fit: cover; 
        border-radius: 20px;
    }
    
    /* FIX 1: Centered Cart Icon & No Hover BG Change */
    .pro .cart {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background-color: #e8f6ea;
        color: #088178;
        border: 1px solid #cce7d0;
        position: absolute;
        bottom: 20px;
        right: 10px;
        display: flex; 
        justify-content: center; 
        align-items: center;
        transition: 0.2s;
    }
    .pro .cart:hover {
        border-color: #088178;
        transform: scale(1.1);
    }
    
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

    @media (max-width: 477px) {
        .pro-container .pro { width: 46%; margin: 5px; }
    }
</style>

<div id="toast-box">
    <span id="toast-msg">Notification</span>
    <i class="fas fa-times toast-close" onclick="hideToast()"></i>
</div>

<section id="hero">
    <h4>Trade-in-offer</h4>
    <h2>Super value deals</h2>
    <h1>On all products</h1>
    <p>Save more with coupons & up to 70% off!</p>
    <button onclick="window.location.href='shop.php'">Shop Now</button>
</section>

<section id="feature" class="section-p1">
    <div class="fe-box"><img src="image/features/f1.png" alt=""><h6>Free Shipping</h6></div>
    <div class="fe-box"><img src="image/features/f2.png" alt=""><h6>Online Order</h6></div>
    <div class="fe-box"><img src="image/features/f3.png" alt=""><h6>Save Money</h6></div>
    <div class="fe-box"><img src="image/features/f4.png" alt=""><h6>Promotions</h6></div>
    <div class="fe-box"><img src="image/features/f5.png" alt=""><h6>Happy Sell</h6></div>
    <div class="fe-box"><img src="image/features/f6.png" alt=""><h6>F24/7 Support</h6></div>
</section>

<section id="product1" class="section-p1">
    <h2>Featured Products</h2>
    <p>Our Collection With New Modern Design</p>
    <div class="pro-container">
        <?php if($featured_products && $featured_products->num_rows > 0): ?>
            <?php while($row = $featured_products->fetch_assoc()): 
                $pid = $row['product_id'];
                $heart_color = "#333";
                if(isset($_SESSION['user_id'])) {
                    $uid = $_SESSION['user_id'];
                    $w_check = $conn->query("SELECT * FROM wishlist WHERE user_id=$uid AND product_id=$pid");
                    if($w_check && $w_check->num_rows > 0) { $heart_color = "red"; }
                }
                $rate_res = $conn->query("SELECT AVG(rating) as avg_rate, COUNT(*) as count FROM reviews WHERE product_id=$pid");
                $avg_rating = 0; $count = 0;
                if($rate_res) {
                    $rate_data = $rate_res->fetch_assoc();
                    $count = $rate_data['count'];
                    if($count > 0) {
                        $avg_val = $rate_data['avg_rate'];
                        $avg_rating = (fmod($avg_val, 1) == 0) ? (int)$avg_val : round($avg_val, 1);
                    }
                }

                // FIX 1: Logic
                $cat_id_check = $row['category_id'];
                $needs_size = true; 
                if($cat_id_check == 5 || strpos(strtolower($row['name']), 'bag') !== false || strpos(strtolower($row['name']), 'watch') !== false) {
                    $needs_size = false;
                }
            ?>
                <div class="pro">
                    <i class="fas fa-heart" onclick="toggleWishlist(this, <?php echo $pid; ?>)" 
                       style="position:absolute; top:10px; right:10px; color:<?php echo $heart_color; ?>; cursor:pointer; font-size:18px; z-index:10;">
                    </i>
                    <img src="<?php echo file_exists($row['image_main']) ? $row['image_main'] : 'image/products/f1.jpg'; ?>" 
                         onclick="window.location.href='sproduct.php?product_id=<?php echo $pid; ?>'" alt="">
                    <div class="des">
                        <span><?php echo $row['brand']; ?></span>
                        <h5><?php echo $row['name']; ?></h5>
                        <div class="star" style="margin-top: 5px; display: flex; align-items: center; gap: 5px;">
                            <?php if($count > 0): ?>
                                <span style="font-size: 13px; font-weight: 800; color: #03a685;">
                                    <?php echo $avg_rating; ?> <i class="fas fa-star" style="font-size: 11px; color: #f3b519;"></i>
                                </span>
                                <span style="font-size: 11px; color: #999;">(<?php echo $count; ?>)</span>
                            <?php else: ?>
                                <i class="far fa-star" style="color: #ccc; font-size: 12px;"></i>
                            <?php endif; ?>
                        </div>
                        <h4>₹<?php echo number_format($row['price']); ?></h4>
                    </div>
                    <?php if($needs_size): ?>
                        <a href="sproduct.php?product_id=<?php echo $row['product_id']; ?>"><i class="fal fa-shopping-cart cart"></i></a>
                    <?php else: ?>
                        <a href="javascript:void(0);" onclick="directAddToCart(<?php echo $row['product_id']; ?>)"><i class="fal fa-shopping-cart cart"></i></a>
                    <?php endif; ?>
                </div>
            <?php endwhile; ?>
        <?php endif; ?>
    </div>
</section>

<section id="banner" class="section-m1">
    <h4>Repair Services</h4>
    <h2>Up to <span>70% Off</span> - All T-Shirts & Accessories</h2>
    <button class="normal" onclick="window.location.href='shop.php'">Explore More</button>
</section>

<section id="product1" class="section-p1">
    <h2>New Arrivals</h2>
    <p> Collection New Modern Design</p>
    <div class="pro-container">
        <?php if($new_products && $new_products->num_rows > 0): ?>
            <?php while($row = $new_products->fetch_assoc()): 
                $pid = $row['product_id'];
                $heart_color = "#333";
                if(isset($_SESSION['user_id'])) {
                    $uid = $_SESSION['user_id'];
                    $w_check = $conn->query("SELECT * FROM wishlist WHERE user_id=$uid AND product_id=$pid");
                    if($w_check && $w_check->num_rows > 0) { $heart_color = "red"; }
                }
                $rate_res = $conn->query("SELECT AVG(rating) as avg_rate, COUNT(*) as count FROM reviews WHERE product_id=$pid");
                $avg_rating = 0; $count = 0;
                if($rate_res) {
                    $rate_data = $rate_res->fetch_assoc();
                    $count = $rate_data['count'];
                    if($count > 0) {
                        $avg_val = $rate_data['avg_rate'];
                        $avg_rating = (fmod($avg_val, 1) == 0) ? (int)$avg_val : round($avg_val, 1);
                    }
                }
                
                // FIX 1: Logic
                $cat_id_check = $row['category_id'];
                $needs_size = true; 
                if($cat_id_check == 5 || strpos(strtolower($row['name']), 'bag') !== false || strpos(strtolower($row['name']), 'watch') !== false) {
                    $needs_size = false;
                }
            ?>
                <div class="pro">
                    <i class="fas fa-heart" onclick="toggleWishlist(this, <?php echo $pid; ?>)" 
                       style="position:absolute; top:10px; right:10px; color:<?php echo $heart_color; ?>; cursor:pointer; font-size:18px; z-index:10;">
                    </i>
                    <img src="<?php echo file_exists($row['image_main']) ? $row['image_main'] : 'image/products/f1.jpg'; ?>" 
                         onclick="window.location.href='sproduct.php?product_id=<?php echo $pid; ?>'" alt="">
                    <div class="des">
                        <span><?php echo $row['brand']; ?></span>
                        <h5><?php echo $row['name']; ?></h5>
                        <div class="star" style="margin-top: 5px; display: flex; align-items: center; gap: 5px;">
                            <?php if($count > 0): ?>
                                <span style="font-size: 13px; font-weight: 800; color: #03a685;">
                                    <?php echo $avg_rating; ?> <i class="fas fa-star" style="font-size: 11px; color: #f3b519;"></i>
                                </span>
                                <span style="font-size: 11px; color: #999;">(<?php echo $count; ?>)</span>
                            <?php else: ?>
                                <i class="far fa-star" style="color: #ccc; font-size: 12px;"></i>
                            <?php endif; ?>
                        </div>
                        <h4>₹<?php echo number_format($row['price']); ?></h4>
                    </div>
                    <?php if($needs_size): ?>
                        <a href="sproduct.php?product_id=<?php echo $row['product_id']; ?>"><i class="fal fa-shopping-cart cart"></i></a>
                    <?php else: ?>
                        <a href="javascript:void(0);" onclick="directAddToCart(<?php echo $row['product_id']; ?>)"><i class="fal fa-shopping-cart cart"></i></a>
                    <?php endif; ?>
                </div>
            <?php endwhile; ?>
        <?php endif; ?>
    </div>
</section>

<section id="sm-banner" class="section-p1">
    <div class="banner-box">
        <h4>crazy deals</h4>
        <h2>buy 1 get 1 free</h2>
        <span>The best classic dress is on sale at Lunelle</span>
        <button class="white"onclick="window.location.href='shop.php?offer=bogo'">Learn More</button>
    </div>
    <div class="banner-box banner-box2">
        <h4>spring/summer</h4>
        <h2>upcoming season</h2>
        <span>The best classic dress is on sale at cara</span>
        <button class="white"onclick="window.location.href='shop.php'">Collection</button>
    </div>
</section>

<section id="banner3">
    <div class="banner-box"onclick="window.location.href='shop.php?season=Winter'"><h2>SEASONAL SALE</h2><h3>Winter Collection -50% OFF</h3></div>
    <div class="banner-box banner-box2"onclick="window.location.href='shop.php?cat_id=100'"><h2>NEW FOOTWEAR</h2><h3>Spring / Summer 2026</h3></div>
    <div class="banner-box banner-box3"onclick="window.location.href='shop.php?cat_id=6'"><h2>T-SHIRTS</h2><h3>New Trendy Prints</h3></div>
</section>

<?php if(!isset($_SESSION['user_id'])): ?>
<section id="newsletter" class="section-p1 section-m1">
    <div class="newstext">
        <h4>Sign Up for Newsletters</h4>
        <p>Get E-mail updates about our latest shop and <span>special offers.</span></p>
    </div>
    <div class="form">
        <input type="text" placeholder="Your email address">
        <button class="normal">Sign Up</button>
    </div>
</section>
<?php endif; ?>

<script>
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

    // === DIRECT ADD TO CART AJAX ===
    function directAddToCart(pid) {
        fetch('ajax_add_to_cart.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: 'product_id=' + pid
        })
        .then(res => res.json())
        .then(data => {
            if(data.status === 'success') {
                showToast("✅ Added to Cart Successfully!");
            } else if (data.status === 'login_required') {
                window.location.href = 'login.php';
            }
        });
    }

    function toggleWishlist(element, productId) {
        fetch('api_wishlist.php', { method: 'POST', headers: { 'Content-Type': 'application/x-www-form-urlencoded' }, body: 'product_id=' + productId })
        .then(response => response.json())
        .then(data => {
            if(data.status === 'added') { element.style.color = 'red'; showToast("❤️ Added to Wishlist"); }
            else if (data.status === 'removed') { element.style.color = '#333'; showToast("💔 Removed from Wishlist"); }
            else if (data.status === 'login_required') { window.location.href = 'login.php'; }
        });
    }
</script>

<?php include 'footer.php'; ?>