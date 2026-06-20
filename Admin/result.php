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

// Ensure results table exists, create minimal schema if missing to avoid fatal error
function ensureResultsTable($conn) {
    $check = "SELECT 1 FROM results LIMIT 1";
    try {
        $res = mysqli_query($conn, $check);
        return true;
    } catch (Exception $e) {
        $create = "CREATE TABLE IF NOT EXISTS results (
            id INT AUTO_INCREMENT PRIMARY KEY,
            student_id INT NOT NULL,
            subject VARCHAR(128) NOT NULL,
            marks INT NOT NULL DEFAULT 0,
            total_marks INT NOT NULL DEFAULT 0,
            exam_date DATE NOT NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
        if (mysqli_query($conn, $create)) {
            return true;
        }
        return false;
    }
}

if (!ensureResultsTable($conn)) {
    die('Unable to access or create the results table. Check database permissions.');
}

// Results table se data uthana
$query = "SELECT r.id, s.name, s.email, s.class, r.subject, r.marks, r.total_marks, r.exam_date FROM results r JOIN students s ON r.student_id = s.id ORDER BY r.exam_date DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Results - IIDE</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

    <div class="sidebar">
        <h2>IIDE 🎓</h2>
        <a href="dashboard.php">📊 Dashboard</a>
        <a href="students.php">🎓 Students</a>
        <a href="teachers.php">👨‍🏫 Teachers</a>
        <a href="attendance.php">📅 Attendance</a>
        <a href="fees.php">💵 Fees</a>
        <a href="result.php" class="active">📊 Results</a>
        <a href="../login&logout/logout.php" class="logout-btn">🚪 Logout</a>
    </div>

    <div class="main-content">
        <div class="table-container">
            <div class="table-header">
                <h2>Manage Student Results</h2>
                <a href="add_result.php" class="btn-add">+ Add Result</a>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Student Name</th>
                        <th>Email</th>
                        <th>Class</th>
                        <th>Subject</th>
                        <th>Marks</th>
                        <th>Total Marks</th>
                        <th>Exam Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    if (mysqli_num_rows($result) > 0) {
                        while($row = mysqli_fetch_assoc($result)) {
                            $percentage = ($row['marks'] / $row['total_marks']) * 100;
                            echo "<tr>";
                            echo "<td>" . $row['id'] . "</td>";
                            echo "<td>" . $row['name'] . "</td>";
                            echo "<td>" . $row['email'] . "</td>";
                            echo "<td>" . $row['class'] . "</td>";
                            echo "<td>" . $row['subject'] . "</td>";
                            echo "<td>" . $row['marks'] . "</td>";
                            echo "<td>" . $row['total_marks'] . "</td>";
                            echo "<td>" . $row['exam_date'] . "</td>";
                            echo "<td>
                                    <a href='delete_result.php?id=" . $row['id'] . "' class='btn-delete' onclick='return confirmDelete()'>Delete</a>
                                  </td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='9' style='text-align:center;'>No records found!</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <script>
    function confirmDelete() {
        return confirm("Are you sure you want to delete this result record?");
    }
    </script>

</body>
</html>
