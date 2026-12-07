<?php
  require_once 'functions.php';
  require_once 'functions.php'; 

  $featuredCourses = [
    [
      "title" => "HTML & CSS Basics",
      "description" => "Build your first responsive web page step by step.",
      "image" => "html.webp",
      "alt" => "pic with a laptop",
      "category" => ["Level" => "Beginner", "Modules" => 6, "Length" => "6 weeks"]
    ],
    [
      "title" => "Databases with SQL",
      "description" => "Design tables, write queries and join data.",
      "image" => "html.webp",
      "alt" => "pic with a laptop",
      "category" => ["Level" => "Intermediate", "Modules" => 8, "Length" => "8 weeks"]
    ],
    [
      "title" => "Maths for Computing",
      "description" => "Logic, sets and algebra explained with examples.",
      "image" => "html.webp",
      "alt" => "pic with a laptop",
      "category" => ["Level" => "Beginner", "Modules" => 5, "Length" => "5 weeks"]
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
  <title>Study Shelf</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <header>
    <nav>
      <div class="nav-bar-header">
        <h1 class="logo">Study Shelf</h1>
      </div>
      <ul class='nav-ul'>
        <li><a>home</a></li>
        <li><a>about us</a></li>
        <li><a>samples</a></li>
        <li><a>contact us</a></li>
      </ul>
    </nav>
  </header>

  <section class="main-section-one">
    <div class="hero-section">
      <div class="video-text">
        <h1>Find Notes,Tutorials and videos in one place</h1>
        <p>Practice real world skill with 98.32% chances of landing a job</p>
        <button id="hero-button">Browse Courses</button>
      </div>
      <div class="video">
        <video controls width="600">
          <source src="video.mp4" type="video/mp4">
          Your browser does not support the video tag.
        </video>
      </div>
    </div>
  </section>

  <div class="layout">
    <main>
      <section class="featured-section">
        <div class="featured-courses">
          <h2>Featured courses</h2>
        </div>

        <div class="cards">
          <?php foreach ($featuredCourses as $course): ?>
            <article class="card-1">
              <img alt="<?= htmlspecialchars($course["alt"]) ?>" src="<?= htmlspecialchars($course["image"]) ?>">
              <h3><?= htmlspecialchars($course["title"]) ?></h3>
              <p><?= htmlspecialchars($course["description"]) ?></p>
              <div class="span-btns">
                <span><?= htmlspecialchars($course["category"]["Level"]) ?></span>
                <span><?= htmlspecialchars($course["category"]["Modules"]) ?> modules</span>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      </section>

      <section class="featured-section">
        <div class="featured-courses">
          <h2>Beginner Courses</h2>
        </div>

        <div class="cards">
          <?php foreach ($beginnerCourses as $course): ?>
            <article class="card-1">
              <img alt="<?= htmlspecialchars($course["alt"]) ?>" src="<?= htmlspecialchars($course["image"]) ?>">
              <h3><?= htmlspecialchars($course["title"]) ?></h3>
              <p><?= htmlspecialchars($course["description"]) ?></p>
              <div class="span-btns">
                <span><?= htmlspecialchars($course["category"]["Level"]) ?></span>
                <span><?= htmlspecialchars($course["category"]["Modules"]) ?> modules</span>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      </section>

      <section class="featured-section">
        <div class="featured-courses">
          <h2>Course at a glance</h2>
        </div>

        <ul>
          <?php foreach ($courseSummaries as $summary): ?>
            <li><?= htmlspecialchars($summary) ?></li>
          <?php endforeach; ?>
        </ul>
        <p>Total study time: <?= formatDuration($totalWeeks) ?></p>
      </section>

      <section class="media-section">
        <div class="featured-courses">
          <h2>Watch &amp; listen</h2>
        </div>

        <div class="media-row">
          <figure>
            <video controls preload="metadata">
              <source src="video.mp4" type="video/mp4">
              Your browser does not support the video tag.
            </video>
          </figure>

          <div class="audio-box">
            <h3>Podcast: Study Smarter</h3>
            <p>Listen on the go while you travel to campus.</p>
            <audio controls>
              <source src="audio.mp3" type="audio/mpeg">
              Your browser does not support the audio element.
            </audio>
          </div>
        </div>
      </section>
    </main>

    <aside>
      <div class="panel">
        <h2>Announcements</h2>
        <ul>
          <li>Week 1 workshop due Friday.</li>
          <li>New SQL notes added.</li>
          <li>Library open late during exam week.</li>
        </ul>
      </div>

      <div class="panel">
        <h2>Useful links</h2>
        <ul>
          <li><a href="https://developer.mozilla.org/" target="_blank">MDN Web Docs</a></li>
          <li><a href="https://css-tricks.com/snippets/css/a-guide-to-flexbox/" target="_blank">Flexbox guide</a></li>
          <li><a href="https://css-tricks.com/snippets/css/complete-guide-grid/" target="_blank">Grid guide</a></li>
        </ul>
      </div>
    </aside>
  </div>

  <footer>
    <div class="footer">
      <div class="footer-div">
        <h2>Study shelf</h2>
        <p>A student learning resource platform built with HTML and CSS.</p>
      </div>
      <div class="footer-div">
        <h2>Explore</h2>
        <ul>
          <li><a>Courses</a></li>
          <li><a>Watch and listen</a></li>
          <li><a>Study Guide</a></li>
        </ul>
      </div>
      <div class="footer-div">
        <h2>Email:<a>studyshelf@edu.gmail.com</a></h2>
        <p>Kathmandu, Nepal</p>
      </div>
    </div>
  </footer>
</body>
</html>