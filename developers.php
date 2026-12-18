<?php
require_once __DIR__ . '/config/database.php';
$pageTitle = 'Developers';

/*
 * The database stores the developers' core profile details.
 * Social links are listed here because the current developers table
 * does not yet contain columns for every social platform.
 */
$developers = $pdo->query("
    SELECT *
    FROM developers
    WHERE is_published = 1
    ORDER BY
      CASE
        WHEN full_name LIKE 'Fekadu%' OR display_name LIKE 'Fekadu%' THEN 0
        WHEN full_name LIKE 'Eyob%' OR display_name LIKE 'Eyob%' THEN 1
        ELSE 2
      END,
      display_order ASC,
      id ASC
")->fetchAll(PDO::FETCH_ASSOC);

$socialProfiles = [
    'Fekadu Fentahun' => [
        ['label' => 'Telegram', 'url' => 'https://t.me/coderfkie'],
        ['label' => 'TikTok', 'url' => 'https://www.tiktok.com/@coderfkie'],
        ['label' => 'Instagram', 'url' => 'https://www.instagram.com/coderfkie'],
        ['label' => 'Facebook', 'url' => 'https://facebook.com/coderfkie'],
        ['label' => 'YouTube', 'url' => 'https://www.youtube.com/@CapslockTechs'],
        ['label' => 'Portfolio', 'url' => 'https://coderfkie.github.io/Coder-Fkie-portfolio/'],
    ],
    'Eyob Abirham' => [
        ['label' => 'Telegram', 'url' => 'https://t.me/amanu224'],
        ['label' => 'TikTok', 'url' => 'https://www.tiktok.com/@enop224'],
        ['label' => 'Instagram', 'url' => 'https://www.instagram.com/enop224'],
    ],
];

require __DIR__ . '/includes/header.php';
?>
<section class="page-banner">
  <span class="eyebrow">THE PEOPLE BEHIND THE PLATFORM</span>
  <h1>Meet the Developers</h1>
  <p>Built with dedication for the Burie Campus community.</p>
</section>
<section class="section">
  <div class="developers-grid">
    <?php foreach ($developers as $dev): ?>
      <?php
        $fullName = (string)($dev['full_name'] ?: $dev['display_name']);
     $socials = [];

foreach ($socialProfiles as $profileName => $links) {
    if (
        stripos(trim($fullName), trim($profileName)) === 0 ||
        stripos(trim($profileName), trim($fullName)) === 0
    ) {
        $socials = $links;
        break;
    }
}
        $photo = (string)($dev['photo'] ?? '');
      ?>
      <article class="developer-profile-card">
        <div class="developer-profile-photo-wrap">
          <?php if ($photo !== ''): ?>
            <img class="developer-profile-photo" src="<?= e($photo) ?>" alt="<?= e($fullName) ?>" loading="lazy">
          <?php else: ?>
            <div class="developer-profile-fallback"><?= e(strtoupper(substr($fullName, 0, 1))) ?></div>
          <?php endif; ?>
        </div>
        <div class="developer-profile-content">
          <span class="developer-profile-label">WEB DEVELOPER</span>
          <h2><?= e($fullName) ?></h2>
          <p class="developer-role">Web Developer | 3rd-Year CS Student, DMU Burie Campus</p>
          <p class="developer-bio"><?= e($dev['bio_en'] ?: 'Computer Science student and web developer at Debre Markos University, Burie Campus.') ?></p>
          <?php if ($socials): ?>
            <nav class="developer-social-links" aria-label="<?= e($fullName) ?> social media links">
              <?php foreach ($socials as $social): ?>
                <a href="<?= e($social['url']) ?>" target="_blank" rel="noopener noreferrer"><?= e($social['label']) ?> <span aria-hidden="true">↗</span></a>
              <?php endforeach; ?>
            </nav>
          <?php endif; ?>
        </div>
      </article>
    <?php endforeach; ?>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
