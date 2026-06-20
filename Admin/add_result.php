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
    $subject = mysqli_real_escape_string($conn, $_POST['subject']);
    $marks = mysqli_real_escape_string($conn, $_POST['marks']);
    $total_marks = mysqli_real_escape_string($conn, $_POST['total_marks']);
    $exam_date = mysqli_real_escape_string($conn, $_POST['exam_date']);

    if (!empty($student_id) && !empty($subject) && !empty($marks) && !empty($total_marks) && !empty($exam_date)) {
        // Query to insert data
        $insert_query = "INSERT INTO results (student_id, subject, marks, total_marks, exam_date) VALUES ('$student_id', '$subject', '$marks', '$total_marks', '$exam_date')";
        if (mysqli_query($conn, $insert_query)) {
            $msg = "<p style='color:green; margin-bottom:15px;'>Result Added Successfully!</p>";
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
    <title>Add Result - IIDE</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

    <div class="sidebar">
        <h2>IIDE 🎓</h2>
        <a href="dashboard.php">📊 Dashboard</a>
        <a href="students.php">🎓 Students</a>
        <a href="teachers.php">👨‍🏫 Teachers</a>
        <a href="result.php" class="active">📊 Results</a>
        <a href="../login&logout/logout.php" class="logout-btn">🚪 Logout</a>
    </div>

    <div class="main-content">
        <div class="table-container" style="max-width: 600px;">
            <h2 style="margin-bottom: 20px;">Add Student Result</h2>
            
            <?php echo $msg; ?>

            <form action="add_result.php" method="POST">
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
                    <label>Subject</label>
                    <select name="subject" required>
                        <option value="">-- Select Subject --</option>
                        <option value="Mathematics">Mathematics</option>
                        <option value="English">English</option>
                        <option value="Science">Science</option>
                        <option value="Social Studies">Social Studies</option>
                        <option value="Hindi">Hindi</option>
                        <option value="Computer Science">Computer Science</option>
                    </select>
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
                <button type="submit" name="submit" class="btn-submit">Add Result</button>
                <a href="result.php" style="margin-left: 15px; color: #6b7280; text-decoration: none;">Cancel</a>
            </form>
        </div>
    </div>

</body>
</html>
