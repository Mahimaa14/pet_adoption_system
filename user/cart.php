<?php
session_start();
include '../db.php';

// Sample cart for demo if empty (remove in production)
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [
        ['name' => 'Premium Dog Food', 'price' => 1499, 'image' => 'dog_food.jpg', 'quantity' => 1],
        ['name' => 'Cat Chew Toy', 'price' => 499, 'image' => 'cat_toy.jpg', 'quantity' => 2],
    ];
}

// Set $category to 'cart' so sidebar highlights cart link
$category = 'cart';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>My Cart - PetCare</title>
    <style>
        body, html {
            margin: 0; padding: 0;
            font-family: 'Segoe UI', sans-serif;
            background: #f2f2f2;
            color: #333;
            height: 100vh;
            overflow: hidden;
        }

        .navbar {
            background: #ff6f61;
            padding: 15px 30px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            color: white;
            position: sticky;
            top: 0;
            z-index: 100;
        }
        .navbar .logo {
            font-size: 28px;
            font-weight: 700;
        }
        .navbar ul {
            list-style: none;
            display: flex;
            gap: 28px;
            margin: 0;
        }
        .navbar ul li a {
            color: white;
            text-decoration: none;
            font-weight: 600;
            font-size: 15px;
            position: relative;
        }
        .navbar ul li a:hover::after {
            content: '';
            position: absolute;
            width: 100%;
            height: 2px;
            bottom: -3px;
            left: 0;
            background-color: white;
        }
        .logout-btn {
            background: orange;
            padding: 8px 15px;
            border-radius: 6px;
            color: white;
            border: none;
        }

        .container {
            display: flex;
            gap: 5px;
            height: calc(100vh - 62px);
            padding: 0 5px;
        }

        .sidebar {
            width: 170px;
            background: white;
            padding: 25px 20px;
            border-right: 1px solid #ddd;
            position: sticky;
            top: 62px;
            overflow-y: auto;
        }
        .sidebar h3 {
            color: #ff6f61;
            border-bottom: 2px solid #ff6f61;
            padding-bottom: 6px;
            margin-bottom: 16px;
        }
        .sidebar ul {
            list-style: none;
            padding: 0;
        }
        .sidebar ul li a {
            text-decoration: none;
            color: #444;
            display: block;
            padding: 8px 10px;
            border-radius: 6px;
        }
        .sidebar ul li a:hover,
        .sidebar ul li a[aria-current="page"] {
            background: #ffe9e6;
            color: #ff6f61;
            font-weight: 600;
        }

        .main-content {
            flex: 1;
            background: white;
            margin: 15px 0;
            border-radius: 16px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
            padding: 25px 40px;
            overflow-y: auto;
        }

        h2 {
            color: #ff4f45;
            margin-top: 0;
            margin-bottom: 16px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            padding: 15px;
            text-align: center;
            border-bottom: 1px solid #ddd;
        }
        th {
            background-color: #ff6f61;
            color: white;
        }
        img {
            width: 70px;
            height: 70px;
            object-fit: cover;
            border-radius: 8px;
        }
        .total {
            text-align: right;
            font-size: 18px;
            font-weight: bold;
            margin-top: 20px;
        }
        .btn {
            padding: 8px 12px;
            border: none;
            cursor: pointer;
            border-radius: 5px;
            color: white;
        }
        .remove-btn {
            background: #e74c3c;
        }
        .update-btn {
            background: #f39c12;
        }
        .checkout-btn {
            background: #27ae60;
            float: right;
        }
        .remove-btn:hover {
            background: #c0392b;
        }
        .update-btn:hover {
            background: #d68910;
        }
        .checkout-btn:hover {
            background: #1e8449;
        }
        input[type="number"] {
            width: 60px;
            padding: 5px;
            text-align: center;
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .container {
                flex-direction: column;
                height: auto;
            }
            .sidebar {
                position: static;
                width: 100%;
                height: auto;
                margin-bottom: 15px;
                border-right: none;
            }
            .main-content {
                margin: 0;
                border-radius: 0;
                box-shadow: none;
                padding: 15px 20px;
            }
        }
    </style>
</head>
<body>

  <nav class="navbar">
    <div class="logo">PawHaven</div>
    <ul>
      <li><a href="home.php">Home</a></li>
      <li><a href="#why-us">Why us?</a></li>
      <li><a href="available_pets.php">Available Pets</a></li>
      <li><a href="accessories.php">Accessories</a></li>
      <li><a href="give_pet.php">Give for Adoption</a></li>
      <li><a href="contact.php">Contact</a></li>
    </ul>
    <a href="logout.php" class="logout-btn">Logout</a>
  </nav>

  <div class="container">

    <!-- Sidebar -->
    <nav class="sidebar">
      <h3>Categories</h3>
      <ul>
        <li><a href="accessories.php?category=Dog Food" <?= $category == 'Dog Food' ? 'aria-current="page"' : '' ?>>Dog Food</a></li>
        <li><a href="accessories.php?category=Cat Food" <?= $category == 'Cat Food' ? 'aria-current="page"' : '' ?>>Cat Food</a></li>
        <li><a href="accessories.php?category=Accessories" <?= $category == 'Accessories' ? 'aria-current="page"' : '' ?>>Accessories</a></li>
        <li><a href="accessories.php?category=Healthcare" <?= $category == 'Healthcare' ? 'aria-current="page"' : '' ?>>Healthcare</a></li>
        <li><a href="cart.php" aria-current="page">My Cart</a></li>
      </ul>
    </nav>

    <!-- Main content -->
    <main class="main-content">
      <h2>My Shopping Cart</h2>

      <?php if (!empty($_SESSION['cart'])): ?>
        <table>
          <tr>
            <!-- <th>Image</th> -->
            <th>Item</th>
            <th>Price (Rs)</th>
            <th>Quantity</th>
            <th>Subtotal</th>
            <th>Action</th>
          </tr>
          <?php
          $total = 0;
          foreach ($_SESSION['cart'] as $index => $item):
              $subtotal = $item['price'] * $item['quantity'];
              $total += $subtotal;

              // Use default.jpg if image is missing or empty
            //   $image = !empty($item['image']) ? htmlspecialchars($item['image']) : 'default.jpg';
          ?>
          <tr>
              <!-- <td><img src="../items/<?= $image; ?>" alt="<?= htmlspecialchars($item['name']); ?>"></td> -->
               <!-- <img src="../uploads/accessories/<?= $image; ?>" alt="<?= htmlspecialchars($item['name']); ?>"> -->

              <td><?= htmlspecialchars($item['name']); ?></td>
              <td><?= number_format($item['price']); ?></td>
              <td>
                  <form action="update_cart.php" method="POST" style="display:inline;">
                      <input type="hidden" name="index" value="<?= $index; ?>">
                      <input type="number" name="quantity" value="<?= $item['quantity']; ?>" min="1">
                  </form>
              </td>
              <td><?= number_format($subtotal); ?></td>
              <td>
                  <form action="remove_from_cart.php" method="POST" style="display:inline;">
                      <input type="hidden" name="index" value="<?= $index; ?>">
                      <button type="submit" class="btn remove-btn">Remove</button>
                  </form>
              </td>
          </tr>
          <?php endforeach; ?>
        </table>

        <div class="total">
            Total: Rs <?= number_format($total); ?>
        </div>
        <form action="checkout.php" method="POST">
            <button type="submit" class="btn checkout-btn">Checkout</button>
        </form>

      <?php else: ?>
        <p style="text-align:center; font-size:18px; color:#888;">Your cart is empty.</p>
      <?php endif; ?>
    </main>

  </div>

</body>
</html>
