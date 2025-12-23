<?php
session_start();
include '../db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: u_login.php');
    exit;
}

// Check product ID from GET
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid product request.");
}

$product_id = intval($_GET['id']);

// Fetch product details
$stmt = $conn->prepare("SELECT * FROM accessories WHERE id = ?");
$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("Product not found.");
}

$product = $result->fetch_assoc();

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $quantity = intval($_POST['quantity'] ?? 1);

    if (!$name || !$phone || !$address || $quantity < 1) {
        $error = "Please fill all fields correctly.";
    } else {
        // Insert order
        $user_id = $_SESSION['user_id'];
        $stmt = $conn->prepare("INSERT INTO orders (user_id, product_id, quantity, address, status, created_at) VALUES (?, ?, ?, ?, 'Pending', NOW())");
        $stmt->bind_param("iiis", $user_id, $product_id, $quantity, $address);
        if ($stmt->execute()) {
            $success = "Order placed successfully! We will contact you soon.";
        } else {
            $error = "Error placing order. Please try again.";
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Buy Now - <?= htmlspecialchars($product['name']) ?></title>
  <style>
    body { font-family: Arial, sans-serif; background: #f9f9f9; padding: 20px; }
    .container { max-width: 450px; background: white; padding: 25px; margin: auto; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
    h2 { color: #ff6f61; text-align: center; }
    img { width: 100%; height: 200px; object-fit: contain; border-radius: 6px; margin-bottom: 15px; }
    label { display: block; margin-top: 12px; font-weight: bold; }
    input[type=text], textarea, input[type=number] {
      width: 100%; padding: 10px; margin-top: 5px; border: 1px solid #ccc; border-radius: 6px;
    }
    textarea { resize: vertical; }
    .submit-btn {
      margin-top: 20px; background: #ff6f61; color: white; border: none; padding: 12px;
      width: 100%; font-size: 16px; border-radius: 6px; cursor: pointer;
    }
    .submit-btn:hover {
      background: #e55a50;
    }
    .message {
      margin: 15px 0;
      padding: 10px;
      border-radius: 6px;
      font-weight: bold;
      text-align: center;
    }
    .error { background: #f8d7da; color: #842029; }
    .success { background: #d1e7dd; color: #0f5132; }
  </style>
</head>
<body>

<div class="container">
  <h2>Buy Now - <?= htmlspecialchars($product['name']) ?></h2>
  <img src="uploads/accessories/<?= htmlspecialchars($product['image_url']) ?>" alt="<?= htmlspecialchars($product['name']) ?>" />

  <?php if ($error): ?>
    <div class="message error"><?= htmlspecialchars($error) ?></div>
  <?php endif; ?>

  <?php if ($success): ?>
    <div class="message success"><?= htmlspecialchars($success) ?></div>
  <?php endif; ?>

  <?php if (!$success): ?>
  <form method="post" action="">
    <label>Quantity</label>
    <input type="number" name="quantity" min="1" value="1" required />

    <label>Full Name</label>
    <input type="text" name="name" required />

    <label>Phone Number</label>
    <input type="text" name="phone" required pattern="\+?[0-9\s\-]{7,15}" title="Enter a valid phone number" />

    <label>Delivery Address</label>
    <textarea name="address" rows="4" required></textarea>

    <button type="submit" class="submit-btn">Place Order</button>
  </form>
  <?php endif; ?>
</div>

</body>
</html>
