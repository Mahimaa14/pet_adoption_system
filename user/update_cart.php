<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['index']) && isset($_POST['quantity'])) {
    $index = (int) $_POST['index'];
    $quantity = (int) $_POST['quantity'];

    if (isset($_SESSION['cart'][$index])) {
        if ($quantity > 0) {
            $_SESSION['cart'][$index]['quantity'] = $quantity;
        } else {
            // If quantity is zero or less, remove the item
            unset($_SESSION['cart'][$index]);
            $_SESSION['cart'] = array_values($_SESSION['cart']); // reindex array
        }
    }
}

header('Location: cart.php');
exit;
?>
