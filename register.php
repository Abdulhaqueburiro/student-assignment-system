<?php
require_once 'config/db.php';

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $role = $_POST['role'];
    $department = trim($_POST['department']);
    $year = ($role === 'student' && !empty($_POST['year'])) ? intval($_POST['year']) : null;
    $semester = ($role === 'student' && !empty($_POST['semester'])) ? intval($_POST['semester']) : null;

    if (empty($name) || empty($email) || empty($password) || empty($role)) {
        $error = "Please fill all required fields.";
    } elseif ($role === 'student' && (empty($year) || empty($semester))) {
        $error = "Please select your Year and Semester.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format.";
    } elseif (strlen($password) < 6) {
        $error = "Password must be at least 6 characters.";
    } else {
        $checkStmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $checkStmt->bind_param("s", $email);
        $checkStmt->execute();
        $checkStmt->store_result();

        if ($checkStmt->num_rows > 0) {
            $error = "This email is already registered.";
        } else {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $conn->prepare("INSERT INTO users (name, email, password, role, department, year, semester) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("sssssii", $name, $email, $hashedPassword, $role, $department, $year, $semester);

            if ($stmt->execute()) {
                $success = "Registration successful! You can now login.";
            } else {
                $error = "Something went wrong. Please try again.";
            }
            $stmt->close();
        }
        $checkStmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Register - Student Assignment System</title>
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="auth-wrapper">
    <div class="auth-container">
        <div class="auth-illustration">
            <img src="assets/images/hero-illustration.svg" alt="Register" style="max-width:100%;">
        </div>
        <div class="auth-form-side">
            <h1>Create Account</h1>
            <p class="subtitle">Join Student Assignment System</p>

            <?php if ($error): ?>
                <div class="error-msg"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div class="success-msg"><?= htmlspecialchars($success) ?> <a href="login.php">Login here</a></div>
            <?php endif; ?>

            <form method="POST" action="register.php">
                <div class="form-group">
                    <label>Full Name</label>
                    <input type="text" name="name" placeholder="Enter your full name" required value="<?= isset($_POST['name']) ? htmlspecialchars($_POST['name']) : '' ?>">
                </div>

                <div class="form-group">
                    <label>Email Address</label>
                    <input type="email" name="email" placeholder="Enter your email" required value="<?= isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '' ?>">
                </div>

                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" placeholder="Enter password (min 6 chars)" required>
                </div>

                <div class="form-group">
                    <label>Department</label>
                    <select name="department" required>
                        <option value="">-- Select Department --</option>
                        <?php
                        $departments = [
                            "Artificial Intelligence", "Biomedical Engineering", "Building & Architecture",
                            "Chemical Engineering", "Chemistry", "Civil Engineering", "Civil Engineering Technology",
                            "Computer Science", "Computer Systems Engineering", "Cyber Security", "Data Science",
                            "Electrical (Automation & Control)", "Electrical Engineering", "Electronics Engineering",
                            "Energy Systems Engineering", "English", "Environmental Engineering",
                            "Food Engineering Technology", "Industrial & Manufacturing Engineering",
                            "Information Technology", "Mathematics", "Mechanical Engineering", "Physics",
                            "Software Engineering", "Telecommunications Engineering"
                        ];
                        $selectedDept = isset($_POST['department']) ? $_POST['department'] : '';
                        foreach ($departments as $dept):
                        ?>
                            <option value="<?= htmlspecialchars($dept) ?>" <?= ($selectedDept == $dept) ? 'selected' : '' ?>><?= htmlspecialchars($dept) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>Register As</label>
                    <select name="role" id="roleSelect" required onchange="toggleStudentFields()">
                        <option value="">-- Select Role --</option>
                        <option value="student" <?= (isset($_POST['role']) && $_POST['role']=='student') ? 'selected' : '' ?>>Student</option>
                        <option value="teacher" <?= (isset($_POST['role']) && $_POST['role']=='teacher') ? 'selected' : '' ?>>Teacher</option>
                    </select>
                </div>

                <div id="studentFields" style="display:none;">
                    <div class="form-group">
                        <label>Year</label>
                        <select name="year">
                            <option value="">-- Select Year --</option>
                            <?php for ($y = 1; $y <= 4; $y++): ?>
                                <option value="<?= $y ?>" <?= (isset($_POST['year']) && $_POST['year']==$y) ? 'selected' : '' ?>>Year <?= $y ?></option>
                            <?php endfor; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Semester</label>
                        <select name="semester">
                            <option value="">-- Select Semester --</option>
                            <?php for ($s = 1; $s <= 8; $s++): ?>
                                <option value="<?= $s ?>" <?= (isset($_POST['semester']) && $_POST['semester']==$s) ? 'selected' : '' ?>>Semester <?= $s ?></option>
                            <?php endfor; ?>
                        </select>
                    </div>
                </div>

                <script>
                function toggleStudentFields() {
                    const role = document.getElementById('roleSelect').value;
                    const fields = document.getElementById('studentFields');
                    fields.style.display = (role === 'student') ? 'block' : 'none';
                }
                toggleStudentFields();
                </script>

                <button type="submit" class="btn-primary">Register</button>
            </form>

            <p class="auth-footer-text">Already have an account? <a href="login.php">Login here</a></p>
        </div>
    </div>
</div>

</body>
</html>