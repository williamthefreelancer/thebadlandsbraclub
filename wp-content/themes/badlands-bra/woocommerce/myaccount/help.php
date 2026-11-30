<?php
/**
 * Help boilerplate.
 *
 * @package BadlandsBra
 */

defined('ABSPATH') || exit;

$admin_email = get_option('admin_email');
?>
<div class="bb-dash">
	<header class="bb-dash-hero-copy">
		<p class="bb-dash-eyebrow"><?php esc_html_e('Help', 'badlands-bra'); ?></p>
		<h1><?php esc_html_e('Talk to the hosts', 'badlands-bra'); ?></h1>
		<p class="bb-dash-sub"><?php esc_html_e('Questions about admission, membership billing, or a night on the calendar — reach out here.', 'badlands-bra'); ?></p>
	</header>

	<section class="bb-dash-panel">
		<h2><?php esc_html_e('Common questions', 'badlands-bra'); ?></h2>
		<ul class="bb-dash-updates">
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
				<p><?php esc_html_e('Use Invitations after you are approved. Guests still go through admission intelligence.', 'badlands-bra'); ?></p>
			</li>
		</ul>
		<?php if (is_string($admin_email) && $admin_email !== '') : ?>
			<a class="home-btn home-btn--primary" href="<?php echo esc_url('mailto:' . $admin_email); ?>">
				<?php esc_html_e('Email the club', 'badlands-bra'); ?>
			</a>
		<?php endif; ?>
	</section>
</div>
