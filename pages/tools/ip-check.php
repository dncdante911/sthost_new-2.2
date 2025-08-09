<?php
define('SECURE_ACCESS', true);
$pageTitle = "Перевірка IP | StormHosting UA";
include_once $_SERVER['DOCUMENT_ROOT'].'/includes/config.php';
include_once $_SERVER['DOCUMENT_ROOT'].'/includes/db_connect.php';
include $_SERVER['DOCUMENT_ROOT'].'/includes/header.php';

// Отримуємо IP користувача
$myIP = $_SERVER['REMOTE_ADDR'] ?? 'Невідомо';
?>
<link rel="stylesheet" href="/assets/css/main.css?v=<?=time()?>">
<link rel="stylesheet" href="/assets/css/pages/ip-check.css?v=<?=time()?>">

<section class="tool-hero">
    <div class="container hero-inner">
        <div class="hero-text">
            <h1>Перевірка IP-адреси</h1>
            <p>Дізнайтесь свій поточний IP або перевірте будь-який IP чи домен, щоб отримати дані про місцезнаходження, провайдера, DNS та інші деталі.</p>
            <div class="my-ip">
                <strong>Ваш IP:</strong> <?php echo $_SERVER['REMOTE_ADDR']; ?>
            </div>
            <form id="ipCheckForm" class="check-form card-style">
                <input type="text" id="ipInput" name="ip" placeholder="Введіть IP або домен" required>
                <button type="submit" class="btn btn-primary">Перевірити</button>
            </form>
            <div id="loader" class="loader" style="display:none;"></div>
        </div>
        <div class="hero-image">
            <img src="/assets/images/ip-check-illustration.svg" alt="IP Check Tool">
        </div>
    </div>
</section>

<section class="how-it-works container">
    <h2>Як це працює?</h2>
    <div class="steps">
        <div class="step-card">
            <div class="icon">🌐</div>
            <h3>1. Введіть IP або домен</h3>
            <p>Вкажіть адресу для аналізу — ми автоматично визначимо тип.</p>
        </div>
        <div class="step-card">
            <div class="icon">📊</div>
            <h3>2. Отримайте повний звіт</h3>
            <p>Геолокація, провайдер, DNS, SSL та технології сайту.</p>
        </div>
        <div class="step-card">
            <div class="icon">⚡</div>
            <h3>3. Все миттєво</h3>
            <p>Відповідь за 1-2 секунди без збереження даних.</p>
        </div>
    </div>
</section>

<section class="tool-result container" id="resultSection" style="display:none;">
    <h2>Результати перевірки</h2>
    <div id="ipResult" class="result-cards"></div>
</section>

<script src="/assets/js/ip-check.js"></script>

<?php include_once $_SERVER['DOCUMENT_ROOT'].'/includes/footer.php'; ?>