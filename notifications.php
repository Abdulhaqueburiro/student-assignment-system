<?php
require_once 'config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'student') {
    header("Location: login.php");
    exit();
}

$studentId = $_SESSION['user_id'];
$activePage = 'notifications';

// Notification type 1: New assignments posted
$assignmentStmt = $conn->prepare("
    SELECT title, created_at, due_date, 'new_assignment' as type
    FROM assignments
    ORDER BY created_at DESC
    LIMIT 10
");
$assignmentStmt->execute();
$assignmentNotifs = $assignmentStmt->get_result()->fetch_all(MYSQLI_ASSOC);

// Notification type 2: Graded submissions
$gradeStmt = $conn->prepare("
    SELECT a.title, s.grade, s.submitted_at as created_at, 'graded' as type
    FROM submissions s
    JOIN assignments a ON s.assignment_id = a.id
    WHERE s.student_id = ? AND s.status = 'graded'
    ORDER BY s.submitted_at DESC
    LIMIT 10
");
$gradeStmt->bind_param("i", $studentId);
$gradeStmt->execute();
$gradeNotifs = $gradeStmt->get_result()->fetch_all(MYSQLI_ASSOC);

// Merge and sort by date desc
$allNotifs = array_merge($assignmentNotifs, $gradeNotifs);
usort($allNotifs, function($a, $b) {
    return strtotime($b['created_at']) - strtotime($a['created_at']);
});
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Notifications - Student Assignment System</title>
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
                <h1>Notifications</h1>
                <div class="welcome-text">Stay updated with your assignments</div>
            </div>
            <div class="topbar-actions">
                <div class="topbar-avatar"><?= strtoupper(substr($_SESSION['user_name'],0,1)) ?></div>
            </div>
        </div>

        <div class="panel">
            <?php if (count($allNotifs) > 0): ?>
                <?php foreach ($allNotifs as $notif): ?>
                    <div class="assignment-row">
                        <div class="assignment-left">
                            <div class="assignment-icon">
                                <?php if ($notif['type'] === 'new_assignment'): ?>
                                    <i class="fa-solid fa-file-circle-plus"></i>
                                <?php else: ?>
                                    <i class="fa-solid fa-award"></i>
                                <?php endif; ?>
                            </div>
                            <div>
                                <?php if ($notif['type'] === 'new_assignment'): ?>
                                    <div class="assignment-title">New assignment posted: <?= htmlspecialchars($notif['title']) ?></div>
                                    <div class="assignment-due">Due: <?= date('d M Y', strtotime($notif['due_date'])) ?></div>
                                <?php else: ?>
                                    <div class="assignment-title">Your submission for "<?= htmlspecialchars($notif['title']) ?>" was graded: <?= htmlspecialchars($notif['grade']) ?></div>
                                    <div class="assignment-due"><?= date('d M Y', strtotime($notif['created_at'])) ?></div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="empty-state">No notifications yet.</div>
            <?php endif; ?>
        </div>

    </div>
</div>

</body>
</html>