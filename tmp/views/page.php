<?php if ( ! defined("ABSPATH") ) exit; ?>

<?php if (have_posts()) : while (have_posts()) : the_post(); ?>

<article class="spa-page">
  <h1><?php the_title(); ?></h1>

  <div class="content">
    <?php the_content(); ?>
  </div>
</article>

<?php endwhile; endif; ?>