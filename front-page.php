<?php get_header(); ?>

<!-- ГЛАВНЫЙ HERO-БЛОК НА САЙТЕ (Вне любых контейнеров!) -->
<div class="uk-section uk-section-xlarge uk-background-cover uk-panel uk-flex uk-flex-middle" 
     style="background-image: url(<?php echo get_template_directory_uri(); ?>/assets/images/hero.png); background-color: #222;" 
     uk-height-viewport="offset-top: true" 
     uk-parallax="bgy: -120">
    
    <!-- Тёмная подложка -->
    <!-- Тёмная подложка -->
<div class="uk-position-cover" style="background: rgba(22, 22, 30, 0.75);"></div>


    <!-- Контейнер должен быть ТОЛЬКО ЗДЕСЬ, внутри баннера, чтобы центрировать текст -->
    <div class="uk-container uk-width-1-1 uk-position-relative uk-light">
        
            <!-- Сетка разделяет Hero на текст (слева) и интерактивный элемент (справа) -->
        <div class="uk-grid-large uk-child-width-1-2@m uk-flex-middle" uk-grid>
            
            <!-- ЛЕВАЯ КОЛОНКА: ТЕКСТ И КНОПКИ -->
            <div>
                <!-- Главный заголовок -->
                <h1 class="uk-heading-medium uk-margin-small-top uk-margin-remove-bottom uk-text-bold">
                    <?php bloginfo('name'); ?>
                </h1>
                
                <!-- Подзаголовок -->
                <p class="uk-text-large uk-margin-small-top uk-margin-medium-bottom" style="color: var(--accent-cyan); font-weight: 500;">
                    Разработка футуристичных интерфейсов и тем на WordPress
                </p>

                <p class="uk-text-lead uk-margin-medium-bottom uk-text-muted" style="color: var(--text-main) !important; line-height: 1.6;">
                    Создаем сверхбыстрые, адаптивные и безопасные веб-приложения, используя связку из прогрессивного ядра WordPress и легковесного модульного фреймворка UIkit 3. Погрузитесь в мир чистого кода и неонового дизайна.
                </p>
                
                <!-- Кнопки действия -->
                <div class="uk-grid-small" uk-grid>
                    <div>
                        <a class="uk-button uk-button-primary uk-button-large" href="<?php echo esc_url(site_url('/blog')); ?>">
                            Читать наш блог
                        </a>
                    </div>
                    <div>
                        <a class="uk-button uk-button-default uk-button-large" href="<?php echo esc_url(site_url('/contacts')); ?>">
                            Связаться
                        </a>
                    </div>
                </div>
            </div>

            <!-- ПРАВАЯ КОЛОНКА: ИНТЕРАКТИВНЫЙ НЕОНОВЫЙ ВИДЖЕТ CORE STATUS -->
            <div>
                <div class="uk-card uk-card-default uk-card-body terminal-widget" style="background: rgba(22, 22, 30, 0.85) !important; backdrop-filter: blur(10px); border: 1px solid var(--accent-blue);">
                    
                    <!-- Шапка терминала -->
                    <div class="uk-flex uk-flex-between uk-flex-middle uk-margin-bottom" style="border-bottom: 1px solid #24283b; padding-bottom: 12px;">
                        <div class="uk-flex uk-grid-small" uk-grid>
                            <div><span class="uk-badge" style="background: #f7768e; width: 12px; height: 12px; min-width: 0; padding: 0;"></span></div>
                            <div><span class="uk-badge" style="background: #e0af68; width: 12px; height: 12px; min-width: 0; padding: 0;"></span></div>
                            <div><span class="uk-badge" style="background: #9ece6a; width: 12px; height: 12px; min-width: 0; padding: 0;"></span></div>
                        </div>
                        <div class="uk-text-meta uk-text-lowercase font-mono" style="color: var(--accent-magenta);">core_monitor.sh</div>
                    </div>

                    <!-- ПЕРЕКЛЮЧАТЕЛИ ВКЛАДОК (TABS) -->
                    <ul class="uk-tab uk-flex-center uk-margin-medium-bottom" uk-tab="connect: #component-switcher; animation: uk-animation-fade">
                        <li class="uk-active"><a href="#">Status</a></li>
                        <li><a href="#">Performance</a></li>
                        <li><a href="#">Security</a></li>
                    </ul>

                    <!-- КОНТЕНТ ВКЛАДОК -->
                    <ul id="component-switcher" class="uk-switcher uk-margin">
                        
                        <!-- Вкладка 1: Status -->
                        <li>
                            <div class="uk-grid-small uk-child-width-1-2" uk-grid>
                                <div>
                                    <span class="uk-text-meta">Engine</span>
                                    <p class="uk-margin-remove uk-text-bold" style="color: var(--accent-cyan);">WordPress 6.6</p>
                                </div>
                                <div>
                                    <span class="uk-text-meta">UI Core</span>
                                    <p class="uk-margin-remove uk-text-bold" style="color: var(--accent-blue);">UIkit 3.21</p>
                                </div>
                            </div>
                            <div class="uk-margin-top">
                                <span class="uk-text-meta">Theme Status</span>
                                <div class="uk-flex uk-flex-middle uk-margin-small-top">
                                    <span class="uk-margin-small-right" uk-spinner="ratio: 0.6" style="color: #9ece6a;"></span>
                                    <span style="color: #9ece6a;" class="uk-text-small">Система Tokyo Night активна и оптимизирована</span>
                                </div>
                            </div>
                        </li>
                        
                        <!-- Вкладка 2: Performance -->
                        <li>
                            <span class="uk-text-meta">Скорость загрузки (LCP)</span>
                            <div class="uk-margin-small-top">
                                <progress class="uk-progress progress-cyan" value="98" max="100" style="height: 8px; background: #16161e;"></progress>
                            </div>
                            <div class="uk-grid-small uk-child-width-1-2 uk-margin-top" uk-grid>
                                <div>
                                    <span class="uk-text-meta">PageSpeed</span>
                                    <p class="uk-margin-remove uk-text-success uk-text-bold">99 / 100</p>
                                </div>
                                <div>
                                    <span class="uk-text-meta">TTFB</span>
                                    <p class="uk-margin-remove uk-text-bold" style="color: var(--accent-magenta);">0.12s</p>
                                </div>
                            </div>
                        </li>
                        
                        <!-- Вкладка 3: Security -->
                        <li>
                            <div class="uk-flex uk-flex-middle">
                                <span uk-icon="icon: check; ratio: 1.5" class="uk-text-success uk-margin-small-right"></span>
                                <span class="uk-text-bold">SSL Сертификат активен</span>
                            </div>
                            <div class="uk-margin-top">
                                <span class="uk-text-meta">Защита от XSS / SQL-инъекций</span>
                                <p class="uk-margin-remove uk-text-small">Все входящие GET/POST массивы фильтруются через встроенные хуки санитизации WP.</p>
                            </div>
                        </li>
                    </ul>

                </div>
            </div>

        </div>

    </div>
</div>

<!-- СЕКЦИЯ 1: ОФФЕР И ПРЕИМУЩЕСТВА -->
<div class="uk-section uk-section-large">
    <div class="uk-container">
        <!-- Сетка: Оффер слева, тезисы справа -->
        <div class="uk-grid-large uk-flex-middle" uk-grid>
            
            <!-- Левая колонка: Главный оффер -->
            <div class="uk-width-1-2@m">
                <span class="uk-text-meta uk-text-uppercase" style="letter-spacing: 2px; color: var(--accent-magenta);">Что мы делаем</span>
                <h2 class="uk-heading-small uk-margin-small-top uk-text-bold">Создаем высокотехнологичные решения для вашего бизнеса</h2>
                <p class="uk-text-lead">Мы объединяем передовой дизайн UIkit 3 и безупречную архитектуру WordPress, чтобы ваш сайт работал быстрее конкурентов.</p>
                <a href="#technologies" class="uk-button uk-button-default uk-margin-medium-top" uk-scroll>Узнать технологии</a>
            </div>

            <!-- Правая колонка: Список преимуществ -->
<div class="uk-width-1-2@m">
    <div class="uk-grid-medium uk-child-width-1-1" uk-grid>
        
        <!-- Пункт 1: Скорость (Иконка bolt или bolt-lightning) -->
        <div class="uk-flex uk-flex-top">
            <div class="uk-margin-medium-right">
                <!-- Обернули в div с цветом темы, изменили имя иконки на bolt -->
                <div style="color: var(--accent-cyan);">
                    <span uk-icon="icon: bolt; ratio: 2"></span>
                </div>
            </div>
            <div>
                <h4 class="uk-margin-remove-bottom uk-text-bold">Бескомпромиссная скорость</h4>
                <p class="uk-margin-small-top uk-text-muted">Никакого лишнего кода. Только чистый UIkit 3 и оптимизированные запросы WordPress для мгновенной загрузки.</p>
            </div>
        </div>

        <!-- Пункт 2: Адаптивность (Иконка receiver) -->
        <div class="uk-flex uk-flex-top uk-margin-medium-top">
            <div class="uk-margin-medium-right">
                <!-- Изменили phone на более надежную receiver -->
                <div style="color: var(--accent-magenta);">
                     <span uk-icon="icon: expand; ratio: 2"></span>
                </div>
            </div>
            <div>
                <h4 class="uk-margin-remove-bottom uk-text-bold">Абсолютная адаптивность</h4>
                <p class="uk-margin-small-top uk-text-muted">Сайт идеально отображается на смартфонах, планшетах и 4K-мониторах благодаря продвинутой мобильной сетке.</p>
            </div>
        </div>

    </div>
</div>


                </div>
            </div>

        </div>
    </div>
</div>


<!-- СЕКЦИЯ 2: ИСПОЛЬЗУЕМЫЕ ТЕХНОЛОГИИ (6 элементов) -->
<div id="technologies" class="uk-section uk-section-large" style="border-top: 1px solid #24283b; background: var(--bg-dark);">
    <div class="uk-container">
        
        <!-- Заголовок секции -->
        <div class="uk-text-center uk-margin-large-bottom">
            <span class="uk-text-meta uk-text-uppercase" style="letter-spacing: 2px; color: var(--accent-blue);">Наш стек</span>
            <h2 class="uk-text-bold uk-margin-small-top">Технологии, которые мы используем</h2>
            <p class="uk-text-lead uk-width-1-2@m uk-align-center uk-text-muted">Современный набор инструментов для обеспечения стабильности, реактивности и гибкости вашего проекта.</p>
        </div>

        <!-- Сетка карточек с автоматическим выравниванием по высоте -->
        <div class="uk-grid-match uk-child-width-1-3@m uk-child-width-1-2@s" uk-grid uk-scrollspy="cls: uk-animation-fade; target: .tech-card; delay: 100">
            
            <!-- Карточка 1: WordPress -->
            <div>
                <div class="uk-card uk-card-default uk-card-body tech-card">
                    <div class="uk-flex uk-flex-between uk-flex-middle uk-margin-medium-bottom">
                        <span uk-icon="icon: wordpress; ratio: 2.5" style="color: var(--accent-blue);"></span>
                        <span class="uk-text-meta" style="color: var(--text-muted);">CMS Core</span>
                    </div>
                    <h3 class="uk-card-title uk-text-bold uk-margin-remove">WordPress 6.x</h3>
                    <p class="uk-margin-small-top uk-text-small">Надежное и гибкое ядро управления контентом, обеспечивающее стабильную работу серверной части сайта.</p>
                </div>
            </div>

            <!-- Карточка 2: UIkit 3 -->
            <div>
                <div class="uk-card uk-card-default uk-card-body tech-card">
                    <div class="uk-flex uk-flex-between uk-flex-middle uk-margin-medium-bottom">
                        <span uk-icon="icon: uikit; ratio: 2.5" style="color: var(--accent-cyan);"></span>
                        <span class="uk-text-meta" style="color: var(--text-muted);">Frontend Layout</span>
                    </div>
                    <h3 class="uk-card-title uk-text-bold uk-margin-remove">UIkit 3 Framework</h3>
                    <p class="uk-margin-small-top uk-text-small">Легковесный модульный CSS фреймворк для создания быстрых, отзывчивых и строго структурированных интерфейсов.</p>
                </div>
            </div>
            <!-- Карточка 3: PHP -->
            <div>
                <div class="uk-card uk-card-default uk-card-body tech-card">
                    <div class="uk-flex uk-flex-between uk-flex-middle uk-margin-medium-bottom">
                        <span uk-icon="icon: code; ratio: 2.5" style="color: var(--accent-magenta);"></span>
                        <span class="uk-text-meta" style="color: var(--text-muted);">Backend Language</span>
                    </div>
                    <h3 class="uk-card-title uk-text-bold uk-margin-remove">PHP 8.x Core</h3>
                    <p class="uk-margin-small-top uk-text-small">Современный интерпретатор с высокой скоростью выполнения операций и полной безопасностью серверных сценариев.</p>
                </div>
            </div>

            <!-- Карточка 4: Vue.js -->
            <div>
                <div class="uk-card uk-card-default uk-card-body tech-card">
                                            <div class="uk-flex uk-flex-between uk-flex-middle uk-margin-medium-bottom">
                            <svg width="42" height="42" viewBox="0 0 256 221" style="fill: none;">
                                <path d="M204.8 0H256L128 221.6L0 0h51.2l76.8 133L204.8 0z" fill="#41B883"/>
                                <path d="M204.8 0h-51.2l-25.6 44.3L102.4 0H51.2l76.8 133L204.8 0z" fill="#35495E"/>
                            </svg>
                            <span class="uk-text-meta" style="color: var(--text-muted);">Reactivity</span>
                        </div>
                    <h3 class="uk-card-title uk-text-bold uk-margin-remove">Vue.js 3</h3>
                    <p class="uk-margin-small-top uk-text-small">Прогрессивный JavaScript-фреймворк для интеграции реактивных компонентов и создания динамического UX.</p>
                </div>
            </div>

            <!-- Карточка 5: Tailwind CSS -->
            <div>
                <div class="uk-card uk-card-default uk-card-body tech-card">
                    <div class="uk-flex uk-flex-between uk-flex-middle uk-margin-medium-bottom">
                        <span uk-icon="icon: paint-bucket; ratio: 2.5" style="color: #38bdf8;"></span> <!-- Голубой цвет Tailwind -->
                        <span class="uk-text-meta" style="color: var(--text-muted);">Utility Styling</span>
                    </div>
                    <h3 class="uk-card-title uk-text-bold uk-margin-remove">Tailwind CSS</h3>
                    <p class="uk-margin-small-top uk-text-small">Атомарный CSS-инструментарий для точечной стилизации уникальных компонентов интерфейса без раздувания кодовой базы.</p>
                </div>
            </div>

            <!-- Карточка 6: Базы данных MySQL -->
            <div>
                <div class="uk-card uk-card-default uk-card-body tech-card">
                    <div class="uk-flex uk-flex-between uk-flex-middle uk-margin-medium-bottom">
                        <span uk-icon="icon: server; ratio: 2.5" style="color: var(--accent-blue);"></span>
                        <span class="uk-text-meta" style="color: var(--text-muted);">Database</span>
                    </div>
                    <h3 class="uk-card-title uk-text-bold uk-margin-remove">MySQL / Highload</h3>
                    <p class="uk-margin-small-top uk-text-small">Реляционные базы данных с оптимизированными индексами для мгновенной отдачи сложного контента.</p>
                </div>
            </div>

        </div>

    </div>
</div>

<!-- СЕКЦИЯ: СВЕЖИЕ РАБОТЫ ИЗ ПОРТФОЛИО (На главной) -->
<div class="uk-section uk-section-large" style="border-top: 1px solid #24283b;">
    <div class="uk-container">
        
        <!-- Заголовок секции -->
        <div class="uk-flex uk-flex-between uk-flex-bottom uk-margin-large-bottom uk-flex-wrap">
            <div>
                <span class="uk-text-meta uk-text-uppercase" style="letter-spacing: 2px; color: var(--accent-cyan);">Кейсы</span>
                <h2 class="uk-text-bold uk-margin-small-top uk-margin-remove-bottom">Последние работы</h2>
            </div>
            <div class="uk-margin-small-top">
                <a class="uk-button uk-button-default font-mono" href="<?php echo esc_url(site_url('/cases')); ?>">
                    Все проекты <span uk-icon="arrow-right" class="uk-margin-small-left"></span>
                </a>
            </div>
        </div>

        <!-- Сетка 3-х карточек -->
        <div class="uk-grid-match uk-child-width-1-3@m uk-child-width-1-2@s" uk-grid>
            <?php
            // Вызываем строго 3 записи из кастомного типа portfolio
            $args_home = array(
                'post_type'      => 'portfolio',
                'posts_per_page' => 3
            );
            $home_portfolio_query = new WP_Query( $args_home );

            if ( $home_portfolio_query->have_posts() ) : while ( $home_portfolio_query->have_posts() ) : $home_portfolio_query->the_post(); ?>
                
                <div>
                    <div class="uk-card uk-card-default blog-neon-card uk-flex uk-flex-column uk-justify-between uk-overflow-hidden">
                        <div>
                            <div class="uk-card-media-top">
                                <?php if ( has_post_thumbnail() ) : ?>
                                    <?php the_post_thumbnail('medium', array('class' => 'uk-width-1-1 blog-card-img')); ?>
                                <?php endif; ?>
                            </div>
                            <div class="uk-padding-small">
                                <h3 class="uk-card-title uk-text-bold" style="font-size: 1.2rem;">
                                    <a href="<?php the_permalink(); ?>" class="neon-card-title-link"><?php the_title(); ?></a>
                                </h3>
                                <p class="uk-text-small uk-text-muted uk-margin-remove-bottom">
                                    <?php echo wp_trim_words( get_the_excerpt(), 14, '...' ); ?>
                                </p>
                            </div>
                        </div>
                        <div class="uk-padding-small uk-padding-remove-top" style="border-top: 1px solid rgba(36, 40, 59, 0.4);">
                            <a href="<?php the_permalink(); ?>" class="uk-button uk-button-text font-mono neon-readmore-btn">
                                Explore <span uk-icon="icon: arrow-right; ratio: 0.9"></span>
                            </a>
                        </div>
                    </div>
                </div>

            <?php endwhile; else : ?>
                <p class="uk-text-muted">Проекты не найдены.</p>
            <?php endif; wp_reset_postdata(); ?>
        </div>

    </div>
</div>

<!-- Дополнительная секция для контента (Она уже имеет свой собственный uk-container) -->
<div class="uk-section">
    <div class="uk-container uk-container-small uk-text-center">
        <?php while ( have_posts() ) : the_post(); ?>
            <div class="uk-text-lead">
                <?php the_content(); ?>
            </div>
        <?php endwhile; ?>
    </div>
</div>

<!-- СЕКЦИЯ 3: ФУТУРИСТИЧНАЯ ФОРМА ОБРАТНОЙ СВЯЗИ -->
<div id="contacts" class="uk-section uk-section-large" style="border-top: 1px solid #24283b;">
    <div class="uk-container uk-container-small">
        
        <!-- Заголовок секции -->
        <div class="uk-text-center uk-margin-large-bottom">
            <span class="uk-text-meta uk-text-uppercase" style="letter-spacing: 2px; color: var(--accent-magenta);">Связаться с нами</span>
            <h2 class="uk-text-bold uk-margin-small-top">Начать цифровой проект</h2>
            <p class="uk-text-lead uk-text-muted">Оставьте ваши контакты, и мы развернем высокотехнологичное решение под ваши бизнес-задачи.</p>
        </div>

        <!-- Контейнер формы в стиле терминала -->
        <div class="uk-card uk-card-default uk-card-body contact-panel" style="background: rgba(22, 22, 30, 0.6) !important; backdrop-filter: blur(12px); border: 1px solid #24283b;">
            
            <!-- Шапка формы -->
            <div class="uk-flex uk-flex-between uk-flex-middle uk-margin-medium-bottom" style="border-bottom: 1px solid #24283b; padding-bottom: 15px;">
                <div class="uk-flex uk-grid-small" uk-grid>
                    <div><span class="uk-badge" style="background: #f7768e; width: 10px; height: 10px; min-width: 0; padding: 0;"></span></div>
                    <div><span class="uk-badge" style="background: #e0af68; width: 10px; height: 10px; min-width: 0; padding: 0;"></span></div>
                    <div><span class="uk-badge" style="background: #9ece6a; width: 10px; height: 10px; min-width: 0; padding: 0;"></span></div>
                </div>
                <div class="uk-text-meta font-mono" style="color: var(--accent-cyan);">send_request.sh</div>
            </div>

            <!-- Сама форма -->
            <!-- Вместо старого тега <form> вставляем системный вызов шорткода WordPress -->
<?php echo do_shortcode('[contact-form-7 id="f36d977" title="Неоновая форма"]'); ?>


        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('neo-contact-form');
    
    if (form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault(); // Предотвращаем перезагрузку
            
            // Вызываем футуристичное уведомление UIkit
            UIkit.notification({
                message: "<span uk-icon='icon: check'></span> Status: 200 OK. Сообщение успешно отправлено в ядро ядра!",
                status: 'primary',
                pos: 'bottom-right',
                timeout: 5000
            });
            
            form.reset(); // Очищаем форму
        });
    }
});
</script>

<?php get_footer(); ?>
