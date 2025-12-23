<?php
session_start();
include '../db.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

$sql = "SELECT ar.*, p.name AS pet_name, u.username AS user_name 
        FROM adoption_requests ar
        JOIN pets p ON ar.pet_id = p.id
        JOIN users u ON ar.user_id = u.id
        ORDER BY ar.created_at DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<title>Adoption Requests - Admin Panel</title>
<style>
  body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    padding: 20px;
    background: #f5f5f5;
  }
  h2 {
    color: #ff6f61;
    margin-bottom: 20px;
  }
  table {
    width: 100%;
    border-collapse: collapse;
    background: white;
    box-shadow: 0 0 10px rgba(0,0,0,0.1);
  }
  th, td {
    padding: 12px 15px;
    border: 1px solid #ddd;
    text-align: left;
    vertical-align: middle;
  }
  th {
    background-color: #ff6f61;
    color: white;
  }
  form button {
    margin: 0 5px;
    padding: 6px 12px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    color: white;
    font-weight: bold;
    transition: background-color 0.3s ease;
  }
  button.approve {
    background-color: #28a745;
  }
  button.approve:hover {
    background-color: #218838;
  }
  button.reject {
    background-color: #dc3545;
  }
  button.reject:hover {
    background-color: #c82333;
  }
  em {
    color: #888;
  }
</style>
</head>
<body>

<h2>Adoption Requests</h2>

<table>
<thead>
<tr>
  <th>User</th>
  <th>Pet</th>
  <th>Full Name</th>
  <th>Email</th>
  <th>Phone</th>
  <th>Reason</th>
  <th>Status</th>
  <th>Action</th>
</tr>
</thead>
<tbody>
<?php if ($result && $result->num_rows > 0): ?>
  <?php while ($row = $result->fetch_assoc()): ?>
    <tr>
      <td><?= htmlspecialchars($row['user_name']) ?></td>
      <td><?= htmlspecialchars($row['pet_name']) ?></td>
      <td><?= htmlspecialchars($row['full_name']) ?></td>
      <td><?= htmlspecialchars($row['email']) ?></td>
      <td><?= htmlspecialchars($row['phone']) ?></td>
      <td><?= nl2br(htmlspecialchars($row['reason'])) ?></td>
      <td><?= htmlspecialchars($row['status']) ?></td>
      <td>
        <?php if ($row['status'] === 'Pending'): ?>
          <form action="update_request_status.php" method="POST" style="display:inline-block;">
            <input type="hidden" name="request_id" value="<?= (int)$row['id'] ?>">
            <input type="hidden" name="action" value="approve">
            <button type="submit" class="approve">Approve</button>
          </form>
          <form action="update_request_status.php" method="POST" style="display:inline-block;">
            <input type="hidden" name="request_id" value="<?= (int)$row['id'] ?>">
            <input type="hidden" name="action" value="reject">
            <button type="submit" class="reject">Reject</button>
          </form>
        <?php else: ?>
          <em>No actions available</em>
        <?php endif; ?>
      </td>
    </tr>
  <?php endwhile; ?>
<?php else: ?>
  <tr>
    <td colspan="8" style="text-align:center;">No adoption requests found.</td>
  </tr>
<?php endif; ?>
</tbody>
</table>

</body>
</html>
