<?php
/*
Template Name: Портфолио с фильтром
*/
get_header(); ?>

<div class="uk-section">
    <div class="uk-container">
        
        <h1 class="uk-heading-line uk-margin-large-bottom"><span>Портфолио проектов</span></h1>

        <!-- НАЧАЛО БЛОКА ФИЛЬТРАЦИИ UIKIT -->
        <div uk-filter="target: .js-filter">

            <!-- Кнопки-переключатели (Фильтры) -->
            <ul class="uk-subnav uk-subnav-pill uk-flex-center uk-margin-large-bottom font-mono">
                <li class="uk-active" uk-filter-control><a href="#">Все проекты</a></li>
                <?php
                // Динамически выводим все созданные категории портфолио
                $portfolio_cats = get_terms( array( 'taxonomy' => 'portfolio_cat', 'hide_empty' => true ) );
                foreach ( $portfolio_cats as $cat ) {
                    // Атрибут uk-filter-control указывает, какой слаг фильтровать
                    echo '<li uk-filter-control="filter: .tag-' . esc_attr($cat->slug) . '"><a href="#">' . esc_html($cat->name) . '</a></li>';
                }
                ?>
            </ul>

            <!-- Сетка элементов портфолио -->
            <div class="uk-grid-match uk-child-width-1-3@m uk-child-width-1-2@s js-filter" uk-grid>
                <?php
                $args = array(
                    'post_type'      => 'portfolio',
                    'posts_per_page' => -1 // Выводим все работы на этой странице
                );
                $portfolio_query = new WP_Query( $args );

                if ( $portfolio_query->have_posts() ) : while ( $portfolio_query->have_posts() ) : $portfolio_query->the_post(); 
                    
                    // Собираем все слаги категорий текущей работы для добавления в класс карточки
                    $item_cats = get_the_terms( get_the_ID(), 'portfolio_cat' );
                    $cat_classes = '';
                    if ( $item_cats ) {
                        foreach ( $item_cats as $item_cat ) {
                            $cat_classes .= ' tag-' . $item_cat->slug;
                        }
                    }
                    ?>
                    
                    <!-- Карточка проекта (классы категорий добавляются динамически в класс контейнера) -->
                    <div class="<?php echo esc_attr( $cat_classes ); ?>">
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
                                        <?php echo wp_trim_words( get_the_excerpt(), 12, '...' ); ?>
                                    </p>
                                </div>
                            </div>
                            <div class="uk-padding-small uk-padding-remove-top" style="border-top: 1px solid rgba(36, 40, 59, 0.4);">
                                <a href="<?php the_permalink(); ?>" class="uk-button uk-button-text font-mono neon-readmore-btn">
                                    View_Project <span uk-icon="icon: arrow-right; ratio: 0.9"></span>
                                </a>
                            </div>
                        </div>
                    </div>

                <?php endwhile; else : ?>
                    <p class="uk-text-muted uk-text-center uk-width-1-1">Проекты в портфолио пока не добавлены.</p>
                <?php endif; wp_reset_postdata(); ?>
            </div>

        </div>
        <!-- КОНЕЦ БЛОКА ФИЛЬТРАЦИИ -->

    </div>
</div>

<?php get_footer(); ?>
