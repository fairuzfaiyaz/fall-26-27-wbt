<?php
$portfolio = require __DIR__ . '/data.php';
$profile = $portfolio['profile'];
$projects = $portfolio['projects'];
$featuredProjects = array_values(array_filter($projects, function ($project) {
    return $project['featured'];
}));
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Portfolio of Fairuz Faiyaz, a Computer Science and Engineering student focused on system simulation, C++, and algorithm design.">
    <title>Fairuz Faiyaz | Portfolio</title>
    <link rel="stylesheet" href="html/style.css">
  </head>
  <body>
    <header class="site-header">
      <a class="brand" href="index.php">FF<span>.</span></a>
      <nav class="site-nav" aria-label="Main navigation">
        <a class="active" aria-current="page" href="index.php">Home</a>
        <a href="html/project.php">Projects</a>
        <a href="html/education.php">Education</a>
        <a href="html/experience.php">Experience</a>
        <a href="html/contactme.php">Contact</a>
      </nav>
    </header>

    <main>
      <section class="hero page-width">
        <div class="hero-copy">
          <p class="eyebrow"><span class="status-dot"></span> Computer Science &amp; Engineering</p>
          <h1>Hi, I’m <span>Fairuz Faiyaz.</span></h1>
          <h2><?= htmlspecialchars($profile['headline'], ENT_QUOTES, 'UTF-8') ?></h2>
          <p class="intro"><?= htmlspecialchars($profile['bio'], ENT_QUOTES, 'UTF-8') ?></p>
          <div class="button-row">
            <a class="button button-primary" href="html/project.php">Explore my work <span aria-hidden="true">↗</span></a>
            <a class="button button-secondary" href="<?= htmlspecialchars($profile['github'], ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener noreferrer">GitHub profile</a>
          </div>
          <div class="hero-meta">
            <span><?= count($projects) ?> public repositories</span>
            <span><?= htmlspecialchars($profile['university'], ENT_QUOTES, 'UTF-8') ?></span>
          </div>
        </div>
        <div class="hero-visual">
          <div class="orbit orbit-one"></div>
          <div class="orbit orbit-two"></div>
          <img class="profile-image" src="<?= htmlspecialchars($profile['avatar'], ENT_QUOTES, 'UTF-8') ?>" alt="GitHub profile avatar of Fairuz Faiyaz" onerror="this.onerror=null;this.src='image/profile.jpg';">
          <div class="visual-caption"><span class="caption-mark">&lt;/&gt;</span><span>Building systems<br>that solve real problems</span></div>
        </div>
      </section>

      <section class="section page-width">
        <div class="section-heading">
          <div>
            <p class="eyebrow">Selected work</p>
            <h2>Projects I’m proud of</h2>
          </div>
          <a class="text-link" href="html/project.php">View all <?= count($projects) ?> projects <span aria-hidden="true">→</span></a>
        </div>
        <div class="project-grid featured-grid">
          <?php foreach ($featuredProjects as $project): ?>
            <article class="project-card">
              <div class="card-topline">
                <span class="project-category"><?= htmlspecialchars($project['category'], ENT_QUOTES, 'UTF-8') ?></span>
                <span class="card-arrow" aria-hidden="true">↗</span>
              </div>
              <h3><?= htmlspecialchars($project['name'], ENT_QUOTES, 'UTF-8') ?></h3>
              <p><?= htmlspecialchars($project['description'], ENT_QUOTES, 'UTF-8') ?></p>
              <div class="card-bottom">
                <span class="language-tag"><?= htmlspecialchars($project['language'], ENT_QUOTES, 'UTF-8') ?></span>
                <a href="<?= htmlspecialchars($project['url'], ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener noreferrer" aria-label="View <?= htmlspecialchars($project['name'], ENT_QUOTES, 'UTF-8') ?> on GitHub">GitHub <span aria-hidden="true">↗</span></a>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      </section>

      <section class="section about-section">
        <div class="page-width about-layout">
          <div>
            <p class="eyebrow">A little about me</p>
            <h2>Curious by nature.<br><span>Builder by practice.</span></h2>
          </div>
          <div class="about-detail">
            <p>I enjoy turning complex workflows into clear, working software. My projects span system simulations, desktop applications, web experiences, and machine learning.</p>
            <div class="skill-list" aria-label="Technical skills">
              <?php foreach ($profile['skills'] as $skill): ?>
                <span><?= htmlspecialchars($skill, ENT_QUOTES, 'UTF-8') ?></span>
              <?php endforeach; ?>
            </div>
            <a class="text-link" href="html/experience.php">More about my work <span aria-hidden="true">→</span></a>
          </div>
        </div>
      </section>

      <section class="contact-banner page-width">
        <div>
          <p class="eyebrow">Let’s connect</p>
          <h2>Have an interesting idea?</h2>
        </div>
        <a class="button button-primary" href="html/contactme.php">Get in touch <span aria-hidden="true">↗</span></a>
      </section>
    </main>

    <footer class="site-footer page-width">
      <span>© <?= date('Y') ?> Fairuz Faiyaz</span>
      <a href="<?= htmlspecialchars($profile['github'], ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener noreferrer">@<?= htmlspecialchars($profile['username'], ENT_QUOTES, 'UTF-8') ?> on GitHub ↗</a>
    </footer>
  </body>
</html>
