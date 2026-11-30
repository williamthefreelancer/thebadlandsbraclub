<?php
/**
 * My bookings boilerplate.
 *
 * @package BadlandsBra
 */

defined('ABSPATH') || exit;
?>
<div class="bb-dash">
	<header class="bb-dash-hero-copy">
		<p class="bb-dash-eyebrow"><?php esc_html_e('My bookings', 'badlands-bra'); ?></p>
		<h1><?php esc_html_e('Your requests & seats', 'badlands-bra'); ?></h1>
		<p class="bb-dash-sub"><?php esc_html_e('Request a spot for an upcoming gathering. Hosts confirm after admission and room balance.', 'badlands-bra'); ?></p>
	</header>

	<section class="bb-dash-panel">
		<div class="bb-dash-panel__head">
			<h2><?php esc_html_e('Active requests', 'badlands-bra'); ?></h2>
		</div>
		<p class="bb-dash-muted"><?php esc_html_e('Confirmed nights and e-tickets show here after you accept a $97 invitation or confirm attendance on an event page.', 'badlands-bra'); ?></p>
		<div class="bb-dash-next__actions">
			<a class="home-btn home-btn--primary" href="<?php echo esc_url(badlands_bra_my_account_url('invitations')); ?>">
				<?php esc_html_e('Open invitations', 'badlands-bra'); ?>
			</a>
			<a class="home-btn home-btn--ghost" href="<?php echo esc_url(get_post_type_archive_link('bb_event') ?: badlands_bra_my_account_url('discover')); ?>">
				<?php esc_html_e('Browse events', 'badlands-bra'); ?>
			</a>
		</div>
	</section>
</div>
