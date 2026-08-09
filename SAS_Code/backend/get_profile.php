<?php
// backend/get_profile.php
session_start();
require 'config.php';
header('Content-Type: application/json');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Cache-Control: post-check=0, pre-check=0', false);
header('Pragma: no-cache');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(["status" => "error", "message" => "Not authenticated."]);
    exit;
}

try {
    $stmt = $pdo->prepare("SELECT id, role, full_name, email, username, phone, dob, gender, faculty, program, section, semester, profile_photo FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $user = $stmt->fetch();

    if ($user) {
        $user = enrich_user_profile($user);
        unset($user['profile_photo']);
        echo json_encode([
            "status" => "success",
            "profile" => $user
        ]);
    } else {
        destroy_auth_session();
        echo json_encode(["status" => "error", "message" => "User profile not found."]);
    }
} catch (\PDOException $e) {
    error_log("Profile Fetch Database Error: " . $e->getMessage());
    echo json_encode([
        "status" => "error",
        "message" => "A database error occurred while fetching profile."
    ]);
}
?>
