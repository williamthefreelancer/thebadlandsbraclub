<?php
/**
 * My Account navigation — Badlands members shell.
 *
 * @package BadlandsBra
 */

defined('ABSPATH') || exit;

$items = wc_get_account_menu_items();
?>
<nav class="bb-members-nav woocommerce-MyAccount-navigation" aria-label="<?php esc_attr_e('Member navigation', 'badlands-bra'); ?>">
	<a class="bb-members-nav__brand" href="<?php echo esc_url(badlands_bra_my_account_url()); ?>">
		<?php echo esc_html(get_bloginfo('name')); ?>
	</a>
	<ul class="bb-members-nav__list">
		<?php foreach ($items as $endpoint => $label) : ?>
			<li class="<?php echo esc_attr(wc_get_account_menu_item_classes($endpoint)); ?>">
				<a href="<?php echo esc_url(wc_get_account_endpoint_url($endpoint)); ?>">
					<?php echo esc_html($label); ?>
				</a>
			</li>
		<?php endforeach; ?>
	</ul>
</nav>
<?php
do_action('woocommerce_after_account_navigation');
