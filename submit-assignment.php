<?php
require_once 'config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'student') {
    header("Location: login.php");
    exit();
}

$studentId = $_SESSION['user_id'];
$studentYear = $_SESSION['user_year'];
$studentSemester = $_SESSION['user_semester'];
$activePage = 'submit';
$error = "";
$success = "";

// Get assignments matching student's year/semester (for dropdown)
$assignmentsStmt = $conn->prepare("SELECT id, title FROM assignments WHERE target_year = ? AND target_semester = ? ORDER BY due_date ASC");
$assignmentsStmt->bind_param("ii", $studentYear, $studentSemester);
$assignmentsStmt->execute();
$assignmentsList = $assignmentsStmt->get_result();

// Pre-select assignment if coming from "Submit" button on assignments.php
$preselectedId = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $assignmentId = intval($_POST['assignment_id']);
    $comments = trim($_POST['comments']);

    if (empty($assignmentId)) {
        $error = "Please select an assignment.";
    } elseif (!isset($_FILES['file']) || $_FILES['file']['error'] !== UPLOAD_ERR_OK) {
        $error = "Please upload a file.";
    } else {
        $allowedTypes = ['pdf', 'doc', 'docx', 'zip'];
        $fileName = $_FILES['file']['name'];
        $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        $fileSize = $_FILES['file']['size'];

        if (!in_array($fileExt, $allowedTypes)) {
            $error = "Only PDF, DOC, DOCX, ZIP files are allowed.";
        } elseif ($fileSize > 10 * 1024 * 1024) { // 10MB limit
            $error = "File size must be under 10MB.";
        } else {
            $newFileName = "sub_" . $studentId . "_" . $assignmentId . "_" . time() . "." . $fileExt;
            $uploadPath = "uploads/" . $newFileName;

            if (move_uploaded_file($_FILES['file']['tmp_name'], $uploadPath)) {
                // Check if a submission already exists (update) or insert new
                $checkStmt = $conn->prepare("SELECT id FROM submissions WHERE assignment_id = ? AND student_id = ?");
                $checkStmt->bind_param("ii", $assignmentId, $studentId);
                $checkStmt->execute();
                $checkStmt->store_result();

                if ($checkStmt->num_rows > 0) {
                    $updateStmt = $conn->prepare("UPDATE submissions SET file_path = ?, comments = ?, status = 'submitted', submitted_at = NOW() WHERE assignment_id = ? AND student_id = ?");
                    $updateStmt->bind_param("ssii", $uploadPath, $comments, $assignmentId, $studentId);
                    $updateStmt->execute();
                } else {
                    $insertStmt = $conn->prepare("INSERT INTO submissions (assignment_id, student_id, file_path, comments, status, submitted_at) VALUES (?, ?, ?, ?, 'submitted', NOW())");
                    $insertStmt->bind_param("iiss", $assignmentId, $studentId, $uploadPath, $comments);
                    $insertStmt->execute();
                }
                $success = "Assignment submitted successfully!";
            } else {
                $error = "File upload failed. Please try again.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Submit Assignment - Student Assignment System</title>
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
                <h1>Submit Assignment</h1>
                <div class="welcome-text">Upload your assignment here</div>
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
                <div class="success-msg"><?= htmlspecialchars($success) ?></div>
            <?php endif; ?>

            <form method="POST" action="submit-assignment.php" enctype="multipart/form-data">
                <div class="form-group">
                    <label>Select Assignment</label>
                    <select name="assignment_id" required>
                        <option value="">-- Choose Assignment --</option>
                        <?php while ($a = $assignmentsList->fetch_assoc()): ?>
                            <option value="<?= $a['id'] ?>" <?= ($preselectedId == $a['id']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($a['title']) ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>Add Comments (Optional)</label>
                    <input type="text" name="comments" placeholder="Write any comments...">
                </div>

                <div class="form-group">
                    <label>Upload File</label>
                    <div class="upload-box">
                        <input type="file" name="file" id="fileInput" accept=".pdf,.doc,.docx,.zip" required>
                        <label for="fileInput" class="upload-label">
                            <i class="fa-solid fa-file-arrow-up"></i>
                            <div>Click to upload or drag and drop</div>
                            <div class="upload-hint">PDF, DOC, DOCX, ZIP (Max. 10MB)</div>
                        </label>
                        <div id="fileNameDisplay" class="file-name-display"></div>
                    </div>
                </div>

                <button type="submit" class="btn-primary">Submit Assignment</button>
            </form>
        </div>

    </div>
</div>

<script>
const fileInput = document.getElementById('fileInput');
const fileNameDisplay = document.getElementById('fileNameDisplay');

fileInput.addEventListener('change', function() {
    if (this.files.length > 0) {
        fileNameDisplay.textContent = "Selected: " + this.files[0].name;
    }
});
</script>

</body>
</html>