<?php
/**
 * Member feed — club announcements & notes.
 *
 * @package BadlandsBra
 */

defined('ABSPATH') || exit;

$items = badlands_bra_feed_items();
$lead  = $items[0] ?? null;
$rest  = $lead ? array_slice($items, 1) : [];
?>
<div class="bb-dash bb-dash--community">
	<header class="bb-dash-page-head">
		<p class="bb-dash-kicker"><?php esc_html_e('Feed', 'badlands-bra'); ?></p>
		<h1><?php esc_html_e('What is moving in the club', 'badlands-bra'); ?></h1>
		<p class="bb-dash-lede"><?php esc_html_e('Announcements, house notes, and night updates — newest first.', 'badlands-bra'); ?></p>
	</header>

	<?php if (!$items) : ?>
		<section class="bb-dash-empty">
			<h2><?php esc_html_e('Nothing posted yet', 'badlands-bra'); ?></h2>
			<p class="bb-dash-lede"><?php esc_html_e('Club notes appear here when William publishes them.', 'badlands-bra'); ?></p>
		</section>
	<?php else : ?>
		<?php if ($lead) : ?>
			<article class="bb-feed-lead" aria-labelledby="bb-feed-lead-title">
				<div class="bb-feed-lead__rail" aria-hidden="true"></div>
				<div class="bb-feed-lead__body">
					<div class="bb-feed-lead__meta">
						<span class="bb-dash-chip"><?php echo esc_html($lead['tag']); ?></span>
						<span class="bb-feed__when"><?php echo esc_html($lead['when']); ?></span>
					</div>
					<h2 id="bb-feed-lead-title"><?php echo esc_html($lead['title']); ?></h2>
					<p class="bb-feed__author"><?php echo esc_html($lead['author']); ?></p>
					<p class="bb-feed-lead__copy"><?php echo esc_html($lead['body']); ?></p>
				</div>
			</article>
		<?php endif; ?>

		<?php if ($rest) : ?>
			<section class="bb-dash-section" aria-labelledby="bb-feed-earlier">
				<div class="bb-dash-section__head">
					<h2 id="bb-feed-earlier"><?php esc_html_e('Earlier', 'badlands-bra'); ?></h2>
				</div>
				<ul class="bb-feed">
					<?php foreach ($rest as $item) : ?>
						<li class="bb-feed__item">
							<div class="bb-feed__meta">
								<span class="bb-dash-chip"><?php echo esc_html($item['tag']); ?></span>
								<span class="bb-feed__when"><?php echo esc_html($item['when']); ?></span>
							</div>
							<h3><?php echo esc_html($item['title']); ?></h3>
							<p class="bb-feed__author"><?php echo esc_html($item['author']); ?></p>
							<p><?php echo esc_html($item['body']); ?></p>
						</li>
					<?php endforeach; ?>
				</ul>
			</section>
		<?php endif; ?>
	<?php endif; ?>
</div>
