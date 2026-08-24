<?php if( ! defined("ABSPATH") ) exit; ?>

<section class="spa-archive">

  <h1><?php echo get_the_archive_title(); ?></h1>

  <div class="description">
    <?php echo get_the_archive_description(); ?>
  </div>

  <?php if (have_posts()) : ?>

    <ul class="post-list">
      <?php while (have_posts()) : the_post(); ?>
        <li>
          <a href="<?php the_permalink(); ?>">
            <?php the_title(); ?>
          </a>
        </li>
      <?php endwhile; ?>
    </ul>

    <div class="pagination">
      <?php echo paginate_links(); ?>
    </div>

  <?php else : ?>
    <p>No items found.</p>
  <?php endif; ?>

</section>