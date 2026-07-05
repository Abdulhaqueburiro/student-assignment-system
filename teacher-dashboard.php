<?php
require_once 'config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'teacher') {
    header("Location: login.php");
    exit();
}

$teacherId = $_SESSION['user_id'];
$activePage = 'dashboard';

// Stats: total assignments created by this teacher
$totalStmt = $conn->prepare("SELECT COUNT(*) as total FROM assignments WHERE teacher_id = ?");
$totalStmt->bind_param("i", $teacherId);
$totalStmt->execute();
$totalAssignments = $totalStmt->get_result()->fetch_assoc()['total'];

// Stats: total submissions received across teacher's assignments
$subStmt = $conn->prepare("
    SELECT COUNT(*) as total FROM submissions s
    JOIN assignments a ON s.assignment_id = a.id
    WHERE a.teacher_id = ? AND s.status IN ('submitted','graded')
");
$subStmt->bind_param("i", $teacherId);
$subStmt->execute();
$totalSubmissions = $subStmt->get_result()->fetch_assoc()['total'];

// Stats: pending grading (submitted but not graded)
$pendingGradeStmt = $conn->prepare("
    SELECT COUNT(*) as total FROM submissions s
    JOIN assignments a ON s.assignment_id = a.id
    WHERE a.teacher_id = ? AND s.status = 'submitted'
");
$pendingGradeStmt->bind_param("i", $teacherId);
$pendingGradeStmt->execute();
$pendingGrading = $pendingGradeStmt->get_result()->fetch_assoc()['total'];

// List of assignments created by this teacher
$listStmt = $conn->prepare("
    SELECT a.id, a.title, a.subject, a.due_date,
           (SELECT COUNT(*) FROM submissions s WHERE s.assignment_id = a.id AND s.status IN ('submitted','graded')) as submitted_count
    FROM assignments a
    WHERE a.teacher_id = ?
    ORDER BY a.due_date DESC
");
$listStmt->bind_param("i", $teacherId);
$listStmt->execute();
$assignmentsList = $listStmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Teacher Dashboard - Student Assignment System</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link rel="stylesheet" href="assets/css/style.css">
<link rel="stylesheet" href="assets/css/dashboard.css">
</head>
<body>

<div class="dashboard-wrapper">

    <?php include 'includes/teacher-sidebar.php'; ?>

    <div class="main-content">

        <div class="topbar">
            <div>
                <h1>Teacher Dashboard</h1>
                <div class="welcome-text">Welcome back, <?= htmlspecialchars($_SESSION['user_name']) ?>!</div>
            </div>
            <div class="topbar-actions">
                <a href="teacher-create-assignment.php" class="btn-primary" style="width:auto; padding:10px 18px; display:flex; align-items:center; gap:8px; margin:0;">
                    <i class="fa-solid fa-plus"></i> New Assignment
                </a>
                <div class="topbar-avatar"><?= strtoupper(substr($_SESSION['user_name'],0,1)) ?></div>
            </div>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-card-top">
                    <div class="stat-icon blue"><i class="fa-solid fa-list-check"></i></div>
                </div>
                <div class="stat-value"><?= $totalAssignments ?></div>
                <div class="stat-label">Assignments Created</div>
            </div>

            <div class="stat-card">
                <div class="stat-card-top">
                    <div class="stat-icon green"><i class="fa-solid fa-circle-check"></i></div>
                </div>
                <div class="stat-value"><?= $totalSubmissions ?></div>
                <div class="stat-label">Total Submissions</div>
            </div>

            <div class="stat-card">
                <div class="stat-card-top">
                    <div class="stat-icon yellow"><i class="fa-solid fa-clock"></i></div>
                </div>
                <div class="stat-value"><?= $pendingGrading ?></div>
                <div class="stat-label">Pending Grading</div>
                <a href="teacher-submissions.php" class="stat-link">Grade now →</a>
            </div>
        </div>

        <div class="panel">
            <div class="panel-header">
                <h3>My Assignments</h3>
            </div>

            <?php if ($assignmentsList->num_rows > 0): ?>
                <?php while ($row = $assignmentsList->fetch_assoc()): ?>
                    <div class="assignment-row">
                        <div class="assignment-left">
                            <div class="assignment-icon"><i class="fa-solid fa-file-lines"></i></div>
                            <div>
                                <div class="assignment-title"><?= htmlspecialchars($row['title']) ?> — <?= htmlspecialchars($row['subject']) ?></div>
                                <div class="assignment-due">Due: <?= date('d M Y', strtotime($row['due_date'])) ?> · <?= $row['submitted_count'] ?> submission(s)</div>
                            </div>
                        </div>
                        <a href="teacher-submissions.php?assignment_id=<?= $row['id'] ?>" class="stat-link">View →</a>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="empty-state">No assignments created yet. <a href="teacher-create-assignment.php" style="color:var(--purple-light)">Create your first one →</a></div>
            <?php endif; ?>
        </div>

    </div>
</div>

</body>
</html>