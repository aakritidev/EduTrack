<?php
session_start();

// If user is already logged in, redirect to their dashboard
if (isset($_SESSION['role'])) {
    if ($_SESSION['role'] == 'admin') {
        header("Location: ../Admin/dashboard.php");
    } elseif ($_SESSION['role'] == 'teacher') {
        header("Location: ../teacher/dashboard.php");
    } elseif ($_SESSION['role'] == 'student') {
        header("Location: ../student/dashboard.php");
    }
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IIDE - Home</title>                                      
    <link rel="stylesheet" href="Home.css">
</head>
<body>

    <!-- NAVBAR -->
    <nav class="navbar">
        <div class="nav-left">
            <span class="logo">🏫 IIDE</span>
            <span class="nav-greeting">Hi Aakriti here!</span>
        </div>
        <div class="nav-right">
            <a href="login.php" class="login-btn" id="loginBtn">Login</a>
        </div>
    </nav>

    <!-- MAIN CONTENT -->
    <main class="hero-section">
        <h1 class="welcome-text">Hi welcome to IIDE</h1>

        <p class="description">
            This website is made by Aakriti. IIDE stands for 
            <strong>Immortal India Deserve Education</strong>.
        </p>

        <p class="description">
            This application is used for <strong>School Improvement Management System</strong>- a single platform
             where admins manage the school, teachers track attendance and marks, and students stay updated on their
             own progress, in real time.

        </p>

        <div class="lorem-section">
            <p>
                Every school runs on scattered registers and spreadsheets. IIDE brings students, teachers,attendance,
                fees,and results together in one place-so nothing gets lost, and everyone sees exactly what they need to.
            </p>
            <p>
                <strong><i>Get in Touch</i></strong><br>
                Built and maintained by Aakriti<br>
                aakriti@gmail.com<br>
                Tech:HTML,CSS,JavaScript,PHP
            </p>
        </div>
    </main>

    <script>
      
        document.getElementById('loginBtn').addEventListener('click', function(e) {
            
           
            this.textContent = 'Loading...';
            this.style.opacity = '0.7';
            
           
        });
    </script>

</body>
</html>