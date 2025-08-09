<?php
define('SECURE_ACCESS', true);
$pageTitle = "Гарантія якості | StormHosting UA";
include_once $_SERVER['DOCUMENT_ROOT'].'/includes/config.php';
include_once $_SERVER['DOCUMENT_ROOT'].'/includes/db_connect.php';
include_once $_SERVER['DOCUMENT_ROOT'] . '/includes/header.php';
?>

<link rel="stylesheet" href="/assets/css/pages/quality.css">

<!-- ===== HERO SECTION ===== -->
<section class="quality-hero">
    <div class="container hero-flex">
        <div class="hero-text">
            <h1 class="quality-title">Гарантія якості</h1>
            <p class="quality-subtitle">
                Ми — <span class="highlight">власний хостинг-центр</span> з серверами у 4 країнах та гарантуємо 99.9% uptime.
            </p>
            <p class="quality-description">
                StormHosting UA — це незалежний український хостинг-центр з повним контролем над своєю інфраструктурою.  
                У нас власні фізичні сервери, дискові масиви, системи зберігання та мережеве обладнання.  
                Ми не орендуємо потужності у сторонніх компаній — усе належить нам.  
                Це дозволяє гарантувати клієнтам максимальну стабільність, безпеку та швидкість роботи.
            </p>
        </div>
        <div class="hero-svg">
            <!-- Компактная анимация щита -->
            <svg width="200" height="200" viewBox="0 0 200 200" xmlns="http://www.w3.org/2000/svg">
                <path d="M100 10 L170 40 V90 C170 150 130 180 100 190 C70 180 30 150 30 90 V40 Z" fill="#1a73e8">
                    <animate attributeName="fill" values="#1a73e8;#00bfa5;#1a73e8" dur="6s" repeatCount="indefinite"/>
                </path>
                <polyline points="70,100 95,125 135,75" fill="none" stroke="#fff" stroke-width="8" stroke-linecap="round" stroke-linejoin="round">
                    <animate attributeName="stroke" values="#fff;#ffea00;#fff" dur="3s" repeatCount="indefinite"/>
                </polyline>
            </svg>
        </div>
    </div>
</section>

<!-- ===== CARDS SECTION ===== -->
<section class="quality-cards container">
    <div class="quality-card fade-in">
        <div class="icon">💾</div>
        <h3>Власне обладнання</h3>
        <p>Кожен сервер і диск належить нам — без оренди у сторонніх провайдерів.</p>
    </div>
    <div class="quality-card fade-in">
        <div class="icon">⚡</div>
        <h3>Максимальна швидкодія</h3>
        <p>Сучасні NVMe та SSD-диски, оптимізовані під високі навантаження.</p>
    </div>
    <div class="quality-card fade-in">
        <div class="icon">🔒</div>
        <h3>Повний контроль</h3>
        <p>Ми самостійно керуємо інфраструктурою та безпекою.</p>
    </div>
    <div class="quality-card fade-in">
        <div class="icon">🛠️</div>
        <h3>Оперативна підтримка</h3>
        <p>Ми фізично поруч з обладнанням і реагуємо миттєво.</p>
    </div>
</section>

<!-- ===== HOSTING CENTERS ===== -->
<section class="quality-facts container">
    <h2>Наші хостинг-центри</h2>
    <ul>
        <li>🇺🇦 <strong>Дніпро</strong> — головний хостинг-центр з повним штатом технічних спеціалістів.</li>
        <li>🇺🇦 <strong>Київ</strong> — резервний центр для високої відмовостійкості.</li>
        <li>🇵🇱 <strong>Вроцлав</strong> — оптимальне розташування для європейських клієнтів.</li>
        <li>🇩🇪 <strong>Берлін</strong> — потужний вузол з високошвидкісними каналами.</li>
    </ul>
</section>

<!-- ===== SERVER DESCRIPTION ===== -->
<section class="server-section container">
    <h2 class="section-title">Наші сервери</h2>
    <p class="section-subtitle">
        Наше обладнання побудоване на сучасних технологіях та забезпечує стабільну роботу будь-яких проєктів — 
        від особистих сайтів до високонавантажених корпоративних систем.
    </p>

    <div class="accordion">
        <div class="accordion-item">
            <button class="accordion-header">
                🖥️ Процесори <span class="arrow">▼</span>
            </button>
            <div class="accordion-content">
                <p><em>Тут впиши свої CPU</em> — Наприклад: AMD EPYC / Intel Xeon останнього покоління.</p>
            </div>
        </div>

        <div class="accordion-item">
            <button class="accordion-header">
                💾 Оперативна пам’ять <span class="arrow">▼</span>
            </button>
            <div class="accordion-content">
                <p><em>Тут впиши RAM</em> — Наприклад: до 512 ГБ DDR4/DDR5 з ECC-корекцією.</p>
            </div>
        </div>

        <div class="accordion-item">
            <button class="accordion-header">
                ⚡ Сховище <span class="arrow">▼</span>
            </button>
            <div class="accordion-content">
                <p><em>Тут впиши Storage</em> — Наприклад: NVMe SSD диски корпоративного рівня.</p>
            </div>
        </div>

        <div class="accordion-item">
            <button class="accordion-header">
                🌐 Мережа <span class="arrow">▼</span>
            </button>
            <div class="accordion-content">
                <p><em>Тут впиши Network</em> — Наприклад: резервовані канали до 10 Гбіт/с.</p>
            </div>
        </div>
    </div>
</section>

<script src="/assets/js/quality.js"></script>

<?php include_once $_SERVER['DOCUMENT_ROOT'] . '/includes/footer.php'; ?>
