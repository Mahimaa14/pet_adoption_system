<?php
session_start();
include '../db.php';

// Make sure user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: u_login.php');
    exit;
}

// Validate POST data
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_SESSION['user_id'];
    $product_id = $_POST['product_id'] ?? null;
    $quantity = $_POST['quantity'] ?? 1;
    $address = $_POST['address'] ?? '';

    if (!$product_id || !$address || $quantity < 1) {
        die('Invalid order data.');
    }

    // Insert into orders table
    $stmt = $conn->prepare("INSERT INTO orders (user_id, product_id, quantity, address) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("iiis", $user_id, $product_id, $quantity, $address);
    $stmt->execute();

    if ($stmt->affected_rows > 0) {
        // Redirect back with success message
        header('Location: accessories.php?order=success');
        exit;
    } else {
        die('Failed to place order.');
    }
} else {
    header('Location: accessories.php');
    exit;
}
