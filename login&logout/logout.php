<?php
session_start();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Logout</title>

    <!-- Font Awesome Icon -->
    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <link rel="stylesheet" href="logout.css">
</head>

<body>

<div class="logout-container">

    <div class="logout-card">

        <div class="icon-box">
            <i class="fa-solid fa-right-from-bracket"></i>
        </div>

        <h2>Oh no! You're leaving...</h2>

        <p>Are you sure you want to logout?</p>

        <div class="button-group">

            <a href="javascript:history.back()" class="cancel-btn">
                Nah, Just Kidding
            </a>

            <a href="logout_process.php" class="logout-btn">
                Yes, Log Me Out
            </a>

        </div>

    </div>

</div>

</body>
</html>