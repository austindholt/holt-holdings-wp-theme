<?php
/** @package HoltHoldings */
get_header();
$config = holt_holdings_home_config();
?>
<main id="primary" class="site-main inner-page">
	<?php holt_holdings_page_hero( 'Holt Holdings LLC', 'Digital Products', 'Start with Low Volt Vault for a searchable field library, or browse individual downloads below.' ); ?>
	<section class="section section-first"><?php holt_holdings_product_portals( $config['product_portals'] ); ?></section>
	<section class="section download-catalog"><div class="section-heading"><h2>Individual downloads</h2><p>PDFs, checklists, and other resources sold or shared through Payhip.</p></div><?php holt_holdings_product_catalog( $config['digital_products'] ); ?></section>
	<section class="section"><div class="contact-band"><div><h2><?php esc_html_e( 'Need help with a download?', 'holt-holdings' ); ?></h2><p><?php esc_html_e( 'Product support and general questions are handled through the Holt Holdings contact page.', 'holt-holdings' ); ?></p></div><div><a class="button secondary" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Get Product Support', 'holt-holdings' ); ?></a></div></div></section>
</main>
<?php get_footer(); ?>
