<?php
/**
 * Discover — browse published nights.
 *
 * @package BadlandsBra
 */

defined('ABSPATH') || exit;

$events = badlands_bra_published_club_events();
?>
<div class="bb-dash">
	<header class="bb-dash-page-head">
		<p class="bb-dash-kicker"><?php esc_html_e('Discover', 'badlands-bra'); ?></p>
		<h1><?php esc_html_e('Find your next room', 'badlands-bra'); ?></h1>
		<p class="bb-dash-lede"><?php esc_html_e('Invitation nights and members-only gatherings — who it is for, dress code, and requirements.', 'badlands-bra'); ?></p>
	</header>

	<?php if (!$events) : ?>
		<section class="bb-dash-empty">
			<h2><?php esc_html_e('Nothing published yet', 'badlands-bra'); ?></h2>
			<p class="bb-dash-lede"><?php esc_html_e('Nights appear here when William opens them.', 'badlands-bra'); ?></p>
		</section>
	<?php else : ?>
		<ul class="bb-dash-cards">
			<?php foreach ($events as $event) : ?>
				<li class="bb-dash-card">
					<div class="bb-dash-card__media">
						<img src="<?php echo esc_url($event['image']); ?>" alt="" loading="lazy" width="640" height="360">
					</div>
					<div class="bb-dash-card__body">
						<span class="bb-dash-chip"><?php echo esc_html(($event['audience'] ?? '') === 'members' ? __('Members', 'badlands-bra') : __('Invite', 'badlands-bra')); ?></span>
						<h2><?php echo esc_html($event['name']); ?></h2>
						<p><?php echo esc_html($event['date'] . (!empty($event['time']) ? ' · ' . $event['time'] : '')); ?></p>
						<?php if (!empty($event['summary'])) : ?>
							<p><?php echo esc_html($event['summary']); ?></p>
						<?php endif; ?>
						<a class="home-btn home-btn--ghost" href="<?php echo esc_url($event['permalink'] ?? badlands_bra_my_account_url('my-bookings')); ?>">
							<?php esc_html_e('View night', 'badlands-bra'); ?>
						</a>
					</div>
				</li>
			<?php endforeach; ?>
		</ul>
	<?php endif; ?>
</div>
