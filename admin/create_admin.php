<?php
// DB connection
$host = "localhost";
$dbname = "pet_adoption";
$username_db = "root";
$password_db = "";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username_db, $password_db);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Sample admin credentials
    $username = 'admin';     // You will log in with this
    $password = 'admin123';  // You will log in with this

    // Secure hash of password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Remove existing admin if any
    $pdo->exec("DELETE FROM admin WHERE username = 'admin'");

    // Insert new admin
    $stmt = $pdo->prepare("INSERT INTO admin (username, password) VALUES (?, ?)");
    $stmt->execute([$username, $hashed_password]);

    echo "✅ Admin user created! Username: admin | Password: admin123";
} catch (PDOException $e) {
    echo "❌ Error: " . $e->getMessage();
}
?>
