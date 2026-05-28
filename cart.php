<?php 
include 'includes/header.php'; 

// Cart එක හිස් නම් හෝ සාදා නැත්නම් හිස් array එකක් දෙනවා
$cart = isset($_SESSION['cart']) ? $_SESSION['cart'] : array();
$grand_total = 0;
?>

<section class="cart-section">
    <h2>🛒 Your Shopping Cart</h2>

    <?php if (empty($cart)): ?>
        <div class="empty-cart">
            <p>Your cart is empty! ☕</p>
            <a href="index.php#menu" class="shop-btn">View Menu & Order</a>
        </div>
    <?php else: ?>
        <div class="cart-container">
            <table class="cart-table">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Total</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    // Session එකේ තියෙන හැම Product ID එකකටම අදාළ විස්තර Database එකෙන් ගන්නවා
                    foreach ($cart as $product_id => $quantity): 
                        $sql = "SELECT * FROM products WHERE id = $product_id";
                        $result = $conn->query($sql);
                        if ($result && $result->num_rows > 0):
                            $product = $result->fetch_assoc();
                            $subtotal = $product['price'] * $quantity;
                            $grand_total += $subtotal;
                    ?>
                        <tr class="cart-item-row" data-id="<?php echo $product_id; ?>">
                            <td><strong><?php echo $product['name']; ?></strong></td>
                            <td>Rs. <span class="item-price"><?php echo $product['price']; ?></span></td>
                            <td>
                                <!-- Quantity වෙනස් කරන්න පුළුවන් Input එකක් (JS වලින් Real-time calculation වෙනවා) -->
                                <input type="number" class="item-qty-input" value="<?php echo $quantity; ?>" min="1" style="width: 60px; padding: 5px; text-align:center;">
                            </td>
                            <td>Rs. <span class="item-subtotal"><?php echo number_format($subtotal, 2); ?></span></td>
                            <td>
                                <a href="remove_cart.php?id=<?php echo $product_id; ?>" class="remove-btn">❌ Remove</a>
                            </td>
                        </tr>
                    <?php 
                        endif;
                    endforeach; 
                    ?>
                </tbody>
            </table>

            <!-- Summary Table and Checkout Button -->
            <div class="cart-summary">
                <h3>Order Summary</h3>
                <p><strong>Grand Total:</strong> <span id="cart-grand-total" style="font-size: 22px; color: #8c6239; font-weight: bold;">Rs. <?php echo number_format($grand_total, 2); ?></span></p>
                <br>
                <a href="checkout.php" class="checkout-btn">Proceed to Checkout 🚗</a>
            </div>
        </div>
    <?php endif; ?>
</section>

<?php include 'includes/footer.php'; ?>
