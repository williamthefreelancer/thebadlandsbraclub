<?php
/**
 * Help.
 *
 * @package BadlandsBra
 */

defined('ABSPATH') || exit;

$admin_email = get_option('admin_email');
?>
<div class="bb-dash">
	<header class="bb-dash-page-head">
		<p class="bb-dash-kicker"><?php esc_html_e('Help', 'badlands-bra'); ?></p>
		<h1><?php esc_html_e('Talk to the hosts', 'badlands-bra'); ?></h1>
		<p class="bb-dash-lede"><?php esc_html_e('Questions about admission, membership billing, or a night on the calendar — reach out here.', 'badlands-bra'); ?></p>
	</header>

	<section class="bb-dash-section">
		<div class="bb-dash-section__head">
			<h2><?php esc_html_e('Common questions', 'badlands-bra'); ?></h2>
		</div>
		<ul class="bb-dash-notes">
			<li>
				<strong><?php esc_html_e('How long does review take?', 'badlands-bra'); ?></strong>
				<p><?php esc_html_e('Admission is manual. You can sign in while pending; full features unlock after approval.', 'badlands-bra'); ?></p>
			</li>
			<li>
				<strong><?php esc_html_e('How does membership renew?', 'badlands-bra'); ?></strong>
				<p><?php esc_html_e('Purchasing a membership product creates a custom subscription. An hourly cron checks renewals and expiry.', 'badlands-bra'); ?></p>
			</li>
			<li>
				<strong><?php esc_html_e('Can I bring a guest?', 'badlands-bra'); ?></strong>
				<p><?php esc_html_e('Use Invitations after you are approved. Guests still go through admission review.', 'badlands-bra'); ?></p>
			</li>
		</ul>
		<?php if (is_string($admin_email) && $admin_email !== '') : ?>
			<div class="bb-dash-hero__actions">
				<a class="home-btn home-btn--primary" href="<?php echo esc_url('mailto:' . $admin_email); ?>">
					<?php esc_html_e('Email the club', 'badlands-bra'); ?>
				</a>
			</div>
		<?php endif; ?>
	</section>
</div>
