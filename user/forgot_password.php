<?php
session_start();
include '../db.php';

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');

    if (!$email) {
        $error = "Please enter your email.";
    } else {
        // Check if email exists
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows === 1) {
            // Generate a token (random string)
            $token = bin2hex(random_bytes(16));
            $userId = null;

            $stmt->bind_result($userId);
            $stmt->fetch();
            $stmt->close();

            // Save token and expiry time (e.g., 1 hour later) in DB in a password_resets table
            $expiry = date('Y-m-d H:i:s', time() + 3600);

            // Create table password_resets if it doesn't exist:
            // CREATE TABLE password_resets (user_id INT, token VARCHAR(255), expires_at DATETIME);

            $stmt = $conn->prepare("INSERT INTO password_resets (user_id, token, expires_at) VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE token=?, expires_at=?");
            $stmt->bind_param("issss", $userId, $token, $expiry, $token, $expiry);
            $stmt->execute();
            $stmt->close();

            // Send email with reset link (simulate or implement mail sending)
            // Reset link example:
            $resetLink = "http://yourdomain.com/reset_password.php?token=$token";

            // TODO: Replace with real email sending function
            // mail($email, "Password Reset", "Click to reset your password: $resetLink");

            $message = "A password reset link has been sent to your email address.";
        } else {
            $error = "Email address not found.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<title>Forgot Password - Pet Adoption System</title>
<style>
  /* Use similar styles as login page for consistency */
  body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #fefefe; padding: 50px; }
  .box { max-width: 400px; margin: 0 auto; background: white; padding: 30px; border-radius: 12px; box-shadow: 0 8px 20px rgba(0,0,0,0.1); }
  h2 { text-align: center; color: #ff6f61; }
  label { font-weight: 600; display: block; margin-bottom: 8px; }
  input[type="email"] { width: 100%; padding: 12px; border-radius: 8px; border: 1px solid #ccc; margin-bottom: 15px; }
  button { width: 100%; padding: 12px; background: #ff6f61; color: white; font-weight: 700; border: none; border-radius: 8px; cursor: pointer; }
  button:hover { background: #e65b4e; }
  .message { background: #d1e7dd; color: #0f5132; padding: 10px; border-radius: 8px; margin-bottom: 20px; text-align: center; }
  .error { background: #f8d7da; color: #842029; padding: 10px; border-radius: 8px; margin-bottom: 20px; text-align: center; }
  a { display: block; text-align: center; margin-top: 20px; color: #2980b9; font-weight: 600; text-decoration: none; }
  a:hover { text-decoration: underline; }
</style>
</head>
<body>
  <div class="box">
    <h2>Forgot Password</h2>
    
    <?php if ($message): ?>
      <div class="message"><?= htmlspecialchars($message) ?></div>
    <?php elseif ($error): ?>
      <div class="error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="post" action="">
      <label for="email">Enter your registered email</label>
      <input type="email" name="email" id="email" required />
      <button type="submit">Send Reset Link</button>
    </form>

    <a href="login.php">Back to Login</a>
  </div>
</body>
</html>
