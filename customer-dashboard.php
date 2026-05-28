<?php 
include 'includes/header.php'; 

// User කෙනෙක් log වෙලා නැත්නම් login පිටුවට හරවා යැවීම
if (!isset($_SESSION['user_id'])) {
    echo "<script>window.location.href='login.php';</script>";
    exit;
}

$user_id = $_SESSION['user_id'];

// 1. Customer ගේ Table Bookings ලබා ගැනීම
$bookings_query = "SELECT * FROM bookings WHERE phone = (SELECT phone FROM users WHERE id = $user_id) ORDER BY booking_date DESC";
$bookings_result = $conn->query($bookings_query);

// 2. Customer ගේ Orders ලබා ගැනීම
$orders_query = "SELECT * FROM orders WHERE phone = (SELECT phone FROM users WHERE id = $user_id) ORDER BY created_at DESC";
$orders_result = $conn->query($orders_query);
?>

<section class="dashboard-section">
    <h2>👤 Customer Dashboard</h2>
    <p>Welcome back, <strong><?php echo $_SESSION['user_name']; ?></strong>! Here is your history.</p>

    <div class="dashboard-grid">
        <!-- Bookings History -->
        <div class="dash-card">
            <h3>📅 Your Table Reservations</h3>
            <?php if ($bookings_result->num_rows > 0): ?>
                <?php while($row = $bookings_result->fetch_assoc()): ?>
                    <div class="info-item">
                        <p><strong>Date:</strong> <?php echo $row['booking_date']; ?> | <strong>Time:</strong> <?php echo $row['booking_time']; ?></p>
                        <p><strong>Guests:</strong> <?php echo $row['guests']; ?> Persons | <span class="status <?php echo strtolower($row['status']); ?>"><?php echo $row['status']; ?></span></p>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p>No reservations made yet.</p>
            <?php endif; ?>
        </div>

        <!-- Orders History -->
        <div class="dash-card">
            <h3>🚗 Your Delivery/Pickup Orders</h3>
            <?php if ($orders_result->num_rows > 0): ?>
                <?php while($row = $orders_result->fetch_assoc()): ?>
                    <div class="info-item">
                        <p><strong>Order ID:</strong> #<?php echo $row['id']; ?> | <strong>Total:</strong> Rs. <?php echo $row['total_price']; ?></p>
                        <p><strong>Type:</strong> <?php echo ucfirst($row['delivery_method']); ?> | <span class="status <?php echo strtolower($row['order_status']); ?>"><?php echo $row['order_status']; ?></span></p>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p>No orders placed yet.</p>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
