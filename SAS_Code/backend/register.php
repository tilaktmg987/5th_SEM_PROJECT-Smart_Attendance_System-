<?php
// backend/register.php
session_start();
require 'config.php';
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(["status" => "error", "message" => "Only POST requests are allowed."]);
    exit;
}

$role = $_POST['role'] ?? '';
$fullname = $_POST['fullname'] ?? '';
$username = $_POST['username'] ?? '';
$email = $_POST['email'] ?? '';
$phone = $_POST['phone'] ?? '';
$dob = $_POST['dob'] ?? '';
$gender = $_POST['gender'] ?? '';
$faculty = $_POST['faculty'] ?? '';
$program = $_POST['program'] ?? null;
$semester = $_POST['semester'] ?? null;
$section = $_POST['section'] ?? null;
$password = $_POST['password'] ?? '';
$emailVerifyCode = trim($_POST['email_verify_code'] ?? '');

if (empty($role) || empty($fullname) || empty($username) || empty($email) || empty($password) || empty($phone) || empty($dob) || empty($gender) || empty($faculty)) {
    echo json_encode(["status" => "error", "message" => "All basic fields (Role, Full Name, Username, Email, Password, Phone, DOB, Gender, Faculty) are required."]);
    exit;
}

if (!in_array($role, ['student', 'teacher'])) {
    echo json_encode(["status" => "error", "message" => "Invalid role selected."]);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(["status" => "error", "message" => "Invalid email address format."]);
    exit;
}

if (strlen($password) < 6) {
    echo json_encode(["status" => "error", "message" => "Password must be at least 6 characters long."]);
    exit;
}

$storedVerify = $_SESSION['email_verify'][$email] ?? null;
if (
    !$storedVerify
    || ($storedVerify['expires'] ?? 0) < time()
    || !hash_equals((string)($storedVerify['code'] ?? ''), $emailVerifyCode)
) {
    echo json_encode(["status" => "error", "message" => "Please verify your email first and enter the correct 6-digit code."]);
    exit;
}

if ($role === 'student') {
    if (empty($program) || empty($semester) || empty($section)) {
        echo json_encode(["status" => "error", "message" => "Students must specify Program, Semester, and Section."]);
        exit;
    }
} else {
    $program = null;
    $semester = null;
    $section = null;
}

try {
    $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
    $stmt->execute([$username]);
    if ($stmt->fetch()) {
        echo json_encode(["status" => "error", "message" => "Username is already taken."]);
        exit;
    }

    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$email]);
    if ($stmt->fetch()) {
        echo json_encode(["status" => "error", "message" => "Email address is already registered."]);
        exit;
    }

    $password_hash = password_hash($password, PASSWORD_BCRYPT);
    $userId = 0;
    $photoPath = null;

    $pdo->beginTransaction();
    try {
        $insert = $pdo->prepare("
            INSERT INTO users (role, full_name, email, username, phone, dob, gender, password_hash, faculty, program, section, semester)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        $insert->execute([
            $role,
            $fullname,
            $email,
            $username,
            $phone,
            $dob,
            $gender,
            $password_hash,
            $faculty,
            $program,
            $section,
            $semester
        ]);
        $userId = (int)$pdo->lastInsertId();

        if (!empty($_FILES['profile_photo']) && ($_FILES['profile_photo']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
            $photoPath = save_profile_photo_upload($userId, $_FILES['profile_photo']);
            if ($photoPath === null) {
                throw new RuntimeException('Profile photo is invalid. Use JPG, PNG, or WebP under 2MB.');
            }
            $pdo->prepare("UPDATE users SET profile_photo = ? WHERE id = ?")->execute([$photoPath, $userId]);
        }

        $pdo->commit();
        unset($_SESSION['email_verify'][$email]);
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        if ($userId > 0) {
            delete_profile_photo_files($userId);
        }
        echo json_encode(["status" => "error", "message" => $e->getMessage()]);
        exit;
    }

    echo json_encode([
        "status" => "success",
        "message" => "Registration successful! You can now log in.",
        "user_id" => $userId,
        "has_photo" => $photoPath !== null
    ]);
} catch (\PDOException $e) {
    error_log("Registration Database Error: " . $e->getMessage());
    echo json_encode([
        "status" => "error",
        "message" => "A database error occurred during registration. Please try again."
    ]);
}
?>
