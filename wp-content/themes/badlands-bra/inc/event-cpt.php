<?php
/**
 * Immersive event CPT — blank boilerplate singles William fills in.
 * Attendance confirmation + e-ticket download stubs.
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
	exit;
}

/**
 * @return array<string, string>
 */
function badlands_bra_event_meta_fields(): array {
	return [
		'_bb_event_subtitle'     => __('Subtitle / tagline', 'badlands-bra'),
		'_bb_event_datetime'     => __('Date & time (display text)', 'badlands-bra'),
		'_bb_event_starts_at'    => __('Countdown start (site timezone, Y-m-d H:i)', 'badlands-bra'),
		'_bb_event_venue'        => __('Venue / location', 'badlands-bra'),
		'_bb_event_audience'     => __('Audience (all|members)', 'badlands-bra'),
		'_bb_event_price_note'   => __('Price note', 'badlands-bra'),
		'_bb_event_who_for'      => __('Who this is for', 'badlands-bra'),
		'_bb_event_who_not'      => __('Who this is not for', 'badlands-bra'),
		'_bb_event_dress_code'   => __('Dress code', 'badlands-bra'),
		'_bb_event_requirements' => __('Requirements (immersive night)', 'badlands-bra'),
		'_bb_event_description'  => __('Long description', 'badlands-bra'),
		'_bb_event_thank_you_note' => __('Thank-you host note (optional banner)', 'badlands-bra'),
		'_bb_event_next_steps'     => __('Thank-you next steps (one per line; blank = defaults)', 'badlands-bra'),
	];
}

/**
 * Machine-readable event start for countdown (UTC ISO-8601 or empty).
 */
function badlands_bra_event_starts_at_iso(int $event_id): string {
	$raw = trim((string) get_post_meta($event_id, '_bb_event_starts_at', true));
	if ($raw === '') {
		return '';
	}

	$tz = wp_timezone();
	$dt = date_create_immutable($raw, $tz);
	if (!$dt) {
		$dt = date_create_immutable_from_format('Y-m-d\TH:i', $raw, $tz)
			?: date_create_immutable_from_format('Y-m-d H:i', $raw, $tz);
	}
	if (!$dt) {
		return '';
	}

	return $dt->setTimezone(new DateTimeZone('UTC'))->format('Y-m-d\TH:i:s\Z');
}

/**
 * Whether the countdown should render for this event.
 */
function badlands_bra_event_has_countdown(int $event_id): bool {
	$iso = badlands_bra_event_starts_at_iso($event_id);
	if ($iso === '') {
		return false;
	}
	$ends = strtotime($iso);
	return $ends !== false && $ends > time();
}

function badlands_bra_register_event_cpt(): void {
	register_post_type('bb_event', [
		'labels' => [
			'name'               => __('Club events', 'badlands-bra'),
			'singular_name'      => __('Club event', 'badlands-bra'),
			'add_new_item'       => __('Add club event', 'badlands-bra'),
			'edit_item'          => __('Edit club event', 'badlands-bra'),
			'view_item'          => __('View club event', 'badlands-bra'),
			'search_items'       => __('Search club events', 'badlands-bra'),
			'not_found'          => __('No club events yet — add titles when you are ready.', 'badlands-bra'),
			'menu_name'          => __('Club events', 'badlands-bra'),
		],
		'public'              => true,
		'has_archive'         => true,
		'rewrite'             => ['slug' => 'events'],
		'show_ui'             => true,
		'show_in_menu'        => true,
		'show_in_rest'        => true,
		'menu_icon'           => 'dashicons-tickets-alt',
		'supports'            => ['title', 'editor', 'thumbnail', 'excerpt'],
		'capability_type'     => 'post',
		'map_meta_cap'        => true,
	]);
}
add_action('init', 'badlands_bra_register_event_cpt');

/**
 * Seed Bras & Draws + blank placeholders once.
 */
function badlands_bra_maybe_seed_blank_events(): void {
	if (get_option('badlands_bra_blank_events_seeded_v2')) {
		return;
	}

	// Featured apply-now night.
	$existing = get_posts([
		'post_type'      => 'bb_event',
		'post_status'    => ['publish', 'draft'],
		'name'           => 'bras-and-draws',
		'posts_per_page' => 1,
		'fields'         => 'ids',
	]);

	if (!$existing) {
		$id = wp_insert_post([
			'post_type'    => 'bb_event',
			'post_status'  => 'publish',
			'post_title'   => 'Bras & Draws',
			'post_name'    => 'bras-and-draws',
			'post_content' => __('Bras & Draws is a small private gathering — an intimate party. Apply for an invitation, then accept and pay $97 for that single night. Exact location is shared after purchase for recruiting privacy.', 'badlands-bra'),
			'post_excerpt' => __('A small private gathering — an intimate party. Harrisburg NC area or Salem/Lynnfield MA.', 'badlands-bra'),
		], true);

		if (!is_wp_error($id) && $id) {
			update_post_meta((int) $id, '_bb_event_audience', 'all');
			update_post_meta((int) $id, '_bb_event_subtitle', __('A small private gathering — an intimate party.', 'badlands-bra'));
			update_post_meta((int) $id, '_bb_event_datetime', __('Date shared with your invitation', 'badlands-bra'));
			update_post_meta((int) $id, '_bb_event_starts_at', '2026-12-20 20:00');
			update_post_meta((int) $id, '_bb_event_venue', __('Harrisburg, NC surrounding areas · or Salem/Lynnfield, Massachusetts — exact address after purchase', 'badlands-bra'));
			update_post_meta((int) $id, '_bb_event_price_note', __('Invitation + $97 single-night admission. Location emailed after purchase.', 'badlands-bra'));
			update_post_meta((int) $id, '_bb_event_who_for', __("Adults exploring ENM with clarity and consent who want a small, intimate party — not a crowd.", 'badlands-bra'));
			update_post_meta((int) $id, '_bb_event_who_not', __('Anyone under 21, public dating-app energy, or people unwilling to follow consent and house standards.', 'badlands-bra'));
			update_post_meta((int) $id, '_bb_event_dress_code', __('Dress code shared with invitation / after purchase details.', 'badlands-bra'));
			update_post_meta((int) $id, '_bb_event_requirements', __("Apply → invitation → $97 admission. Choose Harrisburg NC area or Salem/Lynnfield MA. Exact venue withheld until after purchase for recruiting.", 'badlands-bra'));
			update_post_meta((int) $id, '_bb_event_description', __('Intimate by design. Low volume, high intention. William reviews every request.', 'badlands-bra'));
			update_post_meta((int) $id, '_bb_event_thank_you_note', __('Admission is secured. Exact address arrives by email for recruiting privacy.', 'badlands-bra'));
			update_post_meta(
				(int) $id,
				'_bb_event_next_steps',
				implode(
					"\n",
					[
						__('Download your e-ticket and keep the door code handy for check-in.', 'badlands-bra'),
						__('Watch your email for the exact location — it is sent only after purchase.', 'badlands-bra'),
						__('Confirm dress code on the event page before you leave.', 'badlands-bra'),
						__('Re-read the house guide: consent, honesty, and phones away on the floor.', 'badlands-bra'),
						__('Optional afterward: open 12-month membership if you want year-round access.', 'badlands-bra'),
					]
				)
			);
			update_option('badlands_bra_bras_draws_event_id', (int) $id);
		}
	}

	$placeholders = [
		__('Event placeholder 1 — rename me', 'badlands-bra'),
		__('Event placeholder 2 — rename me', 'badlands-bra'),
		__('Members-only immersive night — rename me', 'badlands-bra'),
	];

	foreach ($placeholders as $index => $title) {
		$id = wp_insert_post([
			'post_type'    => 'bb_event',
			'post_status'  => 'draft',
			'post_title'   => $title,
			'post_content' => '',
			'post_excerpt' => __('Blank immersive-event boilerplate. Fill title, description, who it is for / not for, dress code, and requirements.', 'badlands-bra'),
		], true);

		if (is_wp_error($id) || !$id) {
			continue;
		}

		$audience = $index === 2 ? 'members' : 'all';
		update_post_meta((int) $id, '_bb_event_audience', $audience);
		update_post_meta((int) $id, '_bb_event_subtitle', '');
		update_post_meta((int) $id, '_bb_event_datetime', __('Date & time TBD', 'badlands-bra'));
		update_post_meta((int) $id, '_bb_event_venue', __('Venue TBD', 'badlands-bra'));
		update_post_meta((int) $id, '_bb_event_price_note', $audience === 'members'
			? __('Members only — confirm attendance for e-ticket', 'badlands-bra')
			: __('Invitation + $97 single-event admission', 'badlands-bra'));
		update_post_meta((int) $id, '_bb_event_who_for', '');
		update_post_meta((int) $id, '_bb_event_who_not', '');
		update_post_meta((int) $id, '_bb_event_dress_code', '');
		update_post_meta((int) $id, '_bb_event_requirements', '');
		update_post_meta((int) $id, '_bb_event_description', '');
	}

	update_option('badlands_bra_blank_events_seeded_v2', 1);
	flush_rewrite_rules(false);
}
add_action('after_switch_theme', 'badlands_bra_maybe_seed_blank_events');
add_action('admin_init', static function (): void {
	if (current_user_can('edit_posts')) {
		badlands_bra_maybe_seed_blank_events();
	}
});
add_action('init', 'badlands_bra_maybe_backfill_event_starts_at', 20);

/**
 * Ensure Bras & Draws has a countdown target on already-seeded installs.
 */
function badlands_bra_maybe_backfill_event_starts_at(): void {
	if (get_option('badlands_bra_event_starts_at_v1')) {
		return;
	}

	$posts = get_posts([
		'post_type'      => 'bb_event',
		'post_status'    => ['publish', 'draft'],
		'name'           => 'bras-and-draws',
		'posts_per_page' => 1,
		'fields'         => 'ids',
	]);

	if ($posts) {
		$id = (int) $posts[0];
		if (trim((string) get_post_meta($id, '_bb_event_starts_at', true)) === '') {
			update_post_meta($id, '_bb_event_starts_at', '2026-12-20 20:00');
		}
	}

	update_option('badlands_bra_event_starts_at_v1', 1);
}

/**
 * Backfill Bras & Draws thank-you copy on already-seeded installs.
 */
function badlands_bra_maybe_backfill_bras_draws_thank_you(): void {
	if (get_option('badlands_bra_bras_draws_thank_you_v1')) {
		return;
	}

	$posts = get_posts([
		'post_type'      => 'bb_event',
		'post_status'    => ['publish', 'draft'],
		'name'           => 'bras-and-draws',
		'posts_per_page' => 1,
		'fields'         => 'ids',
	]);

	if ($posts) {
		$id = (int) $posts[0];
		if (trim((string) get_post_meta($id, '_bb_event_thank_you_note', true)) === '') {
			update_post_meta($id, '_bb_event_thank_you_note', __('Admission is secured. Exact address arrives by email for recruiting privacy.', 'badlands-bra'));
		}
		if (trim((string) get_post_meta($id, '_bb_event_next_steps', true)) === '') {
			update_post_meta(
				$id,
				'_bb_event_next_steps',
				implode(
					"\n",
					[
						__('Download your e-ticket and keep the door code handy for check-in.', 'badlands-bra'),
						__('Watch your email for the exact location — it is sent only after purchase.', 'badlands-bra'),
						__('Confirm dress code on the event page before you leave.', 'badlands-bra'),
						__('Re-read the house guide: consent, honesty, and phones away on the floor.', 'badlands-bra'),
						__('Optional afterward: open 12-month membership if you want year-round access.', 'badlands-bra'),
					]
				)
			);
		}
	}

	update_option('badlands_bra_bras_draws_thank_you_v1', 1);
}
add_action('init', 'badlands_bra_maybe_backfill_bras_draws_thank_you', 21);

function badlands_bra_event_meta_boxes(): void {
	add_meta_box(
		'bb_event_immersive',
		__('Immersive event details', 'badlands-bra'),
		'badlands_bra_render_event_meta_box',
		'bb_event',
		'normal',
		'high'
	);
}
add_action('add_meta_boxes', 'badlands_bra_event_meta_boxes');

function badlands_bra_render_event_meta_box(WP_Post $post): void {
	wp_nonce_field('bb_event_save', 'bb_event_nonce');

	foreach (badlands_bra_event_meta_fields() as $key => $label) {
		$value = (string) get_post_meta($post->ID, $key, true);
		$is_long = in_array($key, ['_bb_event_who_for', '_bb_event_who_not', '_bb_event_dress_code', '_bb_event_requirements', '_bb_event_description', '_bb_event_thank_you_note', '_bb_event_next_steps'], true);
		echo '<p><label for="' . esc_attr($key) . '"><strong>' . esc_html($label) . '</strong></label><br>';
		if ($is_long) {
			printf(
				'<textarea class="widefat" rows="4" id="%1$s" name="%1$s">%2$s</textarea>',
				esc_attr($key),
				esc_textarea($value)
			);
		} elseif ($key === '_bb_event_starts_at') {
			$local = '';
			if ($value !== '') {
				$dt = date_create_immutable($value, wp_timezone())
					?: date_create_immutable_from_format('Y-m-d\TH:i', $value, wp_timezone())
					?: date_create_immutable_from_format('Y-m-d H:i', $value, wp_timezone());
				if ($dt) {
					$local = $dt->format('Y-m-d\TH:i');
				}
			}
			printf(
				'<input class="widefat" type="datetime-local" id="%1$s" name="%1$s" value="%2$s">',
				esc_attr($key),
				esc_attr($local)
			);
			echo '<br><span class="description">' . esc_html__('Powers the small hero countdown. Leave blank to hide the timer. Display text above can stay private (“shared with invitation”).', 'badlands-bra') . '</span>';
		} else {
			printf(
				'<input class="widefat" type="text" id="%1$s" name="%1$s" value="%2$s">',
				esc_attr($key),
				esc_attr($value)
			);
		}
		echo '</p>';
	}

	echo '<p class="description">' . esc_html__('Leave fields blank until you name the night. Members-only events require approved membership before confirm-attendance / e-ticket. After confirm or $97 payment, guests land on /thank-you/ for ticket download + next steps.', 'badlands-bra') . '</p>';
}

function badlands_bra_save_event_meta(int $post_id): void {
	if (!isset($_POST['bb_event_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['bb_event_nonce'])), 'bb_event_save')) {
		return;
	}
	if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
		return;
	}
	if (!current_user_can('edit_post', $post_id) || get_post_type($post_id) !== 'bb_event') {
		return;
	}

	foreach (array_keys(badlands_bra_event_meta_fields()) as $key) {
		if (!isset($_POST[$key])) {
			continue;
		}
		$raw = wp_unslash($_POST[$key]);
		$value = is_string($raw) ? sanitize_textarea_field($raw) : '';
		if ($key === '_bb_event_audience') {
			$value = in_array($value, ['all', 'members'], true) ? $value : 'all';
		}
		if ($key === '_bb_event_starts_at') {
			$value = badlands_bra_sanitize_event_starts_at($value);
		}
		update_post_meta($post_id, $key, $value);
	}
}

/**
 * Normalize countdown datetime to "Y-m-d H:i" in site timezone, or empty.
 */
function badlands_bra_sanitize_event_starts_at(string $raw): string {
	$raw = trim($raw);
	if ($raw === '') {
		return '';
	}

	$tz = wp_timezone();
	$dt = date_create_immutable($raw, $tz)
		?: date_create_immutable_from_format('Y-m-d\TH:i', $raw, $tz)
		?: date_create_immutable_from_format('Y-m-d H:i', $raw, $tz);

	return $dt ? $dt->format('Y-m-d H:i') : '';
}
add_action('save_post_bb_event', 'badlands_bra_save_event_meta');

/**
 * E-ticket CPT / user meta stubs.
 */
function badlands_bra_issue_eticket(int $user_id, int $event_id, int $order_id = 0): int {
	$code = strtoupper(wp_generate_password(10, false, false));

	$ticket_id = (int) wp_insert_post([
		'post_type'   => 'bb_eticket',
		'post_status' => 'publish',
		'post_title'  => sprintf('Ticket %s — user %d — event %d', $code, $user_id, $event_id),
	], true);

	if ($ticket_id <= 0) {
		return 0;
	}

	update_post_meta($ticket_id, '_bb_user_id', $user_id);
	update_post_meta($ticket_id, '_bb_event_id', $event_id);
	update_post_meta($ticket_id, '_bb_order_id', $order_id);
	update_post_meta($ticket_id, '_bb_code', $code);
	update_post_meta($ticket_id, '_bb_status', 'issued');
	update_post_meta($ticket_id, '_bb_issued_at', time());
	update_post_meta($ticket_id, '_bb_attendance', 'unconfirmed');

	do_action('badlands_bra_eticket_issued', $ticket_id, $user_id, $event_id, $order_id);

	return $ticket_id;
}

function badlands_bra_register_eticket_cpt(): void {
	register_post_type('bb_eticket', [
		'labels' => [
			'name'          => __('E-tickets', 'badlands-bra'),
			'singular_name' => __('E-ticket', 'badlands-bra'),
		],
		'public'          => false,
		'show_ui'         => true,
		'show_in_menu'    => 'edit.php?post_type=bb_event',
		'supports'        => ['title'],
		'capability_type' => 'post',
		'map_meta_cap'    => true,
	]);
}
add_action('init', 'badlands_bra_register_eticket_cpt');

/**
 * @return WP_Post|null
 */
function badlands_bra_get_user_eticket_for_event(int $user_id, int $event_id): ?WP_Post {
	$posts = get_posts([
		'post_type'      => 'bb_eticket',
		'post_status'    => 'publish',
		'posts_per_page' => 1,
		'meta_query'     => [
			[
				'key'   => '_bb_user_id',
				'value' => $user_id,
			],
			[
				'key'   => '_bb_event_id',
				'value' => $event_id,
			],
		],
	]);

	return $posts[0] ?? null;
}

/**
 * @return list<WP_Post>
 */
function badlands_bra_get_user_etickets(int $user_id): array {
	if ($user_id <= 0) {
		return [];
	}

	return get_posts([
		'post_type'      => 'bb_eticket',
		'post_status'    => 'publish',
		'posts_per_page' => 40,
		'meta_key'       => '_bb_issued_at',
		'orderby'        => 'meta_value_num',
		'order'          => 'DESC',
		'meta_query'     => [
			[
				'key'   => '_bb_user_id',
				'value' => $user_id,
			],
		],
	]);
}

/**
 * Handle confirm-attendance + download e-ticket actions on single event / thank-you.
 */
function badlands_bra_handle_event_attendance_actions(): void {
	if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_POST['bb_event_action'])) {
		return;
	}

	if (!is_singular('bb_event')) {
		return;
	}

	$event_id = get_queried_object_id();
	$user_id  = get_current_user_id();
	$action   = sanitize_key(wp_unslash($_POST['bb_event_action']));

	if ($user_id <= 0 || $event_id <= 0) {
		return;
	}

	if (!isset($_POST['bb_event_action_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['bb_event_action_nonce'])), 'bb_event_action_' . $event_id)) {
		return;
	}

	$audience = (string) get_post_meta($event_id, '_bb_event_audience', true);
	if ($audience === 'members' && !badlands_bra_is_member_approved($user_id)) {
		if (function_exists('wc_add_notice')) {
			wc_add_notice(__('This night is members-only. William must approve your membership first.', 'badlands-bra'), 'error');
		}
		wp_safe_redirect(add_query_arg('bb_members_only', '1', get_permalink($event_id)));
		exit;
	}

	$ticket = badlands_bra_get_user_eticket_for_event($user_id, $event_id);
	$thank_you_url = function_exists('badlands_bra_event_thank_you_url')
		? badlands_bra_event_thank_you_url($event_id)
		: (string) get_permalink($event_id);

	if ($action === 'confirm_attendance') {
		if (!$ticket) {
			$ticket_id = badlands_bra_issue_eticket($user_id, $event_id, 0);
			$ticket    = get_post($ticket_id);
		}
		if ($ticket) {
			update_post_meta($ticket->ID, '_bb_attendance', 'confirmed');
			update_post_meta($ticket->ID, '_bb_confirmed_at', time());
			do_action('badlands_bra_attendance_confirmed', $ticket->ID, $user_id, $event_id);
		}
		wp_safe_redirect(add_query_arg('bb_confirmed', '1', $thank_you_url));
		exit;
	}

	if ($action === 'download_eticket') {
		if (!$ticket) {
			$fallback = badlands_bra_is_event_thank_you() ? $thank_you_url : (string) get_permalink($event_id);
			wp_safe_redirect(add_query_arg('bb_ticket_missing', '1', $fallback));
			exit;
		}
		badlands_bra_stream_eticket_text((int) $ticket->ID);
		exit;
	}
}
add_action('template_redirect', 'badlands_bra_handle_event_attendance_actions');

function badlands_bra_stream_eticket_text(int $ticket_id): void {
	$code     = (string) get_post_meta($ticket_id, '_bb_code', true);
	$event_id = (int) get_post_meta($ticket_id, '_bb_event_id', true);
	$user_id  = (int) get_post_meta($ticket_id, '_bb_user_id', true);
	$event    = get_post($event_id);
	$user     = get_userdata($user_id);

	$lines = [
		'BADLANDS BRA — E-TICKET',
		'Code: ' . $code,
		'Guest: ' . ($user ? $user->display_name : 'Member'),
		'Event: ' . ($event ? $event->post_title : ('#' . $event_id)),
		'When: ' . (string) get_post_meta($event_id, '_bb_event_datetime', true),
		'Where: ' . (string) get_post_meta($event_id, '_bb_event_venue', true),
		'Attendance: ' . (string) get_post_meta($ticket_id, '_bb_attendance', true),
		'',
		'Show this code at the door. Phones away on the floor unless hosts say otherwise.',
	];

	nocache_headers();
	header('Content-Type: text/plain; charset=utf-8');
	header('Content-Disposition: attachment; filename="badlands-bra-ticket-' . sanitize_file_name($code) . '.txt"');
	echo implode("\n", $lines);
}

/**
 * Published events for dashboard / discover (falls back to sample list).
 *
 * @return list<array{id:string,name:string,audience:string,date:string,time:string,venue:string,summary:string,image:string,permalink:string}>
 */
function badlands_bra_published_club_events(): array {
	$posts = get_posts([
		'post_type'      => 'bb_event',
		'post_status'    => 'publish',
		'posts_per_page' => 12,
		'orderby'        => 'date',
		'order'          => 'ASC',
	]);

	if (!$posts) {
		return array_map(static function (array $e): array {
			$e['permalink'] = badlands_bra_my_account_url('discover');
			return $e;
		}, badlands_bra_member_events());
	}

	$hero = badlands_bra_asset('images/home-hero.jpg');
	$out  = [];

	foreach ($posts as $post) {
		$thumb = get_the_post_thumbnail_url($post, 'large') ?: $hero;
		$datetime = (string) get_post_meta($post->ID, '_bb_event_datetime', true);
		$out[] = [
			'id'        => (string) $post->ID,
			'name'      => get_the_title($post),
			'audience'  => (string) (get_post_meta($post->ID, '_bb_event_audience', true) ?: 'all'),
			'date'      => $datetime !== '' ? $datetime : __('Date TBD', 'badlands-bra'),
			'time'      => '',
			'venue'     => (string) (get_post_meta($post->ID, '_bb_event_venue', true) ?: __('Venue TBD', 'badlands-bra')),
			'summary'   => (string) (get_post_meta($post->ID, '_bb_event_subtitle', true) ?: get_the_excerpt($post)),
			'image'     => $thumb,
			'permalink' => get_permalink($post) ?: '',
		];
	}

	return $out;
}
