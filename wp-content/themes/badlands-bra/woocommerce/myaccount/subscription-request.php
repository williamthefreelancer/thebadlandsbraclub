<?php
/**
 * Subscription request — annual membership or ticket path.
 *
 * @package BadlandsBra
 */

defined('ABSPATH') || exit;

$user_id    = get_current_user_id();
$status     = (string) get_user_meta($user_id, 'bb_subscription_request_status', true);
$note       = (string) get_user_meta($user_id, 'bb_subscription_request_note', true);
$plan_key   = (string) get_user_meta($user_id, 'bb_membership_plan', true);
$mem_status = (string) get_user_meta($user_id, 'bb_membership_status', true);
$annual_url = badlands_bra_annual_membership_checkout_url();
$ticket_url = badlands_bra_event_admission_checkout_url();
$has_annual = ($mem_status === 'active' && $plan_key === 'annual');
?>
<div class="bb-dash bb-dash--community">
	<header class="bb-dash-page-head">
		<p class="bb-dash-kicker"><?php esc_html_e('Subscription', 'badlands-bra'); ?></p>
		<h1><?php esc_html_e('Choose your path in', 'badlands-bra'); ?></h1>
		<p class="bb-dash-lede"><?php esc_html_e('12-month membership ($1,000) or night-by-night ($97). William still approves members-only access by hand.', 'badlands-bra'); ?></p>
	</header>

	<?php if ($has_annual) : ?>
		<p class="bb-dash-note" role="status">
			<?php esc_html_e('You already have 12-month membership. Manage renewals from Membership — use this page only if you need William to review a change.', 'badlands-bra'); ?>
			<a href="<?php echo esc_url(badlands_bra_my_account_url('membership')); ?>"><?php esc_html_e('Open membership', 'badlands-bra'); ?></a>
		</p>
	<?php elseif ($status === 'submitted') : ?>
		<p class="bb-dash-note" role="status">
			<?php esc_html_e('Your latest request is on file. Submit again to update the note or continue to checkout.', 'badlands-bra'); ?>
		</p>
	<?php endif; ?>

	<div class="bb-sub-plans" role="list">
		<article class="bb-sub-plan bb-sub-plan--primary" role="listitem">
			<p class="bb-dash-kicker"><?php esc_html_e('Membership', 'badlands-bra'); ?></p>
			<p class="bb-sub-plan__price"><?php esc_html_e('$1,000', 'badlands-bra'); ?></p>
			<p class="bb-sub-plan__term"><?php esc_html_e('12 months', 'badlands-bra'); ?></p>
			<p class="bb-sub-plan__copy"><?php esc_html_e('Year-round club membership. Renews on a 12-month cycle.', 'badlands-bra'); ?></p>
			<a class="home-btn home-btn--primary" href="<?php echo esc_url($annual_url); ?>">
				<?php esc_html_e('Buy membership', 'badlands-bra'); ?>
			</a>
		</article>
		<article class="bb-sub-plan" role="listitem">
			<p class="bb-dash-kicker"><?php esc_html_e('Tickets', 'badlands-bra'); ?></p>
			<p class="bb-sub-plan__price"><?php esc_html_e('$97', 'badlands-bra'); ?></p>
			<p class="bb-sub-plan__term"><?php esc_html_e('Per gathering', 'badlands-bra'); ?></p>
			<p class="bb-sub-plan__copy"><?php esc_html_e('Pay per private night. Exact location is sent after purchase.', 'badlands-bra'); ?></p>
			<div class="bb-sub-plan__actions">
				<?php if ($ticket_url) : ?>
					<a class="home-btn home-btn--ghost" href="<?php echo esc_url($ticket_url); ?>">
						<?php esc_html_e('Buy $97 ticket', 'badlands-bra'); ?>
					</a>
				<?php endif; ?>
				<a class="home-btn home-btn--ghost" href="<?php echo esc_url(badlands_bra_my_account_url('invitations')); ?>">
					<?php esc_html_e('Open invitations', 'badlands-bra'); ?>
				</a>
			</div>
		</article>
	</div>

	<section class="bb-dash-section bb-dash-section--quiet" aria-labelledby="bb-sub-request">
		<div class="bb-dash-section__head">
			<h2 id="bb-sub-request"><?php esc_html_e('Or ask William first', 'badlands-bra'); ?></h2>
		</div>
		<p class="bb-dash-muted"><?php esc_html_e('Prefer a review before checkout? Send a note — no charge until you choose to buy.', 'badlands-bra'); ?></p>

		<form class="bb-settings-form bb-settings-form--inline" method="post" action="">
			<?php wp_nonce_field('bb_community_subscription_request', 'bb_community_nonce'); ?>
			<input type="hidden" name="bb_community_action" value="subscription_request">

			<div class="bb-settings-grid">
				<label class="bb-field">
					<span><?php esc_html_e('Plan', 'badlands-bra'); ?></span>
					<select name="request_plan">
						<option value="annual"><?php esc_html_e('12-month membership ($1,000)', 'badlands-bra'); ?></option>
						<option value="ticket"><?php esc_html_e('Private gathering tickets ($97)', 'badlands-bra'); ?></option>
					</select>
				</label>
				<label class="bb-field">
					<span><?php esc_html_e('After submitting', 'badlands-bra'); ?></span>
					<select name="request_intent">
						<option value="buy"><?php esc_html_e('Continue to checkout', 'badlands-bra'); ?></option>
						<option value="review"><?php esc_html_e('Ask William to review first', 'badlands-bra'); ?></option>
					</select>
				</label>
			</div>
			<label class="bb-field">
				<span><?php esc_html_e('Note to William', 'badlands-bra'); ?></span>
				<textarea name="request_note" rows="4" placeholder="<?php esc_attr_e('Anything he should know — region, timing, prior nights…', 'badlands-bra'); ?>"><?php echo esc_textarea($note); ?></textarea>
			</label>
			<div class="bb-settings-actions">
				<button type="submit" class="home-btn home-btn--primary"><?php esc_html_e('Submit request', 'badlands-bra'); ?></button>
			</div>
		</form>
	</section>
</div>
