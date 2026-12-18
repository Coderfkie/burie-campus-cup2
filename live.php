<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';
$pageTitle='Live Scores';
$sql="SELECT m.*,ht.name home_name,at.name away_name FROM matches m JOIN teams ht ON ht.id=m.home_team_id JOIN teams at ON at.id=m.away_team_id WHERE m.status IN ('live','halftime') ORDER BY m.match_date,m.kickoff_time";
$matches=$pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
require __DIR__ . '/includes/header.php';
?>
<section class="page-banner"><span class="eyebrow">BURIE CAMPUS CUP</span><h1>Live Scores</h1><p>Live matches and half-time scores. This page checks for updates automatically.</p></section>
<section class="section"><div id="live-list"><?php if(!$matches):?><div class="empty-state"><h2>No live matches right now</h2><p>When an administrator starts a match, its score will appear here.</p></div><?php else:foreach($matches as $m):?><article class="match-card"><span class="match-stage"><?=e(strtoupper($m['status']))?></span><div class="match-teams"><strong><?=e($m['home_name'])?></strong><b><?=(int)$m['home_score']?> : <?=(int)$m['away_score']?></b><strong><?=e($m['away_name'])?></strong></div><span class="muted"><?=e($m['match_date']??'Date TBA')?> <?=e($m['kickoff_time']??'')?></span><p><a class="button button-outline" href="match.php?id=<?=(int)$m['id']?>">View live match →</a></p></article><?php endforeach;endif;?></div><p class="muted" id="last-updated">Checking for updates every 10 seconds.</p></section>
<script>
async function refreshLiveScores(){try{const r=await fetch('live_data.php',{cache:'no-store'});if(!r.ok)return;const data=await r.json();const box=document.getElementById('live-list');if(!data.length){box.innerHTML='<div class="empty-state"><h2>No live matches right now</h2><p>When an administrator starts a match, its score will appear here.</p></div>';}else{box.innerHTML=data.map(m=>`<article class="match-card"><span class="match-stage">${escapeHtml(m.status.toUpperCase())}</span><div class="match-teams"><strong>${escapeHtml(m.home_name)}</strong><b>${m.home_score} : ${m.away_score}</b><strong>${escapeHtml(m.away_name)}</strong></div><span class="muted">${escapeHtml(m.match_date||'Date TBA')} ${escapeHtml(m.kickoff_time||'')}</span><p><a class="button button-outline" href="match.php?id=${Number(m.id)}">View live match →</a></p></article>`).join('');}document.getElementById('last-updated').textContent='Last updated: '+new Date().toLocaleTimeString();}catch(e){document.getElementById('last-updated').textContent='Could not refresh. Retrying shortly.';}}
function escapeHtml(s){return String(s).replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));}
setInterval(refreshLiveScores,10000);
</script>
<?php require __DIR__ . '/includes/footer.php'; ?>
