    // Fallback данные
    $shared_plans = [
        [
            'id' => 1,
            'name_ua' => 'Стартовий',
            'disk_space' => 1024, // MB
            'bandwidth' => 10, // GB
            'databases' => 1,
            'email_accounts' => 5,
            'subdomains' => 3,
            'price_monthly' => 99,
            'price_yearly' => 990,
            'is_popular' => 0,
            'setup_fee' => 0
        ],
        [
            'id' => 2,
            'name_ua' => 'Базовий',
            'disk_space' => 5120,
            'bandwidth' => 50,
            'databases' => 5,
            'email_accounts' => 20,
            'subdomains' => 10,
            'price_monthly' => 199,
            'price_yearly' => 1990,
            'is_popular' => 1,
            'setup_fee' => 0
        ],
        [
            'id' => 3,
            'name_ua' => 'Стандарт',
            'disk_space' => 10240,
            'bandwidth' => 100,
            'databases' => 10,
            'email_accounts' => 50,
            'subdomains' => 25,
            'price_monthly' => 349,
            'price_yearly' => 3490,
            'is_popular' => 0,
            'setup_fee' => 0
        ],
        [
            'id' => 4,
            'name_ua' => 'Професійний',
            'disk_space' => 20480,
            'bandwidth' => 200,
            'databases' => 25,
            'email_accounts' => 100,
            'subdomains' => 50,
            'price_monthly' => 599,
            'price_yearly' => 5990,
            'is_popular' => 0,
            'setup_fee' => 0
        ]
    ];
}

include '../../includes/header.php';
?>

<!-- Shared Hosting Hero -->
<section class="shared-hero py-5 text-white" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-4 mb-lg-0">
                <h1 class="display-4 fw-bold mb-4">Віртуальний хостинг</h1>
                <p class="lead mb-4">
                    Ідеальне рішення для особистих сайтів, блогів та невеликих бізнес-проектів. 
                    Простий у налаштуванні, надійний та доступний за ціною.
                </p>
                <div class="hero-features mb-4">
                    <div class="row g-2">
                        <div class="col-sm-6">
                            <div class="d-flex align-items-center">
                                <i class="bi bi-check-circle-fill text-success me-2"></i>
                                <span>cPanel панель управління</span>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="d-flex align-items-center">
                                <i class="bi bi-check-circle-fill text-success me-2"></i>
                                <span>Автоматичне встановлення CMS</span>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="d-flex align-items-center">
                                <i class="bi bi-check-circle-fill text-success me-2"></i>
                                <span>Безкоштовний SSL сертифікат</span>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="d-flex align-items-center">
                                <i class="bi bi-check-circle-fill text-success me-2"></i>
                                <span>Щоденні резервні копії</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="hero-price">
                    <span class="price-label">Тарифи від</span>
                    <span class="price-amount">99 грн</span>
                    <span class="price-period">/місяць</span>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="cpanel-preview">
                    <div class="browser-mockup">
                        <div class="browser-header">
                            <div class="browser-controls">
                                <span class="control close"></span>
                                <span class="control minimize"></span>
                                <span class="control maximize"></span>
                            </div>
                            <div class="browser-url">cpanel.sthost.pro</div>
                        </div>
                        <div class="browser-content">
                            <div class="cpanel-dashboard">
                                <div class="cpanel-section">
                                    <i class="bi bi-file-earmark text-primary"></i>
                                    <span>Файл менеджер</span>
                                </div>
                                <div class="cpanel-section">
                                    <i class="bi bi-database text-warning"></i>
                                    <span>MySQL БД</span>
                                </div>
                                <div class="cpanel-section">
                                    <i class="bi bi-envelope text-success"></i>
                                    <span>Email акаунти</span>
                                </div>
                                <div class="cpanel-section">
                                    <i class="bi bi-bar-chart text-info"></i>
                                    <span>Статистика</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Shared Hosting Plans -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Тарифні плани віртуального хостингу</h2>
            <p class="text-muted">Оберіть план що підходить для вашого проекту</p>
            
            <!-- Billing Toggle -->
            <div class="billing-toggle mt-4">
                <div class="btn-group" role="group">
                    <input type="radio" class="btn-check" name="billing" id="monthly" checked>
                    <label class="btn btn-outline-primary" for="monthly">Щомісячно</label>
                    
                    <input type="radio" class="btn-check" name="billing" id="yearly">
                    <label class="btn btn-outline-primary" for="yearly">
                        Щорічно <span class="badge bg-success ms-1">-20%</span>
                    </label>
                </div>
            </div>
        </div>
        
        <div class="row">
            <?php foreach ($shared_plans as $plan): ?>
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="plan-card <?php echo $plan['is_popular'] ? 'popular' : ''; ?> 
                          <?php echo $selected_plan_id == $plan['id'] ? 'selected' : ''; ?>">
                    
                    <?php if ($plan['is_popular']): ?>
                    <div class="popular-badge">
                        <i class="bi bi-star-fill"></i>
                        Найпопулярніший
                    </div>
                    <?php endif; ?>
                    
                    <div class="plan-header text-center">
                        <h4 class="plan-name"><?php echo $plan['name_ua']; ?></h4>
                        <div class="plan-price monthly-price">
                            <sup class="currency">₴</sup>
                            <span class="amount"><?php echo $plan['price_monthly']; ?></span>
                            <sub class="period">/міс</sub>
                        </div>
                        <div class="plan-price yearly-price" style="display: none;">
                            <sup class="currency">₴</sup>
                            <span class="amount"><?php echo round($plan['price_yearly']/12); ?></span>
                            <sub class="period">/міс</sub>
                            <div class="yearly-total">
                                <?php echo $plan['price_yearly']; ?> грн/рік
                            </div>
                        </div>
                        <?php if ($plan['setup_fee'] > 0): ?>
                        <div class="setup-fee">
                            + <?php echo $plan['setup_fee']; ?> грн налаштування
                        </div>
                        <?php else: ?>
                        <div class="setup-fee text-success">
                            Безкоштовне налаштування
                        </div>
                        <?php endif; ?>
                    </div>
                    
                    <div class="plan-features">
                        <div class="feature-item">
                            <i class="bi bi-hdd-stack text-primary"></i>
                            <span><strong><?php echo round($plan['disk_space']/1024, 1); ?> ГБ</strong> SSD простору</span>
                        </div>
                        <div class="feature-item">
                            <i class="bi bi-speedometer2 text-info"></i>
                            <span><strong><?php echo $plan['bandwidth']; ?> ГБ</strong> трафіку/місяць</span>
                        </div>
                        <div class="feature-item">
                            <i class="bi bi-database text-warning"></i>
                            <span><strong><?php echo $plan['databases']; ?></strong> MySQL баз даних</span>
                        </div>
                        <div class="feature-item">
                            <i class="bi bi-envelope text-success"></i>
                            <span><strong><?php echo $plan['email_accounts']; ?></strong> email адрес</span>
                        </div>
                        <div class="feature-item">
                            <i class="bi bi-diagram-3 text-secondary"></i>
                            <span><strong><?php echo $plan['subdomains']; ?></strong> субдоменів</span>
                        </div>
                        
                        <!-- Общие функции -->
                        <div class="common-features">
                            <div class="feature-item">
                                <i class="bi bi-shield-lock text-success"></i>
                                <span>Безкоштовний SSL сертифікат</span>
                            </div>
                            <div class="feature-item">
                                <i class="bi bi-arrow-repeat text-primary"></i>
                                <span>Автоматичні бекапи</span>
                            </div>
                            <div class="feature-item">
                                <i class="bi bi-gear text-info"></i>
                                <span>cPanel панель управління</span>
                            </div>
                            <div class="feature-item">
                                <i class="bi bi-download text-warning"></i>
                                <span>Автоматичне встановлення CMS</span>
                            </div>
                            <div class="feature-item">
                                <i class="bi bi-headphones text-success"></i>
                                <span>Підтримка 24/7</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="plan-footer text-center">
                        <button class="btn btn-primary btn-lg w-100 order-btn" 
                                data-plan-id="<?php echo $plan['id']; ?>"
                                data-plan-name="<?php echo $plan['name_ua']; ?>">
                            Замовити план
                        </button>
                        <div class="money-back mt-2">
                            <small class="text-muted">
                                <i class="bi bi-shield-check"></i>
                                30 днів гарантія повернення коштів
                            </small>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        
        <!-- Comparison Table -->
        <div class="mt-5">
            <div class="text-center mb-4">
                <h3>Детальне порівняння планів</h3>
                <p class="text-muted">Всі технічні характеристики в одній таблиці</p>
            </div>
            
            <div class="table-responsive">
                <table class="table table-hover comparison-table">
                    <thead class="table-dark">
                        <tr>
                            <th>Характеристика</th>
                            <?php foreach ($shared_plans as $plan): ?>
                            <th class="text-center"><?php echo $plan['name_ua']; ?></th>
                            <?php endforeach; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><strong>Місячна вартість</strong></td>
                            <?php foreach ($shared_plans as $plan): ?>
                            <td class="text-center">
                                <span class="price-highlight"><?php echo $plan['price_monthly']; ?> грн</span>
                            </td>
                            <?php endforeach; ?>
                        </tr>
                        <tr>
                            <td><strong>Дисковий простір</strong></td>
                            <?php foreach ($shared_plans as $plan): ?>
                            <td class="text-center"><?php echo round($plan['disk_space']/1024, 1); ?> ГБ SSD</td>
                            <?php endforeach; ?>
                        </tr>
                        <tr>
                            <td><strong>Місячний трафік</strong></td>
                            <?php foreach ($shared_plans as $plan): ?>
                            <td class="text-center"><?php echo $plan['bandwidth']; ?> ГБ</td>
                            <?php endforeach; ?>
                        </tr>
                        <tr>
                            <td><strong>Бази даних MySQL</strong></td>
                            <?php foreach ($shared_plans as $plan): ?>
                            <td class="text-center"><?php echo $plan['databases']; ?></td>
                            <?php endforeach; ?>
                        </tr>
                        <tr>
                            <td><strong>Email акаунти</strong></td>
                            <?php foreach ($shared_plans as $plan): ?>
                            <td class="text-center"><?php echo $plan['email_accounts']; ?></td>
                            <?php endforeach; ?>
                        </tr>
                        <tr>
                            <td><strong>Субдомени</strong></td>
                            <?php foreach ($shared_plans as $plan): ?>
                            <td class="text-center"><?php echo $plan['subdomains']; ?></td>
                            <?php endforeach; ?>
                        </tr>
                        <tr>
                            <td><strong>PHP версії</strong></td>
                            <?php foreach ($shared_plans as $plan): ?>
                            <td class="text-center">5.6 - 8.2</td>
                            <?php endforeach; ?>
                        </tr>
                        <tr>
                            <td><strong>Безкоштовний SSL</strong></td>
                            <?php foreach ($shared_plans as $plan): ?>
                            <td class="text-center">
                                <i class="bi bi-check-circle-fill text-success"></i>
                            </td>
                            <?php endforeach; ?>
                        </tr>
                        <tr>
                            <td><strong>Щоденні бекапи</strong></td>
                            <?php foreach ($shared_plans as $plan): ?>
                            <td class="text-center">
                                <i class="bi bi-check-circle-fill text-success"></i>
                            </td>
                            <?php endforeach; ?>
                        </tr>
                        <tr>
                            <td><strong>Підтримка 24/7</strong></td>
                            <?php foreach ($shared_plans as $plan): ?>
                            <td class="text-center">
                                <i class="bi bi-check-circle-fill text-success"></i>
                            </td>
                            <?php endforeach; ?>
                        </tr>
                        <tr class="table-light">
                            <td><strong>Замовити</strong></td>
                            <?php foreach ($shared_plans as $plan): ?>
                            <td class="text-center">
                                <button class="btn btn-primary btn-sm order-btn" 
                                        data-plan-id="<?php echo $plan['id']; ?>"
                                        data-plan-name="<?php echo $plan['name_ua']; ?>">
                                    Замовити
                                </button>
                            </td>
                            <?php endforeach; ?>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Що входить у всі тарифи віртуального хостингу</h2>
            <p class="text-muted">Повний набір інструментів для успішного веб-проекту</p>
        </div>
        
        <div class="row">
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="bi bi-gear-fill"></i>
                    </div>
                    <h5>cPanel панель управління</h5>
                    <p class="text-muted">
                        Зручна та інтуїтивна панель управління хостингом з українською локалізацією. 
                        Файл-менеджер, бази даних, email та статистика в одному місці.
                    </p>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="bi bi-download"></i>
                    </div>
                    <h5>Автоматичне встановлення CMS</h5>
                    <p class="text-muted">
                        WordPress, Joomla, Drupal, OpenCart та 100+ інших CMS встановлюються 
                        автоматично одним кліком через Softaculous.
                    </p>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="bi bi-shield-lock-fill"></i>
                    </div>
                    <h5>Безкоштовний SSL сертифікат</h5>
                    <p class="text-muted">
                        Let's Encrypt SSL сертифікати автоматично встановлюються та продовжуються 
                        для всіх доменів на вашому хостингу.
                    </p>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="bi bi-arrow-repeat"></i>
                    </div>
                    <h5>Автоматичні бекапи</h5>
                    <p class="text-muted">
                        Щоденні резервні копії ваших файлів та баз даних. Можливість відновлення 
                        будь-якої версії за останні 30 днів.
                    </p>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="bi bi-code-slash"></i>
                    </div>
                    <h5>Підтримка всіх PHP версій</h5>
                    <p class="text-muted">
                        Від PHP 5.6 до 8.2 включно. Можливість переключення версії PHP 
                        для кожного домену окремо через панель управління.
                    </p>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="bi bi-headphones"></i>
                    </div>
                    <h5>Технічна підтримка 24/7</h5>
                    <p class="text-muted">
                        Кваліфікована підтримка українською мовою через тікет-систему, 
                        онлайн-чат та телефон. Середній час відповіді - 15 хвилин.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- FAQ Section -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Часті питання про віртуальний хостинг</h2>
        </div>
        
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="accordion" id="sharedHostingFAQ">
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                                Що таке віртуальний хостинг?
                            </button>
                        </h2>
                        <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#sharedHostingFAQ">
                            <div class="accordion-body">
                                Віртуальний (shared) хостинг - це тип хостингу, при якому на одному фізичному сервері 
                                розміщується декілька сайтів. Це найбільш доступний за ціною варіант хостингу, 
                                ідеальний для початківців та невеликих проектів.
                            </div>
                        </div>
                    </div>
                    
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                                Чи можна встановити WordPress?
                            </button>
                        </h2>
                        <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#sharedHostingFAQ">
                            <div class="accordion-body">
                                Так, WordPress встановлюється автоматично одним кліком через Softaculous. 
                                Також підтримуються Joomla, Drupal, OpenCart та більше 100 інших CMS та скриптів.
                            </div>
                        </div>
                    </div>
                    
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                                Чи є безкоштовне перенесення сайту?
                            </button>
                        </h2>
                        <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#sharedHostingFAQ">
                            <div class="accordion-body">
                                Так, ми безкоштовно переносимо ваш сайт з попереднього хостинг-провайдера. 
                                Процес займає від 1 до 24 годин в залежності від розміру сайту.
                            </div>
                        </div>
                    </div>
                    
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq4">
                                Як швидко активується хостинг?
                            </button>
                        </h2>
                        <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#sharedHostingFAQ">
                            <div class="accordion-body">
                                Хостинг активується автоматично протягом 5-15 хвилин після підтвердження оплати. 
                                Ви отримаєте email з даними для доступу до панелі управління.
                            </div>
                        </div>
                    </div>
                    
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq5">
                                Чи можна змінити тарифний план?
                            </button>
                        </h2>
                        <div id="faq5" class="accordion-collapse collapse" data-bs-parent="#sharedHostingFAQ">
                            <div class="accordion-body">
                                Так, ви можете підвищити тарифний план в будь-який момент без переривання роботи сайту. 
                                Зниження тарифу доступне при продовженні послуги.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Order Modal -->
<div class="modal fade" id="orderModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Замовлення хостингу</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="orderForm">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Обраний план</label>
                            <input type="text" class="form-control" id="selectedPlan" readonly>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Термін оплати</label>
                            <select class="form-select" name="billing_period" required>
                                <option value="1">1 місяць</option>
                                <option value="3">3 місяці (-5%)</option>
                                <option value="6">6 місяців (-10%)</option>
                                <option value="12" selected>12 місяців (-20%)</option>
                            </select>
                        </div>
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Домен</label>
                            <div class="input-group">
                                <span class="input-group-text">www.</span>
                                <input type="text" class="form-control" name="domain" placeholder="yoursite.com" required>
                                <select class="form-select" name="domain_action" style="max-width: 200px;">
                                    <option value="new">Новий домен</option>
                                    <option value="transfer">Перенести домен</option>
                                    <option value="existing">Використати існуючий</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Ім'я та прізвище</label>
                            <input type="text" class="form-control" name="full_name" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" name="email" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Телефон</label>
                            <input type="tel" class="form-control" name="phone" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Пароль</label>
                            <input type="password" class="form-control" name="password" required>
                        </div>
                    </div>
                    
                    <div class="order-summary p-3 bg-light rounded">
                        <h6>Підсумок замовлення:</h6>
                        <div class="d-flex justify-content-between">
                            <span>Хостинг план:</span>
                            <span id="planPrice">99 грн/міс</span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span>Домен (.com):</span>
                            <span>350 грн/рік</span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between fw-bold">
                            <span>Всього:</span>
                            <span id="totalPrice">449 грн</span>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Скасувати</button>
                <button type="submit" class="btn btn-primary" form="orderForm">Оформити замовлення</button>
            </div>
        </div>
    </div>
</div>

<style>
.plan-card {
    background: white;
    border-radius: 15px;
    padding: 0;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    transition: all 0.3s ease;
    border: 2px solid transparent;
    position: relative;
    overflow: hidden;
    height: 100%;
}

.plan-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 35px rgba(0,0,0,0.15);
}

.plan-card.popular {
    border-color: #007bff;
    transform: scale(1.05);
}

.plan-card.selected {
    border-color: #28a745;
    box-shadow: 0 0 20px rgba(40,167,69,0.3);
}

.popular-badge {
    position: absolute;
    top: -2px;
    left: 50%;
    transform: translateX(-50%);
    background: linear-gradient(135deg, #007bff, #0056b3);
    color: white;
    padding: 0.5rem 1.5rem;
    font-size: 0.75rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    z-index: 2;
}

.plan-header {
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    padding: 2rem 1.5rem 1.5rem;
    position: relative;
}

.plan-card.popular .plan-header {
    background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
    color: white;
}

.plan-name {
    font-size: 1.5rem;
    font-weight: 700;
    margin-bottom: 1rem;
}

.plan-price {
    margin-bottom: 0.5rem;
}

.plan-price .currency {
    font-size: 1rem;
    vertical-align: top;
}

.plan-price .amount {
    font-size: 3rem;
    font-weight: 700;
    line-height: 1;
}

.plan-price .period {
    font-size: 1rem;
    opacity: 0.7;
}

.yearly-total {
    font-size: 0.875rem;
    opacity: 0.8;
    margin-top: 0.25rem;
}

.setup-fee {
    font-size: 0.875rem;
    opacity: 0.8;
}

.plan-features {
    padding: 1.5rem;
}

.feature-item {
    display: flex;
    align-items: flex-start;
    gap: 0.75rem;
    padding: 0.75rem 0;
    border-bottom: 1px solid rgba(0,0,0,0.05);
}

.feature-item:last-child {
    border-bottom: none;
}

.feature-item i {
    font-size: 1.125rem;
    margin-top: 0.125rem;
    flex-shrink: 0;
}

.common-features {
    margin-top: 1rem;
    padding-top: 1rem;
    border-top: 1px solid rgba(0,0,0,0.1);
}

.plan-footer {
    padding: 1.5rem;
    background: #f8f9fa;
}

.money-back {
    margin-top: 0.75rem;
}

.billing-toggle .btn-check:checked + .btn {
    background-color: #007bff;
    border-color: #007bff;
    color: white;
}

.comparison-table {
    background: white;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

.comparison-table th {
    font-weight: 600;
    text-transform: uppercase;
    font-size: 0.875rem;
    letter-spacing: 0.5px;
}

.price-highlight {
    font-size: 1.125rem;
    font-weight: 700;
    color: #007bff;
}

.feature-card {
    background: white;
    border-radius: 15px;
    padding: 2rem;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    transition: all 0.3s ease;
    height: 100%;
    text-align: center;
}

.feature-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 35px rgba(0,0,0,0.15);
}

.feature-icon {
    width: 80px;
    height: 80px;
    background: linear-gradient(135deg, #007bff, #0056b3);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 1.5rem;
    color: white;
    font-size: 2rem;
}

.hero-price {
    display: flex;
    align-items: baseline;
    gap: 0.5rem;
    margin-top: 1rem;
}

.hero-price .price-label {
    font-size: 1rem;
    opacity: 0.8;
}

.hero-price .price-amount {
    font-size: 3rem;
    font-weight: 700;
}

.hero-price .price-period {
    font-size: 1rem;
    opacity: 0.8;
}

.browser-mockup {
    background: white;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0,0,0,0.2);
}

.browser-header {
    background: #f1f3f4;
    padding: 1rem;
    display: flex;
    align-items: center;
    gap: 1rem;
}

.browser-controls {
    display: flex;
    gap: 0.5rem;
}

.control {
    width: 12px;
    height: 12px;
    border-radius: 50%;
}

.control.close { background: #ff5f57; }
.control.minimize { background: #ffbd2e; }
.control.maximize { background: #28ca42; }

.browser-url {
    background: white;
    padding: 0.5rem 1rem;
    border-radius: 20px;
    font-size: 0.875rem;
    color: #666;
    flex: 1;
}

.browser-content {
    padding: 2rem;
}

.cpanel-dashboard {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 1rem;
}

.cpanel-section {
    background: #f8f9fa;
    padding: 1rem;
    border-radius: 8px;
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-size: 0.875rem;
    font-weight: 500;
}

.order-summary {
    margin-top: 1rem;
}

.order-summary .d-flex {
    margin-bottom: 0.5rem;
}

@media (max-width: 991.98px) {
    .plan-card.popular {
        transform: none;
    }
    
    .cpanel-dashboard {
        grid-template-columns: 1fr;
    }
    
    .hero-price {
        justify-content: center;
        margin-top: 2rem;
    }
}

@media (max-width: 767.98px) {
    .plan-price .amount {
        font-size: 2rem;
    }
    
    .hero-price .price-amount {
        font-size: 2rem;
    }
    
    .browser-header {
        padding: 0.75rem;
    }
    
    .browser-content {
        padding: 1rem;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Billing toggle functionality
    const billingToggle = document.querySelectorAll('input[name="billing"]');
    const monthlyPrices = document.querySelectorAll('.monthly-price');
    const yearlyPrices = document.querySelectorAll('.yearly-price');
    
    billingToggle.forEach(toggle => {
        toggle.addEventListener('change', function() {
            if (this.id === 'yearly') {
                monthlyPrices.forEach(price => price.style.display = 'none');
                yearlyPrices.forEach(price => price.style.display = 'block');
            } else {
                monthlyPrices.forEach(price => price.style.display = 'block');
                yearlyPrices.forEach(price => price.style.display = 'none');
            }
        });
    });
    
    // Order button functionality
    const orderButtons = document.querySelectorAll('.order-btn');
    const orderModal = new bootstrap.Modal(document.getElementById('orderModal'));
    const selectedPlanInput = document.getElementById('selectedPlan');
    const planPriceSpan = document.getElementById('planPrice');
    
    orderButtons.forEach(button => {
        button.addEventListener('click', function() {
            const planId = this.dataset.planId;
            const planName = this.dataset.planName;
            
            selectedPlanInput.value = planName;
            
            // Find plan data
            const planCard = this.closest('.plan-card');
            const priceElement = planCard.querySelector('.amount');
            const price = priceElement.textContent;
            
            planPriceSpan.textContent = price + ' грн/міс';
            
            orderModal.show();
        });
    });
    
    // Order form submission
    const orderForm = document.getElementById('orderForm');
    orderForm.addEventListener('submit', function(e) {
        e.preventDefault();
        
        // Here you would normally send the data to server
        alert('Дякуємо за замовлення! Ми зв\'яжемося з вами найближчим часом.');
        orderModal.hide();
    });
    
    // Auto-calculate total price
    const billingPeriodSelect = document.querySelector('select[name="billing_period"]');
    const totalPriceSpan = document.getElementById('totalPrice');
    
    function updateTotalPrice() {
        const planPrice = parseInt(planPriceSpan.textContent);
        const period = parseInt(billingPeriodSelect.value);
        const domainPrice = 350; // Base domain price
        
        let discount = 1;
        switch(period) {
            case 3: discount = 0.95; break;
            case 6: discount = 0.9; break;
            case 12: discount = 0.8; break;
        }
        
        const hostingTotal = Math.round(planPrice * period * discount);
        const total = hostingTotal + domainPrice;
        
        totalPriceSpan.textContent = total + ' грн';
    }
    
    if (billingPeriodSelect) {
        billingPeriodSelect.addEventListener('change', updateTotalPrice);
    }
});
</script>

<?php include '../../includes/footer.php'; ?>