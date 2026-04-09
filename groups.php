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
  <link rel="stylesheet" href="./css/main2.css" />
</head>

<body>
  <?php include 'header.php'; ?>

  <main>
    <section class="hero-section">
      <div class="container">
        <h1 class="hero-title">CHOOSE YOUR FAVORITE</h1>
      </div>
    </section>
    <section class="sections">
      <div class="container">
        <h2 class="section-title">
          <span>Choose your band</span> - and let the sound speak instead of
          words.
        </h2>
        <p>
          Here you’ll find the legends of the stage: from heavy riffs to pure
          vocal lines.<br />
          Dive into the era of true rock, listen to tracks that made
          history,<br />
          and feel the energy that never fades with time.
        </p>

        <ul class="card-list">
          <li class="items-card">
            <article class="info-card">
              <a href="Slipknot.php">
                <img class="info-image" src="./img/slipknot-photo.jpg" alt="" />
                <h3>SLIPKNOT</h3>
              </a>
            </article>
          </li>
          <li class="items-card">
            <article class="info-card">
              <a href="Rob-Zombie.php">
                <img class="info-image" src="./img/background_robzombie.jpg" alt="" />
                <h3>ROB ZOMBIE</h3>
              </a>
            </article>
          </li>
          <li class="items-card">
            <article class="info-card">
              <a href="Nirvana.php">
                <img class="info-image" src="./img/nirvana-photo.jpg" alt="" />
                <h3>MOTIONLESS IN WHITE</h3>
              </a>
            </article>
          </li>
          <li class="items-card">
            <article class="info-card">
              <a href="Rammstein.php">
                <img class="info-image" src="./img/ramstein-photo.jpg" alt="" />
                <h3>MOTIONLESS IN WHITE</h3>
              </a>
            </article>
          </li>
        </ul>
      </div>
    </section>
    <section class="sections">
      <div class="container">
        <div class="info-text">
          <div>
            <p>
              The stage is yours — choose your band and let the rhythm take
              over.<br />
              Rock never dies, it just gets louder.
            </p>
          </div>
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