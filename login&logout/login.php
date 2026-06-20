<?php
include_once __DIR__ . '/config.php';
session_start();

$error = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user = $_POST['username'];
    $pass = $_POST['password'];
    $role=$_POST['role'];

if($role=="admin"){

    $sql = "SELECT * FROM admin
            WHERE username='$user'
            AND password='$pass'";

    $redirect = "../Admin/dashboard.php";
}

else if($role=="teacher"){

    $u = mysqli_real_escape_string($conn, $user);
    $p = mysqli_real_escape_string($conn, $pass);
    $sql = "SELECT * FROM teachers
            WHERE (email='$u' OR name='$u')
            AND password='$p'";

    $redirect = "../teacher/dashboard.php";
}

else if($role=="student"){

    $u = mysqli_real_escape_string($conn, $user);
    $p = mysqli_real_escape_string($conn, $pass);
    $sql = "SELECT * FROM students
            WHERE (email='$u' OR name='$u')
            AND password='$p'";

    $redirect = "../student/dashboard.php";
}
   
    $result = mysqli_query($conn, $sql);
    if (mysqli_num_rows($result) == 1) {
        $row = mysqli_fetch_assoc($result);
        if ($role === 'teacher' || $role === 'student') {
            $_SESSION['user'] = $row['email'];
        } else {
            $_SESSION['user'] = $user;
        }
        $_SESSION['role'] = $role;
        header("Location: $redirect");
    } else {
        $error = 'Invalid username or password';
    }
}
?>

<!DOCTYPE html>
<html lang="en"> 
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IIDE - Login</title>
    <link rel="stylesheet" href="login.css">
<script> 
function setRole(r, btn) {
    document.getElementById('role').value = r;
    document.querySelectorAll('.role-btn').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
   
}
</script>

</head>
<body>
<div class="login-wrapper">
    <div class="login-box">

        <h1>🏫 
          IIDE
        </h1>
        <p class="subtitle">School Management System</p>

        <?php if ($error != '') { ?>
            <div class="error-box"><?php echo $error; ?></div>
        <?php } ?>
<div class="role-selector">

    <button type="button"
            class="role-btn admin-btn active"
            onclick="setRole('admin', this)">
        👨‍💼
        <span>Admin</span>
    </button>

    <button type="button"
            class="role-btn teacher-btn"
            onclick="setRole('teacher', this)">
        👨‍🏫
        <span>Teacher</span>
    </button>

    <button type="button"
            class="role-btn student-btn"
            onclick="setRole('student', this)">
        🎓
        <span>Student</span>
    </button>

</div>
         <form method="POST" action="login.php">
            <input type="hidden" name="role" id="role" value="admin">
            <label>Username/Email</label>
            <input type="text" name="username" placeholder="Enter username or email" required>

            <label>Password</label>
            <input type="password" name="password" placeholder="Enter password" required>

              <button type="submit">Login →</button>
        </form>
   </div>
</div>
</body>
</html>