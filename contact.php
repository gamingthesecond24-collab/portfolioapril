<?php
// contact.php - Backend handler for portfolio contact form

// Enable error reporting for debugging (disable in production)
error_reporting(E_ALL);
ini_set('display_errors', 0);

// Set headers for JSON response and CORS
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

// Handle preflight requests
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// Only accept POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode([
        'success' => false,
        'message' => 'Method not allowed. Please use POST.'
    ]);
    exit;
}

// Get JSON input
$input = file_get_contents('php://input');
$data = json_decode($input, true);

// Validate input data
if (!$data || !isset($data['name']) || !isset($data['email']) || !isset($data['message'])) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => 'Missing required fields. Please fill out all fields.'
    ]);
    exit;
}

// Sanitize and validate data
$name = htmlspecialchars(trim($data['name']), ENT_QUOTES, 'UTF-8');
$email = filter_var(trim($data['email']), FILTER_SANITIZE_EMAIL);
$message = htmlspecialchars(trim($data['message']), ENT_QUOTES, 'UTF-8');

// Validation checks
$errors = [];

if (empty($name) || strlen($name) < 2) {
    $errors[] = 'Name must be at least 2 characters long.';
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Invalid email address.';
}

if (empty($message) || strlen($message) < 10) {
    $errors[] = 'Message must be at least 10 characters long.';
}

if (!empty($errors)) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => implode(' ', $errors)
    ]);
    exit;
}

// Database configuration
$host = 'sql100.infinityfree.com';
$dbname = 'if0_40440432_portfolio_db';
$username = 'if0_40440432'; // Change as needed
$password = 'C4KXZOETVj5'; // Change as needed

try {
    // Create PDO connection
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Insert message into database
    $stmt = $pdo->prepare("
        INSERT INTO contact_messages (name, email, message, ip_address) 
        VALUES (?, ?, ?, ?)
    ");
    
    $ip_address = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
    
    $stmt->execute([$name, $email, $message, $ip_address]);
    
    // Send email notification (optional)
    $to = "Roxasapril149@gmail.com";
    $subject = "New Contact Form Message from $name";
    $email_message = "
        Name: $name
        Email: $email
        Message: $message
        IP: $ip_address
        Time: " . date('Y-m-d H:i:s') . "
    ";
    $headers = "From: $email";
    
    // Uncomment to enable email notifications
    // mail($to, $subject, $email_message, $headers);
    
    echo json_encode([
        'success' => true,
        'message' => 'Thank you for your message! I will get back to you soon. 💌'
    ]);
    
} catch (PDOException $e) {
    error_log("Database error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Sorry, there was a problem saving your message. Please try again later.'
    ]);
}
?>