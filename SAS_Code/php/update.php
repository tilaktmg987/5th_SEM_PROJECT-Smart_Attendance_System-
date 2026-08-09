<?php
if(isset($_GET['id'])){
    $connection = mysqli_connect('localhost', 'root', '', 'phpclass');
    $sql = "SELECT name, class, phone, address, roll_no, photo, gender FROM students WHERE id = " . $_GET['id'];
    $result = mysqli_query($connection, $sql); 
    print_r($result);
    if($result){
        $student = mysqli_fetch_assoc($result);
        print_r($student);
    }
    else{
        header('Location: index.php');
        exit();
    }
}

$students = [];
$dbError = null;
$connection = @mysqli_connect('localhost', 'root', '', 'phpclass');

if (!$connection) {
    $dbError = 'Database connection is not available right now.';
} else {
    $studentQuery = "SELECT name, class, phone, address, roll_no, photo, gender FROM students ORDER BY roll_no ASC";
    $studentResult = mysqli_query($connection, $studentQuery);

    if ($studentResult instanceof mysqli_result) {
        while ($row = mysqli_fetch_assoc($studentResult)) {
            $students[] = $row;
        }

        mysqli_free_result($studentResult);
    } else {
        $dbError = 'Student records could not be loaded from the database.';
    }

    mysqli_close($connection);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Student Information</title>
    <!-- Modern Web Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #f7f7f7;
            --surface: #ffffff;
            --border: #e0e0e0;
            --accent: #000000;
            --accent-hover: #222222;
            --text: #1a1a1a;
            --muted: #767676;
            --error: #dc2626;
            --success: #16a34a;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            background-color: var(--bg);
            color: var(--text);
            padding: 2.5rem 1.5rem;
            line-height: 1.5;
        }

        .main-container {
            display: flex;
            gap: 2.5rem;
            flex-wrap: wrap;
            max-width: 1400px;
            margin: 0 auto;
        }

        .form-wrapper {
            flex: 1;
            min-width: 400px;
            background-color: var(--surface);
            padding: 2.5rem;
            border-radius: 4px;
            border: 1px solid var(--border);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.01);
        }

        @media (max-width: 768px) {
            .form-wrapper {
                min-width: 100%;
            }
        }

        h1, h2 {
            font-size: 1.35rem;
            font-weight: 800;
            letter-spacing: -0.02em;
            color: var(--accent);
            margin-bottom: 1.5rem;
        }

        h1 {
            text-align: center;
        }

        .form-group {
            margin-bottom: 1.25rem;
        }

        label {
            display: block;
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--text);
            margin-bottom: 6px;
        }

        input[type="text"],
        input[type="tel"],
        textarea,
        select {
            width: 100%;
            padding: 10px 14px;
            background: #fafafa;
            border: 1px solid #dcdcdc;
            border-radius: 2px;
            font-size: 0.95rem;
            font-weight: 500;
            color: var(--text);
            outline: none;
            transition: all 0.2s;
        }

        input[type="text"]:focus,
        input[type="tel"]:focus,
        textarea:focus,
        select:focus {
            border-color: var(--accent);
            background: var(--surface);
        }

        textarea {
            resize: vertical;
            min-height: 90px;
        }

        input[type="file"] {
            font-size: 0.85rem;
            color: var(--muted);
            cursor: pointer;
        }

        /* Custom monochrome radio design */
        .gender-options {
            display: flex;
            gap: 0.75rem;
            flex-wrap: wrap;
        }

        .gender-options label {
            display: flex;
            align-items: center;
            gap: 6px;
            font-weight: 500;
            font-size: 0.9rem;
            color: var(--muted);
            cursor: pointer;
            padding: 8px 14px;
            background: #fafafa;
            border: 1px solid #dcdcdc;
            border-radius: 2px;
            margin-bottom: 0;
            user-select: none;
            transition: all 0.2s;
        }

        .gender-options input[type="radio"] {
            accent-color: var(--accent);
            margin-right: 2px;
        }

        .gender-options label:hover {
            border-color: var(--accent);
            color: var(--accent);
        }

        button[type="submit"] {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 2px;
            background-color: var(--accent);
            color: #ffffff;
            font-size: 0.95rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            cursor: pointer;
            transition: background 0.2s;
            margin-bottom: 1rem;
        }

        button[type="submit"]:hover {
            background-color: var(--accent-hover);
        }

        .back-link {
            display: block;
            text-align: center;
            font-size: 0.9rem;
            font-weight: 700;
            color: var(--muted);
            text-decoration: none;
            transition: color 0.2s;
        }

        .back-link:hover {
            color: var(--accent);
        }

        .message {
            padding: 12px 14px;
            border-radius: 2px;
            font-size: 0.9rem;
            font-weight: 600;
            margin-bottom: 1.5rem;
            text-align: center;
            border: 1px solid var(--border);
        }

        .message-success {
            color: var(--success);
            background-color: rgba(22, 163, 74, 0.05);
            border-color: rgba(22, 163, 74, 0.15);
        }

        .message-error {
            color: var(--error);
            background-color: rgba(220, 38, 38, 0.05);
            border-color: rgba(220, 38, 38, 0.15);
        }

        .table-section {
            flex: 2;
            min-width: 600px;
            background-color: var(--surface);
            padding: 2.5rem;
            border-radius: 4px;
            border: 1px solid var(--border);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.01);
        }

        @media (max-width: 900px) {
            .table-section {
                min-width: 100%;
            }
        }

        .table-wrapper {
            overflow-x: auto;
            border: 1px solid var(--border);
            border-radius: 2px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.9rem;
        }

        th, td {
            padding: 12px 16px;
            text-align: left;
            vertical-align: middle;
            border-bottom: 1px solid var(--border);
        }

        th {
            background-color: #fafafa;
            font-weight: 700;
            color: var(--accent);
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 0.08em;
            border-bottom: 2px solid var(--border);
        }

        tr:hover {
            background-color: #fafafa;
        }

        .empty-state {
            margin: 0;
            color: var(--muted);
            text-align: center;
            padding: 30px;
            font-weight: 500;
        }
        
        .student-photo {
            border-radius: 2px;
            border: 1px solid var(--border);
            object-fit: cover;
        }
    </style>
</head>
<body>
    <div class="main-container">
        <div class="form-wrapper">
        <?php
        if (isset($_SESSION['SUCCESS'])) {
            echo '<p class="message message-success">' . htmlspecialchars($_SESSION['SUCCESS']) . '</p>';
            unset($_SESSION['SUCCESS']);
        }
        if (isset($_SESSION['Error'])) {
            echo '<p class="message message-error">' . htmlspecialchars($_SESSION['Error']) . '</p>';
            unset($_SESSION['Error']);
        }
        ?>
        <h1>Update Student Info</h1>
        <form action="process.php?action=update&id=<?=$_GET['id']; ?>" method="post" enctype="multipart/form-data">
            <div class="form-group">
                <label for="name">Name</label>
                <input type="text" id="name" name="name" value="<?php echo isset($student['name']) ? htmlspecialchars($student['name']) : ''; ?>" required>
            </div>

            <div class="form-group">
                <label for="class">Class</label>
                <input type="text" id="class" name="class" value="<?php echo isset($student['class']) ? htmlspecialchars($student['class']) : ''; ?>" required>
            </div>

            <div class="form-group">
                <label for="phone">Phone No</label>
                <input type="tel" id="phone" name="phone" value="<?php echo isset($student['phone']) ? htmlspecialchars($student['phone']) : ''; ?>" required>
            </div>

            <div class="form-group">
                <label for="address">Address</label>
                <textarea id="address" name="address" required><?php echo isset($student['address']) ? htmlspecialchars($student['address']) : ''; ?></textarea>
            </div>

            <div class="form-group">
                <label for="roll_no">Roll No</label>
                <input type="text" id="roll_no" name="roll_no" value="<?php echo isset($student['roll_no']) ? htmlspecialchars($student['roll_no']) : ''; ?>" required>
            </div>

            <div class="form-group">
                <label for="photo">Photo</label>
                <input type="file" id="photo" name="photo" accept="image/*">
                <?php if (isset($student['photo']) && !empty($student['photo'])): ?>
                    <div style="margin-top: 10px;">
                        <span style="font-size:0.8rem; color:var(--muted); display:block; margin-bottom:5px;">Current Photo:</span>
                        <img src="uploaded_files/<?=$student['photo']; ?>" width="55" height="55" class="student-photo" alt="Current Photo">
                    </div>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label>Gender</label>
                <div class="gender-options">
                    <label for="male">
                        <input type="radio" id="male" name="gender" value="Male" <?php echo (isset($student['gender']) && $student['gender'] === 'Male') ? 'checked' : ''; ?>>
                        <span>Male</span>
                    </label>
                    <label for="female">
                        <input type="radio" id="female" name="gender" value="Female" <?php echo (isset($student['gender']) && $student['gender'] === 'Female') ? 'checked' : ''; ?>>
                        <span>Female</span>
                    </label>
                    <label for="other">
                        <input type="radio" id="other" name="gender" value="Other" <?php echo (isset($student['gender']) && $student['gender'] === 'Other') ? 'checked' : ''; ?>>
                        <span>Other</span>
                    </label>
                </div>
            </div>

            <button type="submit">Update Record</button>
            <a href="index.php" class="back-link">Return to Console</a>
        </form>
    </div>

    <div class="table-section">
        <h2>Conducted Roster Overview</h2>

        <?php if ($dbError !== null): ?>
            <p class="message message-error"><?php echo htmlspecialchars($dbError); ?></p>
        <?php elseif (count($students) > 0): ?>
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Class</th>
                            <th>Phone No</th>
                            <th>Address</th>
                            <th>Roll No</th>
                            <th>Photo</th>
                            <th>Gender</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($students as $row): ?>
                            <tr>
                                <td style="font-weight:600; color:#000000;"><?php echo htmlspecialchars($row['name']); ?></td>
                                <td><?php echo htmlspecialchars($row['class']); ?></td>
                                <td><?php echo htmlspecialchars($row['phone']); ?></td>
                                <td><?php echo nl2br(htmlspecialchars($row['address'])); ?></td>
                                <td style="font-family:'JetBrains Mono',monospace; font-weight:600;"><?php echo htmlspecialchars($row['roll_no']); ?></td>
                                <td>
                                    <?php if (!empty($row['photo'])): ?>
                                        <img src="uploaded_files/<?=$row['photo']; ?>" width="45" height="45" class="student-photo" alt="Student Photo">
                                    <?php else: ?>
                                        <span style="color:var(--muted); font-size:0.8rem;">No Photo</span>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo htmlspecialchars($row['gender']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p class="empty-state">No student data has been added yet.</p>
        <?php endif; ?>
    </div>
    </div>
</body>
</html>