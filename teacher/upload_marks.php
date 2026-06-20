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

$userIdentifier = mysqli_real_escape_string($conn, $_SESSION['user']);
$teacher = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM teachers WHERE email='$userIdentifier' OR name='$userIdentifier' LIMIT 1"));
$subject_default = $teacher['subject'] ?? '';

$students_result = mysqli_query($conn, "SELECT id, name FROM students ORDER BY name ASC");

if (isset($_POST['submit'])) {
    $student_id = mysqli_real_escape_string($conn, $_POST['student_id']);
    $subject = mysqli_real_escape_string($conn, $_POST['subject']);
    $marks = mysqli_real_escape_string($conn, $_POST['marks']);
    $total_marks = mysqli_real_escape_string($conn, $_POST['total_marks']);
    $exam_date = mysqli_real_escape_string($conn, $_POST['exam_date']);

    if (!empty($student_id) && !empty($subject) && $marks !== '' && $total_marks !== '' && !empty($exam_date)) {
        $insert_query = "INSERT INTO results (student_id, subject, marks, total_marks, exam_date) VALUES ('$student_id', '$subject', '$marks', '$total_marks', '$exam_date')";
        if (mysqli_query($conn, $insert_query)) {
            $msg = "<p style='color:green; margin-bottom:15px;'>Marks uploaded successfully.</p>";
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
    <title>Upload Marks - IIDE</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

    <div class="sidebar">
        <h2>IIDE 🎓</h2>
        <a href="dashboard.php">🏠 Dashboard</a>
        <a href="mark_attendance.php">📅 Mark Attendance</a>
        <a href="upload_marks.php" class="active">📊 Upload Marks</a>
        <a href="../login&logout/logout.php" class="logout-btn">🚪 Logout</a>
    </div>

    <div class="main-content">
        <div class="table-container" style="max-width: 640px;">
            <h2 style="margin-bottom: 20px;">Upload Student Marks</h2>
            <?php echo $msg; ?>
            <form action="upload_marks.php" method="POST">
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
                    <label>Subject</label>
                    <input type="text" name="subject" required value="<?php echo htmlspecialchars($subject_default); ?>" placeholder="Enter subject">
                </div>
                <div class="form-group">
                    <label>Marks Obtained</label>
                    <input type="number" name="marks" step="0.01" required placeholder="Enter marks obtained">
                </div>
                <div class="form-group">
                    <label>Total Marks</label>
                    <input type="number" name="total_marks" step="0.01" required placeholder="Enter total marks" value="100">
                </div>
                <div class="form-group">
                    <label>Exam Date</label>
                    <input type="date" name="exam_date" required>
                </div>
                <button type="submit" name="submit" class="btn-submit">Upload Marks</button>
                <a href="dashboard.php" style="margin-left: 15px; color: #6b7280; text-decoration: none;">Back</a>
            </form>
        </div>
    </div>

</body>
</html>
