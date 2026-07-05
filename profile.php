<?php
require_once 'config/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$userId = $_SESSION['user_id'];
$role = $_SESSION['user_role'];
$activePage = 'profile';
$error = "";
$success = "";

// Fetch current user data
$stmt = $conn->prepare("SELECT name, email, department FROM users WHERE id = ?");
$stmt->bind_param("i", $userId);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (isset($_POST['update_profile'])) {
        $name = trim($_POST['name']);
        $department = trim($_POST['department']);

        if (empty($name)) {
            $error = "Name is required.";
        } else {
            $updateStmt = $conn->prepare("UPDATE users SET name = ?, department = ? WHERE id = ?");
            $updateStmt->bind_param("ssi", $name, $department, $userId);
            if ($updateStmt->execute()) {
                $_SESSION['user_name'] = $name;
                $_SESSION['user_department'] = $department;
                $success = "Profile updated successfully!";
                $user['name'] = $name;
                $user['department'] = $department;
            } else {
                $error = "Something went wrong.";
            }
        }
    }

    if (isset($_POST['change_password'])) {
        $currentPassword = $_POST['current_password'];
        $newPassword = $_POST['new_password'];
        $confirmPassword = $_POST['confirm_password'];

        $pwStmt = $conn->prepare("SELECT password FROM users WHERE id = ?");
        $pwStmt->bind_param("i", $userId);
        $pwStmt->execute();
        $pwData = $pwStmt->get_result()->fetch_assoc();

        if (!password_verify($currentPassword, $pwData['password'])) {
            $error = "Current password is incorrect.";
        } elseif (strlen($newPassword) < 6) {
            $error = "New password must be at least 6 characters.";
        } elseif ($newPassword !== $confirmPassword) {
            $error = "New passwords do not match.";
        } else {
            $hashedNew = password_hash($newPassword, PASSWORD_DEFAULT);
            $updatePwStmt = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
            $updatePwStmt->bind_param("si", $hashedNew, $userId);
            $updatePwStmt->execute();
            $success = "Password changed successfully!";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Profile - Student Assignment System</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link rel="stylesheet" href="assets/css/style.css">
<link rel="stylesheet" href="assets/css/dashboard.css">
</head>
<body>

<div class="dashboard-wrapper">

    <?php include $role == 'teacher' ? 'includes/teacher-sidebar.php' : 'includes/sidebar.php'; ?>

    <div class="main-content">

        <div class="topbar">
            <div>
                <h1>Profile</h1>
                <div class="welcome-text">Manage your account settings</div>
            </div>
            <div class="topbar-actions">
                <div class="topbar-avatar"><?= strtoupper(substr($user['name'],0,1)) ?></div>
            </div>
        </div>

        <?php if ($error): ?>
            <div class="error-msg"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="success-msg"><?= htmlspecialchars($success) ?></div>
        <?php endif; ?>

        <div class="panel" style="max-width: 600px; margin-bottom: 20px;">
            <div class="panel-header">
                <h3>Profile Information</h3>
            </div>
            <form method="POST" action="profile.php">
                <div class="form-group">
                    <label>Full Name</label>
                    <input type="text" name="name" value="<?= htmlspecialchars($user['name']) ?>" required>
                </div>

                <div class="form-group">
                    <label>Email Address</label>
                    <input type="email" value="<?= htmlspecialchars($user['email']) ?>" disabled style="opacity:0.6;">
                </div>

                <div class="form-group">
                    <label>Department</label>
                    <input type="text" name="department" value="<?= htmlspecialchars($user['department'] ?? '') ?>">
                </div>

                <div class="form-group">
                    <label>Role</label>
                    <input type="text" value="<?= ucfirst($role) ?>" disabled style="opacity:0.6;">
                </div>

                <button type="submit" name="update_profile" class="btn-primary">Update Profile</button>
            </form>
        </div>

        <div class="panel" style="max-width: 600px;">
            <div class="panel-header">
                <h3>Change Password</h3>
            </div>
            <form method="POST" action="profile.php">
                <div class="form-group">
                    <label>Current Password</label>
                    <input type="password" name="current_password" required>
                </div>

                <div class="form-group">
                    <label>New Password</label>
                    <input type="password" name="new_password" required>
                </div>

                <div class="form-group">
                    <label>Confirm New Password</label>