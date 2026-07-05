<?php
require_once 'config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'teacher') {
    header("Location: login.php");
    exit();
}

$teacherId = $_SESSION['user_id'];
$activePage = 'submissions';
$success = "";

// Handle grading form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $submissionId = intval($_POST['submission_id']);
    $grade = trim($_POST['grade']);

    $stmt = $conn->prepare("UPDATE submissions SET grade = ?, status = 'graded' WHERE id = ?");
    $stmt->bind_param("si", $grade, $submissionId);
    if ($stmt->execute()) {
        $success = "Grade saved successfully!";
    }
}

// Optional filter by assignment_id (from dashboard link)
$filterAssignmentId = isset($_GET['assignment_id']) ? intval($_GET['assignment_id']) : 0;

if ($filterAssignmentId) {
    $stmt = $conn->prepare("
        SELECT s.id, a.title, u.name as student_name, s.file_path, s.comments, s.submitted_at, s.grade, s.status
        FROM submissions s
        JOIN assignments a ON s.assignment_id = a.id
        JOIN users u ON s.student_id = u.id
        WHERE a.teacher_id = ? AND s.status IN ('submitted','graded') AND a.id = ?
        ORDER BY s.submitted_at DESC
    ");
    $stmt->bind_param("ii", $teacherId, $filterAssignmentId);
} else {
    $stmt = $conn->prepare("
        SELECT s.id, a.title, u.name as student_name, s.file_path, s.comments, s.submitted_at, s.grade, s.status
        FROM submissions s
        JOIN assignments a ON s.assignment_id = a.id
        JOIN users u ON s.student_id = u.id
        WHERE a.teacher_id = ? AND s.status IN ('submitted','graded')
        ORDER BY s.submitted_at DESC
    ");
    $stmt->bind_param("i", $teacherId);
}
$stmt->execute();
$submissions = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Submissions - Student Assignment System</title>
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
                <h1>Submissions</h1>
                <div class="welcome-text">Review and grade student submissions</div>
            </div>
            <div class="topbar-actions">
                <div class="topbar-avatar"><?= strtoupper(substr($_SESSION['user_name'],0,1)) ?></div>
            </div>
        </div>

        <?php if ($success): ?>
            <div class="success-msg"><?= htmlspecialchars($success) ?></div>
        <?php endif; ?>

        <div class="panel">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Assignment</th>
                        <th>Student</th>
                        <th>Submitted On</th>
                        <th>File</th>
                        <th>Grade</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($submissions->num_rows > 0): ?>
                        <?php while ($row = $submissions->fetch_assoc()): ?>
                            <tr>
                                <td><?= htmlspecialchars($row['title']) ?></td>
                                <td><?= htmlspecialchars($row['student_name']) ?></td>
                                <td><?= date('d M Y', strtotime($row['submitted_at'])) ?></td>
                                <td>
                                    <?php if ($row['file_path']): ?>
                                        <a href="<?= htmlspecialchars($row['file_path']) ?>" target="_blank" class="btn-table">View File</a>
                                    <?php else: ?>
                                        -
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="badge <?= $row['status'] ?>"><?= $row['grade'] ? htmlspecialchars($row['grade']) : 'Not graded' ?></span>
                                </td>
                                <td>
                                    <form method="POST" action="teacher-submissions.php" style="display:flex; gap:6px;">
                                        <input type="hidden" name="submission_id" value="<?= $row['id'] ?>">
                                        <input type="text" name="grade" placeholder="A+" value="<?= htmlspecialchars($row['grade']) ?>" style="width:60px; padding:6px 8px; background:var(--bg-card-light); border:1px solid var(--border-color); border-radius:6px; color:var(--text-white); font-size:12px;">
                                        <button type="submit" class="btn-table" style="border:none; cursor:pointer;">Save</button>
                                    </form>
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