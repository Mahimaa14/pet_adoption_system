<?php
include '../db.php';

// Fetch all adoption requests with pet info
$sql = "SELECT ar.id, p.name AS pet_name, ar.full_name, ar.email, ar.phone, ar.address, ar.reason, 
               ar.request_date, ar.status
        FROM adoption_requests ar
        JOIN pets p ON ar.pet_id = p.id
        ORDER BY ar.request_date DESC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Adoption Requests - Pet Adoption System</title>
  <style>
    * { box-sizing: border-box; }

    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      margin: 0;
      background: url('https://c8.alamy.com/comp/2JFDD96/animals-shelter-banner-or-poster-design-for-pets-adoption-and-money-fundraising-and-charity-flat-vector-illustration-isolated-on-white-background-2JFDD96.jpg') no-repeat center center fixed;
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

    .navbar h1 { margin: 0; font-size: 28px; }
    .navbar ul { list-style: none; margin: 0; padding: 0; display: flex; gap: 25px; }
    .navbar ul li a {
      color: white; text-decoration: none; font-weight: 600; transition: color 0.3s;
    }
    .navbar ul li a:hover { color: #ffd4cc; }

    .container {
      max-width: 1100px;
      margin: 40px auto;
      padding: 0 20px;
    }

    h2 { color: rgb(48, 111, 189); margin-bottom: 25px; text-align: center; }

    table {
      width: 100%;
      border-collapse: collapse;
      background: white;
      box-shadow: 0 4px 15px rgba(0,0,0,0.1);
      border-radius: 12px;
      overflow: hidden;
    }

    th, td { padding: 12px 15px; text-align: left; }
    th { background-color: rgb(36, 122, 220); color: white; }
    tr:nth-child(even) { background-color: #fdf0ec; }
    tr:hover { background-color: #ffe5de; }

    .btn {
      padding: 7px 14px;
      border: none;
      border-radius: 6px;
      font-size: 14px;
      cursor: pointer;
      color: white;
      transition: background-color 0.3s;
      margin-right: 6px;
    }
    .btn-accept { background-color: rgb(46, 96, 204); }
    .btn-accept:hover { background-color: rgb(59, 101, 208); }
    .btn-delete { background-color: rgb(194, 54, 54); }
    .btn-delete:hover { background-color: rgb(160, 36, 36); }

    /* Mobile responsive */
    @media (max-width: 700px) {
      table, thead, tbody, th, td, tr { display: block; }
      thead tr { display: none; }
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
        background-color: rgb(36, 122, 220);
        color: white;
        border-radius: 6px;
      }
      td:last-child { border-bottom: 0; text-align: center; padding-left: 0; }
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
    <h2>Adoption Requests</h2>
    <table>
      <thead>
        <tr>
          <th>Pet Name</th>
          <th>Full Name</th>
          <th>Email</th>
          <th>Phone</th>
          <th>Address</th>
          <th>Reason</th>
          <th>Date</th>
          <th>Status</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($result->num_rows > 0) { 
          while ($row = $result->fetch_assoc()) { ?>
          <tr>
            <td data-label="Pet Name"><?= htmlspecialchars($row['pet_name']) ?></td>
            <td data-label="Full Name"><?= htmlspecialchars($row['full_name']) ?></td>
            <td data-label="Email"><?= htmlspecialchars($row['email']) ?></td>
            <td data-label="Phone"><?= htmlspecialchars($row['phone']) ?></td>
            <td data-label="Address"><?= htmlspecialchars($row['address']) ?></td>
            <td data-label="Reason"><?= htmlspecialchars($row['reason']) ?></td>
            <td data-label="Date"><?= htmlspecialchars($row['request_date']) ?></td>
            <td data-label="Status"><?= htmlspecialchars($row['status']) ?></td>
            <td data-label="Actions">
              <form method="POST" action="update_request.php" style="display:inline;">
                <input type="hidden" name="request_id" value="<?= $row['id'] ?>">
                <input type="hidden" name="action" value="accept">
                <button type="submit" class="btn btn-accept">Accept</button>
              </form>
              <form method="POST" action="update_request.php" style="display:inline;">
                <input type="hidden" name="request_id" value="<?= $row['id'] ?>">
                <input type="hidden" name="action" value="delete">
                <button type="submit" class="btn btn-delete">Delete</button>
              </form>
            </td>
          </tr>
        <?php } } else { ?>
          <tr><td colspan="9" style="text-align:center;">No adoption requests found.</td></tr>
        <?php } ?>
      </tbody>
    </table>
  </div>

</body>
</html>
