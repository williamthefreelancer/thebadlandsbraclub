<?php
/**
 * Members Home dashboard.
 *
 * @package BadlandsBra
 */

defined('ABSPATH') || exit;

$greeting      = badlands_bra_greeting_period();
$first_name    = badlands_bra_member_first_name();
$approved      = badlands_bra_is_member_approved();
$events        = badlands_bra_published_club_events();
$next          = $events[0] ?? badlands_bra_next_member_event();
$updates       = badlands_bra_club_updates();
$funnel        = (string) get_user_meta(get_current_user_id(), 'bb_funnel_stage', true);
$has_admission = (bool) get_user_meta(get_current_user_id(), 'bb_has_event_admission', true);
$waitlisted    = !empty($_GET['bb_waitlist']) || $funnel === 'waiting_list';
$upcoming      = $next ? array_slice($events, 1, 4) : array_slice($events, 0, 4);

if ($approved) {
	$lede = __('Your next private night is below — confirm details when William publishes them.', 'badlands-bra');
} elseif ($has_admission) {
	$lede = __('You have event admission on file. Membership approval still unlocks the full room.', 'badlands-bra');
} else {
	$lede = __('You are on the waiting list. Accept an invitation when it lands.', 'badlands-bra');
}
?>
<div class="bb-dash">
	<header class="bb-dash-top">
		<div class="bb-dash-top__copy">
			<p class="bb-dash-kicker"><?php echo esc_html($greeting); ?></p>
			<h1 class="bb-dash-name"><?php echo esc_html($first_name); ?></h1>
			<p class="bb-dash-lede"><?php echo esc_html($lede); ?></p>
		</div>
		<?php if ($waitlisted && !$approved) : ?>
			<p class="bb-dash-note" role="status">
				<?php esc_html_e('Waiting list — William reviews invitations manually.', 'badlands-bra'); ?>
			</p>
		<?php elseif (!$approved) : ?>
			<p class="bb-dash-note" role="status">
				<?php esc_html_e('Pending approval — members-only tools stay limited until review.', 'badlands-bra'); ?>
			</p>
		<?php endif; ?>
	</header>

	<?php if ($next) : ?>
		<section class="bb-dash-hero" aria-labelledby="bb-next-event-title">
			<div class="bb-dash-hero__media">
				<img
					src="<?php echo esc_url($next['image']); ?>"
					alt=""
					width="1400"
					height="788"
					loading="eager"
				>
				<div class="bb-dash-hero__veil" aria-hidden="true"></div>
			</div>
			<div class="bb-dash-hero__body">
				<p class="bb-dash-kicker bb-dash-kicker--on-media"><?php esc_html_e('Up next', 'badlands-bra'); ?></p>
				<h2 id="bb-next-event-title" class="bb-dash-hero__title"><?php echo esc_html($next['name']); ?></h2>
				<p class="bb-dash-hero__meta">
					<span><?php echo esc_html($next['date']); ?></span>
					<?php if (!empty($next['time'])) : ?>
						<span aria-hidden="true">·</span>
						<span><?php echo esc_html($next['time']); ?></span>
					<?php endif; ?>
					<?php if (!empty($next['venue'])) : ?>
						<span aria-hidden="true">·</span>
						<span><?php echo esc_html($next['venue']); ?></span>
					<?php endif; ?>
				</p>
				<?php if (!empty($next['summary'])) : ?>
					<p class="bb-dash-hero__summary"><?php echo esc_html($next['summary']); ?></p>
				<?php endif; ?>
				<div class="bb-dash-hero__actions">
					<?php
					$detail_url = !empty($next['permalink']) ? $next['permalink'] : badlands_bra_my_account_url('calendar');
					?>
					<a class="home-btn home-btn--primary" href="<?php echo esc_url($detail_url); ?>">
						<?php esc_html_e('View night', 'badlands-bra'); ?>
					</a>
					<a class="home-btn home-btn--ghost" href="<?php echo esc_url(badlands_bra_my_account_url('invitations')); ?>">
						<?php esc_html_e('Invitations', 'badlands-bra'); ?>
					</a>
				</div>
			</div>
		</section>
	<?php else : ?>
		<section class="bb-dash-empty" aria-labelledby="bb-empty-title">
			<p class="bb-dash-kicker"><?php esc_html_e('Calendar', 'badlands-bra'); ?></p>
			<h2 id="bb-empty-title"><?php esc_html_e('No night published yet', 'badlands-bra'); ?></h2>
			<p class="bb-dash-lede"><?php esc_html_e('When William opens the next gathering, it will lead this page.', 'badlands-bra'); ?></p>
			<a class="home-btn home-btn--ghost" href="<?php echo esc_url(badlands_bra_my_account_url('membership')); ?>">
				<?php esc_html_e('Check membership', 'badlands-bra'); ?>
			</a>
		</section>
	<?php endif; ?>

	<?php if ($upcoming) : ?>
		<section class="bb-dash-section" aria-labelledby="bb-upcoming-title">
			<div class="bb-dash-section__head">
				<h2 id="bb-upcoming-title"><?php esc_html_e('Coming up', 'badlands-bra'); ?></h2>
				<a href="<?php echo esc_url(get_post_type_archive_link('bb_event') ?: badlands_bra_my_account_url('discover')); ?>">
					<?php esc_html_e('All nights', 'badlands-bra'); ?>
				</a>
			</div>
			<ul class="bb-dash-rail">
				<?php foreach ($upcoming as $event) : ?>
					<li>
						<a class="bb-dash-rail__row" href="<?php echo esc_url($event['permalink'] ?? badlands_bra_my_account_url('calendar')); ?>">
							<span class="bb-dash-rail__main">
								<strong><?php echo esc_html($event['name']); ?></strong>
								<span><?php echo esc_html(trim($event['date'] . (isset($event['time']) && $event['time'] !== '' ? ' · ' . $event['time'] : ''))); ?></span>
							</span>
							<span class="bb-dash-chip"><?php echo esc_html(($event['audience'] ?? '') === 'members' ? __('Members', 'badlands-bra') : __('Invite', 'badlands-bra')); ?></span>
						</a>
					</li>
				<?php endforeach; ?>
			</ul>
		</section>
	<?php endif; ?>

	<nav class="bb-dash-shortcuts" aria-label="<?php esc_attr_e('Quick links', 'badlands-bra'); ?>">
		<a href="<?php echo esc_url(badlands_bra_my_account_url('invitations')); ?>"><?php esc_html_e('Invitations', 'badlands-bra'); ?></a>
		<a href="<?php echo esc_url(badlands_bra_my_account_url('membership')); ?>"><?php esc_html_e('Membership', 'badlands-bra'); ?></a>
		<a href="<?php echo esc_url(badlands_bra_my_account_url('house-guide')); ?>"><?php esc_html_e('House guide', 'badlands-bra'); ?></a>
	</nav>

	<section class="bb-dash-section bb-dash-section--quiet" aria-labelledby="bb-updates-title">
		<div class="bb-dash-section__head">
			<h2 id="bb-updates-title"><?php esc_html_e('Club notes', 'badlands-bra'); ?></h2>
		</div>
		<ul class="bb-dash-notes">
			<?php foreach ($updates as $update) : ?>
				<li>
					<span class="bb-dash-chip"><?php echo esc_html($update['tag']); ?></span>
					<strong><?php echo esc_html($update['title']); ?></strong>
					<p><?php echo esc_html($update['body']); ?></p>
				</li>
			<?php endforeach; ?>
		</ul>
	</section>
</div>
