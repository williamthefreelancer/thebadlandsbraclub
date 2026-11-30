<?php
/**
 * Branded login for WooCommerce My Account (logged out).
 *
 * @package BadlandsBra
 * @version 9.2.0
 */

defined('ABSPATH') || exit;

do_action('woocommerce_before_customer_login_form');
?>
<div class="bb-account-login">
	<div class="bb-account-login__card">
		<a class="bb-account-login__brand" href="<?php echo esc_url(home_url('/')); ?>">
			<img
				src="<?php echo esc_url(badlands_bra_asset('icons/female-body-icon.svg')); ?>"
				alt=""
				width="36"
				height="52"
			>
			<span><?php echo esc_html(get_bloginfo('name')); ?></span>
		</a>
		<p class="bb-account-login__tag"><?php esc_html_e('Private membership for the ENM community', 'badlands-bra'); ?></p>

		<h1><?php esc_html_e('Sign in', 'badlands-bra'); ?></h1>
		<p class="lede"><?php esc_html_e('Use the account from your waiting-list application. Full members-only nights unlock after William approves you.', 'badlands-bra'); ?></p>

		<form class="woocommerce-form woocommerce-form-login login" method="post" novalidate>
			<?php do_action('woocommerce_login_form_start'); ?>

			<div class="bb-field">
				<label for="username"><?php esc_html_e('Email or username', 'badlands-bra'); ?>&nbsp;<span class="required" aria-hidden="true">*</span></label>
				<input
					type="text"
					class="woocommerce-Input woocommerce-Input--text input-text"
					name="username"
					id="username"
					autocomplete="username"
					value="<?php echo (!empty($_POST['username'])) ? esc_attr(wp_unslash($_POST['username'])) : ''; ?>"
					required
					placeholder="<?php esc_attr_e('you@email.com', 'badlands-bra'); ?>"
				>
			</div>

			<div class="bb-field">
				<label for="password"><?php esc_html_e('Password', 'badlands-bra'); ?>&nbsp;<span class="required" aria-hidden="true">*</span></label>
				<input
					class="woocommerce-Input woocommerce-Input--text input-text"
					type="password"
					name="password"
					id="password"
					autocomplete="current-password"
					required
					placeholder="••••••••"
				>
			</div>

			<?php do_action('woocommerce_login_form'); ?>

			<div class="bb-field bb-field--check">
				<label for="rememberme">
					<input class="woocommerce-form__input woocommerce-form__input-checkbox" name="rememberme" type="checkbox" id="rememberme" value="forever">
					<span><?php esc_html_e('Remember me', 'badlands-bra'); ?></span>
				</label>
			</div>

			<?php wp_nonce_field('woocommerce-login', 'woocommerce-login-nonce'); ?>
			<button type="submit" class="home-btn home-btn--primary woocommerce-form-login__submit" name="login" value="<?php esc_attr_e('Sign in', 'badlands-bra'); ?>">
				<?php esc_html_e('Sign in', 'badlands-bra'); ?>
			</button>

			<p class="woocommerce-LostPassword lost_password">
				<a href="<?php echo esc_url(wp_lostpassword_url()); ?>"><?php esc_html_e('Lost your password?', 'badlands-bra'); ?></a>
			</p>

			<?php do_action('woocommerce_login_form_end'); ?>
		</form>

		<p class="bb-account-login__foot">
			<?php esc_html_e('New here?', 'badlands-bra'); ?>
			<a href="<?php echo esc_url(badlands_bra_page_url('apply')); ?>"><?php esc_html_e('Join the waiting list', 'badlands-bra'); ?></a>
		</p>
	</div>
</div>
<?php
do_action('woocommerce_after_customer_login_form');
