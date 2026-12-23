<?php
require_once __DIR__ . '/includes/site.php';

$lang = site_lang();
$skyroom = site_setting('gate.skyroom_url');
$hint = ['ios' => t('install.ios'), 'manual' => t('install.manual')];
?>
<!DOCTYPE html>
<html lang="<?= e($lang) ?>" dir="<?= e(site_dir()) ?>" data-lang="<?= e($lang) ?>">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover">
<title><?= e(t('school.name')) ?></title>
<meta name="robots" content="noindex,follow">
<meta name="theme-color" content="#FCFAF2">
<link rel="icon" type="image/png" href="<?= e(asset('images/favicon.png')) ?>">
<link rel="apple-touch-icon" href="<?= e(asset('images/pwa-192.png')) ?>">
<link rel="manifest" href="<?= e(site_url('manifest.webmanifest')) ?>">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Manrope:wght@500..800&amp;family=Vazirmatn:wght@400..900&amp;display=swap">
<link rel="stylesheet" href="<?= e(asset('css/welcome.css')) ?>">
</head>
<body class="wl">
<main class="wl-main">
  <a class="wl-brand" href="<?= e(site_url('')) ?>" aria-label="<?= e(t('school.name')) ?>">
    <img src="<?= e(asset('images/logo.png')) ?>" width="512" height="512" alt="">
    <span class="wl-div" aria-hidden="true"></span>
    <span class="wl-name"><span><?= e(t('school.type')) ?></span><b><?= e(t('school.short')) ?></b></span>
  </a>

  <h1 class="wl-h1"><?= e(t('welcome.title')) ?></h1>

  <ul class="wl-cards">
    <li style="--i:0"><a class="wl-card" href="<?= e(site_url('login.php')) ?>">
      <svg viewBox="0 0 64 64" aria-hidden="true"><path d="M33 9h15a6 6 0 0 1 6 6v34a6 6 0 0 1-6 6H33V9z" fill="currentColor"/><path d="M6 32h22M20 23l9 9-9 9" fill="none" stroke="currentColor" stroke-width="5" stroke-linecap="round" stroke-linejoin="round"/></svg>
      <b><?= e(t('gate.panel.cta')) ?></b></a></li>
    <li style="--i:1"><a class="wl-card" href="<?= e(site_url('panel/')) ?>">
      <svg viewBox="0 0 64 64" aria-hidden="true"><circle cx="32" cy="19" r="12" fill="currentColor"/><path d="M8 56c0-13 10-21 24-21s24 8 24 21z" fill="currentColor"/></svg>
      <b><?= e(t('gate.panel.title')) ?></b></a></li>
    <li style="--i:2"><?php if ($skyroom !== ''): ?><a class="wl-card" href="<?= e($skyroom) ?>" target="_blank" rel="noopener"><?php else: ?><span class="wl-card off" aria-disabled="true"><?php endif; ?>
      <svg viewBox="0 0 64 64" aria-hidden="true"><rect x="6" y="9" width="52" height="34" rx="6" fill="none" stroke="currentColor" stroke-width="5"/><path d="M27 18l13 8-13 8z" fill="currentColor"/><path d="M32 43v12M21 56h22" fill="none" stroke="currentColor" stroke-width="5" stroke-linecap="round"/></svg>
      <b><?= e(t('gate.online.title')) ?></b><?= $skyroom !== '' ? '</a>' : '</span>' ?></li>
  </ul>

  <section class="wl-install" aria-labelledby="wl-it">
    <div class="wl-in">
      <h2 id="wl-it"><?= e(t('nav.install')) ?></h2>
      <div class="wl-btns">
        <button type="button" class="wl-btn" data-android data-manual="<?= e($hint['manual']) ?>">
          <svg viewBox="0 0 64 64" aria-hidden="true"><path d="M14 37a18 18 0 0 1 36 0z" fill="currentColor"/><path d="M22 13l5 8M42 13l-5 8" stroke="currentColor" stroke-width="3.5" stroke-linecap="round"/><circle cx="26" cy="30" r="2.3" fill="var(--btn)"/><circle cx="38" cy="30" r="2.3" fill="var(--btn)"/><rect x="14" y="40" width="36" height="14" rx="4" fill="currentColor"/><path d="M8 41v10M56 41v10M25 54v6M39 54v6" stroke="currentColor" stroke-width="5" stroke-linecap="round"/></svg>
          <span><?= e(t('wl.android')) ?></span></button>
        <button type="button" class="wl-btn" data-ios data-ios-hint="<?= e($hint['ios']) ?>">
          <svg viewBox="0 0 64 64" aria-hidden="true"><path d="M43.700 34c-.1-6.200 5-9.200 5.200-9.400-2.900-4.200-7.300-4.800-8.900-4.800-3.800-.4-7.400 2.200-9.300 2.200-1.900 0-4.900-2.200-8-2.100-4.100.1-7.900 2.400-10 6.100-4.300 7.400-1.100 18.400 3.100 24.400 2 2.900 4.500 6.200 7.700 6.100 3.100-.1 4.300-2 8-2s4.800 2 8.100 1.900c3.300-.1 5.400-3 7.400-5.900 2.300-3.400 3.300-6.600 3.300-6.800-.1 0-6.300-2.400-6.600-9.700zM37.700 15.200c1.700-2 2.800-4.900 2.500-7.700-2.400.1-5.300 1.600-7 3.600-1.500 1.800-2.900 4.700-2.500 7.400 2.700.2 5.400-1.300 7-3.300z" fill="currentColor"/></svg>
          <span><?= e(t('wl.ios')) ?></span></button>
      </div>
      <p class="wl-hint" role="status" hidden></p>
    </div>
    <div class="wl-phone" aria-hidden="true"><i></i><img src="<?= e(asset('images/logo-192.png')) ?>" width="192" height="192" alt=""></div>
  </section>
</main>
<script src="<?= e(asset('js/welcome.js')) ?>" defer></script>
<script>if('serviceWorker' in navigator&&(location.protocol==='https:'||location.hostname==='localhost'))addEventListener('load',function(){navigator.serviceWorker.register('<?= e(site_url('sw.js')) ?>').catch(function(){})})</script>
</body>
</html>
