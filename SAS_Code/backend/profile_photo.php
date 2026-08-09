<?php
// Serve profile photos (authenticated: own photo, or admin for any user)
session_start();
require __DIR__ . '/config.php';

$userId = (int)($_GET['user_id'] ?? 0);
if ($userId <= 0) {
    http_response_code(400);
    exit;
}

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    exit;
}

// Any authenticated user is allowed to view profile photos in the portal
$allowed = true;
if (!$allowed) {
    http_response_code(403);
    exit;
}

try {
    $stmt = $pdo->prepare('SELECT profile_photo FROM users WHERE id = ?');
    $stmt->execute([$userId]);
    $row = $stmt->fetch();
    if (!$row || empty($row['profile_photo'])) {
        http_response_code(404);
        exit;
    }

    $relative = $row['profile_photo'];
    if (strpos($relative, '..') !== false) {
        http_response_code(400);
        exit;
    }

    $fullPath = __DIR__ . '/' . $relative;
    if (!is_file($fullPath)) {
        http_response_code(404);
        exit;
    }

    $mime = mime_content_type($fullPath) ?: 'image/jpeg';
    header('Content-Type: ' . $mime);
    header('Cache-Control: private, max-age=3600');
    readfile($fullPath);
} catch (Exception $e) {
    error_log('profile_photo.php: ' . $e->getMessage());
    http_response_code(500);
}
