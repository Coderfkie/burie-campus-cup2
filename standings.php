<?php
require_once __DIR__ . '/config/database.php';
$seasons=$pdo->query("SELECT id,name,year_label FROM seasons ORDER BY id DESC")->fetchAll();
$seasonId=(int)($_GET['season_id']??($seasons[0]['id']??0));
$seasonStmt=$pdo->prepare('SELECT id,name,year_label FROM seasons WHERE id=?');$seasonStmt->execute([$seasonId]);$season=$seasonStmt->fetch();
$rows=[];
if($season){
 $q=$pdo->prepare("SELECT t.id,t.name,
 COUNT(m.id) mp,
 SUM(CASE WHEN (m.home_team_id=t.id AND m.home_score>m.away_score) OR (m.away_team_id=t.id AND m.away_score>m.home_score) THEN 1 ELSE 0 END) w,
 SUM(CASE WHEN m.id IS NOT NULL AND m.home_score=m.away_score THEN 1 ELSE 0 END) d,
 SUM(CASE WHEN (m.home_team_id=t.id AND m.home_score<m.away_score) OR (m.away_team_id=t.id AND m.away_score<m.home_score) THEN 1 ELSE 0 END) l,
 COALESCE(SUM(CASE WHEN m.home_team_id=t.id THEN m.home_score WHEN m.away_team_id=t.id THEN m.away_score ELSE 0 END),0) gf,
 COALESCE(SUM(CASE WHEN m.home_team_id=t.id THEN m.away_score WHEN m.away_team_id=t.id THEN m.home_score ELSE 0 END),0) ga
 FROM teams t LEFT JOIN matches m ON m.season_id=? AND m.stage='league' AND m.status='completed' AND (m.home_team_id=t.id OR m.away_team_id=t.id)
 WHERE t.is_active=1 GROUP BY t.id,t.name");
 $q->execute([$seasonId]);$rows=$q->fetchAll();
 foreach($rows as &$r){$r['gd']=(int)$r['gf']-(int)$r['ga'];$r['pts']=(int)$r['w']*3+(int)$r['d'];}unset($r);
 usort($rows,fn($a,$b)=>[(int)$b['pts'],(int)$b['gd'],(int)$b['gf']]<=>[(int)$a['pts'],(int)$a['gd'],(int)$a['gf']]);
}
$completed=(int)($pdo->query("SELECT 0")->fetchColumn()??0);
if($season){$c=$pdo->prepare("SELECT COUNT(*) FROM matches WHERE season_id=? AND stage='league' AND status='completed'");$c->execute([$seasonId]);$completed=(int)$c->fetchColumn();}
$pageTitle='League Standings';require __DIR__.'/includes/header.php';
?>
<section class="page-banner"><span class="eyebrow">THE RACE FOR THE TOP FOUR</span><h1>League Standings</h1><p><?=e($season['name']??'Burie Campus Cup')?> · <?=e($season['year_label']??'')?></p></section>
<section class="section standings-page">
<style>.standings-page .table-wrap{background:#fff!important}.standings-page #standings-table{background:#fff!important;color:#17251b!important}.standings-page #standings-table tbody tr{background:#fff!important;color:#17251b!important}.standings-page #standings-table tbody tr.qualified{background:#e8f5eb!important}.standings-page #standings-table tbody td{color:#17251b!important;background:transparent!important;font-weight:500}.standings-page #standings-table tbody td.team-cell{color:#102a18!important;font-weight:800!important;min-width:190px}.standings-page #standings-table thead th{background:#102017!important;color:#86efac!important}.standings-page #standings-table .qualifier{color:#14532d!important;font-weight:800}</style>
<form method="get" style="margin-bottom:18px"><label for="season">Season </label> <select id="season" name="season_id" onchange="this.form.submit()" style="padding:10px;border-radius:8px"><?php foreach($seasons as $s):?><option value="<?=$s['id']?>" <?=$seasonId===(int)$s['id']?'selected':''?>><?=e($s['name'].' '.$s['year_label'])?></option><?php endforeach;?></select></form>
<div class="table-wrap"><table id="standings-table"><thead><tr><th>Pos</th><th>Team</th><th>MP</th><th>W</th><th>D</th><th>L</th><th>GF</th><th>GA</th><th>GD</th><th>Pts</th></tr></thead><tbody>
<?php foreach($rows as $i=>$r):?><tr class="<?=$i<4?'qualified':''?>"><td><?=($i+1)?></td><td class="team-cell"><?=e($r['name'])?> <?=$i<4?'<small class="qualifier">TOP 4</small>':''?></td><td><?=$r['mp']?></td><td><?=$r['w']?></td><td><?=$r['d']?></td><td><?=$r['l']?></td><td><?=$r['gf']?></td><td><?=$r['ga']?></td><td><?=$r['gd']?></td><td><strong><?=$r['pts']?></strong></td></tr><?php endforeach;?>
</tbody></table></div><p class="muted">Completed league matches: <?=$completed?> / 21. Win = 3 points · Draw = 1 · Loss = 0.</p><p class="muted">Ranking: points, goal difference, goals scored. Only completed league matches count.</p><p><a class="btn" href="knockout.php?season_id=<?=$seasonId?>">View Knockout Stage →</a></p>
</section><?php require __DIR__.'/includes/footer.php';?>
