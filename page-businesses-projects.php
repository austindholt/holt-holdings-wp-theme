<?php
/** @package HoltHoldings */
get_header();
$config = holt_holdings_home_config();
?>
<main id="primary" class="site-main inner-page">
	<?php holt_holdings_page_hero( 'Holt Holdings LLC', 'Ventures & Projects', 'Low Volt Vault leads our work today. Here are the businesses and projects behind Holt Holdings, with a clear distinction between what is live and what is still in development.' ); ?>
	<section class="section section-first"><?php holt_holdings_vault_feature(); ?></section>
	<section class="section secondary-businesses"><div class="section-heading"><h2>Other businesses</h2></div><?php holt_holdings_business_cards( array_filter( $config['businesses'], function ( $business ) { return ! in_array( $business['name'], array( 'Low Volt Vault', 'Hands-On Idaho Google Review', 'Wireman' ), true ); } ) ); ?><p class="section-cta"><a class="text-link" href="<?php echo esc_url( $config['links']['hands_on_review'] ); ?>">Worked with Hands On Idaho? Leave a Google review</a></p></section>
	<section class="section section-contrast"><div class="section-heading"><span class="eyebrow"><?php esc_html_e( 'Works in Progress', 'holt-holdings' ); ?></span><h2><?php esc_html_e( 'Projects still being developed.', 'holt-holdings' ); ?></h2><p><?php esc_html_e( 'These projects are public enough to follow but are not presented as finished products or available services.', 'holt-holdings' ); ?></p></div><?php holt_holdings_work_cards( array_merge( array_values( array_filter( $config['businesses'], function ( $business ) { return 'Wireman' === $business['name']; } ) ), array_values( array_filter( $config['works'], function ( $work ) { return 'Future resources' !== $work['name']; } ) ) ) ); ?></section>
	<section class="section"><div class="contact-band"><div><h2>Have a project question?</h2><p>Contact Austin about a product or a possible collaboration.</p></div><a class="button" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Contact Holt Holdings</a></div></section>
</main>
<?php get_footer(); ?>
