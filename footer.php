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
			<p class="footer-small">
				<?php
				printf(
					esc_html__( 'Copyright %s Holt Holdings LLC.', 'holt-holdings' ),
					esc_html( gmdate( 'Y' ) )
				);
				?>
			</p>
			<p class="footer-small"><?php esc_html_e( 'The company behind Low Volt Vault and other practical ventures. Services and products are provided by their respective businesses and project owners.', 'holt-holdings' ); ?></p>
			<p class="footer-small"><?php esc_html_e( 'As an Amazon Associate I earn from qualifying purchases. Some links on this site may be affiliate links, which means I may earn a commission at no extra cost to you.', 'holt-holdings' ); ?></p>
		</div>
		<nav class="footer-nav" aria-label="<?php esc_attr_e( 'Footer navigation', 'holt-holdings' ); ?>">
			<a href="<?php echo esc_url( home_url( '/businesses-projects/' ) ); ?>"><?php esc_html_e( 'Businesses & Projects', 'holt-holdings' ); ?></a>
			<a href="<?php echo esc_url( holt_holdings_vault_url( '', 'footer' ) ); ?>">Low Volt Vault</a>
			<a href="<?php echo esc_url( home_url( '/digital-products/' ) ); ?>"><?php esc_html_e( 'Digital Products', 'holt-holdings' ); ?></a>
			<a href="<?php echo esc_url( home_url( '/tools-resources/' ) ); ?>"><?php esc_html_e( 'Tools & Resources', 'holt-holdings' ); ?></a>
			<a href="<?php echo esc_url( home_url( '/links/' ) ); ?>">Austin's links</a>
			<a href="<?php echo esc_url( home_url( '/merch/' ) ); ?>"><?php esc_html_e( 'Merch', 'holt-holdings' ); ?></a>
			<a href="<?php echo esc_url( home_url( '/about/' ) ); ?>"><?php esc_html_e( 'About', 'holt-holdings' ); ?></a>
			<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Contact', 'holt-holdings' ); ?></a>
		</nav>
		<div class="footer-socials" aria-label="<?php esc_attr_e( 'Social links', 'holt-holdings' ); ?>">
			<a href="<?php echo esc_url( home_url( '/about/' ) ); ?>">Austin & the projects</a>
			<a href="<?php echo esc_url( $footer_config['links']['linktree'] ); ?>" target="_blank" rel="noopener noreferrer">Follow Austin</a>
		</div>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
