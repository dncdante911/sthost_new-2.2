<?php
define('SECURE_ACCESS', true);
$pageTitle = "Перевірка сайту | StormHosting UA";
require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/config.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/db_connect.php';
include $_SERVER['DOCUMENT_ROOT'] . '/includes/header.php';
?>
    <!-- Main CSS -->
<link rel="stylesheet" href="/assets/css/main.css">
<link rel="stylesheet" href="/assets/css/pages/site-check.css?v=<?=time()?>">


<!-- ===== HERO SECTION ===== -->
<section class="tool-hero">
    <div class="container hero-inner">
        <div class="hero-text">
            <h1>Перевірка доступності сайту</h1>
            <p>
                Миттєво перевірте, чи працює ваш сайт, дізнайтесь HTTP-статус, 
                час відповіді та стан SSL-сертифіката. Безкоштовно, швидко, зручно.
            </p>
            <form id="siteCheckForm" class="check-form card-style">
                <input type="url" name="url" id="siteUrl" placeholder="https://example.com" required>
                <button type="submit" class="btn btn-primary">Перевірити</button>
            </form>
            <div id="loader" class="loader" style="display:none;"></div>
        </div>
        <div class="hero-image">
            <img src="/assets/images/site-check-illustration.svg" alt="Site Check Tool">
        </div>
    </div>
</section>

<!-- ===== HOW IT WORKS SECTION ===== -->
<section class="how-it-works container">
    <h2>Як це працює?</h2>
    <div class="steps">
        <div class="step-card">
            <div class="icon">
    <img src="/assets/images/icon-url.svg" alt="Введіть URL">
</div>
            <h3>1. Введіть URL</h3>
            <p>Вкажіть адресу вашого сайту, щоб ми могли його перевірити.</p>
        </div>
        <div class="step-card">
            <div class="icon">
    <img src="/assets/images/icon-speed.svg" alt="Введіть URL">
</div>
            <h3>2. Миттєвий аналіз</h3>
            <p>Ми перевіримо доступність, швидкість та безпеку сайту.</p>
        </div>
        <div class="step-card">
            <div class="icon">
    <img src="/assets/images/icon-report.svg" alt="Введіть URL">
</div>
            <h3>3. Отримайте результати</h3>
            <p>Отримайте детальний звіт у зручному форматі прямо на сторінці.</p>
        </div>
    </div>
</section>

<!-- ===== RESULTS SECTION ===== -->
<section class="tool-result container" id="resultSection" style="display:none;">
    <h2>Результати перевірки</h2>
    <div id="siteResult" class="result-cards"></div>
</section>

<script src="/assets/js/site-check.js"></script>
<?php include $_SERVER['DOCUMENT_ROOT'] . '/includes/footer.php'; ?>
