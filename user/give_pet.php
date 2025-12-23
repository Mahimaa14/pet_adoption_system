<?php
session_start();
include '../db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: u_login.php");
    exit;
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

$error = '';

$speciesOptions = ['Dog', 'Cat', 'Rabbit', 'Bird', 'Hamster'];
$breedOptions = [
    'Dog' => ['Labrador', 'German Shepherd', 'Golden Retriever', 'Pug', 'Beagle', 'Bulldog', 'Doberman', 'Shih Tzu', 'Rottweiler', 'Chihuahua', 'Husky'],
    'Cat' => ['Persian', 'Siamese', 'Bengal', 'Maine Coon', 'Ragdoll', 'Sphynx', 'British Shorthair', 'Abyssinian', 'Scottish Fold'],
    'Rabbit' => ['Angora', 'Lionhead', 'Dutch', 'Flemish Giant', 'Mini Rex', 'Netherland Dwarf'],
    'Bird' => ['Parrot', 'Canary', 'Budgerigar', 'Cockatiel', 'Macaw', 'Finch', 'Lovebird'],
    'Hamster' => ['Syrian Hamster', 'Dwarf Campbell Russian', 'Winter White Russian', 'Roborovski', 'Chinese Hamster'],
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $namePet = trim($_POST['name'] ?? '');
    $type = trim($_POST['type'] ?? '');
    $breed = trim($_POST['breed'] ?? '');
    $age = trim($_POST['age'] ?? '');
    $vaccinated = trim($_POST['vaccinated'] ?? '');
    $status = 'Available';
    $image_url = '';

    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $fileTmpPath = $_FILES['image']['tmp_name'];
        $fileName = basename($_FILES['image']['name']);
        $uploadDir = '../uploads/';

        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = finfo_file($finfo, $fileTmpPath);
        finfo_close($finfo);

        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
        if (!in_array($mime, $allowedTypes)) {
            $error = "Only JPG, PNG, and GIF files allowed.";
        } else {
            $uniqueName = uniqid() . '_' . $fileName;
            $destPath = $uploadDir . $uniqueName;
            if (move_uploaded_file($fileTmpPath, $destPath)) {
                $image_url = $uniqueName;
            } else {
                $error = "Image upload failed.";
            }
        }
    } else {
        $error = "Please upload an image.";
    }

    if (!$error) {
        $stmt = $conn->prepare("INSERT INTO pets (name, type, breed, age, vaccinated, status, image_url) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssssss", $namePet, $type, $breed, $age, $vaccinated, $status, $image_url);
        $stmt->execute();

        if ($stmt->affected_rows > 0) {
            echo "<script>alert('Pet added successfully!'); window.location.href='available_pets.php';</script>";
            exit;
        } else {
            $error = "Failed to add pet.";
        }
        $stmt->close();
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Give for Adoption - PawHaven</title>
  <style>
    /* Navbar and profile dropdown styles */
    body {
      margin: 0;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: url('https://static.vecteezy.com/system/resources/previews/030/206/651/large_2x/ai-generated-backdrop-with-pictures-of-cute-pets-puppies-and-kittens-sitting-together-on-a-white-background-free-photo.jpg') no-repeat center center ;
      background-size: cover;
      color: #333;
      box-sizing: border-box;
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

    /* Form container styles */
    .container {
      max-width: 600px;
      margin: 30px auto 50px;
      background: rgba(255,255,255,0.95);
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }
    h2 {
      color: #ff6f61;
      text-align: center;
      margin-bottom: 20px;
    }
    label {
      font-weight: bold;
      margin-top: 10px;
      display: block;
    }
    input[type="text"], select, input[type="file"] {
      width: 100%;
      padding: 10px;
      margin-top: 5px;
      border-radius: 8px;
      border: 1px solid #ccc;
      font-size: 16px;
    }
    button[type="submit"] {
      margin-top: 20px;
      background-color: #ff6f61;
      color: white;
      padding: 12px;
      border: none;
      border-radius: 8px;
      font-weight: bold;
      cursor: pointer;
      width: 100%;
      font-size: 18px;
      transition: background-color 0.3s ease;
    }
    button[type="submit"]:hover {
      background-color: #e75b4c;
    }
    img#preview {
      width: 100%;
      max-height: 300px;
      object-fit: contain;
      margin-top: 10px;
      display: none;
      border-radius: 8px;
      border: 1px solid #ccc;
    }
    .error {
      color: red;
      text-align: center;
      font-weight: bold;
      margin-bottom: 15px;
    }
  </style>
</head>
<body>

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

<div class="container">
  <h2>Give Your Pet for Adoption</h2>

  <?php if (!empty($error)): ?>
    <p class="error"><?= htmlspecialchars($error) ?></p>
  <?php endif; ?>

  <form method="POST" enctype="multipart/form-data" novalidate>
    <label for="name">Pet Name:</label>
    <input type="text" name="name" id="name" required>

    <label for="type">Species:</label>
    <select name="type" id="type" required onchange="updateBreedOptions()">
      <option value="">-- Select Species --</option>
      <?php foreach ($speciesOptions as $option): ?>
        <option value="<?= htmlspecialchars($option) ?>"><?= htmlspecialchars($option) ?></option>
      <?php endforeach; ?>
    </select>

    <label for="breed">Breed:</label>
    <select name="breed" id="breed" required>
      <option value="">-- Select Breed --</option>
    </select>

    <label for="age">Age:</label>
    <select name="age" id="age" required>
      <option value="">Select Age</option>
      <?php for ($i = 1; $i <= 11; $i++): ?>
        <option value="<?= $i ?>"><?= $i ?> Month<?= $i > 1 ? 's' : '' ?></option>
      <?php endfor; ?>
      <?php for ($i = 1; $i <= 20; $i++): ?>
        <option value="<?= $i * 12 ?>"><?= $i ?> Year<?= $i > 1 ? 's' : '' ?></option>
      <?php endfor; ?>
    </select>

    <label for="vaccinated">Vaccinated:</label>
    <select name="vaccinated" id="vaccinated" required>
      <option value="">-- Select --</option>
      <option value="Yes">Yes</option>
      <option value="No">No</option>
    </select>

    <label for="image">Pet Image:</label>
    <input type="file" name="image" id="image" accept="image/*" onchange="previewImage(event)" required>
    <img id="preview" src="#" alt="Preview Image">

    <button type="submit">Add Pet</button>
  </form>
</div>

<script>
const breedData = <?= json_encode($breedOptions) ?>;

function updateBreedOptions() {
  const type = document.getElementById("type").value;
  const breedSelect = document.getElementById("breed");
  breedSelect.innerHTML = '<option value="">-- Select Breed --</option>';
  if (breedData[type]) {
    breedData[type].forEach(breed => {
      const option = document.createElement('option');
      option.value = breed;
      option.textContent = breed;
      breedSelect.appendChild(option);
    });
  }
}

function previewImage(event) {
  const file = event.target.files[0];
  const preview = document.getElementById('preview');
  if (file) {
    preview.src = URL.createObjectURL(file);
    preview.style.display = 'block';
  } else {
    preview.src = '';
    preview.style.display = 'none';
  }
}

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
