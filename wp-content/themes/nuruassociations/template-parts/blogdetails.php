<?php
/**
 * Template part for displaying posts
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package WordPress
 * @subpackage Twenty_Nineteen
 * @since Twenty Nineteen 1.0
 */

?>

<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
	<div class="boxshadow">
			<div class="blog_details_box">

			<figure>
				<?php 
	        	$img = get_the_post_thumbnail_url($post->ID);
		        if(!empty($img)){
		            $img = $img;
		        }else{
		            $img = NO_IMAGE;
		        }
				$bcon = get_field('content',$post->ID);
				
	        	?>
				<img src="<?php echo $img;?>">
				
			</figure>

			<div class="entry-content">

				<div class="post_date"><?php echo get_the_date();?></div>
				<div class="heading"><h1><?php echo the_title();?></h1></div>
				<div class="entrycon">
					<?php
						the_content(
							sprintf(
								wp_kses(
									/* translators: %s: Post title. Only visible to screen readers. */
									__( 'Continue reading<span class="screen-reader-text"> "%s"</span>', 'twentynineteen' ),
									array(
										'span' => array(
											'class' => array(),
										),
									)
								),
								get_the_title()
							)
						);

						wp_link_pages(
							array(
								'before' => '<div class="page-links">' . __( 'Pages:', 'twentynineteen' ),
								'after'  => '</div>',
							)
						);
					?>
				</div>
				
				<?php
				$var = get_field('image_section', $post->ID); 
				if(!empty($var)){
				?>
					<div class="d-flex flex-wrap">
						<?php
						foreach ($var as $key => $value) {
						$bimg = $value['image'];
						if($bimg == '') {
						$bimg = 'No Title';
						}						
						?>
							<div class="imgflex"><img src="<?php echo $bimg;?>" /></div>
						<?php
						}
						?>
					</div>
				<?php
				}
				?>

				<?php echo $bcon;?>

			</div><!-- .entry-content -->

			<!-- <footer class="entry-footer">
				<?php //twentynineteen_entry_footer(); ?>
			</footer>.entry-footer -->
		</div>
	</div>
</article><!-- #post-<?php the_ID(); ?> -->
