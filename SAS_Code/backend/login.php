<?php
// backend/login.php
session_start();
require 'config.php';
header('Content-Type: application/json');

// Ensure it is a POST request
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(["status" => "error", "message" => "Only POST requests are allowed."]);
    exit;
}

// Get form parameters
$username_or_email = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

// Basic validations
if (empty($username_or_email) || empty($password)) {
    echo json_encode(["status" => "error", "message" => "Username/Email and Password are required."]);
    exit;
}

try {
    // Retrieve the user from database using either username or email
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? OR email = ?");
    $stmt->execute([$username_or_email, $username_or_email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password_hash'])) {
        // Start user session
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['full_name'] = $user['full_name'];

        echo json_encode([
            "status" => "success",
            "message" => "Login successful!",
            "role" => $user['role']
        ]);
    } else {
        echo json_encode([
            "status" => "error",
            "message" => "Invalid username or password."
        ]);
    }
} catch (\PDOException $e) {
    error_log("Login Database Error: " . $e->getMessage());
    echo json_encode([
        "status" => "error",
        "message" => "A database error occurred during login. Please try again."
    ]);
}
?>
