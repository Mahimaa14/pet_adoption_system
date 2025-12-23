<?php
session_start();
include '../db.php';

$error = '';
$message = '';
$showForm = false;

$token = $_GET['token'] ?? '';

if (!$token) {
    die('Invalid token.');
}

// Check token validity and expiration
$stmt = $conn->prepare("SELECT user_id, expires_at FROM password_resets WHERE token = ?");
$stmt->bind_param("s", $token);
$stmt->execute();
$stmt->bind_result($userId, $expiresAt);
if (!$stmt->fetch()) {
    die('Invalid or expired token.');
}
$stmt->close();

if (strtotime($expiresAt) < time()) {
    die('Token expired. Please request a new password reset.');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password = $_POST['password'] ?? '';
    $password_confirm = $_POST['password_confirm'] ?? '';

    if (!$password || !$password_confirm) {
        $error = "Please enter and confirm your new password.";
    } elseif ($password !== $password_confirm) {
        $error = "Passwords do not match.";
    } else {
        // Update user's password (hash it!)
        $hashed = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
        $stmt->bind_param("si", $hashed, $userId);
        if ($stmt->execute()) {
            // Delete the password reset token now that it's used
            $stmt->close();
            $stmt = $conn->prepare("DELETE FROM password_resets WHERE user_id = ?");
            $stmt->bind_param("i", $userId);
            $stmt->execute();
            $stmt->close();

            $message = "Password has been reset successfully. You can now <a href='login.php'>login</a>.";
        } else {
            $error = "Failed to update password. Please try again.";
        }
    }
}

if (!$message) {
    $showForm = true;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<title>Reset Password - Pet Adoption System</title>
<style>
  body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #fefefe; padding: 50px; }
  .box { max-width: 400px; margin: 0 auto; background: white; padding: 30px; border-radius: 12px; box-shadow: 0 8px 20px rgba(0,0,0,0.1); }
  h2 { text-align: center; color: #ff6f61; }
  label { font-weight: 600; display: block; margin-bottom: 8px; }
  input[type="password"] { width: 100%; padding: 12px; border-radius: 8px; border: 1px solid #ccc; margin-bottom: 15px; }
  button { width: 100%; padding: 12px; background: #ff6f61; color: white; font-weight: 700; border: none; border-radius: 8px; cursor: pointer; }
  button:hover { background: #e65b4e; }
  .message { background: #d1e7dd; color: #0f5132; padding: 10px; border-radius: 8px; margin-bottom: 20px; text-align: center; }
  .error { background: #f8d7da; color: #842029; padding: 10px; border-radius: 8px; margin-bottom: 20px; text-align: center; }
</style>
</head>
<body>
  <div class="box">
    <h2>Reset Password</h2>

    <?php if ($message): ?>
      <div class="message"><?= $message ?></div>
    <?php elseif ($error): ?>
      <div class="error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <?php if ($showForm): ?>
    <form method="post" action="">
      <label for="password">New Password</label>
      <input type="password" name="password" id="password" required />

      <label for="password_confirm">Confirm New Password</label>
      <input type="password" name="password_confirm" id="password_confirm" required />

      <button type="submit">Reset Password</button>
    </form>
    <?php endif; ?>
  </div>
</body>
</html>
