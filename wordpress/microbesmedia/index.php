<?php
/** Blog list and any other archive: post cards, paged. */
defined( 'ABSPATH' ) || exit;
get_header();
mm_page_hero( is_home() ? 'Blogs' : wp_strip_all_tags( get_the_archive_title() ), '', mm_opt( 'product_hero_image' ) );
?>
<section class="section">
  <div class="container">
    <?php if ( have_posts() ) : ?>
    <div class="grid grid-3">
      <?php
      while ( have_posts() ) {
        the_post();
        get_template_part( 'template-parts/post-card', null, array( 'post' => get_post() ) );
      }
      ?>
    </div>
    <?php the_posts_pagination( array( 'mid_size' => 1 ) ); ?>
    <?php else : ?>
    <p class="muted">Nothing here yet.</p>
    <?php endif; ?>
  </div>
</section>
<?php
get_footer();
