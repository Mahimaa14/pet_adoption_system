<?php
include '../db.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'] ?? '';
    $type = $_POST['type'] ?? '';
    $breed = $_POST['breed'] ?? '';
    $age = $_POST['age'] ?? '';
    $status = $_POST['status'] ?? '';
    $image_url = '';

    // Handle file upload
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $fileTmpPath = $_FILES['image']['tmp_name'];
        $fileName = pathinfo($_FILES['image']['name'], PATHINFO_BASENAME);
        $uploadDir = '../uploads/';
        $destPath = $uploadDir . $fileName;

        if (move_uploaded_file($fileTmpPath, $destPath)) {
            $image_url = $fileName; // ✅ Only the filename is saved in the database
        } else {
            $error = "Error moving uploaded file.";
        }
    }

    if (!$error) {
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
        }
        .navbar h1 {
            margin: 0;
            font-size: 28px;
        }
        .navbar ul {
            list-style: none;
            display: flex;
            gap: 20px;
        }
        .navbar ul li a {
            color: white;
            text-decoration: none;
            font-weight: bold;
        }
        .container {
            max-width: 600px;
            margin: 40px auto;
            padding: 25px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        h2 {
            color: rgb(68, 127, 209);
            text-align: center;
        }
        form {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }
        label {
            font-weight: bold;
            color: rgb(36, 122, 220);
        }
        input, select {
            padding: 10px;
            font-size: 16px;
            border-radius: 8px;
            border: 2px solid #ccc;
        }
        button {
            padding: 12px;
            font-size: 16px;
            background-color: rgb(36, 122, 220);
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
        }
        button:hover {
            background-color: rgb(52, 76, 183);
        }
        .error {
            color: red;
            font-weight: bold;
            text-align: center;
        }
    </style>
</head>
<body>

<div class="navbar">
    <h1>PetAdopt Admin</h1>
    <ul>
        <li><a href="dashboard.php">Dashboard</a></li>
        <li><a href="manage_pet.php">Manage Pets</a></li>
        <li><a href="manage_user.php">Manage Users</a></li>
        <li><a href="view_requests.php">Adoption Requests</a></li>
        <li><a href="logout.php">Logout</a></li>
    </ul>
</div>

<div class="container">
    <h2>Add New Pet</h2>

    <?php if (!empty($error)): ?>
        <p class="error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
        <label for="name">Pet Name</label>
        <input type="text" name="name" id="name" required>

        <label for="type">Species</label>
        <input type="text" name="type" id="type" required>

        <label for="breed">Breed</label>
        <input type="text" name="breed" id="breed" required>

        <label for="age">Age</label>
        <input type="text" name="age" id="age" required>

        <label for="status">Status</label>
        <select name="status" id="status" required>
            <option value="Available">Available</option>
            <option value="Adopted">Adopted</option>
            <option value="Pending">Pending</option>
        </select>

        <label for="image">Pet Image</label>
        <input type="file" name="image" id="image" accept="image/*">

        <button type="submit">Add Pet</button>
    </form>
</div>

</body>
</html>