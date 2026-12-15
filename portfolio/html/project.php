<?php
$portfolio = require __DIR__ . '/../data.php';
$projects = $portfolio['projects'];
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Public GitHub projects by Fairuz Faiyaz across system simulation, machine learning, web development, and more.">
    <title>Projects | Fairuz Faiyaz</title>
    <link rel="stylesheet" href="style.css">
  </head>
  <body>
    <header class="site-header">
      <a class="brand" href="../index.php">FF<span>.</span></a>
      <nav class="site-nav" aria-label="Main navigation">
        <a href="../index.php">Home</a>
        <a class="active" aria-current="page" href="project.php">Projects</a>
        <a href="education.php">Education</a>
        <a href="experience.php">Experience</a>
        <a href="contactme.php">Contact</a>
      </nav>
    </header>
    <main>
      <section class="page-hero page-width">
        <p class="eyebrow">Things I’ve built</p>
        <h1>Projects<span>.</span></h1>
        <p>A collection of <?= count($projects) ?> public repositories spanning systems, simulations, machine learning, and web development.</p>
      </section>
      <section class="section page-width">
        <div class="project-grid">
          <?php foreach ($projects as $project): ?>
            <article class="project-card">
              <div class="card-topline">
                <span class="project-category"><?= htmlspecialchars($project['category'], ENT_QUOTES, 'UTF-8') ?></span>
                <span class="card-arrow" aria-hidden="true">↗</span>
              </div>
              <h2><?= htmlspecialchars($project['name'], ENT_QUOTES, 'UTF-8') ?></h2>
              <p><?= htmlspecialchars($project['description'], ENT_QUOTES, 'UTF-8') ?></p>
              <div class="card-bottom">
                <span class="language-tag"><?= htmlspecialchars($project['language'], ENT_QUOTES, 'UTF-8') ?></span>
                <div class="project-links">
                  <?php if ($project['homepage'] !== ''): ?>
                    <a href="<?= htmlspecialchars($project['homepage'], ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener noreferrer">Live demo <span aria-hidden="true">↗</span></a>
                  <?php endif; ?>
                  <a href="<?= htmlspecialchars($project['url'], ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener noreferrer">Source <span aria-hidden="true">↗</span></a>
                </div>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      </section>
    </main>
    <footer class="site-footer page-width">
      <span>© <?= date('Y') ?> Fairuz Faiyaz</span>
      <a href="https://github.com/fairuzfaiyaz" target="_blank" rel="noopener noreferrer">@fairuzfaiyaz on GitHub ↗</a>
    </footer>
  </body>
</html>
