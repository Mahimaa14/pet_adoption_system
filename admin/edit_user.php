<?php
include '../db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'] ?? '';
    $type = $_POST['type'] ?? '';
    $breed = $_POST['breed'] ?? '';
    $age = $_POST['age'] ?? '';
    $status = $_POST['status'] ?? '';
    $image_url = '';

    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $fileTmpPath = $_FILES['image']['tmp_name'];
        $fileName = basename($_FILES['image']['name']);
        $uploadDir = '../uploads/';
        $destPath = $uploadDir . $fileName;

        if (move_uploaded_file($fileTmpPath, $destPath)) {
            $image_url = $fileName;
        } else {
            $error = "Error moving uploaded file.";
        }
    }

    if (!isset($error)) {
        $stmt = $conn->prepare("INSERT INTO pets (name, type, breed, age, status, image_url) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssss", $name, $type, $breed, $age, $status, $image_url);
        $stmt->execute();

        if ($stmt->affected_rows > 0) {
            header("Location: manage_pet.php");
            exit;
        } else {
            $error = "Failed to add new pet.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Add New Pet - Pet Adoption System</title>
    <style>
        /* Your existing CSS from manage_pet.php plus some form-specific tweaks */

        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            background: url('https://static.vecteezy.com/system/resources/previews/030/206/651/large_2x/ai-generated-backdrop-with-pictures-of-cute-pets-puppies-and-kittens-sitting-together-on-a-white-background-free-photo.jpg') no-repeat center center fixed;
            background-size: cover;
            color: #333;
        }

        .navbar {
            background-color: rgb(36, 122, 220);
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: white;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }

        .navbar h1 {
            margin: 0;
            font-size: 28px;
            cursor: default;
        }

        .navbar ul {
            list-style: none;
            margin: 0;
            padding: 0;
            display: flex;
            gap: 25px;
        }

        .navbar ul li a {
            color: white;
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s;
        }

        .navbar ul li a:hover {
            color: #ffd4cc;
        }

        .container {
            max-width: 600px;
            margin: 40px auto;
            padding: 20px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        h2 {
            color: rgb(68, 127, 209);
            margin-bottom: 25px;
            text-align: center;
        }

        form {
            display: flex;
            flex-direction: column;
            gap: 18px;
        }

        label {
            font-weight: 600;
            color: rgb(36, 122, 220);
        }

        input[type="text"], select, input[type="file"] {
            padding: 10px 14px;
            font-size: 16px;
            border: 2px solid rgb(36, 122, 220);
            border-radius: 8px;
            outline-offset: 2px;
            transition: border-color 0.3s;
        }

        input[type="text"]:focus, select:focus, input[type="file"]:focus {
            border-color: rgb(68, 127, 209);
        }

        button {
            background-color: rgb(36, 122, 220);
            color: white;
            padding: 12px 22px;
            font-size: 16px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        button:hover {
            background-color: rgb(52, 76, 183);
        }

        .error {
            color: red;
            font-weight: 600;
            margin-bottom: 15px;
            text-align: center;
        }

        @media (max-width: 700px) {
            .container {
                margin: 20px 15px;
                padding: 15px;
            }
        }
    </style>
</head>
<body>

<nav class="navbar">
    <h1>PetAdopt Admin</h1>
    <ul>
        <li><a href="home.php">Home</a></li>
        <li><a href="available_pets.php">Available Pets</a></li>
        <li><a href="contact.php">Contact</a></li>
        <li><a href="logout.php">Logout</a></li>
    </ul>
</nav>

<div class="container">
    <h2>Add New Pet</h2>

    <?php if (!empty($error)): ?>
        <p class="error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
        <label for="name">Pet Name:</label>
        <input type="text" id="name" name="name" required />

        <label for="type">Species:</label>
        <input type="text" id="type" name="type" required />

        <label for="breed">Breed:</label>
        <input type="text" id="breed" name="breed" required />

        <label for="age">Age:</label>
        <input type="text" id="age" name="age" required />

        <label for="status">Status:</label>
        <select id="status" name="status" required>
            <option value="Available">Available</option>
            <option value="Adopted">Adopted</option>
            <option value="Pending">Pending</option>
        </select>

        <label for="image">Pet Image:</label>
        <input type="file" id="image" name="image" accept="image/*" />

        <button type="submit">Add Pet</button>
    </form>
</div>

</body>
</html>  