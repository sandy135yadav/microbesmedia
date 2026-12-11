<?php
/** Partner logo strip (home). Hidden until switched on in Site Settings with logos added. */
defined( 'ABSPATH' ) || exit;
$mm_logos = mm_opt( 'partners', array() );
if ( ! mm_opt( 'show_partners' ) || ! $mm_logos ) {
	return;
}
?>
<section class="logos" aria-label="Our partners"><div class="logos__viewport"><div class="logos__track">
  <?php foreach ( array( false, true ) as $mm_dupe ) : foreach ( $mm_logos as $mm_id ) : ?>
    <?php echo mm_img( $mm_id, 'medium', $mm_dupe ? array( 'alt' => '', 'aria-hidden' => 'true' ) : array( 'alt' => mm_alt( $mm_id, 'Partner logo' ) ) ); ?>
  <?php endforeach; endforeach; ?>
</div></div></section>
