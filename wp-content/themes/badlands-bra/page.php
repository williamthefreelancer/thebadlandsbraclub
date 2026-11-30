<?php
/**
 * Default page template.
 */
get_header();
$bb_is_account = function_exists('is_account_page') && is_account_page();
?>
<div class="site-content<?php echo $bb_is_account ? ' site-content--account' : ''; ?>">
	<div class="site-content__inner<?php echo $bb_is_account ? ' site-content__inner--account' : ''; ?>">
		<?php while (have_posts()) : the_post(); ?>
			<article <?php post_class(); ?>>
				<?php if (!$bb_is_account) : ?>
					<h1><?php the_title(); ?></h1>
				<?php endif; ?>
				<div class="entry-content"><?php the_content(); ?></div>
			</article>
		<?php endwhile; ?>
	</div>
</div>
<?php
get_footer();
