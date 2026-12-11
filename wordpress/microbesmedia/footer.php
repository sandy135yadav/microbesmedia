<?php defined( 'ABSPATH' ) || exit; ?>
</main>
<?php get_template_part( 'template-parts/appointment-band' ); ?>
<footer class="site-footer">
  <div class="container">
    <div class="footer-grid">
      <div class="footer-brand">
        <a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">
          <img class="brand__logo" src="<?php echo esc_url( mm_logo_url( true ) ); ?>" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>" width="133" height="44" loading="lazy">
        </a>
        <p><?php echo esc_html( mm_opt( 'footer_tagline' ) ); ?></p>
      </div>
      <?php
      foreach ( array( 'footer_quick', 'footer_other' ) as $mm_loc ) :
        $mm_menus = get_nav_menu_locations();
        $mm_menu  = ! empty( $mm_menus[ $mm_loc ] ) ? wp_get_nav_menu_object( $mm_menus[ $mm_loc ] ) : null;
        if ( ! $mm_menu ) {
          continue;
        }
        ?>
      <div>
        <h3><?php echo esc_html( $mm_menu->name ); ?></h3>
        <ul>
          <?php mm_menu( $mm_loc ); ?>
        </ul>
      </div>
      <?php endforeach; ?>
      <div>
        <h3>Contact Info</h3>
        <ul class="contact-list">
          <?php if ( mm_opt( 'address' ) ) : ?><li><?php echo mm_icon( 'pin' ); ?><span><?php echo esc_html( mm_opt( 'address' ) ); ?></span></li><?php endif; ?>
          <?php if ( mm_phones() ) : ?><li><?php echo mm_icon( 'phone' ); ?><span><?php echo mm_phone_links(); ?></span></li><?php endif; ?>
          <li><?php echo mm_icon( 'mail' ); ?><a href="mailto:<?php echo esc_attr( antispambot( mm_email() ) ); ?>"><?php echo esc_html( antispambot( mm_email() ) ); ?></a></li>
          <?php if ( mm_opt( 'hours' ) ) : ?><li><?php echo mm_icon( 'clock' ); ?><span><?php echo esc_html( mm_opt( 'hours' ) ); ?></span></li><?php endif; ?>
        </ul>
      </div>
    </div>
    <div class="footer-bottom">
      <span><?php echo esc_html( str_replace( '{year}', wp_date( 'Y' ), mm_opt( 'copyright', 'Copyright © {year} Microbes Media' ) ) ); ?></span>
    </div>
  </div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
