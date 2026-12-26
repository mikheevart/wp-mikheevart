<?php if ( is_front_page() ) : ?>
    </main> <!-- Закрываем main для главной -->
<?php else : ?>
        </div> <!-- Закрываем uk-container -->
    </main> <!-- Закрываем uk-section -->
<?php endif; ?>

<!-- ОБНОВЛЕННЫЙ ТРЕХКОЛОННЫЙ ПОДВАЛ -->
<footer class="uk-section uk-section-secondary uk-light" style="background: #16161e !important; border-top: 1px solid #24283b;">
    <div class="uk-container">
        
        <!-- Сетка 3 колонки -->
        <div class="uk-grid-large uk-child-width-1-3@m uk-child-width-1-1@s" uk-grid>
            
            <!-- КОЛОНКА 1: ПОСЛЕДНИЕ СТАТЬИ -->
            <div>
                <h4 class="uk-heading-bullet uk-text-bold uk-margin-medium-bottom" style="border-left-color: var(--accent-blue) !important;">
                    Последние статьи
                </h4>
                <ul class="uk-list uk-list-divide">
                    <?php
                    $recent_posts = wp_get_recent_posts( array( 'numberposts' => 3, 'post_status' => 'publish' ) );
                    foreach( $recent_posts as $post ) : ?>
                        <li class="uk-margin-small-bottom">
                            <a href="<?php echo get_permalink($post['ID']); ?>" class="uk-link-toggle uk-flex uk-flex-column">
                                <span class="uk-link-heading uk-text-small uk-text-bold" style="color: var(--text-bright) !important;"><?php echo $post['post_title']; ?></span>
                                <span class="uk-text-meta font-mono" style="font-size: 0.75rem; color: var(--text-muted);"><?php echo get_the_date('', $post['ID']); ?></span>
                            </a>
                        </li>
                    <?php endforeach; wp_reset_query(); ?>
                </ul>
            </div>

            <!-- КОЛОНКА 2: ПОСЛЕДНИЕ КОММЕНТАРИИ -->
            <div>
                <h4 class="uk-heading-bullet uk-text-bold uk-margin-medium-bottom" style="border-left-color: var(--accent-magenta) !important;">
                    Обсуждения
                </h4>
                <ul class="uk-list uk-list-comment font-mono" style="font-size: 0.85rem;">
                    <?php
                    $comments = get_comments( array( 'number' => 3, 'status' => 'approve' ) );
                    if ( ! empty( $comments ) ) :
                        foreach ( $comments as $comment ) : ?>
                            <li class="uk-margin-small-bottom" style="color: var(--text-main);">
                                <span style="color: var(--accent-cyan);"><?php echo strip_tags($comment->comment_author); ?>:</span>
                                <a href="<?php echo esc_url( get_comment_link( $comment->comment_ID ) ); ?>" class="uk-text-muted uk-link-reset">
                                    <?php echo wp_trim_words( strip_tags($comment->comment_content), 10, '...' ); ?>
                                </a>
                            </li>
                        <?php endforeach;
                    else : ?>
                        <li class="uk-text-muted">Комментариев пока нет.</li>
                    <?php endif; ?>
                </ul>
            </div>

            <!-- КОЛОНКА 3: ОБЛАКО ТЕГОВ -->
            <div>
                <h4 class="uk-heading-bullet uk-text-bold uk-margin-medium-bottom" style="border-left-color: var(--accent-cyan) !important;">
                    Облако тегов
                </h4>
                <div class="footer-tag-cloud">
                    <?php
                    $tags = get_tags( array('orderby' => 'count', 'order' => 'DESC', 'number' => 15) );
                    if ( ! empty( $tags ) ) :
                        foreach ( $tags as $tag ) : ?>
                            <a href="<?php echo esc_url( get_tag_link( $tag->term_id ) ); ?>" class="uk-badge uk-margin-small-right uk-margin-small-bottom footer-tag-item">
                                #<?php echo $tag->name; ?>
                            </a>
                        <?php endforeach;
                    else : ?>
                        <p class="uk-text-meta">Теги еще не созданы.</p>
                    <?php endif; ?>
                </div>
            </div>

        </div>
<br>
        <!-- ОФИЦИАЛЬНЫЙ СИСТЕМНЫЙ КОПИРАЙТ В САМОМ НИЗУ -->
        <div class="uk-text-center uk-margin-large-top uk-padding-top" style="border-top: 1px solid #24283b;">
            <p class="uk-text-meta font-mono" style="padding-top: 2rem;font-size: 0.8rem; color: var(--text-muted);">
                &copy; <?php echo date('Y'); ?> — <?php bloginfo( 'name' ); ?>. Собрано на UIkit 3 & WordPress.
            </p>
        </div>

    </div>
</footer>

<?php wp_footer(); ?>
<!-- КНОПКА НАВЕРХ В СТИЛЕ TOKYO NIGHT -->
<div class="uk-position-fixed uk-position-medium uk-position-bottom-right" style="z-index: 990;">
    <a href="#" uk-totop uk-scroll class="uk-icon-button neon-totop-btn" style="display: none;" id="totop-button"></a>
</div>

<script>
// Скрипт плавного появления кнопки при прокрутке страницы
document.addEventListener('DOMContentLoaded', function() {
    const btn = document.getElementById('totop-button');
    window.addEventListener('scroll', function() {
        if (window.scrollY > 400) {
            btn.style.display = 'inline-flex';
        } else {
            btn.style.display = 'none';
        }
    });
});
</script>

</body>
</html>
