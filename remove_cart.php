<?php
include 'config/db.php';

if (isset($_GET['id'])) {
    $product_id = intval($_GET['id']);
    if (isset($_SESSION['cart'][$product_id])) {
        unset($_SESSION['cart'][$product_id]); // Session එකෙන් අයින් කිරීම
    }
}
header("Location: cart.php");
exit;
?>
