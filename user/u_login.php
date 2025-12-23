<?php
session_start();
include '../db.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!$email || !$password) {
        $error = "Please enter email and password.";
    } else {
        $stmt = $conn->prepare("SELECT id, name, email, password FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result && $result->num_rows === 1) {
            $user = $result->fetch_assoc();

            if ($password === $user['password']) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'];
                header('Location: home.php');
                exit;
            } else {
                $error = "Incorrect password.";
            }
        } else {
            $error = "No user found with that email.";
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<title>User Login - Pet Adoption System</title>
<style>
* {
    box-sizing: border-box;
}

body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    margin: 0;
    background: url('https://images.contentstack.io/v3/assets/blt6f84e20c72a89efa/blt1473f8fa02cf305c/6261d1c93348304067e0dc0e/img-requirements-to-adopt-a-pet.jpg') no-repeat center center fixed;
    background-size: cover;
    min-height: 100vh;
    position: relative;
}

body::before {
    content: "";
    position: fixed;
    top: 0; left: 0; right: 0; bottom: 0;
    z-index: 0;
}

.navbar {
    background-color: #ff6f61;
    padding: 15px 30px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    color: white;
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    position: relative;
    z-index: 1;
}

.navbar h1 {
    margin: 0;
    font-size: 26px;
    cursor: pointer;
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
  position: relative; /* Needed for ::after positioning */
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


.login-box {
    background-color: #fff;
    padding: 40px 30px;
    border-radius: 15px;
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
    width: 100%;
    max-width: 400px;
    margin: 80px auto;
    position: relative;
    z-index: 1;
}

.login-box h2 {
    text-align: center;
    margin-bottom: 25px;
    color: #333;
}

.form-group {
    margin-bottom: 18px;
}

label {
    font-weight: 600;
    display: block;
    margin-bottom: 6px;
    color: #555;
}

input[type="email"],
input[type="password"],
input[type="text"] {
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

.show-password {
    display: flex;
    align-items: center;
    margin-top: -10px;
    margin-bottom: 18px;
}

.show-password input[type="checkbox"] {
    margin-right: 8px;
    cursor: pointer;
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
    background-color: #e95a4e;
}

.register-link {
    text-align: center;
    margin-top: 15px;
    color: #333;
}

.register-link a {
    color: #2980b9;
    text-decoration: none;
    font-weight: 600;
}

.register-link a:hover {
    text-decoration: underline;
}

.error-message {
    background: #f8d7da;
    color: #842029;
    border: 1px solid #f5c2c7;
    padding: 10px;
    margin-bottom: 20px;
    border-radius: 8px;
    text-align: center;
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

    .login-box {
        margin: 40px 20px;
    }
}
</style>

<script>
function togglePasswordVisibility() {
    const pwdField = document.getElementById('password');
    if (pwdField.type === 'password') {
        pwdField.type = 'text';
    } else {
        pwdField.type = 'password';
    }
}
</script>

</head>
<body>

<nav class="navbar">
    <h1>PawHaven</h1>
    <ul>
        <li><a href="register.php">Register</a></li>
    </ul>
</nav>

<div class="login-box">
    <h2>Login</h2>

    <?php if ($error): ?>
        <div class="error-message"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="post" action="">
        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" required />
        </div>

        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" id="password" required />
        </div>

        <div class="show-password">
            <input type="checkbox" id="showPwd" onclick="togglePasswordVisibility()" />
            <label for="showPwd">Show Password</label>
        </div>

        <button type="submit" class="submit-btn">Login</button>

        <div style="text-align: center; margin-top: 10px;">
  <a href="forgot_password.php" style="color: #2980b9; font-weight: 600; text-decoration: none;">Forgot Password?</a>
</div>


        <div class="register-link">
            Don't have an account? <a href="register.php">Register</a><br />
            Login as Admin? <a href="../admin/login.php">Admin Login</a>
        </div>
    </form>
</div>

</body>
</html>
