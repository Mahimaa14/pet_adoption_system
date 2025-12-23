<?php
// db_connect.php (included inline for a single-file setup)
$servername = "localhost";
$username = "root"; // Change if your DB uses a different user
$password = "";     // Change if your DB has a password
$dbname = "pet_adoption"; // Change to your actual DB name

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch users from the database
$sql = "SELECT * FROM users";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Manage Users - Pet Adoption System</title>
  <style>
    * {
      box-sizing: border-box;
    }

    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      margin: 0;
      background: url('https://static.vecteezy.com/system/resources/thumbnails/030/206/632/small_2x/ai-generated-backdrop-with-pictures-of-cute-pets-puppies-and-kittens-sitting-together-on-a-white-background-free-photo.jpg') no-repeat center center fixed;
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

    .navbar h2 {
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
      width: 90%;
      max-width: 1000px;
      margin: 40px auto;
      background: #fff;
      padding: 20px 30px;
      border-radius: 10px;
      box-shadow: 0 0 15px rgba(49, 58, 221, 0.1);
    }

    h2 {
      text-align: center;
      color: white;
      margin-top: 0;
    }
    h1 {
  text-align: center;
  color: #333;
  margin-top: 0;
}
h1 {
  text-align: center;
  color: rgb(36, 122, 220); /* Blue color */
  margin-top: 0;
}


    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 25px;
      background: white;
      border-radius: 12px;
      overflow: hidden;
      box-shadow: 0 4px 15px rgba(44, 77, 197, 0.05);
    }

    th, td {
      border: 1px solid #ddd;
      padding: 14px 18px;
      text-align: left;
    }

    th {
      background-color: rgb(36, 122, 220);
      color: white;
      font-weight: 600;
    }

    tr:nth-child(even) {
      background-color: #f9f9f9;
    }

    tr:hover {
      background-color: #f1f1f1;
    }

    .action-buttons a {
      padding: 6px 12px;
      margin-right: 5px;
      border: none;
      border-radius: 5px;
      text-decoration: none;
      color: #fff;
      font-size: 14px;
      transition: background-color 0.3s;
    }

    .edit-btn {
      background-color: #2980b9;
    }

    .edit-btn:hover {
      background-color: #1c5d8a;
    }

    .delete-btn {
      background-color: rgb(36, 122, 220);
    }

    .delete-btn:hover {
      background-color: rgb(41, 75, 187);
    }
  </style>
</head>
<body>

  <nav class="navbar">
    <h2>PawHaven Admin</h2>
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
    <h1>Manage Users</h1>
    <table>
      <thead>
        <tr>
          <th>User ID</th>
          <th>Name</th>
          <th>Email</th>
          <th>Password</th>
          <th>Phone</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($result->num_rows > 0): ?>
          <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
              <td><?php echo htmlspecialchars($row['id']); ?></td>
              <td><?php echo htmlspecialchars($row['name']); ?></td>
              <td><?php echo htmlspecialchars($row['email']); ?></td>
              <td><?php echo htmlspecialchars($row['password']); ?></td>
              <td><?php echo isset($row['phone']) ? htmlspecialchars($row['phone']) : 'N/A'; ?></td>
              <td class="action-buttons">
                <a href="edit_user.php?id=<?php echo $row['id']; ?>" class="edit-btn">Edit</a>
                <a href="delete_user.php?id=<?php echo $row['id']; ?>" class="delete-btn" onclick="return confirm('Are you sure you want to delete this user?');">Delete</a>
              </td>
            </tr>
          <?php endwhile; ?>
        <?php else: ?>
          <tr><td colspan="6">No users found.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

</body>
</html>
<?php $conn->close(); ?>
