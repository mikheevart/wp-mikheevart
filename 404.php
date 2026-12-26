<?php get_header(); ?>

<!-- БЛОК ОШИБКИ 404 -->
<div class="uk-section uk-section-large uk-flex uk-flex-middle" uk-height-viewport="offset-top: true">
    <div class="uk-container uk-width-1-1 uk-text-center">
        
        <!-- Большая иконка-предупреждение в стиле UIkit -->
        <div class="uk-margin-medium-bottom">
            <span uk-icon="icon: warning; ratio: 4" class="uk-text-warning"></span>
        </div>

        <!-- Огромный заголовок ошибки -->
        <h1 class="uk-heading-xlarge uk-margin-remove" style="font-weight: 800; line-height: 1;">404</h1>
        
        <h2 class="uk-heading-small uk-margin-small-top uk-margin-medium-bottom">Страница не найдена</h2>
        
        <!-- Текст-пояснение -->
        <p class="uk-text-lead uk-text-muted uk-width-1-2@m uk-align-center">
            К сожалению, запрашиваемая страница не существует, была удалена или перенесена по новому адресу.
        </p>

        <!-- Форма поиска (автоматически подхватит наш красивый searchform.php) -->
        <div class="uk-margin-medium-top uk-width-1-3@m uk-align-center">
            <p class="uk-text-meta uk-margin-small-bottom">Попробуйте найти нужную информацию через поиск:</p>
            <?php get_search_form(); ?>
        </div>

        <!-- Кнопка возврата -->
        <div class="uk-margin-large-top">
            <a class="uk-button uk-button-primary uk-button-large uk-border-rounded" href="<?php echo esc_url( home_url( '/' ) ); ?>">
                <span uk-icon="home" class="uk-margin-small-right"></span> Вернуться на главную
            </a>
        </div>

    </div>
</div>

<?php get_footer(); ?>
