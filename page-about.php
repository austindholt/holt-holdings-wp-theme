<?php
/** @package HoltHoldings */
get_header();
$config = holt_holdings_home_config();
?>
<main id="primary" class="site-main inner-page">
	<?php holt_holdings_page_hero( 'Austin Holt & Holt Holdings', 'About Holt Holdings', 'A small company building businesses and products around problems we understand.' ); ?>
	<section class="section section-first"><div class="story-grid"><article class="entry-content"><h2>From field work to useful products</h2><p>Austin Holt's background spans low-voltage systems, field troubleshooting, and local service businesses. Holt Holdings brings that work together under one parent company.</p><p>The approach is practical: work on a problem you know, document what helps, and improve the result as you learn.</p><a class="text-link" href="<?php echo esc_url( home_url( '/businesses-projects/' ) ); ?>">Explore the ventures <span aria-hidden="true">→</span></a></article><article class="entry-content"><span class="eyebrow">Our main focus today</span><h2>Low Volt Vault</h2><p>Developed by Holt Holdings LLC, Low Volt Vault is a live resource platform for low-voltage technicians. It brings technical guides, troubleshooting references, and field knowledge into a searchable library with Free and Pro access.</p><p>It has its own website and product identity, with Holt Holdings behind it.</p><a class="text-link" href="<?php echo esc_url( holt_holdings_vault_url( '', 'about' ) ); ?>">Visit Low Volt Vault <span aria-hidden="true">↗</span></a></article></div></section>
	<section class="section"><div class="section-heading"><h2>Follow the work</h2><p>Find Austin and the projects on these channels.</p></div><?php holt_holdings_social_links( $config['social_links'] ); ?></section>
</main>
<?php get_footer(); ?>
