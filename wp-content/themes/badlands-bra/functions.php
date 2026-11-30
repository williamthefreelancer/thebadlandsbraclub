<?php
/**
 * Badlands Bra theme — landing, waiting-list apply, WooCommerce members shell.
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
	exit;
}

define('BADLANDS_BRA_VERSION', '1.8.0');

require_once get_template_directory() . '/inc/membership.php';
require_once get_template_directory() . '/inc/events.php';
require_once get_template_directory() . '/inc/subscriptions.php';
require_once get_template_directory() . '/inc/woocommerce-account.php';
require_once get_template_directory() . '/inc/funnel.php';
require_once get_template_directory() . '/inc/checkout.php';
require_once get_template_directory() . '/inc/event-cpt.php';
require_once get_template_directory() . '/inc/event-thank-you.php';
require_once get_template_directory() . '/inc/community.php';

/**
 * Featured apply-now event.
 *
 * @return array{id:string,name:string,tagline:string,audience:string}
 */
function badlands_bra_featured_apply_event(): array {
	return [
		'id'       => 'bras-and-draws',
		'name'     => 'Bras & Draws',
		'tagline'  => __('A small private gathering — an intimate party.', 'badlands-bra'),
		'audience' => 'invite',
	];
}

/**
 * Region choices for Bras & Draws (exact address sent after purchase).
 *
 * @return array<string, string>
 */
function badlands_bra_bras_draws_regions(): array {
	return [
		'harrisburg_nc' => __('Harrisburg, NC & surrounding areas', 'badlands-bra'),
		'salem_lynnfield_ma' => __('Salem / Lynnfield areas, Massachusetts', 'badlands-bra'),
	];
}

/**
 * Upcoming gatherings (landing list).
 *
 * @return list<array{id:string,name:string,audience:string,date:string,venue:string,summary:string}>
 */
function badlands_bra_upcoming_gatherings(): array {
	return [
		[
			'id'       => 'bras-and-draws',
			'name'     => 'Bras & Draws',
			'audience' => 'invite',
			'date'     => __('Invite night', 'badlands-bra'),
			'venue'    => __('NC or MA corridor', 'badlands-bra'),
			'summary'  => __('A small private gathering — an intimate party. $97 when invited.', 'badlands-bra'),
		],
		[
			'id'       => 'harrisburg-cookout',
			'name'     => 'The Harrisburg Adventurous Cookout',
			'audience' => 'members',
			'date'     => __('Seasonal', 'badlands-bra'),
			'venue'    => __('Harrisburg area', 'badlands-bra'),
			'summary'  => __('Open-air chemistry, long tables, and a night that starts with intention.', 'badlands-bra'),
		],
		[
			'id'       => 'crops-n-bras',
			'name'     => "Crops N' Bras",
			'audience' => 'members',
			'date'     => __('Dress-code night', 'badlands-bra'),
			'venue'    => __('Club floor', 'badlands-bra'),
			'summary'  => __('Crop tops, micro shorts, and consent-forward energy on the floor.', 'badlands-bra'),
		],
		[
			'id'       => 'sexy-companion-room',
			'name'     => 'The Sexy Companion Room',
			'audience' => 'members',
			'date'     => __('Members only', 'badlands-bra'),
			'venue'    => __('Private suite', 'badlands-bra'),
			'summary'  => __('A quieter room for members who already know how to move.', 'badlands-bra'),
		],
		[
			'id'       => 'interstate-party-bus',
			'name'     => 'The Interstate Party Bus Route',
			'audience' => 'members',
			'date'     => __('Rolling dates', 'badlands-bra'),
			'venue'    => __('NC ↔ MA', 'badlands-bra'),
			'summary'  => __('A moving night between corridors — seats limited, standards not.', 'badlands-bra'),
		],
		[
			'id'       => '781-tell-me-fest',
			'name'     => 'The 781-Tell Me Fest',
			'audience' => 'members',
			'date'     => __('Massachusetts', 'badlands-bra'),
			'venue'    => __('781 area', 'badlands-bra'),
			'summary'  => __('Radical honesty as the main act. Say it clear, or do not say it.', 'badlands-bra'),
		],
		[
			'id'       => 'dirty-pub-hour',
			'name'     => 'The Dirty Pub Hour',
			'audience' => 'members',
			'date'     => __('Happy hour', 'badlands-bra'),
			'venue'    => __('Members only', 'badlands-bra'),
			'summary'  => __('A short, sharp social hour for people who already know the room.', 'badlands-bra'),
		],
	];
}

/**
 * Audience label for landing gatherings.
 */
function badlands_bra_gathering_audience_label(string $audience): string {
	return match ($audience) {
		'invite'  => __('Invitation', 'badlands-bra'),
		'members' => __('Members', 'badlands-bra'),
		default   => __('Open circle', 'badlands-bra'),
	};
}

function badlands_bra_setup(): void {
	add_theme_support('title-tag');
	add_theme_support('post-thumbnails');
	add_theme_support('html5', ['search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script']);

	register_nav_menus([
		'landing' => __('Landing nav', 'badlands-bra'),
	]);
}
add_action('after_setup_theme', 'badlands_bra_setup');

function badlands_bra_scripts(): void {
	wp_enqueue_style(
		'badlands-bra-fonts',
		'https://fonts.googleapis.com/css2?family=Syne:wght@500;600;700;800&family=IBM+Plex+Sans:ital,wght@0,400;0,500;0,600;1,400&display=swap',
		[],
		null
	);

	wp_enqueue_style(
		'badlands-bra-theme',
		get_template_directory_uri() . '/assets/css/theme.css',
		['badlands-bra-fonts'],
		BADLANDS_BRA_VERSION
	);

	if (is_front_page()) {
		wp_enqueue_script(
			'badlands-bra-home',
			get_template_directory_uri() . '/assets/js/home.js',
			[],
			BADLANDS_BRA_VERSION,
			true
		);
	}

	if (is_page_template('page-templates/template-apply.php')) {
		wp_enqueue_script(
			'badlands-bra-apply',
			get_template_directory_uri() . '/assets/js/apply.js',
			[],
			BADLANDS_BRA_VERSION,
			true
		);
	}

	if (is_singular('bb_event')) {
		wp_enqueue_style(
			'badlands-bra-members',
			get_template_directory_uri() . '/assets/css/members.css',
			['badlands-bra-theme'],
			BADLANDS_BRA_VERSION
		);
		wp_enqueue_script(
			'badlands-bra-event',
			get_template_directory_uri() . '/assets/js/event.js',
			[],
			BADLANDS_BRA_VERSION,
			true
		);
	}

	$is_shop = (function_exists('is_shop') && is_shop())
		|| is_page_template('page-templates/template-events-shop.php')
		|| is_page('shop');
	if ($is_shop || is_post_type_archive('bb_event')) {
		wp_enqueue_style(
			'badlands-bra-members',
			get_template_directory_uri() . '/assets/css/members.css',
			['badlands-bra-theme'],
			BADLANDS_BRA_VERSION
		);
		wp_enqueue_style(
			'badlands-bra-meetup',
			get_template_directory_uri() . '/assets/css/meetup.css',
			['badlands-bra-members'],
			BADLANDS_BRA_VERSION
		);
	}
}
add_action('wp_enqueue_scripts', 'badlands_bra_scripts');

/**
 * Waiting-list / invitation-request applications CPT.
 */
function badlands_bra_register_application_cpt(): void {
	register_post_type('bb_application', [
		'labels' => [
			'name'          => __('Applications', 'badlands-bra'),
			'singular_name' => __('Application', 'badlands-bra'),
			'add_new_item'  => __('Add Application', 'badlands-bra'),
			'edit_item'     => __('Review Application', 'badlands-bra'),
			'search_items'  => __('Search Applications', 'badlands-bra'),
			'not_found'     => __('No applications found.', 'badlands-bra'),
		],
		'public'          => false,
		'show_ui'         => true,
		'show_in_menu'    => true,
		'menu_icon'       => 'dashicons-id-alt',
		'supports'        => ['title'],
		'capability_type' => 'post',
		'map_meta_cap'    => true,
	]);
}
add_action('init', 'badlands_bra_register_application_cpt');

/**
 * Waiting-list submit: create application + pending customer account + pending membership stub.
 *
 * @param array<string, mixed> $post
 * @param array<string, mixed> $files
 * @return array{application_id:int,user_id:int,password:?string}|WP_Error
 */
function badlands_bra_handle_application_submit(array $post, array $files) {
	$full_name = isset($post['full_name']) ? sanitize_text_field(wp_unslash($post['full_name'])) : '';
	$email     = isset($post['email']) ? sanitize_email(wp_unslash($post['email'])) : '';
	$phone     = isset($post['phone']) ? sanitize_text_field(wp_unslash($post['phone'])) : '';
	$preferred = isset($post['preferred_contact']) ? sanitize_key(wp_unslash($post['preferred_contact'])) : '';
	$age_ok    = !empty($post['age_confirm']);
	$gender    = isset($post['gender_presentation']) ? sanitize_key(wp_unslash($post['gender_presentation'])) : '';
	$city      = isset($post['city_region']) ? sanitize_text_field(wp_unslash($post['city_region'])) : '';
	$experience = isset($post['enm_experience']) ? sanitize_key(wp_unslash($post['enm_experience'])) : '';
	$relationship = isset($post['relationship_context']) ? sanitize_key(wp_unslash($post['relationship_context'])) : '';
	$intentions = isset($post['enm_intentions']) ? sanitize_textarea_field(wp_unslash($post['enm_intentions'])) : '';
	$honesty    = isset($post['say_what_you_mean']) ? sanitize_textarea_field(wp_unslash($post['say_what_you_mean'])) : '';
	$rules_ok   = !empty($post['rules_ack']);
	$region     = isset($post['preferred_region']) ? sanitize_key(wp_unslash($post['preferred_region'])) : '';
	$regions    = badlands_bra_bras_draws_regions();
	$featured   = badlands_bra_featured_apply_event();

	if ($full_name === '' || $email === '' || !is_email($email) || $phone === '') {
		return new WP_Error('basic', __('Complete your Basic contact details.', 'badlands-bra'));
	}
	if (!$age_ok) {
		return new WP_Error('age', __('You must confirm you are 21 or older.', 'badlands-bra'));
	}
	if (!in_array($preferred, ['phone', 'email', 'either'], true)) {
		return new WP_Error('contact', __('Choose how you want account details delivered.', 'badlands-bra'));
	}
	if ($gender === '' || $city === '' || $experience === '' || $relationship === '') {
		return new WP_Error('profile', __('Complete your Profile step.', 'badlands-bra'));
	}
	if ($intentions === '' || $honesty === '' || !$rules_ok) {
		return new WP_Error('intent', __('Complete your Intent step and acknowledge the club rules.', 'badlands-bra'));
	}
	if ($region === '' || !isset($regions[$region])) {
		return new WP_Error('region', __('Choose which Bras & Draws region you want to attend.', 'badlands-bra'));
	}

	$attachment_id = 0;
	if (!empty($files['photo']['name'])) {
		require_once ABSPATH . 'wp-admin/includes/file.php';
		require_once ABSPATH . 'wp-admin/includes/media.php';
		require_once ABSPATH . 'wp-admin/includes/image.php';

		$upload = media_handle_upload('photo', 0);
		if (is_wp_error($upload)) {
			return new WP_Error('photo', __('Could not upload your profile photo. Try another image.', 'badlands-bra'));
		}
		$attachment_id = (int) $upload;
	} else {
		return new WP_Error('photo', __('A profile photo is required.', 'badlands-bra'));
	}

	$app_id = wp_insert_post([
		'post_type'   => 'bb_application',
		'post_status' => 'private',
		'post_title'  => $full_name,
	], true);

	if (is_wp_error($app_id)) {
		return $app_id;
	}
	$app_id = (int) $app_id;

	$meta = [
		'email'                => $email,
		'phone'                => $phone,
		'preferred_contact'    => $preferred,
		'age_confirm'          => 1,
		'gender_presentation'  => $gender,
		'city_region'          => $city,
		'enm_experience'       => $experience,
		'relationship_context' => $relationship,
		'enm_intentions'       => $intentions,
		'say_what_you_mean'    => $honesty,
		'apply_event'          => $featured['id'],
		'apply_event_name'     => $featured['name'],
		'preferred_region'     => $region,
		'preferred_region_label' => $regions[$region],
		'gathering_interest'   => [$featured['id']],
		'rules_ack'            => 1,
		'photo_id'             => $attachment_id,
		'admission_status'     => 'pending_review',
		'funnel_stage'         => 'waiting_list',
		'location_disclosure'  => 'sent_after_purchase',
	];

	foreach ($meta as $key => $value) {
		update_post_meta($app_id, 'bb_' . $key, $value);
	}

	if ($attachment_id) {
		wp_update_post([
			'ID'          => $attachment_id,
			'post_parent' => $app_id,
		]);
	}

	$member = badlands_bra_create_pending_member($full_name, $email, $phone, $app_id, $attachment_id);
	if (is_wp_error($member)) {
		return $member;
	}

	$user_id  = (int) $member['user_id'];
	$password = $member['password'];

	badlands_bra_create_pending_membership($user_id);
	update_user_meta($user_id, 'bb_funnel_stage', 'waiting_list');
	update_user_meta($user_id, 'bb_apply_event', $featured['id']);
	update_user_meta($user_id, 'bb_preferred_region', $region);

	$region_label = $regions[$region];
	$admin_email = get_option('admin_email');
	if (is_string($admin_email) && $admin_email !== '') {
		$subject = sprintf('[Badlands Bra] Bras & Draws application — %s', $full_name);
		$body    = "New Bras & Draws waiting-list application (intimate party).\n\n"
			. "Name: {$full_name}\n"
			. "Email: {$email}\n"
			. "Phone: {$phone}\n"
			. "Preferred contact: {$preferred}\n"
			. "City/region (home): {$city}\n"
			. "Bras & Draws region: {$region_label}\n"
			. "User ID: {$user_id}\n"
			. "Application ID: {$app_id}\n\n"
			. "Note: Exact venue is withheld until after \$97 purchase (recruiting).\n\n"
			. "Funnel: waiting list → invite → \$97 Bras & Draws admission → optional membership → William approval.\n\n"
			. "Intentions:\n{$intentions}\n\n"
			. "Say what you mean:\n{$honesty}\n";
		wp_mail($admin_email, $subject, $body);
	}

	if ($password) {
		wp_mail(
			$email,
			__('Your Bras & Draws waiting-list account', 'badlands-bra'),
			"Hi {$full_name},\n\n"
			. "You applied for Bras & Draws — a small private gathering (intimate party).\n"
			. "Preferred region: {$region_label}\n\n"
			. "Exact location details are sent after purchase for recruiting privacy.\n\n"
			. "Email: {$email}\n"
			. "Temporary password: {$password}\n\n"
			. "Next: when William offers an invitation, accept it and pay \$97 for that single night.\n\n"
			. badlands_bra_my_account_url() . "\n"
		);
	}

	// Log them into the members shell (pending).
	wp_set_current_user($user_id);
	wp_set_auth_cookie($user_id);

	return [
		'application_id' => $app_id,
		'user_id'        => $user_id,
		'password'       => $password,
	];
}

function badlands_bra_application_meta_boxes(): void {
	add_meta_box(
		'bb_application_intel',
		__('Admission intelligence', 'badlands-bra'),
		'badlands_bra_render_application_meta_box',
		'bb_application',
		'normal',
		'high'
	);
}
add_action('add_meta_boxes', 'badlands_bra_application_meta_boxes');

function badlands_bra_render_application_meta_box(WP_Post $post): void {
	$keys = [
		'email'                => __('Email', 'badlands-bra'),
		'phone'                => __('Phone', 'badlands-bra'),
		'preferred_contact'    => __('Preferred contact', 'badlands-bra'),
		'gender_presentation'  => __('How they show up', 'badlands-bra'),
		'city_region'          => __('City / region', 'badlands-bra'),
		'enm_experience'       => __('ENM experience', 'badlands-bra'),
		'relationship_context' => __('Relationship context', 'badlands-bra'),
		'enm_intentions'       => __('ENM intentions', 'badlands-bra'),
		'say_what_you_mean'    => __('Say what you mean', 'badlands-bra'),
		'apply_event_name'     => __('Apply event', 'badlands-bra'),
		'preferred_region_label' => __('Bras & Draws region', 'badlands-bra'),
		'admission_status'     => __('Status', 'badlands-bra'),
		'funnel_stage'         => __('Funnel stage', 'badlands-bra'),
		'user_id'              => __('Linked user ID', 'badlands-bra'),
	];

	echo '<table class="widefat striped"><tbody>';
	foreach ($keys as $key => $label) {
		$value = get_post_meta($post->ID, 'bb_' . $key, true);
		if (is_array($value)) {
			$value = implode(', ', array_map('strval', $value));
		}
		echo '<tr><th style="width:28%;text-align:left;">' . esc_html($label) . '</th><td>' . nl2br(esc_html((string) $value)) . '</td></tr>';
	}
	echo '<tr><th style="text-align:left;">' . esc_html__('Venue disclosure', 'badlands-bra') . '</th><td>' . esc_html__('Exact location sent after $97 purchase (recruiting).', 'badlands-bra') . '</td></tr>';

	$photo_id = (int) get_post_meta($post->ID, 'bb_photo_id', true);
	if ($photo_id) {
		$img = wp_get_attachment_image($photo_id, 'medium');
		echo '<tr><th style="text-align:left;">' . esc_html__('Profile photo', 'badlands-bra') . '</th><td>' . $img . '</td></tr>';
	}
	echo '</tbody></table>';
}

function badlands_bra_page_url(string $slug): string {
	$page = get_page_by_path($slug);
	if ($page instanceof WP_Post) {
		return get_permalink($page) ?: home_url('/' . $slug . '/');
	}
	return home_url('/' . $slug . '/');
}

function badlands_bra_asset(string $relative): string {
	return get_template_directory_uri() . '/assets/' . ltrim($relative, '/');
}
