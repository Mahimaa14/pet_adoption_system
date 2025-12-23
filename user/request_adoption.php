<?php
session_start();
include '../db.php';

// Make sure user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: u_login.php");
    exit;
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id    = $_SESSION['user_id'];
    $pet_id     = (int)$_POST['pet_id'];
    $full_name  = trim($_POST['full_name']);
    $email      = trim($_POST['email']);
    $phone      = trim($_POST['phone']);
    $address    = trim($_POST['address']);
    $reason     = trim($_POST['reason']);
    $request_date = date('Y-m-d');
    $status     = 'Pending';

    // Validate required fields
    if (!$full_name || !$email || !$phone || !$address || !$reason) {
        $_SESSION['error'] = "All fields are required.";
        header("Location: message.php");
        exit;
    }

    // Check if pet exists and is available
    $check_pet = $conn->prepare("SELECT status FROM pets WHERE id = ?");
    $check_pet->bind_param("i", $pet_id);
    $check_pet->execute();
    $pet_result = $check_pet->get_result();

    if ($pet_result->num_rows === 0) {
        $_SESSION['error'] = "Pet not found.";
        header("Location: message.php");
        exit;
    }

    $pet_data = $pet_result->fetch_assoc();
    if ($pet_data['status'] !== 'Available') {
        $_SESSION['error'] = "This pet is not available for adoption anymore.";
        header("Location: message.php");
        exit;
    }

    // Insert adoption request
    $stmt = $conn->prepare(
        "INSERT INTO adoption_requests 
        (user_id, pet_id, full_name, email, phone, address, reason, request_date, status) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)"
    );
    $stmt->bind_param(
        "iisssssss",
        $user_id, $pet_id, $full_name, $email, $phone, $address, $reason, $request_date, $status
    );

    if ($stmt->execute()) {
        // Update pet status to 'Requested'
        $update_pet = $conn->prepare("UPDATE pets SET status = 'Requested' WHERE id = ?");
        $update_pet->bind_param("i", $pet_id);
        $update_pet->execute();
        $update_pet->close();

        $_SESSION['success'] = "Adoption request submitted successfully!";
    } else {
        $_SESSION['error'] = "Failed to submit adoption request. Please try again.";
    }

    $stmt->close();
    $conn->close();

    header("Location: message.php");
    exit;
} else {
    $_SESSION['error'] = "Invalid request method.";
    header("Location: message.php");
    exit;
}
?>
