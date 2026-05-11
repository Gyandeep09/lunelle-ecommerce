<footer class="section-p1">
    <div class="col">
        <img class="logo" src="image/L_U_N_E_L_L_E-removebg-preview.png" alt="">
        <h4>Contact</h4>
        <p><strong>Address:</strong> House - 1, Bokuloni - Duliajan Road, Assam 786191</p>
        <p><strong>Phone:</strong> (+91) 9864878420 / (+91) 8453992833</p>
        <p><strong>Hours:</strong> 10:00 - 18:00, Mon - Sat</p>
        <div class="follow">
            <h4>Follow Us</h4>
            <div class="icon">
                <i class="fab fa-facebook-f"></i>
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
            <img src="image/pay/app.jpg" alt="App Store">
            <img src="image/pay/play.jpg" alt="Play Store">
        </div>
        <p>Secured Payment Gateways</p>
        <img src="image/pay/pay.png" alt="">
    </div>

    <div class="copyright">
        <p>© 2026, Lunelle - Fashion Ecommerce </p>
    </div>
</footer>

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

<script src="script.js"></script>
</body>
</html>