<?php
/** Helpful recovery for missing URLs; WordPress retains the HTTP 404 status. @package HoltHoldings */
get_header();
?>
<main id="primary" class="site-main inner-page">
	<?php holt_holdings_page_hero( 'Holt Holdings LLC', 'Page not found', 'This address may be out of date, or the page may have moved.' ); ?>
	<section class="section section-first">
		<div class="section-actions"><a class="button" href="<?php echo esc_url( home_url( '/' ) ); ?>">Return to Holt Holdings</a><a class="text-link" href="<?php echo esc_url( home_url( '/businesses-projects/' ) ); ?>">Explore our ventures <span aria-hidden="true">→</span></a></div>
		<div class="recovery-product"><h2>Looking for Low Volt Vault?</h2><p>Our field guides and troubleshooting resources live on the product's own website.</p><?php holt_holdings_button_link( holt_holdings_vault_url( '', 'recovery' ), 'Visit Low Volt Vault', 'text-link' ); ?></div>
	</section>
</main>
<?php get_footer(); ?>
