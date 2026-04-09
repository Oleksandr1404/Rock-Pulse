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
  <link rel="stylesheet" href="./css/about.css" />
</head>

<body>
  <?php include 'header.php'; ?>

  <main>
    <section class="hero-section">
      <div class="container"></div>
    </section>
    <section class="sections">
      <div class="container">
        <h2 class="section-title">
          <span>ROCK PULSE</span> - It's more than just a platform. It's a
          heart that beats to the rhythm of the year.<br />
          We have created a place where true fans of heavy music, live
          concerts, and genuine emotions come together.
        </h2>
        <p class="text-about-us">
          Here you will find everything that makes your blood boil: stories of
          iconic bands, impressive<br />
          albums, the most talked-about festivals, and new names that continue
          the legendary<br />
          tradition of rock. We believe that rock is not just a style of
          music, it is a way of life, protest,<br />
          and freedom that no trend can silence.
        </p>

        <p class="text-about-us">
          Rock Pulse was born out of passion. We strive to preserve the true
          spirit of rock — from the <br />
          distant 70s to the modern stage, where new artists fight for their
          place in the spotlight.
        </p>

        <p class="text-about-us">
          We don't chase pop hits. We look for truth in every chord, in the
          singer's scream, in the <br />
          silence after the last drum beat.
        </p>

        <p class="text-about-us">
          Our mission is to connect fans and musicians, to create a space
          where everyone can feel part <br />
          of a large community that lives by the motto: <br />
          "No fake. No compromise. Just pure rock."
        </p>

        <p class="text-about-us">
          Join us and immerse yourself in a world where every sound is an
          emotion, every riff is a <br />
          story, and every fan is a kindred spirit.
        </p>

        <p class="text-about-us last-paragraph">
          Feel the Pulse of Rock. Live it. Breathe it. Be it.
        </p>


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