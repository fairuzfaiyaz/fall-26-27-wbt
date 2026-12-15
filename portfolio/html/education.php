<?php
$portfolio = require __DIR__ . '/../data.php';
$profile = $portfolio['profile'];
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Education and academic background of Fairuz Faiyaz.">
    <title>Education | Fairuz Faiyaz</title>
    <link rel="stylesheet" href="style.css">
  </head>
  <body>
    <header class="site-header">
      <a class="brand" href="../index.php">FF<span>.</span></a>
      <nav class="site-nav" aria-label="Main navigation">
        <a href="../index.php">Home</a>
        <a href="project.php">Projects</a>
        <a class="active" aria-current="page" href="education.php">Education</a>
        <a href="experience.php">Experience</a>
        <a href="contactme.php">Contact</a>
      </nav>
    </header>
    <main>
      <section class="page-hero page-width">
        <p class="eyebrow">Learning journey</p>
        <h1>Education<span>.</span></h1>
        <p>Building a strong foundation in computing, software design, and problem solving.</p>
      </section>
      <section class="section page-width">
        <article class="education-card">
          <div class="education-mark">AIUB</div>
          <div class="education-content">
            <p class="eyebrow"><?= htmlspecialchars($profile['education_status'], ENT_QUOTES, 'UTF-8') ?></p>
            <h2><?= htmlspecialchars($profile['degree'], ENT_QUOTES, 'UTF-8') ?></h2>
            <h3><?= htmlspecialchars($profile['university'], ENT_QUOTES, 'UTF-8') ?></h3>
            <p>My academic journey at AIUB is complemented by hands-on work in web technologies, data structures, system simulation, and software development.</p>
            <a class="text-link" href="https://www.aiub.edu/" target="_blank" rel="noopener noreferrer">Visit AIUB <span aria-hidden="true">↗</span></a>
          </div>
        </article>
      </section>
    </main>
    <footer class="site-footer page-width">
      <span>© <?= date('Y') ?> Fairuz Faiyaz</span>
      <a href="https://github.com/fairuzfaiyaz" target="_blank" rel="noopener noreferrer">@fairuzfaiyaz on GitHub ↗</a>
    </footer>
  </body>
</html>
