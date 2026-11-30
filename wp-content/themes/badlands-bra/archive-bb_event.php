<?php
/**
 * Club events archive — blank until William publishes named nights.
 */
get_header();
?>
<div class="landing">
	<section class="home-section">
		<div class="home-section__inner">
			<p class="bb-dash-eyebrow"><?php esc_html_e('Club events', 'badlands-bra'); ?></p>
			<h1 class="home-section__title"><?php esc_html_e('Nights on the calendar', 'badlands-bra'); ?></h1>
			<p class="home-section__lede"><?php esc_html_e('Invitation nights ($97 single admission) and members-only immersive events. Titles and details are filled as each night is ready.', 'badlands-bra'); ?></p>

			<?php if (have_posts()) : ?>
				<ul class="bb-dash-cards" style="list-style:none;padding:0;margin:2rem 0 0;">
					<?php
					while (have_posts()) :
						the_post();
						$audience = (string) (get_post_meta(get_the_ID(), '_bb_event_audience', true) ?: 'all');
						$datetime = (string) get_post_meta(get_the_ID(), '_bb_event_datetime', true);
						$thumb    = get_the_post_thumbnail_url(get_the_ID(), 'large') ?: badlands_bra_asset('images/home-hero.jpg');
						?>
						<li class="bb-dash-card">
							<div class="bb-dash-card__media">
								<img src="<?php echo esc_url($thumb); ?>" alt="" loading="lazy" width="640" height="360">
							</div>
							<div class="bb-dash-card__body">
								<span class="bb-dash-chip"><?php echo esc_html($audience === 'members' ? __('Members', 'badlands-bra') : __('Invitation', 'badlands-bra')); ?></span>
								<h2><?php the_title(); ?></h2>
								<p><?php echo esc_html($datetime !== '' ? $datetime : __('Date TBD', 'badlands-bra')); ?></p>
								<a class="home-btn home-btn--ghost" href="<?php the_permalink(); ?>"><?php esc_html_e('View night', 'badlands-bra'); ?></a>
							</div>
						</li>
					<?php endwhile; ?>
				</ul>
			<?php else : ?>
				<section class="bb-dash-panel" style="margin-top:2rem;">
					<p><?php esc_html_e('No published events yet. Draft placeholders live under Club events in wp-admin — rename them when you are ready.', 'badlands-bra'); ?></p>
					<a class="home-btn home-btn--primary" href="<?php echo esc_url(badlands_bra_page_url('apply')); ?>"><?php esc_html_e('Join the waiting list', 'badlands-bra'); ?></a>
				</section>
			<?php endif; ?>
		</div>
	</section>
</div>
<?php
get_footer();
