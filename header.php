<?php
/**
 * Site header template.
 *
 * @package HoltHoldings
 */
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
	<noscript><style>.site-header{position:static}.menu-toggle{display:none}.header-inner{flex-wrap:wrap}.primary-navigation{display:block;width:100%;position:static;max-height:none;overflow:visible;border-top:1px solid var(--line)}.menu-groups{padding-inline:0}</style></noscript>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link screen-reader-text" href="#primary"><?php esc_html_e( 'Skip to content', 'holt-holdings' ); ?></a>
<header class="site-header">
	<div class="header-inner">
		<div class="site-branding">
			<?php if ( has_custom_logo() ) : ?>
				<?php the_custom_logo(); ?>
				<a class="brand-wordmark" href="<?php echo esc_url( home_url( '/' ) ); ?>">Holt Holdings<span>Businesses & products</span></a>
			<?php else : ?>
				<a class="site-title" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php esc_html_e( 'Holt Holdings.', 'holt-holdings' ); ?></a>
			<?php endif; ?>
		</div>

		<button class="menu-toggle" type="button" aria-expanded="false" aria-controls="primary-menu">
			<span class="menu-toggle-bars" aria-hidden="true"></span>
			<span class="menu-label-open"><?php esc_html_e( 'Menu', 'holt-holdings' ); ?></span><span class="menu-label-close"><?php esc_html_e( 'Close', 'holt-holdings' ); ?><span class="screen-reader-text"> menu</span></span>
		</button>

		<nav id="site-navigation" class="primary-navigation" aria-label="<?php esc_attr_e( 'Primary navigation', 'holt-holdings' ); ?>">
			<?php holt_holdings_fallback_menu(); ?>
		</nav>
	</div>
</header>
