<?php
/**
 Template name: CMS Template
*/
get_header();?>

<?php include get_stylesheet_directory() . '/innerbanner/common-banner.php'; ?>

<div class="inner_con sec-space">
	<div class="container">

		<div id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
				<?php
					while ( have_posts() ) : the_post();
				?>
					<?php the_content(); ?>
				<?php
					endwhile;
				?>
				<div class="clearfix"></div>
		</div>

	</div>
</div>

<?php get_footer(); ?>