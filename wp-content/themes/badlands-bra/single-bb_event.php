<?php
/**
 * Single immersive club event.
 */
get_header();

while (have_posts()) :
	the_post();
	$event_id     = get_the_ID();
	$subtitle     = (string) get_post_meta($event_id, '_bb_event_subtitle', true);
	$datetime     = (string) get_post_meta($event_id, '_bb_event_datetime', true);
	$venue        = (string) get_post_meta($event_id, '_bb_event_venue', true);
	$audience     = (string) (get_post_meta($event_id, '_bb_event_audience', true) ?: 'all');
	$price_note   = (string) get_post_meta($event_id, '_bb_event_price_note', true);
	$who_for      = (string) get_post_meta($event_id, '_bb_event_who_for', true);
	$who_not      = (string) get_post_meta($event_id, '_bb_event_who_not', true);
	$dress        = (string) get_post_meta($event_id, '_bb_event_dress_code', true);
	$require      = (string) get_post_meta($event_id, '_bb_event_requirements', true);
	$extra_desc   = (string) get_post_meta($event_id, '_bb_event_description', true);
	$hero         = get_the_post_thumbnail_url($event_id, 'full') ?: badlands_bra_asset('images/home-hero.jpg');
	$logo         = badlands_bra_asset('icons/female-body-icon.svg');
	$user_id      = get_current_user_id();
	$approved     = $user_id ? badlands_bra_is_member_approved($user_id) : false;
	$ticket       = $user_id ? badlands_bra_get_user_eticket_for_event($user_id, $event_id) : null;
	$members_only = $audience === 'members';
	$can_act      = $user_id > 0 && (!$members_only || $approved);
	$starts_iso    = badlands_bra_event_starts_at_iso($event_id);
	$show_count    = $starts_iso !== '';
	$count_live    = badlands_bra_event_has_countdown($event_id);
	$count_parts   = ['days' => '00', 'hours' => '00', 'mins' => '00', 'secs' => '00'];
	if ($count_live) {
		$remain = max(0, strtotime($starts_iso) - time());
		$count_parts = [
			'days'  => str_pad((string) intdiv($remain, 86400), 2, '0', STR_PAD_LEFT),
			'hours' => str_pad((string) intdiv($remain % 86400, 3600), 2, '0', STR_PAD_LEFT),
			'mins'  => str_pad((string) intdiv($remain % 3600, 60), 2, '0', STR_PAD_LEFT),
			'secs'  => str_pad((string) ($remain % 60), 2, '0', STR_PAD_LEFT),
		];
	}
	$apply_url     = badlands_bra_page_url('apply');
	$signin_url    = badlands_bra_page_url('sign-in');
	$default_price = $members_only
		? __('Members only — confirm attendance for your e-ticket', 'badlands-bra')
		: __('Invitation + $97 single-night admission', 'badlands-bra');
	?>
	<div class="landing bb-event-single">
		<section class="bb-event-hero">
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
					<?php echo esc_html($members_only ? __('Members only', 'badlands-bra') : __('Invitation night', 'badlands-bra')); ?>
				</p>
				<h1><?php the_title(); ?></h1>
				<?php if ($subtitle !== '') : ?>
					<p class="bb-event-hero__tagline"><?php echo esc_html($subtitle); ?></p>
				<?php endif; ?>

				<?php if ($show_count) : ?>
					<div
						class="bb-countdown<?php echo $count_live ? ' is-live' : ' is-done'; ?>"
						data-bb-countdown
						data-ends="<?php echo esc_attr($starts_iso); ?>"
					>
						<p class="bb-countdown__label"<?php echo $count_live ? '' : ' hidden'; ?>>
							<?php esc_html_e('Night begins in', 'badlands-bra'); ?>
						</p>
						<div class="bb-countdown__grid" role="timer" aria-live="polite" aria-atomic="true"<?php echo $count_live ? '' : ' hidden'; ?>>
							<div class="bb-countdown__cell">
								<span class="bb-countdown__value" data-days><?php echo esc_html($count_parts['days']); ?></span>
								<span class="bb-countdown__unit"><?php esc_html_e('days', 'badlands-bra'); ?></span>
							</div>
							<div class="bb-countdown__cell">
								<span class="bb-countdown__value" data-hours><?php echo esc_html($count_parts['hours']); ?></span>
								<span class="bb-countdown__unit"><?php esc_html_e('hrs', 'badlands-bra'); ?></span>
							</div>
							<div class="bb-countdown__cell">
								<span class="bb-countdown__value" data-mins><?php echo esc_html($count_parts['mins']); ?></span>
								<span class="bb-countdown__unit"><?php esc_html_e('min', 'badlands-bra'); ?></span>
							</div>
							<div class="bb-countdown__cell">
								<span class="bb-countdown__value" data-secs><?php echo esc_html($count_parts['secs']); ?></span>
								<span class="bb-countdown__unit"><?php esc_html_e('sec', 'badlands-bra'); ?></span>
							</div>
						</div>
						<p class="bb-countdown__done" data-done<?php echo $count_live ? ' hidden' : ''; ?>>
							<?php esc_html_e('This night is underway — or just passed.', 'badlands-bra'); ?>
						</p>
					</div>
				<?php endif; ?>

				<div class="bb-event-hero__ctas">
					<?php if (!$members_only) : ?>
						<a class="home-btn home-btn--primary" href="<?php echo esc_url($apply_url); ?>">
							<?php esc_html_e('Apply for an invitation', 'badlands-bra'); ?>
						</a>
						<?php if (!$user_id) : ?>
							<a class="home-btn home-btn--ghost" href="<?php echo esc_url($signin_url); ?>">
								<?php esc_html_e('Sign in', 'badlands-bra'); ?>
							</a>
						<?php else : ?>
							<a class="home-btn home-btn--ghost" href="#bb-attendance">
								<?php esc_html_e('Confirm attendance', 'badlands-bra'); ?>
							</a>
						<?php endif; ?>
					<?php elseif (!$user_id) : ?>
						<a class="home-btn home-btn--primary" href="<?php echo esc_url($signin_url); ?>">
							<?php esc_html_e('Sign in', 'badlands-bra'); ?>
						</a>
					<?php else : ?>
						<a class="home-btn home-btn--primary" href="#bb-attendance">
							<?php esc_html_e('Confirm attendance', 'badlands-bra'); ?>
						</a>
					<?php endif; ?>
				</div>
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
					<span class="bb-event-fact__label"><?php esc_html_e('Admission', 'badlands-bra'); ?></span>
					<span class="bb-event-fact__value"><?php echo esc_html($price_note !== '' ? $price_note : $default_price); ?></span>
				</div>
			</div>
		</div>

		<div class="home-section__inner bb-event-body">
			<?php if (!empty($_GET['bb_confirmed'])) : ?>
				<div class="bb-dash-banner" role="status">
					<strong><?php esc_html_e('Attendance confirmed', 'badlands-bra'); ?></strong>
					<span><?php esc_html_e('Download your e-ticket below and bring the code to the door.', 'badlands-bra'); ?></span>
				</div>
			<?php endif; ?>

			<section class="bb-event-block bb-event-block--about home-reveal">
				<h2><?php esc_html_e('About this night', 'badlands-bra'); ?></h2>
				<?php if (get_the_content()) : ?>
					<div class="home-prose"><?php the_content(); ?></div>
				<?php elseif ($extra_desc !== '') : ?>
					<div class="home-prose"><p><?php echo nl2br(esc_html($extra_desc)); ?></p></div>
				<?php else : ?>
					<p class="bb-dash-muted"><?php esc_html_e('Description coming soon — William will fill this immersive-event boilerplate.', 'badlands-bra'); ?></p>
				<?php endif; ?>
			</section>

			<section class="bb-event-split home-reveal" aria-label="<?php esc_attr_e('Fit for the room', 'badlands-bra'); ?>">
				<div class="bb-event-split__col">
					<h2><?php esc_html_e('Who this is for', 'badlands-bra'); ?></h2>
					<?php if ($who_for !== '') : ?>
						<p><?php echo nl2br(esc_html($who_for)); ?></p>
					<?php else : ?>
						<p class="bb-dash-muted"><?php esc_html_e('Blank — add who this night is for.', 'badlands-bra'); ?></p>
					<?php endif; ?>
				</div>
				<div class="bb-event-split__col bb-event-split__col--muted">
					<h2><?php esc_html_e('Who this is not for', 'badlands-bra'); ?></h2>
					<?php if ($who_not !== '') : ?>
						<p><?php echo nl2br(esc_html($who_not)); ?></p>
					<?php else : ?>
						<p class="bb-dash-muted"><?php esc_html_e('Blank — add who should not apply for this night.', 'badlands-bra'); ?></p>
					<?php endif; ?>
				</div>
			</section>

			<section class="bb-event-split bb-event-split--compact home-reveal">
				<div class="bb-event-split__col">
					<h2><?php esc_html_e('Dress code', 'badlands-bra'); ?></h2>
					<?php if ($dress !== '') : ?>
						<p><?php echo nl2br(esc_html($dress)); ?></p>
					<?php else : ?>
						<p class="bb-dash-muted"><?php esc_html_e('Dress code TBD.', 'badlands-bra'); ?></p>
					<?php endif; ?>
				</div>
				<div class="bb-event-split__col">
					<h2><?php esc_html_e('Requirements', 'badlands-bra'); ?></h2>
					<?php if ($require !== '') : ?>
						<p><?php echo nl2br(esc_html($require)); ?></p>
					<?php else : ?>
						<p class="bb-dash-muted"><?php esc_html_e('Immersive requirements TBD — consent, honesty, and room standards always apply.', 'badlands-bra'); ?></p>
					<?php endif; ?>
				</div>
			</section>

			<section class="bb-dash-panel bb-event-rsvp home-reveal" id="bb-attendance">
				<h2><?php esc_html_e('Confirm attendance & e-ticket', 'badlands-bra'); ?></h2>

				<?php if (!$user_id) : ?>
					<p><?php esc_html_e('Sign in to confirm attendance or download your e-ticket.', 'badlands-bra'); ?></p>
					<a class="home-btn home-btn--primary" href="<?php echo esc_url($signin_url); ?>"><?php esc_html_e('Sign in', 'badlands-bra'); ?></a>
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
					<a class="home-btn home-btn--ghost" href="<?php echo esc_url(badlands_bra_my_account_url('membership')); ?>"><?php esc_html_e('Check membership status', 'badlands-bra'); ?></a>
				<?php else : ?>
					<?php if ($ticket && get_post_meta($ticket->ID, '_bb_attendance', true) === 'confirmed') : ?>
						<p><?php esc_html_e('You are confirmed for this night.', 'badlands-bra'); ?></p>
					<?php else : ?>
						<p><?php esc_html_e('Confirm you are coming, then download your e-ticket.', 'badlands-bra'); ?></p>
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
		</div>
	</div>
	<?php
endwhile;

get_footer();
