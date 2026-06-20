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

$fees = [];
if ($sid) {
    $res = mysqli_query($conn, "SELECT amount, payment_date, status FROM fees WHERE student_id=$sid ORDER BY payment_date DESC");
    if ($res) {
        while ($row = mysqli_fetch_assoc($res)) $fees[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Your Fees - IIDE</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

    <div class="sidebar">
        <h2>IIDE 🎓</h2>
        <a href="dashboard.php">🏠 Dashboard</a>
        <a href="attendance.php">📅 Attendance</a>
        <a href="results.php">📊 Results</a>
        <a href="fees.php" class="active">💵 Fees</a>
        <a href="../login&logout/logout.php" class="logout-btn">🚪 Logout</a>
    </div>

    <div class="main-content">
        <h2>Your Fees & Payments</h2>
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Payment Date</th>
                        <th>Amount</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($fees) > 0) {
                        foreach ($fees as $f) {
                            $cls = ($f['status'] === 'Paid') ? 'paid' : 'pending';
                            echo "<tr><td>" . $f['payment_date'] . "</td><td>₹" . $f['amount'] . "</td><td><span class='status-badge $cls'>" . $f['status'] . "</span></td></tr>";
                        }
                    } else {
                        echo "<tr><td colspan='3' style='text-align:center;'>No fee records found.</td></tr>";
                    } ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>
