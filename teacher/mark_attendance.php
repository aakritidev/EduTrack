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

$msg = "";

$students_result = mysqli_query($conn, "SELECT id, name FROM students ORDER BY name ASC");

if (isset($_POST['submit'])) {
    $student_id = mysqli_real_escape_string($conn, $_POST['student_id']);
    $attendance_date = mysqli_real_escape_string($conn, $_POST['attendance_date']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);

    if (!empty($student_id) && !empty($attendance_date) && !empty($status)) {
        $insert_query = "INSERT INTO attendance (student_id, attendance_date, status) VALUES ('$student_id', '$attendance_date', '$status')";
        if (mysqli_query($conn, $insert_query)) {
            $msg = "<p style='color:green; margin-bottom:15px;'>Attendance marked successfully.</p>";
        } else {
            $msg = "<p style='color:red; margin-bottom:15px;'>Error: " . mysqli_error($conn) . "</p>";
        }
    } else {
        $msg = "<p style='color:red; margin-bottom:15px;'>Please fill all fields.</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Mark Attendance - IIDE</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

    <div class="sidebar">
        <h2>IIDE 🎓</h2>
        <a href="dashboard.php">🏠 Dashboard</a>
        <a href="mark_attendance.php" class="active">📅 Mark Attendance</a>
        <a href="upload_marks.php">📊 Upload Marks</a>
        <a href="../login&logout/logout.php" class="logout-btn">🚪 Logout</a>
    </div>

    <div class="main-content">
        <div class="table-container" style="max-width: 640px;">
            <h2 style="margin-bottom: 20px;">Mark Student Attendance</h2>
            <?php echo $msg; ?>
            <form action="mark_attendance.php" method="POST">
                <div class="form-group">
                    <label>Student</label>
                    <select name="student_id" required>
                        <option value="">-- Select Student --</option>
                        <?php while ($student = mysqli_fetch_assoc($students_result)) {
                            echo "<option value='" . $student['id'] . "'>" . htmlspecialchars($student['name']) . "</option>";
                        } ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Date</label>
                    <input type="date" name="attendance_date" required>
                </div>
                <div class="form-group">
                    <label>Status</label>
                    <select name="status" required>
                        <option value="">-- Select Status --</option>
                        <option value="Present">Present</option>
                        <option value="Absent">Absent</option>
                        <option value="Leave">Leave</option>
                    </select>
                </div>
                <button type="submit" name="submit" class="btn-submit">Mark Attendance</button>
                <a href="dashboard.php" style="margin-left: 15px; color: #6b7280; text-decoration: none;">Back</a>
            </form>
        </div>
    </div>

</body>
</html>
