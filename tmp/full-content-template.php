<?php if( ! defined("ABSPATH") ) exit; ?>

<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo("charset") ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head() ?>
</head>
<body <?php body_class() ?>>
    
    <?php include SPA_TMP . 'partials/header.php' ?>
    
    <main id="spa-content">
        <?php include SPA_TMP . 'route-content-template.php'; ?>
    </main>
    
    <?php include SPA_TMP . 'partials/footer.php' ?>
    
</body>
</html>