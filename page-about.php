<?php
/** @package HoltHoldings */
get_header();
$config = holt_holdings_home_config();
?>
<main id="primary" class="site-main inner-page about-page">
<section class="section founder-intro"><div><span class="eyebrow">About Holt Holdings</span><h1>Austin Holt.</h1><p class="intro-lead">I'm Austin Holt. Holt Holdings is the company behind my businesses, products, and technical resources.</p><p>My background is in low-voltage systems, field troubleshooting, and local service businesses. Those experiences shape the work I take on here.</p><a class="text-link" href="<?php echo esc_url( home_url( '/businesses-projects/' ) ); ?>">Explore the ventures <span aria-hidden="true">→</span></a></div><?php holt_holdings_founder_portrait(); ?></section>
<section class="section about-practice"><div><span class="eyebrow">From field work to useful products</span><h2>Build around<br>what you know.</h2></div><div><p>The starting point is a problem I understand. Sometimes that means a tool. Sometimes it means documenting information so it is easier to find and use.</p><h3>The focus today: Low Volt Vault</h3><p>Low Volt Vault brings technical guides, troubleshooting references, and system-specific field knowledge into a searchable library. It's a Holt Holdings LLC product with its own website and Free and Pro access.</p><a class="text-link" href="<?php echo esc_url( holt_holdings_vault_url( '', 'about' ) ); ?>">Visit Low Volt Vault <span aria-hidden="true">↗</span></a></div></section>
<section class="section"><div class="section-heading"><h2>Follow the work</h2><p>Find Austin and the projects on these channels.</p></div><?php holt_holdings_social_links( $config['social_links'] ); ?></section>
</main>
<?php get_footer(); ?>
