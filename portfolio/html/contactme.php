<?php
$portfolio = require __DIR__ . '/../data.php';
$profile = $portfolio['profile'];
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Connect with Fairuz Faiyaz on GitHub or LinkedIn.">
    <title>Contact | Fairuz Faiyaz</title>
    <link rel="stylesheet" href="style.css">
  </head>
  <body>
    <header class="site-header">
      <a class="brand" href="../index.php">FF<span>.</span></a>
      <nav class="site-nav" aria-label="Main navigation">
        <a href="../index.php">Home</a>
        <a href="project.php">Projects</a>
        <a href="education.php">Education</a>
        <a href="experience.php">Experience</a>
        <a class="active" aria-current="page" href="contactme.php">Contact</a>
      </nav>
    </header>
    <main>
      <section class="contact-page page-width">
        <p class="eyebrow">Say hello</p>
        <h1>Let’s connect<span>.</span></h1>
        <p class="contact-copy">Interested in a project, collaboration, or just want to talk about building things? Find me on GitHub or LinkedIn.</p>
        <div class="contact-links">
          <a class="contact-link-card" href="<?= htmlspecialchars($profile['github'], ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener noreferrer">
            <span class="contact-icon">GH</span>
            <span><strong>GitHub</strong><small>@<?= htmlspecialchars($profile['username'], ENT_QUOTES, 'UTF-8') ?></small></span>
            <span class="card-arrow" aria-hidden="true">↗</span>
          </a>
          <a class="contact-link-card" href="<?= htmlspecialchars($profile['linkedin'], ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener noreferrer">
            <span class="contact-icon">in</span>
            <span><strong>LinkedIn</strong><small>Connect professionally</small></span>
            <span class="card-arrow" aria-hidden="true">↗</span>
          </a>
        </div>
      </section>
    </main>
    <footer class="site-footer page-width">
      <span>© <?= date('Y') ?> Fairuz Faiyaz</span>
      <a href="<?= htmlspecialchars($profile['github'], ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener noreferrer">@<?= htmlspecialchars($profile['username'], ENT_QUOTES, 'UTF-8') ?> on GitHub ↗</a>
    </footer>
  </body>
</html>