<?php
/** @package HoltHoldings */
get_header();
$directory = array_filter( holt_holdings_amazon_directory(), function ( $group ) { return ! empty( $group['items'] ); } );
$shop = $directory['shop'] ?? array();
unset( $directory['shop'] );
?>
<main id="primary" class="site-main links-page">
	<header class="hub-intro"><img class="hub-avatar" src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/austin-holt-384.webp' ); ?>" width="384" height="480" alt="Austin Holt" decoding="async"><div><span class="eyebrow">Austin Holt · Holt Holdings LLC</span><h1>Austin’s Links</h1><p>My projects, field resources and recommendations, in one place.</p></div></header>
	<section class="hub-feature" aria-labelledby="hub-feature-title">
		<div><span class="eyebrow">Built by Holt Holdings</span><h2 id="hub-feature-title">Low Volt Vault</h2><p>Field guides and troubleshooting resources for low-voltage technicians.</p></div>
		<?php holt_holdings_button_link( holt_holdings_vault_url( '', 'featured' ), 'Explore Low Volt Vault', 'button' ); ?>
	</section>
	<a class="hub-downloads text-link" href="<?php echo esc_url( home_url( '/digital-products/' ) ); ?>">Looking for individual guides? Browse downloads <span aria-hidden="true">→</span></a>
	<nav class="hub-jumps" aria-label="Link categories"><?php if ( $shop ) : ?><a href="#shop">Shop & recommendations</a><?php endif; ?><?php if ( $directory ) : ?><a href="#amazon-services">Services & memberships</a><?php endif; ?></nav>
	<div class="affiliate-disclosure hub-disclosure" id="affiliate-disclosure"><p><strong>As an Amazon Associate I earn from qualifying purchases.</strong></p><p>Some links are affiliate links. I may earn a commission if you use them, at no additional cost to you.</p></div>
	<?php if ( $shop ) : ?>
	<section class="hub-section" id="shop" aria-labelledby="shop-title"><span class="eyebrow">Amazon · paid links</span><h2 id="shop-title"><?php echo esc_html( $shop['title'] ); ?></h2><?php holt_holdings_affiliate_rows( 'shop', $shop['items'] ); ?></section>
	<?php endif; ?>
	<?php if ( $directory ) : ?>
	<section class="hub-section" id="amazon-services" aria-labelledby="services-title">
		<span class="eyebrow">Amazon · paid links</span><h2 id="services-title">Services & memberships</h2><p class="hub-note">Explore the options on Amazon. Current terms and eligibility are shown there.</p>
		<nav class="hub-service-nav" aria-label="Amazon service categories">
			<?php foreach ( $directory as $group_id => $group ) : ?><a href="#service-<?php echo esc_attr( $group_id ); ?>"><?php echo esc_html( $group['title'] ); ?></a><?php endforeach; ?>
		</nav>
		<?php foreach ( $directory as $group_id => $group ) : ?>
		<div class="hub-group" id="service-<?php echo esc_attr( $group_id ); ?>"><h3><?php echo esc_html( $group['title'] ); ?></h3><?php holt_holdings_affiliate_rows( $group_id, $group['items'] ); ?></div>
		<?php endforeach; ?>
	</section>
	<?php endif; ?>
	<div class="hub-close"><p>Behind the links: Holt Holdings builds products and projects informed by field and business experience.</p><a class="text-link" href="<?php echo esc_url( home_url( '/about/' ) ); ?>">About Austin & Holt Holdings <span aria-hidden="true">→</span></a></div>
</main>
<?php get_footer(); ?>
