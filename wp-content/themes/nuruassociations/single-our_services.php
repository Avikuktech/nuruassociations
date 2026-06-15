<?php

/**
 * The template for displaying all single posts
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#single-post
 *
 * @package WordPress
 * @subpackage Twenty_Nineteen
 * @since Twenty Nineteen 1.0
 */

get_header();

$home_page_id = 48;


$title = get_the_title();
$id = get_the_ID();
$link = get_the_permalink($post->ID);
$content = get_the_content();
$image = get_the_post_thumbnail_url($id);
if ($image == '') {
$image = NO_IMAGE;
}
$content = get_the_content();

$banner_image=get_field('banner_image');
?>

<section class="inner-banner position-relative" style="background: url(<?= $banner_image ? $banner_image : DEFAULT_BANNER ?>) no-repeat center;">
    <div class="container">
        <div class="inner-banner-text wow fadeInUp">
            <ol class="breadcrumb">
						<li class="breadcrumb-item"><a href="<?= home_url() ?>">Home</a></li>
						<li class="breadcrumb-item"><a href="<?= home_url('/our-services') ?>">Services</a></li>
						<li class="breadcrumb-item active" aria-current="page"><?= get_the_title() ?></li>
					</ol>
        </div>
    </div>
</section>

<section class="about about-cms position-relative sec-space">
	<div class="container">
		<div class="row ab-row">
			<div class="col-md-6">
				<div class="about-img h-100">
					<img src="<?=get_the_post_thumbnail_url() ?>" alt="">
				</div>
			</div>
			<div class="col-md-6">
				<div class="about-text">
					<h2><?= get_the_title() ?></h2>
					<?= get_the_content() ?>
					
						<a class="btn btn-primary mt-lg-4 mt-3 d-block" href="<?=home_url('/contact')?>">Book Now</a>
					
				</div>
			</div>
		</div>
		
	</div>
</section>



<?php
get_footer();
