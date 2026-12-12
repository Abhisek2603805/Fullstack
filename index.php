<?php
// Week 2 workshop - StudyNest
// functions are in a separate file
require_once 'functions.php';

// all courses in one array, every course is its own array
// (same keys for every course)
$featuredCourses = [
    [
        "title" => "HTML Basics",
        "description" => "Start here. Learn headings, paragraphs, links, lists, images and semantic tags like header, main and footer. By the end you can build a full webpage on your own.",
        "image" => "images/html.svg",
        "alt" => "HTML course icon with angle brackets",
        "category" => ["Level" => "Beginner", "Length" => "4 weeks"],
        "link" => "https://www.w3schools.com/html"
    ],
    [
        "title" => "CSS Styling",
        "description" => "Colors, fonts, spacing, Flexbox and Grid.",
        "image" => "images/css.svg",
        "alt" => "CSS course icon with curly braces",
        "category" => ["Level" => "Beginner", "Length" => "5 weeks"],
        "link" => "https://www.w3schools.com/css"
    ],
    [
        "title" => "JavaScript",
        "description" => "Make pages interactive using the DOM and events.",
        "image" => "images/js.svg",
        "alt" => "JavaScript course icon with the letters JS",
        "category" => ["Level" => "Intermediate", "Length" => "6 weeks"],
        "link" => "https://www.w3schools.com/js"
    ],
    [
        "title" => "PHP Backend",
        "description" => "Server side code, forms and sessions.",
        "image" => "images/php.svg",
        "alt" => "PHP course icon with the letters PHP",
        "category" => ["Level" => "Intermediate", "Length" => "6 weeks"],
        "link" => "https://www.php.net/manual/en/"
    ],
    [
        "title" => "MySQL Databases",
        "description" => "Tables, queries and connecting with PHP.",
        "image" => "images/sql.svg",
        "alt" => "SQL course icon with the letters SQL",
        "category" => ["Level" => "Intermediate", "Length" => "5 weeks"],
        "link" => "https://www.w3schools.com/mysql"
    ]
];

// using the functions from functions.php
$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");
$courseSummaries = getCourseSummaries($featuredCourses);
$totalWeeks      = getTotalWeeks($featuredCourses);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>StudyNest | Student Learning Resource Platform</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <!-- ========== HEADER + NAV ========== -->
  <header class="site-header">
    <div class="header-inner">
      <a href="#home" class="brand">Study<span>Nest</span></a>

      <nav aria-label="Main navigation">
        <ul class="nav-links">
          <li><a href="#home">Home</a></li>
          <li><a href="#courses">Courses</a></li>
          <li><a href="#materials">Materials</a></li>
          <li><a href="#media">Watch &amp; Listen</a></li>
          <li><a href="#tips">Study Tips</a></li>
          <li><a href="#announcements">Notices</a></li>
        </ul>
      </nav>
    </div>
  </header>

  <!-- ========== MAIN ========== -->
  <main>

    <div class="content">

      <!-- hero -->
      <section class="hero" id="home">
        <div class="hero-text">
          <p class="tagline">Free resources for IT students</p>
          <h1>Learn web development, one step at a time</h1>
          <p>StudyNest is a small platform where students can find course
             notes, tutorials, videos and audio in one place. No sign up,
             no fees. Just pick a topic and start learning.</p>
          <a href="#courses" class="button">Browse courses</a>
        </div>
        <img src="images/hero.svg" alt="Laptop on a desk showing HTML and CSS code on the screen">
      </section>

      <!-- courses (cards are printed with foreach) -->
      <section class="section" id="courses">
        <h2>Popular courses</h2>
        <p class="section-intro">These are the modules most students ask for. Each course
           has notes, practice tasks and a list of useful links.</p>

        <div class="card-grid">

          <?php foreach ($featuredCourses as $index => $course): ?>
          <article class="card<?= $index === 0 ? ' featured' : '' ?>">
            <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">
            <div class="card-body">
              <p class="level"><?= $course["category"]["Level"] ?> &bull; <?= formatDuration((int) $course["category"]["Length"]) ?></p>
              <h3><?= $course["title"] ?></h3>
              <p><?= $course["description"] ?></p>
              <a href="<?= $course["link"] ?>" target="_blank" rel="noopener" class="card-link">Open course &rarr;</a>
            </div>
          </article>
          <?php endforeach; ?>

        </div>
      </section>

      <!-- beginner courses only (array_filter) -->
      <section class="section" id="beginner">
        <h2>Beginner courses</h2>
        <p class="section-intro">New to web development? Start with these.</p>

        <div class="card-grid">

          <?php foreach ($beginnerCourses as $course): ?>
          <article class="card">
            <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">
            <div class="card-body">
              <p class="level"><?= $course["category"]["Level"] ?> &bull; <?= formatDuration((int) $course["category"]["Length"]) ?></p>
              <h3><?= $course["title"] ?></h3>
              <p><?= $course["description"] ?></p>
              <a href="<?= $course["link"] ?>" target="_blank" rel="noopener" class="card-link">Open course &rarr;</a>
            </div>
          </article>
          <?php endforeach; ?>

        </div>
      </section>

      <!-- course at a glance (array_map) + total (array_reduce) -->
      <section class="section" id="glance">
        <h2>Course at a glance</h2>
        <ul class="glance-list">
          <?php foreach ($courseSummaries as $summary): ?>
          <li><?= $summary ?></li>
          <?php endforeach; ?>
        </ul>
        <p class="total-time">Total study time: <?= formatDuration($totalWeeks) ?></p>
      </section>


      <!-- study materials -->
      <section class="section" id="materials">
        <h2>Study materials</h2>
        <p class="section-intro">Handy references and practice games, grouped by type.</p>

        <div class="material-groups">

          <article class="material-box">
            <h3>Documentation</h3>
            <ul>
              <li><a href="https://developer.mozilla.org/" target="_blank" rel="noopener">MDN Web Docs</a></li>
              <li><a href="https://www.w3schools.com/" target="_blank" rel="noopener">W3Schools</a></li>
              <li><a href="https://www.php.net/" target="_blank" rel="noopener">php.net manual</a></li>
            </ul>
          </article>

          <article class="material-box">
            <h3>Practice games</h3>
            <ul>
              <li><a href="https://flexboxfroggy.com/" target="_blank" rel="noopener">Flexbox Froggy</a></li>
              <li><a href="https://cssgridgarden.com/" target="_blank" rel="noopener">CSS Grid Garden</a></li>
            </ul>
          </article>

          <article class="material-box">
            <h3>Tools</h3>
            <ul>
              <li><a href="https://www.sublimetext.com/" target="_blank" rel="noopener">Sublime Text</a></li>
              <li><a href="https://git-scm.com/" target="_blank" rel="noopener">Git</a></li>
              <li><a href="https://github.com/" target="_blank" rel="noopener">GitHub</a></li>
            </ul>
          </article>

        </div>
      </section>

      <!-- video + audio + figure -->
      <section class="section" id="media">
        <h2>Watch &amp; listen</h2>
        <p class="section-intro">Prefer videos or audio over reading? Try these.</p>

        <div class="media-row">

          <figure class="media-item">
            <img src="images/student.svg" alt="Student sitting at a desk studying on a laptop">
            <figcaption>Figure 1: A good study setup is a clean desk, one screen and no distractions.</figcaption>
          </figure>

          <article class="media-item">
            <h3>Video lesson: Flexbox vs Grid</h3>
            <video controls preload="metadata" width="640">
              <source src="media/flexbox-vs-grid.mp4" type="video/mp4">
              Sorry, your browser does not support the video tag.
            </video>
            <p class="media-note">A very short lesson (about 4 seconds): Flexbox or Grid?</p>
          </article>

          <article class="media-item">
            <h3>Audio: study tip</h3>
            <audio controls preload="metadata">
              <source src="media/study-tips.mp3" type="audio/mpeg">
              Sorry, your browser does not support the audio tag.
            </audio>
            <p class="media-note">A quick study tip (about 4 seconds).</p>
          </article>

        </div>
      </section>

      <!-- study tips -->
      <section class="section" id="tips">
        <h2>Study tips</h2>
        <ol class="tips-list">
          <li><strong>Code along.</strong> Do not just watch tutorials, type the code yourself.</li>
          <li><strong>Read the docs.</strong> MDN and W3Schools answer most questions.</li>
          <li><strong>Commit often.</strong> Small Git commits show your progress.</li>
          <li><strong>Test on a phone.</strong> Check your page at 375px, 768px and 1200px.</li>
          <li><strong>Take breaks.</strong> Short breaks help you remember more.</li>
        </ol>
      </section>

    </div>

    <!-- sidebar -->
    <aside id="announcements">
      <h2>Notices</h2>

      <h3>Announcements</h3>
      <ul class="notice-list">
        <li>New Flexbox notes added this week.</li>
        <li>Workshop deployment is open on the student server.</li>
        <li>Weekly revision class every Friday.</li>
      </ul>

      <h3>Upcoming dates</h3>
      <dl class="date-list">
        <dt>Week 7</dt>
        <dd>Assessment Task 1 (practical)</dd>
        <dt>Week 13</dt>
        <dd>Assessment Task 2 (full site)</dd>
      </dl>

      <figure>
        <img src="images/git.svg" alt="Git icon in red">
        <figcaption>Remember to push your work to GitHub.</figcaption>
      </figure>
    </aside>

  </main>

  <!-- ========== FOOTER ========== -->
  <footer>
    <div class="footer-grid">
      <section>
        <h3>StudyNest</h3>
        <p>A student learning resource platform made for the Week 1 and Week 2 workshops.</p>
      </section>

      <section>
        <h3>Quick links</h3>
        <ul>
          <li><a href="#courses">Courses</a></li>
          <li><a href="#materials">Materials</a></li>
          <li><a href="#tips">Study tips</a></li>
        </ul>
      </section>

      <section>
        <h3>Contact</h3>
        <p>Kathmandu, Nepal<br>
           <a href="mailto:hello@studynest.example">hello@studynest.example</a></p>
      </section>
    </div>
    <p class="copyright">&copy; 2026 StudyNest. Built with HTML, CSS and PHP.</p>
  </footer>

</body>
</html>
