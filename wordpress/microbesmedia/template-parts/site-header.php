<?php
defined( 'ABSPATH' ) || exit;
$mm_brochure = mm_brochure_url();
$mm_label    = mm_opt( 'brochure_label', 'Download Brochure' );
?>
<header class="site-header">
  <div class="container site-header__inner">
    <a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>, home">
      <img class="brand__logo" src="<?php echo esc_url( mm_logo_url() ); ?>" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>" width="139" height="46">
    </a>
    <nav class="nav" aria-label="Main">
      <ul class="nav__list">
        <?php mm_menu( 'primary', 'nav__link' ); ?>
      </ul>
    </nav>
    <div class="header-actions">
      <?php if ( $mm_brochure ) : ?>
      <a class="btn btn--primary btn--sm" href="<?php echo esc_url( $mm_brochure ); ?>" target="_blank" rel="noopener"><?php echo mm_icon( 'download' ) . esc_html( $mm_label ); ?></a>
      <?php endif; ?>
      <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="mobile-nav" aria-label="Open menu">
        <svg class="icon-open" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
        <svg class="icon-close" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg>
      </button>
    </div>
  </div>
  <div class="mobile-nav" id="mobile-nav">
    <div class="container">
      <ul>
        <?php mm_menu( 'primary' ); ?>
      </ul>
      <?php if ( $mm_brochure ) : ?>
      <a class="btn btn--primary btn--block" href="<?php echo esc_url( $mm_brochure ); ?>" target="_blank" rel="noopener"><?php echo mm_icon( 'download' ) . esc_html( $mm_label ); ?></a>
      <?php endif; ?>
    </div>
  </div>
</header>
