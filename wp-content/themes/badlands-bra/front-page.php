<?php
/**
 * Front page — Nuxt app/pages/index.vue
 */
get_header();

$apply_url = badlands_bra_page_url('apply');
$signin_url = badlands_bra_page_url('sign-in');
$gatherings = badlands_bra_upcoming_gatherings();
$hero = badlands_bra_asset('images/home-hero.jpg');
$logo = badlands_bra_asset('icons/female-body-icon.svg');
?>
<div>
	<section class="home-hero">
		<div class="home-hero__media">
			<img
				src="<?php echo esc_url($hero); ?>"
				alt="<?php echo esc_attr(get_bloginfo('name') . ' — illustrated members at a private gathering'); ?>"
				width="1920"
				height="1080"
			>
			<div class="home-hero__veil" aria-hidden="true"></div>
		</div>
		<div class="home-hero__content">
			<p class="home-hero__brand">
				<img
					src="<?php echo esc_url($logo); ?>"
					alt="<?php echo esc_attr(get_bloginfo('name')); ?>"
					class="home-hero__logo"
					width="40"
					height="59"
				>
			</p>
			<h1 class="home-hero__headline">
				<?php esc_html_e('Private membership for people who live ENM with intention.', 'badlands-bra'); ?>
			</h1>
			<p class="home-hero__support">
				<?php esc_html_e('Apply for Bras & Draws — a small private gathering, an intimate party. Private gathering tickets are $97 each, or join for $1,000 / 12 months. Exact location after purchase. William approves members-only access.', 'badlands-bra'); ?>
			</p>
			<div class="home-hero__ctas">
				<a class="home-btn home-btn--primary" href="<?php echo esc_url($apply_url); ?>">
					<?php esc_html_e('Apply for Bras & Draws', 'badlands-bra'); ?>
				</a>
				<a class="home-btn home-btn--ghost" href="<?php echo esc_url($signin_url); ?>">
					<?php esc_html_e('Sign in', 'badlands-bra'); ?>
				</a>
			</div>
		</div>
	</section>

	<section class="home-section">
		<div class="home-section__inner home-reveal">
			<h2 class="home-section__title"><?php esc_html_e('Who this is for — and who it is not', 'badlands-bra'); ?></h2>
			<p class="home-section__lede"><?php esc_html_e('Badlands Bra is selective on purpose. Read both sides before you apply.', 'badlands-bra'); ?></p>
			<div class="home-accordion" data-home-accordion>
				<details class="home-accordion__item" open>
					<summary>
						<span class="home-accordion__label"><?php esc_html_e('Who this is for', 'badlands-bra'); ?></span>
						<span class="home-accordion__hint"><?php esc_html_e('Clarity & consent', 'badlands-bra'); ?></span>
						<span class="home-accordion__icon" aria-hidden="true"></span>
					</summary>
					<div class="home-accordion__body">
						<ul class="home-list">
							<li><?php esc_html_e('Adults exploring ethical non-monogamy with clarity and consent', 'badlands-bra'); ?></li>
							<li><?php esc_html_e('Women who want a private, curated ENM social circle', 'badlands-bra'); ?></li>
							<li><?php esc_html_e('A small number of men who communicate directly and respect the room', 'badlands-bra'); ?></li>
							<li><?php esc_html_e('People who say what they mean and follow through', 'badlands-bra'); ?></li>
							<li><?php esc_html_e('Newcomers ready to learn the culture without performing for attention', 'badlands-bra'); ?></li>
						</ul>
					</div>
				</details>
				<details class="home-accordion__item">
					<summary>
						<span class="home-accordion__label"><?php esc_html_e('Who this is not for', 'badlands-bra'); ?></span>
						<span class="home-accordion__hint"><?php esc_html_e('Read before you apply', 'badlands-bra'); ?></span>
						<span class="home-accordion__icon" aria-hidden="true"></span>
					</summary>
					<div class="home-accordion__body">
						<ul class="home-list home-list--muted">
							<li><?php esc_html_e('Anyone under 21', 'badlands-bra'); ?></li>
							<li><?php esc_html_e('People seeking a public dating app energy or endless swipe culture', 'badlands-bra'); ?></li>
							<li><?php esc_html_e('Those who treat ENM as a loophole for dishonesty or pressure', 'badlands-bra'); ?></li>
							<li><?php esc_html_e('Drama, entitlement, or boundary-testing as a personality', 'badlands-bra'); ?></li>
							<li><?php esc_html_e('Anyone unwilling to follow dress code, consent, and club rules', 'badlands-bra'); ?></li>
						</ul>
					</div>
				</details>
			</div>
		</div>
	</section>

	<section class="home-section">
		<div class="home-section__inner home-reveal">
			<h2 class="home-section__title"><?php esc_html_e('What is Badlands Bra', 'badlands-bra'); ?></h2>
			<div class="home-prose">
				<p><?php esc_html_e('Badlands Bra is a private membership club and social network built for the ENM lifestyle — closer to a members’ room than an open platform. Admission is reviewed for intent, not volume.', 'badlands-bra'); ?></p>
				<p><?php esc_html_e('After you apply, we send account details by phone or email. From there you can browse events, show up prepared, and move at the pace the community requires.', 'badlands-bra'); ?></p>
			</div>
		</div>
	</section>

	<section class="home-section">
		<div class="home-section__inner home-reveal">
			<h2 class="home-section__title"><?php esc_html_e('What you get when you join', 'badlands-bra'); ?></h2>
			<p class="home-section__lede"><?php esc_html_e('Membership is access with standards — not a feed of strangers.', 'badlands-bra'); ?></p>
			<div class="home-benefits">
				<div class="home-benefit">
					<h3><?php esc_html_e('Event access', 'badlands-bra'); ?></h3>
					<p><?php esc_html_e('Browse gatherings after application, then attend with clear expectations around dress, conduct, and consent.', 'badlands-bra'); ?></p>
				</div>
				<div class="home-benefit">
					<h3><?php esc_html_e('Private social space', 'badlands-bra'); ?></h3>
					<p><?php esc_html_e('Messaging, profiles, calendar, and member activities inside a closed circle — not a public marketplace.', 'badlands-bra'); ?></p>
				</div>
				<div class="home-benefit">
					<h3><?php esc_html_e('Admission that means something', 'badlands-bra'); ?></h3>
					<p><?php esc_html_e('Intent questions and review keep the room aligned. Account details are delivered personally by phone or email.', 'badlands-bra'); ?></p>
				</div>
			</div>
		</div>
	</section>

	<section class="home-section home-section--nights" id="gatherings">
		<div class="home-section__inner home-reveal">
			<header class="home-nights-intro">
				<p class="home-eyebrow"><?php esc_html_e('On the calendar', 'badlands-bra'); ?></p>
				<h2 class="home-section__title"><?php esc_html_e('Gatherings, dress code & club rules', 'badlands-bra'); ?></h2>
				<p class="home-section__lede"><?php esc_html_e('How nights run. Specific dates land in your account after admission details arrive.', 'badlands-bra'); ?></p>
			</header>

			<?php
			$featured_gathering = $gatherings[0] ?? null;
			$other_gatherings = array_slice($gatherings, 1);
			?>

			<div class="home-gatherings">
				<div class="home-block-kicker">
					<span aria-hidden="true">01</span>
					<span><?php esc_html_e('Upcoming gatherings', 'badlands-bra'); ?></span>
				</div>
				<p class="home-block-note"><?php esc_html_e('Browse the rooms first. Exact times and addresses stay private until after purchase.', 'badlands-bra'); ?></p>

				<div class="home-gatherings__board">
					<?php if ($featured_gathering) : ?>
						<article class="home-event-lead">
							<p class="home-event-lead__eyebrow">
								<span><?php esc_html_e('Featured night', 'badlands-bra'); ?></span>
								<span aria-hidden="true">·</span>
								<span><?php echo esc_html(badlands_bra_gathering_audience_label($featured_gathering['audience'])); ?></span>
							</p>
							<h3 class="home-event-lead__title"><?php echo esc_html($featured_gathering['name']); ?></h3>
							<p class="home-event-lead__summary"><?php echo esc_html($featured_gathering['summary']); ?></p>
							<p class="home-event-lead__facts">
								<span><?php echo esc_html($featured_gathering['date']); ?></span>
								<span aria-hidden="true">·</span>
								<span><?php echo esc_html($featured_gathering['venue']); ?></span>
							</p>
						</article>
					<?php endif; ?>

					<?php if ($other_gatherings) : ?>
						<div class="home-event-index">
							<p class="home-event-index__label"><?php esc_html_e('Also on the calendar', 'badlands-bra'); ?></p>
							<ol class="home-event-index__list">
								<?php foreach ($other_gatherings as $index => $gathering) : ?>
									<li class="home-event-index__item">
										<span class="home-event-index__num" aria-hidden="true"><?php echo esc_html(str_pad((string) ($index + 2), 2, '0', STR_PAD_LEFT)); ?></span>
										<h4 class="home-event-index__title"><?php echo esc_html($gathering['name']); ?></h4>
										<p class="home-event-index__facts">
											<span><?php echo esc_html($gathering['date']); ?></span>
											<span aria-hidden="true">·</span>
											<span><?php echo esc_html($gathering['venue']); ?></span>
										</p>
									</li>
								<?php endforeach; ?>
							</ol>
						</div>
					<?php endif; ?>
				</div>
			</div>

			<div class="home-standards" data-home-standards>
				<div class="home-standards__intro">
					<div class="home-block-kicker">
						<span aria-hidden="true">02</span>
						<span><?php esc_html_e('Dress code & club rules', 'badlands-bra'); ?></span>
					</div>
					<p class="home-block-note"><?php esc_html_e('Pick a lane, then open the panels that apply to you. These are non-negotiable.', 'badlands-bra'); ?></p>
				</div>

				<div class="home-standards__shell">
					<div class="home-tabs" role="tablist" aria-label="<?php esc_attr_e('Dress code and club rules', 'badlands-bra'); ?>">
						<button
							type="button"
							class="home-tabs__btn is-active"
							role="tab"
							id="home-tab-dress"
							aria-selected="true"
							aria-controls="home-panel-dress"
							data-home-tab="dress"
						>
							<?php esc_html_e('Dress code', 'badlands-bra'); ?>
						</button>
						<button
							type="button"
							class="home-tabs__btn"
							role="tab"
							id="home-tab-rules"
							aria-selected="false"
							aria-controls="home-panel-rules"
							data-home-tab="rules"
							tabindex="-1"
						>
							<?php esc_html_e('Club rules', 'badlands-bra'); ?>
						</button>
					</div>

					<div
						class="home-tab-panel is-active"
						id="home-panel-dress"
						role="tabpanel"
						aria-labelledby="home-tab-dress"
						data-home-panel="dress"
					>
						<div class="home-accordion" data-home-accordion>
							<details class="home-accordion__item" open>
								<summary>
									<span class="home-accordion__label"><?php esc_html_e('For her', 'badlands-bra'); ?></span>
									<span class="home-accordion__hint"><?php esc_html_e('Crops, micro, pink energy', 'badlands-bra'); ?></span>
									<span class="home-accordion__icon" aria-hidden="true"></span>
								</summary>
								<div class="home-accordion__body">
									<ul class="home-list">
										<li><?php esc_html_e('Brandy Melville cropped sweaters', 'badlands-bra'); ?></li>
										<li><?php esc_html_e('Truly Madly Deeply flower crop top', 'badlands-bra'); ?></li>
										<li><?php esc_html_e('EXPRESS: white crop top', 'badlands-bra'); ?></li>
										<li><?php esc_html_e("LEVI's: micro shorts", 'badlands-bra'); ?></li>
										<li><?php esc_html_e("PINK Victoria's Secret bras (animal print — zebra or leopard) and any color of panties from Victoria's Secret", 'badlands-bra'); ?></li>
										<li><?php esc_html_e('Navel pierced on belly button', 'badlands-bra'); ?></li>
										<li><?php esc_html_e('Sweatpants: Nike or Champion', 'badlands-bra'); ?></li>
										<li><?php esc_html_e('LOVE PINK booty shorts', 'badlands-bra'); ?></li>
										<li><?php esc_html_e('Business casual', 'badlands-bra'); ?></li>
									</ul>
								</div>
							</details>
							<details class="home-accordion__item">
								<summary>
									<span class="home-accordion__label"><?php esc_html_e('For him', 'badlands-bra'); ?></span>
									<span class="home-accordion__hint"><?php esc_html_e('Show up sharp', 'badlands-bra'); ?></span>
									<span class="home-accordion__icon" aria-hidden="true"></span>
								</summary>
								<div class="home-accordion__body">
									<ul class="home-list">
										<li><?php esc_html_e('Come your best all the time.', 'badlands-bra'); ?></li>
									</ul>
								</div>
							</details>
						</div>
					</div>

					<div
						class="home-tab-panel"
						id="home-panel-rules"
						role="tabpanel"
						aria-labelledby="home-tab-rules"
						data-home-panel="rules"
						hidden
					>
						<div class="home-accordion" data-home-accordion>
							<details class="home-accordion__item" open>
								<summary>
									<span class="home-accordion__label"><?php esc_html_e('For her', 'badlands-bra'); ?></span>
									<span class="home-accordion__hint"><?php esc_html_e('Presence, clarity, no fluff', 'badlands-bra'); ?></span>
									<span class="home-accordion__icon" aria-hidden="true"></span>
								</summary>
								<div class="home-accordion__body">
									<ul class="home-list">
										<li><?php esc_html_e('Must come dressed very sexy and very sexually bonafide.', 'badlands-bra'); ?></li>
										<li><?php esc_html_e('Platonic friendships are banned.', 'badlands-bra'); ?></li>
										<li><?php esc_html_e('You can get to know the host that runs the program and the other people that join — just do not waste time.', 'badlands-bra'); ?></li>
										<li><?php esc_html_e('You are not pressured to do anything you do not want to do. Simply say yes or no — not maybe, not “I am not sure.”', 'badlands-bra'); ?></li>
									</ul>
								</div>
							</details>
							<details class="home-accordion__item">
								<summary>
									<span class="home-accordion__label"><?php esc_html_e('For him', 'badlands-bra'); ?></span>
									<span class="home-accordion__hint"><?php esc_html_e('Rare seats, high bar', 'badlands-bra'); ?></span>
									<span class="home-accordion__icon" aria-hidden="true"></span>
								</summary>
								<div class="home-accordion__body">
									<ul class="home-list">
										<li><?php esc_html_e('2 males can join one time, every 2 years. They have to bring sexy, real women who are willing to highly engage in sexual chemistry between each other in the near future.', 'badlands-bra'); ?></li>
										<li><?php esc_html_e('Do not push anyone to like you, or get mad / flip out of character because they said no to this relationship.', 'badlands-bra'); ?></li>
										<li><?php esc_html_e('Not willing to comply with these rules will immediately get you blocked and have to leave for good.', 'badlands-bra'); ?></li>
									</ul>
								</div>
							</details>
							<details class="home-accordion__item">
								<summary>
									<span class="home-accordion__label"><?php esc_html_e('For everyone', 'badlands-bra'); ?></span>
									<span class="home-accordion__hint"><?php esc_html_e('Radical honesty', 'badlands-bra'); ?></span>
									<span class="home-accordion__icon" aria-hidden="true"></span>
								</summary>
								<div class="home-accordion__body">
									<ul class="home-list">
										<li><?php esc_html_e('Radical honesty is a requirement (no exceptions). Fail to do so and you will get blocked or have to leave for good.', 'badlands-bra'); ?></li>
									</ul>
								</div>
							</details>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>

	<section class="home-section">
		<div class="home-section__inner home-reveal">
			<h2 class="home-section__title"><?php esc_html_e('Application process & where to get started', 'badlands-bra'); ?></h2>
			<p class="home-section__lede"><?php esc_html_e('One path in. No public event browsing before you apply.', 'badlands-bra'); ?></p>
			<div class="home-steps">
				<div class="home-step">
					<h3><?php esc_html_e('Apply', 'badlands-bra'); ?></h3>
					<p><?php esc_html_e('Share your name, phone, photo, and ENM intentions through admission.', 'badlands-bra'); ?></p>
				</div>
				<div class="home-step">
					<h3><?php esc_html_e('Receive details', 'badlands-bra'); ?></h3>
					<p><?php esc_html_e('Account credentials are sent to you by phone or email after review.', 'badlands-bra'); ?></p>
				</div>
				<div class="home-step">
					<h3><?php esc_html_e('Browse events', 'badlands-bra'); ?></h3>
					<p><?php esc_html_e('Once applied, browse gatherings and prepare for the room.', 'badlands-bra'); ?></p>
				</div>
				<div class="home-step">
					<h3><?php esc_html_e('Sign in', 'badlands-bra'); ?></h3>
					<p><?php esc_html_e('Use the details we sent anytime you return.', 'badlands-bra'); ?></p>
				</div>
			</div>
			<div class="home-start">
				<a class="home-btn home-btn--primary" href="<?php echo esc_url($apply_url); ?>">
					<?php esc_html_e('Start your application', 'badlands-bra'); ?>
				</a>
				<p class="home-start__note">
					<?php esc_html_e('Already applied? Sign in with the account details we sent, then open Events.', 'badlands-bra'); ?>
				</p>
			</div>
		</div>
	</section>
</div>
<?php
get_footer();
