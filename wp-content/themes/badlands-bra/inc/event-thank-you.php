<?php
/**
 * Per-event thank-you pages: ticket download + next steps.
 * URL: /events/{slug}/thank-you/
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
	exit;
}

/**
 * Register thank-you endpoint on event permalinks.
 */
function badlands_bra_register_event_thank_you_endpoint(): void {
	add_rewrite_endpoint('thank-you', EP_PERMALINK);
}
add_action('init', 'badlands_bra_register_event_thank_you_endpoint');

/**
 * Flush once after thank-you rewrite is introduced.
 */
function badlands_bra_maybe_flush_event_thank_you_rewrites(): void {
	if (get_option('badlands_bra_event_thank_you_rewrite_v1')) {
		return;
	}
	flush_rewrite_rules(false);
	update_option('badlands_bra_event_thank_you_rewrite_v1', 1);
}
add_action('init', 'badlands_bra_maybe_flush_event_thank_you_rewrites', 99);

/**
 * Whether the current request is an event thank-you page.
 */
function badlands_bra_is_event_thank_you(): bool {
	if (!is_singular('bb_event')) {
		return false;
	}

	global $wp_query;
	return is_array($wp_query->query_vars ?? null) && array_key_exists('thank-you', $wp_query->query_vars);
}

/**
 * Thank-you URL for a club event.
 */
function badlands_bra_event_thank_you_url(int $event_id): string {
	$permalink = get_permalink($event_id);
	if (!$permalink) {
		return home_url('/');
	}

	return trailingslashit($permalink) . 'thank-you/';
}

/**
 * Load thank-you template for /events/{slug}/thank-you/.
 */
function badlands_bra_event_thank_you_template(string $template): string {
	if (!badlands_bra_is_event_thank_you()) {
		return $template;
	}

	$custom = locate_template(['single-bb_event-thank-you.php']);
	return $custom !== '' ? $custom : $template;
}
add_filter('template_include', 'badlands_bra_event_thank_you_template', 99);

/**
 * Document title for thank-you views.
 *
 * @param array<string, string> $parts
 * @return array<string, string>
 */
function badlands_bra_event_thank_you_document_title(array $parts): array {
	if (!badlands_bra_is_event_thank_you()) {
		return $parts;
	}

	$event = get_queried_object();
	$name  = ($event instanceof WP_Post) ? get_the_title($event) : __('Event', 'badlands-bra');
	$parts['title'] = sprintf(
		/* translators: %s: event title */
		__('You’re in — %s', 'badlands-bra'),
		$name
	);

	return $parts;
}
add_filter('document_title_parts', 'badlands_bra_event_thank_you_document_title');

/**
 * Default next steps when William has not filled custom ones.
 *
 * @return list<string>
 */
function badlands_bra_default_event_next_steps(int $event_id): array {
	$audience = (string) (get_post_meta($event_id, '_bb_event_audience', true) ?: 'all');
	$members_only = $audience === 'members';

	if ($members_only) {
		return [
			__('Download your e-ticket and save the door code on your phone (screenshot is fine).', 'badlands-bra'),
			__('Re-read the dress code and requirements on the event page before you leave home.', 'badlands-bra'),
			__('Review the house guide — consent, honesty, and privacy still apply on the floor.', 'badlands-bra'),
			__('Arrive as directed. Phones stay put away unless a host says otherwise.', 'badlands-bra'),
		];
	}

	return [
		__('Download your e-ticket and keep the door code handy — you will show it at check-in.', 'badlands-bra'),
		__('Watch your email for the exact location. For recruiting privacy, the address is sent only after purchase.', 'badlands-bra'),
		__('Confirm dress code and any night-specific requirements on the event page.', 'badlands-bra'),
		__('Read the house guide once more before the night — consent and privacy protect the room.', 'badlands-bra'),
		__('Optional: open membership if you want year-round access after this gathering.', 'badlands-bra'),
	];
}

/**
 * Next steps for an event (custom meta lines or defaults).
 *
 * @return list<string>
 */
function badlands_bra_event_next_steps(int $event_id): array {
	$raw = trim((string) get_post_meta($event_id, '_bb_event_next_steps', true));
	if ($raw === '') {
		return badlands_bra_default_event_next_steps($event_id);
	}

	$lines = preg_split('/\r\n|\r|\n/', $raw) ?: [];
	$steps = [];
	foreach ($lines as $line) {
		$line = trim($line);
		if ($line !== '') {
			$steps[] = $line;
		}
	}

	return $steps !== [] ? $steps : badlands_bra_default_event_next_steps($event_id);
}

/**
 * Resolve event ID from a completed WooCommerce order (admission line item).
 */
function badlands_bra_order_event_id(int $order_id): int {
	if ($order_id <= 0 || !function_exists('wc_get_order')) {
		return 0;
	}

	$order = wc_get_order($order_id);
	if (!$order) {
		return 0;
	}

	$admission_product = function_exists('badlands_bra_get_event_admission_product_id')
		? badlands_bra_get_event_admission_product_id()
		: 0;

	foreach ($order->get_items() as $item) {
		$product_id = (int) $item->get_product_id();
		$is_admission = ($admission_product > 0 && $product_id === $admission_product)
			|| get_post_meta($product_id, '_bb_is_event_admission', true) === 'yes';

		if (!$is_admission) {
			continue;
		}

		$event_id = (int) $item->get_meta('_bb_event_id');
		if ($event_id > 0) {
			return $event_id;
		}
	}

	$user_id = (int) $order->get_user_id();
	if ($user_id > 0) {
		return (int) get_user_meta($user_id, 'bb_last_event_id', true);
	}

	return 0;
}

/**
 * After checkout, send paid guests to the event thank-you page.
 */
function badlands_bra_redirect_order_received_to_event_thank_you(): void {
	if (!function_exists('is_wc_endpoint_url') || !is_wc_endpoint_url('order-received')) {
		return;
	}

	global $wp;
	$order_id = absint($wp->query_vars['order-received'] ?? 0);
	if ($order_id <= 0) {
		return;
	}

	$event_id = badlands_bra_order_event_id($order_id);
	if ($event_id <= 0 || get_post_type($event_id) !== 'bb_event') {
		return;
	}

	$url = add_query_arg(
		[
			'bb_order' => $order_id,
			'bb_paid'  => '1',
		],
		badlands_bra_event_thank_you_url($event_id)
	);

	wp_safe_redirect($url);
	exit;
}
add_action('template_redirect', 'badlands_bra_redirect_order_received_to_event_thank_you', 5);
