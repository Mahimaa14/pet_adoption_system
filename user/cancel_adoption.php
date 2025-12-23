<?php
session_start();
include '../db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: u_login.php');
    exit;
}

$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['adoption_pet_id'])) {
    $pet_id = intval($_POST['adoption_pet_id']);

    // Check if the adoption request exists for this user and pet and not already cancelled or accepted
    $stmtCheck = $conn->prepare("SELECT id, status FROM adoption_requests WHERE user_id = ? AND pet_id = ?");
    $stmtCheck->bind_param("ii", $user_id, $pet_id);
    $stmtCheck->execute();
    $resultCheck = $stmtCheck->get_result();

    if ($resultCheck->num_rows > 0) {
        $row = $resultCheck->fetch_assoc();
        if (strtolower($row['status']) === 'accepted') {
            $_SESSION['message'] = "You cannot cancel an accepted adoption request.";
        } elseif (strtolower($row['status']) === 'cancelled') {
            $_SESSION['message'] = "This adoption request is already cancelled.";
        } else {
            $stmtCancel = $conn->prepare("UPDATE adoption_requests SET status = 'Cancelled' WHERE user_id = ? AND pet_id = ?");
            $stmtCancel->bind_param("ii", $user_id, $pet_id);
            $stmtCancel->execute();

            $_SESSION['message'] = "Adoption request cancelled successfully.";
        }
    } else {
        $_SESSION['message'] = "No active adoption request found to cancel.";
    }
} else {
    $_SESSION['message'] = "Invalid request.";
}

header('Location: my_adopted_pets.php');
exit;
