<?php
/** Existing WordPress media, with bounded responsive derivatives. No uploads or database writes. */
if ( ! defined( 'ABSPATH' ) ) { exit; }

function holt_holdings_media_data( $id ) {
	static $manifest;
	if ( null === $manifest ) {
		$manifest = json_decode( file_get_contents( get_template_directory() . '/assets/images/media-manifest.json' ), true );
	}
	return $manifest[ $id ] ?? array();
}

function holt_holdings_media_srcset( $id ) {
	$data = holt_holdings_media_data( $id );
	$sources = array();
	foreach ( $data['variants'] ?? array() as $variant ) {
		$sources[ $variant['width'] ] = $variant['url'] . ' ' . $variant['width'] . 'w';
	}
	ksort( $sources );
	return implode( ', ', $sources );
}

function holt_holdings_media_image( $id, $sizes, $eager = false, $alt = '' ) {
	$data = holt_holdings_media_data( $id );
	if ( empty( $data['variants'] ) ) { return; }
	$variant = $data['variants']['large'] ?? $data['variants']['medium_large'];
	$attributes = array(
		'src' => $variant['url'], 'srcset' => holt_holdings_media_srcset( $id ), 'sizes' => $sizes,
		'width' => $variant['width'], 'height' => $variant['height'], 'alt' => $alt ?: $data['alt'],
		'loading' => $eager ? 'eager' : 'lazy', 'decoding' => 'async', 'fetchpriority' => $eager ? 'high' : 'auto',
		'class' => 'authentic-image',
	);
	// Keep WordPress image filters available; explicit derivatives avoid loading full originals.
	if ( function_exists( 'wp_get_attachment_image' ) ) {
		$image = wp_get_attachment_image( $id, 'large', false, $attributes );
		if ( $image ) { echo $image; return; }
	}
	echo '<img';
	foreach ( $attributes as $key => $value ) { echo ' ' . esc_attr( $key ) . '="' . esc_attr( $value ) . '"'; }
	echo '>';
}

function holt_holdings_product_screen() {
	?>
	<figure class="product-evidence">
		<a class="product-screen-link" href="<?php echo esc_url( holt_holdings_vault_url( '', 'product_image' ) ); ?>" aria-label="Visit Low Volt Vault to explore the field resources shown">
		<div class="product-screen"><picture>
			<source media="(max-width: 600px)" srcset="<?php echo esc_attr( holt_holdings_media_srcset( 31 ) ); ?>" sizes="(max-width: 430px) calc(100vw - 48px), 360px" width="471" height="1024">
			<?php holt_holdings_media_image( 30, '(max-width: 600px) calc(100vw - 48px), (max-width: 899px) calc(100vw - 48px), (max-width: 1200px) 58vw, 680px', false, 'Low Volt Vault interface with field guides and technical resources.' ); ?>
		</picture></div>
		</a>
		<figcaption><span>Inside Low Volt Vault</span><span>Free & Pro resources</span></figcaption>
	</figure>
	<?php
}

function holt_holdings_founder_portrait() {
	$base = get_template_directory_uri() . '/assets/images/';
	?>
	<figure class="founder-portrait"><picture>
		<source type="image/webp" srcset="<?php echo esc_url( $base . 'austin-holt-384.webp' ); ?> 384w, <?php echo esc_url( $base . 'austin-holt-768.webp' ); ?> 768w" sizes="(max-width: 759px) 120px, 360px">
		<?php holt_holdings_media_image( 34, '(max-width: 759px) 120px, 360px', true ); ?>
	</picture><figcaption>Austin Holt <span>Founder, Holt Holdings LLC</span></figcaption></figure>
	<?php
}

/** The screenshot is above the fold on wide screens; mobile keeps native lazy loading. */
function holt_holdings_product_preload() {
	if ( ! is_front_page() && ! is_page( 'businesses-projects' ) ) { return; }
	?>
	<link rel="preload" as="image" media="(min-width: 900px)" imagesrcset="<?php echo esc_attr( holt_holdings_media_srcset( 30 ) ); ?>" imagesizes="(max-width: 1200px) 58vw, 680px" fetchpriority="high">
	<?php
}
add_action( 'wp_head', 'holt_holdings_product_preload', 2 );
