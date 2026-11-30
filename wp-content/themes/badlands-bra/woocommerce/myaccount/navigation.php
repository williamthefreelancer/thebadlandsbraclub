<?php
/**
 * My Account navigation — Badlands members shell.
 *
 * @package BadlandsBra
 */

defined('ABSPATH') || exit;

$items     = wc_get_account_menu_items();
$approved  = badlands_bra_is_member_approved();
$status    = badlands_bra_get_member_status();
$first     = badlands_bra_member_first_name();

if ($status === 'approved') {
	$status_label = __('Approved member', 'badlands-bra');
} elseif ($status === 'declined') {
	$status_label = __('Declined', 'badlands-bra');
} else {
	$status_label = __('Pending review', 'badlands-bra');
}

$groups = [
	'nights' => [
		'label' => __('Nights', 'badlands-bra'),
		'keys'  => ['dashboard', 'feed', 'discover', 'calendar', 'my-bookings', 'invitations'],
	],
	'community' => [
		'label' => __('Community', 'badlands-bra'),
		'keys'  => ['forums'],
	],
	'club'   => [
		'label' => __('Club', 'badlands-bra'),
		'keys'  => ['membership', 'subscription-request', 'house-guide', 'help'],
	],
	'settings' => [
		'label' => __('Settings', 'badlands-bra'),
		'keys'  => ['profile-settings', 'account-settings'],
	],
];

$logout_key = isset($items['customer-logout']) ? 'customer-logout' : null;
?>
<aside class="bb-members-aside">
	<div class="bb-members-aside__brand">
		<a class="bb-members-nav__brand" href="<?php echo esc_url(badlands_bra_my_account_url()); ?>">
			<img
				src="<?php echo esc_url(badlands_bra_asset('icons/female-body-icon.svg')); ?>"
				alt=""
				width="22"
				height="32"
				class="bb-members-nav__logo"
			>
			<span><?php echo esc_html(get_bloginfo('name')); ?></span>
		</a>
		<div class="bb-members-aside__who">
			<span class="bb-members-aside__name"><?php echo esc_html($first); ?></span>
			<span class="bb-status bb-status--<?php echo esc_attr($approved ? 'approved' : 'pending'); ?>">
				<?php echo esc_html($status_label); ?>
			</span>
		</div>
	</div>

	<nav class="bb-members-nav woocommerce-MyAccount-navigation" aria-label="<?php esc_attr_e('Member navigation', 'badlands-bra'); ?>">
		<?php foreach ($groups as $group) : ?>
			<?php
			$group_items = [];
			foreach ($group['keys'] as $key) {
				if (isset($items[$key])) {
					$group_items[$key] = $items[$key];
				}
			}
			if (!$group_items) {
				continue;
			}
			?>
			<div class="bb-members-nav__group">
				<p class="bb-members-nav__label"><?php echo esc_html($group['label']); ?></p>
				<ul class="bb-members-nav__list">
					<?php foreach ($group_items as $endpoint => $label) : ?>
						<li class="<?php echo esc_attr(wc_get_account_menu_item_classes($endpoint)); ?>">
							<a href="<?php echo esc_url(wc_get_account_endpoint_url($endpoint)); ?>">
								<?php echo esc_html($label); ?>
							</a>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>
		<?php endforeach; ?>

		<?php if ($logout_key) : ?>
			<div class="bb-members-nav__group bb-members-nav__group--foot">
				<ul class="bb-members-nav__list">
					<li class="<?php echo esc_attr(wc_get_account_menu_item_classes($logout_key)); ?>">
						<a href="<?php echo esc_url(wc_get_account_endpoint_url($logout_key)); ?>">
							<?php echo esc_html($items[$logout_key]); ?>
						</a>
					</li>
				</ul>
			</div>
		<?php endif; ?>
	</nav>
</aside>
<?php
do_action('woocommerce_after_account_navigation');
