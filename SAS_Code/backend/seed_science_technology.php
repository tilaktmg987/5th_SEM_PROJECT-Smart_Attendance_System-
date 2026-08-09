<?php
/**
 * Wipe attendance data and non-admin users, then seed Science & Technology (faculty: cs)
 * with BIT students — semesters 1–3, sections A & B, 5 students per classroom.
 * Downloads avatar profile photos via DiceBear.
 *
 * CLI: php seed_science_technology.php
 */
require __DIR__ . '/config.php';

const PASSWORD_HASH = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'; // password
const FACULTY = 'cs';
const PROGRAM = 'bachelor_in_information_technology_bit';

$students = [
    // Semester 1, Section A
    ['sem' => '1', 'sec' => 'A', 'name' => 'Aarav Sharma', 'email' => 'aarav.sharma@college.edu', 'user' => 'st_s1a_1', 'gender' => 'male', 'dob' => '2006-03-12'],
    ['sem' => '1', 'sec' => 'A', 'name' => 'Aditi Patel', 'email' => 'aditi.patel@college.edu', 'user' => 'st_s1a_2', 'gender' => 'female', 'dob' => '2006-07-22'],
    ['sem' => '1', 'sec' => 'A', 'name' => 'Aryan Gupta', 'email' => 'aryan.gupta@college.edu', 'user' => 'st_s1a_3', 'gender' => 'male', 'dob' => '2006-01-08'],
    ['sem' => '1', 'sec' => 'A', 'name' => 'Ananya Das', 'email' => 'ananya.das@college.edu', 'user' => 'st_s1a_4', 'gender' => 'female', 'dob' => '2006-11-30'],
    ['sem' => '1', 'sec' => 'A', 'name' => 'Amit Verma', 'email' => 'amit.verma@college.edu', 'user' => 'st_s1a_5', 'gender' => 'male', 'dob' => '2006-05-17'],
    // Semester 1, Section B
    ['sem' => '1', 'sec' => 'B', 'name' => 'Binod Thapa', 'email' => 'binod.thapa@college.edu', 'user' => 'st_s1b_1', 'gender' => 'male', 'dob' => '2006-09-03'],
    ['sem' => '1', 'sec' => 'B', 'name' => 'Bhawana Bhatta', 'email' => 'bhawana.bhatta@college.edu', 'user' => 'st_s1b_2', 'gender' => 'female', 'dob' => '2006-04-14'],
    ['sem' => '1', 'sec' => 'B', 'name' => 'Bibek Shrestha', 'email' => 'bibek.shrestha@college.edu', 'user' => 'st_s1b_3', 'gender' => 'male', 'dob' => '2006-12-01'],
    ['sem' => '1', 'sec' => 'B', 'name' => 'Bina Rai', 'email' => 'bina.rai@college.edu', 'user' => 'st_s1b_4', 'gender' => 'female', 'dob' => '2006-08-19'],
    ['sem' => '1', 'sec' => 'B', 'name' => 'Bishal Karki', 'email' => 'bishal.karki@college.edu', 'user' => 'st_s1b_5', 'gender' => 'male', 'dob' => '2006-02-25'],
    // Semester 2, Section A
    ['sem' => '2', 'sec' => 'A', 'name' => 'Chitra Bahadur', 'email' => 'chitra.b@college.edu', 'user' => 'st_s2a_1', 'gender' => 'male', 'dob' => '2005-06-11'],
    ['sem' => '2', 'sec' => 'A', 'name' => 'Chandra Kala', 'email' => 'chandra.k@college.edu', 'user' => 'st_s2a_2', 'gender' => 'female', 'dob' => '2005-10-07'],
    ['sem' => '2', 'sec' => 'A', 'name' => 'Chetan Oli', 'email' => 'chetan.oli@college.edu', 'user' => 'st_s2a_3', 'gender' => 'male', 'dob' => '2005-03-28'],
    ['sem' => '2', 'sec' => 'A', 'name' => 'Charu Acharya', 'email' => 'charu.a@college.edu', 'user' => 'st_s2a_4', 'gender' => 'female', 'dob' => '2005-07-15'],
    ['sem' => '2', 'sec' => 'A', 'name' => 'Chabilal Paudel', 'email' => 'chabilal.p@college.edu', 'user' => 'st_s2a_5', 'gender' => 'male', 'dob' => '2005-01-02'],
    // Semester 2, Section B
    ['sem' => '2', 'sec' => 'B', 'name' => 'Dipesh Kunwar', 'email' => 'dipesh.k@college.edu', 'user' => 'st_s2b_1', 'gender' => 'male', 'dob' => '2005-11-09'],
    ['sem' => '2', 'sec' => 'B', 'name' => 'Divya Rana', 'email' => 'divya.r@college.edu', 'user' => 'st_s2b_2', 'gender' => 'female', 'dob' => '2005-04-21'],
    ['sem' => '2', 'sec' => 'B', 'name' => 'Dinesh Bhandari', 'email' => 'dinesh.b@college.edu', 'user' => 'st_s2b_3', 'gender' => 'male', 'dob' => '2005-08-30'],
    ['sem' => '2', 'sec' => 'B', 'name' => 'Deepa Joshi', 'email' => 'deepa.j@college.edu', 'user' => 'st_s2b_4', 'gender' => 'female', 'dob' => '2005-12-18'],
    ['sem' => '2', 'sec' => 'B', 'name' => 'Deepak Giri', 'email' => 'deepak.g@college.edu', 'user' => 'st_s2b_5', 'gender' => 'male', 'dob' => '2005-05-05'],
    // Semester 3, Section A
    ['sem' => '3', 'sec' => 'A', 'name' => 'Elina KC', 'email' => 'elina.kc@college.edu', 'user' => 'st_s3a_1', 'gender' => 'female', 'dob' => '2004-02-14'],
    ['sem' => '3', 'sec' => 'A', 'name' => 'Eshwar Mahato', 'email' => 'eshwar.m@college.edu', 'user' => 'st_s3a_2', 'gender' => 'male', 'dob' => '2004-06-27'],
    ['sem' => '3', 'sec' => 'A', 'name' => 'Erica Thapa', 'email' => 'erica.t@college.edu', 'user' => 'st_s3a_3', 'gender' => 'female', 'dob' => '2004-09-10'],
    ['sem' => '3', 'sec' => 'A', 'name' => 'Eliza Tamang', 'email' => 'eliza.t@college.edu', 'user' => 'st_s3a_4', 'gender' => 'female', 'dob' => '2004-11-03'],
    ['sem' => '3', 'sec' => 'A', 'name' => 'Eashan Adhikari', 'email' => 'eashan.a@college.edu', 'user' => 'st_s3a_5', 'gender' => 'male', 'dob' => '2004-04-18'],
    // Semester 3, Section B
    ['sem' => '3', 'sec' => 'B', 'name' => 'Firoj Alam', 'email' => 'firoj.a@college.edu', 'user' => 'st_s3b_1', 'gender' => 'male', 'dob' => '2004-07-06'],
    ['sem' => '3', 'sec' => 'B', 'name' => 'Farhana Begum', 'email' => 'farhana.b@college.edu', 'user' => 'st_s3b_2', 'gender' => 'female', 'dob' => '2004-01-29'],
    ['sem' => '3', 'sec' => 'B', 'name' => 'Fatteh Bahadur', 'email' => 'fatteh.b@college.edu', 'user' => 'st_s3b_3', 'gender' => 'male', 'dob' => '2004-10-22'],
    ['sem' => '3', 'sec' => 'B', 'name' => 'Faiza Khan', 'email' => 'faiza.k@college.edu', 'user' => 'st_s3b_4', 'gender' => 'female', 'dob' => '2004-03-11'],
    ['sem' => '3', 'sec' => 'B', 'name' => 'Farid Ansari', 'email' => 'farid.a@college.edu', 'user' => 'st_s3b_5', 'gender' => 'male', 'dob' => '2004-08-08'],
];

$teachers = [
    ['name' => 'Dr. Rooney Velazquez', 'email' => 'rooney@college.edu', 'user' => 'teacher_rooney', 'phone' => '9801110001'],
    ['name' => 'Prof. Ravioli Tmg', 'email' => 'ravi@college.edu', 'user' => 'teacher_ravi', 'phone' => '9801110002'],
];

function download_avatar(int $userId, string $seed): ?string
{
    $dir = __DIR__ . '/uploads/profiles';
    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
    }

    delete_profile_photo_files($userId);

    $styles = ['avataaars', 'lorelei', 'personas', 'adventurer', 'micah'];
    $style = $styles[$userId % count($styles)];
    $url = 'https://api.dicebear.com/7.x/' . $style . '/png?seed=' . rawurlencode($seed) . '&size=256';

    $ctx = stream_context_create(['http' => ['timeout' => 15]]);
    $data = @file_get_contents($url, false, $ctx);
    if ($data === false || strlen($data) < 100) {
        return null;
    }

    $relative = profile_photo_relative_path($userId, 'png');
    $dest = __DIR__ . '/' . $relative;
    if (file_put_contents($dest, $data) === false) {
        return null;
    }

    return $relative;
}

function out(string $msg): void
{
    echo $msg . PHP_EOL;
}

try {
    $pdo->beginTransaction();

    out('Clearing attendance data...');
    $pdo->exec('DELETE FROM attendance_records');
    $pdo->exec('DELETE FROM attendance_sessions');

    out('Removing all users except admin...');
    $profilesDir = __DIR__ . '/uploads/profiles';
    if (is_dir($profilesDir)) {
        foreach (glob($profilesDir . '/*') ?: [] as $file) {
            if (is_file($file)) {
                @unlink($file);
            }
        }
    }
    $pdo->exec("DELETE FROM users WHERE role != 'admin' OR username != 'admin'");

    out('Ensuring default admin exists...');
    $adminCheck = $pdo->query("SELECT id FROM users WHERE role = 'admin' LIMIT 1")->fetch();
    if (!$adminCheck) {
        $pdo->prepare("
            INSERT INTO users (role, full_name, email, username, password_hash)
            VALUES ('admin', 'System Admin', 'admin@college.edu', 'admin', ?)
        ")->execute([PASSWORD_HASH]);
    }

    $teacherIds = [];
    $insTeacher = $pdo->prepare("
        INSERT INTO users (role, full_name, email, username, phone, password_hash, faculty)
        VALUES ('teacher', ?, ?, ?, ?, ?, ?)
    ");
    foreach ($teachers as $t) {
        $insTeacher->execute([$t['name'], $t['email'], $t['user'], $t['phone'], PASSWORD_HASH, FACULTY]);
        $tid = (int)$pdo->lastInsertId();
        $teacherIds[] = $tid;
        $photo = download_avatar($tid, $t['user']);
        if ($photo) {
            $pdo->prepare('UPDATE users SET profile_photo = ? WHERE id = ?')->execute([$photo, $tid]);
        }
        out("  Teacher: {$t['name']} (id=$tid, login={$t['user']})");
    }

    $primaryTeacherId = $teacherIds[0];

    $insStudent = $pdo->prepare("
        INSERT INTO users (role, full_name, email, username, phone, dob, gender, password_hash, faculty, program, semester, section)
        VALUES ('student', ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");

    $studentIdsByClass = [];
    out('Inserting Science & Technology students (BIT, semesters 1–3)...');
    foreach ($students as $s) {
        $phone = '98' . str_pad((string)random_int(10000000, 99999999), 8, '0', STR_PAD_LEFT);
        $insStudent->execute([
            $s['name'],
            $s['email'],
            $s['user'],
            $phone,
            $s['dob'],
            $s['gender'],
            PASSWORD_HASH,
            FACULTY,
            PROGRAM,
            $s['sem'],
            $s['sec'],
        ]);
        $sid = (int)$pdo->lastInsertId();
        $key = $s['sem'] . '_' . $s['sec'];
        $studentIdsByClass[$key][] = $sid;

        $photo = download_avatar($sid, $s['user'] . '_' . $s['name']);
        if ($photo) {
            $pdo->prepare('UPDATE users SET profile_photo = ? WHERE id = ?')->execute([$photo, $sid]);
        }
        out("  Student: {$s['name']} — Sem {$s['sem']} Sec {$s['sec']} (id=$sid)");
    }

    out('Creating sample attendance sessions (Semester 3, Section A)...');
    $sessionIds = [];
    $subjects = [
        'Data Structures and Algorithms' => 4,
        'Database Management System' => 3,
        'Probability and Statistics' => 3,
    ];
    $sessionId = 100;
    $dayOffset = 5;
    foreach ($subjects as $subject => $count) {
        for ($i = 0; $i < $count; $i++) {
            $sessionId++;
            $otp = str_pad((string)random_int(0, 999999), 6, '0', STR_PAD_LEFT);
            $created = date('Y-m-d H:i:s', strtotime("-{$dayOffset} days"));
            $pdo->prepare("
                INSERT INTO attendance_sessions
                (id, teacher_id, subject_name, faculty, program, semester, section, otp_code, created_at, expires_at, is_active)
                VALUES (?, ?, ?, ?, ?, '3', 'A', ?, ?, ?, 0)
            ")->execute([
                $sessionId,
                $primaryTeacherId,
                $subject,
                FACULTY,
                PROGRAM,
                $otp,
                $created,
                $created,
            ]);
            $sessionIds[] = $sessionId;
            $dayOffset = max(1, $dayOffset - 1);
        }
    }

    $s3aIds = $studentIdsByClass['3_A'] ?? [];
    out('Marking attendance for Semester 3 Section A students...');
    $insRecord = $pdo->prepare("
        INSERT INTO attendance_records (session_id, student_id, marked_at, status)
        VALUES (?, ?, ?, ?)
    ");
    foreach ($s3aIds as $idx => $studentId) {
        foreach ($sessionIds as $sIdx => $sessId) {
            if (($idx + $sIdx) % 5 === 0) {
                continue;
            }
            $status = ($sIdx % 7 === 0) ? 'late' : 'present';
            $marked = date('Y-m-d H:i:s', strtotime('-' . (10 - $sIdx) . ' days'));
            $insRecord->execute([$sessId, $studentId, $marked, $status]);
        }
    }

    $pdo->commit();

    out('');
    out('Done. Database seeded for Science & Technology (faculty: cs).');
    out('Program: Bachelor in Information Technology (BIT)');
    out('30 students — semesters 1–3, sections A & B (5 per classroom)');
    out('2 teachers + admin kept. Default password for all accounts: password');
    out('Admin login: admin / password');
    out('Sample teacher login: teacher_rooney / password');
    out('Sample student login: st_s3a_1 / password (Elina KC, Sem 3 Sec A)');
} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    out('ERROR: ' . $e->getMessage());
    exit(1);
}
