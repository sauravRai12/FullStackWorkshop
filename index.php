<?php
require_once 'functions.php';

$featuredCourses = [
  [
    "title" => "Mathematics",
    "description" => "Algebra, derivatives and statistics for advanced revision.",
    "image" => "images/mathematics.jpg",
    "alt" => "Notebook with equations, a pencil and a calculator on a wooden desk",
    "category" => [
      "Level" => "Advanced",
      "Length" => "8 weeks"
    ]
  ],
  [
    "title" => "Science",
    "description" => "Physics, chemistry and biology topics for revision.",
    "image" => "images/science.jpg",
    "alt" => "Five colourful laboratory flasks on a wooden stand",
    "category" => [
      "Level" => "Intermediate",
      "Length" => "7 weeks"
    ]
  ],
  [
    "title" => "English",
    "description" => "Grammar rules and essay structures to practise with.",
    "image" => "images/english.jpg",
    "alt" => "Open handwritten notebook with a pen resting on the page",
    "category" => [
      "Level" => "Beginner",
      "Length" => "4 weeks"
    ]
  ],
  [
    "title" => "Computer",
    "description" => "Programming and cyber security concepts for revision.",
    "image" => "images/computer.jpg",
    "alt" => "Laptop screen showing code, with glowing programming language logos",
    "category" => [
      "Level" => "Intermediate",
      "Length" => "6 weeks"
    ]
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
  <title>ParikshyaAdda</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header class="site-header">
    <nav>
      <a href="#" class="logo">Parikshya<span>Adda</span></a>
      <ul class="nav-links">
        <li><a href="#subjects">Subjects</a></li>
        <li><a href="#lessons">Lessons</a></li>
        <li><a href="#contact">Contact</a></li>
      </ul>
    </nav>
  </header>

  <main>
    <div class="content">
      <section class="hero">
        <div class="hero-text">
          <h1>ParikshyaAdda</h1>
          <p>Revise smarter before your exams. Find your subjects and
             revision lessons in one place, so you spend your time
             studying instead of searching.</p>
          <a href="#subjects" class="button">Browse subjects</a>
        </div>
      </section>

      <section class="gallery-section" id="subjects">
        <h2>Subjects</h2>
        <div class="gallery">
          <?php foreach ($featuredCourses as $course): ?>
          <article class="card">
            <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">
            <div class="card-body">
              <p class="card-meta"><span><?= $course["category"]["Level"] ?></span><?= $course["category"]["Length"] ?></p>
              <h3><?= $course["title"] ?></h3>
              <p><?= $course["description"] ?></p>
            </div>
          </article>
          <?php endforeach; ?>
        </div>
      </section>

      <section id="beginner">
        <h2>Beginner Subjects</h2>
        <div class="gallery">
          <?php foreach ($beginnerCourses as $course): ?>
          <article class="card">
            <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">
            <div class="card-body">
              <p class="card-meta"><span><?= $course["category"]["Level"] ?></span><?= $course["category"]["Length"] ?></p>
              <h3><?= $course["title"] ?></h3>
              <p><?= $course["description"] ?></p>
            </div>
          </article>
          <?php endforeach; ?>
        </div>
      </section>

      <section id="glance">
        <h2>Course at a Glance</h2>
        <ul>
          <?php foreach ($courseSummaries as $summary): ?>
          <li><?= $summary ?></li>
          <?php endforeach; ?>
        </ul>
        <p class="total">Total study time: <?= formatDuration($totalWeeks) ?></p>
      </section>

      <section id="lessons">
        <h2>Video and Audio Lessons</h2>
        <article>
          <h3>Video Lesson: HTML Revision</h3>
          <figure>
            <video controls>
              <source src="video/revision_lesson.mp4" type="video/mp4">
            </video>
            <figcaption>A short lesson on HTML.</figcaption>
          </figure>
          <p>This lesson recaps the basics of HTML and helps you revise for your exam.</p>
        </article>

        <article>
          <h3>Audio Recap: Revision Summary</h3>
          <audio controls>
            <source src="audio/revision_recap.mp3" type="audio/mpeg">
          </audio>
          <p>A four-minute spoken summary of the HTML quick crash course.</p>
        </article>
      </section>
    </div>
    <aside>
      <h2>Useful Links</h2>
      <ul>
        <li><a href="#subjects">All subjects</a></li>
        <li><a href="#lessons">Video and audio lessons</a></li>
      </ul>
    </aside>
  </main>

  <footer id="contact">
    <p>ParikshyaAdda, Naxal, Kathmandu</p>
    <p class="footer-mail"><a href="mailto:hello@parikshyaadda.example">hello@parikshyaadda.example</a></p>
    <small>Built for 5CS045 Full Stack Web Development, Week 2.</small>
  </footer>
</body>
</html>