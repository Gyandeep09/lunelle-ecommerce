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

            <h2>#let's_talk</h2>

            <p>LEAVE A MESSAGE, We love to hear from you!</p>
        
        </section>

        <section id="contact-details" class="section-p1">
            <div class="details">
                <span>GET IN TOUCH</span>
                <h2>Visit one of our agency locations or contact us today</h2>
                <h3>Head Office</h3>
                <div>
                    <li>
                        <i class="fal fa-map"></i>
                        <p>384 Kalibari Road Niz-Kadamoni Dibrugarh Assam</p>
                    </li>
                    <li>
                        <i class="fal fa-envelope"></i>
                        <p>gyandeepdehingia00@gmail.com</p>
                    </li>
                    <li>
                        <i class="fal fa-phone-alt"></i>
                        <p>+1 4568 5688 8566 / (+91)9864874820 </p>
                    </li>
                    <li>
                        <i class="fal fa-clock"></i>
                        <p>Monday to Saturday: 9:00am to 16.pm</p>
                    </li>
                </div>
            </div>

            <div class="map">
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d14173.96754159038!2d95.31545526539654!3d27.36034962212873!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x373f414eaa5745a7%3A0x5a215717b12a7f4c!2sDuliajan%20Oil%20Town%2C%20Assam!5e0!3m2!1sen!2sin!4v1750862064909!5m2!1sen!2sin" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
        </section>

        <section id="form-details">
            <form action="">
                <span>LEAVE A MESSAGE</span>
                <h2>We love to hear from you</h2>
                <input type="text" placeholder="Your Name">
                <input type="text" placeholder="E-mail">
                <input type="text" placeholder="Subject">
                <textarea name="" id="" cols="30" rows="10" placeholder="Your Message"></textarea>
                <button class="normal">Submit</button>
            </form>

            <div class="people">
                <div>
                    <img src="image/people/1.png" alt="">
                    <p><span>Gogoi Daa</span> Senior Marketing Manager <br> Phone: + 000 321 333 88 65 <br>Emial: gogoida@gmail.com </p>
                </div>
                <div>
                    <img src="image/people/2.png" alt="">
                    <p><span>Borah Bhai</span> Junior Finance Manager <br> Phone: + 000 189 353 98 85 <br>Emial: borahbhai65@gmail.com </p>
                </div>
                <div>
                    <img src="image/people/3.png" alt="">
                    <p><span>Phukan Baideo</span> Data Analyst Manager <br> Phone: + 000 356 879 56 22 <br>Emial: phukanibai@gmail.com </p>
                </div>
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