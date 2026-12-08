<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Car Hire</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100..900;1,100..900&display=swap"
      rel="stylesheet"
    />

    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.1/css/all.min.css"
      integrity="sha512-+4zCK9k+qNFUR5X+cKL9EIR+ZOhtIloNl9GIKS57V1MyNsYpYcUrUeQc9vNfzsWfV28IaLL3i96P9sdNyeRssA=="
      crossorigin="anonymous"
    />
    <link
      href="https://fonts.googleapis.com/css2?family=Bangers&family=Carter+One&family=Nunito+Sans:wght@400;700&display=swap"
      rel="stylesheet"
    />

    <script
      src="https://kit.fontawesome.com/333a9a021c.js"
      crossorigin="anonymous"
    ></script>
    <link rel="stylesheet" href="style.css" />
    <script src="script.js" defer></script>
  </head>

  <body>
    <header>
      <nav class="navbar">
        <a href="/" class="logo">
          <img src="images/Hire icon.png" alt="logo" width="50" height="50" />
          <h2>CarHire</h2>
        </a>

        <ul class="links">
          <span class="close-btn"><i class="fa fa-times"></i></span>
          <li>
            <a href="/"><i class="fa-regular fa-house"></i> Home</a>
          </li>
          <li>
            <a href="#"><i class="fa fa-car"></i>Vehicles</a>
          </li>
          <li>
            <a href="#"><i class="fa fa-location-dot"></i>Locations</a>
          </li>
          <li><a href="/about.html">About</a></li>
          <li><a href="/contactus.html">contactUs</a></li>
        </ul>

        <div>
          <button class="btn-book">
            Book <i class="fa-regular fa-circle-down"></i>
          </button>
          <button class="login-btn">
            <a href="login.html">Login/Signup</a>
          </button>
        </div>
      </nav>

      <div class="form-popup">
        <button class="btn btn-register">New to AutoConnect?</button>
        <button class="btn btn-login">Already Registerd?</button>
      </div>

      <div class="booking">
        <div class="progress">
          <div>
            <p class="progress-number">1</p>
            <p>Date</p>
          </div>
          <div>
            <p class="progress-number">2</p>
            <p>Vehicles</p>
          </div>
          <div>
            <p class="progress-number">3</p>
            <p>Features</p>
          </div>
          <div>
            <p class="progress-number">4</p>
            <p>Customer</p>
          </div>
          <div>
            <p class="progress-number">5</p>
            <p>Confirm</p>
          </div>
          <div>
            <p class="progress-number">6</p>
            <p>Payments</p>
          </div>
        </div>

        <div>
          <form action="" class="booking-contents">
            <div class="date-disp">
              <label for="pickup">Pickup Date</label>
              <input type="date" id="pickup" />
            </div>
            <div class="date-disp">
              <label for="pickup-time">Pickup Time</label>
              <input type="time" id="pickup-time" />
            </div>
            <div class="date-disp">
              <label for="return">Return Date</label>
              <input type="date" id="return" />
            </div>
            <div class="date-disp">
              <label for="return-time">Return Time</label>
              <input type="time" id="return-time" />
            </div>
            <div class="date-disp">
              <label for="return-time">Return Time</label>
              <input type="time" id="return-time" />
            </div>
            <div class="date-disp">
              <label for="return-time">Return Time</label>
              <input type="time" id="return-time" />
            </div>
          </form>
        </div>

        <button>Next Step</button>
      </div>
    </header>
    <div class="form-box login">
      <div class="form-content">
        <h2>LOGIN</h2>
        <form action="/login" method="post">
          <div class="input-field">
            <input type="text" name="username" required autofocus />
            <label>Email</label>
          </div>
          <div class="input-field">
            <input type="password" name="password" required />
            <label>Password</label>
          </div>
          <a href="/forgotpass" class="forgot-pass-link">Forgot password?</a>
          <button type="submit">Log In</button>
        </form>
        <div class="bottom-link">
          Don't have an account?
          <a href="register.php" id="signup-link">Signup</a>
        </div>
      </div>
    </div>
  </body>
</html>
