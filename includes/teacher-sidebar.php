<?php
$userName = $_SESSION['user_name'] ?? 'Guest';
$userDept = $_SESSION['user_department'] ?? '';
?>
<div class="sidebar">
    <div class="sidebar-logo">
        <div class="logo-icon"><i class="fa-solid fa-graduation-cap"></i></div>
        <div>
            <div class="logo-title">Student</div>
            <div class="logo-subtitle">Assignment System</div>
        </div>
    </div>

    <nav class="sidebar-nav">
        <a href="teacher-dashboard.php" class="nav-item <?= $activePage=='dashboard' ? 'active' : '' ?>">
            <span class="nav-icon"><i class="fa-solid fa-chart-simple"></i></span> Dashboard
        </a>
        <a href="teacher-create-assignment.php" class="nav-item <?= $activePage=='create' ? 'active' : '' ?>">
            <span class="nav-icon"><i class="fa-solid fa-plus"></i></span> Create Assignment
        </a>
        <a href="teacher-submissions.php" class="nav-item <?= $activePage=='submissions' ? 'active' : '' ?>">
            <span class="nav-icon"><i class="fa-solid fa-folder-open"></i></span> Submissions
        </a>
        <a href="profile.php" class="nav-item <?= $activePage=='profile' ? 'active' : '' ?>">
            <span class="nav-icon"><i class="fa-solid fa-user"></i></span> Profile
        </a>
        <a href="logout.php" class="nav-item">
            <span class="nav-icon"><i class="fa-solid fa-right-from-bracket"></i></span> Logout
        </a>
    </nav>

    <div class="sidebar-user">
        <div class="user-avatar"><?= strtoupper(substr($userName, 0, 1)) ?></div>
        <div>
            <div class="user-name"><?= htmlspecialchars($userName) ?></div>
            <div class="user-dept"><?= htmlspecialchars($userDept ?: 'Teacher') ?></div>
        </div>
    </div>
</div>