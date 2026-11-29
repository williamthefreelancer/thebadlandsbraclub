<?php
/**
 * Template Name: Apply
 * Description: Admission intelligence attendee application (Basic → Profile → Intent).
 */
get_header('auth');

$signin_url = badlands_bra_page_url('sign-in');
$notice     = '';
$error      = '';
$gatherings = badlands_bra_upcoming_gatherings();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['badlands_apply_nonce'])) {
	if (!wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['badlands_apply_nonce'])), 'badlands_apply')) {
		$error = __('Your session expired. Please try again.', 'badlands-bra');
	} else {
		$result = badlands_bra_handle_application_submit($_POST, $_FILES);
		if (is_wp_error($result)) {
			$error = $result->get_error_message();
		} else {
			$notice = __('Admission intelligence received your application. Account details will be sent by phone or email after review.', 'badlands-bra');
		}
	}
}
?>
<div class="auth-shell">
	<div class="auth-shell__inner">
		<div class="auth-card auth-card--apply">
			<a class="auth-card__brand" href="<?php echo esc_url(home_url('/')); ?>"><?php echo esc_html(get_bloginfo('name')); ?></a>
			<p class="auth-card__tag"><?php esc_html_e('Admission intelligence · private ENM membership', 'badlands-bra'); ?></p>

			<?php if ($notice) : ?>
				<h1><?php esc_html_e('Application received', 'badlands-bra'); ?></h1>
				<p class="lede"><?php echo esc_html($notice); ?></p>
				<div class="bb-actions">
					<a class="home-btn home-btn--primary" href="<?php echo esc_url($signin_url); ?>"><?php esc_html_e('Sign in', 'badlands-bra'); ?></a>
					<a class="home-btn home-btn--ghost" href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('Back home', 'badlands-bra'); ?></a>
				</div>
			<?php else : ?>
				<h1><?php esc_html_e('Apply for admission', 'badlands-bra'); ?></h1>
				<p class="lede"><?php esc_html_e('Three short steps for admission intelligence. We review for intent — then send account details by phone or email so you can browse gatherings.', 'badlands-bra'); ?></p>

				<?php if ($error) : ?>
					<p class="bb-form-error" role="alert"><?php echo esc_html($error); ?></p>
				<?php endif; ?>

				<ol class="bb-steps" aria-label="<?php esc_attr_e('Application steps', 'badlands-bra'); ?>">
					<li class="bb-steps__item is-active" data-step-indicator="1">
						<span class="bb-steps__num">1</span>
						<span class="bb-steps__label"><?php esc_html_e('Basic', 'badlands-bra'); ?></span>
					</li>
					<li class="bb-steps__item" data-step-indicator="2">
						<span class="bb-steps__num">2</span>
						<span class="bb-steps__label"><?php esc_html_e('Profile', 'badlands-bra'); ?></span>
					</li>
					<li class="bb-steps__item" data-step-indicator="3">
						<span class="bb-steps__num">3</span>
						<span class="bb-steps__label"><?php esc_html_e('Intent', 'badlands-bra'); ?></span>
					</li>
				</ol>

				<form
					id="bb-apply-form"
					class="bb-apply-form"
					method="post"
					enctype="multipart/form-data"
					novalidate
					data-current-step="1"
				>
					<?php wp_nonce_field('badlands_apply', 'badlands_apply_nonce'); ?>

					<section class="bb-step is-active" data-step="1" aria-labelledby="bb-step-basic-title">
						<div class="bb-step__head">
							<p class="bb-step__eyebrow"><?php esc_html_e('Step 1 of 3 · Admission intelligence', 'badlands-bra'); ?></p>
							<h2 id="bb-step-basic-title"><?php esc_html_e('Basic', 'badlands-bra'); ?></h2>
							<p class="bb-step__lede"><?php esc_html_e('How we reach you after review. Account credentials only go to the contact you confirm here.', 'badlands-bra'); ?></p>
						</div>

						<div class="bb-field">
							<label for="full_name"><?php esc_html_e('Full name', 'badlands-bra'); ?></label>
							<input id="full_name" name="full_name" type="text" required autocomplete="name" placeholder="<?php esc_attr_e('Name as you want it known in the room', 'badlands-bra'); ?>">
						</div>

						<div class="bb-field-row">
							<div class="bb-field">
								<label for="email"><?php esc_html_e('Email', 'badlands-bra'); ?></label>
								<input id="email" name="email" type="email" required autocomplete="email" placeholder="<?php esc_attr_e('you@email.com', 'badlands-bra'); ?>">
							</div>
							<div class="bb-field">
								<label for="phone"><?php esc_html_e('Phone', 'badlands-bra'); ?></label>
								<input id="phone" name="phone" type="tel" required autocomplete="tel" placeholder="<?php esc_attr_e('Mobile number', 'badlands-bra'); ?>">
							</div>
						</div>

						<div class="bb-field">
							<label for="preferred_contact"><?php esc_html_e('Preferred channel for account details', 'badlands-bra'); ?></label>
							<select id="preferred_contact" name="preferred_contact" required>
								<option value=""><?php esc_html_e('Select one', 'badlands-bra'); ?></option>
								<option value="phone"><?php esc_html_e('Phone', 'badlands-bra'); ?></option>
								<option value="email"><?php esc_html_e('Email', 'badlands-bra'); ?></option>
								<option value="either"><?php esc_html_e('Either is fine', 'badlands-bra'); ?></option>
							</select>
						</div>

						<div class="bb-field bb-field--check">
							<label>
								<input type="checkbox" name="age_confirm" value="1" required>
								<span><?php esc_html_e('I confirm I am 21 or older.', 'badlands-bra'); ?></span>
							</label>
						</div>

						<div class="bb-actions bb-actions--step">
							<button class="home-btn home-btn--primary" type="button" data-next-step><?php esc_html_e('Continue to Profile', 'badlands-bra'); ?></button>
						</div>
					</section>

					<section class="bb-step" data-step="2" hidden aria-labelledby="bb-step-profile-title">
						<div class="bb-step__head">
							<p class="bb-step__eyebrow"><?php esc_html_e('Step 2 of 3 · Admission intelligence', 'badlands-bra'); ?></p>
							<h2 id="bb-step-profile-title"><?php esc_html_e('Profile', 'badlands-bra'); ?></h2>
							<p class="bb-step__lede"><?php esc_html_e('Who you are in the circle. Admission intelligence uses this to place you honestly in the room.', 'badlands-bra'); ?></p>
						</div>

						<div class="bb-field">
							<label for="photo"><?php esc_html_e('Profile photo', 'badlands-bra'); ?></label>
							<input id="photo" name="photo" type="file" accept="image/*" required>
							<p class="bb-field__hint"><?php esc_html_e('A clear, recent photo of you — not a logo, couple crop, or heavily filtered face.', 'badlands-bra'); ?></p>
						</div>

						<div class="bb-field-row">
							<div class="bb-field">
								<label for="gender_presentation"><?php esc_html_e('How you show up', 'badlands-bra'); ?></label>
								<select id="gender_presentation" name="gender_presentation" required>
									<option value=""><?php esc_html_e('Select one', 'badlands-bra'); ?></option>
									<option value="woman"><?php esc_html_e('Woman', 'badlands-bra'); ?></option>
									<option value="man"><?php esc_html_e('Man', 'badlands-bra'); ?></option>
									<option value="nonbinary"><?php esc_html_e('Non-binary / another way', 'badlands-bra'); ?></option>
								</select>
							</div>
							<div class="bb-field">
								<label for="city_region"><?php esc_html_e('City / region', 'badlands-bra'); ?></label>
								<input id="city_region" name="city_region" type="text" required placeholder="<?php esc_attr_e('Where you are based', 'badlands-bra'); ?>">
							</div>
						</div>

						<div class="bb-field">
							<label for="enm_experience"><?php esc_html_e('ENM experience', 'badlands-bra'); ?></label>
							<select id="enm_experience" name="enm_experience" required>
								<option value=""><?php esc_html_e('Select one', 'badlands-bra'); ?></option>
								<option value="new"><?php esc_html_e('New — ready to learn the culture', 'badlands-bra'); ?></option>
								<option value="exploring"><?php esc_html_e('Exploring — some experience, building clarity', 'badlands-bra'); ?></option>
								<option value="practiced"><?php esc_html_e('Practiced — clear agreements and follow-through', 'badlands-bra'); ?></option>
							</select>
						</div>

						<div class="bb-field">
							<label for="relationship_context"><?php esc_html_e('Relationship context', 'badlands-bra'); ?></label>
							<select id="relationship_context" name="relationship_context" required>
								<option value=""><?php esc_html_e('Select one', 'badlands-bra'); ?></option>
								<option value="single"><?php esc_html_e('Single', 'badlands-bra'); ?></option>
								<option value="partnered_open"><?php esc_html_e('Partnered / open with agreements', 'badlands-bra'); ?></option>
								<option value="partnered_exploring"><?php esc_html_e('Partnered / exploring together', 'badlands-bra'); ?></option>
								<option value="other"><?php esc_html_e('Another arrangement — I’ll explain in Intent', 'badlands-bra'); ?></option>
							</select>
						</div>

						<div class="bb-actions bb-actions--step">
							<button class="home-btn home-btn--ghost" type="button" data-prev-step><?php esc_html_e('Back', 'badlands-bra'); ?></button>
							<button class="home-btn home-btn--primary" type="button" data-next-step><?php esc_html_e('Continue to Intent', 'badlands-bra'); ?></button>
						</div>
					</section>

					<section class="bb-step" data-step="3" hidden aria-labelledby="bb-step-intent-title">
						<div class="bb-step__head">
							<p class="bb-step__eyebrow"><?php esc_html_e('Step 3 of 3 · Admission intelligence', 'badlands-bra'); ?></p>
							<h2 id="bb-step-intent-title"><?php esc_html_e('Intent', 'badlands-bra'); ?></h2>
							<p class="bb-step__lede"><?php esc_html_e('Admission is reviewed for intent, not volume. Say what you mean — radical honesty is a requirement.', 'badlands-bra'); ?></p>
						</div>

						<div class="bb-field">
							<label for="enm_intentions"><?php esc_html_e('ENM intentions', 'badlands-bra'); ?></label>
							<textarea id="enm_intentions" name="enm_intentions" required placeholder="<?php esc_attr_e('What are you looking for here — connection, gatherings, chemistry, community? Be specific.', 'badlands-bra'); ?>"></textarea>
						</div>

						<div class="bb-field">
							<label for="say_what_you_mean"><?php esc_html_e('Say what you mean', 'badlands-bra'); ?></label>
							<textarea id="say_what_you_mean" name="say_what_you_mean" required placeholder="<?php esc_attr_e('How do you practice radical honesty when desire, boundaries, or a “no” show up?', 'badlands-bra'); ?>"></textarea>
						</div>

						<fieldset class="bb-field bb-field--set">
							<legend><?php esc_html_e('Gatherings you are drawn to', 'badlands-bra'); ?></legend>
							<p class="bb-field__hint"><?php esc_html_e('Optional. Helps admission intelligence match you to the right nights.', 'badlands-bra'); ?></p>
							<div class="bb-check-grid">
								<?php foreach ($gatherings as $gathering) : ?>
									<label class="bb-check">
										<input type="checkbox" name="gathering_interest[]" value="<?php echo esc_attr($gathering['id']); ?>">
										<span><?php echo esc_html($gathering['name']); ?></span>
									</label>
								<?php endforeach; ?>
							</div>
						</fieldset>

						<div class="bb-field bb-field--check">
							<label>
								<input type="checkbox" name="rules_ack" value="1" required>
								<span><?php esc_html_e('I have read the dress code and club rules, and I will follow consent, radical honesty, and room standards.', 'badlands-bra'); ?></span>
							</label>
						</div>

						<div class="bb-actions bb-actions--step">
							<button class="home-btn home-btn--ghost" type="button" data-prev-step><?php esc_html_e('Back', 'badlands-bra'); ?></button>
							<button class="home-btn home-btn--primary" type="submit"><?php esc_html_e('Submit to admission intelligence', 'badlands-bra'); ?></button>
						</div>
					</section>
				</form>

				<p class="bb-note">
					<?php esc_html_e('Already applied?', 'badlands-bra'); ?>
					<a href="<?php echo esc_url($signin_url); ?>"><?php esc_html_e('Sign in', 'badlands-bra'); ?></a>
				</p>
			<?php endif; ?>
		</div>
	</div>
</div>
<?php
get_footer('auth');
