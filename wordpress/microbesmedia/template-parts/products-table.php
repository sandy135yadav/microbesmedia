<?php
/** Searchable product table, grouped by format. Args: heading. */
defined( 'ABSPATH' ) || exit;
$mm_products = mm_products();
$mm_groups   = get_terms( array( 'taxonomy' => 'product_group', 'hide_empty' => true ) );
if ( ! is_wp_error( $mm_groups ) ) {
	usort( $mm_groups, fn( $a, $b ) => (int) get_term_meta( $a->term_id, 'order', true ) <=> (int) get_term_meta( $b->term_id, 'order', true ) );
}
$mm_by_group = array();
foreach ( $mm_products as $mm_p ) {
	$mm_g = mm_product_group( $mm_p->ID );
	$mm_by_group[ $mm_g ? $mm_g->term_id : 0 ][] = $mm_p;
}
?>
<section class="section section--surface" id="all-products">
  <div class="container">
    <div class="section-head">
      <h2><?php echo esc_html( $args['heading'] ?? 'All products' ); ?></h2>
    </div>
    <div class="product-tools">
      <label class="search">
        <span class="visually-hidden">Search products</span>
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/></svg>
        <input id="product-filter" type="search" placeholder="Search code or name, e.g. M200" data-product-filter autocomplete="off">
      </label>
      <span class="result-count" data-result-count aria-live="polite"><?php echo esc_html( count( $mm_products ) . ' products' ); ?></span>
    </div>
    <div class="ptable-wrap">
      <table class="ptable">
        <thead>
          <tr><th scope="col">Code</th><th scope="col">Product Name</th><th scope="col">Pack Size</th><th scope="col"><span class="visually-hidden">Details</span></th></tr>
        </thead>
        <tbody>
          <?php
          foreach ( array_merge( is_wp_error( $mm_groups ) ? array() : $mm_groups, array( null ) ) as $mm_g ) :
            $mm_list = $mm_by_group[ $mm_g ? $mm_g->term_id : 0 ] ?? array();
            if ( ! $mm_list ) {
              continue;
            }
            $mm_slug = $mm_g ? $mm_g->slug : 'other';
            ?>
          <tr class="group-row" data-group-row data-group="<?php echo esc_attr( $mm_slug ); ?>"><th colspan="4" scope="colgroup"><?php echo esc_html( $mm_g ? $mm_g->name : 'Other' ); ?></th></tr>
            <?php
            foreach ( $mm_list as $mm_p ) :
              $mm_code = mm_field( 'code', $mm_p->ID );
              $mm_name = get_the_title( $mm_p );
              ?>
          <tr class="prow" data-product-row data-group="<?php echo esc_attr( $mm_slug ); ?>" data-search="<?php echo esc_attr( strtolower( $mm_code . ' ' . $mm_name . ' ' . ( $mm_g ? $mm_g->name : '' ) ) ); ?>"><td class="pcode"><span class="code"><?php echo esc_html( $mm_code ); ?></span></td><td class="pname"><?php echo esc_html( $mm_name ); ?></td><td class="pack"><?php echo esc_html( mm_field( 'pack', $mm_p->ID ) ); ?></td><td class="more"><a class="btn btn--outline btn--sm" href="<?php echo esc_url( get_permalink( $mm_p ) ); ?>" aria-label="<?php echo esc_attr( 'See more about ' . $mm_name ); ?>">See More</a></td></tr>
            <?php endforeach; ?>
          <?php endforeach; ?>
        </tbody>
      </table>
      <p class="empty" data-empty hidden>No products match your search. Try a product code such as M100, or <a href="<?php echo esc_url( home_url( '/contact-us/' ) ); ?>">ask our team</a>.</p>
    </div>
  </div>
</section>
