<?php
/** @package HoltHoldings */
get_header();
$email = holt_holdings_contact_email();
?>
<main id="primary" class="site-main inner-page contact-page">
	<?php holt_holdings_page_hero( 'Holt Holdings LLC', 'Get in touch', 'Questions about a product, a project, or working together? Email is the best place to start.' ); ?>
	<section class="section section-first"><div class="contact-layout">
		<div class="contact-primary"><span class="eyebrow">Direct contact</span><h2>Start with an email.</h2><p><a class="contact-address" href="mailto:<?php echo esc_attr( $email ); ?>?subject=<?php echo esc_attr( rawurlencode( 'Holt Holdings inquiry' ) ); ?>"><?php echo esc_html( $email ); ?></a></p><p>Tell us about the product or project and what you need.</p></div>
		<div class="contact-details"><article><h2>Product support</h2><p>Include the product or guide name, where you bought it, and what went wrong. Leave out passwords and payment details.</p><a class="text-link" href="mailto:<?php echo esc_attr( $email ); ?>?subject=<?php echo esc_attr( rawurlencode( 'Digital product support' ) ); ?>">Email about a product <span aria-hidden="true">→</span></a></article><article><h2>Merchandise</h2><p>Use the request form to choose an item. Availability and the total are confirmed before payment.</p><a class="text-link" href="<?php echo esc_url( home_url( '/merch/#merch-order' ) ); ?>">Open the merchandise form <span aria-hidden="true">→</span></a></article></div>
	</div><p class="contact-note">For Hands On Idaho service questions, please use that business's own website and contact details.</p></section>
</main>
<?php get_footer(); ?>
