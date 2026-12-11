<?php
/**
 * Template Name: Contact
 */
defined( 'ABSPATH' ) || exit;
get_header();
get_template_part( 'template-parts/inner-hero' );
?>
<section class="section">
  <div class="container">
    <div class="grid grid-2" style="gap: var(--sp-7); align-items: start">
      <div class="stack-lg">
        <div class="stack">
          <h2><?php echo esc_html( mm_field( 'heading', null, 'Get In Touch' ) ); ?></h2>
        </div>
        <div class="contact-cards">
          <div class="contact-card">
            <span class="card__icon"><?php echo mm_icon( 'mail' ); ?></span>
            <div><h3>Email Us</h3><a href="mailto:<?php echo esc_attr( antispambot( mm_email() ) ); ?>"><?php echo esc_html( antispambot( mm_email() ) ); ?></a></div>
          </div>
          <?php if ( mm_phones() ) : ?>
          <div class="contact-card">
            <span class="card__icon"><?php echo mm_icon( 'phone' ); ?></span>
            <div><h3>Call Us</h3><?php echo mm_phone_links( '' ); ?></div>
          </div>
          <?php endif; ?>
          <?php if ( mm_opt( 'address_full' ) ) : ?>
          <div class="contact-card">
            <span class="card__icon"><?php echo mm_icon( 'pin' ); ?></span>
            <div><h3>Our Office</h3><p><?php echo esc_html( mm_opt( 'address_full' ) ); ?></p></div>
          </div>
          <?php endif; ?>
          <?php if ( mm_field( 'support_title' ) ) : ?>
          <div class="contact-card">
            <span class="card__icon"><?php echo mm_icon( 'support' ); ?></span>
            <div><h3><?php echo esc_html( mm_field( 'support_title' ) ); ?></h3><p><?php echo esc_html( mm_field( 'support_text' ) ); ?></p></div>
          </div>
          <?php endif; ?>
        </div>
      </div>
      <div class="card" style="height:auto">
        <h2 style="font-size: var(--fs-lg)"><?php echo esc_html( mm_field( 'form_title', null, 'Send us a message' ) ); ?></h2>
        <?php mm_enquiry_form( 'contact' ); ?>
      </div>
    </div>
  </div>
</section>
<?php
get_footer();
