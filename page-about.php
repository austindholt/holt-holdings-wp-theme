<?php
/** @package HoltHoldings */
get_header();
$config = holt_holdings_home_config();
?>
<main id="primary" class="site-main inner-page about-page">
<section class="section founder-intro">
	<div class="founder-heading"><span class="eyebrow">About Holt Holdings</span><h1>Austin Holt.</h1></div>
	<div class="founder-bio">
	<p class="intro-lead">I work in low-voltage systems, from installation and troubleshooting through programming, commissioning and customer training.</p>
	<p>Holt Holdings is where my businesses and products live. They started with things I wanted to figure out: creating my own work, making a tool easier to use, and sharing knowledge from the field.</p>
	<a class="text-link" href="<?php echo esc_url( home_url( '/businesses-projects/' ) ); ?>">Explore the ventures <span aria-hidden="true">→</span></a></div>
	<?php holt_holdings_founder_portrait(); ?>
</section>
<section class="section about-practice" id="low-volt-vault-story">
	<div><span class="eyebrow">Why Low Volt Vault</span><h2>Finding the answer<br>is part of the job.</h2></div>
	<div><p>I'm often the person figuring out an unfamiliar system, finding the right manual, or helping another technician work through a problem. Knowing where to find the useful information matters as much as having it memorized.</p>
	<p>That knowledge is scattered across manufacturer documentation, forums and field experience. I started Low Volt Vault to make it easier to find and use: a field-reference library built around the information I want available on a job.</p>
	<p>It's live and still growing. My focus is helping other technicians while turning what I've learned into a product that can be useful without me being there for every job.</p>
	<a class="text-link" href="<?php echo esc_url( holt_holdings_vault_url( '', 'about' ) ); ?>">Visit Low Volt Vault <span aria-hidden="true">↗</span></a></div>
</section>
<section class="section"><div class="section-heading"><h2>Follow the work</h2><p>Find Austin and the projects on these channels.</p></div><?php holt_holdings_social_links( $config['social_links'] ); ?></section>
</main>
<?php get_footer(); ?>
