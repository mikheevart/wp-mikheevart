<?php
/*
Template Name: Контакты (Терминал)
*/
get_header(); ?>

<!-- 1. HERO-БЛОК С ТЕРМИНАЛОМ И БЕГУЩЕЙ СТРОКОЙ -->
<div class="uk-section uk-section-large uk-background-cover uk-panel uk-flex uk-flex-middle" style="background-color: #16161e; border-bottom: 1px solid #24283b;">
    <div class="uk-container uk-width-1-1">
        
        <div class="uk-width-2-3@m uk-align-center">
            <!-- Виджет терминала -->
            <div class="uk-card uk-card-default uk-card-body terminal-widget" style="background: rgba(22, 22, 30, 0.9) !important; border: 1px solid var(--accent-magenta);">
                
                <!-- Шапка окна -->
                <div class="uk-flex uk-flex-between uk-flex-middle uk-margin-bottom" style="border-bottom: 1px solid #24283b; padding-bottom: 12px;">
                    <div class="uk-flex uk-grid-small" uk-grid>
                        <div><span class="uk-badge" style="background: #f7768e; width: 10px; height: 10px; min-width: 0; padding: 0;"></span></div>
                        <div><span class="uk-badge" style="background: #e0af68; width: 10px; height: 10px; min-width: 0; padding: 0;"></span></div>
                        <div><span class="uk-badge" style="background: #9ece6a; width: 10px; height: 10px; min-width: 0; padding: 0;"></span></div>
                    </div>
                    <div class="uk-text-meta font-mono" style="color: var(--accent-cyan);">init_connection.sh</div>
                </div>

                <!-- Контент терминала -->
                <div class="font-mono uk-padding-small">
                    <p class="uk-margin-remove" style="color: var(--text-muted);">&gt; npm run start:collaboration</p>
                    <p class="uk-margin-small-top" style="color: #9ece6a;">✔ Connection established successfully.</p>
                    
                    <!-- ИНТЕРАКТИВНАЯ БЕГУЩАЯ СТРОКА (UIkit Slider/Marquee эффект) -->
                    <div class="uk-margin-medium-top uk-margin-medium-bottom uk-overflow-hidden" uk-slider="autoplay: true; autoplay-interval: 0; velocity: 0.05; infinite: true; pause-on-hover: false;">
                        <ul class="uk-slider-items uk-grid-large uk-grid" style="transition-timing-function: linear !important;">
                            <li class="uk-width-auto">
                                <span class="uk-text-bold uk-text-uppercase" style="color: var(--accent-blue); font-size: 1.5rem; letter-spacing: 1px;">
                                    // Готовы запустить ваш проект? _
                                </span>
                            </li>
                            <li class="uk-width-auto">
                                <span class="uk-text-bold uk-text-uppercase" style="color: var(--accent-magenta); font-size: 1.5rem; letter-spacing: 1px;">
                                    // Давайте напишем чистый код вместе! _
                                </span>
                            </li>
                            <li class="uk-width-auto">
                                <span class="uk-text-bold uk-text-uppercase" style="color: var(--accent-cyan); font-size: 1.5rem; letter-spacing: 1px;">
                                    // Время превратить идеи в цифровой продукт _
                                </span>
                            </li>
                        </ul>
                    </div>

                    <p class="uk-text-lead uk-margin-remove-bottom" style="color: var(--text-bright);">
                        У вас есть масштабная цель? Я предоставлю передовой технологический стек. Напишите мне прямо сейчас.
                    </p>
                </div>

            </div>
        </div>

    </div>
</div>

<!-- 2. СЕКЦИЯ КОНТАКТОВ И ФОРМЫ СВЯЗИ -->
<div class="uk-section uk-section-large">
    <div class="uk-container">
        
        <div class="uk-grid-large" uk-grid>
            
            <!-- Левая колонка: Текстовые контакты -->
            <div class="uk-width-1-3@m">
                <h3 class="uk-heading-bullet uk-text-bold" style="border-left-color: var(--accent-cyan) !important;">
                    Навигация связи
                </h3>
                <p class="uk-text-muted">Используйте любой удобный протокол для прямого общения со мной.</p>
                
                <ul class="uk-list uk-list-large uk-margin-medium-top font-mono" style="font-size: 0.95rem;">
                    <li>
                        <span uk-icon="icon: mail" class="uk-margin-small-right" style="color: var(--accent-blue);"></span>
                        <span class="uk-text-muted">Email:</span> <a href="mailto:mikheevartist@yandex.ru">mikheevartist@yandex.ru</a>
                    </li>
                    <li>
                        <span uk-icon="icon: receiver" class="uk-margin-small-right" style="color: var(--accent-cyan);"></span>
                        <span class="uk-text-muted">Телефон:</span> <a href="tel:+79639475034">+7 (963) 947-50-34</a>
                    </li>
                    <li>
                        <span uk-icon="icon: location" class="uk-margin-small-right" style="color: var(--accent-magenta);"></span>
                        <span class="uk-text-muted">Location:</span> <span class="uk-text-bright">Россия / Новосибирск</span>
                    </li>
                </ul>
            </div>

            <!-- Правая колонка: Наша рабочая форма Contact Form 7 -->
            <div class="uk-width-2-3@m">
                <!-- Сюда вставляем тот же самый системный вызов вашей формы -->
                <?php echo do_shortcode('[contact-form-7 id="f36d977" title="Неоновая форма"]'); ?>
            </div>

        </div>

    </div>
</div>

<?php get_footer(); ?>
