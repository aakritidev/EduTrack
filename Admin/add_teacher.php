<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login&logout/login.php");
    exit();
}
include_once __DIR__ . '/../login&logout/config.php';

$msg = "";

// Form Submission Code
if (isset($_POST['submit'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $subject = mysqli_real_escape_string($conn, $_POST['subject']);
    $password = mysqli_real_escape_string($conn, $_POST['password']); // login credentials ke liye

    if (!empty($name) && !empty($email) && !empty($subject)) {
        // Query to insert data
        $insert_query = "INSERT INTO teachers (name, email, subject, password) VALUES ('$name', '$email', '$subject', '$password')";
        if (mysqli_query($conn, $insert_query)) {
            $msg = "<p style='color:green; margin-bottom:15px;'>Teacher Registered Successfully!</p>";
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
    <title>Add New Teacher - IIDE</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

    <div class="sidebar">
        <h2>IIDE 🎓</h2>
        <a href="dashboard.php">📊 Dashboard</a>
        <a href="teachers.php" class="active">👨‍🏫 Teachers</a>
        <a href="../login&logout/logout.php" class="logout-btn">🚪 Logout</a>
    </div>

    <div class="main-content">
        <div class="table-container" style="max-width: 600px;">
            <h2 style="margin-bottom: 20px;">Onboard New Teacher</h2>
            
            <?php echo $msg; ?>

            <form action="add_teacher.php" method="POST">
                <div class="form-group">
                    <label>Full Name</label>
                    <input type="text" name="name" required placeholder="Enter teacher name">
                </div>
                <div class="form-group">
                    <label>Email Address</label>
                    <input type="email" name="email" required placeholder="teacher@edutrack.com">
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
                        <option value="Physical Education">Physical Education</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Login Password</label>
                    <input type="password" name="password" required placeholder="Set temporary login password">
                </div>
                <button type="submit" name="submit" class="btn-submit">Register Teacher</button>
                <a href="teachers.php" style="margin-left: 15px; color: #6b7280; text-decoration: none;">Cancel</a>
            </form>
        </div>
    </div>

</body>
</html>
