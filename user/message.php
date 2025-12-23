<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Message - Pet Adoption</title>
  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background-color: #f7f7f7;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      margin: 0;
      color: #333;
    }
    .message-box {
      background: white;
      padding: 30px 40px;
      border-radius: 12px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.1);
      text-align: center;
      max-width: 400px;
    }
    .success {
      color: #27ae60;
      font-weight: 700;
      font-size: 1.2rem;
      margin-bottom: 20px;
    }
    .error {
      color: #c0392b;
      font-weight: 700;
      font-size: 1.2rem;
      margin-bottom: 20px;
    }
    a.button {
      display: inline-block;
      margin-top: 10px;
      background-color: #ff6f61;
      color: white;
      padding: 10px 20px;
      border-radius: 8px;
      text-decoration: none;
      font-weight: 600;
      transition: background-color 0.3s;
    }
    a.button:hover {
      background-color: #e65c52;
    }
  </style>
</head>
<body>
  <div class="message-box">
    <?php if (isset($_SESSION['success'])): ?>
      <div class="success"><?= htmlspecialchars($_SESSION['success']) ?></div>
      <?php unset($_SESSION['success']); ?>
    <?php elseif (isset($_SESSION['error'])): ?>
      <div class="error"><?= htmlspecialchars($_SESSION['error']) ?></div>
      <?php unset($_SESSION['error']); ?>
    <?php else: ?>
      <div>Nothing to display.</div>
    <?php endif; ?>

    <a href="available_pets.php" class="button">Back to Available Pets</a>
  </div>
</body>
</html>
