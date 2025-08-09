<?php
// Захист від прямого доступу
define('SECURE_ACCESS', true);

// Конфігурація сторінки
$page = 'site-check';
$page_title = 'Перевірка доступності сайту - StormHosting UA';
$meta_description = 'Безкоштовний інструмент перевірки доступності сайту. Перевірте статус, час відповіді, HTTP коди з різних локацій.';
$meta_keywords = 'перевірка сайту, site checker, uptime monitor, доступність сайту, ping сайту';

// Підключення конфігурації та БД
require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/config.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/db_connect.php';

// Підключення header
include $_SERVER['DOCUMENT_ROOT'] . '/includes/header.php';
?>

<!-- Підключення CSS для сторінки -->
<link rel="stylesheet" href="/assets/css/pages/tools-site-check.css">

<!-- Site Check Hero -->
<section class="site-check-hero">
    <div class="container">
        <div class="text-center">
            <div class="tool-icon mb-3">
                <i class="bi bi-globe-americas"></i>
            </div>
            <h1 class="display-4 fw-bold text-white mb-4">
                Перевірка доступності сайту
            </h1>
            <p class="lead text-white-50 mb-5">
                Миттєва перевірка статусу вашого сайту з різних точок світу. 
                Дізнайтеся час відповіді, HTTP статус та доступність ресурсу.
            </p>
            
            <!-- Quick Check Form -->
            <div class="quick-check-form">
                <form id="quickCheckForm" class="row g-2 justify-content-center">
                    <div class="col-lg-6 col-md-8">
                        <div class="input-group input-group-lg">
                            <span class="input-group-text">
                                <i class="bi bi-link-45deg"></i>
                            </span>
                            <input type="url" 
                                   class="form-control" 
                                   id="quickUrl" 
                                   placeholder="https://example.com" 
                                   required>
                            <button class="btn btn-primary" type="submit">
                                <i class="bi bi-search me-2"></i>Перевірити
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- Main Check Section -->
<section class="py-5">
    <div class="container">
        <div class="row">
            <!-- Check Form -->
            <div class="col-lg-4">
                <div class="check-panel">
                    <h4 class="mb-4">
                        <i class="bi bi-gear text-primary"></i> Параметри перевірки
                    </h4>
                    
                    <form id="siteCheckForm">
                        <div class="mb-3">
                            <label class="form-label">URL сайту *</label>
                            <input type="url" 
                                   class="form-control" 
                                   id="siteUrl" 
                                   placeholder="https://example.com" 
                                   required>
                            <small class="text-muted">Введіть повну адресу з http:// або https://</small>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Тип перевірки</label>
                            <select class="form-select" id="checkType">
                                <option value="availability">Доступність</option>
                                <option value="performance">Продуктивність</option>
                                <option value="full">Повна перевірка</option>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Локації для перевірки</label>
                            <div class="locations-grid">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="loc-kyiv" value="kyiv" checked>
                                    <label class="form-check-label" for="loc-kyiv">
                                        <img src="/assets/images/flags/ua.svg" alt="UA" class="flag-icon">
                                        Київ
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="loc-frankfurt" value="frankfurt">
                                    <label class="form-check-label" for="loc-frankfurt">
                                        <img src="/assets/images/flags/de.svg" alt="DE" class="flag-icon">
                                        Франкфурт
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="loc-london" value="london">
                                    <label class="form-check-label" for="loc-london">
                                        <img src="/assets/images/flags/gb.svg" alt="GB" class="flag-icon">
                                        Лондон
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="loc-newyork" value="newyork">
                                    <label class="form-check-label" for="loc-newyork">
                                        <img src="/assets/images/flags/us.svg" alt="US" class="flag-icon">
                                        Нью-Йорк
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="loc-singapore" value="singapore">
                                    <label class="form-check-label" for="loc-singapore">
                                        <img src="/assets/images/flags/sg.svg" alt="SG" class="flag-icon">
                                        Сінгапур
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="loc-sydney" value="sydney">
                                    <label class="form-check-label" for="loc-sydney">
                                        <img src="/assets/images/flags/au.svg" alt="AU" class="flag-icon">
                                        Сідней
                                    </label>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Додаткові опції</label>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="checkSSL">
                                <label class="form-check-label" for="checkSSL">
                                    Перевірити SSL сертифікат
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="checkDNS">
                                <label class="form-check-label" for="checkDNS">
                                    Перевірити DNS записи
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="followRedirects" checked>
                                <label class="form-check-label" for="followRedirects">
                                    Слідувати перенаправленням
                                </label>
                            </div>
                        </div>
                        
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-play-circle me-2"></i>Розпочати перевірку
                        </button>
                    </form>
                    
                    <!-- Recent Checks -->
                    <div class="recent-checks mt-4">
                        <h5 class="mb-3">Останні перевірки</h5>
                        <div class="recent-list">
                            <div class="recent-item">
                                <span class="status-dot online"></span>
                                <span class="domain">example.com</span>
                                <span class="time">2 хв тому</span>
                            </div>
                            <div class="recent-item">
                                <span class="status-dot offline"></span>
                                <span class="domain">test-site.ua</span>
                                <span class="time">5 хв тому</span>
                            </div>
                            <div class="recent-item">
                                <span class="status-dot online"></span>
                                <span class="domain">myshop.com.ua</span>
                                <span class="time">10 хв тому</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Results Panel -->
            <div class="col-lg-8">
                <div class="results-panel">
                    <!-- Initial State -->
                    <div id="initialState" class="text-center py-5">
                        <i class="bi bi-search display-1 text-muted mb-3"></i>
                        <h5 class="text-muted">Введіть URL сайту для перевірки</h5>
                        <p class="text-muted">Результати перевірки з'являться тут</p>
                    </div>
                    
                    <!-- Loading State -->
                    <div id="loadingState" class="text-center py-5" style="display: none;">
                        <div class="spinner-border text-primary mb-3" role="status">
                            <span class="visually-hidden">Завантаження...</span>
                        </div>
                        <h5>Перевіряємо сайт...</h5>
                        <p class="text-muted">Це може зайняти кілька секунд</p>
                        <div class="progress mt-3" style="height: 5px;">
                            <div class="progress-bar progress-bar-animated progress-bar-striped" 
                                 role="progressbar" 
                                 style="width: 0%"></div>
                        </div>
                    </div>
                    
                    <!-- Results State -->
                    <div id="resultsState" style="display: none;">
                        <!-- Overall Status -->
                        <div class="overall-status mb-4">
                            <div class="row align-items-center">
                                <div class="col-auto">
                                    <div class="status-icon" id="statusIcon">
                                        <i class="bi bi-check-circle"></i>
                                    </div>
                                </div>
                                <div class="col">
                                    <h4 id="statusTitle">Сайт доступний</h4>
                                    <p class="mb-0 text-muted" id="statusDescription">
                                        Перевірено з 6 локацій
                                    </p>
                                </div>
                                <div class="col-auto">
                                    <button class="btn btn-outline-primary" onclick="exportResults()">
                                        <i class="bi bi-download me-2"></i>Експорт
                                    </button>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Quick Stats -->
                        <div class="quick-stats mb-4">
                            <div class="row g-3">
                                <div class="col-md-3 col-6">
                                    <div class="stat-card">
                                        <div class="stat-value" id="avgResponseTime">0ms</div>
                                        <div class="stat-label">Середній час</div>
                                    </div>
                                </div>
                                <div class="col-md-3 col-6">
                                    <div class="stat-card">
                                        <div class="stat-value" id="httpStatus">200</div>
                                        <div class="stat-label">HTTP статус</div>
                                    </div>
                                </div>
                                <div class="col-md-3 col-6">
                                    <div class="stat-card">
                                        <div class="stat-value" id="uptime">100%</div>
                                        <div class="stat-label">Доступність</div>
                                    </div>
                                </div>
                                <div class="col-md-3 col-6">
                                    <div class="stat-card">
                                        <div class="stat-value" id="pageSize">0 KB</div>
                                        <div class="stat-label">Розмір</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Location Results -->
                        <div class="location-results mb-4">
                            <h5 class="mb-3">Результати по локаціях</h5>
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Локація</th>
                                            <th>Статус</th>
                                            <th>Час відповіді</th>
                                            <th>HTTP код</th>
                                            <th>IP адреса</th>
                                        </tr>
                                    </thead>
                                    <tbody id="locationResults">
                                        <!-- Dynamic content -->
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        
                        <!-- Response Time Chart -->
                        <div class="response-chart mb-4">
                            <h5 class="mb-3">Графік часу відповіді</h5>
                            <canvas id="responseChart" height="100"></canvas>
                        </div>
                        
                        <!-- Additional Info -->
                        <div class="additional-info">
                            <ul class="nav nav-tabs" role="tablist">
                                <li class="nav-item">
                                    <a class="nav-link active" data-bs-toggle="tab" href="#headers">
                                        HTTP Headers
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" data-bs-toggle="tab" href="#ssl">
                                        SSL Info
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" data-bs-toggle="tab" href="#dns">
                                        DNS Records
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" data-bs-toggle="tab" href="#performance">
                                        Performance
                                    </a>
                                </li>
                            </ul>
                            
                            <div class="tab-content">
                                <div class="tab-pane fade show active" id="headers">
                                    <div class="code-block">
                                        <pre id="httpHeaders"></pre>
                                    </div>
                                </div>
                                <div class="tab-pane fade" id="ssl">
                                    <div id="sslInfo" class="info-block">
                                        <!-- SSL information -->
                                    </div>
                                </div>
                                <div class="tab-pane fade" id="dns">
                                    <div id="dnsRecords" class="info-block">
                                        <!-- DNS records -->
                                    </div>
                                </div>
                                <div class="tab-pane fade" id="performance">
                                    <div id="performanceMetrics" class="info-block">
                                        <!-- Performance metrics -->
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="display-5 fw-bold">Можливості інструменту</h2>
            <p class="lead text-muted">Комплексна перевірка доступності та продуктивності</p>
        </div>
        
        <div class="row g-4">
            <div class="col-lg-4 col-md-6">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="bi bi-globe2"></i>
                    </div>
                    <h5>Глобальна перевірка</h5>
                    <p class="text-muted">
                        Перевірка доступності з 6 різних географічних локацій по всьому світу
                    </p>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="bi bi-speedometer2"></i>
                    </div>
                    <h5>Час відповіді</h5>
                    <p class="text-muted">
                        Вимірювання швидкості завантаження та часу відповіді сервера
                    </p>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="bi bi-shield-check"></i>
                    </div>
                    <h5>SSL перевірка</h5>
                    <p class="text-muted">
                        Аналіз SSL сертифіката, термін дії та коректність налаштування
                    </p>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="bi bi-diagram-3"></i>
                    </div>
                    <h5>DNS аналіз</h5>
                    <p class="text-muted">
                        Перевірка DNS записів, швидкість резолвінгу та налаштування
                    </p>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="bi bi-file-code"></i>
                    </div>
                    <h5>HTTP заголовки</h5>
                    <p class="text-muted">
                        Детальний аналіз HTTP заголовків відповіді сервера
                    </p>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="bi bi-graph-up"></i>
                    </div>
                    <h5>Історія перевірок</h5>
                    <p class="text-muted">
                        Збереження та порівняння результатів попередніх перевірок
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- How It Works -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="display-5 fw-bold">Як це працює</h2>
        </div>
        
        <div class="row">
            <div class="col-md-3 mb-4">
                <div class="step-card">
                    <div class="step-number">1</div>
                    <h5>Введіть URL</h5>
                    <p class="text-muted">Вкажіть адресу сайту для перевірки</p>
                </div>
            </div>
            
            <div class="col-md-3 mb-4">
                <div class="step-card">
                    <div class="step-number">2</div>
                    <h5>Оберіть локації</h5>
                    <p class="text-muted">Виберіть точки для тестування</p>
                </div>
            </div>
            
            <div class="col-md-3 mb-4">
                <div class="step-card">
                    <div class="step-number">3</div>
                    <h5>Запустіть перевірку</h5>
                    <p class="text-muted">Натисніть кнопку для початку аналізу</p>
                </div>
            </div>
            
            <div class="col-md-3 mb-4">
                <div class="step-card">
                    <div class="step-number">4</div>
                    <h5>Отримайте звіт</h5>
                    <p class="text-muted">Детальні результати за кілька секунд</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- API Section -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h2 class="display-5 fw-bold mb-4">API для розробників</h2>
                <p class="lead text-muted mb-4">
                    Інтегруйте перевірку доступності у ваші додатки через наш REST API
                </p>
                
                <div class="api-features">
                    <div class="api-feature">
                        <i class="bi bi-check-circle text-success"></i>
                        <span>RESTful API з JSON відповідями</span>
                    </div>
                    <div class="api-feature">
                        <i class="bi bi-check-circle text-success"></i>
                        <span>Автентифікація через API ключі</span>
                    </div>
                    <div class="api-feature">
                        <i class="bi bi-check-circle text-success"></i>
                        <span>Rate limit: 1000 запитів/годину</span>
                    </div>
                    <div class="api-feature">
                        <i class="bi bi-check-circle text-success"></i>
                        <span>Webhook інтеграція</span>
                    </div>
                </div>
                
                <div class="mt-4">
                    <a href="/api/docs" class="btn btn-primary">
                        <i class="bi bi-book me-2"></i>Документація API
                    </a>
                </div>
            </div>
            
            <div class="col-lg-6">
                <div class="code-example">
                    <div class="code-header">
                        <span class="code-lang">curl</span>
                        <button class="btn btn-sm btn-outline-light" onclick="copyCode()">
                            <i class="bi bi-clipboard"></i>
                        </button>
                    </div>
                    <pre><code>curl -X POST https://api.stormhosting.ua/v1/site-check \
  -H "Authorization: Bearer YOUR_API_KEY" \
  -H "Content-Type: application/json" \
  -d '{
    "url": "https://example.com",
    "locations": ["kyiv", "frankfurt"],
    "check_ssl": true
  }'</code></pre>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Chart.js для графіків -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<!-- Підключення JS для сторінки -->
<script src="/assets/js/pages/tools-site-check.js"></script>

<?php include $_SERVER['DOCUMENT_ROOT'] . '/includes/footer.php'; ?>