<?php
/**
 * Landing header (Nuxt layouts/landing.vue).
 */
if (!defined('ABSPATH')) {
	exit;
}
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo('charset'); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class('landing'); ?>>
<?php wp_body_open(); ?>
<?php
$bb_is_account = function_exists('is_account_page') && is_account_page();
$bb_members_chrome = $bb_is_account && is_user_logged_in();
?>
<div class="landing<?php echo $bb_members_chrome ? ' landing--members' : ''; ?>" style="min-height:100svh;display:flex;flex-direction:column;">
	<?php if (!$bb_members_chrome) : ?>
	<header class="landing-nav">
		<a class="landing-nav__brand" href="<?php echo esc_url(home_url('/')); ?>" aria-label="<?php echo esc_attr(get_bloginfo('name') . ' home'); ?>">
			<img
				src="<?php echo esc_url(badlands_bra_asset('icons/female-body-icon.svg')); ?>"
				alt=""
				class="landing-nav__logo"
				width="28"
				height="41"
			>
		</a>
		<nav class="landing-nav__actions" aria-label="<?php esc_attr_e('Primary', 'badlands-bra'); ?>">
			<?php
			$bb_shop = function_exists('wc_get_page_permalink') ? wc_get_page_permalink('shop') : home_url('/shop/');
			?>
			<a class="landing-nav__link" href="<?php echo esc_url(is_string($bb_shop) && $bb_shop !== '' ? $bb_shop : home_url('/shop/')); ?>"><?php esc_html_e('Events', 'badlands-bra'); ?></a>
			<?php if (is_user_logged_in()) : ?>
				<a class="landing-nav__link" href="<?php echo esc_url(badlands_bra_my_account_url()); ?>"><?php esc_html_e('Members', 'badlands-bra'); ?></a>
			<?php else : ?>
				<a class="landing-nav__link" href="<?php echo esc_url(badlands_bra_page_url('sign-in')); ?>"><?php esc_html_e('Sign in', 'badlands-bra'); ?></a>
				<a class="landing-nav__cta" href="<?php echo esc_url(badlands_bra_page_url('apply')); ?>"><?php esc_html_e('Apply', 'badlands-bra'); ?></a>
			<?php endif; ?>
		</nav>
	</header>
	<?php endif; ?>
	<main style="flex:1;">
