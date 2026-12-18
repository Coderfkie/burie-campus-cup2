<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';
$teamId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$teamId || $teamId < 1) {
    http_response_code(404);
    $pageTitle = 'Team not found';
    require __DIR__ . '/includes/header.php';
    echo '<section class="section"><div class="empty-state"><h1>Team not found</h1><p>The requested team profile does not exist.</p><a class="button button-primary" href="teams.php">Back to teams</a></div></section>';
    require __DIR__ . '/includes/footer.php';
    exit;
}

$stmt = $pdo->prepare('SELECT id, name, short_name, slug, logo, description, is_active FROM teams WHERE id=? AND is_active=1 LIMIT 1');
$stmt->execute([$teamId]);
$team = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$team) {
    http_response_code(404);
    $pageTitle = 'Team not found';
    require __DIR__ . '/includes/header.php';
    echo '<section class="section"><div class="empty-state"><h1>Team not found</h1><p>This team is unavailable or inactive.</p><a class="button button-primary" href="teams.php">Back to teams</a></div></section>';
    require __DIR__ . '/includes/footer.php';
    exit;
}
$pageTitle = $team['name'];

$season = $pdo->query("SELECT id, name, year_label FROM seasons ORDER BY (status='active') DESC, id DESC LIMIT 1")->fetch(PDO::FETCH_ASSOC);
$seasonId = $season ? (int)$season['id'] : 0;

$playerStmt = $pdo->prepare("SELECT id, full_name, jersey_number, position, photo, is_captain FROM players WHERE team_id=? AND is_active=1 ORDER BY is_captain DESC, FIELD(position,'goalkeeper','defender','midfielder','forward'), jersey_number IS NULL, jersey_number, full_name");
$playerStmt->execute([$teamId]);
$players = $playerStmt->fetchAll(PDO::FETCH_ASSOC);

$stats = ['played'=>0,'won'=>0,'drawn'=>0,'lost'=>0,'gf'=>0,'ga'=>0,'points'=>0];
if ($seasonId) {
    $statsStmt = $pdo->prepare("SELECT COUNT(*) played,
      SUM(CASE WHEN (home_team_id=? AND home_score>away_score) OR (away_team_id=? AND away_score>home_score) THEN 1 ELSE 0 END) won,
      SUM(CASE WHEN home_score=away_score THEN 1 ELSE 0 END) drawn,
      SUM(CASE WHEN (home_team_id=? AND home_score<away_score) OR (away_team_id=? AND away_score<home_score) THEN 1 ELSE 0 END) lost,
      SUM(CASE WHEN home_team_id=? THEN home_score ELSE away_score END) gf,
      SUM(CASE WHEN home_team_id=? THEN away_score ELSE home_score END) ga
      FROM matches WHERE season_id=? AND status='completed' AND (home_team_id=? OR away_team_id=?)");
    $statsStmt->execute([$teamId,$teamId,$teamId,$teamId,$teamId,$teamId,$seasonId,$teamId,$teamId]);
    $row = $statsStmt->fetch(PDO::FETCH_ASSOC) ?: [];
    foreach (['played','won','drawn','lost','gf','ga'] as $key) $stats[$key] = (int)($row[$key] ?? 0);
    $stats['points'] = $stats['won'] * 3 + $stats['drawn'];
}

$matchStmt = $pdo->prepare("SELECT m.id, m.match_date, m.kickoff_time, m.stage, m.home_score, m.away_score, m.status,
  ht.name home_name, at.name away_name
  FROM matches m JOIN teams ht ON ht.id=m.home_team_id JOIN teams at ON at.id=m.away_team_id
  WHERE m.status='completed' AND (m.home_team_id=? OR m.away_team_id=?)
  ORDER BY m.match_date DESC, m.kickoff_time DESC, m.id DESC LIMIT 8");
$matchStmt->execute([$teamId,$teamId]);
$recentMatches = $matchStmt->fetchAll(PDO::FETCH_ASSOC);

$positionLabels = ['goalkeeper'=>'Goalkeeper','defender'=>'Defender','midfielder'=>'Midfielder','forward'=>'Forward'];
require __DIR__ . '/includes/header.php';
?>
<section class="page-banner team-detail-banner">
  <a class="team-back-link" href="teams.php">← All teams</a>
  <div class="team-detail-heading">
    <?php if (!empty($team['logo'])): ?><img class="team-detail-logo" src="<?= e($team['logo']) ?>" alt="<?= e($team['name']) ?> logo">
    <?php else: ?><div class="team-detail-logo team-profile-placeholder">⚽</div><?php endif; ?>
    <div><span class="eyebrow">TEAM PROFILE</span><h1><?= e($team['name']) ?></h1><?php if (!empty($team['short_name'])): ?><p class="team-short-name"><?= e($team['short_name']) ?></p><?php endif; ?></div>
  </div>
  <?php if (!empty($team['description'])): ?><p class="team-detail-description"><?= nl2br(e($team['description'])) ?></p><?php else: ?><p class="team-detail-description">Official squad profile for <?= e($team['name']) ?> in the Burie Campus Cup.</p><?php endif; ?>
</section>
<section class="section team-detail-section">
  <div class="section-heading"><div><span class="eyebrow">SEASON PERFORMANCE</span><h2><?= $season ? e($season['name'].' '.$season['year_label']) : 'Tournament record' ?></h2></div></div>
  <div class="team-record-grid">
    <article class="stat-card"><strong><?= $stats['played'] ?></strong><span>Played</span></article>
    <article class="stat-card"><strong><?= $stats['won'] ?></strong><span>Won</span></article>
    <article class="stat-card"><strong><?= $stats['drawn'] ?></strong><span>Drawn</span></article>
    <article class="stat-card"><strong><?= $stats['lost'] ?></strong><span>Lost</span></article>
    <article class="stat-card"><strong><?= $stats['gf'] ?></strong><span>Goals for</span></article>
    <article class="stat-card"><strong><?= $stats['ga'] ?></strong><span>Goals against</span></article>
    <article class="stat-card"><strong><?= $stats['points'] ?></strong><span>Points</span></article>
  </div>

  <div class="team-profile-columns">
    <section class="team-profile-panel">
      <div class="section-heading"><div><span class="eyebrow">THE SQUAD</span><h2>Players <small>(<?= count($players) ?>)</small></h2></div></div>
      <?php if (!$players): ?><div class="empty-state"><p>No active players have been registered for this team yet.</p></div>
      <?php else: ?>
        <div class="team-player-list">
          <?php foreach ($players as $player): ?>
            <article class="team-player-card">
              <?php if (!empty($player['photo'])): ?><img src="<?= e($player['photo']) ?>" alt="<?= e($player['full_name']) ?>" loading="lazy">
              <?php else: ?><div class="team-player-avatar"><?= e(mb_strtoupper(mb_substr($player['full_name'],0,1))) ?></div><?php endif; ?>
              <div class="team-player-info"><strong><?= e($player['full_name']) ?><?php if ((int)$player['is_captain'] === 1): ?> <span class="captain-tag">CAPTAIN</span><?php endif; ?></strong><span><?= e($positionLabels[$player['position']] ?? ucfirst($player['position'])) ?></span></div>
              <b class="team-player-number"><?= $player['jersey_number'] !== null ? '#'.(int)$player['jersey_number'] : '—' ?></b>
            </article>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </section>
    <section class="team-profile-panel">
      <div class="section-heading"><div><span class="eyebrow">RECENT RESULTS</span><h2>Match history</h2></div></div>
      <?php if (!$recentMatches): ?><div class="empty-state"><p>No completed matches are available for this team yet.</p></div>
      <?php else: ?>
        <div class="team-recent-matches">
          <?php foreach ($recentMatches as $match): ?>
            <article class="team-recent-match">
              <small><?= e($match['match_date'] ? date('M j, Y', strtotime($match['match_date'])) : 'Date TBA') ?> · <?= e(str_replace('_',' ',ucfirst($match['stage']))) ?></small>
              <div><span><?= e($match['home_name']) ?></span><strong><?= (int)$match['home_score'] ?> - <?= (int)$match['away_score'] ?></strong><span><?= e($match['away_name']) ?></span></div>
            </article>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </section>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
