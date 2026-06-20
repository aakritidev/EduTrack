<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login&logout/login.php");
    exit();
}
include_once __DIR__ . '/../login&logout/config.php';

$msg = "";
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    header('Location: students.php');
    exit();
}

$student = null;
$q = mysqli_query($conn, "SELECT * FROM students WHERE id=$id LIMIT 1");
if ($q && mysqli_num_rows($q) > 0) {
    $student = mysqli_fetch_assoc($q);
} else {
    header('Location: students.php');
    exit();
}

if (isset($_POST['submit'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $class = mysqli_real_escape_string($conn, $_POST['class']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    $update = "UPDATE students SET name='$name', email='$email', class='$class', password='$password' WHERE id=$id";
    if (mysqli_query($conn, $update)) {
        $msg = "<p style='color:green; margin-bottom:15px;'>Student updated successfully.</p>";
        // refresh student data
        $q = mysqli_query($conn, "SELECT * FROM students WHERE id=$id LIMIT 1");
        $student = mysqli_fetch_assoc($q);
    } else {
        $msg = "<p style='color:red; margin-bottom:15px;'>Error: " . mysqli_error($conn) . "</p>";
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Student - IIDE</title>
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
        <div class="table-container" style="max-width:600px;">
            <h2>Edit Student</h2>
            <?php echo $msg; ?>
            <form action="edit_student.php?id=<?php echo $id; ?>" method="POST">
                <div class="form-group">
                    <label>Full Name</label>
                    <input type="text" name="name" required value="<?php echo htmlspecialchars($student['name']); ?>">
                </div>
                <div class="form-group">
                    <label>Email Address</label>
                    <input type="email" name="email" required value="<?php echo htmlspecialchars($student['email']); ?>">
                </div>
                <div class="form-group">
                    <label>Assigned Class</label>
                    <select name="class" required>
                        <option value="">-- Select Class --</option>
                        <option value="Class 9" <?php echo ($student['class']==='Class 9')? 'selected':''; ?>>Class 9</option>
                        <option value="Class 10" <?php echo ($student['class']==='Class 10')? 'selected':''; ?>>Class 10</option>
                        <option value="Class 11" <?php echo ($student['class']==='Class 11')? 'selected':''; ?>>Class 11</option>
                        <option value="Class 12" <?php echo ($student['class']==='Class 12')? 'selected':''; ?>>Class 12</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Login Password</label>
                    <input type="text" name="password" required value="<?php echo htmlspecialchars($student['password']); ?>">
                </div>
                <button type="submit" name="submit" class="btn-submit">Save Changes</button>
                <a href="students.php" style="margin-left: 15px; color: #6b7280; text-decoration: none;">Cancel</a>
            </form>
        </div>
    </div>

</body>
</html>
