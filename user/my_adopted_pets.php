<?php
session_start();
include '../db.php'; // Adjust path if needed

if (!isset($_SESSION['user_id'])) {
    header('Location: u_login.php');
    exit;
}

$user_id = $_SESSION['user_id'];

// Show message if any (after cancel)
if (isset($_SESSION['message'])) {
    echo "<script>alert('" . addslashes($_SESSION['message']) . "');</script>";
    unset($_SESSION['message']);
}

// Fetch logged-in user info for profile dropdown
$stmtUser = $conn->prepare("SELECT name, email FROM users WHERE id = ?");
$stmtUser->bind_param("i", $user_id);
$stmtUser->execute();
$userResult = $stmtUser->get_result();
$user = $userResult->fetch_assoc();

$name = $user['name'] ?? 'User';
$email = $user['email'] ?? '';

// Fetch adopted pets of the logged-in user
$sql = "
    SELECT p.id, p.name, p.type, p.breed, p.age, p.gender, p.image_url, a.request_date, a.status
    FROM adoption_requests a
    JOIN pets p ON a.pet_id = p.id
    WHERE a.user_id = ?
    ORDER BY a.request_date DESC
";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<title>My Adopted Pets - PawHaven</title>
<style>
  body, html {
    margin: 0; padding: 0;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: #f9f9f9;
    color: #333;
    min-height: 100vh;
  }
  /* Navbar styles */
  .navbar {
    display: flex;
    align-items: center;
    justify-content: center;
    background-color: #ff6f61;
    padding: 20px 30px;
    position: sticky;
    top: 0;
    z-index: 1000;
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
    font-size: 28px;
    color: white;
    cursor: pointer;
    user-select: none;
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

  /* Profile dropdown */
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
  }
  #profileDropdown {
    display: none;
    position: absolute;
    right: 0;
    margin-top: 12px;
    background: white;
    border-radius: 12px;
    padding: 1rem;
    width: 260px;
    box-shadow: 0 8px 24px rgba(0,0,0,0.15);
    color: #333;
    font-size: 14px;
    z-index: 2000;
  }
  #profileDropdown.show {
    display: block;
  }
  #profileDropdown p {
    margin: 6px 0;
  }
  #profileDropdown section h3 {
    margin-top: 15px;
    margin-bottom: 8px;
    font-size: 16px;
    font-weight: 700;
    color: #ff6f61;
  }
  #passwordInput {
    width: 100%;
    padding: 8px 10px;
    margin-bottom: 8px;
    border-radius: 8px;
    border: 1.5px solid #ddd;
    font-size: 14px;
  }
  .update-btn, .logout-btn {
    background: #ff6f61;
    color: white;
    border: none;
    padding: 8px 15px;
    border-radius: 8px;
    font-weight: 600;
    cursor: pointer;
    width: 100%;
    margin-top: 5px;
    transition: background-color 0.3s ease;
  }
  .update-btn:hover, .logout-btn:hover {
    background: #dd6b61;
  }

  /* Container and content */
  .container > h1 {
    color: #ff6f61;
    margin-bottom: 20px;
    text-align: center;
    font-weight: bold;

    position: sticky;
    top: 70px;
    background: #f9f9f9;
    padding: 10px 0;
    z-index: 999;
  }

  .pet-list {
    display: grid;
    grid-template-columns: repeat(auto-fit,minmax(280px,1fr));
    gap: 24px;
  }
  .pet-card {
    background: white;
    border-radius: 16px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.08);
    overflow: hidden;
    display: flex;
    flex-direction: column;
    transition: transform 0.3s ease;
  }
  .pet-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 12px 30px rgba(255, 111, 97, 0.35);
  }
  .pet-card img {
    width: 100%;
    height: 180px;
    object-fit: cover;
  }
  .pet-info {
    padding: 15px 20px;
    flex: 1;
  }
  .pet-info h3 {
    margin: 0 0 8px;
    color: #ff6f61;
  }
  .pet-info p {
    margin: 4px 0;
    font-weight: 600;
    color: #555;
  }
  .adoption-info {
    padding: 0 20px 20px;
    font-size: 0.9rem;
    color: #666;
  }
  form.cancel-form {
    padding: 0 20px 20px;
  }
  form.cancel-form button {
    background-color: #ff6f61;
    color: white;
    border: none;
    padding: 8px 15px;
    border-radius: 8px;
    font-weight: 600;
    cursor: pointer;
    width: 100%;
    transition: background-color 0.3s ease;
  }
  form.cancel-form button:hover {
    background-color: #dd6b61;
  }

  @media (max-width: 600px) {
    .pet-list {
      grid-template-columns: 1fr;
    }
  }
</style>
<script>
  function toggleProfileDropdown() {
    document.getElementById('profileDropdown').classList.toggle('show');
  }
  window.onclick = function(event) {
    if (!event.target.matches('#profileBtn')) {
      const dropdown = document.getElementById('profileDropdown');
      if (dropdown.classList.contains('show')) {
        dropdown.classList.remove('show');
      }
    }
  };
  function updatePassword() {
    const passwordInput = document.getElementById('passwordInput');
    if(passwordInput.value.length < 6){
      alert('Password must be at least 6 characters.');
      return;
    }
    alert('Password update functionality not implemented.');
    passwordInput.value = '';
  }
  function logout() {
    window.location.href = 'logout.php';
  }
</script>
</head>
<body>

<nav class="navbar">
  <div class="nav-left">
    <h1 onclick="location.href='home.php'">PawHaven</h1>
  </div>
  <div class="nav-center">
    <ul>
      <li><a href="home.php">Home</a></li>
      <li><a href="available_pets.php">Available Pets</a></li>
      <li><a href="accessories.php">Accessories</a></li>
      <li><a href="give_pet.php">Give for Adoption</a></li>
      <li><a href="my_adopted_pets.php">My Adopted Pets</a></li>
      <li><a href="contact.php">Contact</a></li>
    </ul>
  </div>
  <div class="nav-right">
    <button id="profileBtn" onclick="toggleProfileDropdown()">My Profile ▼</button>
    <div id="profileDropdown">
      <p><strong>Name:</strong> <?= htmlspecialchars($name) ?></p>
      <p><strong>Email:</strong> <?= htmlspecialchars($email) ?></p>
      <section>
        <h3>Change Password</h3>
        <input type="password" id="passwordInput" placeholder="Enter new password"/>
        <button class="update-btn" onclick="updatePassword()">Update Password</button>
      </section>
      <button class="logout-btn" onclick="logout()">Logout</button>
    </div>
  </div>
</nav>

<div class="container">
  <h1>My Adopted Pets</h1>

  <?php if ($result->num_rows > 0): ?>
    <div class="pet-list">
      <?php while ($pet = $result->fetch_assoc()): ?>
        <div class="pet-card">
          <img src="../uploads/<?= htmlspecialchars($pet['image_url']) ?>" alt="<?= htmlspecialchars($pet['name']) ?>">
          <div class="pet-info">
            <h3><?= htmlspecialchars($pet['name']) ?></h3>
            <p>Type: <?= htmlspecialchars($pet['type']) ?></p>
            <p>Breed: <?= htmlspecialchars($pet['breed']) ?></p>
            <p>Age: <?= intval($pet['age']) ?> months</p>
            <p>Gender: <?= htmlspecialchars($pet['gender']) ?></p>
          </div>
          <div class="adoption-info">
            <p><strong>Adoption Date:</strong> <?= htmlspecialchars(date('F j, Y', strtotime($pet['request_date']))) ?></p>
            <p><strong>Status:</strong> <?= htmlspecialchars($pet['status']) ?></p>
          </div>
          <?php 
            // Show Cancel button only if status is NOT 'cancelled' or 'accepted'
            $status = strtolower($pet['status']);
            if ($status !== 'cancelled' && $status !== 'accepted'): 
          ?>
            <form class="cancel-form" method="POST" action="cancel_adoption.php" onsubmit="return confirm('Are you sure you want to cancel this adoption request?');">
              <input type="hidden" name="adoption_pet_id" value="<?= intval($pet['id']) ?>">
              <button type="submit">Cancel Adoption</button>
            </form>
          <?php endif; ?>
        </div>
      <?php endwhile; ?>
    </div>
  <?php else: ?>
    <p style="text-align:center; font-size:1.2rem; color:#888;">You haven't adopted any pets yet.</p>
  <?php endif; ?>
</div>

</body>
</html>
