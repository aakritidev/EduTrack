<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login&logout/login.php");
    exit();
}


include_once __DIR__ . '/../login&logout/config.php';


$student_count = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM students"));
$teacher_count = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM teachers"));
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard - IIDE</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

    <div class="sidebar">
        <h2>IIDE 🎓</h2>
        <a href="dashboard.php" class="active">📊 Dashboard</a>
        <a href="students.php">🎓 Students</a>
        <a href="teachers.php">👨‍🏫 Teachers</a>
        <a href="attendance.php">📅 Attendance</a>
        <a href="fees.php">💵 Fees</a>
        <a href="result.php">📊 Results</a>
        <a href="../login&logout/logout.php" class="logout-btn">🚪 Logout</a>
    </div>

    <div class="main-content">
        <h1>Welcome Back, Admin 👋</h1>
        <p style="color: #6b7280; margin-top: 5px;">Yahan aap apne school ka poora control dekh sakte hain.</p>

        <div class="cards-grid">
            <div class="card">
                <h3>Total Students</h3>
                <p><?php echo $student_count; ?></p>
            </div>
            <div class="card">
                <h3>Total Teachers</h3>
                <p><?php echo $teacher_count; ?></p>
            </div>
            <div class="card" style="border-top-color: #10b981;">
                <h3>Active Classes</h3>
                <p>0</p>
            </div>
        </div>
    </div>

</body>
</html>