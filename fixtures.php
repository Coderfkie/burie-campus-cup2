<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Fixtures';
$sql = "SELECT m.*, s.year_label, ht.name AS home_name, at.name AS away_name
        FROM matches m JOIN seasons s ON s.id=m.season_id
        JOIN teams ht ON ht.id=m.home_team_id JOIN teams at ON at.id=m.away_team_id
        ORDER BY m.match_date IS NULL, m.match_date, m.kickoff_time, m.id";
$matches = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
require __DIR__ . '/includes/header.php';
?>
<section class="page-banner"><span class="eyebrow">MATCH CENTRE</span><h1>Fixtures &amp; Results</h1><p>All league and knockout matches in one place. Open any match to view its lineups and timeline.</p></section>
<section class="section">
<?php if (!$matches): ?><div class="empty-state"><h2>Fixtures coming soon</h2><p>The tournament administrator has not published any matches yet.</p></div>
<?php else: foreach ($matches as $m): ?>
<article class="match-card">
  <span class="match-stage"><?= e(str_replace('_',' ',strtoupper($m['stage']))) ?> · <?= e($m['year_label']) ?></span>
  <div class="match-teams"><strong><?= e($m['home_name']) ?></strong><b><?= in_array($m['status'], ['live','halftime','completed'], true) ? (int)$m['home_score'].' : '.(int)$m['away_score'] : 'VS' ?></b><strong><?= e($m['away_name']) ?></strong></div>
  <span class="muted"><?= e($m['match_date'] ?? 'Date TBA') ?> <?= e($m['kickoff_time'] ?? '') ?> · <?= e(ucfirst($m['status'])) ?></span>
  <p><a class="button button-outline" href="match.php?id=<?= (int)$m['id'] ?>">View match details →</a></p>
</article>
<?php endforeach; endif; ?>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
