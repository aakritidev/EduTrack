<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login&logout/login.php");
    exit();
}
$configPath = __DIR__ . '/../login&logout/config.php';
if (!file_exists($configPath)) {
    die('Config file not found: ' . $configPath);
}
include_once $configPath;

// Ensure fees table exists, create minimal schema if missing to avoid fatal error
function ensureFeesTable($conn) {
    $check = "SELECT 1 FROM fees LIMIT 1";
    try {
        $res = mysqli_query($conn, $check);
        return true;
    } catch (Exception $e) {
        $create = "CREATE TABLE IF NOT EXISTS fees (
            id INT AUTO_INCREMENT PRIMARY KEY,
            student_id INT NOT NULL,
            amount DECIMAL(10,2) NOT NULL DEFAULT 0.00,
            payment_date DATE NOT NULL,
            status VARCHAR(32) NOT NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
        if (mysqli_query($conn, $create)) {
            return true;
        }
        return false;
    }
}

if (!ensureFeesTable($conn)) {
    die('Unable to access or create the fees table. Check database permissions.');
}

// Fees table se data uthana
$query = "SELECT f.id, s.name, s.email, s.class, f.amount, f.payment_date, f.status FROM fees f JOIN students s ON f.student_id = s.id ORDER BY f.payment_date DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Fees - IIDE</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

    <div class="sidebar">
        <h2>IIDE 🎓</h2>
        <a href="dashboard.php">📊 Dashboard</a>
        <a href="students.php">🎓 Students</a>
        <a href="teachers.php">👨‍🏫 Teachers</a>
        <a href="attendance.php">📅 Attendance</a>
        <a href="fees.php" class="active">💵 Fees</a>
        <a href="result.php">📊 Results</a>
        <a href="../login&logout/logout.php" class="logout-btn">🚪 Logout</a>
    </div>

    <div class="main-content">
        <div class="table-container">
            <div class="table-header">
                <h2>Manage Fees & Payments</h2>
                <a href="add_fees.php" class="btn-add">+ Add Fee Record</a>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Student Name</th>
                        <th>Email</th>
                        <th>Class</th>
                        <th>Amount</th>
                        <th>Payment Date</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    if (mysqli_num_rows($result) > 0) {
                        while($row = mysqli_fetch_assoc($result)) {
                            $status_class = $row['status'] == 'Paid' ? 'paid' : 'pending';
                            echo "<tr>";
                            echo "<td>" . $row['id'] . "</td>";
                            echo "<td>" . $row['name'] . "</td>";
                            echo "<td>" . $row['email'] . "</td>";
                            echo "<td>" . $row['class'] . "</td>";
                            echo "<td>₹" . $row['amount'] . "</td>";
                            echo "<td>" . $row['payment_date'] . "</td>";
                            echo "<td><span class='status-badge $status_class'>" . $row['status'] . "</span></td>";
                            echo "<td>
                                    <a href='delete_fees.php?id=" . $row['id'] . "' class='btn-delete' onclick='return confirmDelete()'>Delete</a>
                                  </td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='8' style='text-align:center;'>No records found!</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <script>
    function confirmDelete() {
        return confirm("Are you sure you want to delete this fee record?");
    }
    </script>

</body>
</html>
