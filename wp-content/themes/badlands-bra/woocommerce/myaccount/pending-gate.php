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
<div class="bb-dash">
	<header class="bb-dash-page-head">
		<p class="bb-dash-kicker"><?php esc_html_e('Admission', 'badlands-bra'); ?></p>
		<h1><?php echo esc_html(sprintf(/* translators: %s: endpoint label */ __('%s is locked for now', 'badlands-bra'), $label)); ?></h1>
		<p class="bb-dash-lede"><?php esc_html_e('Your account is waiting on manual review. Once approved, this area opens for browsing, bookings, and invitations.', 'badlands-bra'); ?></p>
	</header>

	<div class="bb-dash-hero__actions">
		<a class="home-btn home-btn--primary" href="<?php echo esc_url(badlands_bra_my_account_url('membership')); ?>">
			<?php esc_html_e('View membership status', 'badlands-bra'); ?>
		</a>
		<a class="home-btn home-btn--ghost" href="<?php echo esc_url(badlands_bra_my_account_url()); ?>">
			<?php esc_html_e('Back to home', 'badlands-bra'); ?>
		</a>
	</div>
</div>
