<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Teams';
$sql = "SELECT t.id, t.name, t.short_name, t.description, t.logo,
        (SELECT COUNT(*) FROM players p WHERE p.team_id=t.id AND p.is_active=1) AS player_count,
        (SELECT COUNT(*) FROM matches m WHERE m.status='completed' AND (m.home_team_id=t.id OR m.away_team_id=t.id)) AS matches_played
        FROM teams t WHERE t.is_active=1 ORDER BY t.name";
$teams = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
require __DIR__ . '/includes/header.php';
?>
<section class="page-banner"><span class="eyebrow">THE CONTENDERS</span><h1>Participating Teams</h1><p>Meet the departments competing for the Burie Campus Cup. Open a team profile to see its squad, captain and match record.</p></section>
<section class="section">
  <?php if (!$teams): ?>
    <div class="empty-state"><h2>No active teams yet</h2><p>Team profiles will appear here when teams are activated by an administrator.</p></div>
  <?php else: ?>
    <div class="team-grid team-profile-grid">
      <?php foreach ($teams as $team): ?>
        <article class="team-card team-profile-card">
          <a class="team-profile-link" href="team.php?id=<?= (int)$team['id'] ?>" aria-label="View <?= e($team['name']) ?> profile">
            <?php if (!empty($team['logo'])): ?>
              <img class="team-profile-logo" src="<?= e($team['logo']) ?>" alt="<?= e($team['name']) ?> logo" loading="lazy">
            <?php else: ?>
              <div class="team-icon team-profile-placeholder">⚽</div>
            <?php endif; ?>
            <h3><?= e($team['name']) ?></h3>
            <?php if (!empty($team['short_name'])): ?><span><?= e($team['short_name']) ?></span><?php endif; ?>
            <?php if (!empty($team['description'])): ?><p class="team-profile-description"><?= e(mb_strimwidth($team['description'], 0, 115, '…')) ?></p><?php endif; ?>
            <div class="team-card-meta"><span><?= (int)$team['player_count'] ?> players</span><span><?= (int)$team['matches_played'] ?> completed matches</span></div>
            <span class="team-view-link">View team profile →</span>
          </a>
        </article>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
