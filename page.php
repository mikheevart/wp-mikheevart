<?php get_header(); ?>

<!-- КОД ДЛЯ ВСЕХ ОСТАЛЬНЫХ СТРАНИЦ ИЛИ КОНТЕНТА ПОД БАННЕРОМ -->
<div class="uk-section">
    <div class="uk-container <?php echo is_front_page() ? 'uk-container-small uk-text-center' : ''; ?>">
        <?php while ( have_posts() ) : the_post(); ?>
            <?php if ( ! is_front_page() ) : ?>
                <h1 class="uk-article-title uk-margin-medium-bottom"><?php the_title(); ?></h1>
            <?php endif; ?>
            
            <div class="uk-text-lead">
                <?php the_content(); ?>
            </div>
        <?php endwhile; ?>
    </div>
</div>

<?php get_footer(); ?>
