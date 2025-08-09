<?php
if (!defined('SECURE_ACCESS')) {
    define('SECURE_ACCESS', true);
}
require_once __DIR__ . '/../../includes/config.php';
require_once __DIR__ . '/../../includes/db_connect.php';

$current_lang = $_SESSION['lang'] ?? DEFAULT_LANG;
$lang_file    = __DIR__ . "/../../lang/{$current_lang}.php";
if (file_exists($lang_file)) {
    require_once $lang_file;
}

$page          = 'hosting';
$page_title    = t('hosting_calculator','Калькулятор хостингу') . ' – ' . SITE_NAME;
$page_css      = 'hosting-calculator';
$canonical_url = SITE_URL . '/pages/hosting/calculator-hosting.php';

// Если AJAX POST — считаем и возвращаем JSON
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    header('Content-Type: application/json');
    if (!validateCSRFToken($_POST[CSRF_TOKEN_NAME] ?? '')) {
        http_response_code(400);
        echo json_encode(['success'=>false,'error'=>'Невірний CSRF-токен']);
        exit;
    }
    $type = sanitizeInput($_POST['hosting_type'] ?? 'shared');
    $disk = (int)($_POST['disk_space'] ?? 1);
    $bw   = (int)($_POST['bandwidth']  ?? 100);
    $rates = ['shared'=>0.5,'cloud'=>0.8,'reseller'=>1.0];
    $base  = $rates[$type] ?? $rates['shared'];
    $cost  = round($base * $disk + 0.1 * $bw, 2);
    echo json_encode(['success'=>true,'cost'=>$cost]);
    exit;
}

include __DIR__ . '/../../includes/header.php';
?>
<main class="hosting-calculator-page py-5">
  <div class="container">
    <h1><?= escapeOutput(t('hosting_calculator')) ?></h1>
    <form id="hostingCalcForm" class="row g-4">
      <input type="hidden" name="<?= CSRF_TOKEN_NAME ?>" value="<?= generateCSRFToken() ?>">
      <div class="col-md-6">
        <label class="form-label"><?= escapeOutput(t('hosting_type')) ?>:</label>
        <select name="hosting_type" class="form-select">
          <option value="shared"><?= escapeOutput(t('hosting_shared')) ?></option>
          <option value="cloud" ><?= escapeOutput(t('hosting_cloud'))  ?></option>
          <option value="reseller"><?= escapeOutput(t('hosting_reseller')) ?></option>
        </select>
      </div>
      <div class="col-md-6">
        <label class="form-label"><?= escapeOutput(t('disk_space')) ?>:</label>
        <select name="disk_space" class="form-select">
          <?php foreach ([1,5,10,25,50,100,200] as $d): ?>
            <option value="<?= $d ?>"><?= $d ?> GB</option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-6">
        <label class="form-label"><?= escapeOutput(t('bandwidth')) ?>:</label>
        <select name="bandwidth" class="form-select">
          <?php foreach ([100,500,1000,5000,10000] as $b): ?>
            <option value="<?= $b ?>"><?= $b ?> GB</option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-12 text-end">
        <button type="button" id="calculateHosting" class="btn btn-success"><?= escapeOutput(t('calculate')) ?></button>
      </div>
    </form>
    <div id="hostingCalcResult" class="mt-4"></div>
  </div>
</main>

<script src="/assets/js/calculators.js"></script>
<script>
  siteConfig.csrfToken = '<?= generateCSRFToken() ?>';
  initHostingCalculator('#hostingCalcForm','#hostingCalcResult');
</script>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
