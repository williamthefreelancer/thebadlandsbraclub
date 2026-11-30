<?php
/**
 * Community surfaces — feed, forums, settings, subscription request.
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
	exit;
}

/**
 * Meetup-style listing rows for the shop / events discovery UI.
 *
 * @return list<array{
 *   id:string,
 *   name:string,
 *   audience:string,
 *   date:string,
 *   time:string,
 *   venue:string,
 *   summary:string,
 *   image:string,
 *   permalink:string,
 *   going:int,
 *   host:string,
 *   region:string,
 *   day_label:string,
 *   month_label:string
 * }>
 */
function badlands_bra_shop_event_listings(): array {
	$events = badlands_bra_published_club_events();
	$out    = [];

	foreach ($events as $i => $event) {
		$day_month = badlands_bra_event_day_month_labels((string) ($event['date'] ?? ''));
		$out[]     = [
			'id'          => (string) ($event['id'] ?? ''),
			'name'        => (string) ($event['name'] ?? ''),
			'audience'    => (string) ($event['audience'] ?? 'all'),
			'date'        => (string) ($event['date'] ?? ''),
			'time'        => (string) ($event['time'] ?? ''),
			'venue'       => (string) ($event['venue'] ?? ''),
			'summary'     => (string) ($event['summary'] ?? ''),
			'image'       => (string) ($event['image'] ?? badlands_bra_asset('images/home-hero.jpg')),
			'permalink'   => (string) ($event['permalink'] ?? ''),
			'going'       => 12 + ($i * 7) % 40,
			'host'        => __('Badlands Bra', 'badlands-bra'),
			'region'      => badlands_bra_event_region_label((string) ($event['venue'] ?? '')),
			'day_label'   => $day_month['day'],
			'month_label' => $day_month['month'],
		];
	}

	return $out;
}

/**
 * @return array{day:string,month:string}
 */
function badlands_bra_event_day_month_labels(string $datetime): array {
	$ts = strtotime($datetime);
	if ($ts === false) {
		return [
			'day'   => '—',
			'month' => __('TBD', 'badlands-bra'),
		];
	}

	return [
		'day'   => wp_date('j', $ts),
		'month' => strtoupper(wp_date('M', $ts)),
	];
}

function badlands_bra_event_region_label(string $venue): string {
	$v = strtolower($venue);
	if (str_contains($v, 'mass') || str_contains($v, 'salem') || str_contains($v, '781') || str_contains($v, 'lynnfield')) {
		return __('Massachusetts', 'badlands-bra');
	}
	if (str_contains($v, 'harrisburg') || str_contains($v, ' nc') || str_starts_with($v, 'nc')) {
		return __('North Carolina', 'badlands-bra');
	}
	if (str_contains($v, 'corridor') || str_contains($v, '↔') || str_contains($v, 'nc')) {
		return __('NC ↔ MA corridor', 'badlands-bra');
	}
	return __('Private venue', 'badlands-bra');
}

/**
 * @return list<array{id:string,author:string,tag:string,title:string,body:string,when:string}>
 */
function badlands_bra_feed_items(): array {
	return [
		[
			'id'     => 'feed-1',
			'author' => __('William', 'badlands-bra'),
			'tag'    => __('Announcement', 'badlands-bra'),
			'title'  => __('Bras & Draws invitations are opening', 'badlands-bra'),
			'body'   => __('Waiting-list members: watch Invitations. Accept and pay $97 for that single night — exact location lands after purchase.', 'badlands-bra'),
			'when'   => __('2 hours ago', 'badlands-bra'),
		],
		[
			'id'     => 'feed-2',
			'author' => __('House', 'badlands-bra'),
			'tag'    => __('House guide', 'badlands-bra'),
			'title'  => __('Phones stay away on the floor', 'badlands-bra'),
			'body'   => __('Protect the room. No candid shots unless the host says otherwise. Re-read the house guide before your next night.', 'badlands-bra'),
			'when'   => __('Yesterday', 'badlands-bra'),
		],
		[
			'id'     => 'feed-3',
			'author' => __('Club', 'badlands-bra'),
			'tag'    => __('Membership', 'badlands-bra'),
			'title'  => __('12-month membership is live', 'badlands-bra'),
			'body'   => __('$1,000 for 12 months — or keep going night-by-night at $97. William still manually approves members-only access.', 'badlands-bra'),
			'when'   => __('3 days ago', 'badlands-bra'),
		],
		[
			'id'     => 'feed-4',
			'author' => __('William', 'badlands-bra'),
			'tag'    => __('Nights', 'badlands-bra'),
			'title'  => __('December guest policy', 'badlands-bra'),
			'body'   => __('Guests need a member invite and admission review. No walk-ins. No last-minute plus-ones at the door.', 'badlands-bra'),
			'when'   => __('1 week ago', 'badlands-bra'),
		],
	];
}

/**
 * @return list<array{id:string,title:string,blurb:string,threads:int,posts:int}>
 */
function badlands_bra_forum_boards(): array {
	return [
		[
			'id'      => 'arrivals',
			'title'   => __('Arrivals & first nights', 'badlands-bra'),
			'blurb'   => __('Questions before your first gathering — dress code, consent, what to expect.', 'badlands-bra'),
			'threads' => 8,
			'posts'   => 34,
		],
		[
			'id'      => 'nights',
			'title'   => __('After the night', 'badlands-bra'),
			'blurb'   => __('Debriefs, gratitude, and what you want more of next time.', 'badlands-bra'),
			'threads' => 12,
			'posts'   => 61,
		],
		[
			'id'      => 'house',
			'title'   => __('House standards', 'badlands-bra'),
			'blurb'   => __('Consent, honesty, privacy. Clarifications from the host and members.', 'badlands-bra'),
			'threads' => 5,
			'posts'   => 22,
		],
		[
			'id'      => 'corridor',
			'title'   => __('NC ↔ MA corridor', 'badlands-bra'),
			'blurb'   => __('Travel, timing, and regional nights between Harrisburg and the 781.', 'badlands-bra'),
			'threads' => 6,
			'posts'   => 19,
		],
	];
}

/**
 * @return list<array{id:string,board:string,title:string,author:string,replies:int,when:string}>
 */
function badlands_bra_forum_recent_threads(): array {
	return [
		[
			'id'      => 't1',
			'board'   => __('Arrivals & first nights', 'badlands-bra'),
			'title'   => __('What does “intimate party” actually mean on the floor?', 'badlands-bra'),
			'author'  => __('Maya', 'badlands-bra'),
			'replies' => 9,
			'when'    => __('4 hours ago', 'badlands-bra'),
		],
		[
			'id'      => 't2',
			'board'   => __('House standards', 'badlands-bra'),
			'title'   => __('Phone policy — exceptions for couples photos?', 'badlands-bra'),
			'author'  => __('Jordan', 'badlands-bra'),
			'replies' => 14,
			'when'    => __('Yesterday', 'badlands-bra'),
		],
		[
			'id'      => 't3',
			'board'   => __('NC ↔ MA corridor', 'badlands-bra'),
			'title'   => __('Anyone else flying into CLT for Harrisburg nights?', 'badlands-bra'),
			'author'  => __('Sam', 'badlands-bra'),
			'replies' => 6,
			'when'    => __('2 days ago', 'badlands-bra'),
		],
	];
}

/**
 * Handle profile / account settings / subscription request POSTs.
 */
function badlands_bra_handle_community_forms(): void {
	if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_POST['bb_community_action'])) {
		return;
	}

	if (!is_user_logged_in()) {
		return;
	}

	$action  = sanitize_key(wp_unslash($_POST['bb_community_action']));
	$user_id = get_current_user_id();
	$nonce   = isset($_POST['bb_community_nonce']) ? sanitize_text_field(wp_unslash($_POST['bb_community_nonce'])) : '';

	if (!wp_verify_nonce($nonce, 'bb_community_' . $action)) {
		badlands_bra_community_notice(__('Security check failed. Please try again.', 'badlands-bra'), 'error');
		return;
	}

	switch ($action) {
		case 'profile_settings':
			badlands_bra_save_profile_settings($user_id);
			break;
		case 'account_settings':
			badlands_bra_save_account_settings($user_id);
			break;
		case 'subscription_request':
			badlands_bra_save_subscription_request($user_id);
			break;
	}
}
add_action('template_redirect', 'badlands_bra_handle_community_forms');

function badlands_bra_community_notice(string $message, string $type = 'success'): void {
	if (function_exists('wc_add_notice')) {
		wc_add_notice($message, $type);
		return;
	}
	set_transient('bb_community_notice_' . get_current_user_id(), ['message' => $message, 'type' => $type], 60);
}

function badlands_bra_save_profile_settings(int $user_id): void {
	$display = isset($_POST['display_name']) ? sanitize_text_field(wp_unslash($_POST['display_name'])) : '';
	$first   = isset($_POST['first_name']) ? sanitize_text_field(wp_unslash($_POST['first_name'])) : '';
	$city    = isset($_POST['city_region']) ? sanitize_text_field(wp_unslash($_POST['city_region'])) : '';
	$bio     = isset($_POST['member_bio']) ? sanitize_textarea_field(wp_unslash($_POST['member_bio'])) : '';
	$phone   = isset($_POST['phone']) ? sanitize_text_field(wp_unslash($_POST['phone'])) : '';

	if ($display === '') {
		badlands_bra_community_notice(__('Display name is required.', 'badlands-bra'), 'error');
		return;
	}

	wp_update_user([
		'ID'           => $user_id,
		'display_name' => $display,
		'first_name'   => $first !== '' ? $first : $display,
	]);

	update_user_meta($user_id, 'billing_phone', $phone);
	update_user_meta($user_id, 'bb_city_region', $city);
	update_user_meta($user_id, 'bb_member_bio', $bio);

	if (!empty($_FILES['profile_photo']['name'])) {
		require_once ABSPATH . 'wp-admin/includes/file.php';
		require_once ABSPATH . 'wp-admin/includes/media.php';
		require_once ABSPATH . 'wp-admin/includes/image.php';

		$upload = media_handle_upload('profile_photo', 0);
		if (is_wp_error($upload)) {
			badlands_bra_community_notice(__('Could not upload that photo. Try another image.', 'badlands-bra'), 'error');
			return;
		}
		update_user_meta($user_id, 'bb_photo_id', (int) $upload);
	}

	badlands_bra_community_notice(__('Profile settings saved.', 'badlands-bra'), 'success');
}

function badlands_bra_save_account_settings(int $user_id): void {
	$user  = get_userdata($user_id);
	$email = isset($_POST['account_email']) ? sanitize_email(wp_unslash($_POST['account_email'])) : '';
	$pref  = isset($_POST['preferred_contact']) ? sanitize_key(wp_unslash($_POST['preferred_contact'])) : '';
	$pass1 = isset($_POST['password_1']) ? (string) wp_unslash($_POST['password_1']) : '';
	$pass2 = isset($_POST['password_2']) ? (string) wp_unslash($_POST['password_2']) : '';

	$notify_nights = !empty($_POST['notify_nights']);
	$notify_forum  = !empty($_POST['notify_forum']);
	$notify_feed   = !empty($_POST['notify_feed']);

	if ($email === '' || !is_email($email)) {
		badlands_bra_community_notice(__('Enter a valid email address.', 'badlands-bra'), 'error');
		return;
	}

	$update = ['ID' => $user_id, 'user_email' => $email];

	if ($pass1 !== '' || $pass2 !== '') {
		if ($pass1 !== $pass2) {
			badlands_bra_community_notice(__('Passwords do not match.', 'badlands-bra'), 'error');
			return;
		}
		if (strlen($pass1) < 8) {
			badlands_bra_community_notice(__('Password must be at least 8 characters.', 'badlands-bra'), 'error');
			return;
		}
		$update['user_pass'] = $pass1;
	}

	$result = wp_update_user($update);
	if (is_wp_error($result)) {
		badlands_bra_community_notice($result->get_error_message(), 'error');
		return;
	}

	if (in_array($pref, ['phone', 'email', 'either'], true)) {
		update_user_meta($user_id, 'bb_preferred_contact', $pref);
	}

	update_user_meta($user_id, 'bb_notify_nights', $notify_nights ? 1 : 0);
	update_user_meta($user_id, 'bb_notify_forum', $notify_forum ? 1 : 0);
	update_user_meta($user_id, 'bb_notify_feed', $notify_feed ? 1 : 0);

	unset($user);
	badlands_bra_community_notice(__('Account settings saved.', 'badlands-bra'), 'success');
}

function badlands_bra_save_subscription_request(int $user_id): void {
	$note   = isset($_POST['request_note']) ? sanitize_textarea_field(wp_unslash($_POST['request_note'])) : '';
	$plan   = isset($_POST['request_plan']) ? sanitize_key(wp_unslash($_POST['request_plan'])) : 'annual';
	$intent = isset($_POST['request_intent']) ? sanitize_key(wp_unslash($_POST['request_intent'])) : 'buy';

	if (!in_array($plan, ['annual', 'ticket'], true)) {
		$plan = 'annual';
	}

	update_user_meta($user_id, 'bb_subscription_request_plan', $plan);
	update_user_meta($user_id, 'bb_subscription_request_note', $note);
	update_user_meta($user_id, 'bb_subscription_request_at', time());
	update_user_meta($user_id, 'bb_subscription_request_status', 'submitted');

	$admin = get_option('admin_email');
	$user  = get_userdata($user_id);
	if (is_string($admin) && $admin !== '' && $user) {
		wp_mail(
			$admin,
			sprintf('[Badlands Bra] Subscription request — %s', $user->display_name),
			"Subscription request submitted.\n\n"
			. "Name: {$user->display_name}\n"
			. "Email: {$user->user_email}\n"
			. "Plan: {$plan}\n"
			. "Intent: {$intent}\n"
			. "User ID: {$user_id}\n\n"
			. "Note:\n{$note}\n"
		);
	}

	if ($intent === 'buy') {
		$url = $plan === 'ticket'
			? badlands_bra_event_admission_checkout_url()
			: badlands_bra_annual_membership_checkout_url();

		badlands_bra_community_notice(__('Request recorded. Continue to checkout to complete payment.', 'badlands-bra'), 'success');
		wp_safe_redirect($url);
		exit;
	}

	badlands_bra_community_notice(__('Your subscription request was sent to William. He will follow up.', 'badlands-bra'), 'success');
}

/**
 * Shop page title.
 */
function badlands_bra_shop_page_title(string $title): string {
	if (function_exists('is_shop') && is_shop()) {
		return __('Events', 'badlands-bra');
	}
	return $title;
}
add_filter('woocommerce_page_title', 'badlands_bra_shop_page_title');

/**
 * Body class for event shop.
 *
 * @param list<string> $classes
 * @return list<string>
 */
function badlands_bra_shop_body_class(array $classes): array {
	if ((function_exists('is_shop') && is_shop()) || is_page_template('page-templates/template-events-shop.php')) {
		$classes[] = 'bb-shop-events';
	}
	return $classes;
}
add_filter('body_class', 'badlands_bra_shop_body_class');

/**
 * Ensure a public /shop/ page exists (Meetup listings) even without WooCommerce.
 */
function badlands_bra_maybe_seed_shop_page(): void {
	if (get_option('badlands_bra_shop_page_seeded_v1')) {
		return;
	}

	$existing = get_page_by_path('shop');
	if (!$existing instanceof WP_Post) {
		$page_id = wp_insert_post([
			'post_type'    => 'page',
			'post_status'  => 'publish',
			'post_title'   => __('Events', 'badlands-bra'),
			'post_name'    => 'shop',
			'post_content' => '',
		], true);

		if (!is_wp_error($page_id) && $page_id) {
			update_post_meta((int) $page_id, '_wp_page_template', 'page-templates/template-events-shop.php');
			if (function_exists('wc_get_page_id') && (int) get_option('woocommerce_shop_page_id') <= 0) {
				update_option('woocommerce_shop_page_id', (int) $page_id);
			}
		}
	} elseif ($existing instanceof WP_Post) {
		$tpl = (string) get_post_meta($existing->ID, '_wp_page_template', true);
		if ($tpl === '' || $tpl === 'default') {
			update_post_meta($existing->ID, '_wp_page_template', 'page-templates/template-events-shop.php');
		}
	}

	update_option('badlands_bra_shop_page_seeded_v1', 1);
	flush_rewrite_rules(false);
}
add_action('init', 'badlands_bra_maybe_seed_shop_page', 30);
