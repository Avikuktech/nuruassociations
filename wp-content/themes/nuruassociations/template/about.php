<?php

/**
 Template name: About Template
 */
get_header();

$home_page_id = 10;

// $about_us_image = get_field('about_image');
// $about_us_image_url = !empty($about_us_image) ? $about_us_image : NO_IMAGE;

// $our_mission     = get_field('our_mission');
// $our_vision      = get_field('our_vission');

// $bstat = get_field('business_statistics', $home_page_id);
// $sechead = $bstat['section_heading'];
// $secimg1 = $bstat['section_image_1'];
// $secimg2 = $bstat['section_image_2'];
// $google_rating = $bstat['google_rating'];

// $acquisition_announcement = get_field('acquisition_announcement',$home_page_id);
// $acquisition_section_text = $acquisition_announcement['section_text'];
// $acquisition_repeater = $acquisition_announcement['acquisition_repeater'];


// $testimonials = get_field('testimonials',$home_page_id);
// $testimonials_section_text = $testimonials['testimonials_section_text'];
// $testimonials_repeater = $testimonials['testimonials_repeater'];

// $our_certifications = get_field('our_certifications',$home_page_id);
// $our_certifications_section_text = $our_certifications['our_certifications_section_text'];
// $our_certifications_repeater = $our_certifications['our_certifications_repeater'];


?>

<?php include get_stylesheet_directory() . '/innerbanner/common-banner.php'; ?>



<!-- Inner Banner  -->






<section class="about ab-home position-relative sec-space">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <div class="about-img position-relative">
                    <img src="<?= get_the_post_thumbnail_url() ?>" alt="<?= get_the_title() ?>" />
                </div>
            </div>
            <div class="col-lg-6">
                <div class="about-text pl-lg-5">
                    <?= get_the_content() ?>
                    <div class="d-flex mt-lg-4 mt-3">
                        <a href="" class="btn btn-primary"><i class="bi bi-suit-heart-fill mr-2"></i> Donate Now</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>



<!-- Testimonials  -->
<section class="testimonials position-relative sec-space">
    <div class="container">
        <div class="section-heading text-center mx-auto text-white">
            <h6>// Testimonials</h6>
            <h2><?= get_field('testimonials_section_title', $home_page_id) ?></h2>
        </div>
        <div class="owl-carousel owl-theme testimonial-slider sameheight">

            <?php
            $args = array(
                'post_type'      => 'testimonials',
                'posts_per_page' => -1,
                'post_status'    => 'publish'
            );

            $testimonials = new WP_Query($args);

            if ($testimonials->have_posts()) :
                while ($testimonials->have_posts()) : $testimonials->the_post();
            ?>
                    <div class="item">
                        <div class="test-box">

                            <img src="<?= BASEURL ?>images/quote.png" alt="Quote" class="quote" />

                            <p>
                                <?php echo get_the_content(); ?>
                            </p>

                            <hr />

                            <div class="d-flex align-items-center">

                                <div class="client-img">
                                    <?php if (has_post_thumbnail()) : ?>
                                        <?php the_post_thumbnail('thumbnail'); ?>
                                    <?php else : ?>
                                        <img src="<?= BASEURL ?>images/client.png" alt="<?php the_title(); ?>" />
                                    <?php endif; ?>
                                </div>

                                <h5>- <?php the_title(); ?></h5>

                            </div>

                        </div>
                    </div>

            <?php
                endwhile;
                wp_reset_postdata();
            endif;
            ?>

        </div>
    </div>
</section>



<?php get_footer(); ?>