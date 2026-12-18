<?php
declare(strict_types=1);
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/gallery_helpers.php';
$pageTitle = 'Gallery';
$galleryItems = [];
$galleryMissing = !gallery_table_exists($pdo);
$gallerySchemaIssue = false;
if (!$galleryMissing) {
    $cols = array_column($pdo->query('SHOW COLUMNS FROM `gallery`')->fetchAll(PDO::FETCH_ASSOC), 'Field');
    $needed = ['id','media_type','file_path','caption_am','caption_en','is_published','created_at'];
    if (!array_diff($needed, $cols)) {
        $galleryItems = $pdo->query('SELECT id,media_type,file_path,caption_am,caption_en,created_at FROM gallery WHERE is_published=1 ORDER BY created_at DESC,id DESC')->fetchAll(PDO::FETCH_ASSOC);
    } else {
        $gallerySchemaIssue = true;
    }
}
require __DIR__ . '/includes/header.php';
?>
<section class="section gallery-public"><span class="eyebrow">BURIE CAMPUS CUP</span><h1>Tournament Gallery</h1><p class="muted">Memories, match moments, and highlights from the campus tournament.</p>
<?php if($galleryMissing):?><div class="gallery-notice"><h2>Gallery setup required</h2><p>The gallery database table has not been created yet. Ask the administrator to run <code>database/phase5_gallery_migration.sql</code> in phpMyAdmin.</p></div><?php elseif($gallerySchemaIssue):?><div class="gallery-notice"><h2>Gallery table needs attention</h2><p>The existing gallery table does not have the expected columns. No data was changed. Please contact the administrator.</p></div><?php elseif(!$galleryItems):?><div class="gallery-empty"><h2>No published gallery items yet</h2><p>Photos and video highlights will appear here when the administrators publish them.</p></div><?php else:?>
<div class="gallery-grid"><?php foreach($galleryItems as $item):?><article class="gallery-card"><?php if($item['media_type']==='image'):?><a class="gallery-photo" href="<?=e((string)$item['file_path'])?>" target="_blank" rel="noopener"><img src="<?=e((string)$item['file_path'])?>" alt="<?=e($item['caption_en'] ?: $item['caption_am'] ?: 'Burie Campus Cup moment')?>" loading="lazy"></a><?php else:$embed=gallery_video_embed_url((string)$item['file_path']);?><div class="gallery-video"><?php if($embed):?><iframe src="<?=e($embed)?>" title="Burie Campus Cup video" loading="lazy" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe><?php else:?><p>Video unavailable</p><?php endif;?></div><?php endif;?><div class="gallery-caption"><?php if(!empty($item['caption_am'])):?><p lang="am"><?=e((string)$item['caption_am'])?></p><?php endif;?><?php if(!empty($item['caption_en'])):?><p><?=e((string)$item['caption_en'])?></p><?php endif;?></div></article><?php endforeach;?></div><?php endif;?></section>
<style>
.gallery-public{max-width:1200px;margin:auto}.gallery-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(min(100%,240px),280px));justify-content:start;gap:18px;margin-top:28px}.gallery-card{overflow:hidden;border-radius:15px;background:#102017;border:1px solid rgba(255,255,255,.09)}.gallery-photo{display:block;aspect-ratio:4/3;max-height:210px;background:#07130c;overflow:hidden}.gallery-photo img{width:100%;height:100%;object-fit:cover;display:block;transition:transform .25s}.gallery-photo:hover img{transform:scale(1.035)}.gallery-video{aspect-ratio:16/9;max-height:190px;background:#07130c;overflow:hidden}.gallery-video iframe{width:100%;height:100%;border:0}.gallery-caption{padding:12px 14px;color:#fff}.gallery-caption p{margin:3px 0;line-height:1.5}.gallery-notice,.gallery-empty{padding:26px;border-radius:14px;background:#102017;color:#fff;margin-top:24px}.gallery-notice code{color:#86efac}
</style>
<?php require __DIR__ . '/includes/footer.php'; ?>
