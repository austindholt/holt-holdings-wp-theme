<?php
/**
 * Site footer template.
 *
 * @package HoltHoldings
 */
$footer_config = holt_holdings_home_config();
?>
<footer class="site-footer">
	<div class="footer-inner">
		<div class="footer-main">
			<strong><?php bloginfo( 'name' ); ?></strong>
			<p class="footer-small">The company behind Low Volt Vault.</p>
		</div>
		<nav class="footer-nav" aria-label="<?php esc_attr_e( 'Footer navigation', 'holt-holdings' ); ?>">
			<a href="<?php echo esc_url( home_url( '/businesses-projects/' ) ); ?>"><?php esc_html_e( 'Ventures & Projects', 'holt-holdings' ); ?></a>
			<a href="<?php echo esc_url( holt_holdings_vault_url( '', 'footer' ) ); ?>">Low Volt Vault</a>
			<a href="<?php echo esc_url( home_url( '/digital-products/' ) ); ?>"><?php esc_html_e( 'Digital Products', 'holt-holdings' ); ?></a>
			<a href="<?php echo esc_url( home_url( '/tools-resources/' ) ); ?>"><?php esc_html_e( 'Tools & Resources', 'holt-holdings' ); ?></a>
			<a href="<?php echo esc_url( home_url( '/links/' ) ); ?>">Austin’s Links</a>
			<a href="<?php echo esc_url( home_url( '/merch/' ) ); ?>"><?php esc_html_e( 'Merch', 'holt-holdings' ); ?></a>
			<a href="<?php echo esc_url( home_url( '/about/' ) ); ?>"><?php esc_html_e( 'About', 'holt-holdings' ); ?></a>
			<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Contact', 'holt-holdings' ); ?></a>
		</nav>
		<div class="footer-bottom">
			<p class="footer-small footer-disclosure">As an Amazon Associate I earn from qualifying purchases.</p>
			<p class="footer-small"><?php echo esc_html( '© ' . gmdate( 'Y' ) . ' Holt Holdings LLC' ); ?></p>
			<a class="footer-follow" href="<?php echo esc_url( $footer_config['links']['linktree'] ); ?>" target="_blank" rel="noopener noreferrer">Follow Austin <span aria-hidden="true">↗</span></a>
		</div>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
