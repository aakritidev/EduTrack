<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'teacher') {
    header("Location: ../login&logout/login.php");
    exit();
}

$configPath = __DIR__ . '/../login&logout/config.php';
if (!file_exists($configPath)) {
    die('Config file not found: ' . $configPath);
}
include_once $configPath;

$userIdentifier = mysqli_real_escape_string($conn, $_SESSION['user']);
$teacher = null;
$teacher_query = mysqli_query($conn, "SELECT * FROM teachers WHERE email='$userIdentifier' OR name='$userIdentifier' LIMIT 1");
if ($teacher_query && mysqli_num_rows($teacher_query) > 0) {
    $teacher = mysqli_fetch_assoc($teacher_query);
}

$student_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS cnt FROM students"))['cnt'] ?? 0;
$attendance_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS cnt FROM attendance"))['cnt'] ?? 0;
$results_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS cnt FROM results"))['cnt'] ?? 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Teacher Dashboard - IIDE</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

    <div class="sidebar">
        <h2>IIDE 🎓</h2>
        <a href="dashboard.php" class="active">🏠 Dashboard</a>
        <a href="mark_attendance.php">📅 Mark Attendance</a>
        <a href="upload_marks.php">📊 Upload Marks</a>
        <a href="../login&logout/logout.php" class="logout-btn">🚪 Logout</a>
    </div>

    <div class="main-content">
        <h1>Welcome, <?php echo htmlspecialchars($teacher['name'] ?? 'Teacher'); ?> 👋</h1>
        <p style="color: #6b7280; margin-top: 5px;">This is your teacher dashboard. Use the links to mark attendance or upload marks.</p>

        <div class="cards-grid">
            <div class="card">
                <h3>Your Name</h3>
                <p><?php echo htmlspecialchars($teacher['name'] ?? '-'); ?></p>
            </div>
            <div class="card">
                <h3>Email</h3>
                <p><?php echo htmlspecialchars($teacher['email'] ?? '-'); ?></p>
            </div>
            <div class="card" style="border-top-color: #10b981;">
                <h3>Subject</h3>
                <p><?php echo htmlspecialchars($teacher['subject'] ?? '-'); ?></p>
            </div>
            <div class="card">
                <h3>Total Students</h3>
                <p><?php echo (int)$student_count; ?></p>
            </div>
            <div class="card">
                <h3>Attendance Records</h3>
                <p><?php echo (int)$attendance_count; ?></p>
            </div>
            <div class="card">
                <h3>Result Entries</h3>
                <p><?php echo (int)$results_count; ?></p>
            </div>
        </div>
    </div>

</body>
</html>
