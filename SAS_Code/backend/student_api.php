<?php
// backend/student_api.php
session_start();
require 'config.php';
header('Content-Type: application/json');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Cache-Control: post-check=0, pre-check=0', false);
header('Pragma: no-cache');

// Check secure student session
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    echo json_encode(["status" => "error", "message" => "Unauthorized access. Student session required."]);
    exit;
}

$student_id = $_SESSION['user_id'];
$action = $_REQUEST['action'] ?? '';

/**
 * Build API payload for one active session including this student's mark status.
 */
function build_active_session_payload(PDO $pdo, array $row, int $student_id): array
{
    $row['remaining_seconds'] = max(0, (int)$row['remaining_seconds']);
    $row['class_remaining_seconds'] = max(0, (int)$row['class_remaining_seconds']);

    $already_marked = false;
    $marked_status = null;
    $marked_time = null;

    $stmt_check = $pdo->prepare("SELECT status, marked_at FROM attendance_records WHERE session_id = ? AND student_id = ?");
    $stmt_check->execute([$row['id'], $student_id]);
    $marked_rec = $stmt_check->fetch();
    if ($marked_rec) {
        $already_marked = true;
        $marked_status = $marked_rec['status'];
        $marked_time = format_marked_time_display($marked_rec['marked_at']);
    }

    return [
        'id' => (int)$row['id'],
        'teacher_id' => (int)$row['teacher_id'],
        'subject_name' => $row['subject_name'],
        'section' => $row['section'],
        'teacher_name' => $row['teacher_name'],
        'otp_generated' => (int)$row['otp_generated'],
        'session_started' => true,
        'remaining_seconds' => $row['remaining_seconds'],
        'class_remaining_seconds' => $row['class_remaining_seconds'],
        'class_time' => $row['class_time'] ?? '',
        'already_marked' => $already_marked,
        'marked_status' => $marked_status,
        'marked_time' => $marked_time,
        'teacher_profile_photo_url' => profile_photo_url($row['teacher_profile_photo'] ?? null, (int)$row['teacher_id']),
    ];
}

try {
    if ($action === 'get_student_dashboard') {
        // Fetch student profile class targeting details
        $stmt = $pdo->prepare("SELECT faculty, program, semester, section, full_name FROM users WHERE id = ?");
        $stmt->execute([$student_id]);
        $student = $stmt->fetch();
        if (!$student) {
            echo json_encode(["status" => "error", "message" => "Student profile details not found in DB."]);
            exit;
        }

        $faculty = $student['faculty'];
        $program = $student['program'];
        $semester = $student['semester'];
        $section = $student['section'];

        // 1. Total scheduled classes — only sessions where OTP was issued or student already marked
        $stmt = $pdo->prepare("
            SELECT COUNT(*) FROM attendance_sessions s
            WHERE s.faculty = ? AND s.program = ? AND s.semester = ? 
              AND s.section = ?
              AND s.created_at <= NOW()
              AND (
                EXISTS (
                    SELECT 1 FROM attendance_records r 
                    WHERE r.session_id = s.id AND r.student_id = ?
                )
                OR (
                    s.otp_code != ''
                    AND (s.is_active = 0 OR s.class_ends_at <= NOW())
                )
              )
        ");
        $stmt->execute([$faculty, $program, $semester, $section, $student_id]);
        $total_scheduled = (int)$stmt->fetchColumn();

        // 2. Total present/late classes recorded
        $stmt = $pdo->prepare("
            SELECT COUNT(*) FROM attendance_records r
            JOIN attendance_sessions s ON r.session_id = s.id
            WHERE r.student_id = ? AND r.status IN ('present', 'late')
              AND s.faculty = ? AND s.program = ? AND s.semester = ?
              AND s.section = ?
        ");
        $stmt->execute([$student_id, $faculty, $program, $semester, $section]);
        $present_count = (int)$stmt->fetchColumn();

        // 3. Global Attendance Percentage
        $overall_percentage = $total_scheduled > 0 ? round(($present_count / $total_scheduled) * 100) : 100;

        // 4. Subject-wise progress stats (only OTP-issued or checked-in sessions)
        $stmt = $pdo->prepare("
            SELECT 
                s.subject_name,
                COUNT(s.id) as total_sessions,
                SUM(CASE WHEN r.status IN ('present', 'late') THEN 1 ELSE 0 END) as present_sessions
            FROM attendance_sessions s
            LEFT JOIN attendance_records r ON r.session_id = s.id AND r.student_id = ?
            WHERE s.faculty = ? AND s.program = ? AND s.semester = ? 
              AND s.section = ?
              AND s.created_at <= NOW()
              AND (
                r.status IS NOT NULL
                OR (
                    s.otp_code != ''
                    AND (s.is_active = 0 OR s.class_ends_at <= NOW())
                )
              )
            GROUP BY s.subject_name
        ");
        $stmt->execute([$student_id, $faculty, $program, $semester, $section]);
        $subject_stats = $stmt->fetchAll();

        // Map subject stats to include percentage
        foreach ($subject_stats as &$sub) {
            $sub['total_sessions'] = (int)$sub['total_sessions'];
            $sub['present_sessions'] = (int)$sub['present_sessions'];
            $sub['percentage'] = $sub['total_sessions'] > 0 ? round(($sub['present_sessions'] / $sub['total_sessions']) * 100) : 100;
        }

        // 5. All active sessions for this classroom (one per teacher/subject — independent)
        $stmt = $pdo->prepare("
            SELECT s.id, s.teacher_id, s.subject_name, s.section, s.expires_at, u.full_name as teacher_name,
                   s.class_time, s.class_ends_at, u.profile_photo as teacher_profile_photo,
                   (s.otp_code != '') as otp_generated,
                   (UNIX_TIMESTAMP(s.expires_at) - UNIX_TIMESTAMP(NOW())) as remaining_seconds,
                   (UNIX_TIMESTAMP(s.class_ends_at) - UNIX_TIMESTAMP(NOW())) as class_remaining_seconds
            FROM attendance_sessions s
            JOIN users u ON s.teacher_id = u.id
            WHERE s.faculty = ? AND s.program = ? AND s.semester = ? 
              AND s.section = ?
              AND s.is_active = 1 AND s.class_ends_at > NOW()
            ORDER BY s.subject_name ASC, s.created_at ASC
        ");
        $stmt->execute([$faculty, $program, $semester, $section]);
        $active_rows = $stmt->fetchAll();

        $active_sessions = [];
        foreach ($active_rows as $row) {
            $active_sessions[] = build_active_session_payload($pdo, $row, $student_id);
        }

        // 6. Recent logs — never infer absent until OTP was issued and class concluded
        $stmt = $pdo->prepare("
            SELECT 
                s.subject_name,
                r.marked_at,
                DATE(s.created_at) as session_date,
                DATE_FORMAT(s.created_at, '%b %d, %Y') as date_formatted,
                CASE
                    WHEN r.status IS NOT NULL THEN r.status
                    WHEN s.otp_code != '' AND (s.is_active = 0 OR s.class_ends_at <= NOW()) THEN 'absent'
                    ELSE 'pending'
                END as status
            FROM attendance_sessions s
            LEFT JOIN attendance_records r ON r.session_id = s.id AND r.student_id = ?
            WHERE s.faculty = ? AND s.program = ? AND s.semester = ?
              AND s.section = ?
              AND s.created_at <= NOW()
              AND (
                r.status IS NOT NULL
                OR (
                    s.otp_code != ''
                    AND (s.is_active = 0 OR s.class_ends_at <= NOW())
                )
              )
            ORDER BY s.created_at DESC
            LIMIT 200
        ");
        $stmt->execute([$student_id, $faculty, $program, $semester, $section]);
        $recent_logs = $stmt->fetchAll();
        foreach ($recent_logs as &$log) {
            $log = with_marked_time_display($log);
        }
        unset($log);

        echo json_encode([
            "status" => "success",
            "total_scheduled" => $total_scheduled,
            "present_count" => $present_count,
            "overall_percentage" => $overall_percentage,
            "subject_stats" => $subject_stats,
            "active_sessions" => $active_sessions,
            "active_session_count" => count($active_sessions),
            // Legacy single-session field (first active) for older clients
            "active_session" => count($active_sessions) > 0 ? $active_sessions[0] : null,
            "recent_logs" => $recent_logs
        ]);
        exit;
    }

    if ($action === 'verify_otp') {
        $otp = $_POST['otp'] ?? '';
        $session_id = (int)($_POST['session_id'] ?? 0);
        
        if (strlen($otp) !== 6 || !is_numeric($otp)) {
            echo json_encode(["status" => "error", "message" => "Invalid OTP format. Must be 6 digits."]);
            exit;
        }

        if ($session_id <= 0) {
            echo json_encode(["status" => "error", "message" => "Session ID is required. Please mark attendance from the correct class card."]);
            exit;
        }

        // Fetch student classroom targets
        $stmt = $pdo->prepare("SELECT faculty, program, semester, section FROM users WHERE id = ?");
        $stmt->execute([$student_id]);
        $student = $stmt->fetch();
        if (!$student) {
            echo json_encode(["status" => "error", "message" => "Student profile details not found in DB."]);
            exit;
        }
        $faculty = $student['faculty'];
        $program = $student['program'];
        $semester = $student['semester'];
        $section = $student['section'];
        
        // OTP must match this specific active session (isolated per teacher/subject)
        $stmt = $pdo->prepare("
            SELECT id, subject_name, teacher_id FROM attendance_sessions 
            WHERE id = ? AND otp_code = ? AND faculty = ? AND program = ? AND semester = ?
              AND section = ?
              AND is_active = 1 AND class_ends_at > NOW() AND expires_at > NOW()
        ");
        $stmt->execute([$session_id, $otp, $faculty, $program, $semester, $section]);
        $session = $stmt->fetch();
        
        if ($session) {
            try {
                // Record attendance as present
                $insert = $pdo->prepare("
                    INSERT INTO attendance_records (session_id, student_id, status, marked_at)
                    VALUES (?, ?, 'present', NOW())
                ");
                $insert->execute([$session['id'], $student_id]);

                $stmt_time = $pdo->prepare("SELECT marked_at FROM attendance_records WHERE session_id = ? AND student_id = ?");
                $stmt_time->execute([$session['id'], $student_id]);
                $marked_at = $stmt_time->fetchColumn();
                
                echo json_encode([
                    "status" => "success",
                    "session_id" => (int)$session['id'],
                    "marked_time" => format_marked_time_display($marked_at),
                    "message" => "Attendance successfully recorded for " . $session['subject_name']
                ]);
            } catch (\PDOException $e) {
                // Handle duplicate marking constraint
                if ($e->getCode() == 23000) {
                    echo json_encode(["status" => "error", "message" => "You have already recorded your attendance for this session!"]);
                } else {
                    echo json_encode(["status" => "error", "message" => "Database error occurred while recording attendance."]);
                }
            }
        } else {
            echo json_encode(["status" => "error", "message" => "Invalid OTP for this class, or the attendance window has closed."]);
        }
        exit;
    }

    echo json_encode(["status" => "error", "message" => "Invalid student action specified."]);
} catch (\Exception $e) {
    error_log("Student API error: " . $e->getMessage());
    echo json_encode(["status" => "error", "message" => "Server error: " . $e->getMessage()]);
}
?>
