<?php
// backend/helpers.php — shared attendance session utilities

/** Clear PHP session and auth cookie (logout / invalid session). */
function destroy_auth_session(): void
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params['path'],
            $params['domain'],
            $params['secure'],
            $params['httponly']
        );
    }
    session_destroy();
}

/**
 * Parse class end time from a range like "10:00 AM - 11:30 AM".
 * Ensures the returned datetime is always in the future so active sessions
 * remain visible until the class actually ends.
 */
function parse_class_ends_at(string $class_time): string
{
    $fallback = strtotime('+90 minutes');
    $parts = preg_split('/\s*-\s*/', trim($class_time), 2);

    if (count($parts) < 2) {
        return date('Y-m-d H:i:s', $fallback);
    }

    $startStr = trim($parts[0]);
    $endStr = trim($parts[1]);
    $startTs = strtotime($startStr);
    $endTs = strtotime($endStr);

    if ($endTs === false) {
        return date('Y-m-d H:i:s', $fallback);
    }

    // End before start on the same day → treat end as next day (e.g. night class)
    if ($startTs !== false && $endTs < $startTs) {
        $endTs = strtotime($endStr . ' +1 day');
    }

    // End time already passed today → use next occurrence or fallback from now
    if ($endTs <= time()) {
        $nextDay = strtotime($endStr . ' +1 day');
        $endTs = ($nextDay !== false && $nextDay > time()) ? $nextDay : $fallback;
    }

    return date('Y-m-d H:i:s', $endTs);
}

/** Whether a session had OTP generated (students could mark attendance). */
function session_had_otp(array $session): bool
{
    return isset($session['otp_code']) && $session['otp_code'] !== '';
}

/**
 * Whether a session is finished for attendance purposes.
 * Only concluded sessions with OTP (or explicit teacher end) count toward absences.
 */
function session_is_concluded(array $session): bool
{
    if (!session_had_otp($session)) {
        return false;
    }
    if (isset($session['is_active']) && !(int)$session['is_active']) {
        return true;
    }
    if (!empty($session['class_ends_at'])) {
        return strtotime($session['class_ends_at']) <= time();
    }
    return false;
}

/**
 * Remove a session that never had OTP issued (no attendance window).
 * attendance_records are removed via ON DELETE CASCADE.
 */
function delete_session_without_otp(PDO $pdo, int $sessionId, int $teacherId): bool
{
    $stmt = $pdo->prepare("
        SELECT id FROM attendance_sessions
        WHERE id = ? AND teacher_id = ? AND (otp_code = '' OR otp_code IS NULL)
    ");
    $stmt->execute([$sessionId, $teacherId]);
    if (!$stmt->fetch()) {
        return false;
    }
    $del = $pdo->prepare("DELETE FROM attendance_sessions WHERE id = ? AND teacher_id = ?");
    $del->execute([$sessionId, $teacherId]);
    return $del->rowCount() > 0;
}

/** End session: delete if no OTP was generated, otherwise mark inactive. */
function end_teacher_session(PDO $pdo, int $sessionId, int $teacherId): bool
{
    if (delete_session_without_otp($pdo, $sessionId, $teacherId)) {
        return true;
    }
    $stmt = $pdo->prepare("
        UPDATE attendance_sessions SET is_active = 0
        WHERE id = ? AND teacher_id = ?
    ");
    $stmt->execute([$sessionId, $teacherId]);
    return $stmt->rowCount() > 0;
}

/** End all active sessions for a teacher (no-OTP sessions are deleted). */
function end_all_teacher_sessions(PDO $pdo, int $teacherId): void
{
    $pdo->prepare("
        DELETE FROM attendance_sessions
        WHERE teacher_id = ? AND is_active = 1 AND (otp_code = '' OR otp_code IS NULL)
    ")->execute([$teacherId]);

    $pdo->prepare("
        UPDATE attendance_sessions SET is_active = 0
        WHERE teacher_id = ? AND is_active = 1 AND otp_code != ''
    ")->execute([$teacherId]);
}

/** Remove stale sessions that ended without ever issuing an OTP. */
function purge_abandoned_sessions_without_otp(PDO $pdo, ?int $teacherId = null): void
{
    $sql = "
        DELETE FROM attendance_sessions
        WHERE (otp_code = '' OR otp_code IS NULL)
          AND (is_active = 0 OR class_ends_at <= NOW())
    ";
    if ($teacherId !== null) {
        $sql .= " AND teacher_id = ?";
        $pdo->prepare($sql)->execute([$teacherId]);
        return;
    }
    $pdo->exec($sql);
}

/** Count enrolled students for a specific classroom (faculty + program + semester + section). */
function count_students_in_class(PDO $pdo, string $faculty, string $program, string $semester, string $section): int
{
    $stmt = $pdo->prepare("
        SELECT COUNT(*) FROM users
        WHERE role = 'student' AND faculty = ? AND program = ? AND semester = ? AND section = ?
    ");
    $stmt->execute([$faculty, $program, $semester, $section]);
    return (int)$stmt->fetchColumn();
}

/**
 * Resolve classroom filters from request or the teacher's active session.
 * @return array{faculty:string,program:string,semester:string,section:string}|null
 */
function resolve_teacher_classroom(PDO $pdo, int $teacher_id, array $request): ?array
{
    $faculty = trim($request['faculty'] ?? '');
    $program = trim($request['program'] ?? '');
    $semester = trim($request['semester'] ?? '');
    $section = trim($request['section'] ?? '');

    if ($faculty !== '' && $program !== '' && $semester !== '' && $section !== '') {
        return compact('faculty', 'program', 'semester', 'section');
    }

    $stmt = $pdo->prepare("
        SELECT faculty, program, semester, section
        FROM attendance_sessions
        WHERE teacher_id = ? AND is_active = 1 AND class_ends_at > NOW()
        LIMIT 1
    ");
    $stmt->execute([$teacher_id]);
    $active = $stmt->fetch();

    return $active ?: null;
}

/** Human-readable classroom label for dashboards. */
function classroom_label(array $ctx): string
{
    return 'Semester ' . $ctx['semester'] . ', Section ' . $ctx['section'];
}

/**
 * Find one active session for a teacher in a specific classroom (+ optional subject).
 */
function find_teacher_active_session(
    PDO $pdo,
    int $teacher_id,
    string $faculty,
    string $program,
    string $semester,
    string $section,
    ?string $subject_name = null
): ?array {
    $sql = "
        SELECT id, subject_name, faculty, program, semester, section, otp_code, expires_at, class_time, class_ends_at,
               (UNIX_TIMESTAMP(expires_at) - UNIX_TIMESTAMP(NOW())) as remaining_seconds,
               (UNIX_TIMESTAMP(class_ends_at) - UNIX_TIMESTAMP(NOW())) as class_remaining_seconds
        FROM attendance_sessions
        WHERE teacher_id = ? AND faculty = ? AND program = ? AND semester = ? AND section = ?
          AND is_active = 1 AND class_ends_at > NOW()
    ";
    $params = [$teacher_id, $faculty, $program, $semester, $section];
    if ($subject_name !== null && $subject_name !== '') {
        $sql .= " AND subject_name = ?";
        $params[] = $subject_name;
    }
    $sql .= " ORDER BY created_at DESC LIMIT 1";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $row = $stmt->fetch();
    return $row ?: null;
}

/**
 * Format a DB datetime for UI (12-hour clock, local app timezone).
 */
function format_marked_time_display(?string $datetime): ?string
{
    if ($datetime === null || $datetime === '') {
        return null;
    }
    try {
        $tz = defined('APP_TIMEZONE') ? APP_TIMEZONE : date_default_timezone_get();
        $dt = new DateTime($datetime, new DateTimeZone($tz));
        return $dt->format('h:i A');
    } catch (Exception $e) {
        return null;
    }
}

/** Attach marked_at_display to a row that has marked_at. */
function with_marked_time_display(array $row): array
{
    if (array_key_exists('marked_at', $row)) {
        $row['marked_at_display'] = format_marked_time_display($row['marked_at'] ?? null);
    }
    return $row;
}

/** Relative path for a user's profile photo file. */
function profile_photo_relative_path(int $userId, string $ext): string
{
    return 'uploads/profiles/' . $userId . '.' . $ext;
}

/** Build URL path used by frontends to display a profile image. */
function profile_photo_url(?string $storedPath, int $userId): ?string
{
    if (!$storedPath || $userId <= 0) {
        return null;
    }
    $full = __DIR__ . '/' . $storedPath;
    if (!is_file($full)) {
        return null;
    }
    return 'profile_photo.php?user_id=' . $userId;
}

/** Remove existing profile image files for a user. */
function delete_profile_photo_files(int $userId): void
{
    $dir = __DIR__ . '/uploads/profiles';
    foreach (['jpg', 'jpeg', 'png', 'webp'] as $ext) {
        $path = $dir . '/' . $userId . '.' . $ext;
        if (is_file($path)) {
            @unlink($path);
        }
    }
}

/**
 * Validate and save an uploaded profile photo. Returns relative DB path or null on failure.
 */
function save_profile_photo_upload(int $userId, array $file): ?string
{
    if ($userId <= 0 || empty($file['tmp_name']) || ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        return null;
    }

    $maxBytes = 2 * 1024 * 1024;
    if (($file['size'] ?? 0) > $maxBytes) {
        return null;
    }

    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = $finfo ? finfo_file($finfo, $file['tmp_name']) : null;
    if ($finfo) {
        finfo_close($finfo);
    }

    $map = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];
    if (!isset($map[$mime])) {
        return null;
    }

    $ext = $map[$mime];
    $dir = __DIR__ . '/uploads/profiles';
    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
    }

    delete_profile_photo_files($userId);
    $relative = profile_photo_relative_path($userId, $ext);
    $dest = __DIR__ . '/' . $relative;

    if (!move_uploaded_file($file['tmp_name'], $dest)) {
        return null;
    }

    return $relative;
}

/** Add profile_photo_url to a user row for JSON APIs. */
function enrich_user_profile(array $user): array
{
    $id = (int)($user['id'] ?? 0);
    $user['profile_photo_url'] = profile_photo_url($user['profile_photo'] ?? null, $id);
    return $user;
}
