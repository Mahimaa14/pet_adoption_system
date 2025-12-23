<?php
session_start();
include '../db.php'; // DB connection

if (!isset($_SESSION['user_id'])) {
    header("Location: u_login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_SESSION['user_id'];
    $pet_id = (int)$_POST['pet_id'];
    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);
    $reason = trim($_POST['reason']);
    $request_date = date('Y-m-d');

    // Validation
    if (!$full_name || !$email || !$phone || !$address || !$reason) {
        die("Please fill out all fields.");
    }

    // Insert request into DB
    $stmt = $conn->prepare("INSERT INTO adoption_requests (user_id, pet_id, request_date, full_name, email, phone, address, reason) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("iissssss", $user_id, $pet_id, $request_date, $full_name, $email, $phone, $address, $reason);
    
    if ($stmt->execute()) {
        echo "<script>alert('Adoption request submitted successfully!'); window.location.href='available_pets.php';</script>";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
} else {
    header("Location: available_pets.php");
}
?>
