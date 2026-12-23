<?php
require_once __DIR__ . '/includes/site.php';

$slug = isset($_GET['slug']) ? (string) $_GET['slug'] : '';

/* ---------- جزئیات خبر ---------- */
if ($slug !== '') {
    $a = site_api('/public/news/' . rawurlencode($slug));
    if (!$a) {
        http_response_code(404);
        site_open(['title' => t('nav.news') . ' | ' . t('school.name'), 'path' => 'news.php', 'noindex' => true]);
        echo '<section class="phead"><div class="wrap"><h1>' . e(t('nav.news')) . '</h1><p>' . e(t('news.notfound')) . '</p><p><a class="btn btn-brand btn-sm" href="' . e(site_url('news.php')) . '">' . e(t('news.back')) . '</a></p></div></section>';
        site_close();
        exit;
    }
    $url = 'news.php?slug=' . rawurlencode($a['slug']);
    $img = !empty($a['cover_image']) ? site_abs_url($a['cover_image']) : site_abs_url('assets/images/og-image.jpg');
    $desc = trim((string) ($a['summary'] ?? '')) !== '' ? $a['summary'] : mb_substr(trim(preg_replace('/\s+/u', ' ', (string) $a['body'])), 0, 160);
    site_open([
        'title' => $a['title'] . ' | ' . t('school.name'),
        'description' => $desc,
        'path' => $url,
        'breadcrumb' => [[t('crumb.home'), ''], [t('nav.news'), 'news.php'], [$a['title'], $url]],
        'schema' => [[
            '@type' => 'NewsArticle',
            'headline' => $a['title'],
            'description' => $desc,
            'image' => [$img],
            'datePublished' => str_replace(' ', 'T', (string) $a['published_at']),
            'mainEntityOfPage' => site_abs_url($url),
            'publisher' => ['@id' => site_abs_url('') . '#school'],
        ]],
    ]);
    $paras = preg_split('/\R{2,}/u', trim((string) $a['body'])) ?: [];
    ?>
<article class="phead art-head">
  <div class="wrap narrow">
    <nav class="crumbs" aria-label="breadcrumb"><a href="<?= e(site_url('')) ?>"><?= e(t('crumb.home')) ?></a><span aria-hidden="true">/</span><a href="<?= e(site_url('news.php')) ?>"><?= e(t('nav.news')) ?></a></nav>
    <span class="chip-y"><?= e($a['category_label']) ?></span>
    <h1><?= e($a['title']) ?></h1>
    <p class="meta"><?= e(t('news.published')) ?>: <time datetime="<?= e(substr((string) $a['published_at'], 0, 10)) ?>"><?= e(site_lang() === 'fa' ? fa_num((string) $a['published_at_jalali']) : (string) $a['published_at_jalali']) ?></time></p>
  </div>
</article>
<section class="artsec">
  <div class="wrap narrow">
    <?php if (!empty($a['cover_image'])): ?>
      <figure class="artcover"><img src="<?= e(site_url($a['cover_image'])) ?>" alt="<?= e($a['title']) ?>" fetchpriority="high" decoding="async"></figure>
    <?php endif; ?>
    <div class="artbody">
      <?php foreach ($paras as $p): ?><p><?= nl2br(e(trim($p))) ?></p><?php endforeach; ?>
    </div>
    <p class="artback"><a class="btn btn-ghost" href="<?= e(site_url('news.php')) ?>"><?= icon('arrow', 18) ?><?= e(t('news.back')) ?></a></p>
  </div>
</section>
<?php
    site_close();
    exit;
}

/* ---------- فهرست اخبار ---------- */
$cat = preg_match('/^[a-z_]+$/', (string) ($_GET['category'] ?? '')) ? $_GET['category'] : '';
$page = max(1, (int) ($_GET['page'] ?? 1));
$q = ['per_page' => 9, 'page' => $page];
if ($cat !== '') {
    $q['category'] = $cat;
}
$data = site_api('/public/news', $q) ?? ['items' => [], 'pagination' => ['pages' => 0, 'page' => 1]];
$items = $data['items'];
$pages = (int) $data['pagination']['pages'];
$cats = defined('ANNOUNCEMENT_CATEGORY_LABELS') ? ANNOUNCEMENT_CATEGORY_LABELS : [];

site_open([
    'title' => t('news.title') . ' | ' . t('school.name'),
    'description' => t('news.sub'),
    'path' => 'news.php' . ($page > 1 || $cat !== '' ? '?' . http_build_query(array_filter(['category' => $cat, 'page' => $page > 1 ? $page : null])) : ''),
    'breadcrumb' => [[t('crumb.home'), ''], [t('nav.news'), 'news.php']],
]);
$link = fn(array $over) => site_url('news.php') . ($over ? '?' . http_build_query($over) : '');
?>
<section class="phead">
  <div class="wrap">
    <nav class="crumbs" aria-label="breadcrumb"><a href="<?= e(site_url('')) ?>"><?= e(t('crumb.home')) ?></a><span aria-hidden="true">/</span><span aria-current="page"><?= e(t('nav.news')) ?></span></nav>
    <h1><?= e(t('news.title')) ?></h1>
    <p><?= e(t('news.sub')) ?></p>
  </div>
</section>
<section class="prsec">
  <div class="wrap">
    <?php if ($cats): ?>
    <nav class="catbar" aria-label="<?= e(t('news.title')) ?>">
      <a href="<?= e($link([])) ?>"<?= $cat === '' ? ' class="on" aria-current="true"' : '' ?>><?= e(t('news.cat_all')) ?></a>
      <?php foreach ($cats as $k => $label): ?>
        <a href="<?= e($link(['category' => $k])) ?>"<?= $cat === $k ? ' class="on" aria-current="true"' : '' ?>><?= e($label) ?></a>
      <?php endforeach; ?>
    </nav>
    <?php endif; ?>

    <?php if (!$items): ?>
      <div class="card notice"><?= icon('news', 28) ?><p><?= e(t('news.empty')) ?></p></div>
    <?php else: ?>
    <div class="ngrid">
      <?php foreach ($items as $n): $href = site_url('news.php?slug=' . rawurlencode($n['slug'])); ?>
      <article class="ncard">
        <a class="ncover" href="<?= e($href) ?>" tabindex="-1" aria-hidden="true">
          <?php if (!empty($n['cover_image'])): ?><img src="<?= e(site_url($n['cover_image'])) ?>" alt="" loading="lazy" decoding="async">
          <?php else: ?><span class="nph"><?= icon('news', 40) ?></span><?php endif; ?>
        </a>
        <div class="nbody">
          <span class="chip-y"><?= e($n['category_label']) ?></span>
          <h2><a href="<?= e($href) ?>"><?= e($n['title']) ?></a></h2>
          <?php if (!empty($n['summary'])): ?><p><?= e(mb_substr($n['summary'], 0, 140)) ?></p><?php endif; ?>
          <time datetime="<?= e(substr((string) $n['published_at'], 0, 10)) ?>"><?= e(site_lang() === 'fa' ? fa_num((string) $n['published_at_jalali']) : (string) $n['published_at_jalali']) ?></time>
        </div>
      </article>
      <?php endforeach; ?>
    </div>
    <?php if ($pages > 1): ?>
    <nav class="pager" aria-label="pagination">
      <?php if ($page > 1): ?><a class="btn btn-ghost btn-sm" rel="prev" href="<?= e($link(array_filter(['category' => $cat, 'page' => $page - 1 > 1 ? $page - 1 : null]))) ?>"><?= e(t('news.prev')) ?></a><?php endif; ?>
      <span><?= e(site_lang() === 'fa' ? fa_num("$page / $pages") : "$page / $pages") ?></span>
      <?php if ($page < $pages): ?><a class="btn btn-ghost btn-sm" rel="next" href="<?= e($link(array_filter(['category' => $cat, 'page' => $page + 1]))) ?>"><?= e(t('news.next')) ?></a><?php endif; ?>
    </nav>
    <?php endif; endif; ?>
  </div>
</section>
<?php site_close();
