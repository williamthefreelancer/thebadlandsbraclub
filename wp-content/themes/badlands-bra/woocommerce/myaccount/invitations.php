<?php
/**
 * Invitations — accept offered nights via $97 single-event admission.
 *
 * @package BadlandsBra
 */

defined('ABSPATH') || exit;

$user_id = get_current_user_id();
$invites = badlands_bra_get_user_invitations($user_id);
?>
<div class="bb-dash">
	<header class="bb-dash-page-head">
		<p class="bb-dash-kicker"><?php esc_html_e('Invitations', 'badlands-bra'); ?></p>
		<h1><?php esc_html_e('Accept a night', 'badlands-bra'); ?></h1>
		<p class="bb-dash-lede"><?php esc_html_e('When William offers an invitation, accept it here at $97 per private gathering — or join with the annual membership.', 'badlands-bra'); ?></p>
	</header>

	<?php if (!$invites) : ?>
		<section class="bb-dash-empty">
			<h2><?php esc_html_e('No invitations yet', 'badlands-bra'); ?></h2>
			<p class="bb-dash-lede"><?php esc_html_e('You are on the waiting list. Offered nights will appear here with a path to pay $97 for that single event.', 'badlands-bra'); ?></p>
			<a class="home-btn home-btn--ghost" href="<?php echo esc_url(badlands_bra_my_account_url('membership')); ?>">
				<?php esc_html_e('View membership path', 'badlands-bra'); ?>
			</a>
		</section>
	<?php else : ?>
		<ul class="bb-dash-list">
			<?php foreach ($invites as $invite) : ?>
				<?php
				$status   = (string) get_post_meta($invite->ID, '_bb_status', true);
				$event_id = (int) get_post_meta($invite->ID, '_bb_event_id', true);
				$note     = (string) get_post_meta($invite->ID, '_bb_note', true);
				$event    = $event_id ? get_post($event_id) : null;
				$label    = $event ? get_the_title($event) : __('Club invitation', 'badlands-bra');
				?>
				<li class="bb-dash-list__item">
					<div>
						<strong><?php echo esc_html($label); ?></strong>
						<p>
							<?php
							echo esc_html(
								sprintf(
									/* translators: 1: status 2: price */
									__('Status: %1$s · Admission: $%2$s', 'badlands-bra'),
									$status !== '' ? $status : 'offered',
									number_format_i18n(BADLANDS_BRA_EVENT_ADMISSION_PRICE, 0)
								)
							);
							?>
						</p>
						<?php if ($note !== '') : ?>
							<p><?php echo esc_html($note); ?></p>
						<?php endif; ?>
					</div>
					<div class="bb-dash-hero__actions">
						<?php if ($status === 'offered' || $status === '') : ?>
							<a class="home-btn home-btn--primary" href="<?php echo esc_url(badlands_bra_event_admission_checkout_url($event_id, (int) $invite->ID)); ?>">
								<?php esc_html_e('Accept · $97', 'badlands-bra'); ?>
							</a>
						<?php elseif ($status === 'accepted_paid') : ?>
							<span class="bb-dash-chip"><?php esc_html_e('Paid', 'badlands-bra'); ?></span>
							<?php if ($event_id) : ?>
								<a class="home-btn home-btn--primary" href="<?php echo esc_url(badlands_bra_event_thank_you_url($event_id)); ?>">
									<?php esc_html_e('Ticket & next steps', 'badlands-bra'); ?>
								</a>
								<a class="home-btn home-btn--ghost" href="<?php echo esc_url(get_permalink($event_id)); ?>">
									<?php esc_html_e('Event page', 'badlands-bra'); ?>
								</a>
							<?php endif; ?>
						<?php else : ?>
							<span class="bb-dash-chip"><?php echo esc_html($status); ?></span>
						<?php endif; ?>
					</div>
				</li>
			<?php endforeach; ?>
		</ul>
	<?php endif; ?>
</div>
