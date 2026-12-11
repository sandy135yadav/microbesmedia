<?php
/**
 * Template Name: Support services
 */
defined( 'ABSPATH' ) || exit;
get_header();
get_template_part( 'template-parts/inner-hero' );
?>
<section class="section">
  <div class="container split" style="align-items:start">
    <div class="stack-lg">
    <div class="grid" style="gap: var(--sp-4)">
      <?php foreach ( mm_rows( 'cards', get_the_ID() ) as $mm_c ) : ?>
      <div class="card">
        <span class="card__icon"><?php echo mm_icon( $mm_c['icon'] ); ?></span>
        <h3><?php echo esc_html( $mm_c['title'] ); ?></h3>
        <p><?php echo esc_html( $mm_c['text'] ); ?></p>
      </div>
      <?php endforeach; ?>
    </div>
    <div class="btn-row">
      <?php echo mm_link( mm_field( 'button_1' ), 'btn btn--primary' ) . mm_link( mm_field( 'button_2' ), 'btn btn--outline' ); ?>
    </div>
    </div>
    <div class="media media--portrait"><?php echo mm_img( mm_field( 'image' ), 'large' ); ?></div>
  </div>
</section>
<?php
get_footer();
