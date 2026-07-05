<?php
// This file expects $activePage variable to be set before including
// e.g. $activePage = 'dashboard';
$userName = $_SESSION['user_name'] ?? 'Guest';
$userDept = $_SESSION['user_department'] ?? '';
$userRole = $_SESSION['user_role'] ?? 'student';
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
        <a href="dashboard.php" class="nav-item <?= $activePage=='dashboard' ? 'active' : '' ?>">
            <span class="nav-icon"><i class="fa-solid fa-chart-simple"></i></span> Dashboard
        </a>
        <a href="assignments.php" class="nav-item <?= $activePage=='assignments' ? 'active' : '' ?>">
            <span class="nav-icon"><i class="fa-solid fa-file-lines"></i></span> My Assignments
        </a>
        <a href="submit-assignment.php" class="nav-item <?= $activePage=='submit' ? 'active' : '' ?>">
            <span class="nav-icon"><i class="fa-solid fa-cloud-arrow-up"></i></span> Submit Assignment
        </a>
        <a href="my-submissions.php" class="nav-item <?= $activePage=='submissions' ? 'active' : '' ?>">
            <span class="nav-icon"><i class="fa-solid fa-folder-open"></i></span> My Submissions
        </a>
        <a href="notifications.php" class="nav-item <?= $activePage=='notifications' ? 'active' : '' ?>">
            <span class="nav-icon"><i class="fa-solid fa-bell"></i></span> Notifications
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
            <div class="user-dept"><?= htmlspecialchars($userDept ?: 'Computer Science') ?></div>
        </div>
    </div>
</div>