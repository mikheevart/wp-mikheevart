<aside class="uk-width-1-3@m">
    <?php if ( is_active_sidebar( 'right-sidebar' ) ) : ?>
        <?php dynamic_sidebar( 'right-sidebar' ); ?>
    <?php else : ?>
        <!-- Заглушка, если виджеты не добавлены -->
        <div class="uk-card uk-card-default uk-card-body">
            <h4 class="uk-card-title">Сайдбар</h4>
            <p class="uk-text-meta">Добавьте виджеты в админке: Внешний вид → Виджеты.</p>
        </div>
    <?php endif; ?>
</aside>
