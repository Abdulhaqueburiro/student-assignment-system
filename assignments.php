<?php
require_once 'config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'student') {
    header("Location: login.php");
    exit();
}

$studentId = $_SESSION['user_id'];
$activePage = 'assignments';

$search = isset($_GET['search']) ? trim($_GET['search']) : '';

$perPage = 5;
$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$offset = ($page - 1) * $perPage;

if ($search !== '') {
    $countStmt = $conn->prepare("SELECT COUNT(*) as total FROM assignments WHERE title LIKE ? OR subject LIKE ?");
    $searchTerm = "%$search%";
    $countStmt->bind_param("ss", $searchTerm, $searchTerm);
} else {
    $countStmt = $conn->prepare("SELECT COUNT(*) as total FROM assignments");
}
$countStmt->execute();
$totalRows = $countStmt->get_result()->fetch_assoc()['total'];
$totalPages = max(1, ceil($totalRows / $perPage));

if ($search !== '') {
    $stmt = $conn->prepare("
        SELECT a.id, a.title, a.subject, a.due_date,
               COALESCE(s.status, 'pending') as status
        FROM assignments a
        LEFT JOIN submissions s ON s.assignment_id = a.id AND s.student_id = ?
        WHERE a.title LIKE ? OR a.subject LIKE ?
        ORDER BY a.due_date ASC
        LIMIT ? OFFSET ?
    ");
    $stmt->bind_param("issii", $studentId, $searchTerm, $searchTerm, $perPage, $offset);
} else {
    $stmt = $conn->prepare("
        SELECT a.id, a.title, a.subject, a.due_date,
               COALESCE(s.status, 'pending') as status
        FROM assignments a
        LEFT JOIN submissions s ON s.assignment_id = a.id AND s.student_id = ?
        ORDER BY a.due_date ASC
        LIMIT ? OFFSET ?
    ");
    $stmt->bind_param("iii", $studentId, $perPage, $offset);
}
$stmt->execute();
$assignments = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>My Assignments - Student Assignment System</title>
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
                <h1>My Assignments</h1>
                <div class="welcome-text">Browse all assignments here</div>
            </div>
            <div class="topbar-actions">
                <form method="GET" action="assignments.php" class="search-box">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="text" name="search" placeholder="Search..." value="<?= htmlspecialchars($search) ?>">
                </form>
                <div class="topbar-avatar"><?= strtoupper(substr($_SESSION['user_name'],0,1)) ?></div>
            </div>
        </div>

        <div class="panel">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Subject</th>
                        <th>Due Date</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($assignments->num_rows > 0): ?>
                        <?php while ($row = $assignments->fetch_assoc()): ?>
                            <tr>
                                <td><?= htmlspecialchars($row['title']) ?></td>
                                <td><?= htmlspecialchars($row['subject']) ?></td>
                                <td><?= date('d M Y', strtotime($row['due_date'])) ?></td>
                                <td><span class="badge <?= $row['status'] ?>"><?= ucfirst($row['status']) ?></span></td>
                                <td>
                                    <?php if ($row['status'] === 'pending'): ?>
                                        <a href="submit-assignment.php?id=<?= $row['id'] ?>" class="btn-table">Submit</a>
                                    <?php else: ?>
                                        <a href="my-submissions.php" class="btn-table">View</a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="5" style="text-align:center; padding:30px; color:var(--text-gray);">No assignments found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>

            <?php if ($totalPages > 1): ?>
            <div class="pagination">
                <span class="pagination-info">Showing <?= $offset + 1 ?> to <?= min($offset + $perPage, $totalRows) ?> of <?= $totalRows ?> assignments</span>
                <div class="pagination-links">
                    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                        <a href="assignments.php?page=<?= $i ?>&search=<?= urlencode($search) ?>" class="page-link <?= $i == $page ? 'active' : '' ?>"><?= $i ?></a>
                    <?php endfor; ?>
                </div>
            </div>
            <?php endif; ?>
        </div>

    </div>
</div>

</body>
</html>