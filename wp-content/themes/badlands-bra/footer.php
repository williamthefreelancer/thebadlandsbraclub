<?php
/**
 * Landing footer (Nuxt layouts/landing.vue).
 */
if (!defined('ABSPATH')) {
	exit;
}
?>
	</main>
	<?php
	$bb_is_account = function_exists('is_account_page') && is_account_page();
	$bb_members_chrome = $bb_is_account && is_user_logged_in();
	?>
	<?php if (!$bb_members_chrome) : ?>
	<footer class="landing-footer">
		<p><?php echo esc_html(get_bloginfo('name')); ?> — <?php esc_html_e('private membership', 'badlands-bra'); ?></p>
		<div class="landing-footer__links">
			<?php
			$bb_shop = function_exists('wc_get_page_permalink') ? wc_get_page_permalink('shop') : home_url('/shop/');
			?>
			<a href="<?php echo esc_url(is_string($bb_shop) && $bb_shop !== '' ? $bb_shop : home_url('/shop/')); ?>"><?php esc_html_e('Events', 'badlands-bra'); ?></a>
			<?php if (is_user_logged_in()) : ?>
				<a href="<?php echo esc_url(badlands_bra_my_account_url()); ?>"><?php esc_html_e('Members', 'badlands-bra'); ?></a>
			<?php else : ?>
				<a href="<?php echo esc_url(badlands_bra_page_url('apply')); ?>"><?php esc_html_e('Apply', 'badlands-bra'); ?></a>
				<a href="<?php echo esc_url(badlands_bra_page_url('sign-in')); ?>"><?php esc_html_e('Sign in', 'badlands-bra'); ?></a>
			<?php endif; ?>
		</div>
	</footer>
	<?php endif; ?>
</div>
<?php wp_footer(); ?>
</body>
</html>
