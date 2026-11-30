<?php
/**
 * Membership pricing — $1,000 / 12 months or $97 per private gathering ticket.
 *
 * @package BadlandsBra
 */

defined('ABSPATH') || exit;

$user_id      = get_current_user_id();
$admission    = badlands_bra_get_member_status($user_id);
$plan_key     = (string) get_user_meta($user_id, 'bb_membership_plan', true);
$mem_status   = (string) get_user_meta($user_id, 'bb_membership_status', true);
$sub_id       = (int) get_user_meta($user_id, 'bb_subscription_id', true);
$has_event    = (bool) get_user_meta($user_id, 'bb_has_event_admission', true);
$plans        = badlands_bra_membership_plans();
$plan_label   = $plans[$plan_key]['label'] ?? __('Pending admission', 'badlands-bra');
$next_payment = $sub_id ? (int) get_post_meta($sub_id, '_bb_next_payment', true) : 0;
$annual_url   = badlands_bra_annual_membership_checkout_url();
$ticket_url   = badlands_bra_event_admission_checkout_url();

if ($admission === 'approved') {
	$admission_label = __('Approved', 'badlands-bra');
} elseif ($admission === 'declined') {
	$admission_label = __('Declined', 'badlands-bra');
} else {
	$admission_label = __('Pending review', 'badlands-bra');
}
?>
<div class="bb-dash">
	<header class="bb-dash-page-head">
		<p class="bb-dash-kicker"><?php esc_html_e('Membership', 'badlands-bra'); ?></p>
		<h1><?php esc_html_e('Two ways into the room', 'badlands-bra'); ?></h1>
		<p class="bb-dash-lede"><?php esc_html_e('$1,000 for 12 months — or $97 a ticket for private gatherings. William still manually approves members-only access.', 'badlands-bra'); ?></p>
	</header>

	<div class="bb-dash-grid">
		<section class="bb-dash-panel">
			<span class="bb-dash-chip"><?php esc_html_e('Membership', 'badlands-bra'); ?></span>
			<h2><?php esc_html_e('$1,000 · 12 months', 'badlands-bra'); ?></h2>
			<p><?php esc_html_e('Annual club membership. Renews on a 12-month cycle.', 'badlands-bra'); ?></p>
			<a class="home-btn home-btn--primary" href="<?php echo esc_url($annual_url); ?>">
				<?php esc_html_e('Buy 12-month membership', 'badlands-bra'); ?>
			</a>
		</section>

		<section class="bb-dash-panel">
			<span class="bb-dash-chip"><?php esc_html_e('Tickets', 'badlands-bra'); ?></span>
			<h2><?php esc_html_e('$97 · per gathering', 'badlands-bra'); ?></h2>
			<p><?php esc_html_e('Pay per night for private gatherings. Exact location is sent after purchase.', 'badlands-bra'); ?></p>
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

	<section class="bb-dash-section">
		<div class="bb-dash-section__head">
			<h2><?php esc_html_e('Your status', 'badlands-bra'); ?></h2>
			<span class="bb-status bb-status--<?php echo esc_attr($admission === 'approved' ? 'approved' : 'pending'); ?>">
				<?php echo esc_html($admission_label); ?>
			</span>
		</div>
		<p class="bb-dash-muted">
			<strong><?php echo esc_html($plan_label); ?></strong>
			<?php if ($mem_status !== '') : ?>
				· <?php echo esc_html($mem_status); ?>
			<?php endif; ?>
		</p>
		<?php if ($next_payment > 0) : ?>
			<p class="bb-dash-muted">
				<?php
				echo esc_html(
					sprintf(
						/* translators: %s: date */
						__('Next renewal: %s', 'badlands-bra'),
						wp_date(get_option('date_format') . ' ' . get_option('time_format'), $next_payment)
					)
				);
				?>
			</p>
		<?php endif; ?>
		<?php if ($admission === 'pending_review') : ?>
			<p class="bb-dash-muted"><?php esc_html_e('Members-only immersive events stay locked until William approves you.', 'badlands-bra'); ?></p>
		<?php elseif ($admission === 'approved') : ?>
			<p class="bb-dash-muted"><?php esc_html_e('Approved. Confirm attendance on each event page to download your e-ticket.', 'badlands-bra'); ?></p>
		<?php else : ?>
			<p class="bb-dash-muted"><?php esc_html_e('Declined. Contact Help if you need clarity.', 'badlands-bra'); ?></p>
		<?php endif; ?>
	</section>

	<section class="bb-dash-section bb-dash-section--quiet">
		<div class="bb-dash-section__head">
			<h2><?php esc_html_e('Your path', 'badlands-bra'); ?></h2>
		</div>
		<ol class="home-list">
			<li><?php echo $has_event || $admission !== 'pending_review' ? '✓' : '1.'; ?> <?php esc_html_e('Waiting-list application submitted', 'badlands-bra'); ?></li>
			<li><?php echo $has_event ? '✓' : '2.'; ?> <?php esc_html_e('Accept invitation · $97 ticket (or join with $1,000 / 12 months)', 'badlands-bra'); ?></li>
			<li><?php echo ($mem_status === 'active' && $plan_key === 'annual') ? '✓' : '3.'; ?> <?php esc_html_e('Active 12-month membership (if purchased)', 'badlands-bra'); ?></li>
			<li><?php echo $admission === 'approved' ? '✓' : '4.'; ?> <?php esc_html_e('William manually approves members-only access', 'badlands-bra'); ?></li>
		</ol>
	</section>
</div>
