<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
<style>
.uk-section, .uk-article, p, ul, li { 
    color: var(--text-main) !important; 
}
/* Кастомные стили для секции технологий Tokyo Night */
.tech-card {
    transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1) !important;
    position: relative;
    overflow: hidden;
}

/* Эффект при наведении на карточку технологии */
.tech-card:hover {
    transform: translateY(-5px);
    border-color: var(--accent-blue) !important;
    box-shadow: 0 10px 30px rgba(122, 162, 247, 0.15) !important;
}

/* Делаем иконки UIkit ярче */
.uk-icon [stroke] {
    stroke-width: 1.5;
}
.uk-button-primary:hover{
    color: #565f89 !important;
}
/* Эффект свечения для интерактивного виджета */
.terminal-widget {
    box-shadow: 0 15px 40px rgba(122, 162, 247, 0.15) !important;
    border-radius: 12px !important;
    transition: border-color 0.3s ease;
}
.terminal-widget:hover {
    border-color: var(--accent-cyan) !important;
    box-shadow: 0 15px 40px rgba(125, 207, 255, 0.25) !important;
}

/* Стилизация вкладок внутри терминала */
.uk-tab > * > a {
    color: var(--text-muted) !important;
    border-bottom-color: transparent !important;
    font-weight: 600;
}
.uk-tab > .uk-active > a {
    color: var(--accent-cyan) !important;
    border-bottom-color: var(--accent-cyan) !important;
}
/* Стилизация мобильного Off-canvas меню */
#mobile-menu-offcanvas .uk-nav-default > li > a {
    color: var(--text-main) !important;
    font-size: 1.1rem;
    padding: 10px 0;
    transition: color 0.2s ease;
}
#mobile-menu-offcanvas .uk-nav-default > li:hover > a,
#mobile-menu-offcanvas .uk-nav-default > li.uk-active > a {
    color: var(--accent-cyan) !important;
}
#mobile-menu-offcanvas .uk-offcanvas-close {
    color: var(--text-main);
}
#mobile-menu-offcanvas .uk-offcanvas-close:hover {
    color: var(--accent-magenta);
}

/* Кастомный тюнинг контактной панели */
.contact-panel {
    box-shadow: 0 20px 50px rgba(0, 0, 0, 0.3) !important;
    border-radius: 12px !important;
}

.form-neon-label {
    color: var(--text-bright) !important;
    font-weight: 500;
    letter-spacing: 0.5px;
}

/* Эффект для полей ввода */
.neon-input {
    background-color: #16161e !important;
    border: 1px solid #24283b !important;
    color: var(--text-bright) !important;
    transition: all 0.3s ease !important;
}

.neon-input:focus {
    border-color: var(--accent-magenta) !important;
    box-shadow: 0 0 15px rgba(187, 154, 247, 0.25) !important;
    background-color: #1a1b26 !important;
}

/* Кастомный чекбокс */
.neon-checkbox {
    background-color: #16161e !important;
    border: 1px solid #24283b !important;
}
.neon-checkbox:checked {
    background-color: var(--accent-magenta) !important;
    border-color: var(--accent-magenta) !important;
}

/* Кнопка отправки */
.submit-neon-btn {
    box-shadow: 0 4px 15px rgba(122, 162, 247, 0.2) !important;
    transition: all 0.3s ease !important;
}
.submit-neon-btn:hover {
    box-shadow: 0 6px 20px rgba(125, 207, 255, 0.4) !important;
    transform: translateY(-2px);
}
/* Фикс для кнопок внутри Contact Form 7 */
.wpcf7-form .submit-neon-btn {
    display: inline-flex !important;
    align-items: center;
    justify-content: center;
    width: auto !important; /* Отменяет растягивание */
    min-width: 200px;
}

/* Базовые настройки для карточек постов */
.blog-neon-card {
    border: 1px solid #24283b !important;
    border-radius: 8px !important;
    transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1) !important;
}

/* Фиксированная высота картинок, чтобы сетка не плясала */
.blog-card-img {
    height: 180px !important;
    object-fit: cover !important;
}

/* Мягкое пурпурное/фиолетовое свечение при наведении */
.blog-neon-card:hover {
    transform: translateY(-4px);
    border-color: var(--accent-magenta) !important;
    box-shadow: 0 10px 25px rgba(187, 154, 247, 0.15) !important;
}

/* Стилизация заголовка в карточке */
.neon-card-title-link {
    color: var(--text-bright) !important;
    transition: color 0.2s ease !important;
}
.blog-neon-card:hover .neon-card-title-link {
    color: var(--accent-cyan) !important;
}

/* Тюнинг ярлыка категории */
.neon-category-label {
    background: rgba(122, 162, 247, 0.15) !important;
    color: var(--accent-blue) !important;
    border: 1px solid rgba(122, 162, 247, 0.4) !important;
    text-transform: uppercase;
    font-size: 0.65rem;
    font-weight: 700;
    letter-spacing: 1px;
    border-radius: 4px;
    padding: 2px 8px;
}

/* Стрелочка "Read_More" */
.neon-readmore-btn {
    color: var(--text-muted) !important;
    text-transform: none !important;
    font-size: 0.85rem;
    transition: color 0.2s ease !important;
}
.neon-readmore-btn:hover, 
.blog-neon-card:hover .neon-readmore-btn {
    color: var(--accent-magenta) !important;
    text-decoration: none !important;
}
/* Обновленный тюнинг ярлыка категории */
.neon-category-label {
    background: rgba(122, 162, 247, 0.12) !important;
    color: var(--accent-blue) !important;
    border: 1px solid rgba(122, 162, 247, 0.3) !important;
    
    /* ИСПРАВЛЕНО: Увеличиваем паддинги, чтобы тексту не было тесно */
    padding: 4px 10px !important; 
    
    /* ИСПРАВЛЕНО: Делаем текст нормальным (не капсом) для изящного вида */
    text-transform: none !important; 
    
    font-size: 0.75rem;
    font-weight: 600;
    letter-spacing: 0.5px;
    border-radius: 4px;
    display: inline-block;
}
/* Футуристичные неоновые теги в подвале */
.footer-tag-cloud .footer-tag-item {
    background: #1f2335 !important;            /* Плотный графитовый фон карточки */
    border: 1px solid #24283b !important;       /* Спокойная граница */
    color: var(--accent-blue) !important;       /* Фирменный неоновый синий цвет текста */
    
    font-family: 'Courier New', Courier, monospace !important; /* Консольный шрифт */
    font-size: 0.85rem !important;
    font-weight: 600 !important;
    
    padding: 9px 19px !important;               /* Добавляем воздуху внутри плашки */
    border-radius: 4px !important;              /* Делаем их аккуратными прямоугольниками */
    
    text-transform: none !important;            /* Отменяем капс */
    display: inline-block !important;
    min-width: 0 !important;
    height: auto !important;
   
    
    transition: all 0.25s ease-in-out !important;
}
a.uk-badge.uk-margin-small-right.uk-margin-small-bottom.footer-tag-item
Specificity: (0,4,1)
 {
    color: #7aa2f7 !important;
}

/* Эффект яркого неонового разгорания при наведении */
.footer-tag-cloud .footer-tag-item:hover {
    border-color: var(--accent-cyan) !important;                  /* Бирюзовая граница */
    color: var(--accent-cyan) !important;                         /* Бирюзовый текст */
    background: rgba(125, 207, 255, 0.08) !important;             /* Легкая внутренняя подсветка */
    box-shadow: 0 0 12px rgba(125, 207, 255, 0.2) !important;     /* Неоновое свечение наружу */
    transform: translateY(-2px);                                  /* Легкий подъем */
}

/* Показываем только наши кастомные параграфы/метки, если они внутри формы */
.wpcf7-form .form-neon-label {
    display: block !important;
}
/* Стилизация табов фильтрации портфолио */
.uk-subnav-pill > * > a {
    color: var(--text-main) !important;
    background: #1f2335 !important;
    border: 1px solid #24283b !important;
    transition: all 0.2s ease;
}
.uk-subnav-pill > * > a:hover {
    color: var(--accent-cyan) !important;
    border-color: var(--accent-cyan) !important;
}
.uk-subnav-pill > .uk-active > a {
    background-color: var(--accent-blue) !important;
    color: #15161e !important; /* Контрастный темный текст на синей активной кнопке */
    border-color: var(--accent-blue) !important;
    font-weight: 600;
}
/* Линейное бесконечное скольжение для бегущей строки */
.uk-slider-items {
    will-change: transform;
}
/* Неоновая кнопка наверх */
.neon-totop-btn {
    background: rgba(31, 35, 53, 0.8) !important;
    border: 1px solid var(--accent-magenta) !important;
    color: var(--accent-magenta) !important;
    box-shadow: 0 4px 15px rgba(187, 154, 247, 0.2) !important;
    backdrop-filter: blur(5px);
    transition: all 0.3s ease !important;
}
.neon-totop-btn:hover {
    background: var(--accent-magenta) !important;
    color: #15161e !important;
    box-shadow: 0 4px 20px rgba(187, 154, 247, 0.5) !important;
    transform: translateY(-3px);
}

/* Перекраска стандартного прогресс-бара */
.progress-cyan::-webkit-progress-value { background-color: var(--accent-cyan); }
.progress-cyan::-moz-progress-bar { background-color: var(--accent-cyan); }

</style>
</head>
<body <?php body_class(); ?>>

<div uk-sticky="sel-target: .uk-navbar-container; cls-active: uk-navbar-sticky;">
    <nav class="uk-navbar-container">
        <div class="uk-container">
            
            <!-- ОСНОВНАЯ ПАНЕЛЬ НАВИГАЦИИ -->
            <div id="main-navbar" uk-navbar>
                
                <!-- Логотип -->
                <div class="uk-navbar-left">
                    <a class="uk-navbar-item uk-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>">
                        <?php bloginfo( 'name' ); ?>
                    </a>
                </div>

                <!-- Правая часть (Десктопная: скрывается на мобильных @m) -->
                <div class="uk-navbar-right uk-visible@m">
                    <?php
                    if ( has_nav_menu( 'primary' ) ) {
                        wp_nav_menu( array(
                            'theme_location' => 'primary',
                            'container'      => false,
                            'menu_class'     => 'uk-navbar-nav',
                            'fallback_cb'    => false,
                            'walker'         => new UIkit_Navbar_Walker()
                        ) );
                    }
                    ?>

                    <!-- Кнопка поиска для десктопа -->
                    <a class="uk-navbar-toggle" href="#navbar-search-container" uk-search-icon uk-toggle="animation: uk-animation-fade"></a>
                </div>

                <!-- Правая часть (Мобильная: видна только на экранах меньше @m) -->
                <div class="uk-navbar-right uk-hidden@m">
                    <!-- Мобильная лупа поиска -->
                    <a class="uk-navbar-toggle" href="#navbar-search-container" uk-search-icon uk-toggle="animation: uk-animation-fade"></a>
                    
                    <!-- ВОЗВРАЩЕНА: Кнопка-гамбургер для вызова мобильного меню -->
                    <a class="uk-navbar-toggle" uk-navbar-toggle-icon href="#mobile-menu-offcanvas" uk-toggle></a>
                </div>

            </div>

            <!-- ПЕРЕКРЫВАЮЩАЯ ПАНЕЛЬ ПОИСКА -->
            <div id="navbar-search-container" class="uk-navbar-container uk-navbar-transparent" uk-navbar hidden>
                <div class="uk-navbar-item uk-width-1-1">
                    <form role="search" method="get" class="uk-width-1-1 uk-flex uk-flex-middle" action="<?php echo esc_url( home_url( '/' ) ); ?>">
                        <span uk-icon="icon: search" class="uk-margin-small-right uk-text-muted"></span>
                        <input class="uk-input uk-form-blank uk-width-expand uk-margin-remove" 
                               type="search" 
                               placeholder="Введите ваш запрос и нажмите Enter..." 
                               name="s" 
                               style="height: 80px; font-size: 1.3rem; border: none !important; box-shadow: none !important; outline: none !important; background: transparent !important;"
                               autofocus>
                        <a class="uk-navbar-toggle uk-padding-remove-right" href="#navbar-search-container" uk-close uk-toggle="animation: uk-animation-fade"></a>
                    </form>
                </div>
            </div>

        </div>
    </nav>
</div>

<!-- ВОЗВРАЩЕНО: МОБИЛЬНОЕ ВЫЕЗЖАЮЩЕЕ МЕНЮ (OFF-CANVAS) -->
<!-- Оно должно находиться вне контейнеров шапки, сразу после закрытия sticky-панели -->
<div id="mobile-menu-offcanvas" uk-offcanvas="overlay: true; flip: true;">
    <div class="uk-offcanvas-bar" style="background: var(--bg-dark); border-left: 1px solid #24283b;">

        <!-- Кнопка закрытия внутри панели -->
        <button class="uk-offcanvas-close" type="button" uk-close></button>

        <!-- Логотип в мобильной панели -->
        <div class="uk-margin-medium-bottom uk-text-center">
            <a class="uk-logo uk-text-bold" href="<?php echo esc_url( home_url( '/' ) ); ?>" style="font-size: 1.5rem;">
                <?php bloginfo( 'name' ); ?>
            </a>
        </div>

        <!-- Вывод меню WordPress в вертикальном стиле UIkit -->
        <?php
        if ( has_nav_menu( 'primary' ) ) {
            wp_nav_menu( array(
                'theme_location' => 'primary',
                'container'      => false,
                'menu_class'     => 'uk-nav uk-nav-default uk-nav-center uk-margin-medium-top',
                'fallback_cb'    => false,
            ) );
        }
        ?>

    </div>
</div>

