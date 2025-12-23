<?php
session_start();

// Protect page: redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: u_login.php"); 
    exit();
}

// Connect to DB
$conn = new mysqli('localhost', 'root', '', 'pet_adoption'); // <-- Change 'your_db_name' to your actual DB name
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$user_id = $_SESSION['user_id'];

// Fetch user name and email
$sql = "SELECT name, email FROM users WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stmt->bind_result($name, $email);
$stmt->fetch();
$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Pet Adoption System - Home</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #fefefe;
            color: #333;
            scroll-behavior: smooth;
            height: 100vh;
            overflow: hidden;
        }
        .navbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            background-color: #ff6f61;
            padding: 15px 30px;
            position: relative;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            user-select: none;
        }
        .nav-left {
            font-size: 26px;
            color: white;
            font-weight: 700;
            cursor: pointer;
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
            position: relative;
        }
        .nav-center ul li a::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: -3px;
            left: 0;
            background-color: white;
            transition: width 0.3s ease;
        }
        .nav-center ul li a:hover,
        .nav-center ul li a:focus {
            color: #ffe6e1;
        }
        .nav-center ul li a:hover::after,
        .nav-center ul li a:focus::after {
            width: 100%;
        }
        /* Profile dropdown container */
        .nav-right {
            position: relative;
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
        /* Rest of your existing page styles... */
        .hero {
            background: url('https://www.greensgroup.co.uk/img/green-pets-main-image2.jpg') center/cover no-repeat;
            height: 700px;
            display: flex;
            justify-content: center;
            align-items: center;
            color: #fff;
            text-shadow: 2px 2px 6px rgba(0, 0, 0, 0.6);
            flex-direction: column;
            padding: 0 20px;
            text-align: center;
            position: relative;
        }
        .hero-content {
            transform: translateY(-80px);
        }
        .hero h2 {
            font-size: 3rem;
            margin-bottom: 10px;
            color: rgb(0, 0, 0);
        }
        .hero p {
            font-size: 1.25rem;
            max-width: 600px;
            margin: 0 auto;
            color: rgb(0, 0, 0);
        }
        
        .cards-section {
            background: url('https://png.pngtree.com/background/20210710/original/pngtree-pet-simple-pink-banner-picture-image_1010389.jpg') center no-repeat fixed;
            background-size: 140%;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 60px 20px;
        }
        .cards-section h3 {
            text-align: center;
            margin-bottom: 35px;
            color: #ff6f61;
            font-size: 2rem;
        }
        .cards {
            display: flex;
            flex-wrap: wrap;
            gap: 25px;
            justify-content: center;
        }
        .card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
            width: 280px;
            padding: 20px;
            text-align: center;
            transition: transform 0.3s ease;
            cursor: pointer;
        }
        .card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 30px rgba(0,0,0,0.15);
        }
        .card img {
            width: 100%;
            height: 180px;
            border-radius: 15px;
            object-fit: cover;
            margin-bottom: 15px;
        }
        .card h4 {
            margin: 0 0 10px 0;
            color: #ff6f61;
        }
        .card p {
            font-size: 0.95rem;
            color: #555;
        }
        .btn-scroll {
            display: inline-block;
            background-color: #ff6f61;
            color: white;
            padding: 12px 25px;
            font-weight: 600;
            border-radius: 30px;
            text-decoration: none;
            font-size: 1rem;
            transition: background-color 0.3s ease;
            cursor: pointer;
            margin-top: 40px;
        }
        .btn-scroll:hover {
            background-color: #e65b4e;
        }
        #about {
            background: url('https://png.pngtree.com/background/20210710/original/pngtree-pet-simple-pink-banner-picture-image_1010389.jpg') center no-repeat fixed;
            background-size: 140%;
            height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 0 20px;
            text-align: center;
            color: #444;
        }
        #about h3 {
            color: #ff6f61;
            font-size: 3rem;
            margin-bottom: 20px;
        }
        #about p {
            max-width: 800px;
            margin: 10px auto;
            font-size: 1.50rem;
            line-height: 1.6;
        }
        .btn-back-home {
            display: inline-block;
            margin-top: 30px;
            padding: 12px 30px;
            background-color: #ff6f61;
            color: white;
            font-weight: 600;
            font-size: 1.1rem;
            border: none;
            border-radius: 30px;
            cursor: pointer;
            text-decoration: none;
            transition: background-color 0.3s ease;
        }
        .btn-back-home:hover {
            background-color: #e65b4e;
        }
        footer {
            background-color: #ff6f61;
            color: white;
            text-align: center;
            padding: 15px 20px;
            font-weight: 600;
        }
        @media (max-width: 768px) {
            .cards {
                flex-direction: column;
                align-items: center;
            }
            .hero h2 {
                font-size: 2rem;
            }
            .hero p {
                font-size: 1rem;
            }
            .cards-section {
                padding: 40px 15px;
            }
            #about h3 {
                font-size: 2rem;
            }
            #about p {
                font-size: 1rem;
                padding: 0 15px;
            }
        }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar">
  <div class="nav-left">PawHaven</div>
  <div class="nav-center">
    <ul>
      <li><a href="home.php">Home</a></li>
      <li><a href="#why-us">Why us?</a></li>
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
      <!-- Show logged-in user's name and email -->
      <p><strong>Name:</strong> <?php echo htmlspecialchars($name); ?></p>
      <p><strong>Email:</strong> <?php echo htmlspecialchars($email); ?></p>

      <!-- Change Password Section -->
      <section>
        <h3>Change Password</h3>
        <label for="passwordInput">New Password</label>
        <input type="password" id="passwordInput" placeholder="Enter new password" />
        <button class="update-btn" onclick="updatePassword()">Update Password</button>
      </section>

      <!-- Logout Button -->
      <button class="logout-btn" onclick="logout()">Logout</button>
    </div>
  </div>
</nav>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-content">
        <h2>Find Your New Best Friend</h2>
        <p>Adopt a loving pet today and give them a forever home. Explore available pets near you!</p>
    </div>
</section>

<section class="cards-section" id="why-us">
    <h3>Why Adopt From Us?</h3>
    <div class="cards">
        <div class="card">
            <img src="https://www.rosevillecaliforniajoys.com/wp-content/uploads/2015/08/Whatever-your-pets-there-should-be-pet-hospitals-veterinarians-services-and-supplies-near-you-in-Roseville-CA-via-Kaye-Swain.jpg" alt="Healthy Pets" />
            <h4>Healthy Pets</h4>
            <p>We ensure all pets are healthy and ready for adoption with proper veterinary care.</p>
        </div>
        <div class="card">
            <img src="https://www.lanecove.nsw.gov.au/files/sharedassets/public/v/1/pets.jpg?w=1200" alt="Trusted Adoption" />
            <h4>Trusted Adoption Process</h4>
            <p>Our adoption process is transparent and easy, helping you bring a new pet home safely.</p>
        </div>
        <div class="card">
            <img src="https://www.burgesspetcare.com/wp-content/uploads/2024/01/rodent-pets.jpg" alt="Community Support" />
            <h4>Community Support</h4>
            <p>We connect adopters with a community that cares about pets and animal welfare.</p>
        </div>
    </div>

    <a href="#about" class="btn-scroll">Learn More About Us</a>
</section>

<!-- About Us Section -->
<section id="about">
    <h3>About Us</h3>
    <p>
        At PetAdopt, we are passionate about connecting loving families with pets in need of a forever home.
        Our mission is to promote animal welfare, responsible pet ownership, and a community that supports
        both pets and their owners. We work closely with local shelters and volunteers to ensure every pet
        is healthy, happy, and ready to become a part of your family.
    </p>
    <p>
        Whether you’re looking to adopt, volunteer, or learn more about caring for pets, PetAdopt is here
        to guide you every step of the way. Join us in making a difference one paw at a time!
    </p>
    <a href="home.php" class="btn-back-home">Back to Home</a>
</section>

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
