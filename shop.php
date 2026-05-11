<?php 
session_start();
include 'db_connect.php'; 
include 'header.php'; 

// === 1. FILTER & SORT LOGIC ===
$where = [];
$order_by = "ORDER BY created_at DESC";

if(isset($_GET['cat_id'])) {
    $cat_id = $_GET['cat_id'];
    $where[] = "(category_id = $cat_id OR category_id IN (SELECT category_id FROM categories WHERE parent_id = $cat_id))";
}

// B. Price Range
$min_price = (isset($_GET['min_price']) && is_numeric($_GET['min_price'])) ? (int)$_GET['min_price'] : 0;
$max_price = (isset($_GET['max_price']) && is_numeric($_GET['max_price'])) ? (int)$_GET['max_price'] : 10000;
$where[] = "price BETWEEN $min_price AND $max_price";

if(isset($_GET['season'])) {
    $seas = $conn->real_escape_string($_GET['season']);
    $where[] = "season = '$seas'";
}
if(isset($_GET['offer']) && $_GET['offer'] == 'bogo') {
    $where[] = "is_bogo = 1";
}

if(isset($_GET['sort'])) {
    $sort = $_GET['sort'];
    if($sort == 'price_low') { $order_by = "ORDER BY price ASC"; }
    elseif($sort == 'price_high') { $order_by = "ORDER BY price DESC"; }
    elseif($sort == 'discount') { $order_by = "ORDER BY discount_percent DESC"; }
}

$sql = "SELECT * FROM products";
if(count($where) > 0) { $sql .= " WHERE " . implode(' AND ', $where); }
$sql .= " " . $order_by;
$products = $conn->query($sql);

// --- CUSTOM CATEGORY ORDER LOGIC ---
$desired_order = ['Men', 'Women', 'Kids', 'Footwear', 'Accessories', 'Summer Collection', 'Winter Collection'];
$parents = $conn->query("SELECT * FROM categories WHERE parent_id IS NULL GROUP BY name");
$cat_map = [];
while($p = $parents->fetch_assoc()) {
    $cat_map[$p['name']] = $p;
}
?>

<style>
    /* === TOAST NOTIFICATION OVERRIDE (White & Translucent) === */
    #toast-box {
        visibility: hidden;
        min-width: 250px;
        background-color: rgba(255, 255, 255, 0.95); /* White Translucent */
        color: #000;
        text-align: left;
        border-radius: 4px;
        padding: 12px 15px;
        position: fixed;
        z-index: 10000;
        right: 30px;
        bottom: 30px;
        font-size: 13px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.15);
        border: 1px solid #e1e1e1;
        display: flex;
        align-items: center;
        justify-content: space-between;
        opacity: 0;
        transition: opacity 0.3s, bottom 0.3s;
    }
    #toast-box.show {
        visibility: visible;
        opacity: 1;
        bottom: 50px;
    }
    .toast-close {
        color: #999;
        cursor: pointer;
        font-size: 16px;
        margin-left: 10px;
    }
    .toast-close:hover { color: #333; }

    /* === SHOP LAYOUT === */
    .shop-container { 
        display: flex; 
        padding: 20px 60px; 
        height: calc(100vh - 80px); 
        overflow: hidden; 
        gap: 40px; 
        position: relative; 
    }
    .sidebar { 
        width: 250px; 
        flex-shrink: 0; 
        border-right: 1px solid #eaeaec; 
        padding-right: 20px; 
        overflow-y: auto; 
    }
    .sidebar::-webkit-scrollbar { display: none; }
    .sidebar-title { font-size: 16px; font-weight: 700; text-transform: uppercase; margin-bottom: 20px; color: #282c3f; display: block; border-bottom: 2px solid #eaeaea; padding-bottom: 10px; }
    
    .category-group { margin-bottom: 10px; border-bottom: 1px solid #f5f5f6; }
    .cat-heading { 
        font-size: 14px; font-weight: 700; color: #282c3f; padding: 12px 0; 
        display: flex; justify-content: space-between; align-items: center; 
        cursor: pointer; text-transform: uppercase; transition: color 0.3s;
    }
    .cat-heading:hover { color: #088178; }
    .cat-heading i { transition: transform 0.3s ease; font-size: 12px; color: #999; }
    .cat-heading.active i { transform: rotate(180deg); color: #088178; }
    
    .sub-cat-list { list-style: none; padding: 0; max-height: 0; overflow: hidden; transition: max-height 0.3s ease-out; padding-left: 5px; }
    .sub-cat-list li { margin-bottom: 10px; }
    .sub-cat-list a { text-decoration: none; font-size: 14px; color: #535766; display: flex; align-items: center; transition:0.2s; }
    .sub-cat-list a:hover { color: #ff3f6c; font-weight: 600; }
    .sub-cat-list input { margin-right: 10px; accent-color: #ff3f6c; cursor: pointer; }

    .price-filter { margin-bottom: 30px; }
    .price-inputs { display: flex; justify-content: space-between; margin-top: 10px; }
    .price-inputs input { width: 45%; padding: 5px; border: 1px solid #ddd; border-radius: 4px; font-size: 13px; }
    .range-slider { width: 100%; margin: 15px 0; accent-color: #088178; cursor: pointer; }

    .product-area { 
        flex-grow: 1; 
        display: flex; flex-direction: column; height: 100%; overflow: hidden; position: relative; z-index: 1; 
    }
    .product-area::-webkit-scrollbar { display: none; }
    .shop-header-bar { 
        flex-shrink: 0; display: flex; justify-content: space-between; align-items: center; 
        margin-bottom: 20px; padding-bottom: 10px; border-bottom: 1px solid #eaeaea; 
        background: #fff; top: 0; padding: 15px 0; position: sticky; z-index: 998; 
    }
    .product-count { font-size: 14px; color: #555; }
    .product-count span { font-weight: 700; color: #000; }
    
    .sort-box { position: relative; display: inline-block; }
    .sort-btn { background: #fff; border: 1px solid #ddd; padding: 8px 15px; font-size: 14px; cursor: pointer; border-radius: 20px; display: flex; align-items: center; gap: 8px; }
    .sort-btn:hover { border-color: #088178; }
    .sort-dropdown { 
        display: none; position: absolute; right: 0; background-color: #fff; 
        min-width: 180px; box-shadow: 0 8px 16px rgba(0,0,0,0.1); z-index: 1000; 
        border-radius: 5px; margin-top: 5px; 
    }
    .sort-box:hover .sort-dropdown { display: block; }
    .sort-dropdown a { color: #333; padding: 10px 15px; text-decoration: none; display: block; font-size: 13px; }
    .sort-dropdown a:hover { background-color: #f9f9f9; color: #088178; }

    .pro-container { 
        flex-grow: 1; overflow-y: auto; padding-bottom: 50px; 
        display: flex; flex-wrap: wrap; gap: 25px; align-content: flex-start; 
        -ms-overflow-style: none; scrollbar-width: none;  
    }
    .pro-container::-webkit-scrollbar { display: none; }
    .pro { width: 23%; min-width: 230px; padding: 10px 12px; border: 1px solid #eaeaec; border-radius: 8px; cursor: pointer; transition: 0.2s ease; position: relative; }
    .pro:hover { box-shadow: 0 10px 20px rgba(0,0,0,0.08); transform: translateY(-5px); }
    
    .pro img { width: 100%; height: 250px; object-fit: cover; border-radius: 15px; }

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
        
        /* Flexbox Centering */
        display: flex; 
        justify-content: center; 
        align-items: center;
        
        transition: 0.2s;
    }
    
    /* Removed background-color change on hover as requested */
    .pro .cart:hover {
        border-color: #088178;
        transform: scale(1.1);
    }

    .pro .des { text-align: start; padding: 10px 0; }
    .pro h5 { font-size: 14px; color: #1a1a1a; }
    .pro h4 { font-size: 15px; font-weight: 700; color: #088178; }
    .pro .des .star i { font-size: 12px; color: #f3b519; }
    #navbar li a { color: #1a1a1a; } 
    #navbar li a:hover, #navbar li a.active { color: #088178; }
    @media (max-width: 799px) { .shop-container { flex-direction: column; padding: 20px; } .sidebar { width: 100%; border-right: none; } .pro { width: 45%; } }
    @media (max-width: 477px) { .pro { width: 100%; } }
</style>

<div id="toast-box">
    <span id="toast-msg">Notification</span>
    <i class="fas fa-times toast-close" onclick="hideToast()"></i>
</div>

<section id="page-header">
    <h2>#shop</h2>
    <p>Curated collections and hand-picked items for every style</p>
</section>

<div class="shop-container">
    <aside class="sidebar">
    <div class="price-filter">
        <span class="sidebar-title">Price Range</span>
        <form method="GET" action="shop.php">
    <?php if(isset($_GET['cat_id'])): ?><input type="hidden" name="cat_id" value="<?php echo $_GET['cat_id']; ?>"><?php endif; ?>
    <?php if(isset($_GET['season'])): ?><input type="hidden" name="season" value="<?php echo $_GET['season']; ?>"><?php endif; ?>
    
    <input type="range" class="range-slider" min="0" max="10000" step="100" value="<?php echo $max_price; ?>" 
           oninput="document.getElementById('max_input').value = this.value">
    
    <div class="price-inputs">
        <input type="number" name="min_price" value="<?php echo $min_price; ?>" placeholder="Min">
        <input type="number" id="max_input" name="max_price" value="<?php echo $max_price; ?>" placeholder="Max">
    </div>
    <button class="normal" style="width:100%; margin-top:10px; padding: 8px; font-size:12px;">Apply Price</button>
</form>
    </div>

    <span class="sidebar-title">Categories</span>
    <?php 
    foreach($desired_order as $cat_name): 
        if(!isset($cat_map[$cat_name])) continue; 
        $parent = $cat_map[$cat_name];
        $is_season = ($cat_name == 'Summer Collection' || $cat_name == 'Winter Collection');
        $click_action = $is_season ? "window.location.href='shop.php?season=" . explode(' ', $cat_name)[0] . "'" : "toggleCategory(this)";
    ?>
        <div class="category-group">
            <div class="cat-heading" onclick="<?php echo $click_action; ?>">
                <span><?php echo $parent['name']; ?></span>
                <?php if(!$is_season): ?><i class="fas fa-chevron-down"></i><?php endif; ?>
            </div>
            
            <?php if(!$is_season): ?>
            <ul class="sub-cat-list">
                <?php 
                $pid = $parent['category_id'];
                $subs = $conn->query("SELECT * FROM categories WHERE parent_id = $pid GROUP BY name ORDER BY name ASC");
                while($sub = $subs->fetch_assoc()):
                    $isActive = (isset($_GET['cat_id']) && $_GET['cat_id'] == $sub['category_id']);
                    $style = $isActive ? 'color:#ff3f6c; font-weight:700;' : '';
                    $checked = $isActive ? 'checked' : '';
                ?>
                    <li>
                        <a href="shop.php?cat_id=<?php echo $sub['category_id']; ?>" style="<?php echo $style; ?>">
                            <input type="checkbox" <?php echo $checked; ?> class="active-check"> 
                            <?php echo $sub['name']; ?>
                        </a>
                    </li>
                <?php endwhile; ?>
            </ul>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>
    <br>
    <button class="normal" onclick="window.location.href='shop.php'" style="width:100%;">Clear All Filters</button>
</aside>

    <div class="product-area">
        <div class="shop-header-bar">
            <div class="product-count">Showing <span><?php echo $products->num_rows; ?></span> Products</div>
            <div class="sort-box">
                <div class="sort-btn">Sort by: <strong>Filter</strong> <i class="fas fa-angle-down"></i></div>
                <div class="sort-dropdown">
                    <?php $url = "shop.php?"; if(isset($_GET['cat_id'])) $url .= "cat_id=".$_GET['cat_id']."&"; if(isset($_GET['min_price'])) $url .= "min_price=".$_GET['min_price']."&max_price=".$_GET['max_price']."&"; ?>
                    <a href="<?php echo $url; ?>sort=recommended">Recommended</a>
                    <a href="<?php echo $url; ?>sort=price_low">Price: Low to High</a>
                    <a href="<?php echo $url; ?>sort=price_high">Price: High to Low</a>
                    <a href="<?php echo $url; ?>sort=discount">Better Discount</a>
                </div>
            </div>
        </div>

        <div class="pro-container">
            <?php if($products->num_rows > 0): ?>
                <?php while($row = $products->fetch_assoc()): 
                    $heart_color = "#333";
                    if(isset($_SESSION['user_id'])) {
                        $uid = $_SESSION['user_id'];
                        $pid = $row['product_id'];
                        $w_check = $conn->query("SELECT * FROM wishlist WHERE user_id=$uid AND product_id=$pid");
                        if($w_check && $w_check->num_rows > 0) { $heart_color = "red"; }
                    }
                    
                    // FIX 1: Logic to decide Redirect vs Direct Add
                    $cat_id_check = $row['category_id'];
                    // Assumption: Cat ID 5 is Accessory. Also checking keywords.
                    $needs_size = true; 
                    if($cat_id_check == 5 || strpos(strtolower($row['name']), 'bag') !== false || strpos(strtolower($row['name']), 'watch') !== false) {
                        $needs_size = false;
                    }
                ?>
                <div class="pro">
                    <i class="fas fa-heart" onclick="toggleWishlist(this, <?php echo $row['product_id']; ?>)" style="position:absolute; top:10px; right:10px; color:<?php echo $heart_color; ?>; cursor:pointer; font-size:18px; z-index:10;"></i>
                    <img src="<?php echo file_exists($row['image_main']) ? $row['image_main'] : 'image/products/f1.jpg'; ?>" onclick="window.location.href='sproduct.php?product_id=<?php echo $row['product_id']; ?>'" alt="">
                    <div class="des">
                        <span><?php echo $row['brand']; ?></span>
                        <h5><?php echo $row['name']; ?></h5>
                        <h4>₹<?php echo number_format($row['price']); ?> 
                            <?php if($row['discount_percent'] > 0): ?><span style="color: #ff3f6c; font-size: 12px;">(<?php echo $row['discount_percent']; ?>% OFF)</span><?php endif; ?>
                        </h4>
                        <div style="font-size: 12px; margin-top: 5px;">
                            <?php if($row['stock_quantity'] == 0): ?><span style="color: red; font-weight: bold;">OUT OF STOCK</span>
                            <?php else: ?><span style="color: #088178;">In Stock: <?php echo $row['stock_quantity']; ?></span><?php endif; ?>
                        </div>
                    </div>
                    
                    <?php if($needs_size): ?>
                        <a href="sproduct.php?product_id=<?php echo $row['product_id']; ?>"><i class="fal fa-shopping-cart cart"></i></a>
                    <?php else: ?>
                        <a href="javascript:void(0);" onclick="directAddToCart(<?php echo $row['product_id']; ?>)"><i class="fal fa-shopping-cart cart"></i></a>
                    <?php endif; ?>
                </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div style="width:100%; text-align:center; padding:50px;"><h3>No products found.</h3></div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
    // === NEW TOAST FUNCTION ===
    function showToast(message) {
        var toast = document.getElementById("toast-box");
        var msg = document.getElementById("toast-msg");
        if(toast && msg) {
            msg.innerText = message; 
            toast.className = "show"; 
            setTimeout(function(){ 
                toast.className = toast.className.replace("show", ""); 
            }, 3000); 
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

    function toggleCategory(header) {
        var content = header.nextElementSibling;
        if (!content || !content.classList.contains('sub-cat-list')) return;
        var isOpening = !header.classList.contains("active");
        var allHeaders = document.querySelectorAll('.cat-heading');
        var allLists = document.querySelectorAll('.sub-cat-list');
        allHeaders.forEach(h => h.classList.remove("active"));
        allLists.forEach(l => l.style.maxHeight = null);
        if (isOpening) {
            header.classList.add("active");
            content.style.maxHeight = content.scrollHeight + "px";
        }
    }

    document.addEventListener("DOMContentLoaded", function() {
        var activeCheck = document.querySelector('.sub-cat-list input:checked');
        if(activeCheck) {
            var list = activeCheck.closest('.sub-cat-list');
            var header = list.previousElementSibling;
            if(header) {
                header.classList.add("active");
                list.style.maxHeight = list.scrollHeight + "px";
            }
        }
    });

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