<?php
/**
 * Inner-page header band. Args: title, sub_html (escaped HTML), image (attachment ID), crumbs.
 */
defined( 'ABSPATH' ) || exit;
$mm_title = $args['title'];
$mm_crumb = mb_strlen( $mm_title ) < 40 ? $mm_title : mb_substr( $mm_title, 0, 38 ) . '…';
?>
<section class="page-hero page-hero--image">
  <?php echo mm_img( $args['image'], 'mm-hero', array( 'class' => 'page-hero__bg', 'alt' => '', 'fetchpriority' => 'high', 'loading' => 'eager', 'sizes' => '100vw' ) ); ?>
  <div class="container"><div class="inner">
    <ol class="breadcrumb">
      <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a></li>
      <?php foreach ( $args['crumbs'] as $mm_c ) : ?>
      <li><a href="<?php echo esc_url( $mm_c[0] ); ?>"><?php echo esc_html( $mm_c[1] ); ?></a></li>
      <?php endforeach; ?>
      <li aria-current="page"><?php echo esc_html( $mm_crumb ); ?></li>
    </ol>
    <h1><?php echo esc_html( $mm_title ); ?></h1>
    <?php if ( $args['sub_html'] ) : ?><p class="page-hero__sub"><?php echo $args['sub_html']; // Escaped by the caller. ?></p><?php endif; ?>
  </div></div>
</section>
