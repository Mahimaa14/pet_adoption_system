<?php
include '../db.php';

$statusFilter = $_GET['status'] ?? '';

if ($statusFilter === 'Available' || $statusFilter === 'Not Available') {
    $stmt = $conn->prepare("SELECT * FROM pets WHERE status = ? ORDER BY id DESC");
    $stmt->bind_param("s", $statusFilter);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    // No filter - show all pets
    $sql = "SELECT * FROM pets ORDER BY id DESC";
    $result = $conn->query($sql);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Manage Pets - Pet Adoption System</title>
    <style>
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
            max-width: 1200px;
            margin: 40px auto;
            padding: 0 20px;
            background: rgba(255, 255, 255, 0.9);
            border-radius: 12px;
            box-shadow: 0 8px 24px rgba(0,0,0,0.15);
        }

        h2 {
            color: rgb(68, 127, 209);
            margin-bottom: 25px;
            text-align: center;
        }

        .add-btn {
            background-color: rgb(36, 122, 220);
            color: white;
            padding: 12px 22px;
            font-size: 16px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            margin-bottom: 20px;
            transition: background-color 0.3s;
            display: block;
            margin-left: auto;
            margin-right: auto;
        }

        .add-btn:hover {
            background-color: rgb(52, 76, 183);
        }

        /* Filter buttons container */
        .filter-btns {
            margin-bottom: 25px;
            text-align: center;
        }

        /* Filter buttons style */
        .filter-btn {
            background-color: #2980b9;
            color: white;
            border: none;
            padding: 10px 18px;
            border-radius: 8px;
            cursor: pointer;
            margin: 0 8px 10px 8px;
            font-weight: 600;
            transition: background-color 0.3s;
            text-decoration: none;
            display: inline-block;
        }

        .filter-btn:hover {
            background-color: #1c5d8a;
        }

        .filter-btn.active {
            background-color: #27ae60;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            border-radius: 12px;
            overflow: hidden;
        }

        th, td {
            padding: 14px 20px;
            text-align: left;
            vertical-align: middle;
        }

        th {
            background-color: rgb(36, 122, 220);
            color: white;
            font-weight: 600;
        }

        tr:nth-child(even) {
            background-color: #fdf0ec;
        }

        tr:hover {
            background-color: #ffe5de;
        }

        .btn {
            padding: 7px 14px;
            border: none;
            border-radius: 6px;
            font-size: 14px;
            cursor: pointer;
            color: white;
            transition: background-color 0.3s;
        }

        .btn-edit {
            background-color: #2980b9;
        }

        .btn-edit:hover {
            background-color: #1c5d8a;
        }

        .btn-delete {
            background-color: rgb(36, 122, 220);
        }

        .btn-delete:hover {
            background-color: rgb(52, 76, 183);
        }

        .btn-status {
            font-size: 12px;
            padding: 5px 10px;
            border-radius: 6px;
            border: none;
            cursor: pointer;
            color: white;
            margin-left: 8px;
            transition: background-color 0.3s;
        }

        img.pet-thumb {
            width: 70px;
            height: auto;
            border-radius: 6px;
        }

        @media (max-width: 700px) {
            table, thead, tbody, th, td, tr {
                display: block;
            }

            thead tr {
                display: none;
            }

            tr {
                margin-bottom: 20px;
                background: white;
                border-radius: 12px;
                box-shadow: 0 4px 15px rgba(0,0,0,0.1);
                padding: 15px;
            }

            td {
                padding-left: 50%;
                position: relative;
                text-align: right;
                border-bottom: 1px solid #eee;
            }

            td::before {
                content: attr(data-label);
                position: absolute;
                left: 20px;
                width: 45%;
                padding-left: 10px;
                font-weight: 600;
                text-align: left;
                color: #ff6f61;
            }

            td:last-child {
                border-bottom: 0;
                text-align: center;
                padding-left: 0;
            }
        }
    </style>
</head>
<body>

<nav class="navbar">
    <h1>PawHaven Admin</h1>
    <ul>
        <li><a href="dashboard.php">Dashboard</a></li>
        <li><a href="manage_pet.php">Manage Pets</a></li>
        <li><a href="manage_user.php">Manage Users</a></li>
        <li><a href="view_requests.php">Adoption Requests</a></li>
        <li><a href="admin_orders.php">Manage Orders</a></li>
        <li><a href="logout.php">Logout</a></li>
    </ul>
</nav>

<div class="container">
    <h2>Manage Pets</h2>
    <button class="add-btn" onclick="location.href='edit_pet.php'">+ Add New Pet</button>

    <!-- Filter Buttons -->
    <div class="filter-btns">
        <a href="manage_pet.php" class="filter-btn <?= $statusFilter === '' ? 'active' : '' ?>">Show All</a>
        <a href="manage_pet.php?status=Available" class="filter-btn <?= $statusFilter === 'Available' ? 'active' : '' ?>">Show Available</a>
        <a href="manage_pet.php?status=Not Available" class="filter-btn <?= $statusFilter === 'Not Available' ? 'active' : '' ?>">Show Not Available</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>SN.</th>
                <th>Pet Name</th>
                <th>Image</th>
                <th>Species</th>
                <th>Breed</th>
                <th>Age</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php $serial = 1; ?>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td data-label="No."><?= $serial++ ?></td>
                    <td data-label="Pet Name"><?= htmlspecialchars($row['name']) ?></td>
                    <td data-label="Image">
                        <?php
                        $image_url = $row['image_url'];
                        $image_path = '../uploads/' . $image_url;

                        if (!empty($image_url) && @getimagesize($image_path)) {
                            echo '<img src="' . htmlspecialchars($image_path) . '" alt="Pet Image" class="pet-thumb">';
                        } else {
                            echo '<img src="https://via.placeholder.com/70x50?text=No+Image" alt="No Image" class="pet-thumb">';
                        }
                        ?>
                    </td>
                    <td data-label="Species"><?= htmlspecialchars($row['type']) ?></td>
                    <td data-label="Breed"><?= htmlspecialchars($row['breed']) ?></td>
                    <td data-label="Age"><?= htmlspecialchars($row['age']) ?></td>
                    <td data-label="Status">
                        <?= htmlspecialchars($row['status']) ?>
                        <form style="display:inline;" method="post" action="toggle_status.php">
                            <input type="hidden" name="id" value="<?= $row['id'] ?>">
                            <input type="hidden" name="current_status" value="<?= htmlspecialchars($row['status']) ?>">
                            <button type="submit" class="btn-status" 
                                style="background-color: <?= $row['status'] === 'Available' ? '#27ae60' : '#c0392b' ?>;">
                                <?= $row['status'] === 'Available' ? 'Mark Not Available' : 'Mark Available' ?>
                            </button>
                        </form>
                    </td>
                    <td data-label="Actions">
                        <button class="btn btn-edit" onclick="location.href='edit_pet.php?id=<?= $row['id'] ?>'">Edit</button>
                        <button class="btn btn-delete" onclick="if(confirm('Delete this pet?')) location.href='delete_pet.php?id=<?= $row['id'] ?>'">Delete</button>
                    </td>
                </tr>
            <?php endwhile; ?>
            <?php if ($result->num_rows === 0): ?>
                <tr>
                    <td colspan="8" style="text-align:center; padding: 30px; font-weight: 600; color: #777;">
                        No pets found for this filter.
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

</body>
</html>
