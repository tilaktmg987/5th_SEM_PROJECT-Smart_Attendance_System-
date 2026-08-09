<?php
// backend/teacher_api.php
session_start();
require 'config.php';
header('Content-Type: application/json');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Cache-Control: post-check=0, pre-check=0', false);
header('Pragma: no-cache');

// Check secure session authentication
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'teacher') {
    echo json_encode(["status" => "error", "message" => "Unauthorized access. Teacher session required."]);
    exit;
}

$teacher_id = $_SESSION['user_id'];
$action = $_REQUEST['action'] ?? '';

try {
    if ($action === 'start_session') {
        $subject = $_POST['subject'] ?? 'General Class';
        $faculty = $_POST['faculty'] ?? '';
        $program = $_POST['program'] ?? '';
        $semester = $_POST['semester'] ?? '';
        $section = $_POST['section'] ?? '';
        $class_time = $_POST['class_time'] ?? '10:00 AM - 11:30 AM';

        if (empty($faculty) || empty($program) || empty($semester) || empty($section)) {
            echo json_encode(["status" => "error", "message" => "Missing target classroom details (Faculty, Program, Semester, Section)."]);
            exit;
        }

        $class_ends_at = parse_class_ends_at($class_time);

        // Only replace an active session for the same classroom + subject (other sections stay running)
        $existing = find_teacher_active_session($pdo, $teacher_id, $faculty, $program, $semester, $section, $subject);
        if ($existing) {
            if (session_had_otp($existing)) {
                $stmt = $pdo->prepare("
                    UPDATE attendance_sessions SET is_active = 0
                    WHERE id = ? AND teacher_id = ?
                ");
                $stmt->execute([$existing['id'], $teacher_id]);
            } else {
                delete_session_without_otp($pdo, (int)$existing['id'], $teacher_id);
            }
        }

        $stmt = $pdo->prepare("
            INSERT INTO attendance_sessions (teacher_id, subject_name, faculty, program, semester, section, otp_code, expires_at, is_active, class_time, class_ends_at)
            VALUES (?, ?, ?, ?, ?, ?, '', DATE_ADD(NOW(), INTERVAL 1 SECOND), 1, ?, ?)
        ");
        $stmt->execute([$teacher_id, $subject, $faculty, $program, $semester, $section, $class_time, $class_ends_at]);
        $new_session_id = (int)$pdo->lastInsertId();

        echo json_encode([
            "status" => "success",
            "message" => "Class session started for Section {$section}.",
            "session_id" => $new_session_id
        ]);
        exit;
    }

    if ($action === 'generate_otp') {
        $subject = $_POST['subject'] ?? 'General Class';
        $duration = (int)($_POST['duration'] ?? 300); // Duration in seconds
        $faculty = $_POST['faculty'] ?? '';
        $program = $_POST['program'] ?? '';
        $semester = $_POST['semester'] ?? '';
        $section = $_POST['section'] ?? '';
        $class_time = $_POST['class_time'] ?? '10:00 AM - 11:30 AM';

        if (empty($faculty) || empty($program) || empty($semester) || empty($section)) {
            echo json_encode(["status" => "error", "message" => "Missing target classroom details (Faculty, Program, Semester, Section)."]);
            exit;
        }
        
        $class_ends_at = parse_class_ends_at($class_time);
        
        // Generate secure 6-digit OTP
        $otp = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        
        $session_id = (int)($_POST['session_id'] ?? 0);
        $target = null;

        if ($session_id > 0) {
            $stmt = $pdo->prepare("
                SELECT id FROM attendance_sessions
                WHERE id = ? AND teacher_id = ? AND is_active = 1 AND class_ends_at > NOW()
            ");
            $stmt->execute([$session_id, $teacher_id]);
            $target = $stmt->fetch();
        } else {
            $target = find_teacher_active_session($pdo, $teacher_id, $faculty, $program, $semester, $section, $subject);
        }

        if ($session_id > 0 && !$target) {
            echo json_encode(["status" => "error", "message" => "Session not found or already ended."]);
            exit;
        }

        if ($target) {
            $sid = (int)$target['id'];
            $stmt = $pdo->prepare("
                UPDATE attendance_sessions 
                SET otp_code = ?, expires_at = DATE_ADD(NOW(), INTERVAL ? SECOND), subject_name = ?, faculty = ?, program = ?, semester = ?, section = ?, class_time = ?, class_ends_at = ?
                WHERE id = ? AND teacher_id = ?
            ");
            $stmt->execute([$otp, $duration, $subject, $faculty, $program, $semester, $section, $class_time, $class_ends_at, $sid, $teacher_id]);
            $session_id = $sid;
        } else {
            $stmt = $pdo->prepare("
                INSERT INTO attendance_sessions (teacher_id, subject_name, faculty, program, semester, section, otp_code, expires_at, is_active, class_time, class_ends_at)
                VALUES (?, ?, ?, ?, ?, ?, ?, DATE_ADD(NOW(), INTERVAL ? SECOND), 1, ?, ?)
            ");
            $stmt->execute([$teacher_id, $subject, $faculty, $program, $semester, $section, $otp, $duration, $class_time, $class_ends_at]);
            $session_id = (int)$pdo->lastInsertId();
        }
        
        echo json_encode(["status" => "success", "otp" => $otp, "duration" => $duration, "session_id" => $session_id]);
        exit;
    }

    if ($action === 'get_active_sessions' || $action === 'get_active_session') {
        purge_abandoned_sessions_without_otp($pdo, $teacher_id);
        $stmt = $pdo->prepare("
            SELECT id, subject_name, faculty, program, semester, section, otp_code, expires_at, class_time, class_ends_at,
                   (UNIX_TIMESTAMP(expires_at) - UNIX_TIMESTAMP(NOW())) as remaining_seconds,
                   (UNIX_TIMESTAMP(class_ends_at) - UNIX_TIMESTAMP(NOW())) as class_remaining_seconds,
                   (otp_code != '') as otp_generated
            FROM attendance_sessions 
            WHERE teacher_id = ? AND is_active = 1 AND class_ends_at > NOW()
            ORDER BY section ASC, subject_name ASC
        ");
        $stmt->execute([$teacher_id]);
        $sessions = $stmt->fetchAll();

        foreach ($sessions as &$s) {
            $s['remaining_seconds'] = max(0, (int)$s['remaining_seconds']);
            $s['class_remaining_seconds'] = max(0, (int)$s['class_remaining_seconds']);
            $s['student_count'] = count_students_in_class($pdo, $s['faculty'], $s['program'], $s['semester'], $s['section']);
        }
        unset($s);

        echo json_encode([
            "status" => "success",
            "active" => count($sessions) > 0,
            "sessions" => $sessions,
            "session" => count($sessions) > 0 ? $sessions[0] : null,
            "count" => count($sessions)
        ]);
        exit;
    }

    if ($action === 'get_live_attendance') {
        $session_id = (int)($_REQUEST['session_id'] ?? 0);

        if ($session_id > 0) {
            $stmt = $pdo->prepare("
                SELECT id, subject_name, faculty, program, semester, section, otp_code
                FROM attendance_sessions
                WHERE id = ? AND teacher_id = ? AND is_active = 1 AND class_ends_at > NOW()
            ");
            $stmt->execute([$session_id, $teacher_id]);
        } else {
            $stmt = $pdo->prepare("
                SELECT id, subject_name, faculty, program, semester, section, otp_code
                FROM attendance_sessions
                WHERE teacher_id = ? AND is_active = 1 AND class_ends_at > NOW()
                ORDER BY created_at DESC
                LIMIT 1
            ");
            $stmt->execute([$teacher_id]);
        }
        $session = $stmt->fetch();

        if (!$session) {
            echo json_encode([
                "status" => "success",
                "has_session" => false,
                "total_students" => 0,
                "present_count" => 0,
                "late_count" => 0,
                "pending_count" => 0,
                "data" => []
            ]);
            exit;
        }

        $stmt = $pdo->prepare("
            SELECT
                u.id as student_id,
                u.full_name,
                u.profile_photo,
                r.status,
                r.marked_at,
                CASE
                    WHEN r.status IN ('present', 'late') THEN r.status
                    WHEN ? = '' THEN 'waiting'
                    ELSE 'pending'
                END as live_status
            FROM users u
            LEFT JOIN attendance_records r ON r.student_id = u.id AND r.session_id = ?
            WHERE u.role = 'student'
              AND u.faculty = ? AND u.program = ? AND u.semester = ? AND u.section = ?
            ORDER BY u.full_name ASC
        ");
        $stmt->execute([
            $session['otp_code'],
            $session['id'],
            $session['faculty'],
            $session['program'],
            $session['semester'],
            $session['section']
        ]);
        $roster = $stmt->fetchAll();

        $present_count = 0;
        $late_count = 0;
        $pending_count = 0;
        foreach ($roster as &$row) {
            $live = $row['live_status'] ?? '';
            if ($row['status'] === 'present') {
                $present_count++;
            } elseif ($row['status'] === 'late') {
                $late_count++;
            } elseif ($live !== 'waiting') {
                $pending_count++;
            }
            $row = with_marked_time_display($row);
            $row['profile_photo_url'] = profile_photo_url($row['profile_photo'] ?? null, (int)$row['student_id']);
        }
        unset($row);

        echo json_encode([
            "status" => "success",
            "has_session" => true,
            "session_id" => (int)$session['id'],
            "session" => [
                "id" => (int)$session['id'],
                "subject_name" => $session['subject_name'],
                "section" => $session['section'],
                "otp_generated" => $session['otp_code'] !== ''
            ],
            "total_students" => count($roster),
            "present_count" => $present_count,
            "late_count" => $late_count,
            "pending_count" => $pending_count,
            "data" => $roster
        ]);
        exit;
    }

    if ($action === 'get_classes') {
        $stmt = $pdo->prepare("
            SELECT subject_name, faculty, program, semester, section,
                   COUNT(*) as sessions_held,
                   MAX(created_at) as last_session_at
            FROM attendance_sessions
            WHERE teacher_id = ? AND otp_code != ''
            GROUP BY subject_name, faculty, program, semester, section
            ORDER BY last_session_at DESC
        ");
        $stmt->execute([$teacher_id]);
        $classes = $stmt->fetchAll();

        foreach ($classes as &$class) {
            $class['student_count'] = count_students_in_class(
                $pdo,
                $class['faculty'],
                $class['program'],
                $class['semester'],
                $class['section']
            );
            $class['classroom_label'] = classroom_label($class);
        }
        unset($class);

        echo json_encode(["status" => "success", "data" => $classes]);
        exit;
    }

    if ($action === 'get_overview') {
        $classroom = resolve_teacher_classroom($pdo, $teacher_id, $_REQUEST);

        $total_students = 0;
        $classroom_label = '';
        $section_sessions = 0;
        $section_attendance_pct = null;

        if ($classroom) {
            $total_students = count_students_in_class(
                $pdo,
                $classroom['faculty'],
                $classroom['program'],
                $classroom['semester'],
                $classroom['section']
            );
            $classroom_label = classroom_label($classroom);

            $stmt = $pdo->prepare("
                SELECT COUNT(*) FROM attendance_sessions
                WHERE teacher_id = ?
                  AND faculty = ? AND program = ? AND semester = ? AND section = ?
                  AND otp_code != ''
            ");
            $stmt->execute([
                $teacher_id,
                $classroom['faculty'],
                $classroom['program'],
                $classroom['semester'],
                $classroom['section']
            ]);
            $section_sessions = (int)$stmt->fetchColumn();

            $stmt = $pdo->prepare("
                SELECT id FROM attendance_sessions
                WHERE teacher_id = ?
                  AND faculty = ? AND program = ? AND semester = ? AND section = ?
                  AND otp_code != ''
                  AND (is_active = 0 OR class_ends_at <= NOW())
            ");
            $stmt->execute([
                $teacher_id,
                $classroom['faculty'],
                $classroom['program'],
                $classroom['semester'],
                $classroom['section']
            ]);
            $sessions = $stmt->fetchAll();

            $total_possible = 0;
            $total_attended = 0;
            foreach ($sessions as $s) {
                $class_size = count_students_in_class(
                    $pdo,
                    $classroom['faculty'],
                    $classroom['program'],
                    $classroom['semester'],
                    $classroom['section']
                );
                $total_possible += $class_size;

                $stmt_att = $pdo->prepare("
                    SELECT COUNT(*) FROM attendance_records
                    WHERE session_id = ? AND status IN ('present', 'late')
                ");
                $stmt_att->execute([$s['id']]);
                $total_attended += (int)$stmt_att->fetchColumn();
            }

            $section_attendance_pct = $total_possible > 0
                ? round(($total_attended / $total_possible) * 100)
                : 100;
        }

        $stmt = $pdo->prepare("
            SELECT COUNT(*) FROM attendance_sessions
            WHERE teacher_id = ? AND is_active = 1 AND class_ends_at > NOW()
        ");
        $stmt->execute([$teacher_id]);
        $active_count = (int)$stmt->fetchColumn();
        $is_active = $active_count > 0
            ? ($active_count === 1 ? "Active" : "{$active_count} Active")
            : "Inactive";

        echo json_encode([
            "status" => "success",
            "total_students" => $total_students,
            "total_sessions" => $section_sessions,
            "active_session_count" => $active_count,
            "session_status" => $is_active,
            "average_attendance" => $section_attendance_pct !== null ? $section_attendance_pct . "%" : "—",
            "classroom_label" => $classroom_label,
            "classroom" => $classroom
        ]);
        exit;
    }

    if ($action === 'get_records') {
        $query = "
            SELECT 
                s.id as session_id,
                s.subject_name,
                s.created_at as session_date,
                u.id as student_id,
                u.full_name as student_name,
                u.profile_photo,
                u.faculty,
                u.program,
                u.semester,
                s.section,
                CASE 
                    WHEN r.status IS NOT NULL THEN r.status
                    WHEN s.is_active = 1 AND s.class_ends_at > NOW() THEN 'pending'
                    WHEN s.otp_code = '' OR s.otp_code IS NULL THEN 'pending'
                    ELSE 'absent'
                END as status,
                r.marked_at
            FROM attendance_sessions s
            JOIN users u ON u.role = 'student' 
                AND u.faculty = s.faculty 
                AND u.program = s.program 
                AND u.semester = s.semester
                AND u.section = s.section
            LEFT JOIN attendance_records r ON r.session_id = s.id AND r.student_id = u.id
            WHERE s.teacher_id = :teacher_id
              AND s.otp_code != ''
        ";
        
        $params = [':teacher_id' => $teacher_id];
        
        $filter_date = $_REQUEST['date'] ?? 'all';
        if ($filter_date === 'today') {
            $query .= " AND DATE(s.created_at) = CURDATE()";
        }
        
        $filter_subject = $_REQUEST['subject'] ?? 'all';
        if ($filter_subject !== 'all' && !empty($filter_subject)) {
            $query .= " AND s.subject_name = :subject";
            $params[':subject'] = $filter_subject;
        }
        
        $search_student = $_REQUEST['student_name'] ?? '';
        if (!empty($search_student)) {
            $query .= " AND u.full_name LIKE :student_name";
            $params[':student_name'] = '%' . $search_student . '%';
        }

        $filter_section = $_REQUEST['section'] ?? 'all';
        if ($filter_section !== 'all' && $filter_section !== '') {
            $query .= " AND s.section = :section";
            $params[':section'] = $filter_section;
        }
        
        $query .= " ORDER BY s.created_at DESC, u.full_name ASC";
        
        $stmt = $pdo->prepare($query);
        $stmt->execute($params);
        $records = $stmt->fetchAll();

        foreach ($records as &$rec) {
            $rec = with_marked_time_display($rec);
            $rec['profile_photo_url'] = profile_photo_url($rec['profile_photo'] ?? null, (int)$rec['student_id']);
        }
        unset($rec);
        
        echo json_encode(["status" => "success", "data" => $records]);
        exit;
    }

    if ($action === 'update_record') {
        $session_id = $_POST['session_id'] ?? '';
        $student_id = $_POST['student_id'] ?? '';
        $status = $_POST['status'] ?? ''; // present, late, absent

        if (empty($session_id) || empty($student_id) || empty($status)) {
            echo json_encode(["status" => "error", "message" => "Missing required fields for update."]);
            exit;
        }

        $stmt = $pdo->prepare("
            SELECT id FROM attendance_sessions
            WHERE id = ? AND teacher_id = ? AND otp_code != ''
        ");
        $stmt->execute([$session_id, $teacher_id]);
        if (!$stmt->fetch()) {
            echo json_encode(["status" => "error", "message" => "Session not found or attendance was not opened for this class."]);
            exit;
        }

        if ($status === 'absent') {
            // Delete record since absence is inferred
            $stmt = $pdo->prepare("DELETE FROM attendance_records WHERE session_id = ? AND student_id = ?");
            $stmt->execute([$session_id, $student_id]);
        } else {
            // Insert or update record
            $stmt = $pdo->prepare("
                INSERT INTO attendance_records (session_id, student_id, status, marked_at)
                VALUES (?, ?, ?, NOW())
                ON DUPLICATE KEY UPDATE
                    status = VALUES(status),
                    marked_at = IF(
                        VALUES(status) IN ('present', 'late')
                        AND (marked_at IS NULL OR status NOT IN ('present', 'late')),
                        NOW(),
                        marked_at
                    )
            ");
            $stmt->execute([$session_id, $student_id, $status]);
        }

        echo json_encode(["status" => "success", "message" => "Attendance record updated successfully."]);
        exit;
    }

    if ($action === 'end_session') {
        $session_id = (int)($_POST['session_id'] ?? 0);

        if ($session_id > 0) {
            $check = $pdo->prepare("
                SELECT otp_code FROM attendance_sessions
                WHERE id = ? AND teacher_id = ?
            ");
            $check->execute([$session_id, $teacher_id]);
            $row = $check->fetch();
            if (!$row) {
                echo json_encode(["status" => "error", "message" => "Session not found or already ended."]);
                exit;
            }
            $hadOtp = session_had_otp($row);
            if (!end_teacher_session($pdo, $session_id, $teacher_id)) {
                echo json_encode(["status" => "error", "message" => "Session not found or already ended."]);
                exit;
            }
            $msg = $hadOtp
                ? "Session ended successfully."
                : "Session closed. No attendance was recorded for this class.";
            echo json_encode(["status" => "success", "message" => $msg, "removed" => !$hadOtp]);
        } else {
            end_all_teacher_sessions($pdo, $teacher_id);
            echo json_encode(["status" => "success", "message" => "All active sessions ended."]);
        }
        exit;
    }

    echo json_encode(["status" => "error", "message" => "Invalid action specified."]);
} catch (\Exception $e) {
    error_log("Teacher API error: " . $e->getMessage());
    echo json_encode(["status" => "error", "message" => "A server error occurred. Please try again."]);
}
?>
