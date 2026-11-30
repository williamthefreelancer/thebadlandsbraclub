<?php
/**
 * WooCommerce My Account — custom member dashboard endpoints & nav.
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
	exit;
}

/**
 * @return array<string, array{label:string,approved_only:bool}>
 */
function badlands_bra_account_endpoints(): array {
	return [
		'dashboard'             => [
			'label'         => __('Home', 'badlands-bra'),
			'approved_only' => false,
		],
		'feed'                  => [
			'label'         => __('Feed', 'badlands-bra'),
			'approved_only' => false,
		],
		'discover'              => [
			'label'         => __('Discover', 'badlands-bra'),
			'approved_only' => true,
		],
		'calendar'              => [
			'label'         => __('Calendar', 'badlands-bra'),
			'approved_only' => true,
		],
		'my-bookings'           => [
			'label'         => __('My bookings', 'badlands-bra'),
			'approved_only' => true,
		],
		'invitations'           => [
			'label'         => __('Invitations', 'badlands-bra'),
			'approved_only' => true,
		],
		'forums'                => [
			'label'         => __('Forums', 'badlands-bra'),
			'approved_only' => true,
		],
		'membership'            => [
			'label'         => __('Membership', 'badlands-bra'),
			'approved_only' => false,
		],
		'subscription-request'  => [
			'label'         => __('Subscription', 'badlands-bra'),
			'approved_only' => false,
		],
		'profile-settings'      => [
			'label'         => __('Profile', 'badlands-bra'),
			'approved_only' => false,
		],
		'account-settings'      => [
			'label'         => __('Account', 'badlands-bra'),
			'approved_only' => false,
		],
		'house-guide'           => [
			'label'         => __('House guide', 'badlands-bra'),
			'approved_only' => false,
		],
		'help'                  => [
			'label'         => __('Help', 'badlands-bra'),
			'approved_only' => false,
		],
	];
}

function badlands_bra_wc_active(): bool {
	return class_exists('WooCommerce', false);
}

function badlands_bra_register_account_endpoints(): void {
	if (!badlands_bra_wc_active()) {
		return;
	}

	foreach (badlands_bra_account_endpoints() as $endpoint => $config) {
		if ($endpoint === 'dashboard') {
			continue;
		}
		add_rewrite_endpoint($endpoint, EP_ROOT | EP_PAGES);
	}
}
add_action('init', 'badlands_bra_register_account_endpoints');

/**
 * Flush rewrites once after theme update when endpoints change.
 */
function badlands_bra_maybe_flush_account_rewrites(): void {
	$version = '1.7.0';
	if (get_option('badlands_bra_account_endpoints_version') === $version) {
		return;
	}
	flush_rewrite_rules(false);
	update_option('badlands_bra_account_endpoints_version', $version);
}
add_action('init', 'badlands_bra_maybe_flush_account_rewrites', 20);

/**
 * @param array<string, string> $items
 * @return array<string, string>
 */
function badlands_bra_account_menu_items(array $items): array {
	$custom = [];
	foreach (badlands_bra_account_endpoints() as $endpoint => $config) {
		$key = $endpoint === 'dashboard' ? 'dashboard' : $endpoint;
		$custom[$key] = $config['label'];
	}

	// Keep logout at the end if present.
	if (isset($items['customer-logout'])) {
		$custom['customer-logout'] = $items['customer-logout'];
	}

	return $custom;
}
add_filter('woocommerce_account_menu_items', 'badlands_bra_account_menu_items');

function badlands_bra_query_vars(array $vars): array {
	foreach (array_keys(badlands_bra_account_endpoints()) as $endpoint) {
		if ($endpoint === 'dashboard') {
			continue;
		}
		$vars[] = $endpoint;
	}
	return $vars;
}
add_filter('woocommerce_get_query_vars', 'badlands_bra_query_vars');

/**
 * Render endpoint content from theme templates.
 */
function badlands_bra_render_account_endpoint(string $endpoint): void {
	$approved_only = badlands_bra_account_endpoints()[$endpoint]['approved_only'] ?? false;
	$approved      = badlands_bra_is_member_approved();

	if ($approved_only && !$approved) {
		wc_get_template(
			'myaccount/pending-gate.php',
			[
				'endpoint' => $endpoint,
				'label'    => badlands_bra_account_endpoints()[$endpoint]['label'] ?? $endpoint,
			],
			'',
			get_template_directory() . '/woocommerce/'
		);
		return;
	}

	$file = 'myaccount/' . $endpoint . '.php';
	$path = get_template_directory() . '/woocommerce/' . $file;
	if (is_readable($path)) {
		wc_get_template($file, [], '', get_template_directory() . '/woocommerce/');
		return;
	}

	echo '<div class="bb-dash-panel"><p>' . esc_html__('This section is coming soon.', 'badlands-bra') . '</p></div>';
}

function badlands_bra_bind_account_endpoint_content(): void {
	if (!badlands_bra_wc_active()) {
		return;
	}

	foreach (array_keys(badlands_bra_account_endpoints()) as $endpoint) {
		if ($endpoint === 'dashboard') {
			continue;
		}
		add_action(
			'woocommerce_account_' . $endpoint . '_endpoint',
			static function () use ($endpoint): void {
				badlands_bra_render_account_endpoint($endpoint);
			}
		);
	}
}
add_action('init', 'badlands_bra_bind_account_endpoint_content');

/**
 * Replace default dashboard content.
 */
function badlands_bra_override_dashboard(): void {
	remove_action('woocommerce_account_dashboard', 'woocommerce_account_dashboard');
}
add_action('init', 'badlands_bra_override_dashboard');

function badlands_bra_account_dashboard_content(): void {
	badlands_bra_render_account_endpoint('dashboard');
}
add_action('woocommerce_account_dashboard', 'badlands_bra_account_dashboard_content');

/**
 * Theme support + body class for members shell.
 */
function badlands_bra_wc_theme_support(): void {
	add_theme_support('woocommerce');
}
add_action('after_setup_theme', 'badlands_bra_wc_theme_support');

/**
 * @param list<string> $classes
 * @return list<string>
 */
function badlands_bra_account_body_class(array $classes): array {
	if (function_exists('is_account_page') && is_account_page()) {
		$classes[] = 'bb-members-account';
	}
	return $classes;
}
add_filter('body_class', 'badlands_bra_account_body_class');

/**
 * My Account URL helper (works before WC pages exist).
 */
function badlands_bra_my_account_url(string $endpoint = ''): string {
	if (badlands_bra_wc_active() && function_exists('wc_get_page_permalink')) {
		$base = wc_get_page_permalink('myaccount');
		if (is_string($base) && $base !== '') {
			if ($endpoint === '' || $endpoint === 'dashboard') {
				return $base;
			}
			return wc_get_endpoint_url($endpoint, '', $base);
		}
	}

	$slug = 'my-account';
	if ($endpoint !== '' && $endpoint !== 'dashboard') {
		return home_url('/' . $slug . '/' . $endpoint . '/');
	}
	return home_url('/' . $slug . '/');
}

/**
 * Enqueue members dashboard assets on account pages.
 */
function badlands_bra_account_assets(): void {
	if (!function_exists('is_account_page') || !is_account_page()) {
		return;
	}

	wp_enqueue_style(
		'badlands-bra-members',
		get_template_directory_uri() . '/assets/css/members.css',
		['badlands-bra-theme'],
		BADLANDS_BRA_VERSION
	);
}
add_action('wp_enqueue_scripts', 'badlands_bra_account_assets', 20);

