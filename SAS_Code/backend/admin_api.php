<?php
// backend/admin_api.php
session_start();
require 'config.php';
$action = $_REQUEST['action'] ?? '';
if ($action !== 'export_csv') {
    header('Content-Type: application/json');
}
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    echo json_encode(["status" => "error", "message" => "Unauthorized access. Admin session required."]);
    exit;
}

try {
    if ($action === 'get_overview') {
        $stmt = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'student'");
        $total_students = (int)$stmt->fetchColumn();

        $stmt = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'teacher'");
        $total_teachers = (int)$stmt->fetchColumn();

        $stmt = $pdo->query("
            SELECT COUNT(*) FROM attendance_sessions
            WHERE is_active = 1 AND class_ends_at > NOW()
        ");
        $active_sessions = (int)$stmt->fetchColumn();

        $stmt = $pdo->query("SELECT COUNT(*) FROM attendance_sessions WHERE otp_code != ''");
        $total_sessions = (int)$stmt->fetchColumn();

        $stmt = $pdo->query("
            SELECT s.id, s.faculty, s.program, s.semester, s.section
            FROM attendance_sessions s
            WHERE s.otp_code != ''
              AND (s.is_active = 0 OR s.class_ends_at <= NOW())
        ");
        $sessions = $stmt->fetchAll();

        $total_possible = 0;
        $total_attended = 0;
        foreach ($sessions as $s) {
            $class_size = count_students_in_class(
                $pdo,
                $s['faculty'],
                $s['program'],
                $s['semester'],
                $s['section']
            );
            $total_possible += $class_size;

            $stmt_att = $pdo->prepare("
                SELECT COUNT(*) FROM attendance_records
                WHERE session_id = ? AND status IN ('present', 'late')
            ");
            $stmt_att->execute([$s['id']]);
            $total_attended += (int)$stmt_att->fetchColumn();
        }

        $avg_attendance = $total_possible > 0 ? round(($total_attended / $total_possible) * 100) : 100;

        echo json_encode([
            "status" => "success",
            "total_students" => $total_students,
            "total_teachers" => $total_teachers,
            "active_sessions" => $active_sessions,
            "total_sessions" => $total_sessions,
            "average_attendance" => $avg_attendance . "%"
        ]);
        exit;
    }

    if ($action === 'get_students') {
        $faculty = trim($_REQUEST['faculty'] ?? '');
        $program = trim($_REQUEST['program'] ?? '');
        $search = trim($_REQUEST['search'] ?? '');

        $query = "
            SELECT
                u.id,
                u.username,
                u.full_name,
                u.email,
                u.phone,
                u.dob,
                u.gender,
                u.faculty,
                u.program,
                u.semester,
                u.section,
                u.profile_photo,
                (
                    SELECT COUNT(*) FROM attendance_sessions s
                    WHERE s.faculty = u.faculty AND s.program = u.program
                      AND s.semester = u.semester AND s.section = u.section
                      AND s.otp_code != ''
                      AND (s.is_active = 0 OR s.class_ends_at <= NOW())
                ) AS classes_conducted,
                (
                    SELECT COUNT(*) FROM attendance_records r
                    JOIN attendance_sessions s ON r.session_id = s.id AND s.otp_code != ''
                    WHERE r.student_id = u.id AND r.status IN ('present', 'late')
                ) AS classes_attended
            FROM users u
            WHERE u.role = 'student'
        ";
        $params = [];

        if ($faculty !== '') {
            $query .= " AND u.faculty = ?";
            $params[] = $faculty;
        }
        if ($program !== '') {
            $query .= " AND u.program = ?";
            $params[] = $program;
        }
        if ($search !== '') {
            $query .= " AND (u.full_name LIKE ? OR u.username LIKE ?)";
            $params[] = '%' . $search . '%';
            $params[] = '%' . $search . '%';
        }

        $query .= " ORDER BY u.full_name ASC";

        $stmt = $pdo->prepare($query);
        $stmt->execute($params);
        $students = $stmt->fetchAll();

        foreach ($students as &$student) {
            $conducted = (int)$student['classes_conducted'];
            $attended = (int)$student['classes_attended'];
            $student['attendance_pct'] = $conducted > 0 ? round(($attended / $conducted) * 100, 1) : 100;
            if ($student['attendance_pct'] >= 85) {
                $student['status_label'] = 'Excellent';
                $student['status_tier'] = 'good';
            } elseif ($student['attendance_pct'] >= 75) {
                $student['status_label'] = 'Satisfactory';
                $student['status_tier'] = 'good';
            } elseif ($student['attendance_pct'] >= 60) {
                $student['status_label'] = 'Warning';
                $student['status_tier'] = 'warning';
            } else {
                $student['status_label'] = 'Critical';
                $student['status_tier'] = 'danger';
            }
            $student = enrich_user_profile($student);
            unset($student['profile_photo']);
        }
        unset($student);

        echo json_encode(["status" => "success", "data" => $students]);
        exit;
    }

    if ($action === 'get_teachers') {
        $search = trim($_REQUEST['search'] ?? '');
        $faculty = trim($_REQUEST['faculty'] ?? '');

        $query = "
            SELECT u.id, u.username, u.full_name, u.email, u.phone, u.dob, u.gender, u.faculty, u.profile_photo
            FROM users u
            WHERE u.role = 'teacher'
        ";
        $params = [];

        if ($faculty !== '') {
            $query .= " AND u.faculty = ?";
            $params[] = $faculty;
        }
        if ($search !== '') {
            $query .= " AND (u.full_name LIKE ? OR u.username LIKE ? OR u.email LIKE ?)";
            $params[] = '%' . $search . '%';
            $params[] = '%' . $search . '%';
            $params[] = '%' . $search . '%';
        }

        $query .= " ORDER BY u.full_name ASC";
        $stmt = $pdo->prepare($query);
        $stmt->execute($params);
        $teachers = $stmt->fetchAll();

        foreach ($teachers as &$teacher) {
            $teacher = enrich_user_profile($teacher);
            unset($teacher['profile_photo']);
        }
        unset($teacher);

        echo json_encode(["status" => "success", "data" => $teachers]);
        exit;
    }

    if ($action === 'get_user') {
        $userId = (int)($_REQUEST['id'] ?? 0);
        $role = trim($_REQUEST['role'] ?? '');

        if ($userId <= 0 || !in_array($role, ['student', 'teacher'], true)) {
            echo json_encode(["status" => "error", "message" => "Valid user id and role are required."]);
            exit;
        }

        $stmt = $pdo->prepare("
            SELECT id, role, full_name, email, username, phone, dob, gender, faculty, program, section, semester, profile_photo
            FROM users WHERE id = ? AND role = ?
        ");
        $stmt->execute([$userId, $role]);
        $user = $stmt->fetch();

        if (!$user) {
            echo json_encode(["status" => "error", "message" => "User not found."]);
            exit;
        }

        $user = enrich_user_profile($user);
        unset($user['profile_photo']);

        echo json_encode(["status" => "success", "data" => $user]);
        exit;
    }

    if ($action === 'create_user') {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(["status" => "error", "message" => "POST required."]);
            exit;
        }

        $role = $_POST['role'] ?? '';
        $fullname = trim($_POST['fullname'] ?? '');
        $username = trim($_POST['username'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $dob = $_POST['dob'] ?? '';
        $gender = $_POST['gender'] ?? '';
        $faculty = $_POST['faculty'] ?? '';
        $program = $_POST['program'] ?? null;
        $semester = $_POST['semester'] ?? null;
        $section = $_POST['section'] ?? null;
        $password = $_POST['password'] ?? '';

        if (!in_array($role, ['student', 'teacher'], true)) {
            echo json_encode(["status" => "error", "message" => "Role must be student or teacher."]);
            exit;
        }

        if ($fullname === '' || $username === '' || $email === '' || $password === '' || $phone === '' || $dob === '' || $gender === '' || $faculty === '') {
            echo json_encode(["status" => "error", "message" => "All required fields must be filled."]);
            exit;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            echo json_encode(["status" => "error", "message" => "Invalid email."]);
            exit;
        }

        if (strlen($password) < 6) {
            echo json_encode(["status" => "error", "message" => "Password must be at least 6 characters."]);
            exit;
        }

        if ($role === 'student') {
            if (empty($program) || empty($semester) || empty($section)) {
                echo json_encode(["status" => "error", "message" => "Students require program, semester, and section."]);
                exit;
            }
        } else {
            $program = null;
            $semester = null;
            $section = null;
        }

        $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
        $stmt->execute([$username, $email]);
        if ($stmt->fetch()) {
            echo json_encode(["status" => "error", "message" => "Username or email already exists."]);
            exit;
        }

        $hash = password_hash($password, PASSWORD_BCRYPT);
        $userId = 0;
        $pdo->beginTransaction();
        try {
            $insert = $pdo->prepare("
                INSERT INTO users (role, full_name, email, username, phone, dob, gender, password_hash, faculty, program, section, semester)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
            ");
            $insert->execute([$role, $fullname, $email, $username, $phone, $dob, $gender, $hash, $faculty, $program, $section, $semester]);
            $userId = (int)$pdo->lastInsertId();

            if (!empty($_FILES['profile_photo']) && ($_FILES['profile_photo']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
                $photoPath = save_profile_photo_upload($userId, $_FILES['profile_photo']);
                if ($photoPath === null) {
                    throw new RuntimeException('Photo upload failed. Use JPG/PNG/WebP under 2MB.');
                }
                $pdo->prepare("UPDATE users SET profile_photo = ? WHERE id = ?")->execute([$photoPath, $userId]);
            }

            $pdo->commit();
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            if (isset($userId) && $userId > 0) {
                delete_profile_photo_files($userId);
            }
            echo json_encode(["status" => "error", "message" => $e->getMessage()]);
            exit;
        }

        echo json_encode(["status" => "success", "message" => "User created successfully.", "user_id" => $userId]);
        exit;
    }

    if ($action === 'update_user') {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(["status" => "error", "message" => "POST required."]);
            exit;
        }

        $userId = (int)($_POST['user_id'] ?? 0);
        $role = $_POST['role'] ?? '';
        $fullname = trim($_POST['fullname'] ?? '');
        $username = trim($_POST['username'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $dob = $_POST['dob'] ?? '';
        $gender = $_POST['gender'] ?? '';
        $faculty = $_POST['faculty'] ?? '';
        $program = $_POST['program'] ?? null;
        $semester = $_POST['semester'] ?? null;
        $section = $_POST['section'] ?? null;
        $password = $_POST['password'] ?? '';

        if ($userId <= 0 || !in_array($role, ['student', 'teacher'], true)) {
            echo json_encode(["status" => "error", "message" => "Valid user id and role required."]);
            exit;
        }

        $stmt = $pdo->prepare("SELECT id FROM users WHERE id = ? AND role = ?");
        $stmt->execute([$userId, $role]);
        if (!$stmt->fetch()) {
            echo json_encode(["status" => "error", "message" => "User not found."]);
            exit;
        }

        if ($fullname === '' || $username === '' || $email === '' || $phone === '' || $dob === '' || $gender === '' || $faculty === '') {
            echo json_encode(["status" => "error", "message" => "All required fields must be filled."]);
            exit;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            echo json_encode(["status" => "error", "message" => "Invalid email."]);
            exit;
        }

        if ($role === 'student') {
            if (empty($program) || empty($semester) || empty($section)) {
                echo json_encode(["status" => "error", "message" => "Students require program, semester, and section."]);
                exit;
            }
        } else {
            $program = null;
            $semester = null;
            $section = null;
        }

        $stmt = $pdo->prepare("SELECT id FROM users WHERE (username = ? OR email = ?) AND id != ?");
        $stmt->execute([$username, $email, $userId]);
        if ($stmt->fetch()) {
            echo json_encode(["status" => "error", "message" => "Username or email already in use."]);
            exit;
        }

        if ($password !== '' && strlen($password) < 6) {
            echo json_encode(["status" => "error", "message" => "Password must be at least 6 characters."]);
            exit;
        }

        if ($password !== '') {
            $hash = password_hash($password, PASSWORD_BCRYPT);
            $pdo->prepare("
                UPDATE users SET full_name=?, email=?, username=?, phone=?, dob=?, gender=?, faculty=?, program=?, section=?, semester=?, password_hash=?
                WHERE id=? AND role=?
            ")->execute([$fullname, $email, $username, $phone, $dob, $gender, $faculty, $program, $section, $semester, $hash, $userId, $role]);
        } else {
            $pdo->prepare("
                UPDATE users SET full_name=?, email=?, username=?, phone=?, dob=?, gender=?, faculty=?, program=?, section=?, semester=?
                WHERE id=? AND role=?
            ")->execute([$fullname, $email, $username, $phone, $dob, $gender, $faculty, $program, $section, $semester, $userId, $role]);
        }

        if (!empty($_FILES['profile_photo']) && ($_FILES['profile_photo']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
            $photoPath = save_profile_photo_upload($userId, $_FILES['profile_photo']);
            if ($photoPath === null) {
                echo json_encode(["status" => "error", "message" => "Profile updated but photo upload failed."]);
                exit;
            }
            $pdo->prepare("UPDATE users SET profile_photo = ? WHERE id = ?")->execute([$photoPath, $userId]);
        }

        if (!empty($_POST['remove_photo']) && $_POST['remove_photo'] === '1') {
            delete_profile_photo_files($userId);
            $pdo->prepare("UPDATE users SET profile_photo = NULL WHERE id = ?")->execute([$userId]);
        }

        echo json_encode(["status" => "success", "message" => "User updated successfully."]);
        exit;
    }

    if ($action === 'delete_user') {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(["status" => "error", "message" => "POST required."]);
            exit;
        }

        $userId = (int)($_POST['user_id'] ?? 0);
        $role = $_POST['role'] ?? '';

        if ($userId <= 0 || !in_array($role, ['student', 'teacher'], true)) {
            echo json_encode(["status" => "error", "message" => "Valid user id and role required."]);
            exit;
        }

        $stmt = $pdo->prepare("SELECT id, role FROM users WHERE id = ?");
        $stmt->execute([$userId]);
        $target = $stmt->fetch();

        if (!$target || $target['role'] !== $role) {
            echo json_encode(["status" => "error", "message" => "User not found."]);
            exit;
        }

        if ($target['role'] === 'admin') {
            echo json_encode(["status" => "error", "message" => "Cannot delete admin accounts."]);
            exit;
        }

        delete_profile_photo_files($userId);
        $del = $pdo->prepare("DELETE FROM users WHERE id = ? AND role = ?");
        $del->execute([$userId, $role]);

        if ($del->rowCount() === 0) {
            echo json_encode(["status" => "error", "message" => "User could not be deleted. They may have already been removed."]);
            exit;
        }

        echo json_encode(["status" => "success", "message" => "User deleted successfully."]);
        exit;
    }

    if ($action === 'export_csv') {
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="attendance_report_' . date('Y-m-d') . '.csv"');

        $out = fopen('php://output', 'w');
        fputcsv($out, ['Student ID', 'Username', 'Full Name', 'Faculty', 'Program', 'Semester', 'Section', 'Classes Conducted', 'Classes Attended', 'Attendance %', 'Status']);

        $_REQUEST['action'] = 'get_students';
        ob_start();
        $faculty = trim($_REQUEST['faculty'] ?? '');
        $program = trim($_REQUEST['program'] ?? '');
        $search = trim($_REQUEST['search'] ?? '');

        $query = "
            SELECT u.id, u.username, u.full_name, u.faculty, u.program, u.semester, u.section,
                (SELECT COUNT(*) FROM attendance_sessions s
                 WHERE s.faculty = u.faculty AND s.program = u.program
                   AND s.semester = u.semester AND s.section = u.section
                   AND s.otp_code != '' AND (s.is_active = 0 OR s.class_ends_at <= NOW())) AS classes_conducted,
                (SELECT COUNT(*) FROM attendance_records r
                 JOIN attendance_sessions s ON r.session_id = s.id AND s.otp_code != ''
                 WHERE r.student_id = u.id AND r.status IN ('present', 'late')) AS classes_attended
            FROM users u WHERE u.role = 'student'
        ";
        $params = [];
        if ($faculty !== '') { $query .= " AND u.faculty = ?"; $params[] = $faculty; }
        if ($program !== '') { $query .= " AND u.program = ?"; $params[] = $program; }
        if ($search !== '') {
            $query .= " AND (u.full_name LIKE ? OR u.username LIKE ?)";
            $params[] = '%' . $search . '%';
            $params[] = '%' . $search . '%';
        }
        $query .= " ORDER BY u.full_name ASC";

        $stmt = $pdo->prepare($query);
        $stmt->execute($params);

        while ($row = $stmt->fetch()) {
            $conducted = (int)$row['classes_conducted'];
            $attended = (int)$row['classes_attended'];
            $pct = $conducted > 0 ? round(($attended / $conducted) * 100, 1) : 100;
            $status = $pct >= 75 ? 'OK' : ($pct >= 60 ? 'Warning' : 'Critical');
            fputcsv($out, [
                $row['id'],
                $row['username'],
                $row['full_name'],
                $row['faculty'],
                $row['program'],
                $row['semester'],
                $row['section'],
                $conducted,
                $attended,
                $pct . '%',
                $status
            ]);
        }
        fclose($out);
        exit;
    }

    echo json_encode(["status" => "error", "message" => "Invalid admin action specified."]);
} catch (\Exception $e) {
    error_log("Admin API error: " . $e->getMessage());
    echo json_encode(["status" => "error", "message" => "A server error occurred. Please try again."]);
}
