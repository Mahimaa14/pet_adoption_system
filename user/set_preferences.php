<?php
session_start();
include '../db.php'; 

if (!isset($_SESSION['user_id'])) {
    header('Location: u_login.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $type_preference = $_POST['type_preference'] ?? '';
    $age_preference = intval($_POST['age_preference'] ?? 0);
    $gender_preference = $_POST['gender_preference'] ?? '';

    if ($type_preference && $age_preference > 0 && $gender_preference) {
        // Check if exists
        $stmt = $conn->prepare("SELECT user_id FROM user_preferences WHERE user_id = ?");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $stmt = $conn->prepare("UPDATE user_preferences SET type_perference = ?, age_perference = ?, gender_perference = ? WHERE user_id = ?");
            $stmt->bind_param("sisi", $type_preference, $age_preference, $gender_preference, $user_id);
        } else {
            $stmt = $conn->prepare("INSERT INTO user_preferences (user_id, type_perference, age_perference, gender_perference) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("isis", $user_id, $type_preference, $age_preference, $gender_preference);
        }

        if ($stmt->execute()) {
            $message = "Preferences saved successfully!";
        } else {
            $message = "Error saving preferences.";
        }
    } else {
        $message = "Please fill all fields correctly.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Set Preferences - Pet Adoption System</title>
    <style>
        /* Paste your full CSS here from home.php */
        /* ... your CSS from home.php ... */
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

        main {
            max-width: 600px;
            margin: 40px auto;
            padding: 0 20px;
        }
        h2 {
            color: #ff6f61;
            text-align: center;
        }
        form {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
        }
        label {
            display: block;
            margin-top: 20px;
            font-weight: 600;
            color: #555;
        }
        input[type="number"], select {
            width: 100%;
            padding: 10px;
            margin-top: 8px;
            border: 1.5px solid #ddd;
            border-radius: 8px;
            font-size: 1rem;
        }
        button {
            margin-top: 30px;
            width: 100%;
            padding: 15px;
            background-color: #ff6f61;
            border: none;
            color: white;
            font-weight: 700;
            font-size: 1.1rem;
            border-radius: 30px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }
        button:hover {
            background-color: #e65b4e;
        }
        .message {
            margin: 20px 0;
            padding: 15px;
            background-color: #dff0d8;
            color: #3c763d;
            border-radius: 8px;
            text-align: center;
            font-weight: 600;
        }
    </style>
</head>
<body>
<nav class="navbar">
    <h1>PawHaven</h1>
    <ul>
        <li><a href="home.php">Home</a></li>
        <li><a href="#why-us">Why us?</a></li>
        <li><a href="available_pets.php">Available Pets</a></li>
        <li><a href="set_preferences.php">Preferences</a></li>
        <li><a href="recommend_pets.php">Recommended</a></li>
        <li><a href="give_pet.php">Give for Adoption</a></li>
        <li><a href="contact.php">Contact</a></li>
        <li><a href="logout.php">Logout</a></li>
    </ul>
</nav>

<main>
    <h2>Set Your Pet Preferences</h2>

    <?php if (!empty($message)) echo "<div class='message'>$message</div>"; ?>

    <form method="POST" action="">
        <label for="type_preference">Type of Pet:</label>
        <select id="type_preference" name="type_preference" required>
            <option value="">Select</option>
            <option value="dog">Dog</option>
            <option value="cat">Cat</option>
            <option value="bird">Bird</option>
            <option value="rabbit">Rabbit</option>
            <option value="hamster">Hamster</option>
            <!-- Add more types if needed -->
        </select>

        <label for="age_preference">Maximum Age:</label>
        <input type="number" id="age_preference" name="age_preference" min="0" required>

        <label for="gender_preference">Gender:</label>
        <select id="gender_preference" name="gender_preference" required>
            <option value="">Select</option>
            <option value="male">Male</option>
            <option value="female">Female</option>
            <option value="any">Any</option>
        </select>

        <button type="submit">Save Preferences</button>
    </form>
</main>
</body>
</html>
