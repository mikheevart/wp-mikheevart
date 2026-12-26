<?php
/**
 * Идеальная форма поиска для UIkit 3
 */
?>
<form role="search" method="get" class="uk-search uk-search-default uk-width-1-1" action="<?php echo esc_url( home_url( '/' ) ); ?>">
    <span uk-search-icon></span>
    <input class="uk-search-input" type="search" placeholder="Поиск..." value="<?php echo get_search_query(); ?>" name="s">
</form>
