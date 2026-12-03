<?php
/** Branded link directory. Stable keys are analytics placements, never visitor IDs. */
if ( ! defined( 'ABSPATH' ) ) { exit; }

const HOLT_HOLDINGS_AMAZON_STOREFRONT = 'https://www.amazon.com/shop/austindholt';

/** Exact owner-supplied destinations. Do not expand, shorten or append tracking. */
function holt_holdings_amazon_directory() {
	return array(
		'listening-reading' => array( 'title' => 'Listening & reading', 'items' => array(
			'audible' => array( 'label' => 'Audible Premium', 'description' => 'Audiobooks and spoken-word content.', 'url' => 'https://amzn.to/4twRitV' ),
			'kindle' => array( 'label' => 'Kindle Unlimited', 'description' => 'Explore the Kindle Unlimited reading catalog.', 'url' => 'https://amzn.to/3VvI3z0' ),
			'music' => array( 'label' => 'Amazon Music Unlimited', 'description' => 'Music streaming from Amazon.', 'url' => 'https://amzn.to/4Bvif5N' ),
		) ),
		'video' => array( 'title' => 'Video & entertainment', 'items' => array(
			'prime-video' => array( 'label' => 'Prime Video', 'description' => 'Movies, shows and Amazon Originals.', 'url' => 'https://amzn.to/4i6vORm' ),
			'video-add-ons' => array( 'label' => 'Prime Video Add-On Subscriptions', 'description' => 'Explore additional subscriptions through Prime Video.', 'url' => 'https://amzn.to/4B1NNOi' ),
		) ),
		'memberships-access' => array( 'title' => 'Memberships & access', 'items' => array(
			'prime' => array( 'label' => 'Amazon Prime', 'description' => 'Explore Prime membership and its benefits.', 'url' => 'https://amzn.to/4u1geBb' ),
			'young-adults' => array( 'label' => 'Prime for Young Adults', 'description' => 'Membership information and eligibility for young adults.', 'url' => 'https://amzn.to/4tZeSj3' ),
			'prime-access' => array( 'label' => 'Prime Access', 'description' => 'Prime membership options and eligibility information.', 'url' => 'https://amzn.to/3vcDfig' ),
			'amazon-access' => array( 'label' => 'Amazon Access / SNAP EBT', 'description' => 'Information about Amazon Access and shopping with SNAP EBT.', 'url' => 'https://amzn.to/4AtBCvW' ),
		) ),
		'business-registries' => array( 'title' => 'Business & registries', 'items' => array(
			'business' => array( 'label' => 'Amazon Business', 'description' => 'Purchasing tools and account options for businesses.', 'url' => 'https://amzn.to/4wY2e6H' ),
			'baby-registry' => array( 'label' => 'Baby Registry', 'description' => 'Create or explore a baby registry on Amazon.', 'url' => 'https://amzn.to/4u95Wle' ),
			'wedding-registry' => array( 'label' => 'Wedding Registry', 'description' => 'Create or explore a wedding registry on Amazon.', 'url' => 'https://amzn.to/49wATxR' ),
		) ),
		'shop' => array( 'title' => 'Shop & recommendations', 'items' => array(
			'storefront' => array( 'label' => "Austin's Amazon storefront", 'description' => 'Tools, tech and project gear in one place.', 'url' => holt_holdings_link_setting( 'amazon_storefront_url', HOLT_HOLDINGS_AMAZON_STOREFRONT ) ),
			'jewelry-making' => array( 'label' => 'Jewelry Making', 'description' => 'Browse jewelry-making supplies on Amazon.', 'url' => 'https://amzn.to/3RwMCXP' ),
		) ),
	);
}

/** Reuse approved destinations outside the hub. */
function holt_holdings_amazon_url( $id ) {
	foreach ( holt_holdings_amazon_directory() as $group ) {
		if ( isset( $group['items'][ $id ] ) ) { return $group['items'][ $id ]['url']; }
	}
	return '';
}

/** Whole-row links work without JavaScript and follow the site's external/new-tab convention. */
function holt_holdings_affiliate_rows( $group_id, $items ) {
	if ( ! $items ) { return; }
	?>
	<ul class="hub-list">
		<?php foreach ( $items as $id => $item ) : ?>
			<li><a class="hub-link" target="_blank" href="<?php echo esc_url( $item['url'] ); ?>" rel="<?php echo esc_attr( holt_holdings_link_rel( $item['url'] ) ); ?>" data-track="outbound-link" data-link-category="amazon" data-link-group="<?php echo esc_attr( $group_id ); ?>" data-link-placement="<?php echo esc_attr( 'links_' . $id ); ?>" data-link-label="<?php echo esc_attr( $item['label'] ); ?>" data-link-url="<?php echo esc_url( $item['url'] ); ?>">
				<span><strong><?php echo esc_html( $item['label'] ); ?></strong><span class="hub-description"><?php echo esc_html( $item['description'] ); ?></span><span class="hub-destination">Amazon · <?php echo esc_html( wp_parse_url( $item['url'], PHP_URL_HOST ) ); ?> · paid link</span></span><span class="screen-reader-text"> (opens in a new tab)</span><span class="hub-arrow" aria-hidden="true">↗</span>
			</a></li>
		<?php endforeach; ?>
	</ul>
	<?php
}
