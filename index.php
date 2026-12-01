<?php // Week 2: course cards are generated from a PHP array. ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dada Learns</title>
  <link rel="stylesheet" href="index.css">
</head>
<body>

  <header>
    <h1>Messi</h1>
    <p>peace is pace.</p>
  </header>

  <nav>
    <ul>
      <li><a href="#home">Home</a></li>
      <li><a href="#courses">Courses</a></li>
      <li><a href="#tutorials">Tutorials</a></li>
      <li><a href="#resources">Resources</a></li>
      <li><a href="#contact">Contact</a></li>
    </ul>
  </nav>

  <hr>


  <main>
    <section id="home">
          <h2>Welcome to Messi's platform</h2>
      <p>Messi's platform is a platform that teaches everyone everything.</p>

      <figure>
        <img src="download.jpg" alt="Students learning together" width="500">
        <div>Figure 1: Learning is easier when you practice every day.</div>
      </figure>
    </section>

    <?php
    $courses = [
      [
        "title" => "HTML Basics",
        "description" => "Learn how to build web pages.",
        "image" => "images/html.png",
        "alt" => "HTML code displayed on a screen",
        "category" => "Web Development"
      ],
      [
        "title" => "Introduction to CSS",
        "description" => "Add colors, fonts, and layouts.",
        "image" => "images/css.png",
        "alt" => "CSS styling code displayed on a screen",
        "category" => "Web Design"
      ],
     
    ];
    ?>

    <section id="courses">
      <h2>Popular Courses</h2>

      <?php foreach ($courses as $course): ?>
        <article>
          <img
            src="<?= htmlspecialchars($course['image']) ?>"
            alt="<?= htmlspecialchars($course['alt']) ?>"
          >
          <h3><?= htmlspecialchars($course['title']) ?></h3>
          <p><?= htmlspecialchars($course['description']) ?></p>
          <span><?= htmlspecialchars($course['category']) ?></span>
        </article>
      <?php endforeach; ?>
    </section>
    <video width="500" height="300" controls>
            <source src="tree.mp4" type="video/mp4">
        </video>
        

    <section id="tutorials">
      <audio controls>
                <source src="Redbone- Come And Get Your Love (1974).mp3" type="audio/mpeg">
        </audio>
      <h2>Latest Tutorials</h2>

      <article>
        <h3>How to Create a Simple Web Page</h3>
        <p>Posted on 20 November 2026</p>
        <p>Follow these steps to write your first HTML file and open it in a browser.</p>
      </article>

      <article>
        <h3>Study Tips for Beginners</h3>
        <p>Posted on 15 November 2026</p>
        <p>Short, regular study sessions work better than long, rare ones.</p>
      </article>
    </section>

  </main>

  <aside>
    <h2>Quick Info</h2>

    <h3>Study Tips</h3>
    <ul>
      <li>Study for 25 minutes, then rest for 5.</li>
      <li>Practice what you learn.</li>
      <li>Review your notes weekly.</li>
    </ul>

    <h3>Useful Links</h3>
    <ul>
      <li><a href="#">Course Schedule</a></li>
      <li><a href="#">Student Forum</a></li>
      <li><a href="#">Help Center</a></li>
    </ul>
  </aside>

  <hr>

  <section id="resources">
    <h2>Resources</h2>
    <p>Download for free to support your learning.</p>
  </section>

  <section id="contact">
    <h2>Contact Us</h2>
    <p>Email: <a href="jenish@learingplatform.org">hello@learnhub.example</a></p>
  </section>

  <hr>

  <footer>
    <p>&copy; 2026 Jenish. All rights reserved.</p>
    <p><a href="#">Privacy Policy</a> | <a href="#">Terms of Use</a></p>
  </footer>

</body>
</html>