<?php
/**
 * Member forums — boards + recent threads.
 *
 * @package BadlandsBra
 */

defined('ABSPATH') || exit;

$boards  = badlands_bra_forum_boards();
$threads = badlands_bra_forum_recent_threads();
$lead    = $boards[0] ?? null;
$others  = $lead ? array_slice($boards, 1) : [];
?>
<div class="bb-dash bb-dash--community">
	<header class="bb-dash-page-head">
		<p class="bb-dash-kicker"><?php esc_html_e('Forums', 'badlands-bra'); ?></p>
		<h1><?php esc_html_e('Talk before and after the night', 'badlands-bra'); ?></h1>
		<p class="bb-dash-lede"><?php esc_html_e('Member boards for arrivals, house standards, and the NC ↔ MA corridor. Posting opens as the room grows.', 'badlands-bra'); ?></p>
	</header>

	<?php if ($lead) : ?>
		<section class="bb-forum-lead" aria-labelledby="bb-forum-lead-title">
			<p class="bb-dash-kicker"><?php esc_html_e('Start here', 'badlands-bra'); ?></p>
			<h2 id="bb-forum-lead-title"><?php echo esc_html($lead['title']); ?></h2>
			<p class="bb-forum-lead__blurb"><?php echo esc_html($lead['blurb']); ?></p>
			<p class="bb-forum-lead__stats">
				<?php
				echo esc_html(
					sprintf(
						/* translators: 1: thread count, 2: post count */
						__('%1$d threads · %2$d posts', 'badlands-bra'),
						(int) $lead['threads'],
						(int) $lead['posts']
					)
				);
				?>
			</p>
		</section>
	<?php endif; ?>

	<?php if ($others) : ?>
		<section class="bb-dash-section" aria-labelledby="bb-boards-title">
			<div class="bb-dash-section__head">
				<h2 id="bb-boards-title"><?php esc_html_e('Boards', 'badlands-bra'); ?></h2>
			</div>
			<ul class="bb-forum-boards">
				<?php foreach ($others as $i => $board) : ?>
					<li class="bb-forum-boards__item">
						<span class="bb-forum-boards__index" aria-hidden="true"><?php echo esc_html(str_pad((string) ($i + 2), 2, '0', STR_PAD_LEFT)); ?></span>
						<div class="bb-forum-boards__copy">
							<h3><?php echo esc_html($board['title']); ?></h3>
							<p><?php echo esc_html($board['blurb']); ?></p>
						</div>
						<p class="bb-forum-boards__stats">
							<?php
							echo esc_html(
								sprintf(
									/* translators: 1: thread count, 2: post count */
									__('%1$d threads · %2$d posts', 'badlands-bra'),
									(int) $board['threads'],
									(int) $board['posts']
								)
							);
							?>
						</p>
					</li>
				<?php endforeach; ?>
			</ul>
		</section>
	<?php endif; ?>

	<section class="bb-dash-section bb-dash-section--quiet" aria-labelledby="bb-threads-title">
		<div class="bb-dash-section__head">
			<h2 id="bb-threads-title"><?php esc_html_e('Recent threads', 'badlands-bra'); ?></h2>
		</div>
		<ul class="bb-forum-threads">
			<?php foreach ($threads as $thread) : ?>
				<li class="bb-forum-threads__item">
					<div class="bb-forum-threads__top">
						<span class="bb-dash-chip"><?php echo esc_html($thread['board']); ?></span>
						<span class="bb-feed__when"><?php echo esc_html($thread['when']); ?></span>
					</div>
					<strong><?php echo esc_html($thread['title']); ?></strong>
					<p>
						<?php
						echo esc_html(
							sprintf(
								/* translators: 1: author, 2: reply count */
								__('Started by %1$s · %2$d replies', 'badlands-bra'),
								$thread['author'],
								(int) $thread['replies']
							)
						);
						?>
					</p>
				</li>
			<?php endforeach; ?>
		</ul>
		<p class="bb-dash-muted bb-forum-note">
			<?php esc_html_e('Thread replies are read-only for now — William opens posting when the membership base is ready.', 'badlands-bra'); ?>
		</p>
	</section>
</div>
