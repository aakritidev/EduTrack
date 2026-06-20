<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login&logout/login.php");
    exit();
}
include_once __DIR__ . '/../login&logout/config.php';

$msg = "";

// Get all students for dropdown
$students_query = "SELECT id, name FROM students ORDER BY name ASC";
$students_result = mysqli_query($conn, $students_query);

// Form Submission Code
if (isset($_POST['submit'])) {
    $student_id = mysqli_real_escape_string($conn, $_POST['student_id']);
    $attendance_date = mysqli_real_escape_string($conn, $_POST['attendance_date']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);

    if (!empty($student_id) && !empty($attendance_date) && !empty($status)) {
        // Query to insert data
        $insert_query = "INSERT INTO attendance (student_id, attendance_date, status) VALUES ('$student_id', '$attendance_date', '$status')";
        if (mysqli_query($conn, $insert_query)) {
            $msg = "<p style='color:green; margin-bottom:15px;'>Attendance Marked Successfully!</p>";
        } else {
            $msg = "<p style='color:red; margin-bottom:15px;'>Error: " . mysqli_error($conn) . "</p>";
        }
    } else {
        $msg = "<p style='color:red; margin-bottom:15px;'>Please fill all mandatory fields.</p>";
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
        <a href="dashboard.php">📊 Dashboard</a>
        <a href="students.php">🎓 Students</a>
        <a href="teachers.php">👨‍🏫 Teachers</a>
        <a href="attendance.php" class="active">📅 Attendance</a>
        <a href="../login&logout/logout.php" class="logout-btn">🚪 Logout</a>
    </div>

    <div class="main-content">
        <div class="table-container" style="max-width: 600px;">
            <h2 style="margin-bottom: 20px;">Mark Student Attendance</h2>
            
            <?php echo $msg; ?>

            <form action="add_attendance.php" method="POST">
                <div class="form-group">
                    <label>Student Name</label>
                    <select name="student_id" required>
                        <option value="">-- Select Student --</option>
                        <?php 
                        while($student = mysqli_fetch_assoc($students_result)) {
                            echo "<option value='" . $student['id'] . "'>" . $student['name'] . "</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Attendance Date</label>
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
                <a href="attendance.php" style="margin-left: 15px; color: #6b7280; text-decoration: none;">Cancel</a>
            </form>
        </div>
    </div>

</body>
</html>
