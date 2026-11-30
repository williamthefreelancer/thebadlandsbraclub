<?php
/**
 * Membership admission status + admin approval.
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
	exit;
}

/**
 * @return 'pending_review'|'approved'|'declined'
 */
function badlands_bra_get_member_status(int $user_id = 0): string {
	if ($user_id <= 0) {
		$user_id = get_current_user_id();
	}
	if ($user_id <= 0) {
		return 'pending_review';
	}

	$status = (string) get_user_meta($user_id, 'bb_admission_status', true);
	if (!in_array($status, ['pending_review', 'approved', 'declined'], true)) {
		return 'pending_review';
	}

	return $status;
}

function badlands_bra_is_member_approved(int $user_id = 0): bool {
	return badlands_bra_get_member_status($user_id) === 'approved';
}

/**
 * Create (or reuse) a customer account for an application. Account starts pending.
 *
 * @return array{user_id:int,password:?string}|WP_Error
 */
function badlands_bra_create_pending_member(string $full_name, string $email, string $phone, int $application_id, int $photo_id = 0) {
	$email = sanitize_email($email);
	if (!is_email($email)) {
		return new WP_Error('email', __('A valid email is required to create your account.', 'badlands-bra'));
	}

	$existing = get_user_by('email', $email);
	$password = null;

	if ($existing instanceof WP_User) {
		$user_id = (int) $existing->ID;
		$status  = badlands_bra_get_member_status($user_id);
		if ($status === 'declined') {
			return new WP_Error('declined', __('This email cannot be used for a new application.', 'badlands-bra'));
		}
		if ($status === 'approved') {
			return new WP_Error('exists', __('An approved account already exists for this email. Please sign in.', 'badlands-bra'));
		}
	} else {
		$login_base = sanitize_user(strtolower(str_replace(' ', '.', $full_name)), true);
		if ($login_base === '') {
			$login_base = 'member';
		}
		$login = $login_base;
		$i     = 1;
		while (username_exists($login)) {
			$login = $login_base . $i;
			$i++;
		}

		$password = wp_generate_password(14, true, false);
		$role     = get_role('customer') ? 'customer' : 'subscriber';
		$user_id  = wp_insert_user([
			'user_login'   => $login,
			'user_email'   => $email,
			'user_pass'    => $password,
			'display_name' => $full_name,
			'first_name'   => $full_name,
			'role'         => $role,
		]);

		if (is_wp_error($user_id)) {
			return $user_id;
		}
		$user_id = (int) $user_id;
	}

	update_user_meta($user_id, 'bb_admission_status', 'pending_review');
	update_user_meta($user_id, 'bb_phone', $phone);
	update_user_meta($user_id, 'bb_application_id', $application_id);
	if ($photo_id > 0) {
		update_user_meta($user_id, 'bb_photo_id', $photo_id);
	}

	if (function_exists('wc_update_customer_lookup') || class_exists('WC_Customer', false)) {
		update_user_meta($user_id, 'billing_email', $email);
		update_user_meta($user_id, 'billing_phone', $phone);
		$name_parts = preg_split('/\s+/', trim($full_name), 2) ?: [$full_name];
		update_user_meta($user_id, 'billing_first_name', $name_parts[0] ?? $full_name);
		update_user_meta($user_id, 'billing_last_name', $name_parts[1] ?? '');
		update_user_meta($user_id, 'first_name', $name_parts[0] ?? $full_name);
		if (!empty($name_parts[1])) {
			update_user_meta($user_id, 'last_name', $name_parts[1]);
		}
	}

	update_post_meta($application_id, 'bb_user_id', $user_id);

	return [
		'user_id'  => $user_id,
		'password' => $password,
	];
}

function badlands_bra_set_member_status(int $user_id, string $status): void {
	if (!in_array($status, ['pending_review', 'approved', 'declined'], true)) {
		return;
	}
	update_user_meta($user_id, 'bb_admission_status', $status);

	$app_id = (int) get_user_meta($user_id, 'bb_application_id', true);
	if ($app_id > 0) {
		update_post_meta($app_id, 'bb_admission_status', $status);
	}
}

/**
 * Admin meta box: approve / decline.
 */
function badlands_bra_application_approval_meta_box(): void {
	add_meta_box(
		'bb_application_approval',
		__('Admission decision', 'badlands-bra'),
		'badlands_bra_render_approval_meta_box',
		'bb_application',
		'side',
		'high'
	);
}
add_action('add_meta_boxes', 'badlands_bra_application_approval_meta_box');

function badlands_bra_render_approval_meta_box(WP_Post $post): void {
	$status  = (string) get_post_meta($post->ID, 'bb_admission_status', true);
	$user_id = (int) get_post_meta($post->ID, 'bb_user_id', true);
	if ($status === '') {
		$status = 'pending_review';
	}

	wp_nonce_field('bb_admission_decision', 'bb_admission_decision_nonce');

	echo '<p><strong>' . esc_html__('Status:', 'badlands-bra') . '</strong> ' . esc_html($status) . '</p>';
	if ($user_id > 0) {
		echo '<p><strong>' . esc_html__('Member user ID:', 'badlands-bra') . '</strong> ' . (int) $user_id . '</p>';
	}

	echo '<p>';
	echo '<label for="bb_admission_status">' . esc_html__('Set decision', 'badlands-bra') . '</label><br>';
	echo '<select name="bb_admission_status" id="bb_admission_status" style="width:100%;">';
	foreach (
		[
			'pending_review' => __('Pending review', 'badlands-bra'),
			'approved'       => __('Approved — full access', 'badlands-bra'),
			'declined'       => __('Declined', 'badlands-bra'),
		] as $value => $label
	) {
		printf(
			'<option value="%s"%s>%s</option>',
			esc_attr($value),
			selected($status, $value, false),
			esc_html($label)
		);
	}
	echo '</select></p>';
	echo '<p class="description">' . esc_html__('William A. Johnson: set Approved to unlock members-only immersive events, Discover, Calendar, and Bookings. Invitations ($97 single-night) can still be offered while pending.', 'badlands-bra') . '</p>';
}

function badlands_bra_save_application_approval(int $post_id): void {
	if (!isset($_POST['bb_admission_decision_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['bb_admission_decision_nonce'])), 'bb_admission_decision')) {
		return;
	}
	if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
		return;
	}
	if (!current_user_can('edit_post', $post_id)) {
		return;
	}
	if (get_post_type($post_id) !== 'bb_application') {
		return;
	}

	$status = isset($_POST['bb_admission_status']) ? sanitize_key(wp_unslash($_POST['bb_admission_status'])) : '';
	if (!in_array($status, ['pending_review', 'approved', 'declined'], true)) {
		return;
	}

	update_post_meta($post_id, 'bb_admission_status', $status);

	$user_id = (int) get_post_meta($post_id, 'bb_user_id', true);
	if ($user_id > 0) {
		badlands_bra_set_member_status($user_id, $status);
	}
}
add_action('save_post_bb_application', 'badlands_bra_save_application_approval');
