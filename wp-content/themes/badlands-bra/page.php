<?php
/**
 * Default page template.
 */
get_header();
$bb_is_account  = function_exists('is_account_page') && is_account_page();
$bb_is_checkout = function_exists('is_checkout') && is_checkout() && !(function_exists('is_wc_endpoint_url') && is_wc_endpoint_url());
$bb_shell_mod   = $bb_is_account ? ' site-content--account' : ($bb_is_checkout ? ' site-content--checkout' : '');
$bb_inner_mod   = $bb_is_account ? ' site-content__inner--account' : ($bb_is_checkout ? ' site-content__inner--checkout' : '');
?>
<div class="site-content<?php echo esc_attr($bb_shell_mod); ?>">
	<div class="site-content__inner<?php echo esc_attr($bb_inner_mod); ?>">
		<?php while (have_posts()) : the_post(); ?>
			<article <?php post_class(); ?>>
				<?php if (!$bb_is_account && !$bb_is_checkout) : ?>
					<h1><?php the_title(); ?></h1>
				<?php endif; ?>
				<div class="entry-content"><?php the_content(); ?></div>
			</article>
		<?php endwhile; ?>
	</div>
</div>
<?php
get_footer();
