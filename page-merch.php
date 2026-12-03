<?php
/** @package HoltHoldings */
get_header();
$config = holt_holdings_home_config();
?>
<main id="primary" class="site-main inner-page merch-page">
	<?php holt_holdings_page_hero( 'Holt Holdings Merch', 'Merchandise', 'Hats, shirts, and small-batch gear from Holt Holdings and its projects.' ); ?>
	<section class="section section-first"><div class="catalog-opening"><div><span class="eyebrow">The collection</span><h2>Choose an item</h2><p>We confirm availability, options, and pricing before payment.</p></div><a class="text-link" href="#merch-order">Go to the request form <span aria-hidden="true">↓</span></a></div><?php holt_holdings_merch_cards( $config['merchandise'] ); ?><?php holt_holdings_merch_form( $config['merchandise'] ); ?></section>
</main>
<?php get_footer(); ?>
