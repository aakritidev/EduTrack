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

$results = [];
if ($sid) {
    $res = mysqli_query($conn, "SELECT subject, marks, total_marks, exam_date FROM results WHERE student_id=$sid ORDER BY exam_date DESC");
    if ($res) {
        while ($row = mysqli_fetch_assoc($res)) $results[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Your Results - IIDE</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

    <div class="sidebar">
        <h2>IIDE 🎓</h2>
        <a href="dashboard.php">🏠 Dashboard</a>
        <a href="attendance.php">📅 Attendance</a>
        <a href="results.php" class="active">📊 Results</a>
        <a href="fees.php">💵 Fees</a>
        <a href="../login&logout/logout.php" class="logout-btn">🚪 Logout</a>
    </div>

    <div class="main-content">
        <h2>Your Results</h2>
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Exam Date</th>
                        <th>Subject</th>
                        <th>Marks</th>
                        <th>Total</th>
                        <th>Percentage</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($results) > 0) {
                        foreach ($results as $r) {
                            $percent = $r['total_marks'] > 0 ? round(($r['marks'] / $r['total_marks']) * 100, 2) : 0;
                            echo "<tr><td>" . $r['exam_date'] . "</td><td>" . htmlspecialchars($r['subject']) . "</td><td>" . $r['marks'] . "</td><td>" . $r['total_marks'] . "</td><td>" . $percent . "%</td></tr>";
                        }
                    } else {
                        echo "<tr><td colspan='5' style='text-align:center;'>No result records found.</td></tr>";
                    } ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>
