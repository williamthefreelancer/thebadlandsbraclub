<?php
/**
 * Conversion funnel helpers:
 * Landing → waiting-list apply → invitation → $97 event admission →
 * optional membership → manual approval by William → members-only events.
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
	exit;
}

const BADLANDS_BRA_EVENT_ADMISSION_PRICE = 97.0;
const BADLANDS_BRA_EVENT_ADMISSION_SKU = 'bb-event-admission-97';
const BADLANDS_BRA_EVENT_ADMISSION_OPTION = 'badlands_bra_event_admission_product_id';

/**
 * Ensure a $97 single-event admission WooCommerce product exists.
 */
function badlands_bra_ensure_event_admission_product(): int {
	if (!function_exists('wc_get_product')) {
		return 0;
	}

	$existing_id = (int) get_option(BADLANDS_BRA_EVENT_ADMISSION_OPTION, 0);
	if ($existing_id > 0) {
		$product = wc_get_product($existing_id);
		if ($product) {
			return $existing_id;
		}
	}

	$by_sku = function_exists('wc_get_product_id_by_sku')
		? (int) wc_get_product_id_by_sku(BADLANDS_BRA_EVENT_ADMISSION_SKU)
		: 0;
	if ($by_sku > 0) {
		update_option(BADLANDS_BRA_EVENT_ADMISSION_OPTION, $by_sku);
		return $by_sku;
	}

	$product = new WC_Product_Simple();
	$product->set_name(__('Private gathering ticket — $97', 'badlands-bra'));
	$product->set_status('publish');
	$product->set_catalog_visibility('hidden');
	$product->set_description(
		__('$97 ticket for a private gathering (including Bras & Draws). Exact location is emailed after purchase for recruiting privacy. Prefer year-round access? 12-month membership is $1,000.', 'badlands-bra')
	);
	$product->set_short_description(__('$97 per ticket for all private gatherings. Location sent after purchase.', 'badlands-bra'));
	$product->set_regular_price((string) BADLANDS_BRA_EVENT_ADMISSION_PRICE);
	$product->set_price((string) BADLANDS_BRA_EVENT_ADMISSION_PRICE);
	$product->set_sku(BADLANDS_BRA_EVENT_ADMISSION_SKU);
	$product->set_virtual(true);
	$product->set_sold_individually(true);
	$product_id = $product->save();

	if ($product_id > 0) {
		update_post_meta($product_id, '_bb_is_event_admission', 'yes');
		update_post_meta($product_id, BADLANDS_BRA_SUB_META_PLAN, 'ticket');
		update_post_meta($product_id, BADLANDS_BRA_SUB_META_INTERVAL, 0);
		update_post_meta($product_id, BADLANDS_BRA_SUB_META_PERIOD, 'none');
		update_option(BADLANDS_BRA_EVENT_ADMISSION_OPTION, $product_id);
	}

	return (int) $product_id;
}

/**
 * Keep official prices/names aligned when an admin is in wp-admin.
 */
function badlands_bra_sync_pricing_products(): void {
	if (!badlands_bra_wc_active() || !function_exists('wc_get_product')) {
		return;
	}

	$ticket_id = badlands_bra_ensure_event_admission_product();
	if ($ticket_id > 0) {
		$ticket = wc_get_product($ticket_id);
		if ($ticket) {
			$ticket->set_name(__('Private gathering ticket — $97', 'badlands-bra'));
			$ticket->set_regular_price((string) BADLANDS_BRA_EVENT_ADMISSION_PRICE);
			$ticket->set_price((string) BADLANDS_BRA_EVENT_ADMISSION_PRICE);
			$ticket->save();
			update_post_meta($ticket_id, BADLANDS_BRA_SUB_META_PLAN, 'ticket');
			update_post_meta($ticket_id, BADLANDS_BRA_SUB_META_INTERVAL, 0);
			update_post_meta($ticket_id, BADLANDS_BRA_SUB_META_PERIOD, 'none');
		}
	}

	$annual_id = badlands_bra_ensure_annual_membership_product();
	if ($annual_id > 0) {
		$annual = wc_get_product($annual_id);
		if ($annual) {
			$annual->set_name(__('Badlands Bra — 12-month membership', 'badlands-bra'));
			$annual->set_regular_price((string) BADLANDS_BRA_ANNUAL_PRICE);
			$annual->set_price((string) BADLANDS_BRA_ANNUAL_PRICE);
			$annual->save();
			update_post_meta($annual_id, BADLANDS_BRA_SUB_META_PLAN, 'annual');
			update_post_meta($annual_id, BADLANDS_BRA_SUB_META_INTERVAL, 1);
			update_post_meta($annual_id, BADLANDS_BRA_SUB_META_PERIOD, 'year');
		}
	}
}

add_action('admin_init', static function (): void {
	if (!current_user_can('manage_woocommerce')) {
		return;
	}
	if (get_transient('badlands_bra_pricing_synced')) {
		return;
	}
	badlands_bra_sync_pricing_products();
	set_transient('badlands_bra_pricing_synced', 1, DAY_IN_SECONDS);
});

function badlands_bra_get_event_admission_product_id(): int {
	$id = (int) get_option(BADLANDS_BRA_EVENT_ADMISSION_OPTION, 0);
	if ($id > 0) {
		return $id;
	}
	return badlands_bra_ensure_event_admission_product();
}

function badlands_bra_event_admission_checkout_url(int $event_id = 0, int $invitation_id = 0): string {
	$product_id = badlands_bra_get_event_admission_product_id();
	if ($product_id <= 0 || !function_exists('wc_get_checkout_url')) {
		return badlands_bra_my_account_url('invitations');
	}

	$args = ['add-to-cart' => $product_id];
	if ($event_id > 0) {
		$args['bb_event'] = $event_id;
	}
	if ($invitation_id > 0) {
		$args['bb_invite'] = $invitation_id;
	}

	return add_query_arg($args, wc_get_checkout_url());
}

/**
 * Attach invite/event context onto the cart item when adding the $97 product.
 *
 * @param array<string, mixed> $cart_item_data
 * @return array<string, mixed>
 */
function badlands_bra_cart_item_invite_data(array $cart_item_data, int $product_id): array {
	$admission_id = badlands_bra_get_event_admission_product_id();
	if ($admission_id <= 0 || $product_id !== $admission_id) {
		return $cart_item_data;
	}

	if (!empty($_REQUEST['bb_event'])) {
		$cart_item_data['bb_event_id'] = absint($_REQUEST['bb_event']);
	}
	if (!empty($_REQUEST['bb_invite'])) {
		$cart_item_data['bb_invite_id'] = absint($_REQUEST['bb_invite']);
	}

	if (!empty($cart_item_data['bb_event_id']) || !empty($cart_item_data['bb_invite_id'])) {
		$cart_item_data['unique_key'] = md5(($cart_item_data['bb_event_id'] ?? 0) . '-' . ($cart_item_data['bb_invite_id'] ?? 0) . '-' . microtime());
	}

	return $cart_item_data;
}
add_filter('woocommerce_add_cart_item_data', 'badlands_bra_cart_item_invite_data', 10, 2);

/**
 * Persist invite/event IDs onto the order line item.
 *
 * @param WC_Order_Item_Product $item
 * @param array<string, mixed>  $values
 */
function badlands_bra_checkout_create_order_line_item($item, string $cart_item_key, array $values): void {
	if (!empty($values['bb_event_id'])) {
		$item->add_meta_data('_bb_event_id', (int) $values['bb_event_id'], true);
	}
	if (!empty($values['bb_invite_id'])) {
		$item->add_meta_data('_bb_invite_id', (int) $values['bb_invite_id'], true);
	}
}
add_action('woocommerce_checkout_create_order_line_item', 'badlands_bra_checkout_create_order_line_item', 10, 3);

/**
 * After $97 admission is paid: mark invitation accepted, issue e-ticket stub, unlock membership path.
 */
function badlands_bra_fulfill_event_admission_order(int $order_id): void {
	if (!function_exists('wc_get_order')) {
		return;
	}

	$order = wc_get_order($order_id);
	if (!$order) {
		return;
	}

	$user_id = (int) $order->get_user_id();
	$admission_product = badlands_bra_get_event_admission_product_id();

	foreach ($order->get_items() as $item) {
		$product_id = (int) $item->get_product_id();
		$is_admission = $product_id === $admission_product
			|| get_post_meta($product_id, '_bb_is_event_admission', true) === 'yes';

		if (!$is_admission) {
			continue;
		}

		$event_id  = (int) $item->get_meta('_bb_event_id');
		$invite_id = (int) $item->get_meta('_bb_invite_id');

		if ($invite_id > 0) {
			update_post_meta($invite_id, '_bb_status', 'accepted_paid');
			update_post_meta($invite_id, '_bb_order_id', $order_id);
			update_post_meta($invite_id, '_bb_paid_at', time());
		}

		if ($user_id > 0) {
			update_user_meta($user_id, 'bb_has_event_admission', 1);
			update_user_meta($user_id, 'bb_last_event_order_id', $order_id);
			if ($event_id > 0) {
				update_user_meta($user_id, 'bb_last_event_id', $event_id);
				$ticket = badlands_bra_get_user_eticket_for_event($user_id, $event_id);
				if (!$ticket) {
					$ticket_id = badlands_bra_issue_eticket($user_id, $event_id, $order_id);
					$ticket    = $ticket_id > 0 ? get_post($ticket_id) : null;
				} else {
					update_post_meta($ticket->ID, '_bb_order_id', $order_id);
				}
				if ($ticket) {
					update_post_meta($ticket->ID, '_bb_attendance', 'confirmed');
					update_post_meta($ticket->ID, '_bb_confirmed_at', time());
					update_post_meta($ticket->ID, '_bb_status', 'issued');
				}
			}
		}

		do_action('badlands_bra_event_admission_paid', $user_id, $order_id, $event_id, $invite_id);
	}
}
add_action('woocommerce_order_status_completed', 'badlands_bra_fulfill_event_admission_order');
add_action('woocommerce_order_status_processing', 'badlands_bra_fulfill_event_admission_order');

/**
 * Invitation CPT — hosts send; guest accepts via $97 checkout.
 */
function badlands_bra_register_invitation_cpt(): void {
	register_post_type('bb_invitation', [
		'labels' => [
			'name'          => __('Invitations', 'badlands-bra'),
			'singular_name' => __('Invitation', 'badlands-bra'),
			'add_new_item'  => __('Add invitation', 'badlands-bra'),
			'edit_item'     => __('Edit invitation', 'badlands-bra'),
		],
		'public'          => false,
		'show_ui'         => true,
		'show_in_menu'    => true,
		'menu_icon'       => 'dashicons-email-alt',
		'supports'        => ['title'],
		'capability_type' => 'post',
		'map_meta_cap'    => true,
	]);
}
add_action('init', 'badlands_bra_register_invitation_cpt');

/**
 * @return list<WP_Post>
 */
function badlands_bra_get_user_invitations(int $user_id): array {
	if ($user_id <= 0) {
		return [];
	}

	return get_posts([
		'post_type'      => 'bb_invitation',
		'post_status'    => 'publish',
		'posts_per_page' => 20,
		'meta_query'     => [
			[
				'key'   => '_bb_user_id',
				'value' => $user_id,
			],
		],
		'orderby'        => 'date',
		'order'          => 'DESC',
	]);
}

/**
 * Create an invitation for a waiting-list applicant (host tooling / future admin UI).
 */
function badlands_bra_create_invitation(int $user_id, int $event_id = 0, string $note = ''): int {
	$user = get_userdata($user_id);
	$title = $user
		? sprintf(__('Invitation for %s', 'badlands-bra'), $user->display_name)
		: __('Invitation', 'badlands-bra');

	$id = (int) wp_insert_post([
		'post_type'   => 'bb_invitation',
		'post_status' => 'publish',
		'post_title'  => $title,
	], true);

	if ($id <= 0) {
		return 0;
	}

	update_post_meta($id, '_bb_user_id', $user_id);
	update_post_meta($id, '_bb_event_id', $event_id);
	update_post_meta($id, '_bb_status', 'offered');
	update_post_meta($id, '_bb_price', BADLANDS_BRA_EVENT_ADMISSION_PRICE);
	update_post_meta($id, '_bb_note', sanitize_textarea_field($note));
	update_post_meta($id, '_bb_offered_at', time());

	do_action('badlands_bra_invitation_created', $id, $user_id, $event_id);

	return $id;
}

function badlands_bra_invitation_meta_boxes(): void {
	add_meta_box(
		'bb_invitation_details',
		__('Invitation details', 'badlands-bra'),
		'badlands_bra_render_invitation_meta_box',
		'bb_invitation',
		'normal',
		'high'
	);
}
add_action('add_meta_boxes', 'badlands_bra_invitation_meta_boxes');

function badlands_bra_render_invitation_meta_box(WP_Post $post): void {
	wp_nonce_field('bb_invitation_save', 'bb_invitation_nonce');
	$user_id  = (int) get_post_meta($post->ID, '_bb_user_id', true);
	$event_id = (int) get_post_meta($post->ID, '_bb_event_id', true);
	$status   = (string) get_post_meta($post->ID, '_bb_status', true);
	$note     = (string) get_post_meta($post->ID, '_bb_note', true);

	echo '<p><label>User ID <input type="number" name="bb_invite_user_id" value="' . esc_attr((string) $user_id) . '" class="widefat"></label></p>';
	echo '<p><label>Event ID <input type="number" name="bb_invite_event_id" value="' . esc_attr((string) $event_id) . '" class="widefat"></label></p>';
	echo '<p><label>Status <select name="bb_invite_status" class="widefat">';
	foreach (['offered', 'accepted_paid', 'declined', 'expired'] as $s) {
		printf('<option value="%1$s"%2$s>%1$s</option>', esc_attr($s), selected($status, $s, false));
	}
	echo '</select></label></p>';
	echo '<p><label>Host note<br><textarea name="bb_invite_note" class="widefat" rows="4">' . esc_textarea($note) . '</textarea></label></p>';
	echo '<p class="description">' . esc_html__('Price for accepting is $97 (single-event admission product).', 'badlands-bra') . '</p>';
}

function badlands_bra_save_invitation_meta(int $post_id): void {
	if (!isset($_POST['bb_invitation_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['bb_invitation_nonce'])), 'bb_invitation_save')) {
		return;
	}
	if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
		return;
	}
	if (!current_user_can('edit_post', $post_id) || get_post_type($post_id) !== 'bb_invitation') {
		return;
	}

	update_post_meta($post_id, '_bb_user_id', absint($_POST['bb_invite_user_id'] ?? 0));
	update_post_meta($post_id, '_bb_event_id', absint($_POST['bb_invite_event_id'] ?? 0));
	$status = sanitize_key(wp_unslash($_POST['bb_invite_status'] ?? 'offered'));
	if (in_array($status, ['offered', 'accepted_paid', 'declined', 'expired'], true)) {
		update_post_meta($post_id, '_bb_status', $status);
	}
	update_post_meta($post_id, '_bb_note', sanitize_textarea_field(wp_unslash($_POST['bb_invite_note'] ?? '')));
	update_post_meta($post_id, '_bb_price', BADLANDS_BRA_EVENT_ADMISSION_PRICE);
}
add_action('save_post_bb_invitation', 'badlands_bra_save_invitation_meta');
