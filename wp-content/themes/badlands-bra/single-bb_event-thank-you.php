<?php
/**
 * Per-event thank-you: download e-ticket + next steps.
 */
get_header();

while (have_posts()) :
	the_post();
	$event_id   = get_the_ID();
	$subtitle   = (string) get_post_meta($event_id, '_bb_event_subtitle', true);
	$datetime   = (string) get_post_meta($event_id, '_bb_event_datetime', true);
	$venue      = (string) get_post_meta($event_id, '_bb_event_venue', true);
	$audience   = (string) (get_post_meta($event_id, '_bb_event_audience', true) ?: 'all');
	$dress      = (string) get_post_meta($event_id, '_bb_event_dress_code', true);
	$thank_note = (string) get_post_meta($event_id, '_bb_event_thank_you_note', true);
	$hero       = get_the_post_thumbnail_url($event_id, 'full') ?: badlands_bra_asset('images/home-hero.jpg');
	$logo       = badlands_bra_asset('icons/female-body-icon.svg');
	$user_id      = get_current_user_id();
	$approved     = $user_id ? badlands_bra_is_member_approved($user_id) : false;
	$ticket       = $user_id ? badlands_bra_get_user_eticket_for_event($user_id, $event_id) : null;
	$ticket_code  = $ticket ? (string) get_post_meta($ticket->ID, '_bb_code', true) : '';
	$confirmed    = $ticket && get_post_meta($ticket->ID, '_bb_attendance', true) === 'confirmed';
	$members_only = $audience === 'members';
	$can_act      = $user_id > 0 && (!$members_only || $approved);
	$paid         = !empty($_GET['bb_paid']);
	$steps        = badlands_bra_event_next_steps($event_id);
	$event_url    = get_permalink($event_id) ?: '';
	$apply_url    = badlands_bra_page_url('apply');
	$signin_url   = badlands_bra_page_url('sign-in');
	$house_url    = badlands_bra_my_account_url('house-guide');
	$member_url   = badlands_bra_my_account_url('membership');
	?>
	<div class="landing bb-event-single bb-event-thankyou">
		<section class="bb-event-hero bb-event-hero--compact">
			<div class="bb-event-hero__media">
				<img
					src="<?php echo esc_url($hero); ?>"
					alt=""
					width="1920"
					height="1080"
					fetchpriority="high"
				>
				<div class="bb-event-hero__veil" aria-hidden="true"></div>
			</div>
			<div class="bb-event-hero__content">
				<p class="bb-event-hero__brand">
					<img src="<?php echo esc_url($logo); ?>" alt="" class="bb-event-hero__logo" width="40" height="59">
					<span><?php echo esc_html(get_bloginfo('name')); ?></span>
				</p>
				<p class="bb-dash-eyebrow">
					<?php
					echo esc_html(
						$paid
							? __('Payment received', 'badlands-bra')
							: __('You’re confirmed', 'badlands-bra')
					);
					?>
				</p>
				<h1>
					<?php
					printf(
						/* translators: %s: event title */
						esc_html__('Thank you — %s', 'badlands-bra'),
						esc_html(get_the_title())
					);
					?>
				</h1>
				<?php if ($subtitle !== '') : ?>
					<p class="bb-event-hero__tagline"><?php echo esc_html($subtitle); ?></p>
				<?php else : ?>
					<p class="bb-event-hero__tagline">
						<?php esc_html_e('Your spot is held. Download your e-ticket, then follow the steps below.', 'badlands-bra'); ?>
					</p>
				<?php endif; ?>
			</div>
		</section>

		<div class="bb-event-facts" aria-label="<?php esc_attr_e('Event details', 'badlands-bra'); ?>">
			<div class="bb-event-facts__inner">
				<?php if ($datetime !== '') : ?>
					<div class="bb-event-fact">
						<span class="bb-event-fact__label"><?php esc_html_e('When', 'badlands-bra'); ?></span>
						<span class="bb-event-fact__value"><?php echo esc_html($datetime); ?></span>
					</div>
				<?php endif; ?>
				<?php if ($venue !== '') : ?>
					<div class="bb-event-fact">
						<span class="bb-event-fact__label"><?php esc_html_e('Where', 'badlands-bra'); ?></span>
						<span class="bb-event-fact__value"><?php echo esc_html($venue); ?></span>
					</div>
				<?php endif; ?>
				<div class="bb-event-fact">
					<span class="bb-event-fact__label"><?php esc_html_e('Status', 'badlands-bra'); ?></span>
					<span class="bb-event-fact__value">
						<?php
						if ($confirmed || $paid) {
							esc_html_e('Ticket ready', 'badlands-bra');
						} elseif ($ticket) {
							esc_html_e('E-ticket issued', 'badlands-bra');
						} else {
							esc_html_e('Sign in to unlock your ticket', 'badlands-bra');
						}
						?>
					</span>
				</div>
			</div>
		</div>

		<div class="home-section__inner bb-event-body bb-event-thankyou__body">
			<?php if ($thank_note !== '') : ?>
				<div class="bb-dash-banner home-reveal" role="status">
					<strong><?php esc_html_e('From the host', 'badlands-bra'); ?></strong>
					<span><?php echo esc_html($thank_note); ?></span>
				</div>
			<?php elseif ($paid && !$members_only) : ?>
				<div class="bb-dash-banner home-reveal" role="status">
					<strong><?php esc_html_e('Admission secured', 'badlands-bra'); ?></strong>
					<span><?php esc_html_e('Exact location details will arrive by email. Keep this page for your ticket and checklist.', 'badlands-bra'); ?></span>
				</div>
			<?php endif; ?>

			<section class="bb-dash-panel bb-event-rsvp bb-event-ticket home-reveal" id="bb-attendance">
				<h2><?php esc_html_e('Confirm attendance & e-ticket', 'badlands-bra'); ?></h2>

				<?php if (!$user_id) : ?>
					<p><?php esc_html_e('Sign in to confirm attendance or download your e-ticket.', 'badlands-bra'); ?></p>
					<a class="home-btn home-btn--primary" href="<?php echo esc_url($signin_url); ?>">
						<?php esc_html_e('Sign in', 'badlands-bra'); ?>
					</a>
					<?php if (!$members_only) : ?>
						<p class="bb-dash-muted" style="margin-top:1rem;">
							<?php esc_html_e('No account yet? Apply for an invitation first — acceptance unlocks the $97 single-night path.', 'badlands-bra'); ?>
						</p>
						<a class="home-btn home-btn--ghost" href="<?php echo esc_url($apply_url); ?>">
							<?php
							printf(
								/* translators: %s: event title */
								esc_html__('Apply for %s', 'badlands-bra'),
								esc_html(get_the_title())
							);
							?>
						</a>
					<?php endif; ?>
				<?php elseif ($members_only && !$approved) : ?>
					<p><?php esc_html_e('This is a members-only immersive night. Access opens after William A. Johnson manually approves your membership.', 'badlands-bra'); ?></p>
					<a class="home-btn home-btn--ghost" href="<?php echo esc_url($member_url); ?>">
						<?php esc_html_e('Check membership status', 'badlands-bra'); ?>
					</a>
				<?php elseif ($ticket && $confirmed) : ?>
					<p><?php esc_html_e('You are confirmed. Download the file below and bring the code to the door.', 'badlands-bra'); ?></p>
					<?php if ($ticket_code !== '') : ?>
						<p class="bb-event-ticket__code" aria-label="<?php esc_attr_e('Door code', 'badlands-bra'); ?>">
							<span class="bb-event-ticket__code-label"><?php esc_html_e('Door code', 'badlands-bra'); ?></span>
							<code><?php echo esc_html($ticket_code); ?></code>
						</p>
					<?php endif; ?>
					<form method="post" class="bb-dash-next__actions">
						<?php wp_nonce_field('bb_event_action_' . $event_id, 'bb_event_action_nonce'); ?>
						<?php if ($can_act) : ?>
							<button class="home-btn home-btn--primary" type="submit" name="bb_event_action" value="download_eticket">
								<?php esc_html_e('Download e-ticket', 'badlands-bra'); ?>
							</button>
						<?php endif; ?>
						<a class="home-btn home-btn--ghost" href="<?php echo esc_url($event_url); ?>">
							<?php esc_html_e('Back to event', 'badlands-bra'); ?>
						</a>
					</form>
				<?php else : ?>
					<p><?php esc_html_e('Confirm you are coming, then download your e-ticket.', 'badlands-bra'); ?></p>
					<?php if ($ticket && $ticket_code !== '') : ?>
						<p class="bb-event-ticket__code" aria-label="<?php esc_attr_e('Door code', 'badlands-bra'); ?>">
							<span class="bb-event-ticket__code-label"><?php esc_html_e('Door code', 'badlands-bra'); ?></span>
							<code><?php echo esc_html($ticket_code); ?></code>
						</p>
					<?php endif; ?>
					<form method="post" class="bb-dash-next__actions">
						<?php wp_nonce_field('bb_event_action_' . $event_id, 'bb_event_action_nonce'); ?>
						<?php if ($can_act) : ?>
							<button class="home-btn home-btn--primary" type="submit" name="bb_event_action" value="confirm_attendance">
								<?php esc_html_e('Confirm attendance', 'badlands-bra'); ?>
							</button>
							<button class="home-btn home-btn--ghost" type="submit" name="bb_event_action" value="download_eticket">
								<?php esc_html_e('Download e-ticket', 'badlands-bra'); ?>
							</button>
						<?php endif; ?>
					</form>
					<?php if (!$members_only) : ?>
						<p class="bb-dash-muted" style="margin-top:1rem;">
							<?php esc_html_e('First invitation nights: accept via Invitations and pay $97 single-event admission. Membership is optional afterward.', 'badlands-bra'); ?>
						</p>
						<a class="home-btn home-btn--ghost" href="<?php echo esc_url(badlands_bra_my_account_url('invitations')); ?>">
							<?php esc_html_e('Open invitations', 'badlands-bra'); ?>
						</a>
					<?php endif; ?>
				<?php endif; ?>
			</section>

			<section class="bb-event-block bb-event-next home-reveal">
				<h2><?php esc_html_e('What to do next', 'badlands-bra'); ?></h2>
				<ol class="bb-event-next__list">
					<?php foreach ($steps as $step) : ?>
						<li><?php echo esc_html($step); ?></li>
					<?php endforeach; ?>
				</ol>
			</section>

			<?php if ($dress !== '') : ?>
				<section class="bb-event-block home-reveal">
					<h2><?php esc_html_e('Dress code', 'badlands-bra'); ?></h2>
					<p><?php echo nl2br(esc_html($dress)); ?></p>
				</section>
			<?php endif; ?>

			<section class="bb-event-split bb-event-split--compact home-reveal">
				<div class="bb-event-split__col">
					<h2><?php esc_html_e('House standards', 'badlands-bra'); ?></h2>
					<p><?php esc_html_e('Consent, radical honesty, and privacy keep the room private. Re-read the guide before you arrive.', 'badlands-bra'); ?></p>
					<a class="home-btn home-btn--ghost" href="<?php echo esc_url($house_url); ?>">
						<?php esc_html_e('Open house guide', 'badlands-bra'); ?>
					</a>
				</div>
				<div class="bb-event-split__col">
					<?php if ($members_only) : ?>
						<h2><?php esc_html_e('Your membership', 'badlands-bra'); ?></h2>
						<p><?php esc_html_e('Members-only nights stay on your calendar and discover feed. Manage plans anytime.', 'badlands-bra'); ?></p>
						<a class="home-btn home-btn--ghost" href="<?php echo esc_url($member_url); ?>">
							<?php esc_html_e('Membership', 'badlands-bra'); ?>
						</a>
					<?php else : ?>
						<h2><?php esc_html_e('Want year-round access?', 'badlands-bra'); ?></h2>
						<p><?php esc_html_e('This ticket covers one private gathering. 12-month membership is optional after tonight.', 'badlands-bra'); ?></p>
						<a class="home-btn home-btn--ghost" href="<?php echo esc_url($member_url); ?>">
							<?php esc_html_e('View membership', 'badlands-bra'); ?>
						</a>
					<?php endif; ?>
				</div>
			</section>
		</div>
	</div>
	<?php
endwhile;

get_footer();
