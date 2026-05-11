<?php include 'header.php'; ?>
<!DOCTYPE html>
<html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>GyanCodes Ecommerce</title>
        <link rel="stylesheet" href="https://pro.fontawesome.com/releases/v5.10.0/css/all.css">

        <link rel="stylesheet" href="style.css">
    </head>

    <body>

        <section id="page-header" class="about-header">

            <h2>#KnowUs</h2>

            <p>Connecting you with our values, our work, and our community</p>
        
        </section>

        <section id="about-head" class="section-p1">
            <img src="image/about/a6.jpg" alt="">
            <div>
                <h2>Who We Are?</h2>
                <p>At LUNELLE, we believe that fashion is more than just fabric — it's a voice, a vibe, a lifestyle. Born from the love for timeless elegance and everyday comfort, our brand stands for individuality, grace, and inner glow. Each piece we design tells a story — of confidence, creativity, and conscious choices. Whether you're dressing for a moment or making one, we’re here to style your journey. Discover who we are — and who you can be — with LUNELLE.</p>
                <abbr title="">Style meets confidence in every thread we create, blending modern trends with timeless comfort for every soul that dares to shine.</abbr>

                <br></br>

                <marquee bgcolor="#ccc" loop="-1" scrollamount="5" width="100%" >At Lunelle, we craft clothing that embodies elegance, comfort, and individuality—designed for dreamers, thinkers, and doers who believe in standing out while staying true to their unique inner light.</marquee>
            </div>
        </section>

        <section id="about-app" class="section-p1">
            <h1>Download Our <a href="#">App</a></h1>
            <div class="video">
                <video autoplay muted loop src="image/about/1.mp4"></video>
            </div>
        </section>

        <section id="feature" class="section-p1">
            <div class="fe-box">
                <img src="image/features/f1.png" alt="">
                <h6>Free Shipping</h6>
            </div>
            <div class="fe-box">
                <img src="image/features/f2.png" alt="">
                <h6>Online Order</h6>
            </div>
            <div class="fe-box">
                <img src="image/features/f3.png" alt="">
                <h6>Save Money</h6>
            </div>
            <div class="fe-box">
                <img src="image/features/f4.png" alt="">
                <h6>Promotions</h6>
            </div>
            <div class="fe-box">
                <img src="image/features/f5.png" alt="">
                <h6>Happy Sell</h6>
            </div>
            <div class="fe-box">
                <img src="image/features/f6.png" alt="">
                <h6>24/7 Support</h6>
            </div>
        </section>

        <footer class="section-p1">
    <div class="col">
        <img class="logo" src="image/L_U_N_E_L_L_E-removebg-preview.png" alt="">
        <h4>Contact</h4>
        <p><strong>Address: </strong> House - 1, Bokuloni - Duliajan Road, Assam 786191</p>
        <p><strong>Phone: </strong> (+91)9864878420 / (+91) 8453992833</p>
        <p><strong>Hours: </strong> 10:00 - 18:00, Mon - Sat</p>
        <div class="follow">
            <h4>Follow Us</h4>
            <div class="icon">
                <i class="fab fa-facebook"></i>
                <i class="fab fa-twitter"></i>
                <i class="fab fa-instagram"></i>
                <i class="fab fa-pinterest-p"></i>
                <i class="fab fa-youtube"></i>
            </div>
        </div>
    </div>

    <div class="col">
        <h4>About</h4>
        <a href="about.php">About Us</a>
        <a href="page.php?type=delivery">Delivery Information</a>
        <a href="page.php?type=privacy">Privacy Policy</a>
        <a href="page.php?type=terms">Terms & Conditions</a>
        <a href="contact.php">Contact Us</a>
    </div>

    <div class="col">
        <h4>My Account</h4>
        <?php if(isset($_SESSION['user_id'])): ?>
            <a href="account.php">Dashboard</a>
            <a href="cart.php">View Cart</a>
            <a href="wishlist.php">My Wishlist</a>
            <a href="track_order.php">Track My Order</a>
            <a href="help.php">Help</a>
        <?php else: ?>
            <a href="login.php">Sign In</a>
            <a href="cart.php">View Cart</a>
            <a href="login.php">My Wishlist</a> <a href="track_order.php">Track My Order</a>
            <a href="page.php?type=help">Help</a>
        <?php endif; ?>
    </div>

    <div class="col install">
        <h4>Install App</h4>
        <p>From App Store or Google Playstore</p>
        <div class="row">
            <img src="image/pay/app.jpg" alt="">
            <img src="image/pay/play.jpg" alt="">
        </div>
        <p>Secured Payment Gateways </p>
        <img src="image/pay/pay.png" alt="">
    </div>

    <div class="copyright">
        <p>© 2025, GyanCodes.pvt.ltd - Trade & Export</p>
    </div>
        </footer>

        <script src="script.js"></script>
    </body>

</html>