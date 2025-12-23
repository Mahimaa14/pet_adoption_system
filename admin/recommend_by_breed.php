<?php
include '../db.php';
$breed = $_GET['breed'] ?? '';

if (empty($breed)) {
    echo "<h2>No breed specified.</h2>";
    exit;
}

$sql = "SELECT * FROM pets WHERE breed = ? AND status = 'Available'";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $breed);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Recommended Pets - <?= htmlspecialchars($breed) ?></title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            background: url('https://static.vecteezy.com/system/resources/previews/030/206/651/large_2x/ai-generated-backdrop-with-pictures-of-cute-pets-puppies-and-kittens-sitting-together-on-a-white-background-free-photo.jpg') no-repeat center center fixed;
            background-size: cover;
        }
        .navbar {
            background-color: rgb(36, 122, 220);
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: white;
        }
        .navbar a {
            color: white;
            text-decoration: none;
        }
        .container {
            max-width: 1100px;
            margin: 30px auto;
            padding: 20px;
        }
        .pet-card {
            background: white;
            padding: 15px;
            margin: 10px;
            display: inline-block;
            width: 240px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            text-align: center;
        }
        .pet-card img {
            width: 100%;
            height: 180px;
            object-fit: cover;
            border-radius: 8px;
        }
        .pet-card h3 {
            color: #247adc;
        }
        .pet-card a {
            display: inline-block;
            padding: 8px 12px;
            margin-top: 10px;
            background: #247adc;
            color: white;
            text-decoration: none;
            border-radius: 6px;
        }
    </style>
</head>
<body>

<div class="navbar">
    <h2>Pets of Breed: <?= htmlspecialchars($breed) ?></h2>
    <a href="manage_pet.php">← Back to Manage Pets</a>
</div>

<div class="container">
<?php if ($result->num_rows > 0): ?>
    <?php while ($row = $result->fetch_assoc()): ?>
        <div class="pet-card">
            <img src="../uploads/<?= htmlspecialchars($row['image_url']) ?>" alt="<?= htmlspecialchars($row['name']) ?>">
            <h3><?= htmlspecialchars($row['name']) ?></h3>
            <p>Age: <?= htmlspecialchars($row['age']) ?> years</p>
            <p>Gender: <?= htmlspecialchars($row['gender']) ?></p>
            <a href="view_pet.php?id=<?= $row['id'] ?>">View Details</a>
        </div>
    <?php endwhile; ?>
<?php else: ?>
    <p>No pets found for this breed.</p>
<?php endif; ?>
</div>

</body>
</html>
