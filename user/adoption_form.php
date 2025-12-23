<?php
session_start();
include '../db.php'; // your DB connection

if (!isset($_SESSION['user_id'])) {
    header("Location: available_pets.php");
    exit;
}

if (!isset($_GET['pet_id'])) {
    die("No pet selected.");
}

$pet_id = (int)$_GET['pet_id'];
$stmt = $conn->prepare("SELECT * FROM pets WHERE id = ? AND status = 'Available'");
$stmt->bind_param("i", $pet_id);
$stmt->execute();
$result = $stmt->get_result();
$pet = $result->fetch_assoc();
$stmt->close();

if (!$pet) {
    die("Pet not found or unavailable.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<title>Adopt <?= htmlspecialchars($pet['name']) ?></title>
<style>
  body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: url('https://t4.ftcdn.net/jpg/07/30/84/99/360_F_730849910_gF6yTCxpcoJs91wZJk6SHlFQMdQfPF26.jpg') no-repeat center center fixed;
    background-size: cover;
    margin: 0; padding: 0;
    display: flex; justify-content: center; align-items: center;
    height: 100vh;
    color: #333;
  }
  .form-container {
    background: white;
    padding: 10px 40px;
    border-radius: 12px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.2);
    width: 400px;
  }
  h2 {
    color: #ff6f61;
    margin-bottom: 20px;
    text-align: center;
  }
  label {
    margin-top: 15px;
    font-weight: 600;
    display: block;
  }
  input, textarea {
    margin-top: 5px;
    padding: 10px;
    border-radius: 8px;
    border: 1px solid #ccc;
    width: 100%;
    font-size: 1rem;
    resize: vertical;
  }
  button {
    margin-top: 25px;
    background-color: #ff6f61;
    border: none;
    padding: 12px;
    border-radius: 8px;
    color: white;
    font-weight: bold;
    cursor: pointer;
    font-size: 1rem;
    transition: background-color 0.3s ease;
    width: 100%;
  }
  button:hover {
    background-color: #e65c52;
  }
  .back-btn {
    display: inline-block;
    padding: 10px 15px;
    background-color: #ccc;
    border-radius: 6px;
    color: #333;
    text-decoration: none;
    font-weight: bold;
    text-align: center;
    transition: background-color 0.3s ease;
    margin-bottom: 15px;
  }
  .back-btn:hover {
    background-color: #bbb;
  }
  .error {
    color: red;
    margin-top: 10px;
  }
</style>
</head>
<body>

<div class="form-container">
  <h2>Adoption Form for <?= htmlspecialchars($pet['name']) ?></h2>

  <!-- Back to Available Pets Button -->
  <div style="text-align: center;">
    <a href="available_pets.php" class="back-btn">← Back to Available Pets</a>
  </div>

  <form action="request_adoption.php" method="POST" id="adoptForm" >
    <input type="hidden" name="pet_id" value="<?= (int)$pet['id'] ?>">

    <label for="full_name">Full Name</label>
    <input type="text" id="full_name" name="full_name" required />

    <label for="email">Email Address</label>
    <input type="email" id="email" name="email" required />

    <label for="phone">Phone Number</label>
    <input type="text" id="phone" name="phone" required pattern="[0-9]{7,15}" title="7 to 15 digits only" />

    <label for="address">Home Address</label>
    <textarea id="address" name="address" rows="3" required></textarea>

    <label for="reason">Why do you want to adopt this pet?</label>
    <textarea id="reason" name="reason" rows="4" required></textarea>

    <button type="submit">Submit Adoption Request</button>
  </form>
</div>

<script>
document.getElementById('adoptForm').addEventListener('submit', function(e) {
  const phone = document.getElementById('phone').value;
  const phoneRegex = /^[0-9]{10}$/;
  if (!phoneRegex.test(phone)) {
    alert('Please enter a valid phone number (10 digits).');
    e.preventDefault();
  }
});
</script>

</body>
</html>
