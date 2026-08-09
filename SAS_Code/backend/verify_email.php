<?php
// backend/verify_email.php
require 'config.php';
header('Content-Type: application/json');

// Check for logout action
if (isset($_REQUEST['action']) && $_REQUEST['action'] === 'logout') {
    destroy_auth_session();
    echo json_encode(["status" => "success", "message" => "Logged out successfully."]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(["status" => "error", "message" => "Only POST requests are allowed."]);
    exit;
}

$email = $_POST['email'] ?? '';

if (empty($email)) {
    echo json_encode(["status" => "error", "message" => "Email address is required."]);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(["status" => "error", "message" => "Invalid email address format."]);
    exit;
}

try {
    // Check if email already exists
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$email]);
    if ($stmt->fetch()) {
        echo json_encode(["status" => "error", "message" => "Email address is already registered."]);
        exit;
    }

    session_start();
    $otp_code = (string) random_int(100000, 999999);
    if (!isset($_SESSION['email_verify']) || !is_array($_SESSION['email_verify'])) {
        $_SESSION['email_verify'] = [];
    }
    $_SESSION['email_verify'][$email] = [
        'code' => $otp_code,
        'expires' => time() + 1800,
    ];

    echo json_encode([
        "status" => "success",
        "message" => "Verification code sent. Enter it below before registering.",
        "code" => $otp_code
    ]);
} catch (\PDOException $e) {
    error_log("Email verification check database error: " . $e->getMessage());
    echo json_encode([
        "status" => "error",
        "message" => "A database error occurred during verification check."
    ]);
}
?>
