<?php if( ! defined("ABSPATH") ) exit; ?>

<header class="spa-header">
    <div class="nav">
        <?php wp_nav_menu(array(
            "theme_location"=> "spa-menu",
            "menu_class" => "spa-menu",
            "before"=> "<span class='spa-item-wrapper'>",
            "after"=> "</span>"
        )) ?>
    </div>
</header>