<?php
session_start();
include '../db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: u_login.php');
    exit;
}

$user_id = $_SESSION['user_id'];

// Fetch orders for logged-in user + product info
$stmt = $conn->prepare("
    SELECT o.*, a.name AS product_name, a.price, a.image_url 
    FROM orders o
    JOIN accessories a ON o.product_id = a.id
    WHERE o.user_id = ?
    ORDER BY o.created_at DESC
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>My Orders</title>
  <style>
    /* Reuse styles similar to your accessories page */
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
      padding: 0 5px;
      height: calc(100vh - 62px);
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
      height: calc(100vh - 62px - 30px);
    }
    h1 {
      color: #ff6f61;
      margin-bottom: 20px;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      border-radius: 12px;
      overflow: hidden;
      box-shadow: 0 4px 15px rgba(0,0,0,0.1);
      background: white;
    }
    th, td {
      padding: 12px 20px;
      text-align: left;
      border-bottom: 1px solid #eee;
    }
    th {
      background-color: #ff6f61;
      color: white;
    }
    tr:hover {
      background-color: #ffe9e6;
    }
    img {
      height: 60px;
      object-fit: contain;
      border-radius: 8px;
    }
    @media (max-width: 1024px) {
      .container {
        flex-direction: column;
      }
      .sidebar, .main-content {
        position: static;
        height: auto;
        margin: 10px 0;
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
        <li><a href="accessories.php?category=Dog Food">Dog Food</a></li>
        <li><a href="accessories.php?category=Cat Food">Cat Food</a></li>
        <li><a href="accessories.php?category=Accessories">Accessories</a></li>
        <li><a href="accessories.php?category=Healthcare">Healthcare</a></li>
        <li><a href="my_orders.php" aria-current="page">My Orders</a></li>
      </ul>
    </nav>

    <!-- Main Content -->
    <main class="main-content">
      <h1>My Orders</h1>

      <?php if ($result->num_rows > 0): ?>
        <table>
          <thead>
            <tr>
              <th>Product</th>
              <th>Image</th>
              <th>Price (Rs)</th>
              <th>Quantity</th>
              <th>Address</th>
              <th>Status</th>
              <th>Order Date</th>
            </tr>
          </thead>
          <tbody>
            <?php while ($order = $result->fetch_assoc()): ?>
              <tr>
                <td><?= htmlspecialchars($order['product_name']) ?></td>
                <td><img src="uploads/accessories/<?= htmlspecialchars($order['image_url']) ?>" alt="<?= htmlspecialchars($order['product_name']) ?>"></td>
                <td><?= number_format($order['price'], 2) ?></td>
                <td><?= intval($order['quantity']) ?></td>
                <td><?= nl2br(htmlspecialchars($order['address'])) ?></td>
                <td><?= htmlspecialchars($order['status']) ?></td>
                <td><?= htmlspecialchars($order['created_at']) ?></td>
              </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      <?php else: ?>
        <p>You have no orders yet.</p>
      <?php endif; ?>
    </main>
  </div>

</body>
</html>
