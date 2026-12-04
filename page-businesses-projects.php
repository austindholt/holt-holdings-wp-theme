<?php
/** @package HoltHoldings */
get_header();
$config = holt_holdings_home_config();
?>
<main id="primary" class="site-main inner-page ventures-page">
<?php holt_holdings_page_hero( 'The work', 'Ventures & Projects', 'A field-resource platform, tools in development, and local business experience. Low Volt Vault is our focus today.' ); ?>
<section class="section vault-section"><?php holt_holdings_vault_feature(); ?></section>
<section class="section project-index" id="project-index"><div class="section-heading"><span class="eyebrow">Other work</span><h2>Tools & local business.</h2></div>
<div class="project-rows">
<?php foreach ( $config['works'] as $work ) : if ( 'BitReady Index' !== $work['name'] ) { continue; } ?>
<article class="project-row" id="bitready-story">
	<div><span class="project-status">In development</span><h3>BitReady Index</h3><p class="project-milestone">Utility patent granted</p></div>
	<div><p>I drill a lot of holes in metal. Keeping bits lubricated helps, but handling a drill, bits and a container of grease while standing on a ladder is awkward. That frustration became the idea for a case that brings bit storage, lubrication and cleaning together.</p>
	<p>After carrying the idea around for years, I pursued patent protection. The concept now has a granted utility patent.</p>
	<p>The next step is working out a path from the protected concept to a product, including development, manufacturing or licensing. BitReady is not commercially available.</p>
	<?php holt_holdings_button_link( $work['url'], 'Read the concept overview', 'text-link' ); ?></div>
</article>
<?php endforeach; ?>
<article class="project-row" id="hands-on-story">
	<div><span class="project-status">Business experience</span><h3>Hands On Idaho</h3></div>
	<div><p>After getting sober, I wanted somewhere productive to put that energy and to prove I could create work for myself. Hands On Idaho meant learning to find customers, price and schedule jobs, and follow through on the work.</p>
	<p>It showed me I could create work instead of waiting for it. It also helped clarify where I want to go next: building products and resources whose value isn't tied to selling another hour of my time.</p>
	<a class="text-link" href="<?php echo esc_url( $config['links']['hands_on'] ); ?>">Visit Hands On Idaho <span aria-hidden="true">↗</span></a></div>
</article>
<?php foreach ( $config['businesses'] as $business ) : if ( 'Wireman' !== $business['name'] ) { continue; } ?>
<article class="project-row project-row-quiet"><div><span class="project-status">Under construction</span><h3><?php echo esc_html( $business['name'] ); ?></h3></div><div><p><?php echo esc_html( $business['description'] ); ?></p></div></article>
<?php endforeach; ?>
</div></section>
<section class="section"><div class="contact-band"><h2>Have a project question?</h2><a class="text-link" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Contact Holt Holdings <span aria-hidden="true">→</span></a></div></section>
</main>
<?php get_footer(); ?>
