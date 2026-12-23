<?php
/** robots.txt پویا (از طریق /robots.txt) */
require_once __DIR__ . '/includes/site.php';
header('Content-Type: text/plain; charset=utf-8');
header('Cache-Control: public, max-age=3600');
$base = rtrim(site_abs_url(''), '/');
echo "User-agent: *\nAllow: /\n";
foreach (['api/', 'admin/', 'teacher/', 'parent/', 'panel/', 'login.php', 'includes/', 'config/', 'storage/', 'cli/', 'tests/', 'database/'] as $d) {
    echo "Disallow: /$d\n";
}
echo "\nSitemap: $base/sitemap.xml\n";
