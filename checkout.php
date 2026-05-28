<?php 
// Header eka saha database connection eka athulath kireema
include 'includes/header.php'; 

// User log vela nathnam checkout ekata enna surveillance thahanam (Security)
if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('Please login to place an order!'); window.location.href='login.php';</script>";
    exit;
}

$cart = isset($_SESSION['cart']) ? $_SESSION['cart'] : array();
$grand_total = 0;
$message = "";

// Cart eka empty nam menu section ekata auto redirect karanawa
if (empty($cart)) {
    echo "<script>window.location.href='index.php#menu';</script>";
    exit;
}

// 1. Grand Total price eka calculate karagන්නවා
foreach ($cart as $product_id => $quantity) {
    $sql = "SELECT price FROM products WHERE id = $product_id";
    $result = $conn->query($sql);
    if ($result && $result->num_rows > 0) {
        $product = $result->fetch_assoc();
        $grand_total += ($product['price'] * $quantity);
    }
}

// 2. Form eka Submit karama data tables valata save karana backend eka
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $customer_name = $conn->real_escape_string($_POST['customer_name']);
    $phone = $conn->real_escape_string($_POST['phone']);
    $delivery_method = $conn->real_escape_string($_POST['delivery_method']);
    
    // Delivery nam pamanak details gannawa, nathnam empty thiyanawa
    $address = ($delivery_method == 'delivery') ? $conn->real_escape_string($_POST['address']) : '';
    $district = ($delivery_method == 'delivery') ? $conn->real_escape_string($_POST['district']) : '';
    $city = ($delivery_method == 'delivery') ? $conn->real_escape_string($_POST['city']) : '';

    // Main Order eka orders table ekata insert kireema
    $order_sql = "INSERT INTO orders (customer_name, phone, delivery_method, address, district, city, total_price) 
                  VALUES ('$customer_name', '$phone', '$delivery_method', '$address', '$district', '$city', $grand_total)";

    if ($conn->query($order_sql) === TRUE) {
        $order_id = $conn->insert_id; // Aluthen labunu unique Order ID eka gannawa

        // Cart session eke thiyena hama item ekakma order_items table ekata insert kireema
        foreach ($cart as $product_id => $quantity) {
            $p_sql = "SELECT price FROM products WHERE id = $product_id";
            $p_res = $conn->query($p_sql)->fetch_assoc();
            $price = $p_res['price'];

            $item_sql = "INSERT INTO order_items (order_id, product_id, quantity, price) 
                         VALUES ($order_id, $product_id, $quantity, $price)";
            $conn->query($item_sql);
        }

        // Order eka confirm nisa temporary cart eka empty karanawa
        unset($_SESSION['cart']);
        
        $message = "<div class='alert success'>🎉 Order Placed Successfully! Your Order ID is #$order_id. Tracking code activated.</div>";
        // Thathpara 3kin user dashboard ekata auto aron yanawa
        echo "<script>setTimeout(function(){ window.location.href='customer-dashboard.php'; }, 3000);</script>";
    } else {
        $message = "<div class='alert error'>❌ Error placing your order. Please try again.</div>";
    }
}
?>

<section class="checkout-section">
    <h2>🚗 Complete Your Order</h2>
    <p>Please provide your information below to finalize the delivery/pickup.</p>

    <!-- Success or Error Alerts display point -->
    <?php echo $message; ?>

    <?php if(empty($message)): ?>
    <div class="checkout-container">
        <div class="checkout-form-box">
            <form action="checkout.php" method="POST" id="checkoutForm">
                
                <div class="form-group">
                    <label>Your Name:</label>
                    <input type="text" name="customer_name" required value="<?php echo $_SESSION['user_name']; ?>">
                </div>

                <div class="form-group">
                    <label>Contact Phone Number:</label>
                    <input type="text" name="phone" id="checkout_phone" required placeholder="e.g. 0771234567">
                </div>

                <div class="form-group">
                    <label>Delivery Method:</label>
                    <select name="delivery_method" id="delivery-method" required>
                        <option value="pickup">Dine-In / Pickup at Shop</option>
                        <option value="delivery">Home Delivery</option>
                    </select>
                </div>

                <!-- Home Delivery thora gaththoth pamanak prayogika wada karana Dynamic location fields -->
                <div id="address-group" style="display: none;">
                    
                    <div class="form-group">
                        <label>Select District:</label>
                        <select name="district" id="district">
                            <option value="">-- Select District --</option>
                            <option value="Colombo">Colombo</option>
                            <option value="Gampaha">Gampaha</option>
                            <option value="Kalutara">Kalutara</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Select City / Area:</label>
                        <select name="city" id="city">
                            <option value="">-- Select City --</option>
                            <!-- JavaScript codes valin meka auto handle wenawa -->
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Home Address (Street, House No):</label>
                        <textarea name="address" id="full_address" placeholder="e.g. No. 45, Galle Road" rows="3" style="width: 100%; padding: 12px; border: 1px solid #d7ccc8; border-radius: 8px; font-family: inherit; font-size: 15px;"></textarea>
                    </div>

                </div>

                <button type="submit" class="place-order-btn">Place Order (Rs. <?php echo number_format($grand_total, 2); ?>) 🚀</button>
            </form>
        </div>
    </div>
    <?php endif; ?>
</section>

<?php 
// Footer eka athulath kireema (Meke thamyi assets/js/main.js link wenne)
include 'includes/footer.php'; 
?>
