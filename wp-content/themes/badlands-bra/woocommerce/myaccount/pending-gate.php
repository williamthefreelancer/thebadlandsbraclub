<?php
/**
 * Gate for endpoints that require approved admission.
 *
 * @var string $endpoint
 * @var string $label
 * @package BadlandsBra
 */

defined('ABSPATH') || exit;
?>
<div class="bb-dash-panel bb-dash-gate">
	<p class="bb-dash-eyebrow"><?php esc_html_e('Admission intelligence', 'badlands-bra'); ?></p>
	<h2><?php echo esc_html(sprintf(/* translators: %s: endpoint label */ __('%s is locked for now', 'badlands-bra'), $label)); ?></h2>
	<p><?php esc_html_e('Your account is created and waiting on manual review. Once approved, this area opens for browsing, bookings, and invitations.', 'badlands-bra'); ?></p>
	<div class="bb-dash-next__actions">
		<a class="home-btn home-btn--primary" href="<?php echo esc_url(badlands_bra_my_account_url('membership')); ?>">
			<?php esc_html_e('View membership status', 'badlands-bra'); ?>
		</a>
		<a class="home-btn home-btn--ghost" href="<?php echo esc_url(badlands_bra_my_account_url()); ?>">
			<?php esc_html_e('Back to home', 'badlands-bra'); ?>
		</a>
	</div>
</div>
