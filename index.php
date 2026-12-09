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
      <?php include 'navbar.php'; ?>
     
    </header>

    <!--HOMEPAGE SECTION-->
    <section class="homepage-box">
      <div class="home-info">
        <p class="outside">Experience The Road</p>
        <p class="inside">Like Never Before</p>
      </div>

      <div class="home-buttons">
        <a class="boxBtn">Available cars</a>
        <a class="boxBtn-2">Hire Now</a>
      </div>
      <div class="below">
        <div class="below-1">
          <div class="below-1__1">
            <h2>HIRE YOUR PERFECT CAR AT THE BEST COST.</h2>
            <i class="fa-solid fa-car"></i>
          </div>
          <div class="below-1__2">
            <h3>140+</h3>
            <p><i class="fa-solid fa-car"></i>vehicles</p>

            <h3>400+</h3>
            <p><i class="fa-regular fa-face-grin-wide"></i>Happy clients</p>
          </div>
          <div class="below-1__3">
            <i class="fa-regular fa-calendar-check"></i>
            <p>24/7</p>
            <p>Booking support</p>
          </div>
        </div>
      </div>
    </section>

    <section class="vehicles-inspo">
      <div>
        <div class="vehicle-inspo-icon">
          <i class="fa-solid fa-ranking-star"></i>
        </div>
        <h4>Best prive Guaranteed</h4>
        <p>Rent premium with best price</p>
      </div>
      <div>
        <div class="vehicle-inspo-icon"><i class="fa-solid fa-wrench"></i></div>
        <h4>Well Maintained</h4>
        <p>Clean, safe and reliable.</p>
      </div>
      <div>
        <div class="vehicle-inspo-icon"><i class="fa-solid fa-car"></i></div>
        <h4>Wide Range of vehicles</h4>
        <p>Cars, Lorries, SUVs, Vans and more</p>
      </div>
    </section>

    <!--BRAND AND AVAILBALE CARS SECTION-->
    <section class="brand-section brand">
      <ul class="car-header">
        <li><h4>All</h4></li>
        <li>
          <img
            src="images/toyota/toyota.png"
            alt="Toyota logo"
            width="100"
            height="100"
            class="brand-img"
          />
          <h4>Toyota</h4>
        </li>
        <li class="active">
          <img
            src="images/mercedes/mercedes.webp"
            alt="Mercedes logo"
            width="100"
            height="100"
            class="brand-img"
          />
          <h4>Mercedes</h4>
        </li>

        <li>
          <img
            src="images/honda/honda.png"
            alt="Honda logo"
            width="100"
            height="100"
            class="brand-img"
          />
          <h4>Honda</h4>
        </li>
        <li class="brand-image">
          <img
            src="images/nissan/nissan.png"
            alt="Nissan logo"
            width="100"
            height="100"
            class="brand-img"
          />
          <h4>Nissan</h4>
        </li>
        <li class="brand-image">
          <img
            src="images/mazda/mazda.png"
            alt="Mazda logo"
            width="100"
            height="100"
            class="brand-img"
          />
          <h4>Mazda</h4>
        </li>

        <li>
          <img
            src="images/subaru.webp"
            alt="Mazda logo"
            width="100"
            height="100"
            class="brand-img"
          />
          <h4>Subaru</h4>
        </li>
        <!-- <li>
          <img
            src="images/mitsubishi.png"
            alt="Mazda logo"
            width="100"
            height="100"
            class="brand-img"
          />
          <h4>Mitsubishi</h4>
        </li> -->
      </ul>

      <div class="car-info">
        <img
          src="images/mercedes/mercedes.webp"
          alt="Honda logo"
          width="100"
          height="100"
          class="brand-img"
        />
        <h5>Mercedes Benz</h5>
        <div class="car-info-details">
          <p>120 Total Mercedes Cars</p>
          <p>50 Available Mercedes cars</p>
          <p>25 Rented Mercedes cars</p>
          <p>2 In garage</p>
        </div>
      </div>

      <div class="filter-parent">
        <div class="car-filters">
          <div class="filter"><i class="fa-solid fa-sliders"></i>Filters</div>
          <button><i class="fa-solid fa-car"></i>Vehicle Type</button>
          <button><i class="fa-solid fa-coins"></i>Price</button>
          <button><i class="fa-solid fa-gas-pump"></i>Fuel</button>
        </div>

        <ul class="available-cars">
          <li class="card">
            <div class="card-header">
              <img
                src="images/toyota/TX1.jpg"
                height="250"
                width="250"
                alt="Toyota car"
              />
            </div>
            <div class="card-body">
              <h4>TOYOTA</h4>
              <span class="tag tag-red"
                ><a href="/toyota/toyota.html"
                  >View All<i class="fa fa-arrow-right"></i></a
              ></span>
            </div>
          </li>
          <li class="card">
            <div class="card-header">
              <img
                src="images/toyota/TX1.jpg"
                height="250"
                width="250"
                alt="Toyota car"
              />
            </div>
            <div class="card-body">
              <h4>TOYOTA</h4>
              <span class="tag tag-red"
                ><a href="/toyota/toyota.html"
                  >View All<i class="fa fa-arrow-right"></i></a
              ></span>
            </div>
          </li>
          <!-- <li class="card">
          <div class="card-header">
            <img
              src="images/toyota/TX1.jpg"
              height="250"
              width="250"
              alt="Toyota car"
            />
          </div>
          <div class="card-body">
            <h4>TOYOTA</h4>
            <span class="tag tag-red"
              ><a href="/toyota/toyota.html"
                >View All<i class="fa fa-arrow-right"></i></a
            ></span>
          </div>
        </li> -->

          <!-- <li class="card">
          <div class="card-header">
            <img
              src="images/mazda/CX-3-3.jpeg"
              alt="mazda car image"
              height="250"
              width="250"
            />
          </div>
          <div class="card-body">
            <h4>MAZDA</h4>
            <span class="tag tag-red"
              ><a href="/mazda/mazda.html"
                >View All<i class="fa fa-arrow-right"></i></a
            ></span>
          </div>
        </li> -->

          <li class="card">
            <div class="card-header">
              <img
                src="images/mazda/CX-3-3.jpeg"
                alt="mazda car image"
                height="250"
                width="250"
              />
            </div>
            <div class="card-body">
              <h4>MAZDA</h4>
              <span class="tag tag-red"
                ><a href="/mazda/mazda.html"
                  >View All<i class="fa fa-arrow-right"></i></a
              ></span>
            </div>
          </li>

          <li class="card">
            <div class="card-header">
              <img
                src="images/mercedes/slk1.webp"
                alt="mercedes car image"
                height="250"
                width="250"
              />
            </div>
            <div class="card-body">
              <h4>MERCEDES BENZ</h4>
              <span class="tag tag-red"
                ><a href="/mercedes/mercedes.html"
                  >View All<i class="fa fa-arrow-right"></i></a
              ></span>
            </div>
          </li>

          <li class="card">
            <div class="card-header">
              <img
                src="images/nissan/tiida1.png"
                alt="Nissan car image"
                height="250"
                width="250"
              />
            </div>
            <div class="card-body">
              <h4>NISSAN</h4>
              <span class="tag tag-red"
                ><a href="/nissan/nissan.html"
                  >View All<i class="fa fa-arrow-right"></i></a
              ></span>
            </div>
          </li>

          <li class="card">
            <div class="card-header">
              <img
                src="images/honda/veze12.jpg"
                alt="Honda car image"
                height="250"
                width="250"
              />
            </div>
            <div class="card-body">
              <h4>HONDA</h4>
              <span class="tag tag-red"
                ><a href="/honda/honda.html"
                  >View All<i class="fa fa-arrow-right"></i></a
              ></span>
            </div>
          </li>

          <li class="card">
            <div class="card-header">
              <img
                src="images/honda/veze12.jpg"
                alt="Honda car image"
                height="250"
                width="250"
              />
            </div>
            <div class="card-body">
              <h4>HONDA</h4>
              <span class="tag tag-red"
                ><a href="/honda/honda.html"
                  >View All<i class="fa fa-arrow-right"></i></a
              ></span>
            </div>
          </li>

          <li class="card">
            <div class="card-header">
              <img
                src="images/honda/veze12.jpg"
                alt="Honda car image"
                height="250"
                width="250"
              />
            </div>
            <div class="card-body">
              <h4>HONDA</h4>
              <span class="tag tag-red"
                ><a href="/honda/honda.html"
                  >View All<i class="fa fa-arrow-right"></i></a
              ></span>
            </div>
          </li>
        </ul>
      </div>
    </section>

    <!-- STEPS SECTION-->
    <section class="section-step">
      <h2>Your AutoConnect Journey</h2>
      <ol class="steps">
        <li class="steps-items">
          <i class="fa-solid fa-car"></i>
          <h3>View Availbale Cars</h3>
          <ol>
            <li>View all vehicles</li>
            <li>Book/Hire</li>
          </ol>
        </li>

        <li class="steps-items">
          <i class="fa-solid fa-calendar-check"></i>
          <h3>Book/Hire</h3>
          <ol>
            <h4>Book?</h4>
            <li>The vehicle will be booked for the specified time!</li>
            <li>
              <strong>NOTE</strong> Booking is available for maximum of
              <strong>3 days!!</strong>
            </li>
          </ol>
          <ol>
            <h4>Hire?</h4>
            <li>Pay and wait for approval.</li>
          </ol>
        </li>
        <li class="steps-items">
          <i class="fa-solid fa-truck-pickup"></i>
          <h3>PickUp</h3>
          <ol>
            <li>Go pick up your hired car</li>
            <li>
              Paid for a
              <strong>Driver?</strong>, Just relax, Will be at your desired
              location in a few!
            </li>
          </ol>
        </li>
      </ol>
    </section>

    <!--INFO SECTION-->
    <section class="info-container">
      <div class="info-image">
        <img
          src="images/mazda/Atenza1.png"
          alt="car"
          width="160"
          height="160"
        />
        <img
          src="images/mazda/Axela1.jpeg"
          alt="car"
          width="160"
          height="160"
        />
      </div>
      <div class="info-content">
        <h2 class="section-header">Why Our Car Hire Company...</h2>
        <div class="info-grid">
          <div class="info-details">
            <i class="fa-solid fa-list" class="info-content-icon"></i>
            <h4>Wide range of brands</h4>
            <p>
              We offer a wide range of brands to meet the diverse needs and
              preferences of our valued customers. From luxurious to basic, our
              extensive inventory provides options for every budget and
              lifestyle.
            </p>
          </div>
          <div class="info-details">
            <i class="fa-solid fa-users-between-lines"></i>
            <h4>Trusted by thousands</h4>
            <p>
              Our commitment to excellence and customer satisfaction has
              improved our position as a trusted car hire company in the
              industry.
            </p>
          </div>
          <div class="info-details">
            <i class="fa-solid fa-screwdriver-wrench"></i>
            <h4>Car service and maintenance</h4>
            <p>
              We are dedicated to providing reliable rides to our customers.
              That's why we ensure proper service on all of our vehicles, giving
              you the assurance that you're driving away with a quality vehicle.
            </p>
          </div>
          <div class="info-details">
            <i class="fa-solid fa-money-check"></i>
            <h4>Financing made easy</h4>
            <p>
              Financing your dream ride is made easy with our friendly rates. We
              ensure you get the best possible rates and terms, ensuring a
              smooth and stress-free financing experience.
            </p>
          </div>
        </div>
      </div>
    </section>

    <!--VEHICLE OFFER SECTION-->
    <section id="mazda" class="mazda">
      <h2>CARS ON OFFER</h2>
      <ul class="product-container">
        <li class="pro">
          <a href="/Toyota/toyota-auris" target="_blank"
            ><img
              class="producto"
              src="images/toyota/Auris1.jpg"
              height="250"
              width="250"
          /></a>
          <div class="description">
            <span>SUV</span>
            <h5>TOYOTA AURIS</h5>
            <div class="star">
              <img
                class="star-icon"
                src="images/star.png"
                width="25"
                height="25"
              />
              <img
                class="star-icon"
                src="images/star.png"
                width="25"
                height="25"
              />
              <img
                class="star-icon"
                src="images/star.png"
                width="25"
                height="25"
              />
              <img
                class="star-icon"
                src="images/star.png"
                width="25"
                height="25"
              />
              <img
                class="star-icon"
                src="images/star.png"
                width="25"
                height="25"
              />
            </div>
            <h4>Ksh.7,000/day</h4>
          </div>
          <div class="hire-icon-container">
            <a href="/Toyota/toyota-auris.html" target="_blank"
              ><img class="hire-icon" src="images/Hire icon.png"
            /></a>
          </div>
        </li>

        <li class="pro">
          <a href="/Toyota/toyota-auris" target="_blank"
            ><img
              class="producto"
              src="images/toyota/Auris1.jpg"
              height="250"
              width="250"
          /></a>
          <div class="description">
            <span>SUV</span>
            <h5>TOYOTA AURIS</h5>
            <div class="star">
              <img
                class="star-icon"
                src="images/star.png"
                width="25"
                height="25"
              />
              <img
                class="star-icon"
                src="images/star.png"
                width="25"
                height="25"
              />
              <img
                class="star-icon"
                src="images/star.png"
                width="25"
                height="25"
              />
              <img
                class="star-icon"
                src="images/star.png"
                width="25"
                height="25"
              />
              <img
                class="star-icon"
                src="images/star.png"
                width="25"
                height="25"
              />
            </div>
            <h4>Ksh.7,000/day</h4>
          </div>
          <div class="hire-icon-container">
            <a href="/Toyota/toyota-auris.html" target="_blank"
              ><img class="hire-icon" src="images/Hire icon.png"
            /></a>
          </div>
        </li>

        <li class="pro">
          <a href="/Honda/honda-accord" target="_blank"
            ><img
              class="producto"
              src="images/honda/accord1.webp"
              height="250"
              width="250"
          /></a>
          <div class="description">
            <span>Sedan</span>
            <h5>HONDA ACCORD TOURER</h5>
            <div class="star">
              <img
                class="star-icon"
                src="images/star.png"
                width="25"
                height="25"
              />
              <img
                class="star-icon"
                src="images/star.png"
                width="25"
                height="25"
              />
              <img
                class="star-icon"
                src="images/star.png"
                width="25"
                height="25"
              />
              <img
                class="star-icon"
                src="images/star.png"
                width="25"
                height="25"
              />
              <img
                class="star-icon"
                src="images/star.png"
                width="25"
                height="25"
              />
            </div>
            <h4>Ksh.10,000/day</h4>
          </div>
          <div class="hire-icon-container">
            <a href="/Honda/honda-accord.html" target="_blank"
              ><img class="hire-icon" src="images/Hire icon.png"
            /></a>
          </div>
        </li>

        <li class="pro">
          <a href="/Mercedes/A-class" target="_blank"
            ><img
              class="producto"
              src="images/mercedes/aclass1.avif"
              height="250"
              width="250"
          /></a>
          <div class="description">
            <span>Saloon car</span>
            <h5>MERCEDES A CLASS</h5>
            <div class="star">
              <img
                class="star-icon"
                src="images/star.png"
                width="25"
                height="25"
              />
              <img
                class="star-icon"
                src="images/star.png"
                width="25"
                height="25"
              />
              <img
                class="star-icon"
                src="images/star.png"
                width="25"
                height="25"
              />
              <img
                class="star-icon"
                src="images/star.png"
                width="25"
                height="25"
              />
              <img
                class="star-icon"
                src="images/star.png"
                width="25"
                height="25"
              />
            </div>
            <h4>Ksh.15,000/day</h4>
          </div>
          <div class="hire-icon-container">
            <a href="/Mercedes/A-class.html" target="_blank"
              ><img class="hire-icon" src="images/Hire icon.png"
            /></a>
          </div>
        </li>

        <li class="pro">
          <a href="/Nissan/nissan-dualis" target="_blank"
            ><img
              class="producto"
              src="images/nissan/dualis1.avif"
              height="250"
              width="250"
          /></a>
          <div class="description">
            <span>SUV</span>
            <h5>NISSAN DUALIS</h5>
            <div class="star">
              <img
                class="star-icon"
                src="images/star.png"
                width="25"
                height="25"
              />
              <img
                class="star-icon"
                src="images/star.png"
                width="25"
                height="25"
              />
              <img
                class="star-icon"
                src="images/star.png"
                width="25"
                height="25"
              />
              <img
                class="star-icon"
                src="images/star.png"
                width="25"
                height="25"
              />
              <img
                class="star-icon"
                src="images/star.png"
                width="25"
                height="25"
              />
            </div>
            <h4>Ksh.20,000/day</h4>
          </div>
          <div class="hire-icon-container">
            <a href="/Nissan/nissan-dualis.html" target="_blank"
              ><img class="hire-icon" src="images/Hire icon.png"
            /></a>
          </div>
        </li>
      </ul>
    </section>

    <section class="cards">
      <div class="cards-container">
        <h2 class="section-header">Our Guarantees</h2>
        <div class="cards-grid">
          <div class="cards-card">
            <i class="fa-solid fa-certificate"></i>
            <h4>Quality and safety</h4>
            <p>
              We never compromise on quality and safety of our vehicles. We
              avoid anything that undermines this core commitment.
            </p>
          </div>
          <div class="cards-card">
            <i class="fa-solid fa-fingerprint"></i>
            <h4>Privacy</h4>
            <p>
              We repect our customers' documents that come into our possession
              at the time of transacting and we treat them with utmost
              confidentiality.
            </p>
          </div>
          <div class="cards-card">
            <i class="fa-solid fa-scale-balanced"></i>
            <h4>Fairness</h4>
            <p>
              We fully understand that we exist as a business to serve you. We
              therefore remain straightforward in all our undertakings and
              strive to meet our obligations.
            </p>
          </div>
        </div>
      </div>
    </section>

    <footer>
      <div class="content">
        <div class="left box">
          <div class="upper">
            <div class="topic">About us</div>
            <p>
              We deal with car hire services. Get the chance to choose your
              perfect ride from our wide variety of car brands and models
            </p>
          </div>
          <div class="lower">
            <div class="topic">Contact us</div>
            <div class="phone">
              <a href="#"><i class="fas fa-phone-volume"></i>+254 1234 5678</a>
            </div>
            <div class="email">
              <a href="#"><i class="fas fa-envelope"></i>info@carhire.com</a>
            </div>
          </div>
        </div>
        <ul class="middle box">
          <div class="topic">Quick Links</div>
          <li><a href="/">Home</a></li>
          <li><a href="/aboutUs">About Us</a></li>
          <li><a href="/contactUs">Contact Us</a></li>
        </ul>
        <div class="right box">
          <div class="topic">Subscribe To Our Newsletter</div>
          <form action="#">
            <input type="text" placeholder="Enter email address" />
            <input type="submit" name="" value="Send" />
          </form>
        </div>
      </div>
      <div class="bottom">
        <p>
          Copyright &copy;<span class="copyright-year"></span
          ><a href="#">Car Hire</a> All rights reserved
        </p>
      </div>
    </footer>
  </body>
</html>
