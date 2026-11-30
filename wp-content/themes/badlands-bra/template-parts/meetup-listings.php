<?php
/**
 * Meetup-style event listings (shop + events page template).
 *
 * @package BadlandsBra
 */

defined('ABSPATH') || exit;

$filter   = isset($_GET['bb_when']) ? sanitize_key(wp_unslash($_GET['bb_when'])) : 'any';
$audience = isset($_GET['bb_audience']) ? sanitize_key(wp_unslash($_GET['bb_audience'])) : 'any';
$region   = isset($_GET['bb_region']) ? sanitize_key(wp_unslash($_GET['bb_region'])) : 'any';
$q        = isset($_GET['bb_q']) ? sanitize_text_field(wp_unslash($_GET['bb_q'])) : '';

$listings = badlands_bra_shop_event_listings();

if ($audience !== 'any') {
	$listings = array_values(array_filter(
		$listings,
		static function (array $e) use ($audience): bool {
			$a = $e['audience'] ?? '';
			if ($audience === 'invite') {
				return in_array($a, ['invite', 'all', ''], true);
			}
			return $a === 'members';
		}
	));
}

if ($region !== 'any') {
	$listings = array_values(array_filter(
		$listings,
		static function (array $e) use ($region): bool {
			$label = strtolower((string) ($e['region'] ?? ''));
			return match ($region) {
				'nc' => str_contains($label, 'north carolina') || str_contains($label, 'nc'),
				'ma' => str_contains($label, 'mass'),
				'corridor' => str_contains($label, 'corridor') || str_contains($label, '↔'),
				default => true,
			};
		}
	));
}

if ($q !== '') {
	$needle = strtolower($q);
	$listings = array_values(array_filter(
		$listings,
		static function (array $e) use ($needle): bool {
			$hay = strtolower(($e['name'] ?? '') . ' ' . ($e['summary'] ?? '') . ' ' . ($e['venue'] ?? ''));
			return str_contains($hay, $needle);
		}
	));
}

$form_action = get_permalink() ?: home_url('/shop/');
if (function_exists('is_shop') && is_shop() && function_exists('wc_get_page_permalink')) {
	$shop_permalink = wc_get_page_permalink('shop');
	if (is_string($shop_permalink) && $shop_permalink !== '') {
		$form_action = $shop_permalink;
	}
}
?>
<div class="bb-meetup">
	<header class="bb-meetup__hero">
		<div class="bb-meetup__hero-inner">
			<p class="bb-meetup__kicker"><?php esc_html_e('Badlands Bra', 'badlands-bra'); ?></p>
			<h1 class="bb-meetup__title"><?php esc_html_e('Events near you', 'badlands-bra'); ?></h1>
			<p class="bb-meetup__lede">
				<?php esc_html_e('Invitation nights and members-only gatherings — find a room, then request access.', 'badlands-bra'); ?>
			</p>
			<form class="bb-meetup__search" method="get" action="<?php echo esc_url($form_action); ?>" role="search">
				<label class="screen-reader-text" for="bb-meetup-q"><?php esc_html_e('Search events', 'badlands-bra'); ?></label>
				<input
					id="bb-meetup-q"
					type="search"
					name="bb_q"
					value="<?php echo esc_attr($q); ?>"
					placeholder="<?php esc_attr_e('Search nights, cities, dress codes…', 'badlands-bra'); ?>"
				>
				<?php if ($filter !== 'any') : ?>
					<input type="hidden" name="bb_when" value="<?php echo esc_attr($filter); ?>">
				<?php endif; ?>
				<?php if ($audience !== 'any') : ?>
					<input type="hidden" name="bb_audience" value="<?php echo esc_attr($audience); ?>">
				<?php endif; ?>
				<?php if ($region !== 'any') : ?>
					<input type="hidden" name="bb_region" value="<?php echo esc_attr($region); ?>">
				<?php endif; ?>
				<button type="submit" class="home-btn home-btn--primary"><?php esc_html_e('Search', 'badlands-bra'); ?></button>
			</form>
		</div>
	</header>

	<div class="bb-meetup__layout">
		<aside class="bb-meetup__filters" aria-label="<?php esc_attr_e('Event filters', 'badlands-bra'); ?>">
			<form method="get" action="<?php echo esc_url($form_action); ?>">
				<?php if ($q !== '') : ?>
					<input type="hidden" name="bb_q" value="<?php echo esc_attr($q); ?>">
				<?php endif; ?>

				<fieldset class="bb-meetup__fieldset">
					<legend><?php esc_html_e('When', 'badlands-bra'); ?></legend>
					<?php
					$when_opts = [
						'any'   => __('Any day', 'badlands-bra'),
						'today' => __('Today', 'badlands-bra'),
						'week'  => __('This week', 'badlands-bra'),
						'month' => __('This month', 'badlands-bra'),
					];
					foreach ($when_opts as $value => $label) :
						?>
						<label class="bb-meetup__radio">
							<input type="radio" name="bb_when" value="<?php echo esc_attr($value); ?>" <?php checked($filter, $value); ?>>
							<span><?php echo esc_html($label); ?></span>
						</label>
					<?php endforeach; ?>
				</fieldset>

				<fieldset class="bb-meetup__fieldset">
					<legend><?php esc_html_e('Access', 'badlands-bra'); ?></legend>
					<?php
					$aud_opts = [
						'any'     => __('Any access', 'badlands-bra'),
						'invite'  => __('Invitation nights', 'badlands-bra'),
						'members' => __('Members only', 'badlands-bra'),
					];
					foreach ($aud_opts as $value => $label) :
						?>
						<label class="bb-meetup__radio">
							<input type="radio" name="bb_audience" value="<?php echo esc_attr($value); ?>" <?php checked($audience, $value); ?>>
							<span><?php echo esc_html($label); ?></span>
						</label>
					<?php endforeach; ?>
				</fieldset>

				<fieldset class="bb-meetup__fieldset">
					<legend><?php esc_html_e('Region', 'badlands-bra'); ?></legend>
					<?php
					$region_opts = [
						'any'      => __('Anywhere', 'badlands-bra'),
						'nc'       => __('North Carolina', 'badlands-bra'),
						'ma'       => __('Massachusetts', 'badlands-bra'),
						'corridor' => __('NC ↔ MA corridor', 'badlands-bra'),
					];
					foreach ($region_opts as $value => $label) :
						?>
						<label class="bb-meetup__radio">
							<input type="radio" name="bb_region" value="<?php echo esc_attr($value); ?>" <?php checked($region, $value); ?>>
							<span><?php echo esc_html($label); ?></span>
						</label>
					<?php endforeach; ?>
				</fieldset>

				<button type="submit" class="home-btn home-btn--ghost bb-meetup__apply-filters">
					<?php esc_html_e('Apply filters', 'badlands-bra'); ?>
				</button>
			</form>

			<section class="bb-meetup__membership">
				<p class="bb-meetup__kicker"><?php esc_html_e('Membership', 'badlands-bra'); ?></p>
				<h2><?php esc_html_e('$1,000 · 12 months', 'badlands-bra'); ?></h2>
				<p><?php esc_html_e('Or $97 per private gathering. Request a subscription when you are ready.', 'badlands-bra'); ?></p>
				<a class="home-btn home-btn--primary" href="<?php echo esc_url(badlands_bra_my_account_url('subscription-request')); ?>">
					<?php esc_html_e('Request subscription', 'badlands-bra'); ?>
				</a>
			</section>
		</aside>

		<section class="bb-meetup__results" aria-live="polite">
			<div class="bb-meetup__results-head">
				<p>
					<?php
					echo esc_html(
						sprintf(
							/* translators: %d: event count */
							_n('%d event', '%d events', count($listings), 'badlands-bra'),
							count($listings)
						)
					);
					?>
				</p>
				<a href="<?php echo esc_url(get_post_type_archive_link('bb_event') ?: $form_action); ?>">
					<?php esc_html_e('Calendar archive', 'badlands-bra'); ?>
				</a>
			</div>

			<?php if (!$listings) : ?>
				<div class="bb-meetup__empty">
					<h2><?php esc_html_e('No nights match', 'badlands-bra'); ?></h2>
					<p><?php esc_html_e('Widen your filters or clear search. New gatherings appear when William publishes them.', 'badlands-bra'); ?></p>
					<a class="home-btn home-btn--ghost" href="<?php echo esc_url($form_action); ?>"><?php esc_html_e('Clear filters', 'badlands-bra'); ?></a>
				</div>
			<?php else : ?>
				<ul class="bb-meetup__list">
					<?php foreach ($listings as $event) : ?>
						<?php
						$url = $event['permalink'] !== '' ? $event['permalink'] : $form_action;
						$aud_label = ($event['audience'] ?? '') === 'members'
							? __('Members', 'badlands-bra')
							: __('Invitation', 'badlands-bra');
						?>
						<li class="bb-meetup__card">
							<a class="bb-meetup__card-link" href="<?php echo esc_url($url); ?>">
								<div class="bb-meetup__date" aria-hidden="true">
									<span class="bb-meetup__month"><?php echo esc_html($event['month_label']); ?></span>
									<span class="bb-meetup__day"><?php echo esc_html($event['day_label']); ?></span>
								</div>
								<div class="bb-meetup__media">
									<img
										src="<?php echo esc_url($event['image']); ?>"
										alt=""
										width="320"
										height="180"
										loading="lazy"
									>
								</div>
								<div class="bb-meetup__body">
									<span class="bb-dash-chip"><?php echo esc_html($aud_label); ?></span>
									<h2><?php echo esc_html($event['name']); ?></h2>
									<p class="bb-meetup__meta">
										<span><?php echo esc_html($event['date']); ?></span>
										<?php if ($event['time'] !== '') : ?>
											<span aria-hidden="true">·</span>
											<span><?php echo esc_html($event['time']); ?></span>
										<?php endif; ?>
									</p>
									<p class="bb-meetup__venue"><?php echo esc_html($event['venue']); ?></p>
									<?php if ($event['summary'] !== '') : ?>
										<p class="bb-meetup__summary"><?php echo esc_html($event['summary']); ?></p>
									<?php endif; ?>
									<p class="bb-meetup__going">
										<?php
										echo esc_html(
											sprintf(
												/* translators: 1: going count, 2: host name */
												__('%1$d going · Hosted by %2$s', 'badlands-bra'),
												(int) $event['going'],
												$event['host']
											)
										);
										?>
									</p>
								</div>
							</a>
							<div class="bb-meetup__cta">
								<a class="home-btn home-btn--ghost" href="<?php echo esc_url($url); ?>">
									<?php esc_html_e('View night', 'badlands-bra'); ?>
								</a>
							</div>
						</li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
		</section>
	</div>
</div>
