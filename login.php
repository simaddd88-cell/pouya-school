<?php
require_once __DIR__ . '/includes/site.php';

if (isLoggedIn()) {
    header('Location: ' . home_path_for_role($_SESSION['role']));
    exit;
}

$error = '';
$user = '';
$mode = in_array($_GET['m'] ?? '', ['staff', 'parent'], true) ? $_GET['m'] : '';
$roleKey = in_array($_GET['r'] ?? '', ['principal', 'deputy', 'teacher'], true) ? $_GET['r'] : '';
$skyroom = site_setting('gate.skyroom_url');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $mode = 'staff';
    $user = trim((string) ($_POST['username'] ?? ''));
    if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        $error = t('lg.csrf');
    } else {
        try {
            $account = auth_attempt($_POST['username'] ?? '', $_POST['password'] ?? '');
            header('Location: ' . home_path_for_role($account['role']));
            exit;
        } catch (ApiException $ex) {
            $error = $ex->getMessage();
        }
    }
}

$lang = site_lang();
$csrf = csrfToken();
$cfg = [
    'api' => site_url('api'),
    'csrf' => $csrf,
    'panel' => site_url('panel/'),
    't' => [
        'net' => t('lg.net'), 'badMobile' => t('lg.bad_mobile'), 'wait' => t('lg.wait'), 'resend' => t('lg.resend'),
        'show' => t('lg.show'), 'hide' => t('lg.hide'),
    ],
    'fa' => $lang === 'fa',
];
?>
<!DOCTYPE html>
<html lang="<?= e($lang) ?>" dir="<?= e(site_dir()) ?>" data-lang="<?= e($lang) ?>">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= e(t('lg.title')) ?> | <?= e(t('school.name')) ?></title>
<meta name="robots" content="noindex,nofollow">
<meta name="theme-color" content="#0B3D2E">
<script>try{var t=localStorage.getItem('theme');if(!t)t=matchMedia('(prefers-color-scheme: dark)').matches?'dark':'light';document.documentElement.dataset.theme=t}catch(e){document.documentElement.dataset.theme='light'}</script>
<link rel="icon" type="image/png" href="<?= e(asset('images/favicon.png')) ?>">
<link rel="apple-touch-icon" href="<?= e(asset('images/pwa-192.png')) ?>">
<link rel="manifest" href="<?= e(site_url('manifest.webmanifest')) ?>">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Manrope:wght@500..800&amp;family=Vazirmatn:wght@400..900&amp;display=swap">
<link rel="stylesheet" href="<?= e(asset('css/login.css')) ?>">
</head>
<body class="lg">
<?= icon_sprite() ?>
<div class="lg-bg" aria-hidden="true">
  <i class="bb b1"></i><i class="bb b2"></i><i class="bb b3"></i><i class="bb b4"></i><i class="bb b5"></i><i class="bb b6"></i><i class="bb b7"></i><i class="bb b8"></i>
</div>
<div class="lg-tools">
  <button type="button" class="lg-lang" data-lg-theme aria-label="<?= $lang === 'fa' ? 'تغییر پوسته' : 'Toggle theme' ?>"><span class="only-light"><?= icon('moon', 18) ?></span><span class="only-dark"><?= icon('sun', 18) ?></span></button>
  <a class="lg-lang" href="?lang=<?= $lang === 'fa' ? 'en' : 'fa' ?><?= $mode !== '' ? '&amp;m=' . e($mode) : '' ?><?= $roleKey !== '' ? '&amp;r=' . e($roleKey) : '' ?>" aria-label="<?= $lang === 'fa' ? 'Switch to English' : 'تغییر زبان به فارسی' ?>"><?= $lang === 'fa' ? 'EN' : 'FA' ?></a>
</div>
<main class="lg-wrap">
  <section class="lg-card" aria-labelledby="lg-h">
    <header class="lg-head">
      <img src="<?= e(asset('images/logo-96.png')) ?>" alt="" width="48" height="48">
      <span><?= e(t('school.name')) ?></span>
    </header>
    <?php if ($mode === ''): ?>
    <h1 id="lg-h"><?= e(t('role.title')) ?></h1>
    <p class="lg-sub"><?= e(t('role.sub')) ?></p>
    <nav class="lg-roles" aria-label="<?= e(t('role.title')) ?>">
      <?php foreach ([['principal', 'staff', 'user'], ['deputy', 'staff', 'users'], ['teacher', 'staff', 'book'], ['parent', 'parent', 'shield']] as [$rk, $rm, $ri]): ?>
        <a class="lg-role" href="?m=<?= e($rm) ?><?= $rm === 'staff' ? '&amp;r=' . e($rk) : '' ?>"><span class="lg-ri"><?= icon($ri, 22) ?></span><b><?= e(t('role.' . $rk)) ?></b><small><?= e(t($rm === 'staff' ? 'role.staff.d' : 'role.parent.d')) ?></small></a>
      <?php endforeach; ?>
      <?php if ($skyroom !== ''): ?><a class="lg-role" href="<?= e($skyroom) ?>" target="_blank" rel="noopener"><span class="lg-ri"><?= icon('video', 22) ?></span><b><?= e(t('role.online')) ?></b><small>Skyroom</small></a><?php endif; ?>
    </nav>
    <?php else: ?>
    <h1 id="lg-h"><?= e($roleKey !== '' ? t('role.' . $roleKey) : t('role.parent')) ?></h1>
    <p class="lg-sub"><?= e(t('lg.sub')) ?></p>
    <?php endif; ?>

    <div class="lg-tabs" role="tablist" hidden>
      <button type="button" role="tab" id="tab-parent" aria-controls="pane-parent" aria-selected="<?= $mode === 'parent' ? 'true' : 'false' ?>"><?= e(t('lg.tab.parent')) ?></button>
      <button type="button" role="tab" id="tab-staff" aria-controls="pane-staff" aria-selected="<?= $mode === 'staff' ? 'true' : 'false' ?>"><?= e(t('lg.tab.staff')) ?></button>
    </div>

    <div id="pane-parent" role="tabpanel" aria-labelledby="tab-parent" <?= $mode === 'parent' ? '' : 'hidden' ?>>
      <form id="f-mobile" novalidate>
        <p class="lg-hint"><?= e(t('lg.parent.hint')) ?></p>
        <label class="lg-in"><span><?= e(t('lg.mobile')) ?></span>
          <input id="mobile" name="mobile" type="tel" inputmode="numeric" autocomplete="tel" dir="ltr" placeholder="09123456789" maxlength="14" required></label>
        <p class="lg-err" id="err-m" role="alert" hidden></p>
        <div class="lg-go"><b><?= e(t('lg.send')) ?></b><button class="lg-btn" type="submit" aria-label="<?= e(t('lg.send')) ?>"><?= icon('arrow', 22) ?></button></div>
      </form>
      <form id="f-code" novalidate hidden>
        <p class="lg-hint"><?= e(t('lg.sent')) ?> <b id="shown" dir="ltr"></b></p>
        <label class="lg-in"><span><?= e(t('lg.code')) ?></span>
          <input id="code" name="code" type="text" inputmode="numeric" autocomplete="one-time-code" dir="ltr" placeholder="------" maxlength="8" required></label>
        <p class="lg-err" id="err-c" role="alert" hidden></p>
        <div class="lg-go"><b><?= e(t('lg.verify')) ?></b><button class="lg-btn" type="submit" aria-label="<?= e(t('lg.verify')) ?>"><?= icon('arrow', 22) ?></button></div>
        <div class="lg-sec"><button type="button" id="resend" class="lg-link" disabled></button><button type="button" id="change" class="lg-link"><?= e(t('lg.change')) ?></button></div>
      </form>
    </div>

    <div id="pane-staff" role="tabpanel" aria-labelledby="tab-staff" <?= $mode === 'staff' ? '' : 'hidden' ?>>
      <form method="POST" action="<?= e(site_url('login.php')) ?>" autocomplete="on">
        <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
        <label class="lg-in"><span><?= e(t('lg.user')) ?></span>
          <input id="username" name="username" value="<?= e($user) ?>" required autocomplete="username" dir="ltr"></label>
        <label class="lg-in"><span><?= e(t('lg.pass')) ?></span>
          <span class="lg-pw"><input id="password" name="password" type="password" required autocomplete="current-password" dir="ltr">
          <button type="button" class="lg-eye" aria-label="<?= e(t('lg.show')) ?>"><?= icon('eye', 20) ?></button></span></label>
        <?php if ($error !== ''): ?><p class="lg-err" role="alert"><?= e($error) ?></p><?php endif; ?>
        <div class="lg-go"><b><?= e(t('lg.submit')) ?></b><button class="lg-btn" type="submit" aria-label="<?= e(t('lg.submit')) ?>"><?= icon('arrow', 22) ?></button></div>
      </form>
      <p class="lg-hint lg-help"><?= e(t('lg.help')) ?></p>
    </div>

    <?php if ($mode !== ''): ?><a class="lg-back" href="<?= e(site_url('login.php')) ?>"><?= e(t('role.back')) ?></a><?php endif; ?>
    <a class="lg-back" href="<?= e(site_url('')) ?>"><?= e(t('lg.back')) ?></a>
  </section>
</main>
<script type="application/json" id="lgcfg"><?= json_encode($cfg, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP) ?></script>
<script src="<?= e(asset('js/login.js')) ?>" defer></script>
<script>if('serviceWorker' in navigator&&(location.protocol==='https:'||location.hostname==='localhost'))addEventListener('load',function(){navigator.serviceWorker.register('<?= e(site_url('sw.js')) ?>')})</script>
<script>document.querySelector("[data-lg-theme]").addEventListener("click",function(){var n=document.documentElement.dataset.theme==="dark"?"light":"dark";document.documentElement.dataset.theme=n;try{localStorage.setItem("theme",n)}catch(e){}})</script>
</body>
</html>
