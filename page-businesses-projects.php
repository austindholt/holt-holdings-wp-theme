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
<article class="project-row"><div><span class="project-status">In development</span><h3>BitReady Index</h3></div><div><p>A drill-bit storage concept that combines organization, lubrication, and cleaning in one case.</p><?php holt_holdings_button_link( $work['url'], 'Visit the BitReady Index project', 'text-link' ); ?></div></article>
<?php endforeach; ?>
<article class="project-row"><div><span class="project-status">Local business</span><h3>Hands On Idaho</h3></div><div><p>A separate home-services business in Boise, Meridian, and the Treasure Valley. Part of Austin's experience building and running a local business.</p><a class="text-link" href="<?php echo esc_url( $config['links']['hands_on'] ); ?>">Visit Hands On Idaho <span aria-hidden="true">↗</span></a><p class="project-note"><a href="<?php echo esc_url( $config['links']['hands_on_review'] ); ?>">Worked with Hands On Idaho? Leave a review</a></p></div></article>
<?php foreach ( $config['businesses'] as $business ) : if ( 'Wireman' !== $business['name'] ) { continue; } ?>
<article class="project-row project-row-quiet"><div><span class="project-status">Under construction</span><h3><?php echo esc_html( $business['name'] ); ?></h3></div><div><p><?php echo esc_html( $business['description'] ); ?></p></div></article>
<?php endforeach; ?>
</div></section>
<section class="section"><div class="contact-band"><h2>Have a project question?</h2><a class="text-link" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Contact Holt Holdings <span aria-hidden="true">→</span></a></div></section>
</main>
<?php get_footer(); ?>
