<?php
session_start();

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit;
}
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Admin Home - Pet Adoption System</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            background:url('https://img.freepik.com/free-vector/wild-fun-animal-paw-print-pattern-background-design-vector_1017-47618.jpg?semt=ais_hybrid&w=740') center/cover no-repeat;
            color: #333;
        }

        /* Navbar */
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

        /* Main Content */
        .container {
            position: relative;
            max-width: 1200px;
            margin: 40px auto;
            padding: 40px 20px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            background: white;
            overflow: hidden;
            color: #333;
        }

        /* Background image overlay */
        .container::before {
            content: "";
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            background: url('pet-background.jpg') no-repeat center center;
            background-size: cover;
            opacity: 0.1; /* subtle transparency */
            z-index: 0;
            border-radius: 12px;
        }

        /* Make sure container content appears above overlay */
        .container > * {
            position: relative;
            z-index: 1;
        }

        h2 {
            margin-bottom: 25px;
            color: rgb(71, 158, 225);
        }

        /* Dashboard Cards */
        .dashboard {
            display: flex;
            flex-wrap: wrap;
            gap: 30px;
        }

        .card {
            background-color: white;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            border-radius: 12px;
            padding: 30px 25px;
            flex: 1 1 250px;
            text-align: center;
            cursor: pointer;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 30px rgba(0,0,0,0.15);
        }

        .card h3 {
            margin: 0 0 15px;
            color: rgb(71, 158, 225);
        }

        .card p {
            font-size: 14px;
            color: #666;
        }

        /* Footer */
        footer {
            text-align: center;
            padding: 15px 10px;
            margin-top: 60px;
            color: #888;
            font-size: 14px;
            border-top: 1px solid #eee;
        }

        @media (max-width: 600px) {
            .dashboard {
                flex-direction: column;
                gap: 20px;
            }
        }
    </style>
</head>
<body>

<nav class="navbar">
    <h1>PawHaven Admin</h1>
    <ul>
        <li><a href="logout.php">Logout</a></li>
    </ul>
</nav>

<div class="container">
    <h2>Welcome, Admin!</h2>

    <div class="dashboard">
        <div class="card" onclick="location.href='manage_pet.php'">
            <h3>Manage Pets</h3>
            <p>Add, update, or remove pets listed for adoption.</p>
        </div>

        <div class="card" onclick="location.href='manage_user.php'">
            <h3>Manage Users</h3>
            <p>View and manage registered users.</p>
        </div>

        <div class="card" onclick="location.href='view_requests.php'">
            <h3>Adoption Requests</h3>
            <p>Review and process pet adoption requests.</p>
        </div>

        <div class="card" onclick="location.href='admin_orders.php'">
            <h3>orders</h3>
            <p>view and manage orders.</p>
        </div>
    </div>
</div>


</body>
</html>
