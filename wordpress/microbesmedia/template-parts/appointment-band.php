<?php
defined( 'ABSPATH' ) || exit;
$mm_phones = mm_phones();
?>
<section class="appointment" aria-labelledby="appt-title">
  <div class="container">
    <div class="text">
      <h2 id="appt-title"><?php echo esc_html( mm_opt( 'appt_heading', 'Make an Appointment' ) ); ?></h2>
      <p><?php echo esc_html( mm_opt( 'appt_text' ) ); ?></p>
    </div>
    <div class="btn-row">
      <?php if ( $mm_phones ) : ?>
      <a class="btn btn--light" href="<?php echo esc_attr( mm_tel( $mm_phones[0] ) ); ?>"><?php echo mm_icon( 'phone' ) . esc_html( str_replace( '-', ' ', $mm_phones[0] ) ); ?></a>
      <?php endif; ?>
      <?php echo mm_link( mm_opt( 'appt_button' ), 'btn btn--ghost-light' ); ?>
    </div>
  </div>
</section>
