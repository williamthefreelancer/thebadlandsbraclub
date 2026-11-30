<?php
/**
 * Members Home dashboard.
 *
 * @package BadlandsBra
 */

defined('ABSPATH') || exit;

$greeting   = badlands_bra_greeting_period();
$first_name = badlands_bra_member_first_name();
$approved   = badlands_bra_is_member_approved();
$events     = badlands_bra_published_club_events();
$next       = $events[0] ?? badlands_bra_next_member_event();
$updates    = badlands_bra_club_updates();
$funnel     = (string) get_user_meta(get_current_user_id(), 'bb_funnel_stage', true);
$has_admission = (bool) get_user_meta(get_current_user_id(), 'bb_has_event_admission', true);
$waitlisted = !empty($_GET['bb_waitlist']) || $funnel === 'waiting_list';

$subcopy = $approved
	? __('You are an approved member — members-only immersive nights are open when William publishes them.', 'badlands-bra')
	: ($has_admission
		? __('You have event admission on file. Apply or purchase membership when you are ready — William still approves members-only access.', 'badlands-bra')
		: __('You are on the waiting list. When an invitation lands, accept it for $97 single-event admission.', 'badlands-bra'));
?>
<div class="bb-dash">
	<header class="bb-dash-hero-copy">
		<p class="bb-dash-eyebrow"><?php esc_html_e('Members dashboard', 'badlands-bra'); ?></p>
		<h1 class="bb-dash-greeting">
			<?php
			echo esc_html(
				sprintf(
					/* translators: 1: Good morning/afternoon/evening 2: first name */
					__('%1$s, %2$s', 'badlands-bra'),
					$greeting,
					$first_name
				)
			);
			?>
		</h1>
		<p class="bb-dash-sub"><?php echo esc_html($subcopy); ?></p>

		<?php if ($waitlisted && !$approved) : ?>
			<div class="bb-dash-banner bb-dash-banner--pending" role="status">
				<strong><?php esc_html_e('Waiting list', 'badlands-bra'); ?></strong>
				<span><?php esc_html_e('Application received. William reviews invitations manually. Private gatherings are $97 a ticket — or $1,000 for 12 months membership.', 'badlands-bra'); ?></span>
			</div>
		<?php elseif (!$approved) : ?>
			<div class="bb-dash-banner bb-dash-banner--pending" role="status">
				<strong><?php esc_html_e('Pending membership approval', 'badlands-bra'); ?></strong>
				<span><?php esc_html_e('Discover members-only tools stay limited until William A. Johnson approves you.', 'badlands-bra'); ?></span>
			</div>
		<?php endif; ?>
	</header>

	<?php if ($next) : ?>
		<section class="bb-dash-next" aria-labelledby="bb-next-event-title">
			<div class="bb-dash-next__media">
				<img
					src="<?php echo esc_url($next['image']); ?>"
					alt=""
					width="1200"
					height="675"
					loading="eager"
				>
				<div class="bb-dash-next__veil" aria-hidden="true"></div>
			</div>
			<div class="bb-dash-next__body">
				<p class="bb-dash-eyebrow"><?php esc_html_e('Up next on your calendar', 'badlands-bra'); ?></p>
				<h2 id="bb-next-event-title"><?php echo esc_html($next['name']); ?></h2>
				<p class="bb-dash-next__meta">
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
					<p class="bb-dash-next__summary"><?php echo esc_html($next['summary']); ?></p>
				<?php endif; ?>
				<div class="bb-dash-next__actions">
					<?php
					$detail_url = !empty($next['permalink']) ? $next['permalink'] : badlands_bra_my_account_url('calendar');
					?>
					<a class="home-btn home-btn--primary" href="<?php echo esc_url($detail_url); ?>">
						<?php esc_html_e('View details', 'badlands-bra'); ?>
					</a>
					<a class="home-btn home-btn--ghost" href="<?php echo esc_url(badlands_bra_my_account_url('invitations')); ?>">
						<?php esc_html_e('Invitations', 'badlands-bra'); ?>
					</a>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<div class="bb-dash-grid">
		<section class="bb-dash-panel" aria-labelledby="bb-upcoming-title">
			<div class="bb-dash-panel__head">
				<h2 id="bb-upcoming-title"><?php esc_html_e('Upcoming gatherings', 'badlands-bra'); ?></h2>
				<a href="<?php echo esc_url(get_post_type_archive_link('bb_event') ?: badlands_bra_my_account_url('discover')); ?>">
					<?php esc_html_e('All events', 'badlands-bra'); ?>
				</a>
			</div>
			<ul class="bb-dash-list">
				<?php foreach (array_slice($events, 0, 4) as $event) : ?>
					<li class="bb-dash-list__item">
						<div>
							<strong><?php echo esc_html($event['name']); ?></strong>
							<p><?php echo esc_html(trim($event['date'] . (isset($event['time']) && $event['time'] !== '' ? ' · ' . $event['time'] : ''))); ?></p>
						</div>
						<span class="bb-dash-chip"><?php echo esc_html(($event['audience'] ?? '') === 'members' ? __('Members', 'badlands-bra') : __('Invite', 'badlands-bra')); ?></span>
					</li>
				<?php endforeach; ?>
			</ul>
		</section>

		<section class="bb-dash-panel" aria-labelledby="bb-updates-title">
			<div class="bb-dash-panel__head">
				<h2 id="bb-updates-title"><?php esc_html_e('Club updates', 'badlands-bra'); ?></h2>
				<a href="<?php echo esc_url(badlands_bra_my_account_url('house-guide')); ?>"><?php esc_html_e('House guide', 'badlands-bra'); ?></a>
			</div>
			<ul class="bb-dash-updates">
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
</div>
