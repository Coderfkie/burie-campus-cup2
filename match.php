<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

$matchId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$match = null;
if ($matchId && $matchId > 0) {
    $stmt = $pdo->prepare("SELECT m.*, s.name AS season_name, s.year_label,
        ht.name AS home_name, ht.logo AS home_logo,
        at.name AS away_name, at.logo AS away_logo
        FROM matches m
        JOIN seasons s ON s.id=m.season_id
        JOIN teams ht ON ht.id=m.home_team_id
        JOIN teams at ON at.id=m.away_team_id
        WHERE m.id=? LIMIT 1");
    $stmt->execute([$matchId]);
    $match = $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
}

if (!$match) {
    http_response_code(404);
    $pageTitle = 'Match not found';
    require __DIR__ . '/includes/header.php';
    echo '<section class="section"><div class="empty-state"><h1>Match not found</h1><p>This match does not exist or is no longer available.</p><a class="button button-primary" href="fixtures.php">Back to fixtures</a></div></section>';
    require __DIR__ . '/includes/footer.php';
    exit;
}

$pageTitle = $match['home_name'] . ' vs ' . $match['away_name'];
$lineupStmt = $pdo->prepare("SELECT ml.team_id, ml.lineup_type, ml.shirt_number,
    p.full_name, p.position, p.photo, p.is_captain
    FROM match_lineups ml
    JOIN players p ON p.id=ml.player_id
    WHERE ml.match_id=?
    ORDER BY ml.team_id, FIELD(ml.lineup_type,'starting','substitute'),
      ml.shirt_number IS NULL, ml.shirt_number, p.full_name");
$lineupStmt->execute([$matchId]);
$lineupRows = $lineupStmt->fetchAll(PDO::FETCH_ASSOC);
$lineups = [(int)$match['home_team_id'] => ['starting'=>[], 'substitute'=>[]], (int)$match['away_team_id'] => ['starting'=>[], 'substitute'=>[]]];
foreach ($lineupRows as $player) {
    $teamKey = (int)$player['team_id'];
    $type = $player['lineup_type'];
    if (isset($lineups[$teamKey][$type])) $lineups[$teamKey][$type][] = $player;
}

$eventStmt = $pdo->prepare("SELECT ev.*, t.name AS team_name,
    p.full_name AS player_name, p.jersey_number AS player_number,
    rp.full_name AS related_player_name
    FROM match_events ev
    JOIN teams t ON t.id=ev.team_id
    LEFT JOIN players p ON p.id=ev.player_id
    LEFT JOIN players rp ON rp.id=ev.related_player_id
    WHERE ev.match_id=?
    ORDER BY ev.minute, ev.added_time, ev.id");
$eventStmt->execute([$matchId]);
$events = $eventStmt->fetchAll(PDO::FETCH_ASSOC);

$eventLabels = [
    'goal'=>'Goal', 'own_goal'=>'Own goal', 'yellow_card'=>'Yellow card',
    'red_card'=>'Red card', 'substitution'=>'Substitution',
    'penalty_scored'=>'Penalty scored', 'penalty_missed'=>'Penalty missed'
];
$statusLabels = [
    'scheduled'=>'Scheduled', 'live'=>'Live', 'halftime'=>'Half-time',
    'completed'=>'Full time', 'postponed'=>'Postponed', 'cancelled'=>'Cancelled'
];
require __DIR__ . '/includes/header.php';
?>
<section class="page-banner match-detail-banner">
  <span class="eyebrow">MATCH CENTRE · <?= e(str_replace('_', ' ', strtoupper($match['stage']))) ?></span>
  <h1><?= e($match['home_name']) ?> <span>vs</span> <?= e($match['away_name']) ?></h1>
  <p><?= e($match['season_name'] . ' ' . $match['year_label']) ?> · <?= e($statusLabels[$match['status']] ?? ucfirst($match['status'])) ?></p>
</section>
<section class="section match-detail-section">
  <div class="match-score-panel">
    <div class="match-side">
      <?php if (!empty($match['home_logo'])): ?><img src="<?= e($match['home_logo']) ?>" alt="<?= e($match['home_name']) ?> logo"><?php else: ?><div class="match-team-placeholder">⚽</div><?php endif; ?>
      <h2><?= e($match['home_name']) ?></h2>
    </div>
    <div class="match-score">
      <?php if (in_array($match['status'], ['live','halftime','completed'], true)): ?>
        <strong><?= (int)$match['home_score'] ?> <i>:</i> <?= (int)$match['away_score'] ?></strong>
      <?php else: ?><strong class="versus">VS</strong><?php endif; ?>
      <span class="match-status status-<?= e($match['status']) ?>"><?= e($statusLabels[$match['status']] ?? ucfirst($match['status'])) ?></span>
    </div>
    <div class="match-side">
      <?php if (!empty($match['away_logo'])): ?><img src="<?= e($match['away_logo']) ?>" alt="<?= e($match['away_name']) ?> logo"><?php else: ?><div class="match-team-placeholder">⚽</div><?php endif; ?>
      <h2><?= e($match['away_name']) ?></h2>
    </div>
  </div>
  <div class="match-meta-grid">
    <div><span>Date</span><strong><?= e($match['match_date'] ? date('F j, Y', strtotime($match['match_date'])) : 'To be announced') ?></strong></div>
    <div><span>Kick-off</span><strong><?= e($match['kickoff_time'] ? date('g:i A', strtotime($match['kickoff_time'])) : 'TBA') ?></strong></div>
    <div><span>Venue</span><strong><?= e($match['venue'] ?: 'To be announced') ?></strong></div>
    <div><span>Match week</span><strong><?= $match['match_week'] ? (int)$match['match_week'] : '—' ?></strong></div>
  </div>

  <div class="match-detail-columns">
    <section class="match-detail-panel">
      <div class="section-heading"><div><span class="eyebrow">STARTING LINEUP</span><h2><?= e($match['home_name']) ?></h2></div></div>
      <?php foreach (['starting'=>'Starting XI','substitute'=>'Substitutes'] as $type=>$label): ?>
        <h3 class="lineup-group-title"><?= e($label) ?></h3>
        <?php if (!$lineups[(int)$match['home_team_id']][$type]): ?><p class="match-muted">No players published yet.</p><?php else: ?>
          <div class="match-player-list">
            <?php foreach ($lineups[(int)$match['home_team_id']][$type] as $player): ?>
              <div class="match-player-row">
                <span class="match-shirt"><?= $player['shirt_number'] !== null ? (int)$player['shirt_number'] : '—' ?></span>
                <span class="match-player-name"><?= e($player['full_name']) ?><?php if ((int)$player['is_captain'] === 1): ?> <b class="captain-mark">C</b><?php endif; ?><small><?= e(ucfirst($player['position'])) ?></small></span>
              </div>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      <?php endforeach; ?>
    </section>
    <section class="match-detail-panel">
      <div class="section-heading"><div><span class="eyebrow">STARTING LINEUP</span><h2><?= e($match['away_name']) ?></h2></div></div>
      <?php foreach (['starting'=>'Starting XI','substitute'=>'Substitutes'] as $type=>$label): ?>
        <h3 class="lineup-group-title"><?= e($label) ?></h3>
        <?php if (!$lineups[(int)$match['away_team_id']][$type]): ?><p class="match-muted">No players published yet.</p><?php else: ?>
          <div class="match-player-list">
            <?php foreach ($lineups[(int)$match['away_team_id']][$type] as $player): ?>
              <div class="match-player-row">
                <span class="match-shirt"><?= $player['shirt_number'] !== null ? (int)$player['shirt_number'] : '—' ?></span>
                <span class="match-player-name"><?= e($player['full_name']) ?><?php if ((int)$player['is_captain'] === 1): ?> <b class="captain-mark">C</b><?php endif; ?><small><?= e(ucfirst($player['position'])) ?></small></span>
              </div>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      <?php endforeach; ?>
    </section>
  </div>

  <section class="match-detail-panel match-events-panel">
    <div class="section-heading"><div><span class="eyebrow">MATCH TIMELINE</span><h2>Match Events</h2></div></div>
    <?php if (!$events): ?><div class="empty-state"><p>No match events have been published for this game yet.</p></div><?php else: ?>
      <div class="event-timeline">
        <?php foreach ($events as $event): ?>
          <article class="event-row">
            <time><?= (int)$event['minute'] ?>'<?= $event['added_time'] !== null ? '+' . (int)$event['added_time'] : '' ?></time>
            <span class="event-symbol event-<?= e($event['event_type']) ?>"><?= in_array($event['event_type'], ['goal','penalty_scored','own_goal'], true) ? '⚽' : (str_contains($event['event_type'], 'card') ? '▰' : ($event['event_type']==='substitution' ? '↕' : '•')) ?></span>
            <div class="event-description">
              <strong><?= e($eventLabels[$event['event_type']] ?? ucfirst(str_replace('_',' ',$event['event_type']))) ?></strong>
              <span><?= e($event['player_name'] ?: 'Unspecified player') ?><?php if ($event['related_player_name']): ?> <span class="match-muted">→</span> <?= e($event['related_player_name']) ?><?php endif; ?></span>
              <small><?= e($event['team_name']) ?><?php if (!empty($event['description'])): ?> · <?= e($event['description']) ?><?php endif; ?></small>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </section>
  <p class="match-back-link"><a class="button button-outline" href="fixtures.php">← Back to fixtures</a></p>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
