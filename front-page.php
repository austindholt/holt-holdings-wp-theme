<?php
/** Company homepage. @package HoltHoldings */
get_header();
$config = holt_holdings_home_config();
?>
<main id="primary" class="site-main company-home">
<section class="hero" id="home">
<span class="eyebrow">Holt Holdings LLC</span>
<div class="company-intro"><h1>Field experience.<br><span>Put to work.</span></h1><div class="hero-summary"><p>A home for businesses, tools, and resources built by Austin Holt. Our main focus is Low Volt Vault, a field library for low-voltage technicians.</p>
<div class="hero-actions"><a class="button" href="<?php echo esc_url( holt_holdings_vault_url( '', 'hero' ) ); ?>" data-track="outbound-link" data-link-category="business" data-link-label="Low Volt Vault hero">Explore Low Volt Vault <span aria-hidden="true">↗</span></a><a class="text-link" href="<?php echo esc_url( home_url( '/businesses-projects/' ) ); ?>">Explore the work <span aria-hidden="true">↓</span></a></div></div></div>
</section>
<section class="section vault-section" id="low-volt-vault"><?php holt_holdings_vault_feature(); ?></section>
<section class="section field-story" id="business-preview">
<figure class="field-photo"><?php holt_holdings_media_image( 32, '(max-width: 759px) calc(100vw - 40px), (max-width: 1200px) 43vw, 480px' ); ?><figcaption>Access-control hardware, from the field.</figcaption></figure>
<div class="field-copy"><span class="eyebrow">Behind the projects</span><h2>The work<br>comes first.</h2><p>Austin's experience in low-voltage systems, troubleshooting, and local business shapes what Holt Holdings builds.</p><p>Low Volt Vault brings that focus to guides and references technicians can use on the job. Other projects explore tools and the everyday work of running a business.</p><a class="text-link" href="<?php echo esc_url( home_url( '/about/' ) ); ?>">Meet Austin Holt <span aria-hidden="true">→</span></a></div>
</section>
<section class="section company-index" id="explore">
<div><span class="eyebrow">Elsewhere in the company</span><h2>More of the work.</h2><p>Tools in development, local business experience, and individual resources.</p><a class="text-link" href="<?php echo esc_url( home_url( '/businesses-projects/' ) ); ?>">View ventures & projects <span aria-hidden="true">→</span></a></div>
<nav class="editorial-links" aria-label="Projects and resources"><a href="<?php echo esc_url( home_url( '/businesses-projects/#project-index' ) ); ?>"><span>BitReady Index & Hands On Idaho<small>Tools in development · Local business</small></span><span aria-hidden="true">→</span></a><a href="<?php echo esc_url( home_url( '/digital-products/' ) ); ?>"><span>Digital products<small>Individual guides & downloads</small></span><span aria-hidden="true">→</span></a><a href="<?php echo esc_url( home_url( '/tools-resources/' ) ); ?>"><span>Tools & resources<small>Gear and related services</small></span><span aria-hidden="true">→</span></a><a href="<?php echo esc_url( home_url( '/merch/' ) ); ?>"><span>Merchandise<small>Hats, shirts & requests</small></span><span aria-hidden="true">→</span></a></nav>
</section>
<section class="section"><div class="contact-band"><div><h2>Have something in mind?</h2><p>Get in touch about a product or project.</p></div><a class="text-link" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Contact Holt Holdings <span aria-hidden="true">→</span></a></div></section>
</main>
<?php get_footer(); ?>
