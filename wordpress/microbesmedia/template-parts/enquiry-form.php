<?php
/**
 * Enquiry form. Args: fid (id prefix), dark (bool).
 * Sent by assets/js/main.js to the theme's own handler (inc/enquiry.php); works without JavaScript too.
 */
defined( 'ABSPATH' ) || exit;
$mm_fid      = $args['fid'];
$mm_dark     = ! empty( $args['dark'] );
$mm_endpoint = rest_url( 'microbesmedia/v1/enquiry' );
$mm_ts_key   = mm_opt( 'turnstile_site' );
?>
<form class="form<?php echo $mm_dark ? ' form--dark' : ''; ?>" data-enquiry data-endpoint="<?php echo esc_url( $mm_endpoint ); ?>" action="<?php echo esc_url( $mm_endpoint ); ?>" method="post" novalidate>
  <input type="text" name="_honey" tabindex="-1" autocomplete="off" aria-hidden="true" style="position:absolute;left:-9999px">
  <input type="hidden" name="_page" value="<?php echo esc_attr( mm_current_url() ? mm_current_url() : home_url( add_query_arg( array() ) ) ); ?>">
  <div class="form__row">
    <div class="field"><label for="<?php echo esc_attr( $mm_fid ); ?>-name">Your name</label><input id="<?php echo esc_attr( $mm_fid ); ?>-name" name="name" type="text" autocomplete="name" required maxlength="120"></div>
    <div class="field"><label for="<?php echo esc_attr( $mm_fid ); ?>-email">Your email</label><input id="<?php echo esc_attr( $mm_fid ); ?>-email" name="email" type="email" autocomplete="email" required maxlength="160"></div>
  </div>
  <div class="field"><label for="<?php echo esc_attr( $mm_fid ); ?>-subject">Subject</label><input id="<?php echo esc_attr( $mm_fid ); ?>-subject" name="subject" type="text" required maxlength="200"></div>
  <div class="field"><label for="<?php echo esc_attr( $mm_fid ); ?>-message">Your message <span class="opt">(optional)</span></label><textarea id="<?php echo esc_attr( $mm_fid ); ?>-message" name="message" rows="4" maxlength="5000"></textarea></div>
  <?php if ( $mm_ts_key ) : ?>
  <div class="cf-turnstile" data-sitekey="<?php echo esc_attr( $mm_ts_key ); ?>"<?php echo $mm_dark ? ' data-theme="dark"' : ''; ?>></div>
  <?php endif; ?>
  <div><button class="btn <?php echo $mm_dark ? 'btn--light' : 'btn--primary'; ?>" type="submit">Submit</button></div>
  <p class="form__status" role="status"<?php echo isset( $_GET['enquiry'] ) ? '' : ' hidden'; ?>><?php
	if ( isset( $_GET['enquiry'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification -- display only.
		echo 'sent' === $_GET['enquiry'] ? esc_html( mm_opt( 'form_success', 'Thank you. Your message has been sent. Our team will be in touch soon.' ) ) : esc_html( 'Your message could not be sent. Please email ' . mm_email() . '.' );
	}
	?></p>
</form>
