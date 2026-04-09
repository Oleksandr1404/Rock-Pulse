<?php
session_start();
$isLoggedIn = isset($_SESSION["user"]);
?>

<!doctype html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>ROCK PULSE</title>
  <!-- fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Jim+Nightshade&family=Metal+Mania&display=swap"
    rel="stylesheet" />

  <!-- styles -->
  <link rel="stylesheet" href="./css/main.css" />
</head>

<body>
  <?php include 'header.php'; ?>

  <main>
    <section class="hero-section">
      <div class="container">
        <h1 class="hero-title">Feel the Pulse of Rock.</h1>
      </div>
    </section>
    <section class="sections">
      <div class="container">
        <h2 class="section-title">
          Rock Pulse is the place where<br />
          the heart of real music beats.
        </h2>

        <ul class="card-list">
          <li class="items-card">
            <article class="info-card">
              <a href="https://pl.wikipedia.org/wiki/Slipknot" target="_blank">
                <img class="info-image" src="./img/slipknot-background.jpg" alt="" />
              </a>
              <h3>SLIPKNOT</h3>
            </article>
          </li>
          <li class="items-card">
            <article class="info-card">
              <a href="https://en.wikipedia.org/wiki/Rob_Zombie" target="_blank">
                <img class="info-image" src="./img/rob-zombie-background.jpg" alt="" />
              </a>
              <h3>ROB ZOMBIE</h3>
            </article>
          </li>
          <li class="items-card">
            <article class="info-card">
              <a href="https://en.wikipedia.org/wiki/Motionless_in_White" target="_blank">
                <img class="info-image" src="./img/motion-background.jpg" alt="" />
              </a>
              <h3>MOTIONLESS IN WHITE</h3>
            </article>
          </li>
        </ul>
      </div>
    </section>
    <section class="sections">
      <div class="container">
        <div class="info-text">
          <h2 class="info-title">
            Here lives the energy of legendary scenes.
          </h2>
          <div>
            <p>
              <span>Iconic albums</span> and bands that changed the history of
              rock and roll.
            </p>
            <p>
              From old school to modern metal, we collect the loudest stories,
              tell about iconic
            </p>
            <p>
              tracks and show how the sound that became a symbol of freedom
              was born.
            </p>
          </div>
          <a href="https://pl.wikipedia.org/wiki/Kurt_Cobain" target="_blank">
            <img src="./img/Kurt-Cobaine.jpg" class="Kurt-Cobaine" alt="Kurt Cobain грає на гітарі" />
          </a>
        </div>
      </div>
    </section>
  </main>
  <footer class="footer-link">
    <div class="container">
      <div class="footer-container">
        <nav class="footer-nav">
          <a class="footer-logo" href="#">
            <img src="./img/logo.svg" alt="Logo for Rock PULSE" />
          </a>
          <ul class="footer-menu">
            <li><a href="./home.php">HOME</a></li>
            <li><a href="./groups.php">GROUPS</a></li>
            <li><a href="./about-us.php">ABOUT US</a></li>
          </ul>
        </nav>
        <address class="footer-address">
          <ul class="address-list">
            <li>
              <a href="tel:+380974802661" target="_blank">+ 38 (097) 480 26 61</a>
            </li>
            <li>
              <a href="mailto:sanabojcuk03@gmail.com" target="_blank"> </a>
              sanabojcuk03@gmail.com
            </li>
            <li><a href="#"></a>Ukraine. c.Ivano-Frankivsk</li>
          </ul>
          <div class="address-info">
            <a class="address-link" href="#" target="_blank">privacy policy</a>
            <p class="address-link-copyright">&copy; 2025 data protected.</p>
          </div>
        </address>
      </div>
    </div>
  </footer>

  <div class="backdrop is-hidden">
    <div class="modal">
      <button class="modal-btn-close" type="button">&times;</button>
      <h2>Register</h2>
      <p>create an account</p>

      <!-- ВАЖЛИВО: method="POST" -->
      <form method="POST" autocomplete="off">
        <div class="form-field">
          <label class="form-label visually-hidden" for="user-name">
            First Name
          </label>
          <input class="form-input" type="text" id="user-name" name="username" placeholder="First Name" required />
        </div>

        <div class="form-field">
          <label class="form-label visually-hidden" for="user-last-name">
            Last Name
          </label>
          <input class="form-input" type="text" id="user-last-name" name="surname" placeholder="Last Name" required />
        </div>

        <div class="form-field">
          <label class="form-label visually-hidden" for="user-password">
            Password
          </label>
          <input class="form-input" type="password" id="user-password" name="password" placeholder="Password"
            required />
        </div>

        <!-- name="register" — ключовий -->
        <button class="form-button button-primary" type="submit" name="register">
          Register
        </button>
      </form>
    </div>
  </div>

  <script src="./js/modal.js"></script>
</body>

</html>