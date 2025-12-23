<?php
include '../db.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $requestId = intval($_POST['request_id']);
    $action = $_POST['action'];

    if ($action === "accept") {
        $stmt = $conn->prepare("UPDATE adoption_requests SET status = 'Accepted' WHERE id = ?");
    } elseif ($action === "delete") {
        $stmt = $conn->prepare("DELETE FROM adoption_requests WHERE id = ?");
    }

    if ($stmt) {
        $stmt->bind_param("i", $requestId);
        $stmt->execute();
        $stmt->close();
    }
}

header("Location: view_requests.php");
exit;
