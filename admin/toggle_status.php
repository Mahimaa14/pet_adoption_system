<?php
include '../db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pet_id = $_POST['id'] ?? null;
    $current_status = $_POST['current_status'] ?? null;

    if ($pet_id !== null && $current_status !== null) {
        // Toggle between 'Available' and 'Not Available'
        $new_status = ($current_status === 'Available') ? 'Not Available' : 'Available';

        $stmt = $conn->prepare("UPDATE pets SET status = ? WHERE id = ?");
        $stmt->bind_param("si", $new_status, $pet_id);
        $stmt->execute();
        $stmt->close();
    }
}

// Redirect back to manage_pet.php after update
header('Location: manage_pet.php');
exit;
