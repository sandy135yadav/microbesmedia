<?php
defined( 'ABSPATH' ) || exit;
get_header();
mm_page_hero( 'Page not found', esc_html( 'The page you are looking for has moved or no longer exists.' ), mm_opt( 'product_hero_image' ) );
?>
<section class="section">
  <div class="container stack-lg">
    <p class="lead">Try the product list, or get in touch and our team will help.</p>
    <div class="btn-row">
      <a class="btn btn--primary" href="<?php echo esc_url( home_url( '/products/' ) ); ?>">Products</a>
      <a class="btn btn--outline" href="<?php echo esc_url( home_url( '/contact-us/' ) ); ?>">Contact Us</a>
    </div>
  </div>
</section>
<?php
get_footer();
