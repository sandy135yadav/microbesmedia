<?php
/** Blog post (/<slug>/). */
defined( 'ABSPATH' ) || exit;
get_header();
while ( have_posts() ) :
	the_post();
	$mm_tag = mm_post_tag( get_the_ID() );
	mm_page_hero(
		get_the_title(),
		( $mm_tag ? '<span class="tag tag--light">' . esc_html( $mm_tag ) . '</span> ' : '' ) . '<time datetime="' . esc_attr( get_the_date( 'Y-m-d' ) ) . '">' . esc_html( mm_date() ) . '</time>',
		get_post_thumbnail_id()
	);
	?>
<article class="article">
  <div class="container">
    <div class="prose">
      <?php the_content(); ?>
    </div>
  </div>
</article>
	<?php
endwhile;
get_footer();
