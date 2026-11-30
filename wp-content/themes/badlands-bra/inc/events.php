<?php
/**
 * Member dashboard event / gathering helpers.
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
	exit;
}

/**
 * Rich gathering list for the members dashboard (boilerplate sample data).
 *
 * @return list<array{id:string,name:string,audience:string,date:string,time:string,venue:string,summary:string,image:string}>
 */
function badlands_bra_member_events(): array {
	$hero = badlands_bra_asset('images/home-hero.jpg');

	return [
		[
			'id'       => 'bras-and-draws',
			'name'     => 'Bras & Draws',
			'audience' => 'invite',
			'date'     => __('Date shared with invite', 'badlands-bra'),
			'time'     => '',
			'venue'    => __('Harrisburg NC area or Salem/Lynnfield MA — exact location after purchase', 'badlands-bra'),
			'summary'  => __('A small private gathering — an intimate party. $97 single-night admission when invited.', 'badlands-bra'),
			'image'    => $hero,
		],
		[
			'id'       => 'harrisburg-cookout',
			'name'     => 'The Harrisburg Adventurous Cookout',
			'audience' => 'members',
			'date'     => 'TBD',
			'time'     => '',
			'venue'    => 'Harrisburg area',
			'summary'  => 'Open-air chemistry, long tables, and the kind of night that starts with intention.',
			'image'    => $hero,
		],
		[
			'id'       => 'crops-n-bras',
			'name'     => "Crops N' Bras",
			'audience' => 'members',
			'date'     => 'TBD',
			'time'     => '',
			'venue'    => 'Club floor',
			'summary'  => 'Dress code night. Show up sharp, move with consent, leave room for surprise.',
			'image'    => $hero,
		],
		[
			'id'       => 'dirty-pub-hour',
			'name'     => 'The Dirty Pub Hour',
			'audience' => 'members',
			'date'     => 'TBD',
			'time'     => '',
			'venue'    => 'Members only',
			'summary'  => 'A short, sharp social hour for members who already know the room.',
			'image'    => $hero,
		],
	];
}

/**
 * @return array{id:string,name:string,audience:string,date:string,time:string,venue:string,summary:string,image:string}|null
 */
function badlands_bra_next_member_event(): ?array {
	$events = badlands_bra_member_events();
	return $events[0] ?? null;
}

/**
 * @return list<array{title:string,body:string,tag:string}>
 */
function badlands_bra_club_updates(): array {
	return [
		[
			'title' => __('House rules still stand', 'badlands-bra'),
			'body'  => __('Consent, radical honesty, and dress code are non-negotiable. Re-read the house guide before your next night.', 'badlands-bra'),
			'tag'   => __('Policy', 'badlands-bra'),
		],
		[
			'title' => __('December guest policy', 'badlands-bra'),
			'body'  => __('Guests require a member invite and admission review. No walk-ins, no last-minute plus-ones at the door.', 'badlands-bra'),
			'tag'   => __('Membership', 'badlands-bra'),
		],
		[
			'title' => __('Photo & privacy reminder', 'badlands-bra'),
			'body'  => __('Phones stay put away on the floor unless the host says otherwise. Protect the room the way you want to be protected.', 'badlands-bra'),
			'tag'   => __('House guide', 'badlands-bra'),
		],
	];
}

function badlands_bra_greeting_period(?DateTimeInterface $now = null): string {
	$hour = (int) ($now ? $now->format('G') : current_time('G'));
	if ($hour < 12) {
		return __('Good morning', 'badlands-bra');
	}
	if ($hour < 17) {
		return __('Good afternoon', 'badlands-bra');
	}
	return __('Good evening', 'badlands-bra');
}

function badlands_bra_member_first_name(int $user_id = 0): string {
	if ($user_id <= 0) {
		$user_id = get_current_user_id();
	}
	$user = get_userdata($user_id);
	if (!$user) {
		return __('Member', 'badlands-bra');
	}

	$first = trim((string) $user->first_name);
	if ($first !== '') {
		return $first;
	}

	$display = trim((string) $user->display_name);
	if ($display !== '') {
		$parts = preg_split('/\s+/', $display) ?: [];
		return $parts[0] !== '' ? $parts[0] : __('Member', 'badlands-bra');
	}

	return __('Member', 'badlands-bra');
}
