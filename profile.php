<?php
session_start();
if (!isset($_SESSION["user"])) {
    header("Location: login.php");
    exit;
}
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Profile | Rock Pulse</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Jim+Nightshade&family=Metal+Mania&display=swap"
        rel="stylesheet">

    <!-- styles -->

    <link rel="stylesheet" href="./css/profile.css">
</head>

<body>


    <!-- 🔥 HEADER -->
    <header class="header">
        <div class="container">
            <div class="header-container">
                <nav class="header-nav">
                    <a href="home.php">
                        <img src="./img/logo.svg" alt="Rock Pulse">
                    </a>
                    <ul class="header-menu">
                        <li><a class="link" href="home.php">HOME</a></li>
                        <li><a class="link" href="groups.php">GROUPS</a></li>
                        <li><a class="link" href="about-us.php">ABOUT US</a></li>
                    </ul>
                </nav>

                <a href="logout.php" class="button-primary">LOG OUT</a>
            </div>
        </div>
    </header>

    <!-- 🎸 PROFILE CONTENT -->
    <main class="profile-page">
        <div class="container">
            <div class="profile-card">
                <img src="./img/icon-profile.png" class="profile-avatar" alt="Avatar">

                <h1 class="profile-title">Welcome to Rock Pulse</h1>
                <p class="profile-text">
                    This is your personal space.<br>
                    Feel the pulse. Live the sound.
                </p>

                <div class="profile-actions">
                    <a href="groups.php" class="profile-btn">Explore Bands</a>
                    <a href="home.php" class="profile-btn secondary">Go Home</a>
                </div>
            </div>
        </div>
    </main>




</body>

</html>