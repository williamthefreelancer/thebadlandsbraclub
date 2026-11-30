<?php
/**
 * Membership pricing — $1,000 / 12 months or $97 per private gathering ticket.
 *
 * @package BadlandsBra
 */

defined('ABSPATH') || exit;

$user_id = get_current_user_id();
$admission = badlands_bra_get_member_status($user_id);
$plan_key  = (string) get_user_meta($user_id, 'bb_membership_plan', true);
$mem_status = (string) get_user_meta($user_id, 'bb_membership_status', true);
$sub_id    = (int) get_user_meta($user_id, 'bb_subscription_id', true);
$has_event = (bool) get_user_meta($user_id, 'bb_has_event_admission', true);
$plans     = badlands_bra_membership_plans();
$plan_label = $plans[$plan_key]['label'] ?? __('Pending admission', 'badlands-bra');
$next_payment = $sub_id ? (int) get_post_meta($sub_id, '_bb_next_payment', true) : 0;
$annual_url = badlands_bra_annual_membership_checkout_url();
$ticket_url = badlands_bra_event_admission_checkout_url();
?>
<div class="bb-dash">
	<header class="bb-dash-hero-copy">
		<p class="bb-dash-eyebrow"><?php esc_html_e('Membership', 'badlands-bra'); ?></p>
		<h1><?php esc_html_e('Two ways into the room', 'badlands-bra'); ?></h1>
		<p class="bb-dash-sub"><?php esc_html_e('$1,000 for 12 months of membership — or $97 a ticket for all private gatherings. William A. Johnson still manually approves members-only access.', 'badlands-bra'); ?></p>
	</header>

	<div class="bb-dash-grid">
		<section class="bb-dash-panel">
			<span class="bb-dash-chip"><?php esc_html_e('Membership', 'badlands-bra'); ?></span>
			<h2><?php esc_html_e('$1,000 · 12 months', 'badlands-bra'); ?></h2>
			<p><?php esc_html_e('Annual club membership. Renews on a 12-month cycle via our custom subscription cron — no paid plugin required.', 'badlands-bra'); ?></p>
			<a class="home-btn home-btn--primary" href="<?php echo esc_url($annual_url); ?>">
				<?php esc_html_e('Buy 12-month membership', 'badlands-bra'); ?>
			</a>
		</section>

		<section class="bb-dash-panel">
			<span class="bb-dash-chip"><?php esc_html_e('Tickets', 'badlands-bra'); ?></span>
			<h2><?php esc_html_e('$97 · per private gathering', 'badlands-bra'); ?></h2>
			<p><?php esc_html_e('Pay per night for private gatherings (including Bras & Draws). Exact location is sent after purchase for recruiting privacy.', 'badlands-bra'); ?></p>
			<a class="home-btn home-btn--ghost" href="<?php echo esc_url(badlands_bra_my_account_url('invitations')); ?>">
				<?php esc_html_e('Open invitations', 'badlands-bra'); ?>
			</a>
			<?php if ($ticket_url) : ?>
				<a class="home-btn home-btn--ghost" href="<?php echo esc_url($ticket_url); ?>">
					<?php esc_html_e('Buy $97 ticket', 'badlands-bra'); ?>
				</a>
			<?php endif; ?>
		</section>
	</div>

	<section class="bb-dash-panel">
		<div class="bb-dash-panel__head">
			<h2><?php esc_html_e('Your path', 'badlands-bra'); ?></h2>
		</div>
		<ol class="home-list">
			<li><?php echo $has_event || $admission !== 'pending_review' ? '✓' : '1.'; ?> <?php esc_html_e('Waiting-list application submitted', 'badlands-bra'); ?></li>
			<li><?php echo $has_event ? '✓' : '2.'; ?> <?php esc_html_e('Accept invitation · $97 ticket (or join with $1,000 / 12 months)', 'badlands-bra'); ?></li>
			<li><?php echo ($mem_status === 'active' && $plan_key === 'annual') ? '✓' : '3.'; ?> <?php esc_html_e('Active 12-month membership (if purchased)', 'badlands-bra'); ?></li>
			<li><?php echo $admission === 'approved' ? '✓' : '4.'; ?> <?php esc_html_e('William manually approves members-only access', 'badlands-bra'); ?></li>
		</ol>
	</section>

	<section class="bb-dash-panel">
		<div class="bb-dash-panel__head">
			<h2><?php esc_html_e('Admission decision', 'badlands-bra'); ?></h2>
			<span class="bb-dash-chip"><?php echo esc_html($admission); ?></span>
		</div>
		<?php if ($admission === 'pending_review') : ?>
			<p><?php esc_html_e('Your account exists. Members-only immersive events stay locked until William A. Johnson approves you in wp-admin.', 'badlands-bra'); ?></p>
		<?php elseif ($admission === 'approved') : ?>
			<p><?php esc_html_e('Approved. Confirm attendance on each event page to download your e-ticket.', 'badlands-bra'); ?></p>
		<?php else : ?>
			<p><?php esc_html_e('Declined. Contact Help if you need clarity.', 'badlands-bra'); ?></p>
		<?php endif; ?>
	</section>

	<section class="bb-dash-panel">
		<div class="bb-dash-panel__head">
			<h2><?php esc_html_e('Your record', 'badlands-bra'); ?></h2>
			<span class="bb-dash-chip"><?php echo esc_html($mem_status !== '' ? $mem_status : 'pending'); ?></span>
		</div>
		<p><strong><?php echo esc_html($plan_label); ?></strong></p>
		<?php if ($next_payment > 0) : ?>
			<p><?php echo esc_html(sprintf(/* translators: %s: date */ __('Next renewal: %s', 'badlands-bra'), wp_date(get_option('date_format') . ' ' . get_option('time_format'), $next_payment))); ?></p>
		<?php endif; ?>
	</section>
</div>
