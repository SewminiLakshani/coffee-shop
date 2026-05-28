<?php
include 'config/db.php';

// Admin ද කියා සෙවීම
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    die("Access Denied!");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $conn->real_escape_string($_POST['name']);
    $description = $conn->real_escape_string($_POST['description']);
    $price = floatval($_POST['price']);
    $category = $conn->real_escape_string($_POST['category']);
    $image = $conn->real_escape_string($_POST['image']);

    $sql = "INSERT INTO products (name, description, price, image, category) VALUES ('$name', '$description', $price, '$image', '$category')";

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Aluth item eka menu ekata add una!'); window.location.href='admin-dashboard.php';</script>";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>
