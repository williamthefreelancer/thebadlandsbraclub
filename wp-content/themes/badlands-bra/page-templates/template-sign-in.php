<?php
/**
 * Template Name: Sign in
 * Description: Member sign-in → WooCommerce My Account dashboard.
 */
get_header('auth');

$apply_url = badlands_bra_page_url('apply');
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['badlands_signin_nonce'])) {
	if (wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['badlands_signin_nonce'])), 'badlands_signin')) {
		$identifier = isset($_POST['identifier']) ? sanitize_text_field(wp_unslash($_POST['identifier'])) : '';
		$password = isset($_POST['password']) ? (string) wp_unslash($_POST['password']) : '';

		$user = null;
		if (is_email($identifier)) {
			$user = wp_authenticate($identifier, $password);
		} else {
			$user_obj = get_user_by('login', $identifier);
			if ($user_obj) {
				$user = wp_authenticate($user_obj->user_login, $password);
			} else {
				$user = new WP_Error('invalid', __('Invalid credentials.', 'badlands-bra'));
			}
		}

		if ($user instanceof WP_User) {
			wp_set_current_user($user->ID);
			wp_set_auth_cookie($user->ID);
			$dest = badlands_bra_my_account_url();
			wp_safe_redirect($dest);
			exit;
		}

		$error = __('Sign in failed. Use the account details from your waiting-list confirmation.', 'badlands-bra');
	}
}
?>
<div class="auth-shell">
	<div class="auth-shell__inner">
		<div class="auth-card">
			<a class="auth-card__brand" href="<?php echo esc_url(home_url('/')); ?>"><?php echo esc_html(get_bloginfo('name')); ?></a>
			<p class="auth-card__tag"><?php esc_html_e('Private membership for the ENM community', 'badlands-bra'); ?></p>

			<h1><?php esc_html_e('Sign in', 'badlands-bra'); ?></h1>
			<p class="lede"><?php esc_html_e('Use the account from your waiting-list application. Full members-only nights unlock after William approves you.', 'badlands-bra'); ?></p>

			<?php if ($error) : ?>
				<p class="lede" style="color:#e8a090;"><?php echo esc_html($error); ?></p>
			<?php endif; ?>

			<form method="post" novalidate>
				<?php wp_nonce_field('badlands_signin', 'badlands_signin_nonce'); ?>

				<div class="bb-field">
					<label for="identifier"><?php esc_html_e('Email or username', 'badlands-bra'); ?></label>
					<input id="identifier" name="identifier" type="text" required placeholder="<?php esc_attr_e('you@email.com', 'badlands-bra'); ?>">
				</div>

				<div class="bb-field">
					<label for="password"><?php esc_html_e('Password', 'badlands-bra'); ?></label>
					<input id="password" name="password" type="password" required placeholder="••••••••">
				</div>

				<div class="bb-actions">
					<button class="home-btn home-btn--primary" type="submit" style="width:100%;"><?php esc_html_e('Sign in', 'badlands-bra'); ?></button>
				</div>
			</form>

			<p class="bb-note">
				<?php esc_html_e('New here?', 'badlands-bra'); ?>
				<a href="<?php echo esc_url($apply_url); ?>"><?php esc_html_e('Join the waiting list', 'badlands-bra'); ?></a>
			</p>
		</div>
	</div>
</div>
<?php
get_footer('auth');
