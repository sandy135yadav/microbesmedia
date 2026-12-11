<?php
/** Products page intro, from the fields of the page using the Products template. Args: page (ID). */
defined( 'ABSPATH' ) || exit;
$mm_id = $args['page'];
?>
<section class="section">
  <div class="container stack-lg">
    <div class="split split--wide-text">
    <div class="stack-lg">
      <div class="stack">
        <span class="eyebrow"><?php echo esc_html( mm_field( 'intro_eyebrow', $mm_id ) ); ?></span>
        <h2><?php echo esc_html( mm_field( 'intro_heading', $mm_id ) ); ?></h2>
      </div>
      <div class="stack">
        <?php echo wp_kses_post( mm_field( 'intro_text', $mm_id ) ); ?>
      </div>
    </div>
    <div class="media media--4x3">
      <?php echo mm_img( mm_field( 'intro_image', $mm_id ), 'large' ); ?>
    </div>
    </div>
    <?php $mm_hl = mm_rows( 'highlights', $mm_id ); if ( $mm_hl ) : ?>
    <ul class="cat-highlights">
      <?php foreach ( $mm_hl as $mm_c ) : ?>
      <li class="card">
        <span class="card__icon"><?php echo mm_icon( 'check' ); ?></span>
        <h3><?php echo esc_html( $mm_c['title'] ); ?></h3>
        <p><?php echo esc_html( $mm_c['text'] ); ?></p>
      </li>
      <?php endforeach; ?>
    </ul>
    <?php endif; ?>
  </div>
</section>
