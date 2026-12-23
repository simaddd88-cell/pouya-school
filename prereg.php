<?php
require_once __DIR__ . '/includes/site.php';

$opt = site_api('/public/prereg/options') ?? ['open' => true, 'academic_year' => '', 'grades' => GRADES, 'max_documents' => 6, 'max_file_mb' => 5, 'document_types' => PREREG_DOC_TYPES];
$open = !empty($opt['open']);
$preGrade = preg_match('/^[a-z]+$/', (string) ($_GET['grade'] ?? '')) ? $_GET['grade'] : '';
$gradeNames = ['preparatory' => t('grade.preparatory'), 'first' => t('grade.first'), 'second' => t('grade.second'), 'third' => t('grade.third'), 'fourth' => t('grade.fourth'), 'fifth' => t('grade.fifth'), 'sixth' => t('grade.sixth')];
$docTypes = $opt['document_types'] ?? PREREG_DOC_TYPES;
$maxDocs = (int) ($opt['max_documents'] ?? 6);
$maxMb = (int) ($opt['max_file_mb'] ?? 5);

site_open([
    'title' => t('pr.title') . ' | ' . t('school.name'),
    'description' => t('pr.sub'),
    'path' => 'prereg.php',
    'breadcrumb' => [[t('crumb.home'), ''], [t('pr.title'), 'prereg.php']],
]);

function pr_field(string $name, string $label, array $a = []): void
{
    $req = !empty($a['req']);
    $type = $a['type'] ?? 'text';
    $id = 'f-' . $name;
    echo '<div class="fld" data-f="' . e($name) . '"><label for="' . e($id) . '">' . e($label) . ($req ? ' <i aria-hidden="true">*</i>' : '') . '</label>';
    echo '<input id="' . e($id) . '" name="' . e($name) . '" type="' . e($type) . '"' . ($req ? ' required' : '')
        . (isset($a['inputmode']) ? ' inputmode="' . e($a['inputmode']) . '"' : '')
        . (isset($a['max']) ? ' maxlength="' . (int) $a['max'] . '"' : '')
        . ' autocomplete="' . e($a['ac'] ?? 'off') . '" dir="' . (!empty($a['ltr']) ? 'ltr' : 'auto') . '">';
    echo '<small class="err" role="alert"></small></div>';
}
?>
<section class="phead">
  <div class="wrap">
    <nav class="crumbs" aria-label="breadcrumb"><a href="<?= e(site_url('')) ?>"><?= e(t('crumb.home')) ?></a><span aria-hidden="true">/</span><span aria-current="page"><?= e(t('nav.prereg')) ?></span></nav>
    <h1><?= e(t('pr.title')) ?></h1>
    <p><?= e(t('pr.sub')) ?></p>
    <?php if (!empty($opt['academic_year'])): ?><span class="chip-y"><?= e(t('pr.year')) ?>: <?= e(fa_num((string) $opt['academic_year'])) ?></span><?php endif; ?>
  </div>
</section>

<section class="prsec">
  <div class="wrap prgrid">
    <div class="prmain">
      <?php if (!$open): ?>
        <div class="card notice"><?= icon('clock', 28) ?><p><?= e(t('pr.closed')) ?></p></div>
      <?php else: ?>
      <div class="card okcard" id="prok" hidden tabindex="-1">
        <?= icon('check', 34) ?>
        <h2><?= e(t('pr.ok_title')) ?></h2>
        <p><?= e(t('pr.ok_text')) ?></p>
        <div class="codebox"><span><?= e(t('pr.code')) ?></span><b id="prcode" dir="ltr"></b><button type="button" class="btn btn-soft" id="prcopy"><?= e(t('pr.copy')) ?></button></div>
      </div>

      <form id="prform" class="card" novalidate data-api="<?= e(site_url('api/public/prereg')) ?>"
            data-max-docs="<?= $maxDocs ?>" data-max-mb="<?= $maxMb ?>"
            data-m-req="<?= e(t('pr.req')) ?>" data-m-nc="<?= e(t('pr.bad_nc')) ?>" data-m-mobile="<?= e(t('pr.bad_mobile')) ?>"
            data-m-parent="<?= e(t('pr.need_parent')) ?>" data-m-fix="<?= e(t('pr.fix')) ?>" data-m-net="<?= e(t('pr.net_err')) ?>"
            data-m-send="<?= e(t('pr.sending')) ?>" data-m-submit="<?= e(t('pr.submit')) ?>">
        <input type="text" name="website" class="hp" tabindex="-1" autocomplete="off" aria-hidden="true">

        <fieldset>
          <legend><?= e(t('pr.s1')) ?></legend>
          <div class="g2">
            <?php pr_field('first_name', t('pr.first_name'), ['req' => 1, 'max' => 100, 'ac' => 'off']); ?>
            <?php pr_field('last_name', t('pr.last_name'), ['req' => 1, 'max' => 100]); ?>
            <?php pr_field('national_code', t('pr.national_code'), ['req' => 1, 'max' => 10, 'inputmode' => 'numeric', 'ltr' => 1]); ?>
            <?php pr_field('birth_certificate_number', t('pr.cert'), ['max' => 30, 'ltr' => 1]); ?>
            <?php pr_field('birth_date', t('pr.birth_date'), ['max' => 10, 'inputmode' => 'numeric', 'ltr' => 1]); ?>
            <?php pr_field('birthplace', t('pr.birthplace'), ['max' => 100]); ?>
            <div class="fld" data-f="desired_grade"><label for="f-desired_grade"><?= e(t('pr.grade')) ?> <i aria-hidden="true">*</i></label>
              <select id="f-desired_grade" name="desired_grade" required>
                <option value=""><?= e(t('pr.grade_pick')) ?></option>
                <?php foreach (array_keys($opt['grades'] ?? GRADES) as $g): ?>
                  <option value="<?= e($g) ?>"<?= $g === $preGrade ? ' selected' : '' ?>><?= e($gradeNames[$g] ?? $g) ?></option>
                <?php endforeach; ?>
              </select><small class="err" role="alert"></small></div>
          </div>
        </fieldset>

        <fieldset>
          <legend><?= e(t('pr.s2')) ?></legend>
          <p class="hint"><?= e(t('pr.s2_hint')) ?></p>
          <small class="err" id="err-parent" role="alert"></small>
          <?php foreach (['father', 'mother', 'guardian'] as $rel): ?>
          <div class="gbox" data-rel="<?= $rel ?>">
            <h3><?= e(t("pr.$rel")) ?></h3>
            <div class="g2">
              <?php pr_field("{$rel}_full_name", t('pr.g_name'), ['max' => 150]); ?>
              <?php pr_field("{$rel}_mobile", t('pr.g_mobile'), ['max' => 11, 'type' => 'tel', 'inputmode' => 'tel', 'ltr' => 1, 'ac' => 'tel']); ?>
              <?php pr_field("{$rel}_national_code", t('pr.g_national'), ['max' => 10, 'inputmode' => 'numeric', 'ltr' => 1]); ?>
              <?php pr_field("{$rel}_occupation", t('pr.g_job'), ['max' => 100]); ?>
            </div>
          </div>
          <?php endforeach; ?>
        </fieldset>

        <fieldset>
          <legend><?= e(t('pr.s3')) ?></legend>
          <div class="fld" data-f="home_address"><label for="f-home_address"><?= e(t('pr.address')) ?></label><textarea id="f-home_address" name="home_address" rows="2" maxlength="1000"></textarea><small class="err" role="alert"></small></div>
          <div class="fld" data-f="family_notes"><label for="f-family_notes"><?= e(t('pr.notes')) ?></label><textarea id="f-family_notes" name="family_notes" rows="3" maxlength="2000"></textarea><small class="err" role="alert"></small></div>
        </fieldset>

        <fieldset>
          <legend><?= e(t('pr.s4')) ?></legend>
          <p class="hint"><?= e(sprintf(t('pr.docs_hint'), $maxDocs, $maxMb)) ?></p>
          <div id="docs" class="docs"></div>
          <template id="doc-tpl">
            <div class="doc">
              <select aria-label="<?= e(t('pr.s4')) ?>"><?php foreach ($docTypes as $k => $v): ?><option value="<?= e($k) ?>"><?= e($v) ?></option><?php endforeach; ?></select>
              <input type="file" accept=".jpg,.jpeg,.png,.pdf,image/jpeg,image/png,application/pdf">
              <button type="button" class="btn btn-soft" data-rm><?= e(t('pr.doc_remove')) ?></button>
            </div>
          </template>
          <button type="button" class="btn btn-ghost btn-sm" id="doc-add"><?= icon('plus', 16) ?><?= e(t('pr.doc_add')) ?></button>
          <small class="err" id="err-docs" role="alert"></small>
        </fieldset>

        <div class="formerr" id="prerr" role="alert" hidden></div>
        <button type="submit" class="btn btn-brand" id="prsubmit"><?= e(t('pr.submit')) ?></button>
      </form>
      <?php endif; ?>
    </div>

    <aside class="prside" id="track">
      <form id="trform" class="card" novalidate data-api="<?= e(site_url('api/public/prereg/status')) ?>" data-m-req="<?= e(t('pr.req')) ?>" data-m-net="<?= e(t('pr.net_err')) ?>">
        <h2><?= e(t('pr.track_title')) ?></h2>
        <p class="hint"><?= e(t('pr.track_sub')) ?></p>
        <div class="fld"><label for="t-code"><?= e(t('pr.track_code')) ?></label><input id="t-code" name="tracking_code" maxlength="12" required dir="ltr" autocomplete="off" style="text-transform:uppercase"></div>
        <div class="fld"><label for="t-nc"><?= e(t('pr.national_code')) ?></label><input id="t-nc" name="national_code" maxlength="10" inputmode="numeric" required dir="ltr" autocomplete="off"></div>
        <small class="err" id="trerr" role="alert"></small>
        <button type="submit" class="btn btn-brand btn-sm"><?= e(t('pr.track_btn')) ?></button>
        <dl class="trres" id="trres" hidden>
          <div><dt><?= e(t('pr.track_student')) ?></dt><dd data-k="student_name"></dd></div>
          <div><dt><?= e(t('pr.track_grade')) ?></dt><dd data-k="grade_label"></dd></div>
          <div><dt><?= e(t('pr.year')) ?></dt><dd data-k="academic_year"></dd></div>
          <div><dt><?= e(t('pr.track_date')) ?></dt><dd data-k="submitted_at_jalali"></dd></div>
          <div><dt><?= e(t('pr.track_status')) ?></dt><dd data-k="status_label" class="stbadge"></dd></div>
        </dl>
      </form>
    </aside>
  </div>
</section>
<script src="<?= e(asset('js/prereg.js')) ?>" defer></script>
<?php site_close();
