<?php

/**
 Template name: Home Template
 */
get_header();



?>


<?php

$home_banner = get_field('banner_details');
$banner_image = $home_banner['banner_image'];
$banner_title = $home_banner['banner_title'];
$banner_content = $home_banner['banner_content'];
$banner_stat_bar = $home_banner['stat_bar'];

$about_section = get_field('about');
$about_image = $about_section['image'];
if (!$about_image) {
    $about_image = NO_IMAGE;
}
$about_content = $about_section['content'];
$about_title = $about_section['title'];

$service_section_title = get_field('service_section_title');

$why_choose_us_section = get_field('why_choose_us_section');
$why_choose_us_heading = $why_choose_us_section['title'];
$why_choose_us_subtitle = $why_choose_us_section['subtitle'];
$why_choose_us_repeater = $why_choose_us_section['why_choose_us_repeater'];

$more_about_us = get_field('more_about_us');
$more_about_us_title = $more_about_us['title'];
$more_about_us_content = $more_about_us['content'];
$more_about_us_image = $more_about_us['image'];

$projects_section = get_field('projects_section');
$projects_section_title = $projects_section['title'];
$projects_section_subtitle = $projects_section['content'];

$our_mission = get_field('our_mission');
$our_mission_title = $our_mission['title'];
$our_mission_content = $our_mission['content'];
$our_mission_image = $our_mission['image'];



// $product_category_section = get_field('product_category_section');
// $product_section_text = $product_category_section['product_section_text'];





// $acquisition_announcement = get_field('acquisition_announcement');
// $acquisition_section_text = $acquisition_announcement['section_text'];
// $acquisition_repeater = $acquisition_announcement['acquisition_repeater'];

// $servhead = get_field('service_heading');
// $servimg = get_field('services_section_image');

// $videohead = get_field('video_heading');

// $frequently_asked_questions = get_field('frequently_asked_questions');
// $faq_section_content = $frequently_asked_questions['faq_section_content'];
// $faq_repeater = $frequently_asked_questions['faq_repeater'];

// $testimonials = get_field('testimonials');
// $testimonials_section_text = $testimonials['testimonials_section_text'];
// $testimonials_repeater = $testimonials['testimonials_repeater'];

// $our_certifications = get_field('our_certifications');
// $our_certifications_section_text = $our_certifications['our_certifications_section_text'];
// $our_certifications_repeater = $our_certifications['our_certifications_repeater'];

// $more_information = get_field('more_information');
// $more_information_section_content = $more_information['more_information_section_content'];
// $more_information_image = $more_information['image'];

// $whyushead = get_field('why_us_heading');
// $why_kresco_solutions = get_field('why_kresco_solutions');


$facebook = get_option('facebook_link');
$twitter = get_option('twitter_link');
$youtube = get_option('youtube_link');
$info = get_option('footer_note');
$number = get_option('store_mobile_no');
$email = get_option('store_email_id');
$address = get_option('store_address');
$timing = get_option('timings');
$cp = get_option('copyright');
$insta = get_option('instagram');
$tiktok = get_option('tiktok_link');
$map = get_option('contact_map');

?>

<main>
    <!-- Banner  -->
    <section class="banner position-relative">
        <div class="owl-carousel owl-theme banner-slider">
            <?php
            if ($banner_image) {
                foreach ($banner_image as $image) {
            ?>

                    <div class="item">
                        <div class="banner-img">
                            <img src="<?= $image['image'] ?>" alt="" />
                        </div>
                    </div>
            <?php
                }
            }
            ?>

        </div>
        <div class="banner-wrap">
            <div class="container">
                <div class="banner-text">
                    <h1>
                        <?= $banner_title ?>
                    </h1>
                    <?= $banner_content ?>
                    <div class="d-flex mt-lg-4 mt-3">
                        <a href="" class="btn btn-primary mr-2"><i class="bi bi-suit-heart-fill mr-2"></i> Donate Now</a>
                        <a href="" class="btn btn-outline">View all Services</a>
                    </div>
                </div>
            </div>
        </div>
        <div class="stat-bar position-absolute w-100">
            <div class="container">
                <div class="row">
                    <?php
                    if ($banner_stat_bar) {
                        foreach ($banner_stat_bar as $stat) {
                    ?>
                            <div class="col-md-3">
                                <div class="stat-box d-flex">
                                    <div class="stat-icon">
                                        <img src="<?= $stat['icon'] ?>" alt="" />
                                    </div>
                                    <div class="stat-text">
                                        <h4 class="counter value d-block" data-target="<?= $stat['number'] ?>">
                                            <?= $stat['number'] ?><strong>+</strong>
                                        </h4>
                                        <p><?= $stat['text'] ?></p>
                                    </div>
                                </div>
                            </div>
                    <?php
                        }
                    }
                    ?>

                </div>
            </div>
        </div>
    </section>

    <!-- About  -->
    <section class="about ab-home position-relative sec-space">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <div class="about-img position-relative">
                        <img src="<?= $about_image ?>" alt="" />
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="about-text pl-lg-5">
                        <h2><?= $about_title ?></h2>
                        <?= $about_content ?>
                        <div class="d-flex mt-lg-4 mt-3">
                            <a href="" class="btn btn-outline mr-2">More about us</a>
                            <a href="" class="btn btn-primary"><i class="bi bi-suit-heart-fill mr-2"></i> Donate Now</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Service  -->
    <section class="service sec-space">
        <div class="container">
            <div class="d-flex justify-content-between mb-lg-4 mb-3">
                <div class="about-text">
                    <h2><?= $service_section_title ?></h2>
                </div>
                <a href="<?= home_url() ?>/services/" class="btn btn-primary">View all services</a>
            </div>
            <div class="owl-carousel owl-theme service-slider sameheight">

                <?php
                $args = array(
                    'post_type'      => 'services',
                    'posts_per_page' => -1,
                    'post_status'    => 'publish'
                );

                $services = new WP_Query($args);

                if ($services->have_posts()) :
                    while ($services->have_posts()) : $services->the_post();

                        $image = get_the_post_thumbnail_url(get_the_ID(), 'full');

                ?>
                        <div class="item">
                            <div class="service-box">
                                <a href="<?php the_permalink(); ?>" class="service-img position-relative d-block">
                                    <img src="<?php echo $image ? $image : BASEURL . 'images/service-1.jpg'; ?>" alt="<?php the_title_attribute(); ?>" />
                                </a>

                                <div class="serv-text">
                                    <a href="<?php the_permalink(); ?>" class="serv-title d-inline-block">
                                        <?php the_title(); ?>
                                    </a>

                                    <div class="desc">
                                        <p>
                                            <?php echo wp_trim_words(get_the_excerpt(), 25, '...'); ?>
                                        </p>
                                    </div>

                                    <a href="<?php the_permalink(); ?>" class="btn btn-line px-0 text-left">
                                        View Details
                                    </a>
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

    <section class="whyus position-relative sec-space">
        <div class="container">
            <div class="section-heading mx-auto text-center">
                <h6>// Why choose us</h6>
                <h2><?= $why_choose_us_heading ?></h2>
                <p><?= $why_choose_us_subtitle ?></p>
            </div>
            <div class="row justify-content-center why-row">
                <?php
                foreach ($why_choose_us_repeater as $why) {
                ?>
                    <div class="col-md-2">
                        <div class="whyus-box position-relative text-center h-100 wow zoomIn">
                            <div class="why-icon mx-auto position-relative">
                                <img src="<?= $why['icon'] ?>" alt="<?= $why['text'] ?>" />
                            </div>
                            <h5><?= $why['text'] ?></h5>
                        </div>
                    </div>
                <?php } ?>

            </div>
        </div>
    </section>

    <!-- Process  -->
    <section class="mission ab-home position-relative bg-white sec-space">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <div class="about-text pr-lg-4">
                        <h2><?= $more_about_us_title ?></h2>
                        <?= $more_about_us_content ?>
                        <div class="d-flex mt-lg-4 mt-3">
                            <a href="" class="btn btn-primary mr-2"><i class="bi bi-suit-heart-fill mr-2"></i> Donate Now</a>
                            <a href="" class="btn btn-outline">More about us</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="about-img position-relative">
                        <img src="<?= $more_about_us_image ?>" alt="<?= $more_about_us_title ?>" />
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Project  -->
    <section class="projects sec-space">
        <div class="container">
            <div class="about-text d-flex justify-content-between mb-md-4 mb-3">
                <h2><?= $projects_section_title ?></h2>
                <p><?= $projects_section_subtitle ?></p>
            </div>
            <div class="owl-carousel owl-theme project-slider">
                <?php
                $args = array(
                    'post_type'      => 'projects',
                    'posts_per_page' => -1,
                    'post_status'    => 'publish'
                );

                $query = new WP_Query($args);

                if ($query->have_posts()) :
                    while ($query->have_posts()) : $query->the_post();

                        $terms = get_the_terms(get_the_ID(), 'project_taxonomy');
                        $term_name = '';

                        if (!empty($terms) && !is_wp_error($terms)) {
                            $term_name = $terms[0]->name;
                        }

                        $image = get_the_post_thumbnail_url(get_the_ID(), 'full');
                ?>
                        <div class="item">
                            <div class="project-box">

                                <a href="<?php the_permalink(); ?>" class="service-img position-relative d-block">
                                    <img src="<?php echo $image ? $image : get_template_directory_uri() . '/images/project-1.png'; ?>" alt="<?php the_title_attribute(); ?>" />
                                </a>

                                <?php if ($term_name) : ?>
                                    <span class="badge"><?php echo esc_html($term_name); ?></span>
                                <?php endif; ?>

                                <div class="d-flex pro-flex justify-content-between">
                                    <div class="project-text">

                                        <a href="<?php the_permalink(); ?>" class="serv-title d-inline-block">
                                            <?php the_title(); ?>
                                        </a>

                                        <div class="desc">
                                            <p>
                                                <?php echo wp_trim_words(get_the_excerpt(), 25, '...'); ?>
                                            </p>
                                        </div>

                                    </div>

                                    <a href="<?php the_permalink(); ?>" class="btn btn-round">
                                        <i class="bi bi-arrow-up-right-circle-fill"></i>
                                    </a>
                                </div>

                            </div>
                        </div>

                <?php
                    endwhile;
                    wp_reset_postdata();
                endif;
                ?>

            </div>
            <div class="d-flex justify-content-center mt-lg-4 mt-3">
                <a href="" class="btn btn-primary mr-2"><i class="bi bi-suit-heart-fill mr-2"></i> Support Our Projects</a>
                <a href="" class="btn btn-outline">View All Projects</a>
            </div>
        </div>
    </section>

    <!-- Testimonials  -->
    <section class="testimonials position-relative sec-space">
        <div class="container">
            <div class="section-heading text-center mx-auto text-white">
                <h6>// Testimonials</h6>
                <h2><?= get_field('testimonials_section_title', false) ?></h2>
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

    <section class="blogs sec-space pb-0">
        <div class="container">
            <div class="section-heading text-center mx-auto">
                <h6>// Our Insights</h6>
                <h2><?= get_field('our_insights_section_title', false) ?></h2>
                <?= get_field('our_insights_section_subtitle', false) ?>
            </div>
            <div class="owl-carousel owl-theme blog-slider">

                <?php
                $args = array(
                    'post_type'      => 'post',
                    'posts_per_page' => -1,
                    'post_status'    => 'publish'
                );

                $blog_query = new WP_Query($args);

                if ($blog_query->have_posts()) :
                    while ($blog_query->have_posts()) : $blog_query->the_post();
                ?>

                        <div class="item">
                            <div class="blog-box">

                                <a href="<?php the_permalink(); ?>" class="blog-img d-block">

                                    <?php if (has_post_thumbnail()) : ?>
                                        <?php the_post_thumbnail('full'); ?>
                                    <?php else : ?>
                                        <img src="<?= BASEURL ?>images/blog-image1.png" alt="<?php the_title(); ?>">
                                    <?php endif; ?>

                                </a>

                                <hr>

                                <ul class="d-flex list-unstyled blog-date">
                                    <li>
                                        <i class="bi bi-calendar-check"></i>
                                        <?php echo get_the_date('d F, Y'); ?>
                                    </li>

                                    <li>
                                        <i class="bi bi-person-circle"></i>
                                        Author:
                                        <span><?php the_author(); ?></span>
                                    </li>
                                </ul>

                                <div class="blog-text">

                                    <a href="<?php the_permalink(); ?>" class="blog-title d-block mb-2">
                                        <?php the_title(); ?>
                                    </a>

                                    <ul class="cat-list list-unstyled d-flex flex-wrap mb-0">

                                        <?php
                                        $categories = get_the_category();

                                        if (!empty($categories)) :
                                            foreach ($categories as $category) :
                                        ?>
                                                <li>
                                                    <a href="<?php echo esc_url(get_category_link($category->term_id)); ?>">
                                                        <?php echo esc_html($category->name); ?>
                                                    </a>
                                                </li>
                                        <?php
                                            endforeach;
                                        endif;
                                        ?>

                                    </ul>

                                </div>

                            </div>
                        </div>

                <?php
                    endwhile;
                    wp_reset_postdata();
                endif;
                ?>

            </div>

            <div class="text-right blog-btn position-relative mt-3">
                <a href="<?php echo get_post_type_archive_link('post'); ?>" class="btn btn-primary">
                    View All Blogs
                </a>

            </div>
        </div>
    </section>

    <!-- Support  -->
    <section class="support position-relative sec-space">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <div class="about-img position-relative">
                        <img src="<?= $our_mission_image ?>" alt="" />
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="about-text pl-lg-4">
                        <h2><?= $our_mission_title ?></h2>
                        <p><?= $our_mission_content ?></p>
                        <div class="d-flex mt-lg-4 mt-3">
                            <a href="" class="btn btn-primary mr-2"><i class="bi bi-suit-heart-fill mr-2"></i> Donate Now</a>
                            <a href="" class="btn btn-outline mr-2"><i class="bi bi-suit-heart-fill mr-2"></i> Join our community</a>
                        </div>
                    </div>
                </div>
            </div>
    </section>
</main>

<?php echo get_permalink(get_option('page_for_posts')); ?>
<?php get_footer(); 



?>