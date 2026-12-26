<?php
function uikit_theme_scripts() {
    // Подключение UIkit CSS
    wp_enqueue_style( 'uikit-css', get_template_directory_uri() . '/assets/css/uikit.min.css', array(), '3.x' );
    
    // ИСПРАВЛЕНО: Добавляем time() вместо '1.0', чтобы сбрасывать кэш при каждом обновлении страницы
    wp_enqueue_style( 'main-style', get_stylesheet_uri(), array('uikit-css'), time() );

    // Подключение UIkit JS
    wp_enqueue_script( 'uikit-js', get_template_directory_uri() . '/assets/js/uikit.min.js', array(), '3.x', true );
    wp_enqueue_script( 'uikit-icons-js', get_template_directory_uri() . '/assets/js/uikit-icons.min.js', array('uikit-js'), '3.x', true );
        // Подключение Prism.js для подсветки кода
    wp_enqueue_style( 'prism-css', 'https://cdnjs.cloudflare.com/ajax/libs/prism/9000.0.1/plugins/wpd/prism-wpd.min.css', array(), '1.29.0' );
    wp_enqueue_script( 'prism-js', 'https://cdnjs.cloudflare.com/ajax/libs/prism/9000.0.1/prism.min.js', array(), '1.29.0', true );
    // Автоподгрузка языков (HTML, JS, PHP, CSS)
    //wp_enqueue_script( 'prism-autoloader', 'https://cloudflare.com', array('prism-js'), '1.29.0', true );
}
add_action( 'wp_enqueue_scripts', 'uikit_theme_scripts' );


// Поддержка стандартных функций WordPress
function uikit_theme_setup() {
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    register_nav_menus( array(
        'primary' => 'Основное меню',
    ) );
    // Включает поддержку древовидных комментариев
if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
    wp_enqueue_script( 'comment-reply' );
}

}
add_action( 'after_setup_theme', 'uikit_theme_setup' );

//Оформление комментариев
/**
 * Стилизация формы комментариев WordPress под UIkit 3
 */
function uikit_custom_comment_form($defaults) {
    // Получаем данные текущего посетителя (если он заполнял поля ранее)
    $commenter = wp_get_current_commenter();
    $req       = get_option('require_name_email');
    $aria_req  = ($req ? " aria-required='true'" : '');
    $required_indicator = $req ? ' <span class="uk-text-danger">*</span>' : '';

    // Перезаписываем стандартные поля (Имя, Email, Сайт)
    $defaults['fields'] = array(
        'author' => '<div class="uk-margin-small-bottom">' .
                    '<label class="uk-form-label" for="author">' . __('Имя', 'my-uikit-theme') . $required_indicator . '</label>' .
                    '<div class="uk-form-controls">' .
                    '<input id="author" name="author" type="text" value="' . esc_attr($commenter['comment_author']) . '" size="30" class="uk-input" ' . $aria_req . ' autocomplete="name">' .
                    '</div></div>',

        'email'  => '<div class="uk-margin-small-bottom">' .
                    '<label class="uk-form-label" for="email">' . __('Email', 'my-uikit-theme') . $required_indicator . '</label>' .
                    '<div class="uk-form-controls">' .
                    '<input id="email" name="email" type="email" value="' . esc_attr($commenter['comment_author_email']) . '" size="30" class="uk-input" ' . $aria_req . ' autocomplete="email">' .
                    '</div></div>',

        'url'    => '<div class="uk-margin-medium-bottom">' .
                    '<label class="uk-form-label" for="url">' . __('Сайт', 'my-uikit-theme') . '</label>' .
                    '<div class="uk-form-controls">' .
                    '<input id="url" name="url" type="url" value="' . esc_attr($commenter['comment_author_url']) . '" size="30" class="uk-input" autocomplete="url">' .
                    '</div></div>',
    );

    // Перезаписываем главное поле ввода сообщения
    $defaults['comment_field'] = '<div class="uk-margin-small-bottom">' .
                                 '<label class="uk-form-label" for="comment">' . _x('Комментарий', 'noun', 'my-uikit-theme') . ' <span class="uk-text-danger">*</span></label>' .
                                 '<div class="uk-form-controls">' .
                                 '<textarea id="comment" name="comment" cols="45" rows="5" class="uk-textarea" aria-required="true" required></textarea>' .
                                 '</div></div>';

    // Стилизуем блок с кнопкой отправки и контейнер формы
    $defaults['class_form']          = 'uk-form-stacked uk-margin-medium-top';
    $defaults['submit_button']      = '<button name="%1$s" type="submit" id="%2$s" class="uk-button uk-button-primary">%4$s</button>';
    $defaults['comment_notes_before'] = '<p class="uk-text-meta uk-margin-small-bottom">' . __('Ваш email адрес не будет опубликован. Обязательные поля помечены *', 'my-uikit-theme') . '</p>';

    return $defaults;
}
add_filter('comment_form_defaults', 'uikit_custom_comment_form');

/**
 * Стилизация чекбокса "Сохранить мои данные в браузере" (если включен в настройках)
 */
function uikit_custom_comment_cookie_field($fields) {
    if (isset($fields['cookies'])) {
        $commenter = wp_get_current_commenter();
        $cookies_checked = !empty($commenter['comment_author_email']) ? ' checked="checked"' : '';
        
        $fields['cookies'] = '<div class="uk-margin-small-bottom">' .
                             '<label class="uk-text-meta">' .
                             '<input id="wp-comment-cookies-consent" name="wp-comment-cookies-consent" type="checkbox" class="uk-checkbox uk-margin-small-right" value="yes"' . $cookies_checked . '> ' .
                             __('Сохранить моё имя, email и адрес сайта в этом браузере для последующих моих комментариев.', 'my-uikit-theme') .
                             '</label>' .
                             '</div>';
    }
    return $fields;
}
add_filter('comment_form_default_fields', 'uikit_custom_comment_cookie_field');
// Оформление меню
/**
 * Кастомный Walker для интеграции меню WordPress с UIkit 3 Dropdown
 */
class UIkit_Navbar_Walker extends Walker_Nav_Menu {
    // Начало вывода уровня (дочерние элементы)
    function start_lvl( &$output, $depth = 0, $args = null ) {
        $indent = str_repeat("\t", $depth);
        // Для первого уровня вложенности добавляем контейнер выпадающего списка UIkit
        if ($depth === 0) {
            $output .= "\n$indent<div class=\"uk-navbar-dropdown\">\n$indent<ul class=\"uk-nav uk-navbar-dropdown-nav\">\n";
        } else {
            $output .= "\n$indent<ul class=\"uk-nav-sub\">\n";
        }
    }

    // Конец вывода уровня
    function end_lvl( &$output, $depth = 0, $args = null ) {
        $indent = str_repeat("\t", $depth);
        if ($depth === 0) {
            $output .= "\n$indent</ul>\n$indent</div>\n";
        } else {
            $output .= "\n$indent</ul>\n";
        }
    }

    // Вывод конкретного пункта меню
    function start_el( &$output, $data_object, $depth = 0, $args = null, $current_object_id = 0 ) {
        global $wp_query;
        $indent = ( $depth ) ? str_repeat( "\t", $depth ) : '';

        $classes = empty( $data_object->classes ) ? array() : (array) $data_object->classes;
        
        // Проверяем, есть ли у пункта дочерние элементы
        $has_children = in_array('menu-item-has-children', $classes);

        // Если это родительский элемент на верхнем уровне, UIkit не требует специальных классов на <li>
        $class_names = join( ' ', apply_filters( 'nav_menu_css_class', array_filter( $classes ), $data_object, $args ) );
        $class_names = $class_names ? ' class="' . esc_attr( $class_names ) . '"' : '';

        $output .= $indent . '<li' . $class_names . '>';

        $atts = array();
        $atts['title']  = ! empty( $data_object->attr_title ) ? $data_object->attr_title : '';
        $atts['target'] = ! empty( $data_object->target )     ? $data_object->target     : '';
        $atts['rel']    = ! empty( $data_object->xfn )        ? $data_object->xfn        : '';
        $atts['href']   = ! empty( $data_object->url )        ? $data_object->url        : '';

        $atts = apply_filters( 'nav_menu_link_attributes', $atts, $data_object, $args );

        $attributes = '';
        foreach ( $atts as $attr => $value ) {
            if ( ! empty( $value ) ) {
                $value = ( 'href' === $attr ) ? esc_url( $value ) : esc_attr( $value );
                $attributes .= ' ' . $attr . '="' . $value . '"';
            }
        }

        $item_output = $args->before;
        $item_output .= '<a'. $attributes .'>';
        $item_output .= $args->link_before . apply_filters( 'the_title', $data_object->title, $data_object->ID ) . $args->link_after;
        
        // Если есть дети и это верхний уровень, можно добавить иконку стрелочки UIkit
        if ( $has_children && $depth === 0 ) {
            $item_output .= ' <span uk-navbar-parent-icon></span>';
        }
        
        $item_output .= '</a>';
        $item_output .= $args->after;

        $output .= apply_filters( 'walker_nav_menu_start_el', $item_output, $data_object, $depth, $args );
    }
}
//Добавил сайдбар

/**
 * Регистрация области сайдбара с классами UIkit 3
 */
function my_uikit_theme_widgets_init() {
    register_sidebar( array(
        'name'          => 'Правый сайдбар',
        'id'            => 'right-sidebar',
        'before_widget' => '<div id="%1$s" class="widget uk-card uk-card-default uk-card-body uk-margin-medium-bottom">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4 class="uk-card-title uk-heading-bullet uk-margin-small-bottom">',
        'after_title'   => '</h4>',
    ) );
}
add_action( 'widgets_init', 'my_uikit_theme_widgets_init' );
/**
 * Кастомная пагинация WordPress в стиле UIkit 3
 */
/**
 * Надежная пагинация WordPress в стиле UIkit 3
 */
function uikit_numeric_posts_nav() {
    if ( is_singular() ) {
        return;
    }

    global $wp_query;

    // Прерываем выполнение, если страница всего одна
    if ( $wp_query->max_num_pages <= 1 ) {
        return;
    }

    $paged = get_query_var( 'paged' ) ? absint( get_query_var( 'paged' ) ) : 1;
    $max   = intval( $wp_query->max_num_pages );

    // Настройки генерации ссылок
    $args = array(
        'base'         => str_replace( 999999999, '%#%', esc_url( get_pagenum_link( 999999999 ) ) ),
        'format'       => '?paged=%#%',
        'current'      => $paged,
        'total'        => $max,
        'type'         => 'array', // Получаем ссылки в виде чистого массива PHP
        'prev_text'    => '<span uk-pagination-previous></span> <span class="uk-visible@s">Назад</span>',
        'next_text'    => '<span class="uk-visible@s">Вперед</span> <span uk-pagination-next></span>',
        'mid_size'     => 2,
        'end_size'     => 1,
    );

    $pages = paginate_links( $args );

    if ( is_array( $pages ) ) {
        echo '<ul class="uk-pagination uk-flex-center uk-margin-large-top" uk-margin>' . "\n";
        
        foreach ( $pages as $page ) {
            // Если элемент является текущей (активной) страницей
            if ( strpos( $page, 'current' ) !== false ) {
                // Извлекаем чистый текст/номер и оборачиваем в стили UIkit для активного элемента
                $text = strip_tags( $page );
                echo '<li class="uk-active"><span>' . $text . '</span></li>' . "\n";
            } 
            // Если элемент — это троеточие (пропуск страниц)
            elseif ( strpos( $page, 'dots' ) !== false ) {
                echo '<li class="uk-disabled"><span>...</span></li>' . "\n";
            } 
            // Все остальные обычные ссылки и стрелочки Назад/Вперед
            else {
                echo '<li>' . $page . '</li>' . "\n";
            }
        }
        
        echo '</ul>' . "\n";
    }
}
/**
 * Автоматическое добавление атрибута uk-lightbox для галерей и одиночных картинок в контенте
 */
function uikit_add_lightbox_to_content( $content ) {
    // 1. Обработка одиночных картинок, обернутых в ссылку на файл
    $pattern_single = '/<a(.*?)href="(.*?).(jpg|jpeg|png|gif|webp)"(.*?)>/i';
    // Добавляем к ссылке атрибут uk-lightbox, чтобы картинка открывалась в модальном окне
    $replacement_single = '<a$1href="$2.$3"$4 uk-lightbox>';
    $content = preg_replace( $pattern_single, $replacement_single, $content );

    // 2. Обработка стандартных галерей WordPress (Gutenberg / Classic)
    // Находим контейнеры галерей и добавляем к ним атрибут анимации и лайтбокса
    $content = str_replace( 'class="wp-block-gallery', 'uk-lightbox="animation: slide" class="wp-block-gallery', $content );
    $content = str_replace( 'class="gallery ', 'uk-lightbox="animation: slide" class="gallery ', $content );

    return $content;
}
add_filter( 'the_content', 'uikit_add_lightbox_to_content' );


add_theme_support( 'wp-block-styles' );
add_theme_support( 'align-wide' );


/**
 * Регистрация Custom Post Type (Портфолио)
 */
function my_uikit_portfolio_cpt() {
    $labels = array(
        'name'               => 'Портфолио',
        'singular_name'      => 'Работа',
        'menu_name'          => 'Портфолио',
        'add_new'            => 'Добавить работу',
        'add_new_item'       => 'Добавить новую работу',
        'edit_item'          => 'Редактировать работу',
        'new_item'           => 'Новая работа',
        'view_item'          => 'Посмотреть работу',
        'search_items'       => 'Искать в портфолио',
        'not_found'          => 'Работ не найдено',
    );
    $args = array(
        'labels'              => $labels,
        'public'              => true,
        'has_archive'         => true,
        'menu_icon'           => 'dashicons-portfolio', // Иконка папки в админке
        'supports'            => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
        'rewrite'             => array( 'slug' => 'portfolio' ),
        'show_in_rest'        => true, // Для поддержки редактора Gutenberg
    );
    register_post_type( 'portfolio', $args );

    // Регистрируем категории для Портфолио (Таксономия)
    register_taxonomy( 'portfolio_cat', 'portfolio', array(
        'label'        => 'Категории работ',
        'rewrite'      => array( 'slug' => 'portfolio-category' ),
        'hierarchical' => true,
        'show_in_rest' => true,
    ) );
}
add_action( 'init', 'my_uikit_portfolio_cpt' );
/**
 * Кастомный шаблон вывода комментариев под UIkit 3 и Tokyo Night
 */
function uikit_tokyo_comment_style($comment, $args, $depth) {
    ?>
    <li id="comment-<?php comment_ID(); ?>" <?php comment_class( empty( $args['has_children'] ) ? '' : 'parent' ); ?>>
        <article class="uk-comment uk-visible-toggle uk-card uk-card-default uk-padding-small uk-margin-small-bottom" style="background: rgba(22, 22, 30, 0.4) !important; border-color: #24283b;">
            <header class="uk-comment-header uk-position-relative">
                <div class="uk-grid-medium uk-flex-middle" uk-grid>
                    <div class="uk-width-auto">
                        <?php if ( $args['avatar_size'] != 0 ) echo get_avatar( $comment, $args['avatar_size'], '', '', array('class' => 'uk-comment-avatar uk-border-rounded') ); ?>
                    </div>
                    <div class="uk-width-expand">
                        <h4 class="uk-comment-title uk-margin-remove uk-text-bold" style="font-size: 1rem; color: var(--accent-cyan) !important;">
                            <?php echo get_comment_author_link(); ?>
                        </h4>
                        <p class="uk-comment-meta uk-margin-remove-top font-mono" style="font-size: 0.75rem; color: var(--text-muted);">
                            <?php printf( '%1$s в %2$s', get_comment_date(), get_comment_time() ); ?>
                        </p>
                    </div>
                </div>
                <!-- Кнопка "Ответить" (Активирует дерево) -->
                <div class="uk-position-top-right">
                    <?php
                    comment_reply_link( array_merge( $args, array(
                        'add_below' => 'comment',
                        'depth'     => $depth,
                        'max_depth' => $args['max_depth'],
                        'reply_text' => '<span uk-icon="icon: reply; ratio: 0.8"></span> Reply',
                        'class'     => 'uk-button uk-button-text font-mono uk-text-small',
                        'style'     => 'color: var(--accent-magenta) !important; text-transform: none;'
                    ) ) );
                    ?>
                </div>
            </header>
            <div class="uk-comment-body uk-margin-small-top" style="color: var(--text-main) !important; font-size: 0.9rem; line-height: 1.5;">
                <?php if ( $comment->comment_approved == '0' ) : ?>
                    <p class="uk-text-warning uk-text-italic">Ваш комментарий ожидает модерации ядра системы.</p>
                <?php endif; ?>
                <?php comment_text(); ?>
            </div>
        </article>
    <!-- Тег </li> не закрываем, WordPress закроет его автоматически с учетом вложенности дерева! -->
    <?php
}
