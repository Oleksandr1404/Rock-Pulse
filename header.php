<?php
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}
$isLoggedIn = isset($_SESSION["user"]);
?>

<header class="header">
  <div class="container">
    <div class="header-container">
      <nav class="header-nav">
        <a href="home.php">
          <img src="./img/logo.svg" alt="Logo for Rock PULSE" />
        </a>

        <ul class="header-menu">
          <li><a class="link" href="home.php">HOME</a></li>
          <li><a class="link" href="groups.php">GROUPS</a></li>
          <li><a class="link" href="about-us.php">ABOUT US</a></li>
        </ul>
      </nav>

      <!-- 🔐 AUTH BLOCK -->
      <?php if (!$isLoggedIn): ?>
        <a href="login.php" class="button-primary">LOG IN</a>
      <?php else: ?>
        <a href="profile.php" class="profile-link">
          <img src="./img/icon-profile.svg" alt="Profile" class="profile-icon-img" />
        </a>
      <?php endif; ?>

    </div>
  </div>
</header>