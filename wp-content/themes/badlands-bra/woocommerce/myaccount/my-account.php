<?php
/**
 * My Account page layout — members shell (logged in) or branded login.
 *
 * @package BadlandsBra
 */

defined('ABSPATH') || exit;

if (!is_user_logged_in()) {
	wc_get_template('myaccount/form-login.php');
	return;
}

do_action('woocommerce_before_account_navigation');
?>
<div class="bb-members-shell">
	<?php wc_get_template('myaccount/navigation.php'); ?>

	<div class="bb-members-main woocommerce-MyAccount-content">
		<?php
		/**
		 * My Account content.
		 *
		 * @since 2.6.0
		 */
		do_action('woocommerce_account_content');
		?>
	</div>
</div>
