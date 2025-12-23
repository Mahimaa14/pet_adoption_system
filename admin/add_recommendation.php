<?php
include '../db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $item_name = $_POST['item_name'];
    $item_type = $_POST['item_type'];
    $pet_type = $_POST['pet_type'];
    $age_group = $_POST['age_group'];
    $description = $_POST['description'];

    $image_url = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $image_name = basename($_FILES['image']['name']);
        $target_path = 'uploads/' . $image_name;
        move_uploaded_file($_FILES['image']['tmp_name'], $target_path);
        $image_url = $image_name;
    }

    $sql = "INSERT INTO recommendations (item_name, item_type, pet_type, age_group, description, image_url) 
            VALUES ('$item_name', '$item_type', '$pet_type', '$age_group', '$description', '$image_url')";
    $conn->query($sql);
    echo "Recommendation added successfully!";
}
?>

<form method="POST" enctype="multipart/form-data">
    <label>Item Name:</label><br>
    <input type="text" name="item_name" required><br><br>

    <label>Item Type:</label><br>
    <select name="item_type" required>
        <option value="food">Food</option>
        <option value="kennel">Kennel</option>
        <option value="toy">Toy</option>
    </select><br><br>

    <label>Pet Type:</label><br>
    <input type="text" name="pet_type" required><br><br>

    <label>Age Group:</label><br>
    <select name="age_group" required>
        <option value="puppy">Puppy</option>
        <option value="adult">Adult</option>
        <option value="senior">Senior</option>
    </select><br><br>

    <label>Description:</label><br>
    <textarea name="description"></textarea><br><br>

    <label>Image:</label><br>
    <input type="file" name="image" accept="image/*"><br><br>

    <button type="submit">Add Recommendation</button>
</form>
