<?php
/**
 * Custom memberships & subscriptions (no paid plugin).
 *
 * Uses WooCommerce products + orders, a CPT for subscription records,
 * WP-Cron for renewals/expiry, and theme action hooks for status changes.
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
	exit;
}

const BADLANDS_BRA_SUB_CRON_HOOK = 'badlands_bra_process_subscriptions';
const BADLANDS_BRA_SUB_META_PLAN = '_bb_membership_plan';
const BADLANDS_BRA_SUB_META_INTERVAL = '_bb_membership_interval';
const BADLANDS_BRA_SUB_META_PERIOD = '_bb_membership_period';
const BADLANDS_BRA_ANNUAL_PRICE = 1000.0;
const BADLANDS_BRA_ANNUAL_SKU = 'bb-membership-annual-1000';
const BADLANDS_BRA_ANNUAL_OPTION = 'badlands_bra_annual_membership_product_id';

/**
 * Official pricing:
 * - $1,000 for 12 months membership
 * - $97 per ticket for private gatherings
 *
 * @return array<string, array{label:string,interval:int,period:string,price:float,price_hint:string}>
 */
function badlands_bra_membership_plans(): array {
	return [
		'guest_pending' => [
			'label'      => __('Pending admission', 'badlands-bra'),
			'interval'   => 0,
			'period'     => 'none',
			'price'      => 0.0,
			'price_hint' => __('No charge — awaiting review', 'badlands-bra'),
		],
		'ticket' => [
			'label'      => __('Private gathering ticket', 'badlands-bra'),
			'interval'   => 0,
			'period'     => 'none',
			'price'      => 97.0,
			'price_hint' => __('$97 per ticket for all private gatherings', 'badlands-bra'),
		],
		'annual' => [
			'label'      => __('12-month membership', 'badlands-bra'),
			'interval'   => 1,
			'period'     => 'year',
			'price'      => 1000.0,
			'price_hint' => __('$1,000 for 12 months', 'badlands-bra'),
		],
	];
}

/**
 * Ensure the $1,000 / 12-month membership product exists.
 */
function badlands_bra_ensure_annual_membership_product(): int {
	if (!function_exists('wc_get_product')) {
		return 0;
	}

	$existing_id = (int) get_option(BADLANDS_BRA_ANNUAL_OPTION, 0);
	if ($existing_id > 0) {
		$product = wc_get_product($existing_id);
		if ($product) {
			return $existing_id;
		}
	}

	$by_sku = function_exists('wc_get_product_id_by_sku')
		? (int) wc_get_product_id_by_sku(BADLANDS_BRA_ANNUAL_SKU)
		: 0;
	if ($by_sku > 0) {
		update_option(BADLANDS_BRA_ANNUAL_OPTION, $by_sku);
		update_post_meta($by_sku, BADLANDS_BRA_SUB_META_PLAN, 'annual');
		update_post_meta($by_sku, BADLANDS_BRA_SUB_META_INTERVAL, 1);
		update_post_meta($by_sku, BADLANDS_BRA_SUB_META_PERIOD, 'year');
		return $by_sku;
	}

	$product = new WC_Product_Simple();
	$product->set_name(__('Badlands Bra — 12-month membership', 'badlands-bra'));
	$product->set_status('publish');
	$product->set_catalog_visibility('visible');
	$product->set_description(
		__('Full club membership for 12 months at $1,000. After purchase, William A. Johnson still manually approves members-only access. Prefer night-by-night? Private gathering tickets are $97 each.', 'badlands-bra')
	);
	$product->set_short_description(__('$1,000 for 12 months — or buy $97 tickets per private gathering.', 'badlands-bra'));
	$product->set_regular_price((string) BADLANDS_BRA_ANNUAL_PRICE);
	$product->set_price((string) BADLANDS_BRA_ANNUAL_PRICE);
	$product->set_sku(BADLANDS_BRA_ANNUAL_SKU);
	$product->set_virtual(true);
	$product->set_sold_individually(true);
	$product_id = (int) $product->save();

	if ($product_id > 0) {
		update_post_meta($product_id, BADLANDS_BRA_SUB_META_PLAN, 'annual');
		update_post_meta($product_id, BADLANDS_BRA_SUB_META_INTERVAL, 1);
		update_post_meta($product_id, BADLANDS_BRA_SUB_META_PERIOD, 'year');
		update_option(BADLANDS_BRA_ANNUAL_OPTION, $product_id);
	}

	return $product_id;
}

function badlands_bra_get_annual_membership_product_id(): int {
	$id = (int) get_option(BADLANDS_BRA_ANNUAL_OPTION, 0);
	if ($id > 0) {
		return $id;
	}
	return badlands_bra_ensure_annual_membership_product();
}

function badlands_bra_annual_membership_checkout_url(): string {
	$product_id = badlands_bra_get_annual_membership_product_id();
	if ($product_id <= 0 || !function_exists('wc_get_checkout_url')) {
		return badlands_bra_my_account_url('membership');
	}
	return add_query_arg(['add-to-cart' => $product_id], wc_get_checkout_url());
}

function badlands_bra_register_subscription_cpt(): void {
	register_post_type('bb_subscription', [
		'labels' => [
			'name'          => __('Memberships', 'badlands-bra'),
			'singular_name' => __('Membership', 'badlands-bra'),
			'edit_item'     => __('Edit membership', 'badlands-bra'),
			'search_items'  => __('Search memberships', 'badlands-bra'),
			'not_found'     => __('No memberships found.', 'badlands-bra'),
		],
		'public'          => false,
		'show_ui'         => true,
		'show_in_menu'    => true,
		'menu_icon'       => 'dashicons-groups',
		'supports'        => ['title'],
		'capability_type' => 'post',
		'map_meta_cap'    => true,
	]);
}
add_action('init', 'badlands_bra_register_subscription_cpt');

/**
 * Mark simple products as membership plans via product data tab.
 */
function badlands_bra_product_membership_fields(): void {
	if (!function_exists('woocommerce_wp_select') || !function_exists('woocommerce_wp_text_input')) {
		return;
	}

	echo '<div class="options_group show_if_simple">';

	woocommerce_wp_select([
		'id'      => BADLANDS_BRA_SUB_META_PLAN,
		'label'   => __('Badlands membership plan', 'badlands-bra'),
		'options' => array_merge(
			['' => __('— Not a membership —', 'badlands-bra')],
			array_combine(
				array_keys(badlands_bra_membership_plans()),
				array_map(static fn(array $p): string => $p['label'], badlands_bra_membership_plans())
			)
		),
		'desc_tip'    => true,
		'description' => __('When purchased, creates/renews a custom membership subscription record.', 'badlands-bra'),
	]);

	woocommerce_wp_text_input([
		'id'                => BADLANDS_BRA_SUB_META_INTERVAL,
		'label'             => __('Billing interval', 'badlands-bra'),
		'type'              => 'number',
		'custom_attributes' => ['min' => '0', 'step' => '1'],
		'desc_tip'          => true,
		'description'       => __('Override plan interval (e.g. 1). Leave blank to use plan default.', 'badlands-bra'),
	]);

	woocommerce_wp_select([
		'id'      => BADLANDS_BRA_SUB_META_PERIOD,
		'label'   => __('Billing period', 'badlands-bra'),
		'options' => [
			''      => __('Use plan default', 'badlands-bra'),
			'day'   => __('Day', 'badlands-bra'),
			'week'  => __('Week', 'badlands-bra'),
			'month' => __('Month', 'badlands-bra'),
			'year'  => __('Year', 'badlands-bra'),
			'none'  => __('None (one-time / pending)', 'badlands-bra'),
		],
	]);

	echo '</div>';
}
add_action('woocommerce_product_options_general_product_data', 'badlands_bra_product_membership_fields');

function badlands_bra_save_product_membership_fields(int $post_id): void {
	$plan = isset($_POST[BADLANDS_BRA_SUB_META_PLAN]) ? sanitize_key(wp_unslash($_POST[BADLANDS_BRA_SUB_META_PLAN])) : '';
	if ($plan === '' || !isset(badlands_bra_membership_plans()[$plan])) {
		delete_post_meta($post_id, BADLANDS_BRA_SUB_META_PLAN);
	} else {
		update_post_meta($post_id, BADLANDS_BRA_SUB_META_PLAN, $plan);
	}

	if (isset($_POST[BADLANDS_BRA_SUB_META_INTERVAL]) && $_POST[BADLANDS_BRA_SUB_META_INTERVAL] !== '') {
		update_post_meta($post_id, BADLANDS_BRA_SUB_META_INTERVAL, max(0, (int) $_POST[BADLANDS_BRA_SUB_META_INTERVAL]));
	} else {
		delete_post_meta($post_id, BADLANDS_BRA_SUB_META_INTERVAL);
	}

	$period = isset($_POST[BADLANDS_BRA_SUB_META_PERIOD]) ? sanitize_key(wp_unslash($_POST[BADLANDS_BRA_SUB_META_PERIOD])) : '';
	if (in_array($period, ['day', 'week', 'month', 'year', 'none'], true)) {
		update_post_meta($post_id, BADLANDS_BRA_SUB_META_PERIOD, $period);
	} else {
		delete_post_meta($post_id, BADLANDS_BRA_SUB_META_PERIOD);
	}
}
add_action('woocommerce_process_product_meta', 'badlands_bra_save_product_membership_fields');

/**
 * @return array{plan:string,interval:int,period:string}|null
 */
function badlands_bra_get_product_membership_config(int $product_id): ?array {
	$plan = (string) get_post_meta($product_id, BADLANDS_BRA_SUB_META_PLAN, true);
	$plans = badlands_bra_membership_plans();
	if ($plan === '' || !isset($plans[$plan])) {
		return null;
	}

	$interval_meta = get_post_meta($product_id, BADLANDS_BRA_SUB_META_INTERVAL, true);
	$period_meta   = (string) get_post_meta($product_id, BADLANDS_BRA_SUB_META_PERIOD, true);

	$interval = $interval_meta !== '' && $interval_meta !== false
		? max(0, (int) $interval_meta)
		: (int) $plans[$plan]['interval'];

	$period = in_array($period_meta, ['day', 'week', 'month', 'year', 'none'], true)
		? $period_meta
		: (string) $plans[$plan]['period'];

	return [
		'plan'     => $plan,
		'interval' => $interval,
		'period'   => $period,
	];
}

function badlands_bra_calculate_next_payment(int $from_ts, int $interval, string $period): int {
	if ($interval <= 0 || $period === 'none') {
		return 0;
	}

	$dt = (new DateTimeImmutable('@' . $from_ts))->setTimezone(wp_timezone());
	$dt = match ($period) {
		'day'   => $dt->modify('+' . $interval . ' day'),
		'week'  => $dt->modify('+' . $interval . ' week'),
		'month' => $dt->modify('+' . $interval . ' month'),
		'year'  => $dt->modify('+' . $interval . ' year'),
		default => $dt,
	};

	return $dt->getTimestamp();
}

/**
 * Find active/pending subscription for a user + plan.
 */
function badlands_bra_find_user_subscription(int $user_id, string $plan = ''): int {
	$args = [
		'post_type'      => 'bb_subscription',
		'post_status'    => 'publish',
		'posts_per_page' => 1,
		'fields'         => 'ids',
		'meta_query'     => [
			[
				'key'   => '_bb_user_id',
				'value' => $user_id,
			],
		],
	];

	if ($plan !== '') {
		$args['meta_query'][] = [
			'key'   => '_bb_plan',
			'value' => $plan,
		];
	}

	$ids = get_posts($args);
	return isset($ids[0]) ? (int) $ids[0] : 0;
}

/**
 * @return list<int>
 */
function badlands_bra_get_user_subscriptions(int $user_id): array {
	$ids = get_posts([
		'post_type'      => 'bb_subscription',
		'post_status'    => 'publish',
		'posts_per_page' => 20,
		'fields'         => 'ids',
		'meta_query'     => [
			[
				'key'   => '_bb_user_id',
				'value' => $user_id,
			],
		],
	]);

	return array_map('intval', $ids);
}

/**
 * @param array<string, mixed> $args
 */
function badlands_bra_create_or_renew_subscription(array $args): int {
	$user_id    = (int) ($args['user_id'] ?? 0);
	$plan       = sanitize_key((string) ($args['plan'] ?? 'monthly'));
	$interval   = max(0, (int) ($args['interval'] ?? 1));
	$period     = sanitize_key((string) ($args['period'] ?? 'month'));
	$product_id = (int) ($args['product_id'] ?? 0);
	$order_id   = (int) ($args['order_id'] ?? 0);
	$status     = sanitize_key((string) ($args['status'] ?? 'active'));

	if ($user_id <= 0) {
		return 0;
	}

	$now      = time();
	$existing = badlands_bra_find_user_subscription($user_id, $plan);
	$next     = badlands_bra_calculate_next_payment($now, $interval, $period);

	$user = get_userdata($user_id);
	$title = sprintf(
		'%s — %s',
		$user ? $user->display_name : ('User #' . $user_id),
		badlands_bra_membership_plans()[$plan]['label'] ?? $plan
	);

	if ($existing > 0) {
		$sub_id = $existing;
		wp_update_post([
			'ID'         => $sub_id,
			'post_title' => $title,
		]);
		$old_status = (string) get_post_meta($sub_id, '_bb_status', true);
	} else {
		$sub_id = (int) wp_insert_post([
			'post_type'   => 'bb_subscription',
			'post_status' => 'publish',
			'post_title'  => $title,
		], true);
		if ($sub_id <= 0) {
			return 0;
		}
		$old_status = '';
	}

	update_post_meta($sub_id, '_bb_user_id', $user_id);
	update_post_meta($sub_id, '_bb_plan', $plan);
	update_post_meta($sub_id, '_bb_interval', $interval);
	update_post_meta($sub_id, '_bb_period', $period);
	update_post_meta($sub_id, '_bb_status', $status);
	update_post_meta($sub_id, '_bb_product_id', $product_id);
	update_post_meta($sub_id, '_bb_last_order_id', $order_id);
	update_post_meta($sub_id, '_bb_started_at', (int) (get_post_meta($sub_id, '_bb_started_at', true) ?: $now));
	update_post_meta($sub_id, '_bb_renewed_at', $now);
	update_post_meta($sub_id, '_bb_next_payment', $next);
	if ($next > 0) {
		update_post_meta($sub_id, '_bb_expires_at', $next);
	}

	update_user_meta($user_id, 'bb_membership_plan', $plan);
	update_user_meta($user_id, 'bb_membership_status', $status);
	update_user_meta($user_id, 'bb_subscription_id', $sub_id);

	/**
	 * Fires whenever a membership subscription is created or renewed.
	 *
	 * @param int    $sub_id
	 * @param int    $user_id
	 * @param string $status
	 * @param string $old_status
	 */
	do_action('badlands_bra_subscription_saved', $sub_id, $user_id, $status, $old_status);

	if ($old_status !== $status) {
		do_action('badlands_bra_subscription_status_changed', $sub_id, $user_id, $status, $old_status);
	}

	if ($status === 'active') {
		do_action('badlands_bra_membership_activated', $user_id, $sub_id, $plan);
	}

	return $sub_id;
}

function badlands_bra_set_subscription_status(int $sub_id, string $status): void {
	$allowed = ['active', 'pending', 'on-hold', 'cancelled', 'expired'];
	if (!in_array($status, $allowed, true)) {
		return;
	}

	$old     = (string) get_post_meta($sub_id, '_bb_status', true);
	$user_id = (int) get_post_meta($sub_id, '_bb_user_id', true);
	$plan    = (string) get_post_meta($sub_id, '_bb_plan', true);

	update_post_meta($sub_id, '_bb_status', $status);
	if ($user_id > 0) {
		update_user_meta($user_id, 'bb_membership_status', $status);
	}

	if ($old !== $status) {
		do_action('badlands_bra_subscription_status_changed', $sub_id, $user_id, $status, $old);
	}

	if ($status === 'expired') {
		do_action('badlands_bra_membership_expired', $user_id, $sub_id, $plan);
	}
	if ($status === 'cancelled') {
		do_action('badlands_bra_membership_cancelled', $user_id, $sub_id, $plan);
	}
}

/**
 * When a WC order completes, activate membership products on the order.
 */
function badlands_bra_order_activate_memberships(int $order_id): void {
	if (!function_exists('wc_get_order')) {
		return;
	}

	$order = wc_get_order($order_id);
	if (!$order) {
		return;
	}

	$user_id = (int) $order->get_user_id();
	if ($user_id <= 0) {
		return;
	}

	foreach ($order->get_items() as $item) {
		$product_id = (int) $item->get_product_id();
		$config     = badlands_bra_get_product_membership_config($product_id);
		if (!$config) {
			continue;
		}

		$status = $config['period'] === 'none' ? 'pending' : 'active';

		badlands_bra_create_or_renew_subscription([
			'user_id'    => $user_id,
			'plan'       => $config['plan'],
			'interval'   => $config['interval'],
			'period'     => $config['period'],
			'product_id' => $product_id,
			'order_id'   => $order_id,
			'status'     => $status,
		]);
	}
}
add_action('woocommerce_order_status_completed', 'badlands_bra_order_activate_memberships');
add_action('woocommerce_order_status_processing', 'badlands_bra_order_activate_memberships');

/**
 * Create a pending (free) membership stub when someone applies.
 */
function badlands_bra_create_pending_membership(int $user_id): int {
	return badlands_bra_create_or_renew_subscription([
		'user_id'  => $user_id,
		'plan'     => 'guest_pending',
		'interval' => 0,
		'period'   => 'none',
		'status'   => 'pending',
	]);
}

/**
 * Schedule daily subscription processor.
 */
function badlands_bra_schedule_subscription_cron(): void {
	if (!wp_next_scheduled(BADLANDS_BRA_SUB_CRON_HOOK)) {
		wp_schedule_event(time() + HOUR_IN_SECONDS, 'hourly', BADLANDS_BRA_SUB_CRON_HOOK);
	}
}
add_action('wp', 'badlands_bra_schedule_subscription_cron');

/**
 * Cron: expire past-due memberships; attempt renewal orders for due subscriptions.
 */
function badlands_bra_process_subscriptions_cron(): void {
	$now = time();

	$due = get_posts([
		'post_type'      => 'bb_subscription',
		'post_status'    => 'publish',
		'posts_per_page' => 50,
		'fields'         => 'ids',
		'meta_query'     => [
			'relation' => 'AND',
			[
				'key'   => '_bb_status',
				'value' => 'active',
			],
			[
				'key'     => '_bb_next_payment',
				'value'   => $now,
				'compare' => '<=',
				'type'    => 'NUMERIC',
			],
			[
				'key'     => '_bb_next_payment',
				'value'   => 0,
				'compare' => '>',
				'type'    => 'NUMERIC',
			],
		],
	]);

	foreach ($due as $sub_id) {
		$sub_id = (int) $sub_id;
		$user_id = (int) get_post_meta($sub_id, '_bb_user_id', true);
		$product_id = (int) get_post_meta($sub_id, '_bb_product_id', true);
		$plan = (string) get_post_meta($sub_id, '_bb_plan', true);
		$interval = (int) get_post_meta($sub_id, '_bb_interval', true);
		$period = (string) get_post_meta($sub_id, '_bb_period', true);

		/**
		 * Allow gateways / custom code to charge renewal. Return order ID on success, 0/false on fail.
		 *
		 * @param int $order_id
		 * @param int $sub_id
		 * @param int $user_id
		 * @param int $product_id
		 */
		$renewal_order_id = (int) apply_filters('badlands_bra_create_renewal_order', 0, $sub_id, $user_id, $product_id);

		if ($renewal_order_id > 0) {
			$next = badlands_bra_calculate_next_payment($now, $interval, $period);
			update_post_meta($sub_id, '_bb_last_order_id', $renewal_order_id);
			update_post_meta($sub_id, '_bb_renewed_at', $now);
			update_post_meta($sub_id, '_bb_next_payment', $next);
			update_post_meta($sub_id, '_bb_expires_at', $next);
			do_action('badlands_bra_membership_renewed', $user_id, $sub_id, $plan, $renewal_order_id);
			continue;
		}

		// Soft grace: mark on-hold first, then expire after 3 days without payment.
		$grace_key = '_bb_past_due_since';
		$past_due  = (int) get_post_meta($sub_id, $grace_key, true);
		if ($past_due <= 0) {
			update_post_meta($sub_id, $grace_key, $now);
			badlands_bra_set_subscription_status($sub_id, 'on-hold');
			do_action('badlands_bra_membership_past_due', $user_id, $sub_id, $plan);
			continue;
		}

		if (($now - $past_due) >= 3 * DAY_IN_SECONDS) {
			badlands_bra_set_subscription_status($sub_id, 'expired');
			delete_post_meta($sub_id, $grace_key);
		}
	}

	do_action('badlands_bra_subscriptions_cron_ran', $now, $due);
}
add_action(BADLANDS_BRA_SUB_CRON_HOOK, 'badlands_bra_process_subscriptions_cron');

/**
 * Default renewal stub: creates a pending manual renewal order when WC is present.
 * Replace via `badlands_bra_create_renewal_order` filter for real card-on-file charging.
 */
function badlands_bra_default_renewal_order(int $order_id, int $sub_id, int $user_id, int $product_id): int {
	if ($order_id > 0 || !function_exists('wc_create_order') || $product_id <= 0 || $user_id <= 0) {
		return $order_id;
	}

	try {
		$order = wc_create_order(['customer_id' => $user_id]);
		$order->add_product(wc_get_product($product_id), 1);
		$order->set_status('pending');
		$order->update_meta_data('_bb_renewal_for_subscription', $sub_id);
		$order->calculate_totals();
		$order->save();

		do_action('badlands_bra_renewal_order_created', $order->get_id(), $sub_id, $user_id);

		return (int) $order->get_id();
	} catch (Throwable $e) {
		return 0;
	}
}
add_filter('badlands_bra_create_renewal_order', 'badlands_bra_default_renewal_order', 10, 4);

function badlands_bra_user_has_active_membership(int $user_id = 0): bool {
	if ($user_id <= 0) {
		$user_id = get_current_user_id();
	}
	if ($user_id <= 0) {
		return false;
	}

	$status = (string) get_user_meta($user_id, 'bb_membership_status', true);
	return $status === 'active' && badlands_bra_is_member_approved($user_id);
}

function badlands_bra_subscription_meta_boxes(): void {
	add_meta_box(
		'bb_subscription_details',
		__('Membership details', 'badlands-bra'),
		'badlands_bra_render_subscription_meta_box',
		'bb_subscription',
		'normal',
		'high'
	);
}
add_action('add_meta_boxes', 'badlands_bra_subscription_meta_boxes');

function badlands_bra_render_subscription_meta_box(WP_Post $post): void {
	$keys = [
		'_bb_user_id'       => __('User ID', 'badlands-bra'),
		'_bb_plan'          => __('Plan', 'badlands-bra'),
		'_bb_status'        => __('Status', 'badlands-bra'),
		'_bb_interval'      => __('Interval', 'badlands-bra'),
		'_bb_period'        => __('Period', 'badlands-bra'),
		'_bb_product_id'    => __('Product ID', 'badlands-bra'),
		'_bb_last_order_id' => __('Last order', 'badlands-bra'),
		'_bb_next_payment'  => __('Next payment (unix)', 'badlands-bra'),
		'_bb_expires_at'    => __('Expires (unix)', 'badlands-bra'),
	];

	echo '<table class="widefat striped"><tbody>';
	foreach ($keys as $key => $label) {
		$value = get_post_meta($post->ID, $key, true);
		if (in_array($key, ['_bb_next_payment', '_bb_expires_at'], true) && (int) $value > 0) {
			$value = wp_date('Y-m-d H:i', (int) $value) . ' (' . (int) $value . ')';
		}
		echo '<tr><th style="width:30%;text-align:left;">' . esc_html($label) . '</th><td>' . esc_html((string) $value) . '</td></tr>';
	}
	echo '</tbody></table>';
}

/**
 * Clear cron on theme switch away.
 */
function badlands_bra_clear_subscription_cron(): void {
	$timestamp = wp_next_scheduled(BADLANDS_BRA_SUB_CRON_HOOK);
	if ($timestamp) {
		wp_unschedule_event($timestamp, BADLANDS_BRA_SUB_CRON_HOOK);
	}
}
add_action('switch_theme', 'badlands_bra_clear_subscription_cron');
