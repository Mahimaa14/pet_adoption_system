<?php
session_start();

// Check if cart exists and is not empty
if (empty($_SESSION['cart'])) {
    // Redirect back to cart if no items
    header("Location: cart.php");
    exit();
}

// Calculate total
$total = 0;
foreach ($_SESSION['cart'] as $item) {
    $total += $item['price'] * $item['quantity'];
}

// Here you can add database insertion logic for orders
// Example:
// $userId = $_SESSION['user_id']; // If you have user login
// $orderDate = date('Y-m-d H:i:s');
// Insert order, order details etc.

// Clear the cart after checkout
unset($_SESSION['cart']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Checkout - PawHaven</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f9f9f9;
            color: #333;
            padding: 40px;
            text-align: center;
        }
        .message-box {
            background: white;
            max-width: 450px;
            margin: 50px auto;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
        }
        h1 {
            color: #27ae60;
        }
        p {
            font-size: 18px;
        }
        .btn-home {
            display: inline-block;
            margin-top: 25px;
            background-color: #ff6f61;
            color: white;
            padding: 12px 25px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            transition: background-color 0.3s ease;
        }
        .btn-home:hover {
            background-color: #e85c50;
        }
    </style>
</head>
<body>

<div class="message-box">
    <h1>Thank You for Your Purchase!</h1>
    <p>Your order has been successfully placed.</p>
    <p><strong>Total Amount Paid:</strong> Rs <?= number_format($total); ?></p>
    <a href="home.php" class="btn-home">Continue Shopping</a>
</div>

</body>
</html>
