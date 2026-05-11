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

        

        <section id="page-header" class="blog-header">

            <h2>#readmore</h2>

            <p>Read all case studies about our products!</p>
        
        </section>

        <section id="blog">
            <div class="blog-box">
                <div class="blog-img">
                    <img src="image/blog/b1.jpg" alt="">
                </div>
                <div class="blog-details">
                    <h4>The Cotton-Jersey Zip-up Hoodie</h4>
                    <p>Kickstarter can braid godard coloring book, Racelette waistcoat selfies yr wolf charteuse hexagon irony, godard...</p>
                    <a href="#">CONTINUE READING</a>
                </div>
                <h1>13/01</h1>
            </div>
             <div class="blog-box">
                <div class="blog-img">
                    <img src="image/blog/b2.jpg" alt="">
                </div>
                <div class="blog-details">
                    <h4>How to Style a Quiff</h4>
                    <p>Kickstarter can braid godard coloring book, Racelette waistcoat selfies yr wolf charteuse hexagon irony, godard...</p>
                    <a href="#">CONTINUE READING</a>
                </div>
                <h1>13/04</h1>
            </div>
             <div class="blog-box">
                <div class="blog-img">
                    <img src="image/blog/b3.jpg" alt="">
                </div>
                <div class="blog-details">
                    <h4>Must-Have Skater Girl Items</h4>
                    <p>Kickstarter can braid godard coloring book, Racelette waistcoat selfies yr wolf charteuse hexagon irony, godard...</p>
                    <a href="#">CONTINUE READING</a>
                </div>
                <h1>12/01</h1>
            </div>
             <div class="blog-box">
                <div class="blog-img">
                    <img src="image/blog/b4.jpg" alt="">
                </div>
                <div class="blog-details">
                    <h4>Runway-Inspired Trends</h4>
                    <p>Kickstarter can braid godard coloring book, Racelette waistcoat selfies yr wolf charteuse hexagon irony, godard...</p>
                    <a href="#">CONTINUE READING</a>
                </div>
                <h1>16/01</h1>
            </div>
             <div class="blog-box">
                <div class="blog-img">
                    <img src="image/blog/b6.jpg" alt="">
                </div>
                <div class="blog-details">
                    <h4>AW20 Menswear Trends</h4>
                    <p>Kickstarter can braid godard coloring book, Racelette waistcoat selfies yr wolf charteuse hexagon irony, godard...</p>
                    <a href="#">CONTINUE READING</a>
                </div>
                <h1>10/03</h1>
            </div>
        </section>

        <section id="pagination" class="section-p1">
            <a href="#">1</a>
            <a href="#">2</a>
            <a href="#"><i class="fal fa-long-arrow-alt-right"></i></a>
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