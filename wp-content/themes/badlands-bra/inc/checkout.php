<?php
/**
 * Multi-step WooCommerce checkout (Contact → Review → Payment).
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
	exit;
}

/**
 * Split order review + payment so each can live on its own step.
 */
function badlands_bra_checkout_split_order_review(): void {
	remove_action('woocommerce_checkout_order_review', 'woocommerce_order_review', 10);
	remove_action('woocommerce_checkout_order_review', 'woocommerce_checkout_payment', 20);
}
add_action('wp', 'badlands_bra_checkout_split_order_review');

/**
 * Body class for checkout chrome.
 *
 * @param list<string> $classes
 * @return list<string>
 */
function badlands_bra_checkout_body_class(array $classes): array {
	if (function_exists('is_checkout') && is_checkout() && !is_wc_endpoint_url()) {
		$classes[] = 'bb-checkout-page';
	}
	return $classes;
}
add_filter('body_class', 'badlands_bra_checkout_body_class');

/**
 * Assets for the stepped checkout order form.
 */
function badlands_bra_checkout_scripts(): void {
	if (!function_exists('is_checkout') || !is_checkout() || is_order_received_page()) {
		return;
	}

	wp_enqueue_style(
		'badlands-bra-checkout',
		get_template_directory_uri() . '/assets/css/checkout.css',
		['badlands-bra-theme'],
		BADLANDS_BRA_VERSION
	);

	wp_enqueue_script(
		'badlands-bra-checkout',
		get_template_directory_uri() . '/assets/js/checkout.js',
		['jquery'],
		BADLANDS_BRA_VERSION,
		true
	);

	wp_localize_script('badlands-bra-checkout', 'badlandsBraCheckout', [
		'i18n' => [
			'stepError' => __('Complete the highlighted fields before continuing.', 'badlands-bra'),
			'paymentError' => __('Choose a payment method before placing your order.', 'badlands-bra'),
		],
	]);
}
add_action('wp_enqueue_scripts', 'badlands_bra_checkout_scripts', 30);

/**
 * Style the place-order button to match theme CTAs.
 *
 * @param string $button_html
 */
function badlands_bra_order_button_html(string $button_html): string {
	$button_html = str_replace('class="button alt', 'class="button alt home-btn home-btn--primary', $button_html);
	return $button_html;
}
add_filter('woocommerce_order_button_html', 'badlands_bra_order_button_html');
