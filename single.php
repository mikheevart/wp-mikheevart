<?php get_header(); ?>

<div class="uk-section">
    <div class="uk-container uk-container-small">
        <?php while ( have_posts() ) : the_post(); ?>
            
            <article class="uk-article">
                <!-- Заголовок статьи -->
                <h1 class="uk-article-title"><?php the_title(); ?></h1>
                
                <!-- Мета-данные статьи -->
                <p class="uk-article-meta">
                    Опубликовано <?php echo get_the_date(); ?> | 
                    Автор: <?php the_author(); ?> | 
                    Категория: <?php the_category(', '); ?>
                </p>
                
                <!-- Главное изображение статьи -->
                <?php if ( has_post_thumbnail() ) : ?>
                    <div class="uk-margin-medium-bottom">
                        <?php the_post_thumbnail('large', array('class' => 'uk-border-rounded')); ?>
                    </div>
                <?php endif; ?>

                <!-- Текст статьи -->
                <div class="uk-margin-medium-top">
                    <?php the_content(); ?>
                </div>
            </article>

            <!-- Блок комментариев -->
            <?php 
            if ( comments_open() || get_comments_number() ) {
                comments_template();
            }
            ?>

        <?php endwhile; ?>
    </div>
</div>

<!-- СКРИПТ ЛАЙТБОКСА ТОЛЬКО ДЛЯ СТРАНИЦЫ ЗАПИСЕЙ -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    // 1. Ищем все ссылки на изображения внутри статьи
    const articleLinks = document.querySelectorAll('.uk-article a[href$=".jpg"], .uk-article a[href$=".jpeg"], .uk-article a[href$=".png"], .uk-article a[href$=".gif"], .uk-article a[href$=".webp"]');
    
    if (articleLinks.length > 0) {
        articleLinks.forEach(link => {
            link.setAttribute('uk-lightbox', '');
            
            const img = link.querySelector('img');
            if (img && img.getAttribute('alt')) {
                link.setAttribute('data-caption', img.getAttribute('alt'));
            }
        });
    }

    // 2. Активируем галереи
    const wpGalleries = document.querySelectorAll('.wp-block-gallery, .gallery');
    wpGalleries.forEach(gallery => {
        gallery.setAttribute('uk-lightbox', 'animation: slide');
        
        const galleryLinks = gallery.querySelectorAll('a');
        galleryLinks.forEach(link => {
            link.removeAttribute('uk-lightbox');
        });
    });
});
</script>

<?php get_footer(); ?>
