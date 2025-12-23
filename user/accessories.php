<?php
session_start();
include '../db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: u_login.php');
    exit;
}

$user_id = $_SESSION['user_id'];

// Fetch user name and email for profile dropdown
$sqlUser = "SELECT name, email FROM users WHERE id = ?";
$stmtUser = $conn->prepare($sqlUser);
$stmtUser->bind_param("i", $user_id);
$stmtUser->execute();
$stmtUser->bind_result($userName, $userEmail);
$stmtUser->fetch();
$stmtUser->close();

$category = $_GET['category'] ?? 'Dog Food';

$stmt = $conn->prepare("SELECT * FROM accessories WHERE category = ?");
$stmt->bind_param("s", $category);
$stmt->execute();
$result = $stmt->get_result();

$rec_stmt = $conn->prepare("SELECT * FROM accessories WHERE category != ? ORDER BY RAND() LIMIT 4");
$rec_stmt->bind_param("s", $category);
$rec_stmt->execute();
$recommended = $rec_stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Accessories - PetCare</title>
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
      position: relative;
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
      padding: 0;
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

    /* Profile dropdown styles */
    #profileBtn {
      background: none;
      border: none;
      color: white;
      font-weight: 600;
      font-size: 16px;
      cursor: pointer;
      user-select: none;
      margin-left: 20px;
      position: relative;
    }
    #profileDropdown {
      display: none;
      position: absolute;
      top: 55px;
      right: 30px;
      background: white;
      color: #333;
      width: 280px;
      border-radius: 8px;
      box-shadow: 0 6px 18px rgba(0,0,0,0.12);
      padding: 15px;
      z-index: 1000;
    }
    #profileDropdown p {
      margin: 6px 0;
    }
    #profileDropdown h3 {
      color: #ff6f61;
      margin-top: 0;
      margin-bottom: 8px;
      font-weight: 700;
    }
    #profileDropdown label {
      font-weight: 600;
      display: block;
      margin-bottom: 5px;
      margin-top: 10px;
    }
    #profileDropdown input {
      width: 100%;
      padding: 7px 10px;
      margin-bottom: 12px;
      border: 1px solid #ccc;
      border-radius: 6px;
      font-size: 14px;
    }
    #profileDropdown button {
      width: 100%;
      padding: 10px;
      border: none;
      color: white;
      font-weight: 700;
      font-size: 16px;
      border-radius: 8px;
      cursor: pointer;
      transition: background-color 0.3s ease;
      margin-top: 5px;
      user-select: none;
    }
    #profileDropdown .update-btn {
      background: #ff6f61;
    }
    #profileDropdown .update-btn:hover {
      background: #e65b4e;
    }
    #profileDropdown .logout-btn {
      background: #c0392b;
      margin-top: 15px;
    }
    #profileDropdown .logout-btn:hover {
      background: #992d22;
    }

    .container {
      display: flex;
      gap: 5px;
      padding: 0 5px;
    }

    .sidebar {
      width: 170px;
      background: white;
      padding: 25px 20px;
      border-right: 1px solid #ddd;
      height: calc(100vh - 62px);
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
      padding: 0;
      overflow-y: auto;
      height: calc(100vh - 62px - 30px);
    }

    .content-header {
      position: sticky;
      top: 0;
      background: white;
      z-index: 10;
      padding: 25px 40px 10px;
      border-bottom: 1px solid #eee;
    }

    .content-header h2 {
      font-size: 32px;
      color: #ff4f45;
      margin: 0 0 8px;
    }

    .content-header p {
      font-size: 16px;
      color: #666;
      font-weight: 500;
      margin: 0 0 16px;
    }

    .product-grid {
      padding: 20px 40px 40px;
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
      gap: 20px;
    }

    .product-card {
      background: #fff;
      padding: 22px;
      border-radius: 16px;
      box-shadow: 0 5px 18px rgba(0, 0, 0, 0.07);
      text-align: center;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .product-card:hover {
      transform: translateY(-8px);
      box-shadow: 0 12px 30px rgba(255, 111, 97, 0.35);
    }
    .product-card img {
      height: 150px;
      object-fit: contain;
      margin-bottom: 18px;
    }
    .product-card h4 {
      font-size: 17px;
      margin-bottom: 12px;
      color: #444;
    }
    .product-card .price {
      font-size: 20px;
      font-weight: 700;
      color: #ff6f61;
      margin-bottom: 20px;
    }
    .btn {
      padding: 10px 20px;
      border: none;
      border-radius: 8px;
      font-size: 15px;
      font-weight: 600;
      cursor: pointer;
      margin: 8px 6px 0 6px;
    }
    .add-btn {
      background: #ff6f61;
      color: white;
    }
    .buy-btn {
      background: #ff7043;
      color: white;
    }

    .recommended-sidebar {
      width: 250px;
      background: white;
      margin: 15px 0;
      padding: 25px;
      border-radius: 16px;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
      position: sticky;
      top: 62px;
      height: calc(100vh - 62px);
      overflow-y: auto;
    }
    .recommended-sidebar h3 {
      color: #ff6f61;
      margin-bottom: 15px;
    }

    .recommended-sidebar .product-card {
      padding: 12px;
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.05);
      margin-bottom: 15px;
      text-align: center;
    }
    .recommended-sidebar .product-card img {
      height: 100px;
      object-fit: contain;
      margin-bottom: 12px;
    }
    .recommended-sidebar .price {
      font-size: 18px;
      color: #ff6f61;
      font-weight: 700;
    }

    @media (max-width: 1024px) {
      .container {
        flex-direction: column;
      }
      .sidebar, .main-content, .recommended-sidebar {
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
      <li><a href="available_pets.php">Available Pets</a></li>
      <li><a href="accessories.php" aria-current="page">Accessories</a></li>
      <li><a href="give_pet.php">Give for Adoption</a></li>
      <li><a href="my_adopted_pets.php" >My Adopted Pets</a></li>
      <li><a href="contact.php">Contact</a></li>
    </ul>

    <!-- Profile Button & Dropdown -->
    <button id="profileBtn" aria-haspopup="true" aria-expanded="false" aria-label="User Profile Menu">
      My Profile ▼
    </button>

    <div id="profileDropdown" role="menu" aria-label="User profile menu">
      <p><strong>Name:</strong> <?= htmlspecialchars($userName) ?></p>
      <p><strong>Email:</strong> <?= htmlspecialchars($userEmail) ?></p>

      <section>
        <h3>Change Password</h3>
        <label for="passwordInput">New Password</label>
        <input type="password" id="passwordInput" placeholder="Enter new password" />
        <button class="update-btn" onclick="updatePassword()">Update Password</button>
      </section>

      <button class="logout-btn" onclick="logout()">Logout</button>
    </div>
  </nav>

  <div class="container">
    <!-- Left Sidebar -->
    <nav class="sidebar">
      <h3>Categories</h3>
      <ul>
        <li><a href="accessories.php?category=Dog Food" <?= $category == 'Dog Food' ? 'aria-current="page"' : '' ?>>Dog Food</a></li>
        <li><a href="accessories.php?category=Cat Food" <?= $category == 'Cat Food' ? 'aria-current="page"' : '' ?>>Cat Food</a></li>
        <li><a href="accessories.php?category=Accessories" <?= $category == 'Accessories' ? 'aria-current="page"' : '' ?>>Accessories</a></li>
        <li><a href="accessories.php?category=Healthcare" <?= $category == 'Healthcare' ? 'aria-current="page"' : '' ?>>Healthcare</a></li>
        <li><a href="cart.php?category=cart" <?= $category == 'cart' ? 'aria-current="page"' : '' ?>>Add to cart</a></li>
        <li><a href="my_orders.php?category=my order" <?= $category == 'my order' ? 'aria-current="page"' : '' ?>>My order</a></li>
      </ul>
    </nav>

    <!-- Main Content -->
    <main class="main-content">
      <div class="content-header">
        <h2><?= htmlspecialchars($category) ?></h2>
        <p>Discover a wide range of options for your furry friend.</p>
      </div>

      <div class="product-grid">
        <?php while ($product = $result->fetch_assoc()): ?>
          <div class="product-card">
            <a href="product_detail.php?id=<?= htmlspecialchars($product['id']) ?>" style="text-decoration:none; color:inherit;">
              <img src="../items/<?= htmlspecialchars($product['image_url']) ?>" alt="<?= htmlspecialchars($product['name']) ?>">
              <div class="price">Rs <?= number_format($product['price'], 2) ?></div>
              <h4><?= htmlspecialchars($product['name']) ?></h4>
            </a>
            
            <form action="add_to_cart.php" method="post" style="display:inline;">
              <input type="hidden" name="product_id" value="<?= htmlspecialchars($product['id']) ?>">
              <input type="hidden" name="name" value="<?= htmlspecialchars($product['name']) ?>">
              <input type="hidden" name="price" value="<?= htmlspecialchars($product['price']) ?>">
              <input type="hidden" name="image_url" value="<?= htmlspecialchars($product['image_url']) ?>">
              <input type="hidden" name="quantity" value="1">
              <button type="submit" class="btn add-btn">Add to Cart</button>
            </form>

            <button class="btn buy-btn" onclick="location.href='buy_now.php?id=<?= htmlspecialchars($product['id']) ?>'">Buy Now</button>
          </div>
        <?php endwhile; ?>
      </div>
    </main>

    <!-- Recommended Sidebar -->
    <aside class="recommended-sidebar">
      <h3>Recommended for you</h3>
      <?php while ($rec = $recommended->fetch_assoc()): ?>
        <div class="product-card">
          <a href="product_detail.php?id=<?= htmlspecialchars($rec['id']) ?>" style="text-decoration:none; color:inherit;">
            <img src="../items/<?= htmlspecialchars($rec['image_url']) ?>" alt="<?= htmlspecialchars($rec['name']) ?>">
            <h4><?= htmlspecialchars($rec['name']) ?></h4>
            <div class="price">Rs <?= number_format($rec['price'], 2) ?></div>
          </a>
        </div>
      <?php endwhile; ?>
    </aside>
  </div>

<script>
  const profileBtn = document.getElementById('profileBtn');
  const profileDropdown = document.getElementById('profileDropdown');

  profileBtn.addEventListener('click', () => {
    const isVisible = profileDropdown.style.display === 'block';
    profileDropdown.style.display = isVisible ? 'none' : 'block';
    profileBtn.setAttribute('aria-expanded', !isVisible);
  });

  // Close dropdown if clicking outside
  document.addEventListener('click', (e) => {
    if (!profileBtn.contains(e.target) && !profileDropdown.contains(e.target)) {
      profileDropdown.style.display = 'none';
      profileBtn.setAttribute('aria-expanded', 'false');
    }
  });

  function updatePassword() {
    const password = document.getElementById('passwordInput').value.trim();
    if (!password) {
      alert('Please enter a password.');
      return;
    }
    alert('Password updated! (Functionality not implemented)');
    // TODO: Implement backend password update via AJAX or form submission
  }

  function logout() {
    window.location.href = 'logout.php';
  }
</script>

</body>
</html>
