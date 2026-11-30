<?php
/** Curated company homepage. @package HoltHoldings */
get_header();
$config = holt_holdings_home_config();
?>
<main id="primary" class="site-main">
<section class="hero" id="home"><div class="company-intro">
<span class="eyebrow">Holt Holdings LLC · Austin Holt</span>
<h1>Practical businesses.<br>Built from experience.</h1>
<p>Holt Holdings is the company behind Austin Holt's businesses, products, and technology projects. Our main focus today is Low Volt Vault: useful field knowledge for working technicians.</p>
<div class="hero-actions"><a class="button" href="<?php echo esc_url( holt_holdings_vault_url( '', 'hero' ) ); ?>" data-track="outbound-link" data-link-category="business" data-link-label="Low Volt Vault hero">Explore Low Volt Vault <span aria-hidden="true">↗</span></a><a class="text-link" href="<?php echo esc_url( home_url( '/about/' ) ); ?>">About Holt Holdings <span aria-hidden="true">→</span></a></div>
</div></section>
<section class="section vault-section" id="low-volt-vault"><?php holt_holdings_vault_feature(); ?></section>
<section class="section founder-section" id="business-preview"><div class="founder-grid"><div><span class="eyebrow">The company behind the work</span><h2>Start with a problem<br>you understand.</h2><p>Austin's background in low-voltage systems, field troubleshooting, and local services shapes what Holt Holdings builds. The aim is simple: make something useful, learn from using it, and keep improving it.</p><a class="text-link" href="<?php echo esc_url( home_url( '/about/' ) ); ?>">Meet Austin & Holt Holdings <span aria-hidden="true">→</span></a></div><div class="secondary-ventures"><span class="eyebrow">Other work</span><h3>Hands On Idaho</h3><p>A separate local home-services business serving Boise, Meridian, and the Treasure Valley.</p><a class="text-link" href="<?php echo esc_url( $config['links']['hands_on'] ); ?>">Visit Hands On Idaho <span aria-hidden="true">↗</span></a><p class="section-cta"><a class="text-link" href="<?php echo esc_url( home_url( '/businesses-projects/' ) ); ?>">View all ventures & projects <span aria-hidden="true">→</span></a></p></div></div></section>
<section class="section" id="explore"><div class="resource-strip"><div><span class="eyebrow">More from Holt Holdings</span><h2>Downloads & resources</h2><p>Individual guides, recommended tools, and merchandise have their own home here.</p></div><nav aria-label="Products and resources"><a href="<?php echo esc_url( home_url( '/digital-products/' ) ); ?>">Digital products <span aria-hidden="true">→</span></a><a href="<?php echo esc_url( home_url( '/tools-resources/' ) ); ?>">Tools & resources <span aria-hidden="true">→</span></a><a href="<?php echo esc_url( home_url( '/merch/' ) ); ?>">Merchandise <span aria-hidden="true">→</span></a></nav></div></section>
<section class="section"><div class="contact-band"><div><h2>Get in touch.</h2><p>Questions about a product, a project, or Holt Holdings?</p></div><a class="button" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Contact Holt Holdings</a></div></section>
</main>
<?php get_footer(); ?>
