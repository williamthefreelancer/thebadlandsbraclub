<?php
/**
 * Landing footer (Nuxt layouts/landing.vue).
 */
if (!defined('ABSPATH')) {
	exit;
}
?>
	</main>
	<footer class="landing-footer">
		<p><?php echo esc_html(get_bloginfo('name')); ?> — <?php esc_html_e('private membership', 'badlands-bra'); ?></p>
		<div class="landing-footer__links">
			<a href="<?php echo esc_url(badlands_bra_page_url('apply')); ?>"><?php esc_html_e('Apply', 'badlands-bra'); ?></a>
			<a href="<?php echo esc_url(badlands_bra_page_url('sign-in')); ?>"><?php esc_html_e('Sign in', 'badlands-bra'); ?></a>
		</div>
	</footer>
</div>
<?php wp_footer(); ?>
</body>
</html>
