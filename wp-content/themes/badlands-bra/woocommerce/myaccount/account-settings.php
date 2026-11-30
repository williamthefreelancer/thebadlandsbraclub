<?php
/**
 * Account settings — email, password, notifications.
 *
 * @package BadlandsBra
 */

defined('ABSPATH') || exit;

$user_id = get_current_user_id();
$user    = get_userdata($user_id);
$pref    = (string) get_user_meta($user_id, 'bb_preferred_contact', true);
$nights  = (int) get_user_meta($user_id, 'bb_notify_nights', true);
$forum   = (int) get_user_meta($user_id, 'bb_notify_forum', true);
$feed    = (int) get_user_meta($user_id, 'bb_notify_feed', true);

if ($pref === '') {
	$pref = 'email';
}
if (get_user_meta($user_id, 'bb_notify_nights', true) === '') {
	$nights = 1;
}
if (get_user_meta($user_id, 'bb_notify_feed', true) === '') {
	$feed = 1;
}
?>
<div class="bb-dash bb-dash--settings">
	<header class="bb-dash-page-head">
		<p class="bb-dash-kicker"><?php esc_html_e('Account', 'badlands-bra'); ?></p>
		<h1><?php esc_html_e('Sign-in & alerts', 'badlands-bra'); ?></h1>
		<p class="bb-dash-lede"><?php esc_html_e('Email, password, and how we reach you about nights and club notes.', 'badlands-bra'); ?></p>
	</header>

	<form class="bb-settings-form" method="post" action="">
		<?php wp_nonce_field('bb_community_account_settings', 'bb_community_nonce'); ?>
		<input type="hidden" name="bb_community_action" value="account_settings">

		<section class="bb-dash-section" aria-labelledby="bb-account-signin">
			<div class="bb-dash-section__head">
				<h2 id="bb-account-signin"><?php esc_html_e('Sign-in', 'badlands-bra'); ?></h2>
			</div>
			<label class="bb-field">
				<span><?php esc_html_e('Email', 'badlands-bra'); ?></span>
				<input type="email" name="account_email" required value="<?php echo esc_attr($user ? $user->user_email : ''); ?>">
			</label>
			<div class="bb-settings-grid">
				<label class="bb-field">
					<span><?php esc_html_e('New password', 'badlands-bra'); ?></span>
					<input type="password" name="password_1" autocomplete="new-password" minlength="8" placeholder="<?php esc_attr_e('Leave blank to keep current', 'badlands-bra'); ?>">
				</label>
				<label class="bb-field">
					<span><?php esc_html_e('Confirm password', 'badlands-bra'); ?></span>
					<input type="password" name="password_2" autocomplete="new-password" minlength="8">
				</label>
			</div>
		</section>

		<section class="bb-dash-section" aria-labelledby="bb-account-contact">
			<div class="bb-dash-section__head">
				<h2 id="bb-account-contact"><?php esc_html_e('Contact preference', 'badlands-bra'); ?></h2>
			</div>
			<label class="bb-field bb-field--narrow">
				<span><?php esc_html_e('Preferred contact', 'badlands-bra'); ?></span>
				<select name="preferred_contact">
					<option value="email" <?php selected($pref, 'email'); ?>><?php esc_html_e('Email', 'badlands-bra'); ?></option>
					<option value="phone" <?php selected($pref, 'phone'); ?>><?php esc_html_e('Phone', 'badlands-bra'); ?></option>
					<option value="either" <?php selected($pref, 'either'); ?>><?php esc_html_e('Either', 'badlands-bra'); ?></option>
				</select>
			</label>
		</section>

		<section class="bb-dash-section bb-dash-section--quiet" aria-labelledby="bb-account-notify">
			<div class="bb-dash-section__head">
				<h2 id="bb-account-notify"><?php esc_html_e('Notifications', 'badlands-bra'); ?></h2>
			</div>
			<div class="bb-notify-list">
				<label class="bb-check">
					<input type="checkbox" name="notify_nights" value="1" <?php checked($nights, 1); ?>>
					<span>
						<strong><?php esc_html_e('Nights', 'badlands-bra'); ?></strong>
						<?php esc_html_e('Invitations and night reminders', 'badlands-bra'); ?>
					</span>
				</label>
				<label class="bb-check">
					<input type="checkbox" name="notify_feed" value="1" <?php checked($feed, 1); ?>>
					<span>
						<strong><?php esc_html_e('Feed', 'badlands-bra'); ?></strong>
						<?php esc_html_e('Club feed announcements', 'badlands-bra'); ?>
					</span>
				</label>
				<label class="bb-check">
					<input type="checkbox" name="notify_forum" value="1" <?php checked($forum, 1); ?>>
					<span>
						<strong><?php esc_html_e('Forums', 'badlands-bra'); ?></strong>
						<?php esc_html_e('Replies on threads you follow', 'badlands-bra'); ?>
					</span>
				</label>
			</div>
		</section>

		<div class="bb-settings-actions">
			<button type="submit" class="home-btn home-btn--primary"><?php esc_html_e('Save account settings', 'badlands-bra'); ?></button>
		</div>
	</form>
</div>
