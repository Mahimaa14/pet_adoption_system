<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: u_login.php");
    exit();
}

include("../db.php");

$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("SELECT name, email FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stmt->bind_result($name, $email);
$stmt->fetch();
$stmt->close();

$successMsg = "";
$errorMsg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $contact_name = htmlspecialchars(trim($_POST["name"]));
    $contact_email = htmlspecialchars(trim($_POST["email"]));
    $message = htmlspecialchars(trim($_POST["message"]));

    if (!empty($contact_name) && !empty($contact_email) && !empty($message)) {
        $stmt = $conn->prepare("INSERT INTO contact_messages (name, email, message) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $contact_name, $contact_email, $message);

        if ($stmt->execute()) {
            $successMsg = "Your message has been submitted successfully!";
        } else {
            $errorMsg = "Something went wrong. Please try again.";
        }

        $stmt->close();
    } else {
        $errorMsg = "Please fill in all the fields.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Contact Us - Pet Adoption System</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: url('https://images.rawpixel.com/image_800/cHJpdmF0ZS9sci9pbWFnZXMvd2Vic2l0ZS8yMDIzLTAzL2pvYjE1NzEtcmVtaXgtMTAtZC5qcGc.jpg') no-repeat center center fixed;
            background-size: cover;
            color: #333;
        }

        .navbar {
          display: flex;
          align-items: center;
          justify-content: center;
          background-color: #ff6f61;
          padding: 20px 30px;
          position: relative;
          box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }

        .nav-left {
          position: absolute;
          left: 30px;
          top: 50%;
          transform: translateY(-50%);
        }

        .nav-left h1 {
          margin: 0;
          font-size: 26px;
          color: white;
          cursor: pointer;
        }
        .nav-center {
          display: flex;
          justify-content: center;
          flex: 1;
        }

        .nav-center ul {
          list-style: none;
          display: flex;
          gap: 25px;
          margin: 0;
          padding: 0;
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

        /* Profile dropdown container */
        .nav-right {
            position: absolute;
            right: 30px;
            top: 50%;
            transform: translateY(-50%);
        }

        #profileBtn {
            background: none;
            border: none;
            color: white;
            font-weight: 600;
            font-size: 16px;
            cursor: pointer;
            user-select: none;
        }

        /* Dropdown menu */
        #profileDropdown {
            display: none;
            position: absolute;
            top: 40px;
            right: 0;
            background: white;
            color: #333;
            width: 280px;
            border-radius: 8px;
            box-shadow: 0 6px 18px rgba(0,0,0,0.12);
            padding: 15px;
            z-index: 1000;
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


        .contact-container {
            max-width: 1000px;
            margin: 60px auto;
            padding: 0 20px;
            display: flex;
            flex-wrap: wrap;
            gap: 40px;
        }

        .contact-info, .contact-form {
            flex: 1 1 400px;
            background-color: #fff;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }

        .contact-info h2, .contact-form h2 {
            color: #ff6f61;
            margin-bottom: 20px;
            font-size: 1.6rem;
        }

        .info-item {
            margin-bottom: 20px;
        }

        .info-item strong {
            display: block;
            color: #333;
            margin-bottom: 5px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            font-weight: 600;
            margin-bottom: 6px;
            display: block;
        }

        input, textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 1rem;
        }

        input:focus, textarea:focus {
            border-color: #ff6f61;
            outline: none;
        }

        .submit-btn {
            background-color: #ff6f61;
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: bold;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .submit-btn:hover {
            background-color: #e95a4e;
        }

        .social-links {
            margin-top: 30px;
        }

        .social-links p {
            font-weight: 600;
        }

        .social-links a {
            margin-right: 10px;
            text-decoration: none;
            color: #ff6f61;
            font-weight: bold;
        }

        footer {
            background-color: #ff6f61;
            color: white;
            text-align: center;
            padding: 15px 20px;
            margin-top: 60px;
            font-weight: 600;
        }

        @media (max-width: 768px) {
            .navbar {
                flex-direction: column;
                align-items: flex-start;
            }

            .navbar ul {
                flex-direction: column;
                gap: 10px;
                margin-top: 10px;
            }

            .contact-container {
                flex-direction: column;
                padding: 0 10px;
            }
        }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar">
  <div class="nav-left">
    <h1>PawHaven</h1>
  </div>
  <div class="nav-center">
    <ul>
        <li><a href="home.php">Home</a></li>
      <li><a href="available_pets.php">Available Pets</a></li>
      <li><a href="accessories.php">Accessories</a></li>
      <li><a href="give_pet.php">Give for Adoption</a></li>
      <li><a href="my_adopted_pets.php" >My Adopted Pets</a></li>
      <li><a href="contact.php">Contact</a></li>
      
    </ul>

    </div>

  <div class="nav-right">
    <button id="profileBtn" aria-haspopup="true" aria-expanded="false">
      My Profile ▼
    </button>

    <div id="profileDropdown" role="menu" aria-label="User profile menu">
      <p><strong>Name:</strong> <?php echo htmlspecialchars($name); ?></p>
      <p><strong>Email:</strong> <?php echo htmlspecialchars($email); ?></p>

      <section>
        <h3>Change Password</h3>
        <label for="passwordInput">New Password</label>
        <input type="password" id="passwordInput" placeholder="Enter new password" />
        <button class="update-btn" onclick="updatePassword()">Update Password</button>
      </section>

      <button class="logout-btn" onclick="logout()">Logout</button>
    </div>
  </div>
</nav>

<!-- Contact Section -->
<div class="contact-container">
    <!-- Contact Info -->
    <div class="contact-info">
        <h2>Contact Information</h2>
        <div class="info-item">
            <strong>Email:</strong>
            <p>support@petadopt.com</p>
        </div>
        <div class="info-item">
            <strong>Phone:</strong>
            <p>+977-9812345678</p>
        </div>
        <div class="info-item">
            <strong>Location:</strong>
            <p>Bypass, Kathmandu, Nepal</p>
        </div>

        <div class="social-links">
            <p>Connect With Us:</p>
            <a href="#">Facebook</a>
            <a href="#">Instagram</a>
            <a href="#">Twitter</a>
        </div>
    </div>

    <!-- Feedback Form -->
    <div class="contact-form">
        <h2>Send Us a Message</h2>

        <?php if ($successMsg): ?>
            <p style="color: green; font-weight: bold;"><?php echo $successMsg; ?></p>
        <?php endif; ?>
        <?php if ($errorMsg): ?>
            <p style="color: red; font-weight: bold;"><?php echo $errorMsg; ?></p>
        <?php endif; ?>

        <form method="post" action="contact.php">
            <div class="form-group">
                <label for="name">Your Full Name</label>
                <input type="text" id="name" name="name" required />
            </div>
            <div class="form-group">
                <label for="email">Your Email Address</label>
                <input type="email" id="email" name="email" required />
            </div>
            <div class="form-group">
                <label for="message">Your Feedback / Inquiry</label>
                <textarea id="message" name="message" rows="5" required></textarea>
            </div>
            <button type="submit" class="submit-btn">Submit Message</button>
        </form>
    </div>
</div>

<script>
  const profileBtn = document.getElementById('profileBtn');
  const profileDropdown = document.getElementById('profileDropdown');

  profileBtn.addEventListener('click', () => {
    const isVisible = profileDropdown.style.display === 'block';
    profileDropdown.style.display = isVisible ? 'none' : 'block';
    profileBtn.setAttribute('aria-expanded', !isVisible);
  });

  // Close dropdown if click outside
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
    // TODO: implement backend password update here
  }

  function logout() {
    window.location.href = 'logout.php';
  }
</script>

</body>
</html>
