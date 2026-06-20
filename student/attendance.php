<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'student') {
    header("Location: ../login&logout/login.php");
    exit();
}

include_once __DIR__ . '/../login&logout/config.php';

$email = $_SESSION['user'];
$sid = 0;
$sq = mysqli_query($conn, "SELECT id FROM students WHERE email='" . mysqli_real_escape_string($conn, $email) . "' LIMIT 1");
if ($sq && mysqli_num_rows($sq) > 0) {
    $sid = mysqli_fetch_assoc($sq)['id'];
}

$attendance = [];
if ($sid) {
    $res = mysqli_query($conn, "SELECT attendance_date, status FROM attendance WHERE student_id=$sid ORDER BY attendance_date DESC");
    if ($res) {
        while ($row = mysqli_fetch_assoc($res)) $attendance[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Your Attendance - IIDE</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

    <div class="sidebar">
        <h2>IIDE 🎓</h2>
        <a href="dashboard.php">🏠 Dashboard</a>
        <a href="attendance.php" class="active">📅 Attendance</a>
        <a href="results.php">📊 Results</a>
        <a href="fees.php">💵 Fees</a>
        <a href="../login&logout/logout.php" class="logout-btn">🚪 Logout</a>
    </div>

    <div class="main-content">
        <h2>Your Attendance</h2>
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($attendance) > 0) {
                        foreach ($attendance as $a) {
                            $cls = ($a['status'] === 'Present') ? 'present' : 'absent';
                            echo "<tr><td>" . $a['attendance_date'] . "</td><td><span class='status-badge $cls'>" . $a['status'] . "</span></td></tr>";
                        }
                    } else {
                        echo "<tr><td colspan='2' style='text-align:center;'>No attendance records found.</td></tr>";
                    } ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>
