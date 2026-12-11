<?php
/** Blog post card with photo. Args: post (WP_Post). */
defined( 'ABSPATH' ) || exit;
$mm_p = $args['post'];
?>
<a class="card card--link card--media post-card" href="<?php echo esc_url( get_permalink( $mm_p ) ); ?>">
  <?php if ( has_post_thumbnail( $mm_p ) ) : ?><div class="card__img"><?php echo mm_img( get_post_thumbnail_id( $mm_p ), 'mm-card', array( 'alt' => '' ) ); ?></div><?php endif; ?>
  <div class="card__body">
    <div class="post-meta"><?php if ( mm_post_tag( $mm_p->ID ) ) : ?><span class="tag"><?php echo esc_html( mm_post_tag( $mm_p->ID ) ); ?></span><?php endif; ?><time datetime="<?php echo esc_attr( get_the_date( 'Y-m-d', $mm_p ) ); ?>"><?php echo esc_html( mm_date( $mm_p ) ); ?></time></div>
    <h3><?php echo esc_html( get_the_title( $mm_p ) ); ?></h3>
    <span class="link-arrow">Read More</span>
  </div>
</a>
