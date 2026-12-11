<?php
/**
 * Template Name: About
 */
defined( 'ABSPATH' ) || exit;
get_header();
get_template_part( 'template-parts/inner-hero' );
$mm_id = get_the_ID();
?>
<section class="section">
  <div class="container split split--wide-text">
    <div class="stack-lg">
      <div class="stack">
        <span class="eyebrow"><?php echo esc_html( mm_field( 'intro_eyebrow' ) ); ?></span>
        <h2><?php echo esc_html( mm_field( 'intro_heading' ) ); ?></h2>
      </div>
      <div class="stack">
        <?php if ( mm_field( 'intro_lead' ) ) : ?><p class="lead"><?php echo esc_html( mm_field( 'intro_lead' ) ); ?></p><?php endif; ?>
        <?php echo wp_kses_post( mm_field( 'intro_text' ) ); ?>
      </div>
    </div>
    <div class="gallery gallery--stacked">
      <?php foreach ( (array) mm_field( 'intro_gallery', null, array() ) as $mm_img ) : ?>
      <div class="media"><?php echo mm_img( $mm_img, 'large' ); ?></div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section section--brand">
  <div class="container">
    <div class="grid grid-2 mv-grid">
      <?php foreach ( mm_rows( 'mv', $mm_id ) as $mm_c ) : ?>
      <div class="mv">
        <span class="mv__icon"><?php echo mm_icon( $mm_c['icon'] ); ?></span>
        <h2><?php echo esc_html( $mm_c['title'] ); ?></h2>
        <p><?php echo esc_html( $mm_c['text'] ); ?></p>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="section-head section-head--center">
      <span class="eyebrow"><?php echo esc_html( mm_field( 'values_eyebrow' ) ); ?></span>
      <h2><?php echo esc_html( mm_field( 'values_heading' ) ); ?></h2>
    </div>
    <div class="grid grid-3">
      <?php foreach ( mm_rows( 'values', $mm_id ) as $mm_c ) : ?>
      <div class="card card--center"><span class="card__icon"><?php echo mm_icon( $mm_c['icon'] ); ?></span><h3><?php echo esc_html( $mm_c['title'] ); ?></h3><p><?php echo esc_html( $mm_c['text'] ); ?></p></div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section section--surface">
  <div class="container split">
    <div class="media media--4x3">
      <?php echo mm_img( mm_field( 'media_image' ), 'large' ); ?>
    </div>
    <div class="stack-lg">
      <div class="stack">
        <span class="eyebrow"><?php echo esc_html( mm_field( 'media_eyebrow' ) ); ?></span>
        <h2><?php echo esc_html( mm_field( 'media_heading' ) ); ?></h2>
      </div>
      <ul class="check-list">
        <?php foreach ( mm_rows( 'media_items', $mm_id ) as $mm_c ) : ?>
        <li><?php echo mm_icon( 'check' ); ?><div><strong><?php echo esc_html( $mm_c['title'] ); ?></strong><?php echo esc_html( $mm_c['text'] ); ?></div></li>
        <?php endforeach; ?>
      </ul>
      <div class="btn-row"><?php echo mm_link( mm_field( 'media_button' ), 'btn btn--primary' ); ?></div>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="section-head section-head--split">
      <div>
        <span class="eyebrow"><?php echo esc_html( mm_field( 'support_eyebrow' ) ); ?></span>
        <h2><?php echo esc_html( mm_field( 'support_heading' ) ); ?></h2>
      </div>
      <?php echo mm_link( mm_field( 'support_link' ), 'link-arrow' ); ?>
    </div>
    <div class="grid grid-3">
      <?php foreach ( mm_rows( 'support_cards', $mm_id ) as $mm_c ) : ?>
      <div class="card"><span class="card__icon"><?php echo mm_icon( $mm_c['icon'] ); ?></span><h3><?php echo esc_html( $mm_c['title'] ); ?></h3><p><?php echo esc_html( $mm_c['text'] ); ?></p></div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section section--dark">
  <div class="container split">
    <div class="stack-lg">
      <div class="stack">
        <span class="eyebrow"><?php echo esc_html( mm_field( 'future_eyebrow' ) ); ?></span>
        <h2><?php echo esc_html( mm_field( 'future_heading' ) ); ?></h2>
      </div>
      <div class="future">
        <?php foreach ( mm_rows( 'future_items', $mm_id ) as $mm_c ) : ?>
        <div><span class="card__icon"><?php echo mm_icon( $mm_c['icon'] ); ?></span><div><h3><?php echo esc_html( $mm_c['title'] ); ?></h3><p><?php echo esc_html( $mm_c['text'] ); ?></p></div></div>
        <?php endforeach; ?>
      </div>
    </div>
    <div class="media media--4x3"><?php echo mm_img( mm_field( 'future_image' ), 'large' ); ?></div>
  </div>
</section>
<?php
get_footer();
