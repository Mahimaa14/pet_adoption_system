<?php
session_start();
include '../db.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    // Basic validations
    if (!$name || !$email || !$phone || !$password || !$confirm_password) {
        $error = "All fields are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email address.";
    } elseif (!preg_match('/^9\d{9}$/', $phone)) {
        $error = "Phone number must be a valid 10-digit Nepali number starting with 9.";
    } elseif ($password !== $confirm_password) {
        $error = "Passwords do not match.";
    } else {
        // Check if email already exists
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $error = "Email already registered.";
        } else {
            // Insert new user (consider hashing password for security)
            $stmt = $conn->prepare("INSERT INTO users (name, email, password, phone) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssss", $name, $email, $password, $phone);

            if ($stmt->execute()) {
                $success = "Registration successful! You can now <a href='u_login.php'>login</a>.";
                // Clear inputs after success
                $name = $email = $phone = '';
            } else {
                $error = "Error during registration. Please try again.";
            }
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>User Registration - Pet Adoption System</title>
  <style>
    * {
      box-sizing: border-box;
    }

    body, html {
      margin: 0;
      padding: 0;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      height: 100%;
    }

    body {
      background: url('https://wallpapers.com/images/featured/pets-background-mkep3mpmxm4wagn6.jpg') no-repeat center center fixed;
      background-size: cover;
    }

    .navbar {
      background-color: #ff6f61;
      padding: 20px 30px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      color: white;
      position: sticky;
      top: 0;
      z-index: 10;
    }

    .navbar h1 {
      margin: 0;
      font-size: 26px;
    }

    .navbar ul {
      list-style: none;
      margin: 0;
      padding: 0;
      display: flex;
      gap: 20px;
    }

    .nav-center ul li a {
      color: white;
      text-decoration: none;
      font-weight: 600;
      position: relative;
    }

    .navbar ul li a::after {
      content: '';
      position: absolute;
      width: 0;
      height: 2px;
      bottom: -3px;
      left: 0;
      background-color: white;
      transition: width 0.3s ease;
    }

    .navbar ul li a:hover,
    .navbar ul li a:focus {
      color: #ffe6e1;
    }

    .navbar ul li a:hover::after,
    .navbar ul li a:focus::after {
      width: 100%;
    }

    .form-container {
      background-color: white;
      padding: 40px 30px;
      border-radius: 15px;
      box-shadow: 0 0 15px rgba(0, 0, 0, 0.15);
      width: 100%;
      max-width: 450px;
      margin: 60px auto;
      position: relative;
      z-index: 1;
    }

    .form-container h2 {
      text-align: center;
      margin-bottom: 25px;
      color: #ff6f61;
    }

    .form-group {
      margin-bottom: 18px;
    }

    label {
      display: block;
      font-weight: 600;
      margin-bottom: 5px;
      color: #555;
    }

    input[type="text"],
    input[type="email"],
    input[type="password"] {
      width: 100%;
      padding: 12px;
      border: 1px solid #ccc;
      border-radius: 8px;
      transition: border-color 0.3s;
    }

    input:focus {
      border-color: #ff6f61;
      outline: none;
    }

    .submit-btn {
      width: 100%;
      padding: 12px;
      background-color: #ff6f61;
      color: white;
      font-weight: bold;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      transition: background-color 0.3s;
    }

    .submit-btn:hover {
      background-color: #e55a50;
    }

    .login-link {
      text-align: center;
      margin-top: 15px;
    }

    .login-link a {
      color: #ff6f61;
      text-decoration: none;
      font-weight: 600;
    }

    .login-link a:hover {
      text-decoration: underline;
    }

    .message {
      margin-bottom: 15px;
      text-align: center;
      font-weight: bold;
    }

    .error {
      color: #cc0000;
    }

    .success {
      color: #008000;
    }

    @media (max-width: 600px) {
      .navbar {
        flex-direction: column;
        align-items: flex-start;
      }

      .navbar ul {
        flex-direction: column;
        gap: 10px;
        margin-top: 10px;
      }

      .form-container {
        margin: 30px 20px;
      }
    }
  </style>
</head>
<body>
  <!-- Navbar -->
  <nav class="navbar">
    <h1>PawHaven</h1>
    <ul>
      <li><a href="u_login.php">Login</a></li>
      <li><a href="register.php">Register</a></li>
    </ul>
  </nav>

  <!-- Registration Form -->
  <div class="form-container">
    <h2>Create Your Account</h2>

    <?php if ($error): ?>
      <div class="message error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <?php if ($success): ?>
      <div class="message success"><?= $success ?></div>
    <?php endif; ?>

    <form method="post" action="">
      <div class="form-group">
        <label>Full Name</label>
        <input
          type="text"
          name="name"
          required
          value="<?= htmlspecialchars($name ?? '') ?>"
        />
      </div>

      <div class="form-group">
        <label>Email</label>
        <input
          type="email"
          name="email"
          required
          value="<?= htmlspecialchars($email ?? '') ?>"
        />
      </div>

      <div class="form-group">
        <label>Phone </label>
        <input
          type="text"
          name="phone"
          required
          value="<?= htmlspecialchars($phone ?? '') ?>"
          placeholder="+977 9XXXXXXXXX"
          pattern="9\d{9}"
          title="Phone must be 10 digits and start with 9"
        />
      </div>

      <div class="form-group">
        <label>Password</label>
        <input type="password" id="password" name="password" required />
        <label><input type="checkbox" onclick="togglePassword('password')"> Show Password</label>
      </div>

      <div class="form-group">
        <label>Confirm Password</label>
        <input type="password" id="confirm_password" name="confirm_password" required />
        <label><input type="checkbox" onclick="togglePassword('confirm_password')"> Show Password</label>
      </div>

      <button type="submit" class="submit-btn">Register</button>

      <div class="login-link">
        Already have an account? <a href="u_login.php">Login</a>
      </div>
    </form>
  </div>

  <script>
    function togglePassword(fieldId) {
      const field = document.getElementById(fieldId);
      if (field.type === "password") {
        field.type = "text";
      } else {
        field.type = "password";
      }
    }
  </script>
</body>
</html>
