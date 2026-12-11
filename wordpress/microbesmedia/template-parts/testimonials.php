<?php
/** Testimonials strip (home). Hidden when switched off in Site Settings or when there are none. */
defined( 'ABSPATH' ) || exit;
if ( ! mm_opt( 'show_testimonials', true ) ) {
	return;
}
$mm_items = get_posts( array( 'post_type' => 'testimonial', 'posts_per_page' => 6, 'orderby' => array( 'menu_order' => 'ASC', 'date' => 'DESC' ), 'no_found_rows' => true ) );
if ( ! $mm_items ) {
	return;
}
$mm_front = (int) get_option( 'page_on_front' );
?>
<section class="section section--surface">
  <div class="container">
    <div class="section-head section-head--center">
      <span class="eyebrow"><?php echo esc_html( mm_field( 'testimonials_eyebrow', $mm_front, 'Testimonials' ) ); ?></span>
      <h2><?php echo esc_html( mm_field( 'testimonials_heading', $mm_front, 'What our clients say' ) ); ?></h2>
    </div>
    <div class="grid grid-3">
      <?php
      foreach ( $mm_items as $mm_t ) :
        $mm_name  = get_the_title( $mm_t );
        $mm_words = array_values( array_filter( explode( ' ', str_replace( 'Dr.', '', $mm_name ) ) ) );
        $mm_init  = strtoupper( implode( '', array_map( fn( $w ) => mb_substr( $w, 0, 1 ), array_slice( $mm_words, 0, 2 ) ) ) );
        ?>
      <figure class="card quote"><span class="quote__mark" aria-hidden="true">“</span>
        <blockquote><?php echo esc_html( mm_field( 'quote', $mm_t->ID ) ); ?></blockquote>
        <figcaption><span class="quote__avatar" aria-hidden="true"><?php echo esc_html( $mm_init ); ?></span><span><strong><?php echo esc_html( $mm_name ); ?></strong><small><?php echo esc_html( mm_field( 'role', $mm_t->ID ) ); ?></small></span></figcaption>
      </figure>
      <?php endforeach; ?>
    </div>
  </div>
</section>
