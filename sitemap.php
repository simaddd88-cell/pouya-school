<?php
/** نقشه سایت پویا برای موتورهای جست‌وجو (از طریق /sitemap.xml) */
require_once __DIR__ . '/includes/site.php';
header('Content-Type: application/xml; charset=utf-8');
header('Cache-Control: public, max-age=3600');
$base = rtrim(site_abs_url(''), '/');
$urls = [[$base . '/', date('Y-m-d'), 'weekly', '1.0'], [$base . '/prereg.php', date('Y-m-d'), 'monthly', '0.8'], [$base . '/news.php', date('Y-m-d'), 'daily', '0.7']];
try {
    $data = site_api('/public/news', ['per_page' => 200]);
    foreach (($data['items'] ?? []) as $n) {
        $urls[] = [$base . '/news.php?slug=' . rawurlencode($n['slug']), substr((string) ($n['published_at'] ?? date('Y-m-d')), 0, 10), 'monthly', '0.6'];
    }
} catch (Throwable $e) {
    app_log_error($e);
}
echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n" . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
foreach ($urls as [$loc, $mod, $freq, $pri]) {
    echo "  <url><loc>" . htmlspecialchars($loc, ENT_XML1) . "</loc><lastmod>$mod</lastmod><changefreq>$freq</changefreq><priority>$pri</priority></url>\n";
}
echo "</urlset>\n";
