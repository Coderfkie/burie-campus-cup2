<?php
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/config/database.php';

$pageTitle = 'Home';

$teamCount = (int)$pdo->query(
    "SELECT COUNT(*) FROM teams WHERE is_active = 1"
)->fetchColumn();

$season = $pdo->query(
    "SELECT name, year_label, status FROM seasons ORDER BY id DESC LIMIT 1"
)->fetch();

$teams = $pdo->query(
    "SELECT name, short_name FROM teams WHERE is_active = 1 ORDER BY name"
)->fetchAll();

require __DIR__ . '/includes/header.php';
?>
<section class="hero">
  <div class="hero-content">
    <span class="eyebrow">THE OFFICIAL CAMPUS FOOTBALL TOURNAMENT</span>
    <h1>ONE CAMPUS.<br><em>ONE CHAMPION.</em></h1>
    <p>Follow every fixture, result, team and moment of Burie Campus Cup.</p>
    <div class="hero-actions">
      <a class="button button-primary" href="fixtures.php">View Fixtures</a>
      <a class="button button-outline" href="standings.php">League Table</a>
    </div>
  </div>
  <div class="hero-ball" aria-hidden="true"><img src="assets/images/dmu-burie-campus-logo.jpg" alt=""></div>
</section>

<section class="section">
  <div class="section-heading">
    <div><span class="eyebrow">THE COMPETITION</span><h2>Burie Campus Cup</h2></div>
    <span class="status-pill"><?= e(strtoupper($season['status'] ?? 'UPCOMING')) ?></span>
  </div>
  <div class="stats-grid">
    <article class="stat-card"><strong><?= $teamCount ?></strong><span>Participating Teams</span></article>
    <article class="stat-card"><strong>21</strong><span>League Matches</span></article>
    <article class="stat-card"><strong>4</strong><span>Playoff Qualifiers</span></article>
    <article class="stat-card"><strong>20</strong><span>Players per Team</span></article>
  </div>
</section>

<section class="section">
  <div class="section-heading">
    <div><span class="eyebrow">MEET THE COMPETITORS</span><h2>Participating Teams</h2></div>
    <a class="text-link" href="teams.php">All teams →</a>
  </div>
  <div class="team-grid">
    <?php foreach ($teams as $team): ?>
      <article class="team-card">
        <div class="team-icon">⚽</div>
        <h3><?= e($team['name']) ?></h3>
        <span><?= e($team['short_name'] ?? '') ?></span>
      </article>
    <?php endforeach; ?>
  </div>
</section>

<section class="section callout">
  <div>
    <span class="eyebrow">THE ROAD TO THE FINAL</span>
    <h2>Every match matters.</h2>
    <p>Seven teams compete in the league. The top four advance to the semi-finals.</p>
  </div>
  <a class="button button-primary" href="standings.php">Explore Standings</a>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
