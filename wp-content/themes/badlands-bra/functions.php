<?php
/**
 * Badlands Bra theme — Nuxt landing port.
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
	exit;
}

define('BADLANDS_BRA_VERSION', '1.1.0');

/**
 * Upcoming gatherings (from Nuxt app/utils/gatherings.ts).
 *
 * @return list<array{id:string,name:string,audience:string}>
 */
function badlands_bra_upcoming_gatherings(): array {
	return [
		['id' => 'harrisburg-cookout', 'name' => 'The Harrisburg Adventurous Cookout', 'audience' => 'all'],
		['id' => 'crops-n-bras', 'name' => "Crops N' Bras", 'audience' => 'all'],
		['id' => 'bras-n-draws', 'name' => "Bras N' Draws", 'audience' => 'members'],
		['id' => 'sexy-companion-room', 'name' => 'The Sexy Companion Room', 'audience' => 'members'],
		['id' => 'interstate-party-bus', 'name' => 'The Interstate Party Bus Route', 'audience' => 'all'],
		['id' => '781-tell-me-fest', 'name' => 'The 781-Tell Me Fest', 'audience' => 'all'],
		['id' => 'dirty-pub-hour', 'name' => 'The Dirty Pub Hour', 'audience' => 'members'],
	];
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
}
add_action('wp_enqueue_scripts', 'badlands_bra_scripts');

/**
 * Admission applications CPT for admission intelligence review.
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
		'public'       => false,
		'show_ui'      => true,
		'show_in_menu' => true,
		'menu_icon'    => 'dashicons-id-alt',
		'supports'     => ['title'],
		'capability_type' => 'post',
		'map_meta_cap' => true,
	]);
}
add_action('init', 'badlands_bra_register_application_cpt');

/**
 * @param array<string, mixed> $post
 * @param array<string, mixed> $files
 * @return int|WP_Error Application post ID or error.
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

	$gathering_interest = [];
	if (!empty($post['gathering_interest']) && is_array($post['gathering_interest'])) {
		foreach ($post['gathering_interest'] as $gid) {
			$gathering_interest[] = sanitize_key(wp_unslash($gid));
		}
	}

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
		'gathering_interest'   => $gathering_interest,
		'rules_ack'            => 1,
		'photo_id'             => $attachment_id,
		'admission_status'     => 'pending_review',
	];

	foreach ($meta as $key => $value) {
		update_post_meta((int) $app_id, 'bb_' . $key, $value);
	}

	if ($attachment_id) {
		wp_update_post([
			'ID'          => $attachment_id,
			'post_parent' => (int) $app_id,
		]);
	}

	$admin_email = get_option('admin_email');
	if (is_string($admin_email) && $admin_email !== '') {
		$subject = sprintf('[Badlands Bra] New admission application — %s', $full_name);
		$body    = "New attendee application via admission intelligence.\n\n"
			. "Name: {$full_name}\n"
			. "Email: {$email}\n"
			. "Phone: {$phone}\n"
			. "Preferred contact: {$preferred}\n"
			. "City/region: {$city}\n"
			. "Presentation: {$gender}\n"
			. "ENM experience: {$experience}\n"
			. "Relationship: {$relationship}\n\n"
			. "Intentions:\n{$intentions}\n\n"
			. "Say what you mean:\n{$honesty}\n";
		wp_mail($admin_email, $subject, $body);
	}

	return (int) $app_id;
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
		'admission_status'     => __('Status', 'badlands-bra'),
	];

	echo '<table class="widefat striped"><tbody>';
	foreach ($keys as $key => $label) {
		$value = get_post_meta($post->ID, 'bb_' . $key, true);
		if (is_array($value)) {
			$value = implode(', ', array_map('strval', $value));
		}
		echo '<tr><th style="width:28%;text-align:left;">' . esc_html($label) . '</th><td>' . nl2br(esc_html((string) $value)) . '</td></tr>';
	}

	$interest = get_post_meta($post->ID, 'bb_gathering_interest', true);
	if (is_array($interest) && $interest) {
		echo '<tr><th style="text-align:left;">' . esc_html__('Gathering interest', 'badlands-bra') . '</th><td>' . esc_html(implode(', ', $interest)) . '</td></tr>';
	}

	$photo_id = (int) get_post_meta($post->ID, 'bb_photo_id', true);
	if ($photo_id) {
		$img = wp_get_attachment_image($photo_id, 'medium');
		echo '<tr><th style="text-align:left;">' . esc_html__('Profile photo', 'badlands-bra') . '</th><td>' . $img . '</td></tr>';
	}
	echo '</tbody></table>';
}

/**
 * Page URL helper: prefer a page with the given path/slug, else home.
 */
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
