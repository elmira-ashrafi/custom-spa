<?php if( ! defined("ABSPATH") ) exit; ?>

<?php if (have_posts()) : while (have_posts()) : the_post(); ?>

<article class="spa-single">
  <h1><?php the_title(); ?></h1>

  <div class="meta">
    <span>Author: <?php the_author(); ?></span>
    |
    <span><?php echo esc_html(get_the_date()); ?></span>
  </div>

  <div class="content">
    <?php the_content(); ?>
  </div>
</article>

<?php endwhile; endif; ?>