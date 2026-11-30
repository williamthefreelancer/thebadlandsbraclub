<?php
/**
 * Profile settings — how you appear in the club.
 *
 * @package BadlandsBra
 */

defined('ABSPATH') || exit;

$user_id   = get_current_user_id();
$user      = get_userdata($user_id);
$city      = (string) get_user_meta($user_id, 'bb_city_region', true);
$bio       = (string) get_user_meta($user_id, 'bb_member_bio', true);
$phone     = (string) get_user_meta($user_id, 'billing_phone', true);
$photo     = (int) get_user_meta($user_id, 'bb_photo_id', true);
$photo_url = $photo ? wp_get_attachment_image_url($photo, 'medium') : '';
$initial   = $user && $user->display_name !== ''
	? strtoupper(substr($user->display_name, 0, 1))
	: 'B';
?>
<div class="bb-dash bb-dash--settings">
	<header class="bb-dash-page-head">
		<p class="bb-dash-kicker"><?php esc_html_e('Profile', 'badlands-bra'); ?></p>
		<h1><?php esc_html_e('How you show up', 'badlands-bra'); ?></h1>
		<p class="bb-dash-lede"><?php esc_html_e('Name, photo, and city for William’s review — not a public dating profile.', 'badlands-bra'); ?></p>
	</header>

	<form class="bb-settings-form" method="post" action="" enctype="multipart/form-data">
		<?php wp_nonce_field('bb_community_profile_settings', 'bb_community_nonce'); ?>
		<input type="hidden" name="bb_community_action" value="profile_settings">

		<section class="bb-profile-hero" aria-labelledby="bb-profile-photo-title">
			<div class="bb-profile-hero__avatar" aria-hidden="true">
				<?php if ($photo_url) : ?>
					<img src="<?php echo esc_url($photo_url); ?>" alt="" width="160" height="160">
				<?php else : ?>
					<span class="bb-profile-hero__initial"><?php echo esc_html($initial); ?></span>
				<?php endif; ?>
			</div>
			<div class="bb-profile-hero__copy">
				<h2 id="bb-profile-photo-title"><?php esc_html_e('Photo', 'badlands-bra'); ?></h2>
				<p><?php esc_html_e('A clear face photo helps host review. Keep it current.', 'badlands-bra'); ?></p>
				<label class="bb-file">
					<span class="home-btn home-btn--ghost"><?php esc_html_e('Choose photo', 'badlands-bra'); ?></span>
					<input type="file" name="profile_photo" accept="image/*">
				</label>
			</div>
		</section>

		<section class="bb-dash-section" aria-labelledby="bb-profile-identity">
			<div class="bb-dash-section__head">
				<h2 id="bb-profile-identity"><?php esc_html_e('Identity', 'badlands-bra'); ?></h2>
			</div>
			<div class="bb-settings-grid">
				<label class="bb-field">
					<span><?php esc_html_e('Display name', 'badlands-bra'); ?></span>
					<input type="text" name="display_name" required value="<?php echo esc_attr($user ? $user->display_name : ''); ?>">
				</label>
				<label class="bb-field">
					<span><?php esc_html_e('First name', 'badlands-bra'); ?></span>
					<input type="text" name="first_name" value="<?php echo esc_attr($user ? $user->first_name : ''); ?>">
				</label>
				<label class="bb-field">
					<span><?php esc_html_e('Phone', 'badlands-bra'); ?></span>
					<input type="tel" name="phone" value="<?php echo esc_attr($phone); ?>">
				</label>
				<label class="bb-field">
					<span><?php esc_html_e('City / region', 'badlands-bra'); ?></span>
					<input type="text" name="city_region" value="<?php echo esc_attr($city); ?>" placeholder="<?php esc_attr_e('Harrisburg, NC or Lynnfield, MA', 'badlands-bra'); ?>">
				</label>
			</div>
			<label class="bb-field">
				<span><?php esc_html_e('Short bio', 'badlands-bra'); ?></span>
				<textarea name="member_bio" rows="4" placeholder="<?php esc_attr_e('What you want hosts to know — optional.', 'badlands-bra'); ?>"><?php echo esc_textarea($bio); ?></textarea>
			</label>
		</section>

		<div class="bb-settings-actions">
			<button type="submit" class="home-btn home-btn--primary"><?php esc_html_e('Save profile', 'badlands-bra'); ?></button>
		</div>
	</form>
</div>
