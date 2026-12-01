<?php
/** @package HoltHoldings */
get_header();
$config = holt_holdings_home_config();
?>
<main id="primary" class="site-main inner-page">
	<?php holt_holdings_page_hero( 'Holt Holdings Merch', 'Merch', 'Small-batch hats, shirts, and gear connected to Holt Holdings, Low Volt Holt, and Hands On Idaho.' ); ?>
	<section class="section section-first"><div class="section-heading"><h2>Choose an item</h2><p>Send a request below. We'll confirm availability, options, and pricing before any payment.</p></div><?php holt_holdings_merch_cards( $config['merchandise'] ); ?><?php holt_holdings_merch_form( $config['merchandise'] ); ?></section>
</main>
<?php get_footer(); ?>
