<?php
define('SECURE_ACCESS', true);
$pageTitle = "Про компанію | StormHosting UA";
require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/config.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/db_connect.php';
include_once $_SERVER['DOCUMENT_ROOT'] . '/includes/header.php';
?>

<link rel="stylesheet" href="/assets/css/main.css">
<link rel="stylesheet" href="/assets/css/pages/about.css?v=<?=time()?>">

<section class="about-hero">
    <div class="container hero-flex">
        <div class="hero-text">
            <h1 class="about-title">StormHosting UA</h1>
            <p class="about-subtitle">Новий хостинг-провайдер в Україні <span class="highlight">з 2025 року</span></p>
            <p class="about-description">
                StormHosting UA — це сучасний український хостинг-провайдер, створений для того, щоб
                забезпечити вашим проєктам максимальну стабільність, швидкість та безпеку.
                Ми базуємося в Україні, у місті Дніпро, та надаємо послуги клієнтам по всій країні та за її межами.
            </p>
            <p class="about-datacenters">
                Наші дата-центри розташовані у стратегічних локаціях:
                <br>— <strong>Дніпро (Україна)</strong> — головний дата-центр
                <br>— <strong>Київ (Україна)</strong> — резервний дата-центр для високонавантажених проєктів
                <br>— <strong>Польща</strong> — оптимальна точка для європейських клієнтів
                <br>— <strong>Німеччина</strong> — висока продуктивність та додатковий рівень захисту
            </p>
        </div>
        <div class="hero-svg">
            <!-- Компактная анимированная SVG -->
            <svg width="200" height="200" viewBox="0 0 200 200" xmlns="http://www.w3.org/2000/svg">
                <!-- Башни дата-центра -->
                <rect x="20" y="80" width="40" height="100" rx="5" fill="#1a73e8">
                    <animate attributeName="fill" values="#1a73e8;#42a5f5;#1a73e8" dur="4s" repeatCount="indefinite"/>
                </rect>
                <rect x="80" y="60" width="40" height="120" rx="5" fill="#00acc1">
                    <animate attributeName="fill" values="#00acc1;#26c6da;#00acc1" dur="4s" repeatCount="indefinite"/>
                </rect>
                <rect x="140" y="90" width="40" height="90" rx="5" fill="#4caf50">
                    <animate attributeName="fill" values="#4caf50;#81c784;#4caf50" dur="4s" repeatCount="indefinite"/>
                </rect>
                <!-- Индикатор -->
                <circle cx="100" cy="180" r="5" fill="#ffea00">
                    <animate attributeName="cy" values="180;170;180" dur="1.5s" repeatCount="indefinite"/>
                </circle>
            </svg>
        </div>
    </div>
</section>

<section class="about-stats container">
    <div class="stat-card fade-in">
        <div class="icon">⏳</div>
        <h3>10+ років досвіду</h3>
        <p>Хоч ми новий бренд з 2025 року, наші фахівці мають понад 10 років досвіду в індустрії.</p>
    </div>
    <div class="stat-card fade-in">
        <div class="icon">🌐</div>
        <h3>1000+ сайтів</h3>
        <p>Ми обслуговуємо клієнтів по всьому світу, забезпечуючи стабільну роботу сайтів 24/7.</p>
    </div>
    <div class="stat-card fade-in">
        <div class="icon">⚙️</div>
        <h3>99% Uptime</h3>
        <p>Сучасне обладнання та резервні канали забезпечують майже безперервну роботу сервісів.</p>
    </div>
</section>

<section class="about-values container">
    <h2>Наші цінності</h2>
    <div class="value-cards">
        <div class="value-card fade-in">
            <div class="icon">🛡️</div>
            <h3>Безпека</h3>
            <p>Ми тримаємо ваші дані у безпеці та конфіденційності.</p>
        </div>
        <div class="value-card fade-in">
            <div class="icon">🚀</div>
            <h3>Швидкість</h3>
            <p>Максимальна продуктивність для ваших сайтів.</p>
        </div>
        <div class="value-card fade-in">
            <div class="icon">🤝</div>
            <h3>Підтримка</h3>
            <p>Допомагаємо 24/7 за будь-яких умов.</p>
        </div>
    </div>
</section>

<section class="about-why container">
   <center> <h2>Чому обирають нас</h2> </center>
    <ul class="why-list">
        <li>Місцеві дата-центри — ближче і швидше.</li>
        <li>Інтеграція з ISPmanager та FossBilling.</li>
        <li>Адаптивні тарифи з гнучкими налаштуваннями.</li>
        <li>Підтримка сучасних технологій безпеки.</li>
    </ul>
</section>

<script src="/assets/js/about.js"></script>

<?php include_once $_SERVER['DOCUMENT_ROOT'] . '/includes/footer.php'; ?>
 