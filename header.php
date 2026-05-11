<?php 
if (session_status() === PHP_SESSION_NONE) { session_start(); } 
include 'db_connect.php';
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>LUNELLE - Fashion Ecommerce</title>
        <link rel="stylesheet" href="https://pro.fontawesome.com/releases/v5.10.0/css/all.css">
        <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
        
        <style>
            /* === PROFESSIONAL TOAST NOTIFICATION (FIXED) === */
            #toast-box {
                visibility: hidden;
                min-width: 300px;
                max-width: 400px;
                background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
                color: #2d3436;
                text-align: left;
                border-radius: 12px;
                padding: 16px 20px;
                position: fixed;
                z-index: 10000;
                right: 30px; 
                bottom: 30px;
                font-size: 14px;
                font-weight: 500;
                box-shadow: 0 8px 24px rgba(0,0,0,0.15), 0 2px 6px rgba(0,0,0,0.08);
                border-left: 4px solid #088178;
                opacity: 0;
                transform: translateX(400px);
                transition: all 0.4s cubic-bezier(0.68, -0.55, 0.265, 1.55);
                display: flex;
                align-items: center;
                gap: 14px;
            }
            
            #toast-box.show {
                visibility: visible;
                opacity: 1;
                transform: translateX(0);
            }
            
            #toast-box.hide {
                opacity: 0;
                transform: translateX(400px);
            }
            
            #toast-box .toast-icon {
                width: 40px;
                height: 40px;
                border-radius: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
                flex-shrink: 0;
                background: linear-gradient(135deg, #088178 0%, #0a9d91 100%);
                box-shadow: 0 4px 12px rgba(8, 129, 120, 0.3);
            }
            
            #toast-box .toast-icon i {
                color: #ffffff;
                font-size: 18px;
            }
            
            #toast-box .toast-content {
                flex: 1;
            }
            
            #toast-box .toast-title {
                font-weight: 600;
                font-size: 15px;
                color: #088178;
                margin-bottom: 4px;
            }
            
            #toast-box #toast-msg {
                font-size: 13px;
                color: #636e72;
                line-height: 1.4;
            }
            
            #toast-box .toast-close {
                width: 24px;
                height: 24px;
                border-radius: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
                cursor: pointer;
                transition: all 0.2s;
                color: #b2bec3;
                flex-shrink: 0;
            }
            
            #toast-box .toast-close:hover {
                background: rgba(0,0,0,0.05);
                color: #636e72;
            }
            
            /* Toast Variants - SUCCESS (default - green) */
            #toast-box.success {
                border-left-color: #088178;
            }
            #toast-box.success .toast-icon {
                background: linear-gradient(135deg, #088178 0%, #0a9d91 100%);
                box-shadow: 0 4px 12px rgba(8, 129, 120, 0.3);
            }
            #toast-box.success .toast-title {
                color: #088178;
            }
            
            /* Toast Variants - WARNING (yellow/orange) */
            #toast-box.warning {
                border-left-color: #f39c12;
            }
            #toast-box.warning .toast-icon {
                background: linear-gradient(135deg, #fdcb6e 0%, #f39c12 100%);
                box-shadow: 0 4px 12px rgba(253, 203, 110, 0.3);
            }
            #toast-box.warning .toast-title {
                color: #f39c12;
            }
            
            /* Toast Variants - ERROR (red) */
            #toast-box.error {
                border-left-color: #d63031;
            }
            #toast-box.error .toast-icon {
                background: linear-gradient(135deg, #ff7675 0%, #d63031 100%);
                box-shadow: 0 4px 12px rgba(255, 118, 117, 0.3);
            }
            #toast-box.error .toast-title {
                color: #d63031;
            }

            /* === PROFESSIONAL ADD TO CART BUTTON === */
            .add-btn {
                position: absolute;
                bottom: 15px; 
                right: 10px;
                width: 45px;
                height: 45px;
                border-radius: 12px;
                background: linear-gradient(135deg, #e8f6ea 0%, #d4f1e0 100%);
                color: #088178;
                border: 2px solid #cce7d0;
                display: flex;
                justify-content: center;
                align-items: center;
                cursor: pointer;
                transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
                overflow: hidden;
                box-shadow: 0 2px 8px rgba(8, 129, 120, 0.15);
            }
            
            .add-btn:hover {
                transform: translateY(-2px);
                box-shadow: 0 4px 16px rgba(8, 129, 120, 0.25);
                background: linear-gradient(135deg, #d4f1e0 0%, #b8e6d0 100%);
                border-color: #088178;
            }
            
            .add-btn i {
                font-size: 18px;
                transition: transform 0.3s ease;
            }
            
            /* Loading State */
            .add-btn.loading {
                pointer-events: none;
                background: #ffffff;
                border-color: #e8f6ea;
                animation: pulse-border 1.5s ease-in-out infinite;
            }
            
            .add-btn.loading i {
                animation: spin 1s linear infinite;
                color: #088178;
            }
            
            @keyframes pulse-border {
                0%, 100% { 
                    border-color: #e8f6ea;
                    box-shadow: 0 0 0 0 rgba(8, 129, 120, 0.4);
                }
                50% { 
                    border-color: #088178;
                    box-shadow: 0 0 0 8px rgba(8, 129, 120, 0);
                }
            }

            /* Success State */
            .add-btn.success {
                background: linear-gradient(135deg, #088178 0%, #0a9d91 100%);
                border-color: #088178;
                animation: success-pop 0.5s cubic-bezier(0.68, -0.55, 0.265, 1.55);
            }
            
            .add-btn.success i {
                color: #ffffff;
                animation: check-mark 0.5s ease;
            }
            
            @keyframes spin { 
                0% { transform: rotate(0deg); } 
                100% { transform: rotate(360deg); } 
            }
            
            @keyframes success-pop { 
                0% { transform: scale(1); } 
                50% { transform: scale(1.15); } 
                100% { transform: scale(1); } 
            }
            
            @keyframes check-mark {
                0% { transform: scale(0) rotate(-45deg); opacity: 0; }
                50% { transform: scale(1.2) rotate(0deg); }
                100% { transform: scale(1) rotate(0deg); opacity: 1; }
            }

            /* Size Selector on Card */
            .card-size-select {
                position: absolute;
                bottom: 20px;
                right: 62px;
                padding: 8px 12px;
                font-size: 12px;
                font-weight: 500;
                border: 2px solid #dfe6e9;
                border-radius: 8px;
                background: rgba(255, 255, 255, 0.95);
                color: #2d3436;
                outline: none;
                cursor: pointer;
                opacity: 0;
                transform: translateX(10px);
                transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
                box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
                backdrop-filter: blur(5px);
            }
            
            .card-size-select:focus {
                border-color: #088178;
                box-shadow: 0 0 0 3px rgba(8, 129, 120, 0.1);
            }
            
            .pro:hover .card-size-select { 
                opacity: 1;
                transform: translateX(0);
            }

            /* === FIXED SEARCH BAR STYLES === */
            #search-box { 
                position: relative; 
                width: 35%; 
                margin: 0 15px; 
            }
            
            #search-input { 
                width: 100%; 
                padding: 11px 45px 11px 16px; 
                border: 2px solid #e8eef2; 
                border-radius: 10px; 
                background: #f8f9fa; 
                font-size: 14px; 
                color: #2d3436; 
                outline: none;
                transition: all 0.3s ease;
            }
            
            #search-input:focus { 
                border-color: #088178; 
                background: #ffffff; 
                box-shadow: 0 0 0 4px rgba(8, 129, 120, 0.08);
            }
            
            .search-icon { 
                position: absolute; 
                right: 16px; 
                top: 50%; 
                transform: translateY(-50%); 
                color: #95a5a6; 
                pointer-events: none;
                transition: color 0.3s ease;
            }
            
            #search-input:focus ~ .search-icon {
                color: #088178;
            }
            
            /* === FIXED SEARCH RESULTS DROPDOWN === */
            #search-results-list { 
                position: absolute; 
                top: calc(100% + 8px); 
                left: 0; 
                right: 0;
                width: 100%; 
                background: #ffffff; 
                border: 2px solid #e8eef2; 
                border-radius: 12px; 
                box-shadow: 0 12px 32px rgba(0, 0, 0, 0.12); 
                z-index: 1000; 
                display: none; 
                max-height: 400px; 
                overflow-y: auto;
                animation: slideDown 0.3s ease;
            }
            
            /* Search Result Item Styling */
            #search-results-list a {
                display: flex;
                align-items: center;
                gap: 12px;
                padding: 12px 16px;
                text-decoration: none;
                color: #2d3436;
                border-bottom: 1px solid #f0f0f0;
                transition: background 0.2s ease;
            }
            
            #search-results-list a:last-child {
                border-bottom: none;
            }
            
            #search-results-list a:hover {
                background: #f8f9fa;
            }
            
            #search-results-list img {
                width: 50px;
                height: 50px;
                object-fit: cover;
                border-radius: 8px;
                border: 1px solid #e8eef2;
            }
            
            #search-results-list .search-item-info {
                flex: 1;
            }
            
            #search-results-list .search-item-name {
                font-size: 14px;
                font-weight: 600;
                color: #2d3436;
                margin-bottom: 4px;
            }
            
            #search-results-list .search-item-price {
                font-size: 13px;
                color: #088178;
                font-weight: 600;
            }
            
            #search-results-list .no-results {
                padding: 20px;
                text-align: center;
                color: #95a5a6;
                font-size: 14px;
            }
            
            @keyframes slideDown {
                from {
                    opacity: 0;
                    transform: translateY(-10px);
                }
                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }
            
            /* Custom Scrollbar for Search Results */
            #search-results-list::-webkit-scrollbar {
                width: 6px;
            }
            
            #search-results-list::-webkit-scrollbar-track {
                background: #f1f1f1;
                border-radius: 10px;
            }
            
            #search-results-list::-webkit-scrollbar-thumb {
                background: #088178;
                border-radius: 10px;
            }
            
            #search-results-list::-webkit-scrollbar-thumb:hover {
                background: #066660;
            }
            
            /* Mobile Responsive */
            @media (max-width: 799px) {
                #header { 
                    flex-wrap: wrap; 
                    padding: 15px 20px; 
                }
                
                #search-box { 
                    order: 3; 
                    width: 100%; 
                    margin: 15px 0 0 0; 
                }
                
                .fa-bars { 
                    font-size: 24px; 
                    color: #1a1a1a; 
                    cursor: pointer; 
                }
                
                .card-size-select { 
                    opacity: 1;
                    transform: translateX(0);
                    right: 62px;
                }
                
                #toast-box {
                    right: 15px;
                    bottom: 15px;
                    left: 15px;
                    min-width: auto;
                    max-width: none;
                }
            }
        </style>
    </head>
    <body>

    <!-- Professional Toast Notification -->
    <div id="toast-box" class="success">
        <div class="toast-content">
            <div class="toast-title"></div>
            <span id="toast-msg">Item added to cart</span>
        </div>
        <div class="toast-close" onclick="hideToast()">
            <i class="fas fa-times"></i>
        </div>
    </div>

    <section id="header">
        <a href="index.php"><img src="image/L_U_N_E_L_L_E-removebg-preview.png" class="logo" alt=""></a>

        <div id="search-box">
            <input type="text" id="search-input" placeholder="Search for clothes, brands..." autocomplete="off">
            <i class="fas fa-search search-icon"></i>
            <div id="search-results-list"></div>
        </div>

        <div>
            <ul id="navbar">
                <li><a class="<?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>" href="index.php">Home</a></li>
                <li><a class="<?php echo basename($_SERVER['PHP_SELF']) == 'shop.php' && !isset($_GET['season']) ? 'active' : ''; ?>" href="shop.php">Shop</a></li>
                <li><a class="<?php echo basename($_SERVER['PHP_SELF']) == 'blog.php' ? 'active' : ''; ?>" href="blog.php">Blog</a></li>
                <li><a class="<?php echo basename($_SERVER['PHP_SELF']) == 'about.php' ? 'active' : ''; ?>" href="about.php">About</a></li>
                <li><a class="<?php echo basename($_SERVER['PHP_SELF']) == 'contact.php' ? 'active' : ''; ?>" href="contact.php">Contact</a></li>
                
                <?php if(isset($_SESSION['user_id'])): ?>
                     <li><a class="<?php echo basename($_SERVER['PHP_SELF']) == 'account.php' ? 'active' : ''; ?>" href="account.php"> Account</a></li>
                     <li id="lg-bag">
                        <a href="cart.php">
                            <i class="far fa-shopping-bag"></i>
                            <?php if(isset($_SESSION['cart']) && count($_SESSION['cart']) > 0): ?>
                                <span style="background:red; color:white; padding:2px 6px; border-radius:50%; font-size:10px; position:relative; top:-10px; left:-5px;"><?php echo count($_SESSION['cart']); ?></span>
                            <?php endif; ?>
                        </a>
                    </li>
                <?php else: ?>
                    <li><a class="<?php echo (basename($_SERVER['PHP_SELF']) == 'register.php') ? 'active' : ''; ?>" href="register.php">Sign Up</a></li>
                    <li id="lg-bag"><a href="cart.php"><i class="far fa-shopping-bag"></i></a></li>
                <?php endif; ?>
                <a href="#" id="close"><i class="far fa-times"></i></a>
            </ul>
        </div>
        
        <div id="mobile">
            <a href="cart.php"><i class="far fa-shopping-bag"></i></a>
            <i id="bar" class="fas fa-bars"></i>
        </div>
    </section>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script>
        $(document).ready(function(){
            $("#search-input").keyup(function(){
                var query = $(this).val();
                if(query != ""){
                    $.ajax({ 
                        url: "search.php", 
                        method: "POST", 
                        data: {query:query}, 
                        success: function(data){ 
                            $("#search-results-list").fadeIn(200); 
                            $("#search-results-list").html(data); 
                        } 
                    });
                } else { 
                    $("#search-results-list").fadeOut(200); 
                }
            });
            
            $(document).on('click', function(e) { 
                if (!$(e.target).closest('#search-box').length) { 
                    $("#search-results-list").fadeOut(200); 
                } 
            });
            
            const bar = document.getElementById('bar');
            const close = document.getElementById('close');
            const nav = document.getElementById('navbar');
            
            if (bar) { 
                bar.addEventListener('click', () => { 
                    nav.classList.add('active'); 
                }) 
            }
            
            if (close) { 
                close.addEventListener('click', () => { 
                    nav.classList.remove('active'); 
                }) 
            }
        });

        // === PROFESSIONAL ANIMATED ADD TO CART FUNCTION (FIXED STATUS DETECTION) ===
        function animateAddToCart(btn, pid) {
            // 1. Get Size if present
            let size = "One Size";
            let sizeSelect = btn.parentElement.querySelector('.card-size-select');
            
            if(sizeSelect) {
                if(sizeSelect.value === "") {
                    showToast("Please select a size", "warning", "Size Required");
                    sizeSelect.focus();
                    sizeSelect.style.borderColor = "#f39c12";
                    setTimeout(() => {
                        sizeSelect.style.borderColor = "";
                    }, 2000);
                    return;
                }
                size = sizeSelect.value;
            }

            // 2. Start Animation
            let icon = btn.querySelector('i');
            let originalIcon = icon.className;
            btn.classList.add('loading');
            icon.className = "fas fa-spinner";

            // 3. AJAX Request
            let formData = new FormData();
            formData.append('product_id', pid);
            formData.append('size', size);
            formData.append('quantity', 1);
            formData.append('ajax_add', 1);

            fetch('sproduct.php', { 
                method: 'POST', 
                body: formData 
            })
            .then(res => res.json())
            .then(data => {
                // 4. End Animation
                btn.classList.remove('loading');
                
                // FIXED: Check actual status from response
                if(data.status === 'success') {
                    // Success State
                    btn.classList.add('success');
                    icon.className = "fas fa-check";
                    showToast("Product added to your cart!", "success", "Added to Cart");

                    // Reset after 2.5 seconds
                    setTimeout(() => {
                        btn.classList.remove('success');
                        icon.className = originalIcon;
                    }, 2500);
                    
                } else if (data.status === 'login_required') {
                    // Login required
                    icon.className = originalIcon;
                    showToast("Please log in to add items", "warning", "Login Required");
                    setTimeout(() => {
                        window.location.href = 'login.php';
                    }, 1500);
                    
                } else if (data.status === 'error') {
                    // Error state
                    icon.className = originalIcon;
                    showToast(data.message || "Failed to add item", "error", "Error");
                    
                } else {
                    // Unknown error
                    icon.className = originalIcon;
                    showToast("Something went wrong", "error", "Error");
                }
            })
            .catch(error => {
                btn.classList.remove('loading');
                icon.className = originalIcon;
                showToast("Connection error. Please try again.", "error", "Network Error");
                console.error('Error:', error);
            });
        }

        // === PROFESSIONAL TOAST NOTIFICATION FUNCTION (FIXED TYPE HANDLING) ===
        function showToast(message, type = "success", title = "Success") {
            var toast = document.getElementById("toast-box");
            if(!toast) return;
            
            // Remove ALL existing classes
            toast.classList.remove('success', 'warning', 'error', 'show', 'hide');
            
            // Set icon and title based on type
            let iconClass = "fas fa-check";
            let toastTitle = title;
            
            if(type === "warning") {
                iconClass = "fas fa-exclamation-triangle";
                if(!title || title === "Success") toastTitle = "Warning";
            } else if(type === "error") {
                iconClass = "fas fa-times-circle";
                if(!title || title === "Success") toastTitle = "Error";
            } else {
                if(!title) toastTitle = "Success";
            }
            
            // Update content
            toast.querySelector('.toast-icon i').className = iconClass;
            toast.querySelector('.toast-title').innerText = toastTitle;
            document.getElementById("toast-msg").innerText = message;
            
            // Add correct type class
            toast.classList.add(type);
            
            // Trigger animation with small delay
            setTimeout(() => {
                toast.classList.add('show');
            }, 10);
            
            // Auto hide after 3.5 seconds
            setTimeout(() => {
                hideToast();
            }, 3500);
        }

        function hideToast() {
            var toast = document.getElementById("toast-box");
            if(!toast) return;
            
            toast.classList.add('hide');
            toast.classList.remove('show');
            
            setTimeout(() => {
                toast.classList.remove('hide');
            }, 400);
        }
    </script>
</body>
</html>