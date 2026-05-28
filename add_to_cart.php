<?php
include 'config/db.php';

header('Content-Type: application/json');

// USER LOG වෙලා නැත්නම් JavaScript එකට NOT_LOGGED_IN කියලා feedback දෙනවා
if (!isset($_SESSION['user_id'])) {
    echo json_encode([
        'status' => 'not_logged_in',
        'message' => 'Please login to add items to cart.'
    ]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['product_id'])) {
    $product_id = intval($_POST['product_id']);
    
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = array();
    }
    
    if (isset($_SESSION['cart'][$product_id])) {
        $_SESSION['cart'][$product_id]++;
    } else {
        $_SESSION['cart'][$product_id] = 1;
    }
    
    $total_items = array_sum($_SESSION['cart']);
    
    echo json_encode([
        'status' => 'success',
        'total_items' => $total_items
    ]);
    exit;
}

echo json_encode(['status' => 'error']);
exit;
?>
