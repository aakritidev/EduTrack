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
    $amount = mysqli_real_escape_string($conn, $_POST['amount']);
    $payment_date = mysqli_real_escape_string($conn, $_POST['payment_date']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);

    if (!empty($student_id) && !empty($amount) && !empty($payment_date) && !empty($status)) {
        // Query to insert data
        $insert_query = "INSERT INTO fees (student_id, amount, payment_date, status) VALUES ('$student_id', '$amount', '$payment_date', '$status')";
        if (mysqli_query($conn, $insert_query)) {
            $msg = "<p style='color:green; margin-bottom:15px;'>Fee Record Added Successfully!</p>";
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
    <title>Add Fee Record - IIDE</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

    <div class="sidebar">
        <h2>IIDE 🎓</h2>
        <a href="dashboard.php">📊 Dashboard</a>
        <a href="students.php">🎓 Students</a>
        <a href="teachers.php">👨‍🏫 Teachers</a>
        <a href="fees.php" class="active">💵 Fees</a>
        <a href="../login&logout/logout.php" class="logout-btn">🚪 Logout</a>
    </div>

    <div class="main-content">
        <div class="table-container" style="max-width: 600px;">
            <h2 style="margin-bottom: 20px;">Add Fee Record</h2>
            
            <?php echo $msg; ?>

            <form action="add_fees.php" method="POST">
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
                    <label>Amount (₹)</label>
                    <input type="number" name="amount" step="0.01" required placeholder="Enter amount">
                </div>
                <div class="form-group">
                    <label>Payment Date</label>
                    <input type="date" name="payment_date" required>
                </div>
                <div class="form-group">
                    <label>Status</label>
                    <select name="status" required>
                        <option value="">-- Select Status --</option>
                        <option value="Paid">Paid</option>
                        <option value="Pending">Pending</option>
                    </select>
                </div>
                <button type="submit" name="submit" class="btn-submit">Add Fee Record</button>
                <a href="fees.php" style="margin-left: 15px; color: #6b7280; text-decoration: none;">Cancel</a>
            </form>
        </div>
    </div>

</body>
</html>
