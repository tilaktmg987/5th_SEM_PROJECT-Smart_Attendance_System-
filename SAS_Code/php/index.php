<?php
session_start();

$students = [];
$dbError = null;
$connection = @mysqli_connect('localhost', 'root', '', 'phpclass');

if (!$connection) {
    $dbError = 'Database connection is not available right now.';
} else {
    $studentQuery = "SELECT * FROM students";
    $studentResult = mysqli_query($connection, $studentQuery);
    $count = mysqli_num_rows($studentResult);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Information Console</title>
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

        .gender-options input[type="radio"]:checked + span {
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
        }

        button[type="submit"]:hover {
            background-color: var(--accent-hover);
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

        .photo-link {
            color: var(--accent);
            text-decoration: none;
            font-weight: 700;
            margin-right: 8px;
        }

        .photo-link:hover {
            text-decoration: underline;
        }

        .photo-link.delete-btn {
            color: var(--error);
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
        <h1>Student Information Form</h1>
        <form action="process.php" method="post" enctype="multipart/form-data">
            <div class="form-group">
                <label for="name">Name</label>
                <input type="text" id="name" name="name" required>
            </div>

            <div class="form-group">
                <label for="class">Class</label>
                <input type="text" id="class" name="class" required>
            </div>

            <div class="form-group">
                <label for="phone">Phone No</label>
                <input type="tel" id="phone" name="phone" required>
            </div>

            <div class="form-group">
                <label for="address">Address</label>
                <textarea id="address" name="address" required></textarea>
            </div>

            <div class="form-group">
                <label for="roll_no">Roll No</label>
                <input type="text" id="roll_no" name="roll_no" required>
            </div>

            <div class="form-group">
                <label for="photo">Photo</label>
                <input type="file" id="photo" name="photo" accept="image/*">
            </div>

            <div class="form-group">
                <label>Gender</label>
                <div class="gender-options">
                    <label for="male"><input type="radio" id="male" name="gender" value="Male" checked> <span>Male</span></label>
                    <label for="female"><input type="radio" id="female" name="gender" value="Female"> <span>Female</span></label>
                    <label for="other"><input type="radio" id="other" name="gender" value="Other"> <span>Other</span></label>
                </div>
            </div>

            <button type="submit">Submit Record</button>
        </form>
    </div>

    <div class="table-section">
        <h2>Saved Student Data</h2>

        <?php if ($dbError !== null): ?>
            <p class="message message-error"><?php echo htmlspecialchars($dbError); ?></p>
        <?php elseif (isset($count) && $count > 0): ?>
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
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($studentResult as $student): ?>
                            <tr>
                                <td style="font-weight:600; color:#000000;"><?php echo htmlspecialchars($student['name']); ?></td>
                                <td><?php echo htmlspecialchars($student['class']); ?></td>
                                <td><?php echo htmlspecialchars($student['phone']); ?></td>
                                <td><?php echo nl2br(htmlspecialchars($student['address'])); ?></td>
                                <td style="font-family:'JetBrains Mono',monospace; font-weight:600;"><?php echo htmlspecialchars($student['roll_no']); ?></td>
                                <td>
                                    <?php if (!empty($student['photo'])): ?>
                                        <img src="uploaded_files/<?=$student['photo']; ?>" width="45" height="45" class="student-photo" alt="Student Photo">
                                    <?php else: ?>
                                        <span style="color:var(--muted); font-size:0.8rem;">No Photo</span>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo htmlspecialchars($student['gender']); ?></td>
                                <td>
                                    <a href="update.php?id=<?=$student['id']; ?>" class="photo-link">Edit</a>
                                    <a href="delete.php?id=<?=$student['id']; ?>" class="photo-link delete-btn" onclick="return confirm('Are you sure you want to delete this record?')">Delete</a>
                                </td>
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