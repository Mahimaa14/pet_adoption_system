<?php
session_start();
include '../db.php';

// 🔐 Session check — block access if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: u_login.php"); // redirect to login page
    exit;
}

// Fetch user info for profile dropdown
$user_id = $_SESSION['user_id'];
$sql = "SELECT name, email FROM users WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stmt->bind_result($name, $email);
$stmt->fetch();
$stmt->close();

// Fetch filters from GET
$type = $_GET['type'] ?? '';
$gender = $_GET['gender'] ?? '';
$breed = $_GET['breed'] ?? '';
$age = $_GET['age'] ?? '';
$vaccinated = $_GET['vaccinated'] ?? '';

// Sanitize and build WHERE condition safely
$where = "WHERE status = 'Available'";

if ($type) $where .= " AND type = '" . mysqli_real_escape_string($conn, $type) . "'";
if ($gender) $where .= " AND gender = '" . mysqli_real_escape_string($conn, $gender) . "'";
if ($breed) $where .= " AND breed = '" . mysqli_real_escape_string($conn, $breed) . "'";
if ($age !== '') $where .= " AND age = '" . intval($age) . "'";
if ($vaccinated !== '') $where .= " AND vaccinated = '" . mysqli_real_escape_string($conn, $vaccinated) . "'";

// Fetch pets based on filters
$pets = mysqli_query($conn, "SELECT * FROM pets $where ORDER BY id DESC");

// Fetch unique types for dropdown
$types = mysqli_query($conn, "SELECT DISTINCT type FROM pets");

// Fetch breed options based on type
if (!empty($type)) {
    $safe_type = mysqli_real_escape_string($conn, $type);
    $breed_query = mysqli_query($conn, "SELECT DISTINCT breed FROM pets WHERE type = '$safe_type' AND breed IS NOT NULL AND breed != '' ORDER BY breed ASC");
} else {
    $breed_query = mysqli_query($conn, "SELECT DISTINCT breed FROM pets WHERE breed IS NOT NULL AND breed != '' ORDER BY breed ASC");
}

$breed_options = [];
while ($row = mysqli_fetch_assoc($breed_query)) {
    $breed_options[] = $row['breed'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Available Pets</title>
  <style>
    /* Background and body */
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      margin: 0;
      padding: 0;
      background:url('https://t4.ftcdn.net/jpg/07/30/84/99/360_F_730849910_gF6yTCxpcoJs91wZJk6SHlFQMdQfPF26.jpg') no-repeat center center fixed;
      background-repeat: no-repeat;
      background-size: cover;
      color: #333;
      backdrop-filter: saturate(150%) blur(10px);
      height: 100vh;
      overflow: hidden;
      
    }

    body::before {
      content: "";
      position: fixed;
      top: 0; left: 0; right: 0; bottom: 0;
      background-image:
        radial-gradient(circle, rgba(255,255,255,0.15) 1px, transparent 1px),
        radial-gradient(circle, rgba(255,255,255,0.15) 1px, transparent 1px);
      background-position: 0 0, 25px 25px;
      background-size: 50px 50px;
      pointer-events: none;
      z-index: 0;
      mix-blend-mode: overlay;
    
    }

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
      position: sticky;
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

    /* Container */
    .container {
      width: 100%;
      max-width: 1600px;
      margin: 0px auto 30px;
      padding: 0 5px;
      display: flex;
      gap: 0.5rem;
      position: relative;
      z-index: 10;
      
    }

    /* Sidebar */
    .sidebar {
      width: 250px;
      background: #f9f9f9cc;
      border-radius: 16px;
      padding: 2rem 1.8rem;
      box-shadow: 0 10px 25px rgba(0,0,0,0.12);
      height: fit-content;
      position: sticky;
      top: 75px; /* below navbar */
      backdrop-filter: saturate(180%) blur(12px);
      border: 1px solid rgba(255,255,255,0.5);
    }

    .sidebar h3 {
      font-size: 1.35rem;
      color:  #ff6f61;
      margin-bottom: 1.3rem;
      letter-spacing: 0.05em;
    }

    .sidebar label {
      display: block;
      margin-top: 1.3rem;
      margin-bottom: 0.5rem;
      font-weight: 600;
      color:  #df6155ff;
      letter-spacing: 0.03em;
      font-size: 0.95rem;
    }

    .sidebar select, .sidebar input {
      width: 100%;
      padding: 0.65rem 1rem;
      border-radius: 10px;
      border: 1.8px solid #d9696999;
      font-size: 1rem;
      outline: none;
      transition: border-color 0.25s ease, box-shadow 0.25s ease;
      background:  #f3f0f0ff;
      color: #c45959dd;
      font-weight: 600;
    }

    .sidebar select:hover,
    .sidebar input:hover,
    .sidebar select:focus,
    .sidebar input:focus {
      border-color: #dd685eff;
      box-shadow: 0 0 8px #d6655bff;
      background: #f8e6e5ff;
    }

    .sidebar .btn {
      margin-top: 1.8rem;
      background: #dd6358ff;
      color: #f7e3e1ff;
      border: none;
      padding: 0.75rem 0;
      border-radius: 12px;
      width: 100%;
      cursor: pointer;
      font-weight: 700;
      font-size: 1.15rem;
      letter-spacing: 0.07em;
      transition: background-color 0.3s ease, box-shadow 0.3s ease;
      box-shadow: 0 6px 14px rgba(255, 111, 97, 0.6);
    }

    .sidebar .btn:hover {
      background: #dc685dff;
      box-shadow: 0 10px 24px rgba(221, 104, 93, 0.8);
    }

    /* Content area */
    .content {
      flex: 1;
      background: white;
      margin: 15px 0;
      border-radius: 20px;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
      padding: 0;
      overflow-y: auto;
      height: calc(100vh - 62px - 30px);
    }

    .content h2 {
      font-size: 1.75rem;
      color:#dc685dff;
  position: sticky;
      top: 0;
      background: white;
      z-index: 10;
      padding: 20px 400px 10px;
      border-bottom: 1px solid #eee;
}


    /* Pets grid */
    .pet-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
      gap: 1rem;
    }

    /* Pet card */
    .pet-card {
      background: #ffffffdd;
      padding:  0.5rem;
      border-radius: 20px;
      box-shadow: 0 10px 22px rgba(15,48,87,0.15);
      text-align: center;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
      border: 2px solid transparent;
      cursor: pointer;
    }

    .pet-card:hover {
      transform: translateY(-8px);
      box-shadow: 0 15px 38px rgba(15,48,87,0.35);
      border-color: #ff6f61;
    }

    .pet-card img {
      width: 270px;
      height: 250px;
      object-fit: cover;
      border-radius: 10px;
      margin-bottom: 5px;
      box-shadow: 0 5px 18px rgba(15,48,87,0.25);
      transition: box-shadow 0.3s ease;
    }

    .pet-card:hover img {
      box-shadow: 0 10px 28px rgba(15,48,87,0.45);
    }

    .pet-card h3 {
      color: #da7a71ff;
      margin: 0rem 0 0.5rem 0;
      font-size: 1.3rem;
      font-weight: 700;
      letter-spacing: 0.04em;
    }

    .pet-card p {
      font-size: 1rem;
      color: #ae5f58ff;
      margin: 6px 0;
      font-weight: 600;
      letter-spacing: 0.02em;
    }

    /* Adopt button */
    .adopt-btn {
      margin-top: 0.8rem;
      background-color: #d76156ff;
      color: #f2dedcff;
      padding: 0.6rem 1.6rem;
      border: none;
      border-radius: 30px;
      cursor: pointer;
      font-weight: 700;
      font-size: 1.05rem;
      letter-spacing: 0.06em;
      transition: background-color 0.35s ease, box-shadow 0.35s ease;
      box-shadow: 0 8px 20px rgba(15,48,87,0.4);
    }

    .adopt-btn:hover {
      background-color: #dd6b61ff;
      box-shadow: 0 12px 28px rgba(20,83,116,0.7);
    }

    /* No result */
    .no-result {
      text-align: center;
      font-size: 1.4rem;
      color: #e18077ff;
      margin-top: 3rem;
      font-weight: 700;
      letter-spacing: 0.04em;
    }

    /* Responsive */
    @media (max-width: 768px) {
      .container {
        flex-direction: column;
        padding: 0 12px;
      }
      .sidebar {
        width: 100%;
        position: static;
        top: auto;
        margin-bottom: 25px;
      }
      .content {
        position: static;
        height: auto;
        overflow: visible;
        background: transparent;
        box-shadow: none;
        padding: 0;
        border-radius: 0;
      }
      .content h2 {
        font-size: 2rem;
      }
      .pet-card {
        padding: 1rem;
      }
      .nav-right {
        position: static;
        transform: none;
        margin-top: 10px;
        text-align: center;
      }
    }
  </style>
</head>
<body>

<nav class="navbar" role="navigation" aria-label="Main navigation">
  <div class="nav-left">
    <h1>PawHaven</h1>
  </div>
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
    <button id="profileBtn" aria-haspopup="true" aria-expanded="false" aria-controls="profileDropdown">
      My Profile ▼
    </button>

    <div id="profileDropdown" role="menu" aria-label="User profile menu" tabindex="-1">
      <p><strong>Name:</strong> <?= htmlspecialchars($name) ?></p>
      <p><strong>Email:</strong> <?= htmlspecialchars($email) ?></p>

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
  <!-- Sidebar Filters -->
  <div class="sidebar" role="region" aria-label="Pet filters">
    <h3>Filters</h3>
    <form method="GET" aria-describedby="filterInstructions">
     

      <label for="type">Choose a Pet Type</label>
      <select id="type" name="type" onchange="this.form.submit()">
        <option value="">Any</option>
        <?php while($row = mysqli_fetch_assoc($types)): ?>
          <option value="<?= htmlspecialchars($row['type']) ?>" <?= ($type === $row['type']) ? 'selected' : '' ?>>
            <?= htmlspecialchars($row['type']) ?>
          </option>
        <?php endwhile; ?>
      </select>

      <label for="breed">Choose Breed</label>
      <select id="breed" name="breed" onchange="this.form.submit()">
        <option value="">Any</option>
        <?php foreach ($breed_options as $b_option): ?>
          <option value="<?= htmlspecialchars($b_option) ?>" <?= ($breed === $b_option) ? 'selected' : '' ?>>
            <?= htmlspecialchars($b_option) ?>
          </option>
        <?php endforeach; ?>
      </select>

      <label for="gender">Choose Gender</label>
      <select id="gender" name="gender" onchange="this.form.submit()">
        <option value="">Any</option>
        <option value="Male" <?= ($gender === 'Male') ? 'selected' : '' ?>>Male</option>
        <option value="Female" <?= ($gender === 'Female') ? 'selected' : '' ?>>Female</option>
      </select>

      <label for="age">Age</label>
      <select id="age" name="age" onchange="this.form.submit()">
        <option value="">Any</option>
        <?php for ($i = 1; $i <= 11; $i++): ?>
          <option value="<?= $i ?>" <?= ($age === (string)$i) ? 'selected' : '' ?>><?= $i ?> Month<?= $i > 1 ? 's' : '' ?></option>
        <?php endfor; ?>
        <?php for ($i = 1; $i <= 20; $i++): ?>
          <option value="<?= $i * 12 ?>" <?= ($age === (string)($i * 12)) ? 'selected' : '' ?>><?= $i ?> Year<?= $i > 1 ? 's' : '' ?></option>
        <?php endfor; ?>
      </select>

      <label for="vaccinated">Vaccination Status</label>
      <select id="vaccinated" name="vaccinated" onchange="this.form.submit()">
        <option value="">Any</option>
        <option value="Yes" <?= ($vaccinated === 'Yes') ? 'selected' : '' ?>>Yes</option>
        <option value="No" <?= ($vaccinated === 'No') ? 'selected' : '' ?>>No</option>
      </select>

      <button type="submit" class="btn">Apply Filter</button>
    </form>
  </div>

  <!-- Pets Display -->
  <main class="content" role="main">
    <h2>Available for Adoption</h2>
    <div class="pet-grid">
      <?php if(mysqli_num_rows($pets) > 0): ?>
        <?php while($pet = mysqli_fetch_assoc($pets)): ?>
          <article class="pet-card" tabindex="0" aria-label="Pet: <?= htmlspecialchars($pet['name']) ?>, Type: <?= htmlspecialchars($pet['type']) ?>">
            <img src="../uploads/<?= htmlspecialchars($pet['image_url']) ?>" alt="<?= htmlspecialchars($pet['name']) ?>">
            <h3>Pet Name: <?= htmlspecialchars($pet['name']) ?></h3>
            <p>Pet Type: <?= htmlspecialchars($pet['type']) ?></p>
            <p>Gender: <?= htmlspecialchars($pet['gender']) ?></p>
            <p>Breed: <?= htmlspecialchars($pet['breed']) ?></p>
            <p>Age: <?= $pet['age'] ?> month<?= ($pet['age'] !== 1) ? 's' : '' ?></p>
            <p>Vaccinated: <?= htmlspecialchars($pet['vaccinated']) ?></p>
            <p>Adoption Status: <?= htmlspecialchars($pet['status']) ?></p>
            <form action="adoption_form.php" method="GET" style="display:inline;">
              <input type="hidden" name="pet_id" value="<?= (int)$pet['id'] ?>">
              <button type="submit" class="adopt-btn">Adopt Now</button>
            </form>
          </article>
        <?php endwhile; ?>
      <?php else: ?>
        <p class="no-result">No pets found matching the filters.</p>
      <?php endif; ?>
    </div>
  </main>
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
