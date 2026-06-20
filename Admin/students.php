<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login&logout/login.php");
    exit();
}
include_once __DIR__ . '/../login&logout/config.php';

// Students table se data uthana
$query = "SELECT * FROM students ORDER BY id DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Students - IIDE</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

    <div class="sidebar">
        <h2>IIDE 🎓</h2>
        <a href="dashboard.php">📊 Dashboard</a>
        <a href="students.php" class="active">🎓 Students</a>
        <a href="teachers.php">👨‍🏫 Teachers</a>
        <a href="../login&logout/logout.php" class="logout-btn">🚪 Logout</a>
    </div>

    <div class="main-content">
        <div class="table-container">
            <div class="table-header">
                <h2>Manage Students Roster</h2>
                <a href="add_student.php" class="btn-add">+ Add New Student</a>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Class</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    if (mysqli_num_rows($result) > 0) {
                        // Loop chala kar har student ka row print karna
                        while($row = mysqli_fetch_assoc($result)) {
                            echo "<tr>";
                            echo "<td>" . $row['id'] . "</td>";
                            echo "<td>" . $row['name'] . "</td>";
                            echo "<td>" . $row['email'] . "</td>";
                            echo "<td>" . $row['class'] . "</td>";
                            echo "<td>
                                    <a href='edit_student.php?id=" . $row['id'] . "' class='btn-edit'>Edit</a>
                                    <a href='delete_student.php?id=" . $row['id'] . "' class='btn-delete' onclick='return confirmDelete()'>Delete</a>
                                  </td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='5' style='text-align:center;'>No records found!</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <script>
    function confirmDelete() {
        return confirm("Are you sure you want to delete this student record permanently?");
    }
    </script>

</body>
</html>