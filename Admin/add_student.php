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
    $class = mysqli_real_escape_string($conn, $_POST['class']);
    $password = mysqli_real_escape_string($conn, $_POST['password']); // login credentials ke liye

    if (!empty($name) && !empty($email) && !empty($class)) {
        // Query to insert data
        $insert_query = "INSERT INTO students (name, email, class, password) VALUES ('$name', '$email', '$class', '$password')";
        if (mysqli_query($conn, $insert_query)) {
            $msg = "<p style='color:green; margin-bottom:15px;'>Student Registered Successfully!</p>";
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
    <title>Add New Student - IIDE</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

    <div class="sidebar">
        <h2>IIDE 🎓</h2>
        <a href="dashboard.php">📊 Dashboard</a>
        <a href="students.php" class="active">🎓 Students</a>
        <a href="../login&logout/logout.php" class="logout-btn">🚪 Logout</a>
    </div>

    <div class="main-content">
        <div class="table-container" style="max-width: 600px;">
            <h2 style="margin-bottom: 20px;">Add New Student</h2>
            
            <?php echo $msg; ?>

            <form action="add_student.php" method="POST">
                <div class="form-group">
                    <label>Full Name</label>
                    <input type="text" name="name" required placeholder="Enter student name">
                </div>
                <div class="form-group">
                    <label>Email Address</label>
                    <input type="email" name="email" required placeholder="student@edutrack.com">
                </div>
                <div class="form-group">
                    <label>Assigned Class</label>
                    <select name="class" required>
                        <option value="">-- Select Class --</option>
                          <option value="Class 9">Class 5</option>
                        <option value="Class 10">Class 6</option>
                        <option value="Class 11">Class 7</option>
                        <option value="Class 12">Class 8</option>
                        <option value="Class 9">Class 9</option>
                        <option value="Class 10">Class 10</option>
                        <option value="Class 11">Class 11</option>
                        <option value="Class 12">Class 12</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Login Password</label>
                    <input type="password" name="password" required placeholder="Set temporary login password">
                </div>
                <button type="submit" name="submit" class="btn-submit">Register Student</button>
                <a href="students.php" style="margin-left: 15px; color: #6b7280; text-decoration: none;">Cancel</a>
            </form>
        </div>
    </div>

</body>
</html>