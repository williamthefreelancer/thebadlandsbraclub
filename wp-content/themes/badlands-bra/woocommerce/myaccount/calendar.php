<?php
/**
 * Calendar — upcoming nights list.
 *
 * @package BadlandsBra
 */

defined('ABSPATH') || exit;

$events = badlands_bra_published_club_events();
?>
<div class="bb-dash">
	<header class="bb-dash-page-head">
		<p class="bb-dash-kicker"><?php esc_html_e('Calendar', 'badlands-bra'); ?></p>
		<h1><?php esc_html_e('What is coming up', 'badlands-bra'); ?></h1>
		<p class="bb-dash-lede"><?php esc_html_e('Invitation nights and members-only immersive events — dates fill in as William publishes each night.', 'badlands-bra'); ?></p>
	</header>

	<?php if (!$events) : ?>
		<section class="bb-dash-empty">
			<h2><?php esc_html_e('Calendar is clear', 'badlands-bra'); ?></h2>
			<p class="bb-dash-lede"><?php esc_html_e('Check back when the next gathering is announced.', 'badlands-bra'); ?></p>
		</section>
	<?php else : ?>
		<ul class="bb-dash-list bb-dash-list--calendar">
			<?php foreach ($events as $event) : ?>
				<li class="bb-dash-list__item">
					<div>
						<strong><?php echo esc_html($event['name']); ?></strong>
						<p><?php echo esc_html(trim($event['date'] . (!empty($event['time']) ? ' · ' . $event['time'] : '') . (!empty($event['venue']) ? ' · ' . $event['venue'] : ''))); ?></p>
					</div>
					<a class="home-btn home-btn--ghost" href="<?php echo esc_url($event['permalink'] ?? '#'); ?>">
						<?php esc_html_e('Details', 'badlands-bra'); ?>
					</a>
				</li>
			<?php endforeach; ?>
		</ul>
	<?php endif; ?>
</div>
