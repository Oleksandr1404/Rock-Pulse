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
  <link rel="stylesheet" href="./css/style2.css" />
</head>

<body>
  <?php include 'header.php'; ?>
  <main>
    <section class="hero-section">
      <div class="container">
        <h1 class="hero-title">Rob Zombie</h1>
      </div>
    </section>
    <div class="music-player-container">
      <h2 class="playlist-title">ROB-ZOMBIE PLAYLIST</h2>

      <div class="scroll-box">
        <div class="track-item">
          <div class="track-info">
            <span class="track-name">Dragula</span>
          </div>
          <audio src="./music/Rob Zombie-Dragula.mp3"></audio>
          <div class="track-actions">
            <button class="play-btn">▶</button>
            <button class="heart-btn" onclick="saveTrack(1)">❤</button>
          </div>
        </div>

        <div class="track-item">
          <div class="track-info">
            <span class="track-name">Living dead girl</span>
          </div>
          <audio src="./music/rob-zombie_-_living-dead-girl.mp4"></audio>
          <div class="track-actions">
            <button class="play-btn">▶</button>
            <button class="heart-btn" onclick="saveTrack(2)">❤</button>
          </div>
        </div>

        <div class="track-item">
          <div class="track-info">
            <span class="track-name">The Enternal struggles</span>
          </div>
          <audio src="./music/rob-zombie_-_the-eternal-struggles-of-the-howling-man.mp3"></audio>
          <div class="track-actions">
            <button class="play-btn">▶</button>
            <button class="heart-btn" onclick="saveTrack(2)">❤</button>
          </div>
        </div>
      </div>
    </div>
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
  <script src="./js/music.js"></script>
  <script src="./js/modal.js"></script>
</body>

</html>