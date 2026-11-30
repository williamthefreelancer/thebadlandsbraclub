<?php
/**
 * House guide.
 *
 * @package BadlandsBra
 */

defined('ABSPATH') || exit;
?>
<div class="bb-dash">
	<header class="bb-dash-page-head">
		<p class="bb-dash-kicker"><?php esc_html_e('House guide', 'badlands-bra'); ?></p>
		<h1><?php esc_html_e('How the room works', 'badlands-bra'); ?></h1>
		<p class="bb-dash-lede"><?php esc_html_e('Consent, radical honesty, dress code, and privacy — the standards that keep Badlands Bra private.', 'badlands-bra'); ?></p>
	</header>

	<section class="bb-dash-section">
		<div class="bb-dash-section__head">
			<h2><?php esc_html_e('Core standards', 'badlands-bra'); ?></h2>
		</div>
		<ul class="home-list">
			<li><?php esc_html_e('Ask, listen, and accept “no” without negotiation.', 'badlands-bra'); ?></li>
			<li><?php esc_html_e('Say what you mean — especially about desire, boundaries, and agreements.', 'badlands-bra'); ?></li>
			<li><?php esc_html_e('Follow the dress code for each gathering.', 'badlands-bra'); ?></li>
			<li><?php esc_html_e('Protect privacy: no unsolicited photos, no outing members.', 'badlands-bra'); ?></li>
			<li><?php esc_html_e('Hosts set the floor. If asked to pause or leave, do it cleanly.', 'badlands-bra'); ?></li>
		</ul>
	</section>

	<section class="bb-dash-section bb-dash-section--quiet">
		<div class="bb-dash-section__head">
			<h2><?php esc_html_e('Policies', 'badlands-bra'); ?></h2>
		</div>
		<p class="bb-dash-muted"><?php esc_html_e('Guests require a member invitation and admission review. Membership can be paused or ended if house standards are broken.', 'badlands-bra'); ?></p>
		<div class="bb-dash-hero__actions">
			<a class="home-btn home-btn--ghost" href="<?php echo esc_url(badlands_bra_my_account_url('help')); ?>">
				<?php esc_html_e('Need help?', 'badlands-bra'); ?>
			</a>
		</div>
	</section>
</div>
