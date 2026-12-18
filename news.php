<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/news_helpers.php';
if (!news_table_exists($pdo)) {
    http_response_code(503);
    exit('<!doctype html><html lang="en"><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>News setup required</title><body style="font-family:Arial,sans-serif;max-width:760px;margin:50px auto;padding:20px;line-height:1.6"><h1>News is being set up</h1><p>The news database table has not been created yet. An administrator should run <strong>database/phase5_news_migration.sql</strong> from the Phase 5 update ZIP in phpMyAdmin.</p></body></html>');
}
$columns = news_columns($pdo);
$pageTitle = 'Tournament News';
if (!$columns['id'] || !$columns['title'] || !$columns['content']) {
    http_response_code(500);
    exit('The existing news table must contain an ID, title and content/body column.');
}
$order = $columns['date'] ? '`' . $columns['date'] . '` DESC' : '`' . $columns['id'] . '` DESC';
$items = $pdo->query('SELECT * FROM `news` ORDER BY ' . $order . ', `' . $columns['id'] . '` DESC')->fetchAll(PDO::FETCH_ASSOC);
$items = array_values(array_filter($items, fn($item) => news_is_published($columns, $item)));
require __DIR__ . '/includes/header.php';
?>
<section class="page-banner"><span class="eyebrow">BURIE CAMPUS CUP</span><h1>Tournament News</h1><p>Latest announcements, match updates and important tournament information.</p></section>
<section class="section"><div class="news-grid">
<?php foreach($items as $item):?><article class="news-card">
<?php if($columns['image'] && !empty($item[$columns['image']])):?><img src="<?=e((string)$item[$columns['image']])?>" alt="<?=e($item[$columns['title']])?>"><?php endif;?>
<div class="news-card-body"><?php if($columns['date'] && !empty($item[$columns['date']])):?><p class="news-date"><?=e(date('M j, Y', strtotime((string)$item[$columns['date']])))?></p><?php endif;?><h2><?=e($item[$columns['title']])?></h2><?php if($columns['summary'] && !empty($item[$columns['summary']])):?><p><?=nl2br(e((string)$item[$columns['summary']]))?></p><?php else:?><p><?=nl2br(e(mb_strimwidth((string)$item[$columns['content']],0,260,'…')))?></p><?php endif;?></div></article><?php endforeach;?>
<?php if(!$items):?><div class="empty-state"><h2>No news available yet</h2><p>Check back soon for tournament announcements and updates.</p></div><?php endif;?>
</div></section>
<style>.news-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:20px}.news-card{overflow:hidden;border:1px solid #ffffff;border-radius:14px;background:#101d14}.news-card>img{width:100%;height:210px;object-fit:cover;display:block}.news-card-body{padding:20px}.news-card h2{font-size:21px;margin:5px 0 10px;color:#f5f8f5}.news-card p{color:#b7c6bb}.news-card .news-date{font-size:12px;color:#86efac;font-weight:700;text-transform:uppercase;letter-spacing:.08em}.news-card-body>p:last-child{white-space:normal;line-height:1.7}


</style>
<?php require __DIR__ . '/includes/footer.php'; ?>
