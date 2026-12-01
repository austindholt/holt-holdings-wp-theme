<?php
/** @package HoltHoldings */
get_header();
$config = holt_holdings_home_config();
?>
<main id="primary" class="site-main inner-page">
	<?php holt_holdings_page_hero( 'Tools, gear & services', 'Tools & Resources', 'Austin\'s tool and tech storefront, plus a few related services.' ); ?>
	<section class="section section-first">
		<div class="affiliate-disclosure"><strong><?php esc_html_e( 'Affiliate disclosure:', 'holt-holdings' ); ?></strong> <?php esc_html_e( 'As an Amazon Associate I earn from qualifying purchases. Some links may earn Holt Holdings a commission at no extra cost to you.', 'holt-holdings' ); ?></div>
		<?php holt_holdings_resource_cards( $config['resources'] ); ?>
	</section>
	<section class="section"><div class="contact-band"><div><h2>Need a field reference?</h2><p>Explore technical guides and troubleshooting resources in Low Volt Vault.</p></div><div><?php holt_holdings_button_link( holt_holdings_vault_url( '/library', 'resource_library' ), 'Browse the Low Volt Vault library', 'button secondary' ); ?></div></div></section>
</main>
<?php get_footer(); ?>
