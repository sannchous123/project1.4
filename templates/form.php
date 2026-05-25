<?php
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$csrf_token = $_SESSION['csrf_token'];
$message = $_SESSION['success_message'] ?? '';
unset($_SESSION['success_message']);

$languages = $languages ?? [];
$errors = $errors ?? [];
$old = $old ?? [];
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IT-Service | Комплексное IT-обслуживание в Краснодаре</title>
    <link rel="stylesheet" href="/8/assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <nav class="navbar">
    <div class="container nav-container">
        <a href="/8/" class="logo">IT<span>Service</span></a>
        <ul class="nav-menu">
        <li class="nav-item"><a href="/8/#support" class="nav-link">Поддержка</a></li>
        <li class="nav-item"><a href="/8/#tariffs" class="nav-link">Тарифы</a></li>
        <li class="nav-item"><a href="/8/#contact-form" class="nav-link">Контакты</a></li>
        <li class="nav-item"><a href="/8/report.php" class="nav-link">Отчёт</a></li>
        <?php if (isset($_SESSION['user_id'])): ?>
            <li class="nav-item"><a href="/8/profile.php" class="nav-link">Личный кабинет</a></li>
            <li class="nav-item"><a href="/8/logout.php" class="nav-link">Выйти</a></li>
        <?php else: ?>
            <li class="nav-item"><a href="/8/login.php" class="nav-link">Войти</a></li>
        <?php endif; ?>
        <li class="nav-item"><a href="/8/admin.php" class="nav-link">Админ</a></li>
      </ul>
        <button class="mobile-menu-btn" id="mobileMenuBtn"><i class="fas fa-bars"></i></button>
    </div>
</nav>

    <div class="mobile-menu" id="mobileMenu">
        <button class="mobile-menu-close" id="mobileMenuClose"><i class="fas fa-times"></i></button>
        <ul class="mobile-nav">
            <li class="mobile-nav-item"><a href="#support" class="mobile-nav-link">Поддержка</a></li>
            <li class="mobile-nav-item"><a href="#tariffs" class="mobile-nav-link">Тарифы</a></li>
            <li class="mobile-nav-item"><a href="#contact-form" class="mobile-nav-link">Контакты</a></li>
        </ul>
    </div>
    <div class="overlay" id="overlay"></div>

    <header class="hero" id="home">
        <div class="hero-video-container">
            <video autoplay muted loop playsinline class="hero-video-bg">
                <source src="/8/assets/video/video.mp4" type="video/mp4">
            </video>
        </div>
        <div class="container">
            <div class="hero-content">
                <h1>Комплексное IT-обслуживание для вашего бизнеса</h1>
                <p>Профессиональная поддержка, администрирование и продвижение сайтов в Краснодаре</p>
                <a href="#contact-form" class="btn">Оставить заявку</a>
            </div>
            <div class="hero-visual">
                <div class="visual-item"><i class="fas fa-headset"></i><span>Круглосуточная поддержка</span></div>
                <div class="visual-item"><i class="fas fa-server"></i><span>Надежное администрирование</span></div>
                <div class="visual-item"><i class="fas fa-chart-line"></i><span>Эффективное продвижение</span></div>
                <div class="visual-item"><i class="fas fa-shield-alt"></i><span>Гарантия безопасности</span></div>
            </div>
        </div>
    </header>

    <section id="support" class="support">
        <div class="container">
            <h2><span class="section-icon">🛠️</span> Техническая поддержка</h2>
            <p class="section-subtitle">Наши преимущества перед конкурентами</p>
            <div class="advantages-grid">
                <div class="advantage-card">
                    <div class="advantage-icon"><i class="fas fa-clock"></i></div>
                    <h3>Круглосуточная работа</h3>
                    <p>Мы доступны 24/7 для решения ваших проблем. Среднее время реакции - 15 минут.</p>
                </div>
                <div class="advantage-card">
                    <div class="advantage-icon"><i class="fas fa-user-tie"></i></div>
                    <h3>Персональный менеджер</h3>
                    <p>Каждому клиенту выделяется персональный менеджер, который знает все особенности вашего проекта.</p>
                </div>
                <div class="advantage-card">
                    <div class="advantage-icon"><i class="fas fa-chart-pie"></i></div>
                    <h3>Детальная отчетность</h3>
                    <p>Ежемесячные отчеты о проделанной работе, аналитика и рекомендации по улучшению.</p>
                </div>
                <div class="advantage-card">
                    <div class="advantage-icon"><i class="fas fa-tools"></i></div>
                    <h3>Комплексный подход</h3>
                    <p>Не просто исправляем ошибки, а анализируем причины и предлагаем решения для предотвращения.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="experience">
        <div class="container">
            <h2><span class="section-icon">📈</span> Наш опыт работы</h2>
            <div class="experience-content">
                <div class="experience-stats">
                    <div class="stat-item"><div class="stat-number">8+</div><div class="stat-text">лет на рынке</div></div>
                    <div class="stat-item"><div class="stat-number">150+</div><div class="stat-text">успешных проектов</div></div>
                    <div class="stat-item"><div class="stat-number">24/7</div><div class="stat-text">техподдержка</div></div>
                    <div class="stat-item"><div class="stat-number">98%</div><div class="stat-text">довольных клиентов</div></div>
                </div>
                <div class="experience-text">
                    <h3>Почему выбирают нас?</h3>
                    <p>За 8 лет работы мы накопили уникальный опыт в обслуживании IT-инфраструктуры компаний различного масштаба.</p>
                    <p>Наша команда постоянно обучается и внедряет новые технологии, чтобы предлагать клиентам самые современные решения.</p>
                    <p>Мы не просто выполняем задачи, а становимся технологическими партнерами для вашего бизнеса.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="tariffs" id="tariffs">
        <div class="container">
            <h2><span class="section-icon">💰</span> Тарифы</h2>
            <p class="section-subtitle">Выберите подходящий план для вашего бизнеса</p>
            <div class="tariff-cards">
                <div class="tariff-card">
                    <div class="tariff-header"><h3>Стартовый</h3><div class="tariff-price">от 15 000 ₽<span>/месяц</span></div></div>
                    <ul class="tariff-features">
                        <li><i class="fas fa-check"></i> Мониторинг сайта 24/7</li>
                        <li><i class="fas fa-check"></i> Техподдержка в рабочее время</li>
                        <li><i class="fas fa-check"></i> Резервное копирование раз в неделю</li>
                        <li><i class="fas fa-check"></i> Обновление CMS и плагинов</li>
                        <li><i class="fas fa-check"></i> Консультации по оптимизации</li>
                    </ul>
                    <a href="#contact-form" class="btn tariff-btn">Свяжитесь с нами</a>
                </div>
                <div class="tariff-card popular">
                    <div class="popular-badge">Популярный</div>
                    <div class="tariff-header"><h3>Бизнес</h3><div class="tariff-price">от 35 000 ₽<span>/месяц</span></div></div>
                    <ul class="tariff-features">
                        <li><i class="fas fa-check"></i> Всё из тарифа Стартовый</li>
                        <li><i class="fas fa-check"></i> Круглосуточная поддержка</li>
                        <li><i class="fas fa-check"></i> Ежедневные бэкапы</li>
                        <li><i class="fas fa-check"></i> SEO-оптимизация</li>
                        <li><i class="fas fa-check"></i> Аудит безопасности</li>
                        <li><i class="fas fa-check"></i> Ускорение загрузки сайта</li>
                        <li><i class="fas fa-check"></i> Еженедельные отчеты</li>
                    </ul>
                    <a href="#contact-form" class="btn tariff-btn">Свяжитесь с нами</a>
                </div>
                <div class="tariff-card">
                    <div class="tariff-header"><h3>VIP</h3><div class="tariff-price">от 70 000 ₽<span>/месяц</span></div></div>
                    <ul class="tariff-features">
                        <li><i class="fas fa-check"></i> Всё из тарифа Бизнес</li>
                        <li><i class="fas fa-check"></i> Выделенный инженер</li>
                        <li><i class="fas fa-check"></i> Индивидуальная разработка</li>
                        <li><i class="fas fa-check"></i> Продвижение в соцсетях</li>
                        <li><i class="fas fa-check"></i> Контекстная реклама</li>
                        <li><i class="fas fa-check"></i> Приоритетная поддержка</li>
                        <li><i class="fas fa-check"></i> Ежедневные созвоны</li>
                    </ul>
                    <a href="#contact-form" class="btn tariff-btn">Свяжитесь с нами</a>
                </div>
            </div>
            <div class="custom-tariff">
                <h3>Индивидуальный тариф</h3>
                <p>Не нашли подходящий вариант? Мы готовы разработать индивидуальное предложение с учетом особенностей вашего бизнеса.</p>
                <a href="#contact-form" class="btn">Обсудить индивидуальный тариф</a>
            </div>
        </div>
    </section>

    <section class="team">
        <div class="container">
            <h2>Наша команда</h2>
            <div class="team-grid">
                <div class="team-member">
                    <div class="member-photo"><img src="/8/assets/img/photo_2025-12-19_18-06-13.jpg" alt="Александр Чилингаров"></div>
                    <h3>Александр Чилингаров</h3>
                    <p class="member-position">Я</p>
                </div>
            </div>
        </div>
    </section>

    <section class="it-slider-section">
        <div class="container">
            <h2><span class="section-icon">📸</span> Наши IT-решения в действии</h2>
            <div class="slider-container">
                <div class="main-slider">
                    <div class="slide active">
                        <div class="slide-image"><img src="https://avatars.mds.yandex.net/i?id=9de02c82b4e364ca825fdc6777654b032a179a02-5435041-images-thumbs&n=13" alt="ЦОД"></div>
                        <div class="slide-content"><h3>Центры обработки данных</h3><p>Проектирование и обслуживание высоконадежных дата-центров</p></div>
                    </div>
                    <div class="slide">
                        <div class="slide-image"><img src="https://avatars.mds.yandex.net/i?id=fa0287764f5a4494e64a5f1c236cf7aa0f1c7f7b-5361397-images-thumbs&n=13" alt="Сети"></div>
                        <div class="slide-content"><h3>Сетевая инфраструктура</h3><p>Построение отказоустойчивых сетевых решений</p></div>
                    </div>
                    <div class="slide">
                        <div class="slide-image"><img src="https://avatars.mds.yandex.net/i?id=d7f5a4bd585c8b03921d8dbe3e1edd375745c9ca-5875996-images-thumbs&n=13" alt="Облако"></div>
                        <div class="slide-content"><h3>Облачные решения</h3><p>Миграция и обслуживание облачных инфраструктур</p></div>
                    </div>
                </div>
                <div class="slider-nav">
                    <button class="slider-prev"><i class="fas fa-chevron-left"></i></button>
                    <div class="thumbnails">
                        <div class="thumbnail active" data-slide="0"><img src="https://images.unsplash.com/photo-1558494949-ef010cbdcc31?w=200&q=80" alt="1"></div>
                        <div class="thumbnail" data-slide="1"><img src="https://images.unsplash.com/photo-1533750349088-cd871a92f312?w=200&q=80" alt="2"></div>
                        <div class="thumbnail" data-slide="2"><img src="https://images.unsplash.com/photo-1451187580459-43490279c0fa?w=200&q=80" alt="3"></div>
                    </div>
                    <button class="slider-next"><i class="fas fa-chevron-right"></i></button>
                </div>
                <div class="slider-dots">
                    <span class="dot active" data-slide="0"></span>
                    <span class="dot" data-slide="1"></span>
                    <span class="dot" data-slide="2"></span>
                </div>
            </div>
        </div>
    </section>

    <section class="faq">
        <div class="container">
            <h2><span class="section-icon">❓</span> Часто задаваемые вопросы</h2>
            <div class="faq-list">
                <div class="faq-item">
                    <button class="faq-question">Как быстро вы реагируете на проблемы? <i class="fas fa-chevron-down"></i></button>
                    <div class="faq-answer"><p>Среднее время реакции на критичные проблемы - 15 минут.</p></div>
                </div>
                <div class="faq-item">
                    <button class="faq-question">Можно ли изменить тариф в процессе работы? <i class="fas fa-chevron-down"></i></button>
                    <div class="faq-answer"><p>Да, вы можете изменить тариф в любое время.</p></div>
                </div>
                <div class="faq-item">
                    <button class="faq-question">Предоставляете ли вы отчеты? <i class="fas fa-chevron-down"></i></button>
                    <div class="faq-answer"><p>Да, мы предоставляем ежемесячные отчеты по всем тарифам.</p></div>
                </div>
            </div>
        </div>
    </section>

    <section id="contact-form" class="contact-section">
        <div class="container">
            <h2><span class="section-icon">📞</span> Свяжитесь с нами</h2>

            <?php if ($message): ?>
                <div class="form-message success" style="display:block; margin-bottom:1rem;"><?= htmlspecialchars($message) ?></div>
            <?php endif; ?>
            <div id="formMessage" style="margin-bottom: 1rem;"></div>

            <div class="contact-wrapper">
                <div class="contact-info">
                    <h3>Контактные данные</h3>
                    <div class="contact-item"><div class="contact-icon"><i class="fas fa-map-marker-alt"></i></div><div class="contact-details"><h4>Адрес офиса</h4><p>г. Краснодар, ул. Красная, 100</p></div></div>
                    <div class="contact-item"><div class="contact-icon"><i class="fas fa-phone"></i></div><div class="contact-details"><h4>Телефон</h4><p>+7 (861) 123-45-67</p></div></div>
                    <div class="contact-item"><div class="contact-icon"><i class="fas fa-envelope"></i></div><div class="contact-details"><h4>Email</h4><p>info@itservice-krd.ru</p></div></div>
                    <div class="contact-item"><div class="contact-icon"><i class="fas fa-clock"></i></div><div class="contact-details"><h4>Режим работы</h4><p>Пн-Пт: 9:00 - 18:00</p><p>Техподдержка: 24/7</p></div></div>
                    <div class="social-links">
                        <a href="#" class="social-link"><i class="fab fa-vk"></i></a>
                        <a href="#" class="social-link"><i class="fab fa-telegram"></i></a>
                        <a href="#" class="social-link"><i class="fab fa-whatsapp"></i></a>
                    </div>
                </div>

                <form id="contactForm" class="contact-form" action="/8/index.php?url=/api/application" method="POST">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token) ?>">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="full_name">ФИО *</label>
                            <input type="text" id="full_name" name="full_name" value="<?= htmlspecialchars($old['full_name'] ?? '') ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="phone">Телефон *</label>
                            <input type="tel" id="phone" name="phone" value="<?= htmlspecialchars($old['phone'] ?? '') ?>" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="email">Email *</label>
                        <input type="email" id="email" name="email" value="<?= htmlspecialchars($old['email'] ?? '') ?>" required>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="birth_date">Дата рождения *</label>
                            <input type="date" id="birth_date" name="birth_date" value="<?= htmlspecialchars($old['birth_date'] ?? '') ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Пол *</label>
                            <div style="display: flex; gap: 15px; margin-top: 8px;">
                                <label><input type="radio" name="gender" value="male" <?= ($old['gender'] ?? '') == 'male' ? 'checked' : '' ?>> Мужской</label>
                                <label><input type="radio" name="gender" value="female" <?= ($old['gender'] ?? '') == 'female' ? 'checked' : '' ?>> Женский</label>
                                <label><input type="radio" name="gender" value="other" <?= ($old['gender'] ?? '') == 'other' ? 'checked' : '' ?>> Другой</label>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="languages">Любимые языки программирования *</label>
                        <select id="languages" name="languages[]" multiple size="6" required>
                            <?php foreach ($languages as $lang): ?>
                                <option value="<?= $lang['id'] ?>" <?= (isset($old['languages']) && is_array($old['languages']) && in_array($lang['id'], $old['languages'])) ? 'selected' : '' ?>><?= htmlspecialchars($lang['language_name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="biography">Биография</label>
                        <textarea id="biography" name="biography" rows="4"><?= htmlspecialchars($old['biography'] ?? '') ?></textarea>
                    </div>
                    <div class="form-group">
                        <label><input type="checkbox" name="agreed_to_contract" value="1" required> Я ознакомлен(а) с условиями контракта</label>
                    </div>
                    <button type="submit" class="btn submit-btn">Отправить заявку</button>
                </form>
            </div>
        </div>
    </section>

    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-logo"><a href="#" class="logo">IT<span>Service</span></a><p>Комплексное IT-обслуживание в Краснодаре</p></div>
                <div class="footer-info">
                    <p>ООО "ИТ-Сервис"</p>
                    <p><i class="fas fa-map-marker-alt"></i> г. Краснодар, ул. Красная, 100</p>
                    <p><i class="fas fa-phone"></i> +7 (861) 123-45-67</p>
                </div>
                <div class="footer-links">
                    <h4>Быстрые ссылки</h4>
                    <a href="#support">Поддержка</a>
                    <a href="#tariffs">Тарифы</a>
                    <a href="#contact-form">Контакты</a>
                </div>
            </div>
            <div class="footer-bottom"><p>&copy; 2023 IT-Service. Все права защищены.</p></div>
        </div>
    </footer>

    <script src="/8/assets/js/app.js"></script>
</body>
</html>