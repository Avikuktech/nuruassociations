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
// $content = get_the_content();

$banner_image = get_field('banner_image');
?>

<!-- Inner Banner  -->
<div class="inner-banner position-relative" style="background: url(<?= $image ?>) no-repeat center">
	<div class="container">
		<div class="banner_area_text_box text-center">
			<h2><?= get_the_title() ?></h2>
			<nav aria-label="breadcrumb">
				<ol class="breadcrumb justify-content-center mb-0">
					<li class="breadcrumb-item"><a href="<?= home_url() ?>">Home</a></li>
					<li class="breadcrumb-item"><a href="<?= home_url('/services') ?>">Services</a></li>
					<li class="breadcrumb-item active" aria-current="page"><?= get_the_title() ?></li>
				</ol>
			</nav>
		</div>
	</div>
</div>

<!-- About Us  -->
<section class="career-cms position-relative sec-space">
	<div class="container">
		<div class="row align-items-center">
			<div class="col-md-6">
				<div class="about-img">
					<img src="<?= $image ?>" alt="<?= get_the_title() ?>" />
				</div>
			</div>
			<div class="col-md-6">
				<div class="about-text pl-lg-5 pl-md-4">
					<h2><?= get_the_title() ?></h2>
					<p><?= the_content(); ?></p>
					<div class="d-flex mt-lg-3 mt-2">
						<a href="" class="btn btn-primary mr-2"><i class="bi bi-suit-heart-fill mr-2"></i> Donate Now</a>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>


<?php
get_footer();
