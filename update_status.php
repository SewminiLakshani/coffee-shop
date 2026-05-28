<?php
include 'config/db.php';

// Admin කෙනෙක් නෙවෙයි නම් මේකට ඇතුල් වීම තහනම් කරනවා (Security)
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    die("Access Denied!");
}

if (isset($_GET['type']) && isset($_GET['id'])) {
    $type = $_GET['type'];
    $id = intval($_GET['id']);

    if ($type === 'booking') {
        // Table Booking එකක් නම් status එක 'Completed' කරනවා
        $sql = "UPDATE bookings SET status = 'Completed' WHERE id = $id";
    } elseif ($type === 'order') {
        // Delivery Order එකක් නම් order_status එක 'Completed' කරනවා
        $sql = "UPDATE orders SET order_status = 'Completed' WHERE id = $id";
    }

    if ($conn->query($sql) === TRUE) {
        // සාර්ථකව update වුණාම ආපහු Admin Dashboard එකටම හරවා යවනවා
        header("Location: admin-dashboard.php");
        exit;
    } else {
        echo "Error updating status: " . $conn->error;
    }
}
?>
