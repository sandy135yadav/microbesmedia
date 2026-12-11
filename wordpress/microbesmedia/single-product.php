<?php
/** Product page (/product/<slug>/). */
defined( 'ABSPATH' ) || exit;
get_header();
$mm_id    = get_queried_object_id();
$mm_code  = mm_field( 'code' );
$mm_pack  = mm_field( 'pack' );
$mm_group = mm_product_group( $mm_id );
$mm_gname = $mm_group ? $mm_group->name : '';
$mm_pdf   = mm_datasheet_url( $mm_id );
$mm_refs  = array_filter( (array) mm_field( 'refs', null, array() ) );

mm_page_hero(
	get_the_title(),
	'<span class="code code--light">CATALOGUE NUMBER: ' . esc_html( $mm_code ) . '</span>' . ( $mm_pack ? ' · ' . esc_html( $mm_pack ) : '' ),
	mm_opt( 'product_hero_image' ),
	array( array( home_url( '/products/' ), 'Products' ) )
);

// Related: up to 3 products of the same format, nearest in catalogue order.
$mm_related = array();
if ( $mm_group ) {
	$mm_all   = mm_products( array( 'tax_query' => array( array( 'taxonomy' => 'product_group', 'terms' => $mm_group->term_id ) ) ) );
	$mm_ids   = wp_list_pluck( $mm_all, 'ID' );
	$mm_pos   = array_search( $mm_id, $mm_ids, true );
	$mm_other = array_filter( $mm_all, fn( $p ) => $p->ID !== $mm_id );
	usort( $mm_other, fn( $a, $b ) => abs( array_search( $a->ID, $mm_ids, true ) - $mm_pos ) <=> abs( array_search( $b->ID, $mm_ids, true ) - $mm_pos ) );
	$mm_related = array_slice( $mm_other, 0, 3 );
}
?>
<section class="section">
  <div class="container product">
    <div class="stack-lg">
      <?php if ( mm_field( 'description' ) && ! $mm_refs ) : ?><div class="prose"><?php echo wp_kses_post( mm_field( 'description' ) ); ?></div><?php endif; ?>
      <?php if ( $mm_refs ) : ?>
      <div class="stack"><h3 style="font-size:var(--fs-base)">For more details: Refer Product Codes</h3><div class="refs">
        <?php foreach ( $mm_refs as $mm_r ) : ?><a class="pill" href="<?php echo esc_url( get_permalink( $mm_r ) ); ?>"><span class="code"><?php echo esc_html( mm_field( 'code', $mm_r ) ); ?></span><?php echo esc_html( get_the_title( $mm_r ) ); ?></a><?php endforeach; ?>
      </div></div>
      <?php endif; ?>
    </div>
    <aside class="spec" aria-label="Product details">
      <dl>
        <dt>Catalogue Number</dt><dd><span class="code"><?php echo esc_html( $mm_code ); ?></span></dd>
        <?php if ( $mm_gname ) : ?><dt>Format</dt><dd><?php echo esc_html( $mm_gname ); ?></dd><?php endif; ?>
        <?php if ( $mm_pack ) : ?><dt>Pack size</dt><dd><?php echo esc_html( $mm_pack ); ?></dd><?php endif; ?>
      </dl>
      <hr>
      <?php if ( $mm_pdf ) : ?>
      <a class="btn btn--primary btn--block" href="<?php echo esc_url( $mm_pdf ); ?>" target="_blank" rel="noopener"><?php echo mm_icon( 'download' ); ?>Download Data Sheet</a>
      <?php else : ?>
      <p class="muted" style="font-size:var(--fs-sm)">Data sheet available on request.</p>
      <?php endif; ?>
      <a class="btn btn--outline btn--block" href="<?php echo esc_url( home_url( '/contact-us/' ) ); ?>">Request a quote</a>
    </aside>
  </div>
</section>
<?php if ( $mm_related ) : ?>
<section class="section section--surface section--tight">
  <div class="container">
    <div class="section-head section-head--split" style="margin-bottom: var(--sp-5)">
      <div><h2 style="font-size: var(--fs-xl)">More in <?php echo esc_html( $mm_gname ); ?></h2></div>
      <a class="link-arrow" href="<?php echo esc_url( home_url( '/products/' ) ); ?>">All products</a>
    </div>
    <div class="grid grid-3">
      <?php foreach ( $mm_related as $mm_q ) : ?>
      <a class="card card--link" href="<?php echo esc_url( get_permalink( $mm_q ) ); ?>"><span class="code"><?php echo esc_html( mm_field( 'code', $mm_q->ID ) ); ?></span><h3><?php echo esc_html( get_the_title( $mm_q ) ); ?></h3><p><?php echo esc_html( mm_field( 'pack', $mm_q->ID ) ); ?></p><span class="link-arrow">See more</span></a>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>
<?php
get_footer();
