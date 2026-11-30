<?php
/**
 * My bookings.
 *
 * @package BadlandsBra
 */

defined('ABSPATH') || exit;
?>
<div class="bb-dash">
	<header class="bb-dash-page-head">
		<p class="bb-dash-kicker"><?php esc_html_e('My bookings', 'badlands-bra'); ?></p>
		<h1><?php esc_html_e('Your requests & seats', 'badlands-bra'); ?></h1>
		<p class="bb-dash-lede"><?php esc_html_e('Confirmed nights and e-tickets land here after you accept an invitation or confirm attendance.', 'badlands-bra'); ?></p>
	</header>

	<section class="bb-dash-section">
		<div class="bb-dash-section__head">
			<h2><?php esc_html_e('Active requests', 'badlands-bra'); ?></h2>
		</div>
		<p class="bb-dash-muted"><?php esc_html_e('No active bookings yet. Start from an invitation or browse upcoming nights.', 'badlands-bra'); ?></p>
		<div class="bb-dash-hero__actions">
			<a class="home-btn home-btn--primary" href="<?php echo esc_url(badlands_bra_my_account_url('invitations')); ?>">
				<?php esc_html_e('Open invitations', 'badlands-bra'); ?>
			</a>
			<a class="home-btn home-btn--ghost" href="<?php echo esc_url(get_post_type_archive_link('bb_event') ?: badlands_bra_my_account_url('discover')); ?>">
				<?php esc_html_e('Browse events', 'badlands-bra'); ?>
			</a>
		</div>
	</section>
</div>
