<?php
// setup_admin.php - Run this once to create admin user

session_start();

// Database configuration
$host = 'localhost';
$dbname = 'portfolio_db';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Create admin user (change these credentials!)
    $admin_username = "admin";
    $admin_password = "roxas"; // Change this!
    $admin_email = "Roxasapril149@gmail.com";
    
    $password_hash = password_hash($admin_password, PASSWORD_DEFAULT);
    
    $stmt = $pdo->prepare("INSERT INTO admin_users (username, password_hash, email) VALUES (?, ?, ?)");
    $stmt->execute([$admin_username, $password_hash, $admin_email]);
    
    echo "Admin user created successfully!<br>";
    echo "Username: $admin_username<br>";
    echo "Password: $admin_password<br>";
    echo "<strong>IMPORTANT: Change the password in setup_admin.php after first login!</strong>";
    
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>