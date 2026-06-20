<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'student') {
    header("Location: ../login&logout/login.php");
    exit();
}

include_once __DIR__ . '/../login&logout/config.php';

$email = $_SESSION['user'];
$student = null;
$sid = 0;
$q = mysqli_query($conn, "SELECT * FROM students WHERE email='" . mysqli_real_escape_string($conn, $email) . "' LIMIT 1");
if ($q && mysqli_num_rows($q) > 0) {
    $student = mysqli_fetch_assoc($q);
    $sid = $student['id'];
}

// Attendance stats
$att_total = 0;
$att_present = 0;
if ($sid) {
    $r = mysqli_query($conn, "SELECT COUNT(*) AS total FROM attendance WHERE student_id=$sid");
    $att_total = ($r) ? mysqli_fetch_assoc($r)['total'] : 0;
    $r2 = mysqli_query($conn, "SELECT COUNT(*) AS pres FROM attendance WHERE student_id=$sid AND status='Present'");
    $att_present = ($r2) ? mysqli_fetch_assoc($r2)['pres'] : 0;
}

// Recent results count
$results_count = 0;
if ($sid) {
    $rr = mysqli_query($conn, "SELECT COUNT(*) AS cnt FROM results WHERE student_id=$sid");
    $results_count = ($rr) ? mysqli_fetch_assoc($rr)['cnt'] : 0;
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Dashboard - IIDE</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

    <div class="sidebar">
        <h2>IIDE 🎓</h2>
        <a href="dashboard.php" class="active">🏠 Dashboard</a>
        <a href="attendance.php">📅 Attendance</a>
        <a href="results.php">📊 Results</a>
        <a href="fees.php">💵 Fees</a>
        <a href="../login&logout/logout.php" class="logout-btn">🚪 Logout</a>
    </div>

    <div class="main-content">
        <h1>Welcome Back, <?php echo htmlspecialchars($student['name'] ?? 'Student'); ?> 👋</h1>
        <p style="color: #6b7280; margin-top: 5px;">This is your student dashboard. Your basic details are below.</p>

        <div class="cards-grid">
            <div class="card">
                <h3>Name</h3>
                <p><?php echo htmlspecialchars($student['name'] ?? '-'); ?></p>
            </div>
            <div class="card">
                <h3>Email</h3>
                <p><?php echo htmlspecialchars($student['email'] ?? '-'); ?></p>
            </div>
            <div class="card" style="border-top-color: #10b981;">
                <h3>Class</h3>
                <p><?php echo htmlspecialchars($student['class'] ?? '-'); ?></p>
            </div>
            <div class="card">
                <h3>Attendance</h3>
                <p><?php echo (int)$att_present; ?> / <?php echo (int)$att_total; ?> Present</p>
            </div>
            <div class="card">
                <h3>Results</h3>
                <p><?php echo (int)$results_count; ?> Records</p>
            </div>
        </div>
    </div>

</body>
</html>
