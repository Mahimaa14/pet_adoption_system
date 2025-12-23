<?php
session_start();
include '../db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: u_login.php');
    exit;
}

$product_id = $_GET['id'] ?? 0;
$product_id = intval($product_id);

if ($product_id <= 0) {
    echo "Invalid product.";
    exit;
}

$stmt = $conn->prepare("SELECT * FROM accessories WHERE id = ?");
$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "Product not found.";
    exit;
}

$product = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title><?= htmlspecialchars($product['name']) ?> - Details</title>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background: #f9f9f9;
      margin: 0; padding: 20px;
      color: #333;
    }
    .container {
      max-width: 900px;
      margin: auto;
      background: white;
      border-radius: 12px;
      box-shadow: 0 10px 30px rgba(0,0,0,0.1);
      padding: 30px;
      display: flex;
      gap: 40px;
      flex-wrap: wrap;
    }
    .image-section img {
      max-width: 400px;
      border-radius: 12px;
      object-fit: contain;
      width: 100%;
      height: auto;
    }
    .details-section {
      flex: 1;
      min-width: 280px;
    }
    .details-section h1 {
      margin-top: 0;
      color: #ff6f61;
    }
    .price {
      font-size: 28px;
      font-weight: 700;
      margin: 15px 0;
      color: #ff6f61;
    }
    .description {
      font-size: 16px;
      line-height: 1.5;
      margin-bottom: 25px;
    }
    .btn {
      padding: 12px 30px;
      background: #ff6f61;
      color: white;
      border: none;
      border-radius: 8px;
      font-size: 16px;
      cursor: pointer;
      margin-right: 15px;
      transition: background-color 0.3s ease;
    }
    .btn:hover {
      background: #e65b4e;
    }
  </style>
</head>
<body>

  <div class="container">
    <div class="image-section">
      <img src="../items/<?= htmlspecialchars($product['image_url']) ?>" alt="<?= htmlspecialchars($product['name']) ?>">
    </div>
    <div class="details-section">
      <h1><?= htmlspecialchars($product['name']) ?></h1>
      <div class="price">Rs <?= number_format($product['price'], 2) ?></div>
      <div class="description"><?= nl2br(htmlspecialchars($product['description'] ?? 'No description available.')) ?></div>

      <form action="add_to_cart.php" method="post" style="display:inline;">
        <input type="hidden" name="product_id" value="<?= htmlspecialchars($product['id']) ?>">
        <input type="hidden" name="name" value="<?= htmlspecialchars($product['name']) ?>">
        <input type="hidden" name="price" value="<?= htmlspecialchars($product['price']) ?>">
        <input type="hidden" name="image_url" value="<?= htmlspecialchars($product['image_url']) ?>">
        <label for="quantity">Quantity:</label>
        <input type="number" name="quantity" id="quantity" min="1" value="1" style="width: 60px; padding: 5px; margin-left: 10px;">
        <button type="submit" class="btn">Add to Cart</button>
      </form>

      <button class="btn" onclick="location.href='buy_now.php?id=<?= htmlspecialchars($product['id']) ?>'">Buy Now</button>
    </div>
  </div>

</body>
</html>
