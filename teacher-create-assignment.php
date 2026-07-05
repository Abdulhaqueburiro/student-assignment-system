<?php
require_once 'config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'teacher') {
    header("Location: login.php");
    exit();
}

$teacherId = $_SESSION['user_id'];
$activePage = 'create';
$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = trim($_POST['title']);
    $subject = trim($_POST['subject']);
    $description = trim($_POST['description']);
    $due_date = $_POST['due_date'];
    $target_year = intval($_POST['target_year']);
    $target_semester = intval($_POST['target_semester']);

    if (empty($title) || empty($subject) || empty($due_date) || empty($target_year) || empty($target_semester)) {
        $error = "Please fill all required fields.";
    } else {
        $stmt = $conn->prepare("INSERT INTO assignments (title, subject, description, due_date, teacher_id, target_year, target_semester) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssiii", $title, $subject, $description, $due_date, $teacherId, $target_year, $target_semester);

        if ($stmt->execute()) {
            $success = "Assignment created successfully!";
        } else {
            $error = "Something went wrong. Please try again.";
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Create Assignment - Student Assignment System</title>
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
                <h1>Create Assignment</h1>
                <div class="welcome-text">Add a new assignment for students</div>
            </div>
            <div class="topbar-actions">
                <div class="topbar-avatar"><?= strtoupper(substr($_SESSION['user_name'],0,1)) ?></div>
            </div>
        </div>

        <div class="panel" style="max-width: 600px;">

            <?php if ($error): ?>
                <div class="error-msg"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div class="success-msg"><?= htmlspecialchars($success) ?> <a href="teacher-dashboard.php">Go to Dashboard</a></div>
            <?php endif; ?>

            <form method="POST" action="teacher-create-assignment.php">
                <div class="form-group">
                    <label>Assignment Title</label>
                    <input type="text" name="title" placeholder="e.g. Web Development Project" required value="<?= isset($_POST['title']) ? htmlspecialchars($_POST['title']) : '' ?>">
                </div>

                <div class="form-group">
                    <label>Subject</label>
                    <input type="text" name="subject" placeholder="e.g. Web Development" required value="<?= isset($_POST['subject']) ? htmlspecialchars($_POST['subject']) : '' ?>">
                </div>

                <div class="form-group">
                    <label>Description</label>
                    <input type="text" name="description" placeholder="Assignment details (optional)" value="<?= isset($_POST['description']) ? htmlspecialchars($_POST['description']) : '' ?>">
                </div>

                <div class="form-group">
                    <label>Due Date</label>
                    <input type="date" name="due_date" required value="<?= isset($_POST['due_date']) ? htmlspecialchars($_POST['due_date']) : '' ?>">
                </div>

                <div class="form-group">
                    <label>Target Year</label>
                    <select name="target_year" required>
                        <option value="">-- Select Year --</option>
                        <?php for ($y = 1; $y <= 4; $y++): ?>
                            <option value="<?= $y ?>" <?= (isset($_POST['target_year']) && $_POST['target_year']==$y) ? 'selected' : '' ?>>Year <?= $y ?></option>
                        <?php endfor; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>Target Semester</label>
                    <select name="target_semester" required>
                        <option value="">-- Select Semester --</option>
                        <?php for ($s = 1; $s <= 8; $s++): ?>
                            <option value="<?= $s ?>" <?= (isset($_POST['target_semester']) && $_POST['target_semester']==$s) ? 'selected' : '' ?>>Semester <?= $s ?></option>
                        <?php endfor; ?>
                    </select>
                </div>

                <button type="submit" class="btn-primary">Create Assignment</button>
            </form>
        </div>

    </div>
</div>

</body>
</html>