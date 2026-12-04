<?php
/** @package HoltHoldings */
get_header();
$config = holt_holdings_home_config();
?>
<main id="primary" class="site-main inner-page resources-page">
	<?php holt_holdings_page_hero( 'Tools, gear & services', 'Tools & Resources', 'Field resources, individual guides and Austin\'s recommended gear.' ); ?>
	<section class="section section-first"><div class="resource-feature"><div><span class="eyebrow">Field library · A Holt Holdings product</span><h2>Low Volt Vault</h2><p>Explore technical guides and troubleshooting resources in Low Volt Vault.</p></div><div><?php holt_holdings_button_link( holt_holdings_vault_url( '/library', 'resource_library' ), 'Browse the Low Volt Vault library', 'button' ); ?></div></div></section>
	<section class="section resource-directory">
        <div class="section-heading"><span class="eyebrow">Elsewhere</span><h2>Gear & shopping links</h2></div>
		<div class="affiliate-disclosure"><strong><?php esc_html_e( 'Affiliate disclosure:', 'holt-holdings' ); ?></strong> <?php esc_html_e( 'As an Amazon Associate I earn from qualifying purchases. Some links may earn Holt Holdings a commission at no extra cost to you.', 'holt-holdings' ); ?></div>
		<?php holt_holdings_resource_cards( $config['resources'] ); ?>
		<div class="resource-row"><div><h3>Austin’s Links</h3><p>Browse shopping categories, Amazon services and memberships in the links hub.</p></div><a class="text-link" href="<?php echo esc_url( home_url( '/links/' ) ); ?>" data-track="internal-link" data-link-category="navigation" data-link-group="resources" data-link-placement="resources_links_hub" data-link-label="Browse all links">Browse all links →</a></div>
		<div class="resource-row"><div><h3>Individual downloads</h3><p>PDF field guides, checklists and other resources.</p></div><a class="text-link" href="<?php echo esc_url( home_url( '/digital-products/' ) ); ?>">Browse downloads →</a></div>
	</section>

</main>
<?php get_footer(); ?>
