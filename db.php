<?php
$host = "localhost";
$username = "root"; // XAMPP/MAMP default
$password = "";     // Leave blank unless you've set one
$dbname = "pet_adoption";

// Create connection
$conn = new mysqli($host, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
