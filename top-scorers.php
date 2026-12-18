<?php
require_once __DIR__.'/config/database.php';require_once __DIR__.'/includes/stats_helpers.php';
[$seasons,$season,$seasonId]=selected_season($pdo);$rows=$season?top_scorers($pdo,$seasonId,100):[];
$pageTitle='Top Goal Scorers';require __DIR__.'/includes/header.php';
?>
<section class="page-banner"><span class="eyebrow">GOLDEN BOOT RACE</span><h1>Top Goal Scorers</h1><p>Goals recorded from completed matches in each season.</p></section>
<section class="section"><form method="get" class="season-filter"><label>Season <select name="season_id" onchange="this.form.submit()"><?php foreach($seasons as $s):?><option value="<?=$s['id']?>" <?=$seasonId===(int)$s['id']?'selected':''?>><?=e($s['name'].' '.$s['year_label'])?></option><?php endforeach;?></select></label></form>
<div class="table-wrap"><table><thead><tr><th>Rank</th><th>Player</th><th>Team</th><th>Goals</th></tr></thead><tbody><?php foreach($rows as $i=>$r):?><tr><td><?=($i+1)?></td><td><strong><?=e($r['full_name'])?></strong></td><td><?=e($r['team_name'])?></td><td><strong><?= (int)$r['goals']?></strong></td></tr><?php endforeach;?><?php if(!$rows):?><tr><td colspan="4">No goal events have been recorded for completed matches in this season yet.</td></tr><?php endif;?></tbody></table></div>
<p class="muted">Only goal and penalty-scored events linked to a player are counted. Own goals are not credited to a scorer.</p></section>
<?php require __DIR__.'/includes/footer.php';?>
