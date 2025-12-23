<?php
include 'db.php';

$result = $conn->query("SELECT adoptions.*, pets.name AS pet_name FROM adoptions JOIN pets ON adoptions.pet_id = pets.id");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Adoption Requests</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Adoption Requests</h1>
    <table border="1" cellpadding="10" cellspacing="0" style="margin:auto;">
        <tr>
            <th>Pet Name</th>
            <th>Adopter Name</th>
            <th>Email</th>
        </tr>
        <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?php echo htmlspecialchars($row['pet_name']); ?></td>
            <td><?php echo htmlspecialchars($row['name']); ?></td>
            <td><?php echo htmlspecialchars($row['email']); ?></td>
        </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>
