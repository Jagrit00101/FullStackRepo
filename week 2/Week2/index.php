<?php
require_once 'functions.php';

$featuredCourses = [
    [
        "title" => "HTML Structure",
        "description" => "Use semantic tags to organize clear web pages.",
        "image" => "https://www.parsehub.com/blog/content/images/size/w2000/2019/09/html-scraping.jpg",
        "alt" => "Laptop on a study desk",
        "category" => ["Level" => "Beginner", "Length" => "6 weeks"]
    ],
    [
        "title" => "CSS Layouts",
        "description" => "Arrange sections with Flexbox, Grid, and media queries.",
        "image" => "https://miro.medium.com/v2/resize:fit:1400/0*6zs8a4sWecKzE1sU",
        "alt" => "Code shown on a monitor",
        "category" => ["Level" => "Beginner", "Length" => "5 weeks"]
    ],
    [
        "title" => "Coding Practice",
        "description" => "Build small projects to test what you learn.",
        "image" => "https://images.unsplash.com/photo-1555066931-4365d14bab8c?auto=format&fit=crop&w=600&q=80",
        "alt" => "Programming code on screen",
        "category" => ["Level" => "Intermediate", "Length" => "5 weeks"]
    ],
    [
        "title" => "Core Concepts",
        "description" => "Keep notes short and review key rules regularly.",
        "image" => "https://images.unsplash.com/photo-1509228468518-180dd4864904?auto=format&fit=crop&w=600&q=80",
        "alt" => "Notebook with math formulas",
        "category" => ["Level" => "Beginner", "Length" => "3 weeks"]
    ]
];

$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");
$courseSummaries = getCourseSummaries($featuredCourses);
$totalWeeks = getTotalWeeks($featuredCourses);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Campus Notes Hub</title>
  <link rel="stylesheet" href="Style.css">
</head>
<body>


  <header class="header">
    <h1>Jagrit School</h1>
    <nav>
      <a href="#lessons">Lessons</a>
      <a href="#media">Audio & Video</a>
      <a href="#resources">Links</a>
      <a href="#footer">Info</a>
    </nav>
  </header>


  <section class="banner">
    <h2>Simple Study Materials in One Place</h2>
    <p>Organized notes, practice guides, and media lessons for everyday revision.</p>
    <a href="#lessons" class="btn">Start Learning</a>
  </section>


  <section class="layout">

    <main class="main">


      <section id="lessons">
        <h2>Study Topics</h2>
        <section class="cards-grid">
          <?php foreach ($featuredCourses as $course): ?>
            <article class="card">
              <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">
              <h3><?= $course["title"] ?></h3>
              <p><?= $course["description"] ?></p>
              <span><?= $course["category"]["Level"] ?>, <?= $course["category"]["Length"] ?></span>
            </article>
          <?php endforeach; ?>
        </section>
      </section>


      <section id="beginner">
        <h2>Beginner Courses</h2>
        <section class="cards-grid">
          <?php foreach ($beginnerCourses as $course): ?>
            <article class="card">
              <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">
              <h3><?= $course["title"] ?></h3>
              <p><?= $course["description"] ?></p>
              <span><?= $course["category"]["Level"] ?>, <?= $course["category"]["Length"] ?></span>
            </article>
          <?php endforeach; ?>
        </section>
      </section>


      <section id="glance">
        <h2>Course at a glance</h2>
        <ul>
          <?php foreach ($courseSummaries as $summary): ?>
            <li><?= $summary ?></li>
          <?php endforeach; ?>
        </ul>
        <p>Total study time: <?= formatDuration($totalWeeks) ?></p>
      </section>


      <section id="media">
        <h2>Audio & Video</h2>
        <section class="media-flex">
          <article class="card">
            <h3>Audio Guide</h3>
            <audio controls>
              <source src="https://www.soundhelix.com/examples/mp3/SoundHelix-Song-1.mp3" type="audio/mpeg">
              Audio not supported.
            </audio>
          </article>

          <article class="card">
            <h3>Video Guide</h3>
            <video controls>
              <source src="video1.mp4" type="video/mp4">
              Video not supported.
            </video>
          </article>
        </section>

        <figure class="card">
          <img src="https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&w=800&q=80" alt="Desk with laptop and study notes">
          <figcaption>A quiet workspace makes focusing easier.</figcaption>
        </figure>
      </section>


      <section id="resources">
        <h2>Helpful Links</h2>
        <ul>
          <li><a href="https://developer.mozilla.org/" target="_blank">MDN Web Docs</a></li>
          <li><a href="https://www.w3schools.com/" target="_blank">W3Schools</a></li>
          <li><a href="https://github.com/" target="_blank">GitHub</a></li>
        </ul>
      </section>

    </main>

    <aside class="sidebar">
      <h3>Quick Notices</h3>
      <ul>
        <li>Week 1 Workshop due</li>
        <li>Push to week1 branch</li>
        <li>Upload via SCP</li>
      </ul>

      <h3>Study Steps</h3>
      <ol>
        <li>Read the topic summary</li>
        <li>Watch or listen to media</li>
        <li>Practice in your editor</li>
      </ol>
    </aside>
  </section>


  <footer id="footer" class="footer">
    <section class="footer-grid">
      <p><strong>Jagrit School</strong></p>
      <p>Student Resource Portal</p>
      <p><a href="#lessons">Top of Page</a></p>
    </section>
    <p class="small">&copy; 2026 Campus Notes Hub</p>
  </footer>

</body>
</html>