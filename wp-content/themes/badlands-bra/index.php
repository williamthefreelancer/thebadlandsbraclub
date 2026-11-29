<?php
/**
 * Fallback index.
 */
get_header();
?>
<div class="site-content">
	<div class="site-content__inner">
		<?php if (have_posts()) : ?>
			<?php while (have_posts()) : the_post(); ?>
				<article <?php post_class(); ?>>
					<h1><?php the_title(); ?></h1>
					<div class="entry-content"><?php the_content(); ?></div>
				</article>
			<?php endwhile; ?>
		<?php else : ?>
			<h1><?php esc_html_e('Nothing found', 'badlands-bra'); ?></h1>
		<?php endif; ?>
	</div>
</div>
<?php
get_footer();
