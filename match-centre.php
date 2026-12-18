<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

$pageTitle = 'Match Centre';
$sql = "SELECT m.*, s.year_label, ht.name AS home_name, at.name AS away_name
        FROM matches m
        JOIN seasons s ON s.id = m.season_id
        JOIN teams ht ON ht.id = m.home_team_id
        JOIN teams at ON at.id = m.away_team_id
        ORDER BY
          CASE
            WHEN m.status IN ('live','halftime') THEN 0
            WHEN m.status IN ('scheduled','upcoming','pending') THEN 1
            WHEN m.status = 'completed' THEN 2
            ELSE 3
          END,
          m.match_date IS NULL, m.match_date, m.kickoff_time, m.id";
$matches = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);

$groups = [
    'live' => ['title' => 'Live Now', 'matches' => []],
    'upcoming' => ['title' => 'Upcoming Matches', 'matches' => []],
    'completed' => ['title' => 'Completed Matches', 'matches' => []],
    'other' => ['title' => 'Other Matches', 'matches' => []],
];

foreach ($matches as $match) {
    $status = strtolower((string)$match['status']);
    if (in_array($status, ['live', 'halftime'], true)) {
        $groups['live']['matches'][] = $match;
    } elseif (in_array($status, ['scheduled', 'upcoming', 'pending'], true)) {
        $groups['upcoming']['matches'][] = $match;
    } elseif ($status === 'completed') {
        $groups['completed']['matches'][] = $match;
    } else {
        $groups['other']['matches'][] = $match;
    }
}

require __DIR__ . '/includes/header.php';
?>
<section class="page-banner">
  <span class="eyebrow">BURIE CAMPUS CUP</span>
  <h1>Match Centre</h1>
  <p>Follow live action, upcoming fixtures, and completed results in one place.</p>
</section>
<section class="section match-centre-section">
  <?php if (!$matches): ?>
    <div class="empty-state"><h2>No matches available yet</h2><p>Published tournament matches will appear here.</p></div>
  <?php else: ?>
    <?php foreach ($groups as $key => $group): ?>
      <?php if ($group['matches']): ?>
        <div class="match-centre-group">
          <div class="section-heading">
            <h2><?= e($group['title']) ?></h2>
            <span class="muted"><?= count($group['matches']) ?> match<?= count($group['matches']) === 1 ? '' : 'es' ?></span>
          </div>
          <div class="match-centre-grid">
            <?php foreach ($group['matches'] as $m): ?>
              <article class="match-card">
                <span class="match-stage"><?= e(str_replace('_', ' ', strtoupper((string)$m['stage']))) ?> · <?= e($m['year_label']) ?></span>
                <div class="match-teams">
                  <strong><?= e($m['home_name']) ?></strong>
                  <b><?= in_array($m['status'], ['live','halftime','completed'], true) ? (int)$m['home_score'] . ' : ' . (int)$m['away_score'] : 'VS' ?></b>
                  <strong><?= e($m['away_name']) ?></strong>
                </div>
                <span class="muted"><?= e($m['match_date'] ?? 'Date TBA') ?> <?= e($m['kickoff_time'] ?? '') ?> · <?= e(ucfirst((string)$m['status'])) ?></span>
                <p><a class="button button-outline" href="match.php?id=<?= (int)$m['id'] ?>">View match details →</a></p>
              </article>
            <?php endforeach; ?>
          </div>
        </div>
      <?php endif; ?>
    <?php endforeach; ?>
  <?php endif; ?>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
