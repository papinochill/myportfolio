<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>My Portfolio | Enriquez</title>
    <link rel="stylesheet" href="./css/style.css" />

    <script src="./js/script.js" defer></script>
  </head>
  <body>
    <header>
      <div class="logo">
        <img src="./images/id-card.png" height="20" />
        <p>MY PORTFOLIO</p>
      </div>
      <nav>
        <a href="./index.html" class="menuBtn">Home<img src="" alt="" /></a>
        <a href="#fullDetails" class="menuBtn">Profile<img src="" alt="" /></a>
        <a href="#projects" class="menuBtn">Projects<img src="" alt="" /></a>
        <a href="#" class="menuBtn">About Site<img src="" alt="" /></a>
      </nav>
    </header>

    <main>
      <section class="cover">
        <div class="message">
          <img src="./images/id-card.png" alt="logo" />
          <h1>Welcome To My Portfolio</h1>
        </div>

        <div class="buttons">
          <a href="#fullDetails" class="btn">GET STARTED!</a>
          <p>To view my work</p>
        </div>
      </section>

      <article id="fullDetails">
        <div id="resume">
          <div class="left">
            <img src="./images/profilepic.jpg" alt="Profile" />
          </div>
          <div class="right">
            <div class="details">
              <h1>Sean Wooffer T. Enriquez</h1>
              <p>BS Information Technology 3A</p>

              <fieldset>
                <legend>Personal Information</legend>

                <div class="info">
                  <label>
                    <strong>Age: </strong>
                    <span>21</span>
                  </label>
                  <label>
                    <strong>Sex: </strong>
                    <span>Male</span>
                  </label>
                  <label>
                    <strong>Spoken Language: </strong>
                    <span>English, Filipino</span>
                  </label>
                </div>

                <div class="info">
                  <label>
                    <strong>Address: </strong>
                    <span>Mother Bagua, Cot. City</span>
                  </label>
                  <label>
                    <strong>Country: </strong>
                    <span>Philippines</span>
                  </label>
                  <label>
                    <strong>Email: </strong>
                    <a href="mailto:notoriousean2005@gmail.com"
                      >notoriousean2005@gmail.com</a
                    >
                  </label>
                </div>

                <div class="info"></div>
              </fieldset>

              <fieldset>
                <legend>Education:</legend>
                <div class="info">
                  <label>
                    <strong>University: </strong>
                    <span>Cotabato State University</span>
                  </label>
                  <label>
                    <strong>Degree: </strong>
                    <span>BS Information Technology (Undergraduate)</span>
                  </label>
                </div>
              </fieldset>

              <fieldset>
                <legend>Skills:</legend>
                <div class="info">
                  <label>
                    <strong>Programming Languages: </strong>
                    <img
                      src="./images/html-svgrepo-com.svg"
                      alt="HTML"
                      title="HTML"
                    />
                    <img
                      src="./images/css-svgrepo-com.svg"
                      alt="CSS"
                      title="CSS"
                    />
                    <img
                      src="./images/js-svgrepo-com.svg"
                      alt="JavaScript"
                      title="JavaScript"
                    />
                    <img
                      src="./images/php-svgrepo-com.svg"
                      alt="PHP"
                      title="PHP"
                    />
                    <img src="./images/csharp.png" alt="C#" title="C#" />
                  </label>
                  <label>
                    <strong>Database: </strong>
                    <img src="./images/mysql-svgrepo-com.svg" alt="" />
                  </label>
                </div>
              </fieldset>

              <fieldset class="bio">
                <legend>Bio:</legend>
                <span>
                  I am a passionate beginner web developer with a strong
                  foundation in HTML, CSS, and JavaScript. I have experience in
                  creating responsive and user-friendly websites. This what I
                  have for now, but I am eager to learn and grow as a developer.
                  I am excited to contribute my skills and creativity to
                  real-world projects and continue expanding my knowledge in web
                  development.
                </span>
              </fieldset>
            </div>
            <a href="#projects" class="projectsBtn">Show Projects</a>
          </div>
        </div>
      </article>

      <article id="projects">
        <div class="container">
          <div class="title">
            <h1>My Projects</h1>
            <span>5 Total Projects</span>
          </div>
          <div class="contents">
            <a href="./pages/library-system/index.php">
              <figure>
                <img src="./images/library-svgrepo-com.svg" alt="library" />
                <figcaption>
                  <strong>Project 1: </strong>Library Information System
                </figcaption>
                <strong>Description:</strong>
                <p>
                  A web-based system for managing library resources and user
                  interactions.
                </p>
                <div class="used">
                  <strong>Language:</strong>
                  <img src="./images/html-svgrepo-com.svg" alt="">
                  <img src="./images/css-svgrepo-com.svg" alt="">
                  <img src="./images/php-svgrepo-com.svg" alt="">
                  <img src="./images/mysql-svgrepo-com.svg" alt="">
                </div>
              </figure>
            </a>
            <a href="./pages/enrollment-system/index.php">
              <figure>
                <img
                  src="./images/university-campus-building-house-business-svgrepo-com.svg"
                  alt="enrollment"
                />
                <figcaption>
                  <strong>Project 2: </strong>Enrollment Information System
                </figcaption>
                <strong>Description:</strong>
                <p>
                  A system for managing student enrollment and course
                  registration.
                </p>
                <div class="used">
                  <strong>Language:</strong>
                  <img src="./images/html-svgrepo-com.svg" alt="">
                  <img src="./images/css-svgrepo-com.svg" alt="">
                  <img src="./images/php-svgrepo-com.svg" alt="">
                  <img src="./images/mysql-svgrepo-com.svg" alt="">
                </div>
              </figure>
            </a>
            <a href="./pages/student-system/index.php">
              <figure>
                <img
                  src="./images/student-person-part-2-svgrepo-com.svg"
                  alt="student"
                />
                <figcaption>
                  <strong>Project 3: </strong>Student Information System
                </figcaption>
                <strong>Description:</strong>
                <p>
                  A system for managing student information and academic
                  records.
                </p>
                <div class="used">
                  <strong>Language:</strong>
                  <img src="./images/html-svgrepo-com.svg" alt="">
                  <img src="./images/css-svgrepo-com.svg" alt="">
                  <img src="./images/php-svgrepo-com.svg" alt="">
                  <img src="./images/mysql-svgrepo-com.svg" alt="">
                </div>
              </figure>
            </a>
            <a href="./pages/hotel-booking-system/index.php">
              <figure>
                <img
                  src="./images/hotel-reception-svgrepo-com.svg"
                  alt="hotel"
                />
                <figcaption>
                  <strong>Project 4: </strong>Hotel Booking Information System
                </figcaption>
                <strong>Description:</strong>
                <p>
                  A system for managing hotel bookings and guest information.
                </p>
                <div class="used">
                  <strong>Language:</strong>
                  <img src="./images/html-svgrepo-com.svg" alt="">
                  <img src="./images/css-svgrepo-com.svg" alt="">
                  <img src="./images/php-svgrepo-com.svg" alt="">
                  <img src="./images/mysql-svgrepo-com.svg" alt="">
                </div>
              </figure>
            </a>
            <a href="./pages/product-system/index.php">
              <figure>
                <img
                  src="./images/product-service-campaign-item-svgrepo-com.svg"
                  alt=""
                />
                <figcaption>
                  <strong>Project 5: </strong>Product Information System
                </figcaption>
                <strong>Description:</strong>
                <p>A system for managing product information and inventory.</p>
                <div class="used">
                  <strong>Language:</strong>
                  <img src="./images/html-svgrepo-com.svg" alt="">
                  <img src="./images/css-svgrepo-com.svg" alt="">
                  <img src="./images/php-svgrepo-com.svg" alt="">
                  <img src="./images/mysql-svgrepo-com.svg" alt="">
                </div>
              </figure>
            </a>
          </div>
        </div>
      </article>
    </main>

    <footer>
      <h2 class="left">Sean Wooffer T. Enriquez</h2>
      <p class="right">BS Info. Tech. 3A</p>
    </footer>
  </body>
</html>
