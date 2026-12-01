<?php
/**
 * Shared customer-facing components for the Holt Holdings page templates.
 *
 * @package HoltHoldings
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function holt_holdings_page_hero( $eyebrow, $title, $description ) {
	?>
	<section class="page-hero">
		<div class="section-heading">
			<span class="eyebrow"><?php echo esc_html( $eyebrow ); ?></span>
			<h1><?php echo esc_html( $title ); ?></h1>
			<p><?php echo esc_html( $description ); ?></p>
		</div>
	</section>
	<?php
}

/** Live product feature using the existing outbound analytics helper. */
function holt_holdings_vault_feature() {
	$config = holt_holdings_home_config();
	?>
	<article class="vault-feature">
		<div class="vault-copy">
			<span class="live-label"><span aria-hidden="true"></span> Live product · A Holt Holdings LLC project</span>
			<h2>Low Volt Vault</h2>
			<p class="vault-lead">Practical field resources for low-voltage technicians.</p>
			<p>Technical guides, troubleshooting references, and system-specific knowledge for the work in front of you. Start with the Free resources or explore the full library with Pro.</p>
			<div class="section-actions"><?php holt_holdings_button_link( holt_holdings_vault_url( '', 'feature' ), 'Explore Low Volt Vault', 'button vault-button' ); ?><?php holt_holdings_button_link( holt_holdings_vault_url( '/library', 'feature_library' ), 'Browse the library', 'text-link vault-link' ); ?></div>
		</div>
		<div class="vault-topics" aria-label="Low Volt Vault resource areas">
			<span class="panel-label">Knowledge for the field</span>
			<ul><li>Access control <span>Doors, readers & systems</span></li><li>Video surveillance <span>Planning & troubleshooting</span></li><li>Networking & cabling <span>Connections & infrastructure</span></li><li>Intercoms & field knowledge <span>Setup & practical references</span></li></ul>
			<p>Searchable guides. Free & Pro access.</p>
		</div>
	</article>
	<?php
}

function holt_holdings_business_cards( $businesses, $limit = 0 ) {
	$shown = 0;
	?>
	<div class="card-grid">
		<?php foreach ( $businesses as $business ) : ?>
			<?php if ( empty( $business['visible'] ) || ( $limit && $shown >= $limit ) ) { continue; } ?>
			<?php $shown++; ?>
			<article class="hub-card">
				<span class="card-kicker"><?php echo esc_html( $business['kicker'] ); ?></span>
				<h3><?php echo esc_html( $business['name'] ); ?></h3>
				<p><?php echo esc_html( $business['description'] ); ?></p>
				<div class="card-actions"><?php holt_holdings_button_link( $business['url'], $business['button'], 'button secondary' ); ?></div>
			</article>
		<?php endforeach; ?>
	</div>
	<?php
}

function holt_holdings_product_portals( $portals ) {
	?>
	<div class="product-portals" aria-label="Digital library and download options">
		<?php foreach ( $portals as $portal ) : ?>
			<article class="product-portal <?php echo esc_attr( $portal['class'] ); ?>">
				<span class="card-kicker"><?php echo esc_html( $portal['kicker'] ); ?></span>
				<h2><?php echo esc_html( $portal['name'] ); ?></h2>
				<p><?php echo esc_html( $portal['description'] ); ?></p>
				<div class="card-actions"><?php holt_holdings_button_link( $portal['url'], $portal['button'], 'product-portal-vault' === $portal['class'] ? 'button' : 'text-link' ); ?></div>
			</article>
		<?php endforeach; ?>
	</div>
	<?php
}

function holt_holdings_product_catalog( $products, $featured_only = false ) {
	$groups = array();
	foreach ( $products as $product ) {
		if ( $featured_only && empty( $product['featured'] ) ) { continue; }
		$group = isset( $product['group'] ) ? $product['group'] : __( 'Individual Guide Downloads', 'holt-holdings' );
		$groups[ $group ][] = $product;
	}
	if ( $featured_only && ! $groups ) {
		$groups['Featured Downloads'] = array_slice( $products, 0, 3 );
	}
	foreach ( $groups as $group_title => $group_products ) : ?>
		<div class="product-group">
			<h2 class="product-group-title"><?php echo esc_html( $featured_only ? __( 'Featured downloads', 'holt-holdings' ) : $group_title ); ?></h2>
			<div class="product-grid">
				<?php foreach ( $group_products as $product ) : ?>
					<article class="product-feature">
						<span class="card-kicker"><?php echo esc_html( $product['kicker'] ); ?></span>
						<h3><?php echo esc_html( $product['name'] ); ?></h3>
						<p><?php echo esc_html( $product['description'] ); ?></p>
						<div class="card-actions"><?php holt_holdings_button_link( $product['url'], $product['button'] ); ?></div>
					</article>
				<?php endforeach; ?>
			</div>
		</div>
	<?php endforeach;
}

function holt_holdings_merch_cards( $items, $limit = 0 ) {
	$items = $limit ? array_slice( $items, 0, $limit ) : $items;
	?>
	<div class="merch-grid">
		<?php foreach ( $items as $item ) : ?>
			<article class="merch-card" data-merch-status="<?php echo esc_attr( $item['availability'] ); ?>">
				<?php if ( $item['front_image'] ) : ?>
				<div class="merch-media">
						<img class="merch-photo" src="<?php echo esc_url( $item['front_image'] ); ?>" alt="<?php echo esc_attr( sprintf( __( '%s front view', 'holt-holdings' ), $item['name'] ) ); ?>" width="720" height="720" loading="lazy">
						<?php if ( $item['angled_image'] ) : ?><img class="merch-photo merch-photo-angle" src="<?php echo esc_url( $item['angled_image'] ); ?>" alt="<?php echo esc_attr( sprintf( __( '%s angled view', 'holt-holdings' ), $item['name'] ) ); ?>" width="240" height="240" loading="lazy"><?php endif; ?>
				</div>
				<?php endif; ?>
				<span class="card-kicker"><?php echo esc_html( $item['brand'] ); ?></span>
				<h3><?php echo esc_html( $item['name'] ); ?></h3>
				<p><?php echo esc_html( $item['description'] ); ?></p>
				<?php
				$details = array_filter( array(
					__( 'Type', 'holt-holdings' )            => $item['type'],
					__( 'Brand / design', 'holt-holdings' )  => $item['design'],
					__( 'Item color', 'holt-holdings' )      => $item['product_color'],
					__( 'Logo / thread', 'holt-holdings' )   => $item['logo_color'],
					__( 'Available', 'holt-holdings' )       => $item['quantity'],
					__( 'Reorder', 'holt-holdings' )         => $item['reorder'],
					__( 'Style / closure', 'holt-holdings' ) => $item['style'],
					__( 'Sizes', 'holt-holdings' )           => $item['sizes'] ? implode( ', ', $item['sizes'] ) : '',
				) );
				?>
				<?php if ( $details ) : ?><dl class="merch-details"><?php foreach ( $details as $label => $value ) : ?><div class="merch-detail"><dt><?php echo esc_html( $label ); ?></dt><dd><?php echo esc_html( $value ); ?></dd></div><?php endforeach; ?></dl><?php endif; ?>
				<strong class="merch-price"><?php echo esc_html( $item['price'] ); ?></strong>
				<div class="card-actions"><a class="button secondary merch-request-link" href="#merch-order" data-merch-product="<?php echo esc_attr( $item['name'] ); ?>"><?php echo esc_html( $item['button'] ); ?></a></div>
			</article>
		<?php endforeach; ?>
	</div>
	<?php
}

function holt_holdings_merch_form( $items ) {
	$merch_email = holt_holdings_merch_recipient_email();
	?>
	<div class="merch-order" id="merch-order">
		<h2><?php esc_html_e( 'Merchandise order request', 'holt-holdings' ); ?></h2>
		<p><?php esc_html_e( 'No payment is collected here. Submitting does not reserve inventory; availability and the final total will be confirmed directly.', 'holt-holdings' ); ?></p>
		<?php if ( isset( $_GET['merch_status'] ) ) : ?>
			<?php
			$status = is_string( $_GET['merch_status'] ) ? sanitize_key( wp_unslash( $_GET['merch_status'] ) ) : '';
			$id = isset( $_GET['request_id'] ) ? absint( $_GET['request_id'] ) : 0;
			if ( 'stored_email_accepted' === $status ) { $notice = sprintf( __( 'Request #%d received. Keep this number if you need to follow up. Availability and the final total still need confirmation.', 'holt-holdings' ), $id ); }
			elseif ( 'stored_email_failed' === $status ) { $notice = sprintf( __( 'Request #%d was saved, but its notification could not be sent. Please email us below and include your request number.', 'holt-holdings' ), $id ); }
			elseif ( 'duplicate' === $status ) { $notice = sprintf( __( 'Your request was already received as request #%d.', 'holt-holdings' ), $id ); }
			elseif ( 'rate_limited' === $status ) { $notice = __( 'Several requests were submitted recently. Please wait about ten minutes or use the backup email.', 'holt-holdings' ); }
			elseif ( 'storage_failed' === $status ) { $notice = __( 'The request could not be saved. Please use the backup email below.', 'holt-holdings' ); }
			elseif ( 'expired' === $status ) { $notice = __( 'This form expired. Please reload the page before trying again, or use the email link below.', 'holt-holdings' ); }
			else { $notice = __( 'The request was not accepted. Check the required fields or use the backup email.', 'holt-holdings' ); }
			?>
			<p id="merch-feedback" class="form-notice" role="status" tabindex="-1"><?php echo esc_html( $notice ); ?></p>
		<?php else : ?>
			<p id="merch-feedback" class="form-notice" role="status" tabindex="-1" hidden></p>
		<?php endif; ?>
		<p id="merch-form-help" class="form-help"><?php esc_html_e( 'Name, email, product, and quantity are required. Everything else is optional.', 'holt-holdings' ); ?></p>
		<form class="merch-form" method="post" aria-describedby="merch-form-help" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="holt_merch_inquiry">
			<?php wp_nonce_field( 'holt_merch_inquiry', 'holt_merch_nonce' ); ?>
			<label><?php esc_html_e( 'Name', 'holt-holdings' ); ?> <input name="name" maxlength="120" required autocomplete="name"></label>
			<label><?php esc_html_e( 'Email', 'holt-holdings' ); ?> <input name="email" type="email" maxlength="190" required autocomplete="email"></label>
			<label><?php esc_html_e( 'Phone (optional)', 'holt-holdings' ); ?> <input name="phone" type="tel" maxlength="40" autocomplete="tel"></label>
			<label><?php esc_html_e( 'Product', 'holt-holdings' ); ?> <select name="product" required><option value=""><?php esc_html_e( 'Choose an item', 'holt-holdings' ); ?></option><?php foreach ( $items as $item ) : ?><option value="<?php echo esc_attr( $item['name'] ); ?>"><?php echo esc_html( $item['name'] ); ?></option><?php endforeach; ?></select></label>
			<label><?php esc_html_e( 'Quantity', 'holt-holdings' ); ?> <input name="quantity" type="number" min="1" max="25" value="1" required></label>
			<label><?php esc_html_e( 'Color (requested)', 'holt-holdings' ); ?> <input name="color" maxlength="80"></label>
			<label><?php esc_html_e( 'Size (if applicable)', 'holt-holdings' ); ?> <input name="size" maxlength="80"></label>
			<label><?php esc_html_e( 'Pickup or shipping', 'holt-holdings' ); ?> <select name="fulfillment"><option value=""><?php esc_html_e( 'Not sure yet', 'holt-holdings' ); ?></option><option value="Pickup"><?php esc_html_e( 'Pickup', 'holt-holdings' ); ?></option><option value="Shipping"><?php esc_html_e( 'Shipping', 'holt-holdings' ); ?></option></select></label>
			<label class="form-wide"><?php esc_html_e( 'Notes', 'holt-holdings' ); ?> <textarea name="notes" maxlength="2000" rows="4"></textarea></label>
			<label class="honeypot" aria-hidden="true"><?php esc_html_e( 'Website', 'holt-holdings' ); ?> <input name="website" tabindex="-1" autocomplete="off"></label>
			<div class="form-wide"><button class="button" type="submit"><?php esc_html_e( 'Send Order Request', 'holt-holdings' ); ?></button></div>
		</form>
		<p class="merch-backup"><?php esc_html_e( 'Prefer email?', 'holt-holdings' ); ?> <a href="mailto:<?php echo esc_attr( $merch_email ); ?>?subject=<?php echo esc_attr( rawurlencode( 'Merchandise order request' ) ); ?>"><?php esc_html_e( 'Contact Holt Holdings directly', 'holt-holdings' ); ?></a>.</p>
	</div>
	<?php
}

function holt_holdings_resource_cards( $resources ) {
	?>
	<div class="resource-list">
		<?php foreach ( $resources as $resource ) : ?>
			<article class="resource-row"><div><h2><?php echo esc_html( $resource['name'] ); ?></h2><p><?php echo esc_html( $resource['description'] ); ?></p></div><div><?php holt_holdings_button_link( $resource['url'], $resource['button'], 'text-link' ); ?></div></article>
		<?php endforeach; ?>
	</div>
	<?php
}

function holt_holdings_work_cards( $works ) {
	?>
	<div class="card-grid">
		<?php foreach ( $works as $work ) : ?>
			<article class="hub-card">
				<?php if ( empty( $work['url'] ) ) : ?><span class="coming-soon"><?php esc_html_e( 'Under Construction', 'holt-holdings' ); ?></span><?php elseif ( ! empty( $work['status'] ) && 'in_development' === $work['status'] ) : ?><span class="coming-soon"><?php esc_html_e( 'In Development', 'holt-holdings' ); ?></span><?php endif; ?>
				<h3><?php echo esc_html( $work['name'] ); ?></h3><p><?php echo esc_html( $work['description'] ); ?></p><div class="card-actions"><?php holt_holdings_button_link( $work['url'], $work['button'], 'button secondary' ); ?></div>
			</article>
		<?php endforeach; ?>
	</div>
	<?php
}

function holt_holdings_social_links( $links ) {
	?>
	<div class="social-grid">
		<?php foreach ( $links as $link ) : ?>
			<?php if ( 'hidden' === $link['status'] ) { continue; } ?>
			<?php if ( holt_holdings_is_placeholder_url( $link['url'] ) || 'placeholder' === $link['status'] ) : ?><span class="social-card social-card-disabled" aria-disabled="true"><span><?php echo esc_html( $link['label'] ); ?></span><small><?php esc_html_e( 'Coming Soon', 'holt-holdings' ); ?></small></span>
			<?php else : ?><a class="social-card" href="<?php echo esc_url( $link['url'] ); ?>" target="_blank" rel="<?php echo esc_attr( holt_holdings_link_rel( $link['url'] ) ); ?>" aria-label="<?php echo esc_attr( sprintf( __( 'Visit %s', 'holt-holdings' ), $link['label'] ) ); ?>" data-track="outbound-link" data-link-category="<?php echo esc_attr( holt_holdings_link_category( $link['url'] ) ); ?>" data-link-label="<?php echo esc_attr( $link['label'] ); ?>" data-link-url="<?php echo esc_url( $link['url'] ); ?>"><?php echo esc_html( $link['label'] ); ?></a><?php endif; ?>
		<?php endforeach; ?>
	</div>
	<?php
}
