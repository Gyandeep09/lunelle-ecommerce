<?php include 'header.php'; ?>

<section id="cart-add" class="section-p1" style="justify-content: center; text-align: center; padding: 80px;">
    <div style="background: #fff; padding: 40px; border-radius: 8px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); max-width: 500px; margin: auto;">
        <i class="fas fa-check-circle" style="font-size: 60px; color: #088178; margin-bottom: 20px;"></i>
        <h2 style="color: #222; margin-bottom: 10px;">Order Placed Successfully!</h2>
        <p style="color: #555;">Thank you for shopping with Lunelle.</p>
        
        <?php if(isset($_GET['order_id'])): ?>
            <div style="margin: 20px 0; padding: 15px; background: #f9f9f9; border: 1px dashed #088178; border-radius: 4px;">
                <strong>Order Number:</strong> <span style="color: #088178; font-weight: 700;"><?php echo htmlspecialchars($_GET['order_id']); ?></span>
            </div>
        <?php endif; ?>
        
        <button class="normal" onclick="window.location.href='track_order.php'">Track Order</button>
        <br><br>
        <a href="shop.php" style="color: #088178; text-decoration: underline;">Continue Shopping</a>
    </div>
</section>

<?php include 'footer.php'; ?>