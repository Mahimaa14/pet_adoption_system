<?php
session_start();
include '../db.php';


$sql = "SELECT 
            o.id, o.quantity, o.address, o.status, o.created_at, 
            u.name AS user_name, 
            a.name AS product_name, 
            a.image_url AS product_image 
        FROM orders o
        JOIN users u ON o.user_id = u.id
        JOIN accessories a ON o.product_id = a.id
        ORDER BY o.created_at DESC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Manage Orders - Pet Adoption System</title>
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
        }

        h2 {
            color: rgb(68, 127, 209);
            margin-bottom: 25px;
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

        img.product-thumb {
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
    <h2>Manage Orders</h2>

    <table>
        <thead>
            <tr>
                <th>Order ID</th>
                <th>User</th>
                <th>Product</th>
                <th>Product Image</th>
                <th>Quantity</th>
                <th>Delivery Address</th>
                <th>Status</th>
                <th>Ordered At</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td data-label="Order ID"><?= $row['id'] ?></td>
                    <td data-label="User"><?= htmlspecialchars($row['user_name']) ?></td>
                    <td data-label="Product"><?= htmlspecialchars($row['product_name']) ?></td>
                    <td data-label="Product Image">
                        <?php
                        $imgPath = '../uploads/accessories/' . $row['product_image'];
                        if (!empty($row['product_image']) && @getimagesize($imgPath)) {
                            echo '<img src="' . htmlspecialchars($imgPath) . '" alt="Product Image" class="product-thumb">';
                        } else {
                            echo '<img src="https://via.placeholder.com/70x50?text=No+Image" alt="No Image" class="product-thumb">';
                        }
                        ?>
                    </td>
                    <td data-label="Quantity"><?= $row['quantity'] ?></td>
                    <td data-label="Delivery Address"><?= nl2br(htmlspecialchars($row['address'])) ?></td>
                    <td data-label="Status">
                        <?= htmlspecialchars($row['status']) ?>
                        <!-- You can add buttons here to update status -->
                    </td>
                    <td data-label="Ordered At"><?= $row['created_at'] ?></td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

</body>
</html>
