<?php
/**
 * Home page. Every text, photo and card comes from the "Home page" fields on the page set as the
 * front page (Settings > Reading); contact details come from Site Settings.
 */
defined( 'ABSPATH' ) || exit;
get_header();
$mm_id     = get_queried_object_id();
$mm_slides = mm_rows( 'slides', $mm_id );
?>
<?php if ( $mm_slides ) : ?>
<section class="hero" data-slider aria-roledescription="carousel" aria-label="Highlights">
  <div class="hero__track">
    <?php foreach ( $mm_slides as $mm_i => $mm_s ) : ?>
    <div class="hero__slide<?php echo 0 === $mm_i ? ' is-active' : ''; ?>" aria-roledescription="slide" aria-label="<?php echo esc_attr( ( $mm_i + 1 ) . ' of ' . count( $mm_slides ) ); ?>">
      <div class="container hero__grid">
        <div class="hero__photo"><?php echo mm_img( $mm_s['image'], 'large', 0 === $mm_i ? array( 'fetchpriority' => 'high', 'loading' => 'eager' ) : array() ); ?></div>
        <div class="hero__text">
          <?php if ( $mm_s['eyebrow'] ) : ?><span class="eyebrow"><?php echo esc_html( $mm_s['eyebrow'] ); ?></span><?php endif; ?>
          <?php printf( '<%1$s>%2$s</%1$s>', 0 === $mm_i ? 'h1' : 'h2', esc_html( $mm_s['heading'] ) ); ?>
          <?php if ( $mm_s['text'] ) : ?><p><?php echo esc_html( $mm_s['text'] ); ?></p><?php endif; ?>
          <div class="btn-row">
            <?php echo mm_link( $mm_s['button_1'], 'btn btn--light' ) . mm_link( $mm_s['button_2'], 'btn btn--ghost-light' ); ?>
          </div>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
  <?php if ( count( $mm_slides ) > 1 ) : ?>
  <div class="hero__controls">
    <div class="container">
      <div class="hero__dots">
        <?php foreach ( $mm_slides as $mm_i => $mm_s ) : ?>
        <button class="hero__dot" type="button" aria-label="Show slide <?php echo (int) $mm_i + 1; ?>"<?php echo 0 === $mm_i ? ' aria-current="true"' : ''; ?>></button>
        <?php endforeach; ?>
      </div>
      <div class="hero__arrows">
        <button class="hero__arrow" type="button" data-prev aria-label="Previous slide"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M15 18l-6-6 6-6"/></svg></button>
        <button class="hero__arrow" type="button" data-next aria-label="Next slide"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M9 18l6-6-6-6"/></svg></button>
      </div>
    </div>
  </div>
  <?php endif; ?>
</section>
<?php endif; ?>

<?php get_template_part( 'template-parts/partners' ); ?>

<section class="section">
  <div class="container split split--wide-text">
    <div class="stack-lg">
      <div class="stack">
        <span class="eyebrow"><?php echo esc_html( mm_field( 'about_eyebrow' ) ); ?></span>
        <h2><?php echo esc_html( mm_field( 'about_heading' ) ); ?></h2>
      </div>
      <div class="stack">
        <?php if ( mm_field( 'about_lead' ) ) : ?><p class="lead"><?php echo esc_html( mm_field( 'about_lead' ) ); ?></p><?php endif; ?>
        <?php echo wp_kses_post( mm_field( 'about_text' ) ); ?>
      </div>
      <div class="btn-row">
        <?php echo mm_link( mm_field( 'about_button' ), 'btn btn--primary' ); ?>
      </div>
    </div>
    <div class="media media--4x3">
      <?php echo mm_img( mm_field( 'about_image' ), 'large' ); ?>
    </div>
  </div>
</section>

<section class="section section--surface" id="categories">
  <div class="container">
    <div class="section-head section-head--split">
      <div>
        <h2><?php echo esc_html( mm_field( 'products_heading' ) ); ?></h2>
      </div>
      <?php echo mm_link( mm_field( 'products_link' ), 'link-arrow' ); ?>
    </div>
    <div class="grid grid-3 cat-grid">
      <?php foreach ( mm_rows( 'categories', $mm_id ) as $mm_c ) : ?>
      <a class="card card--link card--media" href="<?php echo esc_url( mm_resolve_url( $mm_c['link']['url'] ?? '/products/' ) ); ?>">
        <div class="card__img"><?php echo mm_img( $mm_c['image'], 'mm-card', array( 'alt' => '' ) ); ?></div>
        <div class="card__body"><h3><?php echo esc_html( $mm_c['title'] ); ?></h3><?php if ( $mm_c['text'] ) : ?><p><?php echo esc_html( $mm_c['text'] ); ?></p><?php endif; ?><span class="link-arrow"><?php echo esc_html( ! empty( $mm_c['link']['title'] ) ? $mm_c['link']['title'] : 'Read More' ); ?></span></div>
      </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section" id="enquiry">
  <div class="container">
    <div class="cta-panel">
      <div class="cta-panel__info">
        <div class="stack">
          <span class="eyebrow"><?php echo esc_html( mm_field( 'enquiry_eyebrow' ) ); ?></span>
          <h2><?php echo esc_html( mm_field( 'enquiry_heading' ) ); ?></h2>
          <p><?php echo esc_html( mm_field( 'enquiry_text' ) ); ?></p>
        </div>
        <ul class="cta-contacts">
          <?php if ( mm_phones() ) : ?><li><span class="cta-contacts__icon"><?php echo mm_icon( 'phone' ); ?></span><div><small>Call Us</small><span><?php echo mm_phone_links(); ?></span></div></li><?php endif; ?>
          <li><span class="cta-contacts__icon"><?php echo mm_icon( 'mail' ); ?></span><div><small>Email Us</small><a href="mailto:<?php echo esc_attr( antispambot( mm_email() ) ); ?>"><?php echo esc_html( antispambot( mm_email() ) ); ?></a></div></li>
          <?php if ( mm_opt( 'address_full' ) ) : ?><li><span class="cta-contacts__icon"><?php echo mm_icon( 'pin' ); ?></span><div><small>Our Office</small><span><?php echo esc_html( mm_opt( 'address_full' ) ); ?></span></div></li><?php endif; ?>
          <?php if ( mm_opt( 'hours' ) ) : ?><li><span class="cta-contacts__icon"><?php echo mm_icon( 'clock' ); ?></span><div><small>Working Hours</small><span><?php echo esc_html( mm_opt( 'hours' ) ); ?></span></div></li><?php endif; ?>
        </ul>
      </div>
      <div class="cta-panel__form">
        <h3><?php echo esc_html( mm_field( 'enquiry_form_title', null, 'Send us a message' ) ); ?></h3>
        <?php mm_enquiry_form( 'home' ); ?>
      </div>
    </div>
  </div>
</section>

<section class="section section--brand why">
  <div class="container why__grid">
    <div class="why__intro">
      <span class="why__badge"><?php echo mm_icon( 'check-shield' ); ?></span>
      <span class="eyebrow"><?php echo esc_html( mm_field( 'why_eyebrow' ) ); ?></span>
      <h2><?php echo esc_html( mm_field( 'why_heading' ) ); ?></h2>
      <p class="lead"><?php echo esc_html( mm_field( 'why_lead' ) ); ?></p>
      <div class="btn-row"><?php echo mm_link( mm_field( 'why_button' ), 'btn btn--light' ); ?></div>
    </div>
    <div class="why__cards">
      <?php foreach ( mm_rows( 'why_cards', $mm_id ) as $mm_c ) : ?>
      <div class="why-card"><span class="card__icon"><?php echo mm_icon( $mm_c['icon'] ); ?></span><h3><?php echo esc_html( $mm_c['title'] ); ?></h3><p><?php echo esc_html( $mm_c['text'] ); ?></p></div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php get_template_part( 'template-parts/testimonials' ); ?>

<?php
$mm_count = (int) mm_field( 'blog_count', null, 3 );
$mm_posts = $mm_count ? get_posts( array( 'posts_per_page' => $mm_count, 'no_found_rows' => true ) ) : array();
if ( $mm_posts ) :
	?>
<section class="section">
  <div class="container">
    <div class="section-head">
      <span class="eyebrow"><?php echo esc_html( mm_field( 'blog_eyebrow' ) ); ?></span>
      <h2><?php echo esc_html( mm_field( 'blog_heading' ) ); ?></h2>
    </div>
    <div class="grid grid-3">
      <?php foreach ( $mm_posts as $mm_p ) { get_template_part( 'template-parts/post-card', null, array( 'post' => $mm_p ) ); } ?>
    </div>
  </div>
</section>
<?php endif; ?>
<?php
get_footer();
