<?php
/**
 * Template part for displaying page content in page.php
 */
?>
	<div class="inner_banner">
		<?php
			$imageURL = get_the_post_thumbnail_url($post->ID, 'full');
				if($imageURL == '') {
				$imageURL = DEFAULT_BANNER;
			}
		?>
		<img class="baner_img_page" src="<?php echo $imageURL;?>" alt="<?php echo $post->post_title;?>" />
		<div class="inner_banner_text">
			<div class="container">
				<div class="banner_area_text_box">
					<?php the_title( '<h1 class="page-title">', '</h1>' ); ?>
					
					<div class="breadcrumb justify-content-center">
			            <?php custom_breadcrumbs();?>
			        </div>
		        </div>
			</div>
		</div>
	</div>