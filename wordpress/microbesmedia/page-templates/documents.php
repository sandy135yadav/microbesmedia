<?php
/**
 * Template Name: Documents
 * Certificates of Analysis (searchable) + brochure + every product data sheet.
 */
defined( 'ABSPATH' ) || exit;
get_header();
get_template_part( 'template-parts/inner-hero' );

$mm_coa = array();
foreach ( get_posts( array( 'post_type' => 'document', 'posts_per_page' => -1, 'no_found_rows' => true ) ) as $mm_d ) {
	$mm_pdf = mm_field( 'pdf', $mm_d->ID );
	if ( empty( $mm_pdf['url'] ) ) {
		continue;
	}
	$mm_coa[] = array( 'title' => html_entity_decode( get_the_title( $mm_d ) ), 'lot' => (string) mm_field( 'lot', $mm_d->ID ), 'url' => $mm_pdf['url'] );
}
$mm_sheets = array_filter( mm_products(), fn( $p ) => mm_datasheet_url( $p->ID ) );
?>
<section class="section">
  <div class="container">
    <div class="grid grid-2" style="gap: var(--sp-7); align-items: start">
      <div class="stack-lg">
        <div class="stack">
          <h2><?php echo esc_html( mm_field( 'coa_heading', null, 'Certificates of Analysis' ) ); ?></h2>
          <p class="muted"><?php echo esc_html( mm_field( 'coa_text' ) ); ?></p>
        </div>
        <form class="doc-search" data-doc-search role="search">
          <label class="search">
            <span class="visually-hidden">Document title or lot number</span>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/></svg>
            <input id="coa-query" type="search" placeholder="Document title or lot number" autocomplete="off">
          </label>
          <button class="btn btn--primary" type="submit">Search</button>
        </form>
        <div class="doc-result" data-doc-result hidden aria-live="polite"></div>
      </div>
      <?php if ( mm_brochure_url() ) : ?>
      <div class="card" style="height:auto">
        <span class="card__icon"><?php echo mm_icon( 'doc' ); ?></span>
        <h3><?php echo esc_html( mm_field( 'brochure_title' ) ); ?></h3>
        <div class="btn-row"><a class="btn btn--primary" href="<?php echo esc_url( mm_brochure_url() ); ?>" target="_blank" rel="noopener"><?php echo mm_icon( 'download' ) . esc_html( mm_opt( 'brochure_label', 'Download Brochure' ) ); ?></a></div>
      </div>
      <?php endif; ?>
    </div>
  </div>
</section>

<section class="section section--surface" id="data-sheets">
  <div class="container">
    <div class="section-head">
      <h2><?php echo esc_html( mm_field( 'sheets_heading', null, 'Product Data Sheets' ) ); ?></h2>
    </div>
    <div class="product-tools">
      <label class="search">
        <span class="visually-hidden">Search data sheets</span>
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/></svg>
        <input id="datasheet-filter" type="search" placeholder="Search code or name, e.g. M200" data-list-filter="datasheets" autocomplete="off">
      </label>
      <span class="result-count" data-list-count="datasheets" aria-live="polite"><?php echo esc_html( count( $mm_sheets ) . ' data sheets' ); ?></span>
    </div>
    <ul class="doc-list" style="background: var(--bg)" data-list="datasheets">
      <?php
      foreach ( $mm_sheets as $mm_p ) :
        $mm_code = mm_field( 'code', $mm_p->ID );
        $mm_name = get_the_title( $mm_p );
        ?>
      <li data-list-row data-search="<?php echo esc_attr( strtolower( $mm_code . ' ' . $mm_name ) ); ?>"><span class="doc-name"><?php echo mm_icon( 'doc' ); ?><span><span class="code"><?php echo esc_html( $mm_code ); ?></span> <?php echo esc_html( $mm_name ); ?></span></span><a class="btn btn--outline btn--sm" href="<?php echo esc_url( mm_datasheet_url( $mm_p->ID ) ); ?>" target="_blank" rel="noopener" aria-label="<?php echo esc_attr( 'Download data sheet for ' . $mm_name ); ?>"><?php echo mm_icon( 'download' ); ?>Download</a></li>
      <?php endforeach; ?>
    </ul>
    <p class="empty" data-list-empty="datasheets" hidden>No data sheet matches your search. Email <?php echo esc_html( antispambot( mm_email() ) ); ?> and we will send it to you.</p>
  </div>
</section>

<script type="application/json" id="coa-data"><?php echo wp_json_encode( $mm_coa, JSON_HEX_TAG | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ); ?></script>
<?php
get_footer();
