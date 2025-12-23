<?php
include '../db.php';

$id = $_GET['id'];
$conn->query("DELETE FROM pets WHERE id = $id");
header("Location: login.php");
?>
