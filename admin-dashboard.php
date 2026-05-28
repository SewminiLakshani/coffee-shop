<?php 
// Database connection eka config folder eken gannawa
include 'config/db.php'; 

// Admin කෙනෙක් නෙවෙයි නම් පිටුවෙන් ඉවත් කිරීම (Security)
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    die("<h3 style='text-align:center; margin-top:50px; color:red;'>Access Denied! Admins only.</h3>");
}

// Thoragath masa/avurudda anuwa filter kireema (Default: Dan thiyෙන mase)
$selected_month = isset($_GET['month']) ? $_GET['month'] : date('m');
$selected_year = isset($_GET['year']) ? $_GET['year'] : date('Y');

// 1. Monthly Total Sales (Delivery Orders Totals)
$sales_query = "SELECT SUM(total_price) as monthly_revenue, COUNT(id) as total_orders 
                FROM orders 
                WHERE MONTH(created_at) = '$selected_month' AND YEAR(created_at) = '$selected_year'";
$sales_result = $conn->query($sales_query)->fetch_assoc();

// 2. Monthly Table Bookings count
$bookings_query = "SELECT COUNT(id) as total_bookings 
                   FROM bookings 
                   WHERE MONTH(booking_date) = '$selected_month' AND YEAR(booking_date) = '$selected_year'";
$bookings_result = $conn->query($bookings_query)->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>⚡ Admin Control Panel</title>
    <!-- CSS file eka link kireema -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<section class="admin-section">
    <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid #4e342e; padding-bottom: 15px;">
        <h2>⚡ Admin Dashboard & Business Reports</h2>
        <a href="logout.php" style="background-color: #c62828; color: white; padding: 8px 15px; border-radius: 5px; font-weight: bold; text-decoration: none; font-size: 14px;">Logout System</a>
    </div>
    
    <!-- Month Picker Form -->
    <div class="filter-box">
        <form action="admin-dashboard.php" method="GET">
            <label>Select Report Month: </label>
            <select name="month">
                <?php for($m=1; $m<=12; $m++) { 
                    $month_val = str_pad($m, 2, '0', STR_PAD_LEFT);
                    $selected = ($month_val == $selected_month) ? 'selected' : '';
                    echo "<option value='$month_val' $selected>".date('F', mktime(0,0,0,$m,1))."</option>";
                } ?>
            </select>
            <button type="submit" class="report-btn">Generate Report</button>
        </form>
    </div>

    <!-- Report Statistics Summary Cards -->
    <div class="stats-container">
        <div class="stat-card">
            <h3>💰 Monthly Revenue</h3>
            <p class="stat-num">Rs. <?php echo number_format((float)($sales_result['monthly_revenue'] ?? 0), 2); ?></p>
        </div>
        <div class="stat-card">
            <h3>📦 Total Delivery Orders</h3>
            <p class="stat-num"><?php echo $sales_result['total_orders'] ?? 0; ?></p>
        </div>
        <div class="stat-card">
            <h3>📅 Table Reservations</h3>
            <p class="stat-num"><?php echo $bookings_result['total_bookings'] ?? 0; ?></p>
        </div>
    </div>

    <!-- ADD NEW ITEM TO MENU FORM -->
    <div style="margin-top: 40px; text-align: left; background: #fff; padding: 25px; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.02); border: 1px solid #efebe9;">
        <h3 style="color: #4e342e; border-bottom: 1px solid #efebe9; padding-bottom: 10px;">➕ Add New Item to Menu</h3>
        <form action="add_product.php" method="POST" style="margin-top: 15px;">
            <div style="margin-bottom: 15px;">
                <label style="display:block; font-weight:bold; margin-bottom:5px; color: #4e342e;">Product Name:</label>
                <input type="text" name="name" required style="width:100%; padding:10px; border:1px solid #d7ccc8; border-radius:5px;">
            </div>
            <div style="margin-bottom: 15px;">
                <label style="display:block; font-weight:bold; margin-bottom:5px; color: #4e342e;">Description:</label>
                <textarea name="description" required rows="3" style="width:100%; padding:10px; border:1px solid #d7ccc8; border-radius:5px; font-family:inherit;"></textarea>
            </div>
            <div style="margin-bottom: 15px; display:flex; gap:20px; flex-wrap: wrap;">
                <div style="flex:1; min-width: 200px;">
                    <label style="display:block; font-weight:bold; margin-bottom:5px; color: #4e342e;">Price (Rs.):</label>
                    <input type="number" name="price" step="0.01" required style="width:100%; padding:10px; border:1px solid #d7ccc8; border-radius:5px;">
                </div>
                <div style="flex:1; min-width: 200px;">
                    <label style="display:block; font-weight:bold; margin-bottom:5px; color: #4e342e;">Category:</label>
                    <select name="category" required style="width:100%; padding:10px; border:1px solid #d7ccc8; border-radius:5px; background: #fff;">
                        <option value="coffee">Coffee</option>
                        <option value="shorties">Shorties</option>
                    </select>
                </div>
            </div>
            <div style="margin-bottom: 20px;">
                <label style="display:block; font-weight:bold; margin-bottom:5px; color: #4e342e;">Image File Name:</label>
                <input type="text" name="image" placeholder="e.g. roll.jpg" required style="width:100%; padding:10px; border:1px solid #d7ccc8; border-radius:5px;">
                <small style="color:gray; display: block; margin-top: 5px;">*Note: Please copy your actual image to 'assets/images/' folder with this exact name.</small>
            </div>
            <button type="submit" style="background: linear-gradient(135deg, #b18c64, #8c6239); color:white; padding:12px 25px; border:none; border-radius:5px; font-weight:bold; cursor:pointer; font-size: 15px;">Add Item to Menu 🚀</button>
        </form>
    </div>

    <!-- Table Bookings Management Section -->
    <div style="margin-top: 40px; text-align: left;">
        <h3>📋 Recent Table Bookings Received</h3>
        <table border="1" cellpadding="10" cellspacing="0" style="width:100%; border-collapse:collapse; background: white; box-shadow: 0 4px 10px rgba(0,0,0,0.02);">
            <tr style="background: #4e342e; color:white; text-align: left;">
                <th>Customer</th><th>Phone</th><th>Date/Time</th><th>Guests</th><th>Status</th><th>Action</th>
            </tr>
            <?php 
            $all_bookings = $conn->query("SELECT * FROM bookings ORDER BY booking_date DESC LIMIT 5");
            if ($all_bookings && $all_bookings->num_rows > 0) {
                while($row = $all_bookings->fetch_assoc()) {
            ?>
            <tr>
                <td><?php echo $row['name']; ?></td>
                <td><?php echo $row['phone']; ?></td>
                <td><?php echo $row['booking_date'] . ' ' . $row['booking_time']; ?></td>
                <td><?php echo $row['guests']; ?></td>
                <td><strong style="color: <?php echo ($row['status'] == 'Pending') ? '#f57c00' : '#2e7d32'; ?>;"><?php echo $row['status']; ?></strong></td>
                <td>
                    <?php if($row['status'] == 'Pending') { ?>
                        <a href="update_status.php?type=booking&id=<?php echo $row['id']; ?>" style="background: #2e7d32; color: white; padding: 5px 10px; text-decoration: none; border-radius: 4px; font-size: 13px; font-weight: bold;">Finish ✅</a>
                    <?php } else { ?>
                        <span style="color: gray; font-size: 13px;">Done</span>
                    <?php } ?>
                </td>
            </tr>
            <?php 
                }
            } else {
                echo "<tr><td colspan='6' style='text-align:center;'>No bookings found.</td></tr>";
            }
            ?>
        </table>
    </div>

    <!-- Delivery/Pickup Orders Management Section -->
    <div style="margin-top: 40px; text-align: left;">
        <h3>🛍️ Recent Delivery/Pickup Orders Received</h3>
        <table border="1" cellpadding="10" cellspacing="0" style="width:100%; border-collapse:collapse; background: white; box-shadow: 0 4px 10px rgba(0,0,0,0.02);">
            <tr style="background: #4e342e; color:white; text-align: left;">
                <th>Order ID</th><th>Customer</th><th>Phone</th><th>Method</th><th>Total</th><th>Status</th><th>Action</th>
            </tr>
            <?php 
            $all_orders = $conn->query("SELECT * FROM orders ORDER BY created_at DESC LIMIT 5");
            if ($all_orders && $all_orders->num_rows > 0) {
                while($row = $all_orders->fetch_assoc()) {
            ?>
            <tr>
                <td>#<?php echo $row['id']; ?></td>
                <td><?php echo $row['customer_name']; ?></td>
                <td><?php echo $row['phone']; ?></td>
                <td><?php echo ucfirst($row['delivery_method']); ?></td>
                <td>Rs. <?php echo number_format((float)$row['total_price'], 2); ?></td>
                <td><strong style="color: <?php echo ($row['order_status'] == 'Pending') ? '#f57c00' : '#2e7d32'; ?>;"><?php echo $row['order_status']; ?></strong></td>
                <td>
                    <?php if($row['order_status'] == 'Pending') { ?>
                        <a href="update_status.php?type=order&id=<?php echo $row['id']; ?>" style="background: #2e7d32; color: white; padding: 5px 10px; text-decoration: none; border-radius: 4px; font-size: 13px; font-weight: bold;">Finish ✅</a>
                    <?php } else { ?>
                        <span style="color: gray; font-size: 13px;">Done</span>
                    <?php } ?>
                </td>
            </tr>
            <?php 
                }
            } else {
                echo "No orders found.";
                }
            ?>