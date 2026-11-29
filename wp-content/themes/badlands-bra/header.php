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
<div class="landing" style="min-height:100svh;display:flex;flex-direction:column;">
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
			<a class="landing-nav__link" href="<?php echo esc_url(badlands_bra_page_url('sign-in')); ?>"><?php esc_html_e('Sign in', 'badlands-bra'); ?></a>
			<a class="landing-nav__cta" href="<?php echo esc_url(badlands_bra_page_url('apply')); ?>"><?php esc_html_e('Apply', 'badlands-bra'); ?></a>
		</nav>
	</header>
	<main style="flex:1;">
