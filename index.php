<?php get_header(); ?>


<!-- ОСНОВНОЙ КОНТЕНТ САЙТА (БЛОГ ИЛИ СТРАНИЦА) -->
<div class="uk-section">
    <div class="uk-container">
        
                        <!-- Сетка карточек блога -->
                <div class="uk-grid-match uk-child-width-1-2@s" uk-grid>
                    <?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
                        <div>
                            <!-- Карточка публикации с кастомным классом blog-neon-card -->
                            <div class="uk-card uk-card-default blog-neon-card uk-flex uk-flex-column uk-justify-between uk-overflow-hidden">
                                
                                <div>
                                    <!-- Миниатюра поста с фиксированной высотой и эффектом зума -->
                                    <div class="uk-card-media-top uk-inline-clip uk-transition-toggle" tabindex="0">
                                        <?php if ( has_post_thumbnail() ) : ?>
                                            <?php the_post_thumbnail('medium', array('class' => 'uk-width-1-1 blog-card-img uk-transition-scale-up uk-transition-opaque')); ?>
                                        <?php else : ?>
                                            <!-- Красивая графитовая заглушка, если у поста нет картинки -->
                                            <div class="uk-width-1-1 blog-card-img uk-background-muted uk-flex uk-flex-middle uk-flex-center" style="background: #16161e !important;">
                                                <span uk-icon="icon: image; ratio: 2" style="color: var(--text-muted);"></span>
                                            </div>
                                        <?php endif; ?>
                                        
                                        <!-- Категория поста поверх картинки слева -->
                                        <div class="uk-position-small uk-position-top-left">
                                            <span class="uk-label neon-category-label">
                                                <?php 
                                                $categories = get_the_category();
                                                if ( ! empty( $categories ) ) {
                                                    echo esc_html( $categories[0]->name );
                                                } else {
                                                    echo 'Публикация';
                                                }
                                                ?>
                                            </span>
                                        </div>
                                    </div>

                                    <!-- Внутренний контент карточки -->
                                    <div class="uk-padding-small">
                                        <!-- Дата публикации -->
                                        <div class="uk-flex uk-flex-middle uk-margin-small-bottom">
                                            <span uk-icon="icon: calendar; ratio: 0.8" class="uk-margin-small-right" style="color: var(--text-muted);"></span>
                                            <span class="uk-text-meta font-mono"><?php echo get_the_date(); ?></span>
                                        </div>

                                        <!-- Заголовок -->
                                        <h3 class="uk-card-title uk-margin-remove-top uk-text-bold" style="font-size: 1.3rem; line-height: 1.4;">
                                            <a href="<?php the_permalink(); ?>" class="uk-link-heading neon-card-title-link">
                                                <?php the_title(); ?>
                                            </a>
                                        </h3>

                                        <!-- Отрывок текста -->
                                        <p class="uk-text-small uk-margin-small-top uk-text-muted" style="line-height: 1.5;">
                                            <?php echo wp_trim_words( get_the_excerpt(), 18, '...' ); ?>
                                        </p>
                                    </div>
                                </div>

                                <!-- Нижняя панель карточки со ссылкой "Читать" -->
                                <div class="uk-padding-small uk-padding-remove-top" style="border-top: 1px solid rgba(36, 40, 59, 0.4);">
                                    <a href="<?php the_permalink(); ?>" class="uk-button uk-button-text font-mono neon-readmore-btn">
                                        Read_More <span uk-icon="icon: arrow-right; ratio: 0.9"></span>
                                    </a>
                                </div>

                            </div>
                        </div>
                    <?php endwhile; else : ?>
                        <div class="uk-width-1-1">
                            <p class="uk-text-muted uk-text-center">Публикаций в блоге пока не найдено.</p>
                        </div>
                    <?php endif; ?>
                </div>

    </div>
</div>
                <!-- Конец сетки карточек постов -->
                </div>

                <!-- ВОЗВРАЩЕНО: Железобетонная пагинация Tokyo Night -->
                <?php uikit_numeric_posts_nav(); ?>

            </div> <!-- Конец основной колонки uk-width-2-3@m -->

<?php get_footer(); ?>
