<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description"
    content="Personal portfolio of a web developer. Explore selected projects, skills, and contact information.">
  <title>Alfredson Dizon — Developer Portfolio</title>
  <link rel="icon" type="image/png" href="assets/images/image.png?v=5">
  
  <script
  src="https://www.tuqlas.com/chatbot.js"
  data-key="tq_live_16b1e89dc5babc50b4632c8063df81155d44e4f3"
  data-api="https://www.tuqlas.com"
  defer
></script>

  <script>
    document.documentElement.classList.add('is-loading');
    document.documentElement.dataset.loaderStartedAt = String(Date.now());

    const savedTheme = localStorage.getItem('portfolio-theme');
    const preferredTheme = savedTheme ||
      (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
    document.documentElement.dataset.theme = preferredTheme;
  </script>

  <link rel="stylesheet" href="assets/css/style.css?v=54">
  <script src="assets/js/script.js?v=51" defer></script>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link
    href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap"
    rel="stylesheet">

</head>

<body>

  <canvas class="dna-background" aria-hidden="true"></canvas>

  <div class="site-loader" role="status" aria-label="Loading Alfredson Dizon portfolio">
    <div class="loader-content">
      <span class="loader-mark" aria-hidden="true">
        <img class="loader-logo" src="assets/images/image.png" alt="">
      </span>
      <span class="loader-progress" aria-hidden="true"><span></span></span>
      <span class="loader-label">PREPARING YOUR EXPERIENCE</span>
    </div>
  </div>

  <header class="site-header">
    <nav class="nav container" aria-label="Main navigation">
              <a class="brand" href="#home" aria-label="Alfredson Dizon home">
                <img class="brand-logo" src="assets/images/image.png" alt="">
              </a>

      <button class="menu-toggle" aria-label="Toggle navigation" aria-expanded="false">
        <span></span>
        <span></span>
      </button>

      <div class="nav-links">
        <a class="active" href="#home">Home</a>
        <a href="#about">About</a>
        <a href="#skills">Skills</a>
        <a href="#projects">Projects</a>
        <a href="#contact">Contact</a>
      </div>

      <div class="nav-actions">
        <button class="theme-toggle" type="button" aria-label="Switch to dark mode" aria-pressed="false">
          <span class="theme-toggle-icon" aria-hidden="true"></span>
        </button>

        <a class="nav-cta" href="#contact">Let's talk <span>↗</span></a>
      </div>
    </nav>
  </header>

  <main>



      <!-- HERO SECTION -->
      <section class="hero container" id="home">

        <div class="hero-content">

          <p class="hero-kicker">HELLO, I'M</p>

          <h1 class="hero-name" aria-label="Alfredson Dizon">
            <span class="hero-name-line hero-name-first" data-typewriter aria-hidden="true">Alfredson</span><br>
            <span class="hero-name-line hero-name-last" data-typewriter aria-hidden="true">Dizon.</span>
          </h1>

          <p class="hero-role">
            Web Developer
            <span class="role-divider">/</span>
            IT Graduate
          </p>

          <p class="hero-description">
            I build clean, responsive, and user-friendly websites.
            I enjoy turning ideas into functional digital experiences
            through thoughtful design and development.
          </p>

          <div class="hero-actions">
            <a href="#projects" class="button button-dark">
              View My Projects <span>↗</span>
            </a>

          </div>

        </div>

        <!-- HERO IMAGE -->
        <div class="hero-visual">

          <div class="portrait-frame" role="button" tabindex="0" aria-label="Show alternate profile photo"
            aria-pressed="false">

            <img src="assets/images/profile.png" alt="Alfredson Dizon" class="portrait portrait-main">

            <img src="assets/images/profile4.png" alt="" class="portrait portrait-hover">

          </div>

        </div>

      </section>

      
<!-- ABOUT SECTION -->
<section class="about section section-muted" id="about">
  <div class="container">
    <div class="about-grid">
      <button class="about-flip-card" type="button" aria-label="Flip profile image" aria-pressed="false">
        <span class="about-flip-inner">
          <span class="about-flip-face about-flip-front">
            <img src="assets/images/essu2.jpg" alt="Alfredson Dizon">
          </span>
          <span class="about-flip-face about-flip-back">
            <img src="assets/images/essu.jpg" alt="Alfredson Dizon alternate profile">
          </span>
        </span>
      </button>

      <div class="about-details reveal">
        <div class="section-heading">
          <h2>A little about<br><span>who I am.</span></h2>
        </div>

        <div class="about-content">
          <p class="about-lead">
            A Bachelor of Science in Information Technology graduate
            from Eastern Samar State University (ESSU) – Can-avid Campus,
            currently residing in Dolores, Eastern Samar, Philippines.
          </p>

          <p>
            With a strong passion for web development and technology,
            I specialize in creating modern, responsive, and user-friendly
            web experiences across front-end development, back-end development,
            database management, and system design.
          </p>

          <p>
            I continuously expand my technical knowledge through hands-on projects,
            exploring new technologies and building functional, visually appealing,
            and reliable digital solutions.
          </p>
        </div>
      </div>
    </div>
  </div>
</section>

      <!-- SKILLS SECTION -->
      <section class="skills section container" id="skills">
        <div class="section-top reveal">
          <div>
            <h2>Skills in <span>progress.</span></h2>
          </div>
          <p class="section-aside">Building experience through practice and hands-on projects.</p>
        </div>

        <div class="skills-grid">
          <article class="skill-card">
            <span class="skill-number">01</span>
            <div>
              <h3>HTML &amp; CSS</h3>
              <p>Still learning responsive layouts</p>
            </div>
            <span class="skill-arrow" aria-hidden="true">↗</span>
          </article>

          <article class="skill-card">
            <span class="skill-number">02</span>
            <div>
              <h3>JavaScript</h3>
              <p>Still learning interactive features</p>
            </div>
            <span class="skill-arrow" aria-hidden="true">↗</span>
          </article>

          <article class="skill-card">
            <span class="skill-number">03</span>
            <div>
              <h3>PHP</h3>
              <p>Still learning server-side development</p>
            </div>
            <span class="skill-arrow" aria-hidden="true">↗</span>
          </article>

          <article class="skill-card">
            <span class="skill-number">04</span>
            <div>
              <h3>MySQL</h3>
              <p>Still learning database design</p>
            </div>
            <span class="skill-arrow" aria-hidden="true">↗</span>
          </article>

          <article class="skill-card">
            <span class="skill-number">05</span>
            <div>
              <h3>Laravel</h3>
              <p>Still learning framework fundamentals</p>
            </div>
            <span class="skill-arrow" aria-hidden="true">↗</span>
          </article>

          <article class="skill-card">
            <span class="skill-number">06</span>
            <div>
              <h3>UI Design</h3>
              <p>Still learning visual design principles</p>
            </div>
            <span class="skill-arrow" aria-hidden="true">↗</span>
          </article>
        </div>
      </section>


      <!-- PROJECTS SECTION -->
      <section class="projects section section-dark" id="projects">

        <div class="container">
          <div class="section-top projects-heading reveal">
            <div>
              <h2>My <span>Projects.</span></h2>
            </div>

          </div>
        </div>

        <div class="project-marquee" tabindex="0" aria-label="Continuously scrolling project gallery">
          <div class="project-track">

            <!-- FIRST SET -->
            <div class="project-group">

              <article class="project-card">
                <div class="project-image">
                  <button class="project-preview-trigger" type="button"
                    aria-label="Preview FloodWatch project image">
                    <img
                      src="assets/images/p2.jpeg"
                      alt="FloodWatch project preview">
                  </button>
                  <span class="project-count">01 / 04</span>
                </div>
                <div class="project-info">
                  <div>
                    <h3>FloodWatch</h3>
                    <p>Community flood monitoring system</p>
                  </div>
                  <span class="project-type">PHP · MySQL</span>
                </div>
              </article>

              <article class="project-card">
                <div class="project-image">
                  <button class="project-preview-trigger" type="button"
                    aria-label="Preview Student Assignment Management System project image">
                    <img
                      src="assets/images/p1.jpeg"
                      alt="Student Assignment Management System project preview">
                  </button>
                  <span class="project-count">02 / 04</span>
                </div>
                <div class="project-info">
                  <div>
                    <h3>Student Assignment Management System</h3>
                    <p>Student authentication interface</p>
                  </div>
                  <span class="project-type">Laravel · MySQL</span>
                </div>
              </article>

              <article class="project-card">
                <div class="project-image">
                  <button class="project-preview-trigger" type="button"
                    aria-label="Preview laundry management system project image">
                    <img
                      src="assets/images/p3.jpeg"
                      alt="laundry management system project preview">
                  </button>
                  <span class="project-count">03 / 04</span>
                </div>
                <div class="project-info">
                  <div>
                    <h3>laundry management system</h3>
                    <p>Streamlined laundry service management</p>
                  </div>
                  <span class="project-type">HTML · CSS · JS</span>
                </div>
              </article>

              <article class="project-card">
                <div class="project-image">
                  <button class="project-preview-trigger" type="button"
                    aria-label="Preview Portfolio Concept project image">
                    <img
                      src="assets/images/p4.jpeg"
                      alt="Portfolio concept project preview">
                  </button>
                  <span class="project-count">04 / 04</span>
                </div>
                <div class="project-info">
                  <div>
                    <h3>Portfolio Concept</h3>
                    <p>Personal brand and web experience</p>
                  </div>
                  <span class="project-type">UI · Front-end</span>
                </div>
              </article>

            </div>

            <!-- DUPLICATE SET -->
            <div class="project-group" aria-hidden="true">

              <article class="project-card">
                <div class="project-image">
                  <button class="project-preview-trigger" type="button" tabindex="-1"
                    aria-label="Preview FloodWatch project image">
                    <img
                      src="assets/images/p2.jpeg"
                      alt="">
                  </button>
                  <span class="project-count">01 / 04</span>
                </div>
                <div class="project-info">
                  <div>
                    <h3>FloodWatch</h3>
                    <p>Community flood monitoring system</p>
                  </div>
                  <span class="project-type">PHP · MySQL</span>
                </div>
              </article>

              <article class="project-card">
                <div class="project-image">
                  <button class="project-preview-trigger" type="button" tabindex="-1"
                    aria-label="Preview Student Portal project image">
                    <img
                      src="assets/images/p1.jpeg"
                      alt="">
                  </button>
                  <span class="project-count">02 / 04</span>
                </div>
                <div class="project-info">
                  <div>
                    <h3>Student Assignment Management System</h3>
                    <p>Student authentication interface</p>
                  </div>
                  <span class="project-type">Laravel · MySQL</span>
                </div>
              </article>

              <article class="project-card">
                <div class="project-image">
                  <button class="project-preview-trigger" type="button" tabindex="-1"
                    aria-label="Preview laundry management system project image">
                    <img
                      src="assets/images/p3.jpeg"
                      alt="">
                  </button>
                  <span class="project-count">03 / 04</span>
                </div>
                <div class="project-info">
                  <div>
                    <h3>laundry management system</h3>
                    <p>Streamlined laundry service management</p>
                  </div>
                  <span class="project-type">HTML · CSS · JS</span>
                </div>
              </article>

              <article class="project-card">
                <div class="project-image">
                  <button class="project-preview-trigger" type="button" tabindex="-1"
                    aria-label="Preview Portfolio Concept project image">
                    <img
                      src="assets/images/p4.jpeg"
                      alt="">
                  </button>
                  <span class="project-count">04 / 04</span>
                </div>
                <div class="project-info">
                  <div>
                    <h3>Portfolio Concept</h3>
                    <p>Personal brand and web experience</p>
                  </div>
                  <span class="project-type">UI · Front-end</span>
                </div>
              </article>

            </div>

          </div>
        </div>

      </section>

      <!-- CONTACT SECTION -->
      <section class="contact section container" id="contact">

        <div class="contact-top reveal">
          <h2>Message<span>Me.</span></h2>
        </div>

        <div class="contact-grid reveal">

          <div class="contact-info">
            <p class="contact-intro">
              Have a question, project idea, or collaboration in mind?
              Feel free to send me a message. I'd love to hear from you.
            </p>

            <div class="contact-info-item">
              <span class="contact-label">EMAIL ME</span>
              <a href="alfredson812002@gmail.com">Visit my email ↗</a>
            </div>

            <div class="contact-info-item">
              <span class="contact-label">GITHUB</span>
              <a href="https://github.com/alfredsondizon18/" target="_blank" rel="noreferrer">Visit my GitHub ↗</a>
            </div>

            <div class="contact-info-item">
              <span class="contact-label">FACEBOOK</span>
              <a href="https://www.facebook.com/dizon.alfredson" target="_blank" rel="noreferrer">Visit my Facebook ↗</a>
            </div>

            <div class="contact-info-item">
              <span class="contact-label">LOCATION</span>
              <p>Philippines</p>
            </div>
          </div>

          <div class="contact-form-wrapper">
            <form class="contact-form" action="https://formsubmit.co/your.email@example.com" method="POST">

              <input type="hidden" name="_subject" value="New Portfolio Contact Message">
              <input type="hidden" name="_captcha" value="false">
              <input type="hidden" name="_template" value="table">

              <div class="form-row">

                <div class="form-group">
                  <label for="contact-name">Full Name</label>
                  <input type="text" id="contact-name" name="name" placeholder="Enter your name" autocomplete="name"
                    required>
                </div>

                <div class="form-group">
                  <label for="contact-email">Email Address</label>
                  <input type="email" id="contact-email" name="email" placeholder="Enter your email"
                    autocomplete="email" required>
                </div>

              </div>

              <div class="form-group">
                <label for="contact-subject">Subject</label>
                <input type="text" id="contact-subject" name="subject" placeholder="What is this about?" required>
              </div>

              <div class="form-group">
                <label for="contact-message">Your Message</label>
                <textarea id="contact-message" name="message" rows="6" placeholder="Write your message here..."
                  required></textarea>
              </div>

              <button type="submit" class="contact-submit">
                Send Message <span>↗</span>
              </button>

              <p class="form-note">
                I'll get back to you as soon as possible.
              </p>

            </form>
          </div>

        </div>

      

      </section>
    </main>

    <dialog class="project-lightbox" id="project-lightbox" aria-labelledby="project-lightbox-title">
      <button class="project-lightbox-close" type="button" aria-label="Close project preview">×</button>
      <figure class="project-lightbox-content">
        <img class="project-lightbox-image" id="project-lightbox-image" alt="">
        <figcaption class="project-lightbox-title" id="project-lightbox-title"></figcaption>
      </figure>
    </dialog>

    <!-- FOOTER -->
    <footer class="footer">
      <div class="container footer-inner">
<a class="brand" href="#home" aria-label="Alfredson Dizon home">
  <img class="brand-logo" src="assets/images/image.png" alt="">
</a>
        <nav class="footer-links" aria-label="Footer links">
          <a href="alfredson812002@gmail.com">email</a>
          <a href="https://github.com/alfredsondizon18/" target="_blank" rel="noreferrer">GITHUB ↗</a>
          <a href="https://www.facebook.com/dizon.alfredson" target="_blank" rel="noreferrer">FACEBOOK ↗</a>
        </nav>
        <span class="footer-copyright">© <span id="year"></span> ALFREDSON DIZON</span>
      </div>
    </footer>

</body>

</html>