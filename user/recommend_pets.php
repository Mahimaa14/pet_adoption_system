<?php
session_start();
include '../db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: u_login.php');
    exit;
}

$user_id = $_SESSION['user_id'];

// Get user preferences
$stmt = $conn->prepare("SELECT type_perference, age_perference, gender_perference FROM user_preferences WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stmt->bind_result($type_pref, $age_pref, $gender_pref);
$stmt->fetch();
$stmt->close();

if (!$type_pref) {
    $error = "Please set your preferences first.";
} else {
    $sql = "SELECT *, ABS(age - ?) AS age_diff FROM pets WHERE type = ?";
    $types = "is";
    $params = [$age_pref, $type_pref];

    if ($gender_pref != 'any') {
        $sql .= " AND gender = ?";
        $types .= "s";
        $params[] = $gender_pref;
    }

    $sql .= " ORDER BY age_diff ASC LIMIT 20";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $result = $stmt->get_result();
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Recommended Pets - Pet Adoption System</title>
    <style>
       
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #fefefe;
            color: #333;
            scroll-behavior: smooth;
        }
        .navbar {
            background-color: #ff6f61;
            padding: 20px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: white;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        .navbar h1 {
            margin: 0;
            font-size: 26px;
            cursor: pointer;
        }
        .nav-right {
  position: absolute;
  right: 30px;
  top: 50%;
  transform: translateY(-50%);
}

.nav-right h1 {
  margin: 0;
  font-size: 26px;
  color: white;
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

        .navbar .logout-btn {
      background: orange;
      padding: 8px 15px;
      border: none;
      border-radius: 6px;
      color: white;
      cursor: pointer;
    }
        main {
            max-width: 900px;
            margin: 40px auto;
            padding: 0 20px;
        }
        h2 {
            color: #ff6f61;
            text-align: center;
            margin-bottom: 30px;
        }
        .error-message {
            background: #f8d7da;
            color: #721c24;
            border-radius: 8px;
            padding: 15px;
            text-align: center;
            font-weight: 600;
            margin-bottom: 30px;
        }
        ul.pet-list {
            list-style: none;
            padding: 0;
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            justify-content: center;
        }
        ul.pet-list li {
            background: white;
            border-radius: 15px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
            width: 280px;
            padding: 20px;
            text-align: center;
            transition: transform 0.3s ease;
        }
        ul.pet-list li:hover {
            transform: translateY(-6px);
            box-shadow: 0 12px 30px rgba(0,0,0,0.15);
        }
        ul.pet-list img {
            width: 100%;
            height: 180px;
            border-radius: 15px;
            object-fit: cover;
            margin-bottom: 15px;
        }
        ul.pet-list h4 {
            margin: 0 0 10px 0;
            color: #ff6f61;
        }
        ul.pet-list p {
            margin: 5px 0;
            font-size: 0.95rem;
            color: #555;
        }
    </style>
</head>
<body>
<nav class="navbar">
  <div class="nav-left">
    <h1>PawHaven</h1>
  </div>
  <div class="nav-center">
    <ul>
        <li><a href="home.php">Home</a></li>
        <li><a href="#why-us">Why us?</a></li>
        <li><a href="available_pets.php">Available Pets</a></li>
        <li><a href="set_preferences.php">Preferences</a></li>
        <li><a href="recommend_pets.php">Recommended</a></li>
        <li><a href="give_pet.php">Give for Adoption</a></li>
        <li><a href="contact.php">Contact</a></li>
    </ul>
<a href="logout.php" class="logout-btn">Logout</a>
</nav>

<main>
    <h2>Recommended Pets For You</h2>

    <?php if (!empty($error)) : ?>
        <div class="error-message"><?= htmlspecialchars($error) ?></div>
    <?php else : ?>
        <ul class="pet-list">
            <?php while ($pet = $result->fetch_assoc()) : ?>
                <li>
                    <img src="<?= htmlspecialchars('../uploads/' . ($pet['image_url'] ?: 'default_pet.jpg')) ?>" alt="<?= htmlspecialchars($pet['name']) ?>" />
                    <div class="pet-info">
                    <h4><?= htmlspecialchars($pet['name']) ?></h4>
                    <p><strong>Type:</strong> <?= htmlspecialchars($pet['type']) ?></p>
                    <p><strong>Age:</strong> <?= htmlspecialchars($pet['age']) ?> years</p>
                    <p><strong>Gender:</strong> <?= htmlspecialchars($pet['gender']) ?></p>
                    <p><?= nl2br(htmlspecialchars($pet['description'])) ?></p>
            </div>
                </li>
            <?php endwhile; ?>
        </ul>
    <?php endif; ?>
</main>
</body>
</html>
