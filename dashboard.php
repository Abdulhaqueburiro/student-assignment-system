<?php
require_once 'config/db.php';

// Protect page - only logged in students can access
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'student') {
    header("Location: login.php");
    exit();
}

$studentId = $_SESSION['user_id'];
$studentYear = $_SESSION['user_year'];
$studentSemester = $_SESSION['user_semester'];
$activePage = 'dashboard';

// Stats: Total Assignments (only for this student's year/semester)
$totalStmt = $conn->prepare("SELECT COUNT(*) as total FROM assignments WHERE target_year = ? AND target_semester = ?");
$totalStmt->bind_param("ii", $studentYear, $studentSemester);
$totalStmt->execute();
$totalAssignments = $totalStmt->get_result()->fetch_assoc()['total'];

// Stats: Submitted count
$submittedStmt = $conn->prepare("SELECT COUNT(*) as total FROM submissions WHERE student_id = ? AND status IN ('submitted','graded')");
$submittedStmt->bind_param("i", $studentId);
$submittedStmt->execute();
$submittedCount = $submittedStmt->get_result()->fetch_assoc()['total'];

// Stats: Pending count
$pendingCount = $totalAssignments - $submittedCount;
if ($pendingCount < 0) $pendingCount = 0;

// Stats: Latest Grade
$gradeStmt = $conn->prepare("SELECT grade FROM submissions WHERE student_id = ? AND grade IS NOT NULL");
$gradeStmt->bind_param("i", $studentId);
$gradeStmt->execute();
$grades = $gradeStmt->get_result();
$gradeDisplay = "N/A";
if ($grades->num_rows > 0) {
    $gradeRow = $grades->fetch_assoc();
    $gradeDisplay = $gradeRow['grade'];
}

// Recent Assignments
$recentStmt = $conn->prepare("
    SELECT a.id, a.title, a.due_date, 
           COALESCE(s.status, 'pending') as status
    FROM assignments a
    LEFT JOIN submissions s ON s.assignment_id = a.id AND s.student_id = ?
    WHERE a.target_year = ? AND a.target_semester = ?
    ORDER BY a.due_date ASC
    LIMIT 4
");
$recentStmt->bind_param("iii", $studentId, $studentYear, $studentSemester);
$recentStmt->execute();
$recentAssignments = $recentStmt->get_result();

// Deadlines for calendar
$deadlineStmt = $conn->prepare("SELECT due_date FROM assignments WHERE target_year = ? AND target_semester = ?");
$deadlineStmt->bind_param("ii", $studentYear, $studentSemester);
$deadlineStmt->execute();
$deadlineResult = $deadlineStmt->get_result();
$deadlineDays = [];
while ($row = $deadlineResult->fetch_assoc()) {
    $deadlineDays[] = date('Y-m-d', strtotime($row['due_date']));
}
$deadlineDaysJson = json_encode($deadlineDays);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Dashboard - Student Assignment System</title>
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
                <h1>Dashboard</h1>
                <div class="welcome-text">Welcome back, <?= htmlspecialchars($_SESSION['user_name']) ?>!</div>
            </div>
            <div class="topbar-actions">
                <div class="search-box">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="text" placeholder="Search...">
                </div>
                <div class="icon-btn">
                    <i class="fa-solid fa-bell"></i>
                    <span class="dot"></span>
                </div>
                <div class="topbar-avatar"><?= strtoupper(substr($_SESSION['user_name'],0,1)) ?></div>
            </div>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-card-top">
                    <div class="stat-icon blue"><i class="fa-solid fa-list-check"></i></div>
                </div>
                <div class="stat-value"><?= $totalAssignments ?></div>
                <div class="stat-label">Total Assignments</div>
                <a href="assignments.php" class="stat-link">View all →</a>
            </div>

            <div class="stat-card">
                <div class="stat-card-top">
                    <div class="stat-icon green"><i class="fa-solid fa-circle-check"></i></div>
                </div>
                <div class="stat-value"><?= $submittedCount ?></div>
                <div class="stat-label">Submitted</div>
                <a href="my-submissions.php" class="stat-link">View all →</a>
            </div>

            <div class="stat-card">
                <div class="stat-card-top">
                    <div class="stat-icon yellow"><i class="fa-solid fa-clock"></i></div>
                </div>
                <div class="stat-value"><?= $pendingCount ?></div>
                <div class="stat-label">Pending</div>
                <a href="assignments.php" class="stat-link">View all →</a>
            </div>

            <div class="stat-card">
                <div class="stat-card-top">
                    <div class="stat-icon purple"><i class="fa-solid fa-award"></i></div>
                </div>
                <div class="stat-value"><?= htmlspecialchars($gradeDisplay) ?></div>
                <div class="stat-label">Latest Grade</div>
                <a href="my-submissions.php" class="stat-link">View all →</a>
            </div>
        </div>

        <div class="content-row">

            <div class="panel">
                <div class="panel-header">
                    <h3>Recent Assignments</h3>
                </div>

                <?php if ($recentAssignments->num_rows > 0): ?>
                    <?php while ($row = $recentAssignments->fetch_assoc()): ?>
                        <div class="assignment-row">
                            <div class="assignment-left">
                                <div class="assignment-icon"><i class="fa-solid fa-file-lines"></i></div>
                                <div>
                                    <div class="assignment-title"><?= htmlspecialchars($row['title']) ?></div>
                                    <div class="assignment-due">Due: <?= date('d M Y', strtotime($row['due_date'])) ?></div>
                                </div>
                            </div>
                            <span class="badge <?= $row['status'] ?>"><?= ucfirst($row['status']) ?></span>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="empty-state">No assignments yet.</div>
                <?php endif; ?>
            </div>

            <div class="panel">
                <div class="panel-header">
                    <h3>Upcoming Deadlines</h3>
                    <div class="calendar-nav">
                        <button id="prevMonth"><i class="fa-solid fa-chevron-left"></i></button>
                        <div class="calendar-month-label" id="monthLabel"></div>
                        <button id="nextMonth"><i class="fa-solid fa-chevron-right"></i></button>
                    </div>
                </div>
                <div class="calendar-grid" id="calendarGrid"></div>
            </div>

        </div>

    </div>
</div>

<script>
const deadlineDays = <?= $deadlineDaysJson ?>;
let currentDate = new Date();

const dayLabels = ['Su','Mo','Tu','We','Th','Fr','Sa'];
const monthNames = ['January','February','March','April','May','June','July','August','September','October','November','December'];

function renderCalendar() {
    const grid = document.getElementById('calendarGrid');
    const monthLabel = document.getElementById('monthLabel');
    grid.innerHTML = '';

    const year = currentDate.getFullYear();
    const month = currentDate.getMonth();

    monthLabel.textContent = monthNames[month] + ' ' + year;

    dayLabels.forEach(d => {
        const el = document.createElement('div');
        el.className = 'day-label';
        el.textContent = d;
        grid.appendChild(el);
    });

    const firstDay = new Date(year, month, 1).getDay();
    const daysInMonth = new Date(year, month + 1, 0).getDate();
    const daysInPrevMonth = new Date(year, month, 0).getDate();

    const todayStr = new Date().toISOString().slice(0,10);

    for (let i = firstDay - 1; i >= 0; i--) {
        const el = document.createElement('div');
        el.className = 'calendar-day other-month';
        el.textContent = daysInPrevMonth - i;
        grid.appendChild(el);
    }

    for (let d = 1; d <= daysInMonth; d++) {
        const el = document.createElement('div');
        const dateStr = year + '-' + String(month+1).padStart(2,'0') + '-' + String(d).padStart(2,'0');
        el.className = 'calendar-day';
        el.textContent = d;

        if (dateStr === todayStr) {
            el.classList.add('today');
        } else if (deadlineDays.includes(dateStr)) {
            el.classList.add('has-deadline');
        }
        grid.appendChild(el);
    }

    const totalCells = firstDay + daysInMonth;
    const remaining = (7 - (totalCells % 7)) % 7;
    for (let d = 1; d <= remaining; d++) {
        const el = document.createElement('div');
        el.className = 'calendar-day other-month';
        el.textContent = d;
        grid.appendChild(el);
    }
}

document.getElementById('prevMonth').addEventListener('click', () => {
    currentDate.setMonth(currentDate.getMonth() - 1);
    renderCalendar();
});

document.getElementById('nextMonth').addEventListener('click', () => {
    currentDate.setMonth(currentDate.getMonth() + 1);
    renderCalendar();
});

renderCalendar();
</script>

</body>
</html>