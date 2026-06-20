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

// Ensure attendance table exists, create minimal schema if missing to avoid fatal error
function ensureAttendanceTable($conn) {
    // check existence
    $check = "SELECT 1 FROM attendance LIMIT 1";
    try {
        $res = mysqli_query($conn, $check);
        return true;
    } catch (Exception $e) {
        // try to create the table with a minimal schema
        $create = "CREATE TABLE IF NOT EXISTS attendance (
            id INT AUTO_INCREMENT PRIMARY KEY,
            student_id INT NOT NULL,
            attendance_date DATE NOT NULL,
            status VARCHAR(32) NOT NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
        if (mysqli_query($conn, $create)) {
            return true;
        }
        return false;
    }
}

if (!ensureAttendanceTable($conn)) {
    die('Unable to access or create the attendance table. Check database permissions.');
}

// Attendance table se data uthana
$query = "SELECT a.id, s.name, s.email, a.attendance_date, a.status FROM attendance a JOIN students s ON a.student_id = s.id ORDER BY a.attendance_date DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Attendance - IIDE</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

    <div class="sidebar">
        <h2>IIDE 🎓</h2>
        <a href="dashboard.php">📊 Dashboard</a>
        <a href="students.php">🎓 Students</a>
        <a href="teachers.php">👨‍🏫 Teachers</a>
        <a href="attendance.php" class="active">📅 Attendance</a>
        <a href="fees.php">💵 Fees</a>
        <a href="result.php">📊 Results</a>
        <a href="../login&logout/logout.php" class="logout-btn">🚪 Logout</a>
    </div>

    <div class="main-content">
        <div class="table-container">
            <div class="table-header">
                <h2>Manage Attendance Records</h2>
                <a href="add_attendance.php" class="btn-add">+ Mark Attendance</a>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Student Name</th>
                        <th>Email</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    if (mysqli_num_rows($result) > 0) {
                        while($row = mysqli_fetch_assoc($result)) {
                            $status_class = $row['status'] == 'Present' ? 'present' : 'absent';
                            echo "<tr>";
                            echo "<td>" . $row['id'] . "</td>";
                            echo "<td>" . $row['name'] . "</td>";
                            echo "<td>" . $row['email'] . "</td>";
                            echo "<td>" . $row['attendance_date'] . "</td>";
                            echo "<td><span class='status-badge $status_class'>" . $row['status'] . "</span></td>";
                            echo "<td>
                                    <a href='delete_attendance.php?id=" . $row['id'] . "' class='btn-delete' onclick='return confirmDelete()'>Delete</a>
                                  </td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='6' style='text-align:center;'>No records found!</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <script>
    function confirmDelete() {
        return confirm("Are you sure you want to delete this attendance record?");
    }
    </script>

</body>
</html>
