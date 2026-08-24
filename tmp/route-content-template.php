<?php if( ! defined("ABSPATH") ) exit; 
    
// echo "<div class='content-area'>";

if (is_404()) {
    status_header(404);
    include SPA_TMP . 'views/404.php';
    // echo "</div>";
    return;
}

if (is_front_page()) {
    include SPA_TMP . 'views/front-page.php';
    // echo "</div>";
    return;
}

if (is_home()) {
    include SPA_TMP . 'views/home.php';
    // echo "</div>";
    return;
}

if (is_search()) {
    include SPA_TMP . 'views/search.php';
    // echo "</div>";
    return;
}

if (is_page()) {
    include SPA_TMP . 'views/page.php';
    // echo "</div>";
    return;
}

if (is_single()) {
    include SPA_TMP . 'views/single.php';
    // echo "</div>";
    return;
}

if (is_archive()) {
    include SPA_TMP . 'views/archive.php';
    // echo "</div>";
    return;
}

include SPA_TMP . 'views/default.php';
// echo "</div>";