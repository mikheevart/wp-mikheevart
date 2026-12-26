<?php
if ( post_password_required() ) { return; }
?>

<div id="comments" class="uk-margin-large-top" style="border-top: 1px solid #24283b; padding-top: 40px;">
    <?php if ( have_comments() ) : ?>
        <h3 class="uk-heading-bullet uk-text-bold">
            <span>Обсуждение проекта (<?php echo get_comments_number(); ?>)</span>
        </h3>

        <!-- Контейнер древовидного списка -->
        <ul class="uk-comment-list uk-margin-medium-top font-mono">
            <?php
            wp_list_comments( array(
                'avatar_size' => 50,
                'style'       => 'ul',
                'short_ping'  => true,
                // Кастомная HTML верстка для каждого комментария
                'callback'    => 'uikit_tokyo_comment_style' 
            ) );
            ?>
        </ul>

        <?php if ( get_comment_pages_count() > 1 && get_option( 'page_comments' ) ) : ?>
            <ul class="uk-pagination uk-flex-center">
                <li><?php previous_comments_link( '<span uk-pagination-previous></span>' ); ?></li>
                <li><?php next_comments_link( '<span uk-pagination-next></span>' ); ?></li>
            </ul>
        <?php endif; ?>
    <?php endif; ?>

    <?php 
    // Наша кастомная неоновая форма, которую мы настраивали ранее
    comment_form( array(
        'title_reply' => 'Оставить комментарий',
        'title_reply_to' => 'Ответить %s',
        'class_form' => 'uk-form-stacked uk-margin-medium-top',
        'submit_button' => '<button name="%1$s" type="submit" id="%2$s" class="uk-button uk-button-primary">%4$s</button>',
    ) ); 
    ?>
</div>
