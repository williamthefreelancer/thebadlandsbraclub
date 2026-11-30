<?php
/**
 * My bookings — e-tickets + thank-you / next steps.
 *
 * @package BadlandsBra
 */

defined('ABSPATH') || exit;

$user_id = get_current_user_id();
$tickets = badlands_bra_get_user_etickets($user_id);
?>
<div class="bb-dash">
	<header class="bb-dash-page-head">
		<p class="bb-dash-kicker"><?php esc_html_e('My bookings', 'badlands-bra'); ?></p>
		<h1><?php esc_html_e('Your requests & seats', 'badlands-bra'); ?></h1>
		<p class="bb-dash-lede"><?php esc_html_e('Confirmed nights and e-tickets land here after you accept an invitation or confirm attendance.', 'badlands-bra'); ?></p>
	</header>

	<?php if (!$tickets) : ?>
		<section class="bb-dash-empty">
			<h2><?php esc_html_e('No tickets yet', 'badlands-bra'); ?></h2>
			<p class="bb-dash-lede"><?php esc_html_e('Start from an invitation or confirm attendance on an event page. Your thank-you page will hold the download and next steps.', 'badlands-bra'); ?></p>
			<div class="bb-dash-hero__actions">
				<a class="home-btn home-btn--primary" href="<?php echo esc_url(badlands_bra_my_account_url('invitations')); ?>">
					<?php esc_html_e('Open invitations', 'badlands-bra'); ?>
				</a>
				<a class="home-btn home-btn--ghost" href="<?php echo esc_url(get_post_type_archive_link('bb_event') ?: badlands_bra_my_account_url('discover')); ?>">
					<?php esc_html_e('Browse events', 'badlands-bra'); ?>
				</a>
			</div>
		</section>
	<?php else : ?>
		<section class="bb-dash-section">
			<div class="bb-dash-section__head">
				<h2><?php esc_html_e('Your e-tickets', 'badlands-bra'); ?></h2>
			</div>
			<ul class="bb-dash-list">
				<?php foreach ($tickets as $ticket) : ?>
					<?php
					$event_id    = (int) get_post_meta($ticket->ID, '_bb_event_id', true);
					$code        = (string) get_post_meta($ticket->ID, '_bb_code', true);
					$attendance  = (string) get_post_meta($ticket->ID, '_bb_attendance', true);
					$event       = $event_id ? get_post($event_id) : null;
					$label       = $event ? get_the_title($event) : __('Club night', 'badlands-bra');
					$datetime    = $event_id ? (string) get_post_meta($event_id, '_bb_event_datetime', true) : '';
					$status_label = $attendance === 'confirmed'
						? __('Confirmed', 'badlands-bra')
						: __('Issued', 'badlands-bra');
					?>
					<li class="bb-dash-list__item">
						<div>
							<strong><?php echo esc_html($label); ?></strong>
							<p>
								<?php
								echo esc_html(
									sprintf(
										/* translators: 1: attendance status 2: door code */
										__('Status: %1$s · Code: %2$s', 'badlands-bra'),
										$status_label,
										$code !== '' ? $code : '—'
									)
								);
								?>
							</p>
							<?php if ($datetime !== '') : ?>
								<p><?php echo esc_html($datetime); ?></p>
							<?php endif; ?>
						</div>
						<div class="bb-dash-hero__actions">
							<?php if ($event_id) : ?>
								<a class="home-btn home-btn--primary" href="<?php echo esc_url(badlands_bra_event_thank_you_url($event_id)); ?>">
									<?php esc_html_e('Ticket & next steps', 'badlands-bra'); ?>
								</a>
								<a class="home-btn home-btn--ghost" href="<?php echo esc_url(get_permalink($event_id)); ?>">
									<?php esc_html_e('Event page', 'badlands-bra'); ?>
								</a>
							<?php endif; ?>
						</div>
					</li>
				<?php endforeach; ?>
			</ul>
		</section>
	<?php endif; ?>
</div>
