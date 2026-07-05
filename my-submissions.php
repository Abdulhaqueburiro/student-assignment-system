<?php
require_once 'config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'student') {
    header("Location: login.php");
    exit();
}

$studentId = $_SESSION['user_id'];
$activePage = 'submissions';

$stmt = $conn->prepare("
    SELECT s.id, a.title, s.file_path, s.submitted_at, s.grade, s.status
    FROM submissions s
    JOIN assignments a ON s.assignment_id = a.id
    WHERE s.student_id = ?
    ORDER BY s.submitted_at DESC
");
$stmt->bind_param("i", $studentId);
$stmt->execute();
$submissions = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>My Submissions - Student Assignment System</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link rel="stylesheet" href="assets/css/style.css">
<link rel="stylesheet" href="assets/css/dashboard.css">
</head>
<body>

<div class="dashboard-wrapper">

    <?php include 'includes/sidebar.php'; ?>

    <div class="main-content">

        <div class="topbar">
            <div>
                <h1>My Submissions</h1>
                <div class="welcome-text">View your submitted assignments</div>
            </div>
            <div class="topbar-actions">
                <div class="topbar-avatar"><?= strtoupper(substr($_SESSION['user_name'],0,1)) ?></div>
            </div>
        </div>

        <div class="panel">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Submitted On</th>
                        <th>File</th>
                        <th>Grade</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($submissions->num_rows > 0): ?>
                        <?php while ($row = $submissions->fetch_assoc()): ?>
                            <tr>
                                <td><?= htmlspecialchars($row['title']) ?></td>
                                <td><?= $row['submitted_at'] ? date('d M Y', strtotime($row['submitted_at'])) : '-' ?></td>
                                <td><?= $row['file_path'] ? basename($row['file_path']) : '-' ?></td>
                                <td><?= $row['grade'] ? htmlspecialchars($row['grade']) : '-' ?></td>
                                <td><span class="badge <?= $row['status'] ?>"><?= ucfirst($row['status']) ?></span></td>
                                <td>
                                    <?php if ($row['file_path']): ?>
                                        <a href="<?= htmlspecialchars($row['file_path']) ?>" target="_blank" class="btn-table">View</a>
                                    <?php else: ?>
                                        -
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="6" style="text-align:center; padding:30px; color:var(--text-gray);">No submissions yet.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

    </div>
</div>

</body>
</html>