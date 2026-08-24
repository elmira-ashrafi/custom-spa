<?php if( ! defined("ABSPATH") ) exit; ?>

<section class="spa-search">

  <h1>
    Search results for:
    "<?php echo esc_html(get_search_query()); ?>"
  </h1>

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
    <p>No results found.</p>
  <?php endif; ?>

</section>