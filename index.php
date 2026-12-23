<?php
require_once __DIR__ . '/includes/site.php';

$staff = site_api('/public/staff') ?? [];
$honors = site_api('/public/achievements') ?? [];
$albums = site_api('/public/gallery') ?? [];
foreach ($albums as &$al) {
    $al['imgs'] = [];
    $det = site_api('/public/gallery/' . $al['id']);
    foreach (($det['images'] ?? []) as $im) {
        $al['imgs'][] = ['src' => site_url($im['image_path']), 'cap' => ($im['caption'] ?? '') !== '' ? $im['caption'] : $al['title']];
    }
    if (!$al['imgs'] && !empty($al['cover_path'])) {
        $al['imgs'][] = ['src' => site_url($al['cover_path']), 'cap' => $al['title']];
    }
}
unset($al);
$newsData = site_api('/public/news', ['per_page' => 8]);
$news = $newsData['items'] ?? [];
$prereg = setting_bool('prereg.open', true);
$skyroom = site_setting('gate.skyroom_url');
$aboutText = site_setting('school.about');


// درس‌ها به تفکیک پایه
$subjects = [];
foreach (q_all('SELECT subject_name, grade FROM subjects WHERE is_active = 1 ORDER BY id') as $r) {
    $subjects[$r['grade']][] = $r['subject_name'];
}
$gradeKeys = array_keys(GRADES);
$gradeNames = ['preparatory' => t('grade.preparatory'), 'first' => t('grade.first'), 'second' => t('grade.second'), 'third' => t('grade.third'), 'fourth' => t('grade.fourth'), 'fifth' => t('grade.fifth'), 'sixth' => t('grade.sixth')];

$principal = $deputies = $teachers = [];
foreach ($staff as $s) {
    if ($s['role_title'] === 'principal') { $principal[] = $s; }
    elseif ($s['role_title'] === 'deputy') { $deputies[] = $s; }
    else { $teachers[] = $s; }
}
$principal = $principal[0] ?? null;
$hasStaff = !empty($staff);

function person_card(?array $p, string $role, string $phName, string $grp = ''): string
{
    $ph = $p === null;
    $photo = (!$ph && !empty($p['photo_path'])) ? site_url($p['photo_path']) : '';
    $av = $photo ? '<img src="' . e($photo) . '" alt="' . e($p['full_name']) . '" loading="lazy" decoding="async">' : '<svg aria-hidden="true"><use href="#i-user"/></svg>';
    $name = $ph ? $phName : $p['full_name'];
    $sub = (!$ph && !empty($p['position_text'])) ? $p['position_text'] : $role;
    $inner = '<span class="sc-ph">' . $av . '</span><span class="sc-b"><b>' . e($name) . '</b><span class="sc-role">' . icon('user', 15) . e($sub) . '</span>'
        . (!$ph && !empty($p['bio']) ? '<small>' . e(mb_strimwidth($p['bio'], 0, 70, '…')) . '</small>' : '')
        . ($ph ? '' : '<span class="sc-go">' . e(t('staff.profile')) . '<i>' . icon('arrow', 15) . '</i></span>') . '</span>';
    if ($ph) {
        return '<div class="sc ph" data-grp="' . e($grp) . '">' . $inner . '</div>';
    }
    $data = json_encode(['name' => $p['full_name'], 'role' => $sub, 'bio' => $p['bio'] ?? '', 'photo' => $photo], JSON_UNESCAPED_UNICODE | JSON_HEX_APOS | JSON_HEX_QUOT);
    return '<button type="button" class="sc" data-grp="' . e($grp) . '" data-person=\'' . $data . '\'>' . $inner . '</button>';
}

$GLOBALS['site_extra_js'] = [];

$faqLd = ['@type' => 'FAQPage', 'mainEntity' => []];
for ($i = 1; $i <= 6; $i++) {
    $faqLd['mainEntity'][] = ['@type' => 'Question', 'name' => t("faq.$i.q"), 'acceptedAnswer' => ['@type' => 'Answer', 'text' => t("faq.$i.a")]];
}
site_open([
    'schema' => [$faqLd],
    'title' => 'بهترین دبستان پسرانه ارومیه | ' . t('school.name'),
    'description' => $aboutText !== '' ? mb_substr($aboutText, 0, 160) : t('about.default'),
    'home' => true,
]);
if (site_lang() === 'en') {
    // عنوان انگلیسی جداگانه در head قابل تنظیم نیست؛ عنوان فارسی برای سئو کافی است
}
?>
<section class="hero4" aria-labelledby="h1">
  <div class="h4-img"><div class="h4-px"><?php if ($su = slot_file_url('hero')): ?><img src="<?= e($su) ?>" alt="<?= e(t('school.name')) ?>" width="1672" height="941" fetchpriority="high" decoding="async"><?php else: ?><picture>
    <source type="image/webp" srcset="<?= e(asset('images/hero-school-800.webp')) ?> 800w, <?= e(asset('images/hero-school-1400.webp')) ?> 1400w, <?= e(asset('images/hero-school-1672.webp')) ?> 1672w" sizes="(min-width:901px) 62vw, 100vw">
    <img src="<?= e(asset('images/hero-school.jpg')) ?>" alt="<?= e(t('school.name')) ?>" width="1672" height="941" fetchpriority="high" decoding="async">
  </picture><?php endif; ?></div></div>
  <div class="wrap h4-in">
    <div class="h4-txt">
      <?php $wi = 0; ?>
      <h1 id="h1"><?php foreach ([['hero.t1', ''], ['hero.t2', ' acc'], ['hero.t3', '']] as $k => [$key, $cl]):
          if ($k === 1 || $k === 0) { /* خط اول: t1 ؛ خط دوم: t2 + t3 */ }
          if ($k === 1) { echo '<br>'; }
          foreach (preg_split('/\s+/u', trim(t($key))) as $w) { echo '<span class="w' . $cl . '" style="--i:' . $wi++ . '">' . e($w) . '</span> '; }
      endforeach; ?></h1>
      <div class="h4-cta" style="--n:<?= (int) $wi ?>">
        <?php if ($prereg): ?><a class="h4-btn solid" href="<?= e(site_url('prereg.php')) ?>"><?= icon('user', 19) ?><span><?= e(t('hero.cta.prereg')) ?></span></a><?php endif; ?>
        <a class="h4-btn line" href="#about"><span><?= e(t('hero.cta.about')) ?></span><?= icon('arrow', 19) ?></a>
      </div>
    </div>
  </div>
  <div class="h4-waves" aria-hidden="true">
    <svg class="wv w3" viewBox="0 0 2880 120" preserveAspectRatio="none"><path d="M0,70 C240,20 480,20 720,70 C960,120 1200,120 1440,70 C1680,20 1920,20 2160,70 C2400,120 2640,120 2880,70 V120 H0Z"/></svg>
    <svg class="wv w2" viewBox="0 0 2880 120" preserveAspectRatio="none"><path d="M0,60 C240,10 480,10 720,60 C960,110 1200,110 1440,60 C1680,10 1920,10 2160,60 C2400,110 2640,110 2880,60 V120 H0Z"/></svg>
    <svg class="wv w1" viewBox="0 0 2880 120" preserveAspectRatio="none"><path d="M0,80 C240,40 480,40 720,80 C960,120 1200,120 1440,80 C1680,40 1920,40 2160,80 C2400,120 2640,120 2880,80 V120 H0Z"/></svg>
  </div>
</section>

<section class="bnrs" aria-label="<?= e(t('banner.about.title')) ?>">
  <div class="wrap bnrs-in">
    <a class="bnr reveal" data-rv="s" href="#about">
      <?php if ($su = slot_file_url('banner-about')): ?><img src="<?= e($su) ?>" alt="" width="1600" height="548" loading="lazy" decoding="async"><?php else: ?><picture><source type="image/webp" srcset="<?= e(asset('images/banner-about-800.webp')) ?> 800w, <?= e(asset('images/banner-about-1600.webp')) ?> 1600w" sizes="(max-width:1020px) 100vw, 590px"><img src="<?= e(asset('images/banner-about.jpg')) ?>" alt="" width="1600" height="548" loading="lazy" decoding="async"></picture><?php endif; ?>
      <span class="bnr-t"><h2><?= e(t('banner.about.title')) ?></h2><p><?= e(t('banner.about.text')) ?></p><span class="chipbtn"><?= e(t('banner.about.cta')) ?><?= icon('arrow', 16) ?></span></span>
    </a>
    <?php if ($prereg): ?>
    <a class="bnr reveal" data-rv="e" href="<?= e(site_url('prereg.php')) ?>">
      <?php if ($su = slot_file_url('banner-prereg')): ?><img src="<?= e($su) ?>" alt="" width="1600" height="548" loading="lazy" decoding="async"><?php else: ?><picture><source type="image/webp" srcset="<?= e(asset('images/banner-prereg-800.webp')) ?> 800w, <?= e(asset('images/banner-prereg-1600.webp')) ?> 1600w" sizes="(max-width:1020px) 100vw, 590px"><img src="<?= e(asset('images/banner-prereg.jpg')) ?>" alt="" width="1600" height="548" loading="lazy" decoding="async"></picture><?php endif; ?>
      <span class="bnr-t"><h2><?= e(t('banner.prereg.title')) ?></h2><p><?= e(t('banner.prereg.text')) ?></p><span class="chipbtn"><?= e(t('banner.prereg.cta')) ?><?= icon('arrow', 16) ?></span></span>
    </a>
    <?php endif; ?>
  </div>
</section>

<section class="sec" id="about">
  <div class="wrap about-grid">
    <div class="about-img reveal" data-rv="s"><?= img_slot('about', t('about.title')) ?></div>
    <div class="about-txt reveal" data-rv="e">
      <h2><?= e(t('about.title')) ?></h2>
      <p><?= e($aboutText !== '' ? $aboutText : t('about.default')) ?></p>
      <?php
      $pts = array_filter([[t('about.goals'), site_setting('school.goals')], [t('about.approach'), site_setting('school.approach')]], fn($p) => $p[1] !== '');
      if ($pts): ?>
      <div class="about-pts">
        <?php foreach ($pts as [$h, $v]): ?>
          <div><?= icon('check', 20) ?><div><b><?= e($h) ?></b><span><?= e($v) ?></span></div></div>
        <?php endforeach; ?>
      </div>
      <?php endif; ?>
    </div>
  </div>
</section>


<section class="sec sec-alt" id="why">
  <div class="wrap">
    <div class="sec-h"><h2><?= e(t('why.title')) ?></h2></div>
    <div class="why-grid">
      <?php foreach ([[1, 'book'], [2, 'shield'], [3, 'users'], [4, 'medal']] as [$n, $ic]): ?>
        <article class="why-c reveal" data-rv="z">
          <span class="why-i"><?= icon($ic, 26) ?></span>
          <h3><?= e(t("why.$n.t")) ?></h3>
          <p><?= e(t("why.$n.d")) ?></p>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="sec" id="grades">
  <div class="wrap">
    <div class="sec-h"><h2><?= e(t('grades.title')) ?></h2></div>
    <div class="tl reveal" role="tablist" aria-label="<?= e(t('grades.title')) ?>">
      <?php foreach ($gradeKeys as $i => $g): ?>
        <button type="button" class="gp tl-n" role="tab" data-g="<?= e($g) ?>" aria-selected="<?= $i === 0 ? 'true' : 'false' ?>"><i><?= $g === 'preparatory' ? icon('book', 16) : e(fa_num($i)) ?></i><span><?= e($gradeNames[$g]) ?></span></button>
      <?php endforeach; ?>
    </div>
    <?php foreach ($gradeKeys as $i => $g): ?>
      <div class="gpanel tl-p" role="tabpanel" data-g="<?= e($g) ?>"<?= $i === 0 ? '' : ' hidden' ?>>
        <h3><?= e($gradeNames[$g]) ?></h3>
        <p class="tl-sub"><?= e(t('grades.subjects')) ?></p>
        <?php if (!empty($subjects[$g])): ?>
          <div class="chips"><?php foreach ($subjects[$g] as $s): ?><span class="chip"><?= e($s) ?></span><?php endforeach; ?></div>
        <?php else: ?><p class="muted"><?= e(t('grades.none')) ?></p><?php endif; ?>
        <?php if ($prereg): ?><a class="btn btn-brand btn-sm" href="<?= e(site_url('prereg.php?grade=' . $g)) ?>"><?= e(t('grades.cta')) ?></a><?php endif; ?>
      </div>
    <?php endforeach; ?>
  </div>
</section>

<section class="sec sec-alt" id="staff">
  <div class="wrap">
    <div class="sec-h"><h2><?= e(t('staff.title')) ?></h2></div>
    <?php if (true): ?>
    <div class="filters" role="group" aria-label="<?= e(t('staff.title')) ?>">
      <button type="button" class="flt" data-sf="all" aria-pressed="true"><?= e(t('staff.filter.all')) ?></button>
      <?php if ($principal || !$hasStaff): ?><button type="button" class="flt" data-sf="principal" aria-pressed="false"><?= e(t('staff.principal')) ?></button><?php endif; ?>
      <?php if ($deputies || !$hasStaff): ?><button type="button" class="flt" data-sf="deputies" aria-pressed="false"><?= e(t('staff.deputies')) ?></button><?php endif; ?>
      <?php if ($teachers || !$hasStaff): ?><button type="button" class="flt" data-sf="teachers" aria-pressed="false"><?= e(t('staff.teachers')) ?></button><?php endif; ?>
    </div>
    <?php endif; ?>
    <div class="staff-grid reveal" data-rv="z">
      <?php if ($hasStaff): ?>
        <?php if ($principal) { echo person_card($principal, t('staff.principal'), '', 'principal'); } ?>
        <?php foreach ($deputies as $d) { echo person_card($d, t('staff.deputy'), '', 'deputies'); } ?>
        <?php foreach ($teachers as $d) { echo person_card($d, t('staff.teacher'), '', 'teachers'); } ?>
      <?php else:
        echo person_card(null, t('staff.principal'), t('staff.placeholder.name'), 'principal');
        for ($i = 1; $i <= 4; $i++) { echo person_card(null, t('staff.deputy') . ' ' . fa_num($i), t('staff.placeholder.name'), 'deputies'); }
        foreach (array_slice($gradeKeys, 1) as $gk) { echo person_card(null, sprintf(t('staff.teacher.grade'), $gradeNames[$gk]), t('staff.placeholder.name'), 'teachers'); }
      endif; ?>
    </div>
    <div class="pager" id="spager" hidden></div>
  </div>
  <dialog id="pdlg" aria-label="<?= e(t('staff.title')) ?>">
    <div class="dlg">
      <button class="icon-btn" type="button" data-dclose aria-label="<?= e(t('nav.close')) ?>"><?= icon('close') ?></button>
      <div class="p-ph" data-f="photo"></div>
      <h3 data-f="name"></h3><div class="role" data-f="role"></div><p data-f="bio"></p>
      <template data-user-ic><svg aria-hidden="true"><use href="#i-user"/></svg></template>
    </div>
  </dialog>
</section>

<section class="sec" id="honors">
  <div class="wrap">
    <div class="sec-h"><h2><?= e(t('honors.title')) ?></h2></div>
    <?php if ($honors): ?>
      <div class="honors">
        <?php foreach (array_slice($honors, 0, 6) as $h): ?>
          <article class="hon reveal" data-rv="z">
            <?php if (!empty($h['image_path'])): ?><img class="slot-img" src="<?= e(site_url($h['image_path'])) ?>" alt="<?= e($h['title']) ?>" loading="lazy"><?php endif; ?>
            <div class="medal"><?= icon('medal', 24) ?></div>
            <h3><?= e($h['title']) ?></h3>
            <?php if (!empty($h['description'])): ?><p><?= e($h['description']) ?></p><?php endif; ?>
            <div class="by"><?= e(trim(($h['student_name'] ?? '') . ' ' . ($h['achieved_at_jalali'] ? '· ' . fa_num($h['achieved_at_jalali']) : ''), ' ·')) ?></div>
          </article>
        <?php endforeach; ?>
      </div>
    <?php else: ?>
      <div class="empty-state"><span class="medal"><?= icon('medal', 24) ?></span><p><?= e(t('honors.empty')) ?></p></div>
    <?php endif; ?>
  </div>
</section>

<?php
$shots = []; $cats = [];
foreach ($albums as $al) {
    $ck = $al['category'] ?? 'other';
    foreach ($al['imgs'] as $im) {
        $shots[] = ['src' => $im['src'], 'cap' => $im['cap'], 'cat' => $ck];
        if (!isset($cats[$ck])) { $cats[$ck] = ['key' => $ck, 'label' => (defined('GALLERY_CATEGORIES') ? (GALLERY_CATEGORIES[$ck] ?? $ck) : $ck), 'cover' => $im['src'], 'count' => 0]; }
        $cats[$ck]['count']++;
    }
}
$newsItems = [];
foreach ($news as $n) { $newsItems[] = ['title' => $n['title'], 'date' => fa_num($n['published_at_jalali']), 'url' => site_url('news.php?slug=' . rawurlencode($n['slug']))]; }
$hubData = ['cats' => array_values($cats), 'shots' => $shots, 'news' => $newsItems, 'newsAll' => site_url('news.php'),
    't' => ['gallery' => t('gallery.title'), 'news' => t('news.title'), 'photos' => t('gallery.photos'), 'all' => t('news.all'), 'newsEmpty' => t('news.empty')]];
$galCover = $shots[0]['src'] ?? '';
$newsCover = '';
foreach ($news as $n) { if (!empty($n['cover_image'])) { $newsCover = site_url($n['cover_image']); break; } }
?>
<section class="sec sec-alt" id="news" aria-label="<?= e(t('gallery.title')) ?> / <?= e(t('news.title')) ?>">
  <span id="gallery"></span>
  <div class="wrap hub">
    <button type="button" class="hub-c reveal" data-rv="s" data-hub="gallery">
      <span class="hub-bg"><?php if ($galCover): ?><img src="<?= e($galCover) ?>" alt="" loading="lazy" decoding="async"><?php endif; ?></span>
      <span class="hub-i"><?= icon('images', 28) ?></span>
      <b><?= e(t('gallery.title')) ?></b>
      <small><?= e(fa_num(count($shots))) ?> <?= e(t('gallery.photos')) ?></small>
    </button>
    <button type="button" class="hub-c reveal" data-rv="e" data-hub="news">
      <span class="hub-bg"><?php if ($newsCover): ?><img src="<?= e($newsCover) ?>" alt="" loading="lazy" decoding="async"><?php endif; ?></span>
      <span class="hub-i"><?= icon('news', 28) ?></span>
      <b><?= e(t('news.title')) ?></b>
      <small><?= e(fa_num(count($newsItems))) ?> <?= e(t('news.items')) ?></small>
    </button>
  </div>
  <div class="hubx" id="hubx" role="dialog" aria-modal="true" aria-label="<?= e(t('gallery.title')) ?>" hidden>
    <div class="hubx-bg" data-hclose></div>
    <div class="hubx-box">
      <div class="hubx-top">
        <button type="button" class="icon-btn" data-hback hidden aria-label="<?= e(t('nav.back')) ?>"><?= icon('arrow', 22) ?></button>
        <h3 data-htitle></h3>
        <button type="button" class="icon-btn" data-hclose aria-label="<?= e(t('nav.close')) ?>"><?= icon('close') ?></button>
      </div>
      <div class="hubx-body" data-hbody></div>
    </div>
  </div>
  <script type="application/json" id="hubdata"><?= json_encode($hubData, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP) ?></script>
</section>

<section class="sec" id="faq">
  <div class="wrap">
    <div class="sec-h"><h2><?= e(t('faq.title')) ?></h2><p><?= e(t('faq.sub')) ?></p></div>
    <div class="faq">
      <?php for ($i = 1; $i <= 6; $i++): ?>
        <details><summary><span class="fq-n"><?= e(fa_num('0' . $i)) ?></span><span class="fq-q"><?= e(t("faq.$i.q")) ?></span><span class="fq-p"><?= icon('plus', 16) ?></span></summary><p><?= e(t("faq.$i.a")) ?></p></details>
      <?php endfor; ?>
      <p class="faq-track"><a href="<?= e(site_url('prereg.php#track')) ?>"><?= e(t('banner.track.title')) ?></a></p>
    </div>
  </div>
</section>
<?php site_close();
