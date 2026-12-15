<?php
$portfolio = require __DIR__ . '/../data.php';
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Project-based experience and areas of focus for Fairuz Faiyaz.">
    <title>Experience | Fairuz Faiyaz</title>
    <link rel="stylesheet" href="style.css">
  </head>
  <body>
    <header class="site-header">
      <a class="brand" href="../index.php">FF<span>.</span></a>
      <nav class="site-nav" aria-label="Main navigation">
        <a href="../index.php">Home</a>
        <a href="project.php">Projects</a>
        <a href="education.php">Education</a>
        <a class="active" aria-current="page" href="experience.php">Experience</a>
        <a href="contactme.php">Contact</a>
      </nav>
    </header>
    <main>
      <section class="page-hero page-width">
        <p class="eyebrow">Learning by building</p>
        <h1>Project experience<span>.</span></h1>
        <p>Hands-on experience across software projects, from low-level logic to full user-facing applications.</p>
      </section>
      <section class="section page-width">
        <div class="experience-list">
          <article class="experience-item">
            <span class="experience-number">01</span>
            <div>
              <p class="eyebrow">C++ · C# · Java</p>
              <h2>System simulation &amp; application logic</h2>
              <p>Designed academic projects that model real workflows, including visa queues, hospital resources, turf scheduling, and airport operations.</p>
              <a class="text-link" href="project.php">Explore systems projects <span aria-hidden="true">→</span></a>
            </div>
          </article>
          <article class="experience-item">
            <span class="experience-number">02</span>
            <div>
              <p class="eyebrow">Data structures &amp; algorithms</p>
              <h2>Turning concepts into working systems</h2>
              <p>Applied linked lists, stacks, trees, graphs, and queue-based logic to practical problem-solving and simulation exercises.</p>
              <a class="text-link" href="https://github.com/fairuzfaiyaz/Embassy-Consulate-Line-System" target="_blank" rel="noopener noreferrer">See an example <span aria-hidden="true">↗</span></a>
            </div>
          </article>
          <article class="experience-item">
            <span class="experience-number">03</span>
            <div>
              <p class="eyebrow">Python · PyTorch · scikit-learn</p>
              <h2>Machine learning experiments</h2>
              <p>Explored recommendation, image classification, and regression projects with Python-based machine learning tools.</p>
              <a class="text-link" href="project.php">Browse ML projects <span aria-hidden="true">→</span></a>
            </div>
          </article>
          <article class="experience-item">
            <span class="experience-number">04</span>
            <div>
              <p class="eyebrow">JavaScript · React · HTML · CSS</p>
              <h2>Web experiences</h2>
              <p>Built web interfaces and application prototypes, from static page recreations to modern React experiences and workflow-focused apps.</p>
              <a class="text-link" href="project.php">Browse web projects <span aria-hidden="true">→</span></a>
            </div>
          </article>
        </div>
      </section>
    </main>
    <footer class="site-footer page-width">
      <span>© <?= date('Y') ?> Fairuz Faiyaz</span>
      <a href="https://github.com/fairuzfaiyaz" target="_blank" rel="noopener noreferrer">@fairuzfaiyaz on GitHub ↗</a>
    </footer>
  </body>
</html>