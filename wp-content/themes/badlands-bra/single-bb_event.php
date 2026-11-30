<?php
/**
 * Single immersive club event — boilerplate William fills in.
 */
get_header();

while (have_posts()) :
	the_post();
	$event_id    = get_the_ID();
	$subtitle    = (string) get_post_meta($event_id, '_bb_event_subtitle', true);
	$datetime    = (string) get_post_meta($event_id, '_bb_event_datetime', true);
	$venue       = (string) get_post_meta($event_id, '_bb_event_venue', true);
	$audience    = (string) (get_post_meta($event_id, '_bb_event_audience', true) ?: 'all');
	$price_note  = (string) get_post_meta($event_id, '_bb_event_price_note', true);
	$who_for     = (string) get_post_meta($event_id, '_bb_event_who_for', true);
	$who_not     = (string) get_post_meta($event_id, '_bb_event_who_not', true);
	$dress       = (string) get_post_meta($event_id, '_bb_event_dress_code', true);
	$require     = (string) get_post_meta($event_id, '_bb_event_requirements', true);
	$extra_desc  = (string) get_post_meta($event_id, '_bb_event_description', true);
	$hero        = get_the_post_thumbnail_url($event_id, 'full') ?: badlands_bra_asset('images/home-hero.jpg');
	$user_id     = get_current_user_id();
	$approved    = $user_id ? badlands_bra_is_member_approved($user_id) : false;
	$ticket      = $user_id ? badlands_bra_get_user_eticket_for_event($user_id, $event_id) : null;
	$members_only = $audience === 'members';
	$can_act      = $user_id > 0 && (!$members_only || $approved);
	?>
	<div class="landing bb-event-single">
		<section class="bb-event-hero">
			<div class="bb-event-hero__media">
				<img src="<?php echo esc_url($hero); ?>" alt="" width="1920" height="1080">
				<div class="bb-event-hero__veil" aria-hidden="true"></div>
			</div>
			<div class="bb-event-hero__content">
				<p class="bb-dash-eyebrow">
					<?php echo esc_html($members_only ? __('Members only', 'badlands-bra') : __('Invitation night', 'badlands-bra')); ?>
				</p>
				<h1><?php the_title(); ?></h1>
				<?php if ($subtitle !== '') : ?>
					<p class="bb-dash-sub"><?php echo esc_html($subtitle); ?></p>
				<?php endif; ?>
				<p class="bb-dash-next__meta">
					<?php if ($datetime !== '') : ?><span><?php echo esc_html($datetime); ?></span><?php endif; ?>
					<?php if ($venue !== '') : ?><span aria-hidden="true">·</span><span><?php echo esc_html($venue); ?></span><?php endif; ?>
				</p>
				<?php if ($price_note !== '') : ?>
					<p class="bb-dash-muted"><?php echo esc_html($price_note); ?></p>
				<?php elseif (!$members_only) : ?>
					<p class="bb-dash-muted"><?php esc_html_e('Accept invitation · $97 single-event admission', 'badlands-bra'); ?></p>
				<?php endif; ?>
			</div>
		</section>

		<div class="home-section__inner bb-event-body">
			<?php if (!empty($_GET['bb_confirmed'])) : ?>
				<div class="bb-dash-banner" role="status">
					<strong><?php esc_html_e('Attendance confirmed', 'badlands-bra'); ?></strong>
					<span><?php esc_html_e('Download your e-ticket below and bring the code to the door.', 'badlands-bra'); ?></span>
				</div>
			<?php endif; ?>

			<section class="bb-dash-panel">
				<h2><?php esc_html_e('About this night', 'badlands-bra'); ?></h2>
				<?php if (get_the_content()) : ?>
					<div class="home-prose"><?php the_content(); ?></div>
				<?php elseif ($extra_desc !== '') : ?>
					<div class="home-prose"><p><?php echo nl2br(esc_html($extra_desc)); ?></p></div>
				<?php else : ?>
					<p class="bb-dash-muted"><?php esc_html_e('Description coming soon — William will fill this immersive-event boilerplate.', 'badlands-bra'); ?></p>
				<?php endif; ?>
			</section>

			<div class="bb-dash-grid">
				<section class="bb-dash-panel">
					<h2><?php esc_html_e('Who this is for', 'badlands-bra'); ?></h2>
					<?php if ($who_for !== '') : ?>
						<p><?php echo nl2br(esc_html($who_for)); ?></p>
					<?php else : ?>
						<p class="bb-dash-muted"><?php esc_html_e('Blank — add who this night is for.', 'badlands-bra'); ?></p>
					<?php endif; ?>
				</section>
				<section class="bb-dash-panel">
					<h2><?php esc_html_e('Who this is not for', 'badlands-bra'); ?></h2>
					<?php if ($who_not !== '') : ?>
						<p><?php echo nl2br(esc_html($who_not)); ?></p>
					<?php else : ?>
						<p class="bb-dash-muted"><?php esc_html_e('Blank — add who should not apply for this night.', 'badlands-bra'); ?></p>
					<?php endif; ?>
				</section>
			</div>

			<section class="bb-dash-panel">
				<h2><?php esc_html_e('Dress code', 'badlands-bra'); ?></h2>
				<?php if ($dress !== '') : ?>
					<p><?php echo nl2br(esc_html($dress)); ?></p>
				<?php else : ?>
					<p class="bb-dash-muted"><?php esc_html_e('Dress code TBD.', 'badlands-bra'); ?></p>
				<?php endif; ?>
			</section>

			<section class="bb-dash-panel">
				<h2><?php esc_html_e('Requirements', 'badlands-bra'); ?></h2>
				<?php if ($require !== '') : ?>
					<p><?php echo nl2br(esc_html($require)); ?></p>
				<?php else : ?>
					<p class="bb-dash-muted"><?php esc_html_e('Immersive requirements TBD — consent, honesty, and room standards always apply.', 'badlands-bra'); ?></p>
				<?php endif; ?>
			</section>

			<section class="bb-dash-panel" id="bb-attendance">
				<h2><?php esc_html_e('Confirm attendance & e-ticket', 'badlands-bra'); ?></h2>

				<?php if (!$user_id) : ?>
					<p><?php esc_html_e('Sign in to confirm attendance or download your e-ticket.', 'badlands-bra'); ?></p>
					<a class="home-btn home-btn--primary" href="<?php echo esc_url(badlands_bra_page_url('sign-in')); ?>"><?php esc_html_e('Sign in', 'badlands-bra'); ?></a>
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
