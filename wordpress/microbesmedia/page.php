<?php
/** Default page (Privacy Policy, Terms and any new page): header band + editor content. */
defined( 'ABSPATH' ) || exit;
get_header();
while ( have_posts() ) :
	the_post();
	get_template_part( 'template-parts/inner-hero' );
	?>
<section class="section">
  <div class="container prose">
    <?php the_content(); ?>
  </div>
</section>
	<?php
endwhile;
get_footer();
