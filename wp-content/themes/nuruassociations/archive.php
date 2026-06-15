<?php
/**
 * The template for displaying archive pages
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package WordPress
 * @subpackage Twenty_Nineteen
 * @since Twenty Nineteen 1.0
 */

get_header();
?>

	<section class="inner-banner position-relative" style="background: url(<?= get_the_post_thumbnail_url() ?>) no-repeat center;">
    <div class="container">
        <div class="inner-banner-text text-center wow fadeInUp">
            <h2><?= single_term_title(); ?></h2> <!-- Term Name -->
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb justify-content-center">
                    <li class="breadcrumb-item"><a href="<?= home_url(); ?>">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page"><?= single_term_title(); ?></li>
                </ol>
            </nav>
        </div>
    </div>
</section>

<!-- Blogs  -->
<section class="blogs position-relative sec-space">
    <div class="container">
        <div class="section-heading mx-auto text-center">
            <?= get_field('blog_section_title') ?>
        </div>
        <div class="owl-carousel owl-theme blog-slider sameheight" id="blog_slider">

            <?php
            $blog = array(
                'category__in' => wp_get_post_categories($post->ID),
                'post_type' => 'post',
                'order' => 'DSC',
                'numberposts' => -1,
                'orderby' => 'date',
                'order' => 'DESC'
            );
            $blogs = get_posts($blog);
            if (!empty($blogs)) {
                foreach ($blogs as $key => $value) {
                    $link = get_the_permalink($value);
                    $title = $value->post_title;
                    $publish_date = get_the_date('j F Y', $value);
                    $content = $value->post_content;
                    $img = get_the_post_thumbnail_url($value);
                    if (!empty($img)) {
                        $img = $img;
                    } else {
                        $img = NO_IMAGE;
                    }
                    $categories = get_the_category($value->ID);
                    $cat_links = [];
                    if (!empty($categories)) {
                        foreach ($categories as $cat) {
                            $cat_links[] = '<li><a href="' . esc_url(get_category_link($cat->term_id)) . '">' . esc_html($cat->name) . '</a></li>';
                          
                        }
                    }
                   
            ?>
                    <div class="item">
                        <div class="blog-box">
                            <a href="" class="blog-img d-block">
                                <img src="<?= $img ?>" alt="">
                            </a>
                            <div class="blog-text">
                                <ul class="list-unstyled d-flex blog-cat align-items-center">
                                    <li><i class="bi bi-calendar2-check"></i> <?= $publish_date ?></li>
                                    <?= implode(', ', $cat_links); ?>
                                </ul>
                                <a href="<?= $link  ?>" class="blog-title d-block"><?= get_the_title() ?></a>
                                <div class="desc">
                                    <?= $content ?>
                                </div>
                                <a href="<?= $link  ?>" class="btn btn-line pl-0">Read More</a>
                            </div>
                        </div>
                    </div>
                <?php
                }
            } else {
                ?>
                <div class="recent_post">
                    <div class="recent_post_content">
                        <p>No Related Post Found.</p>
                    </div>
                </div>
            <?php
            }
            ?>
        </div>
    </div>
</section>

<?php
get_footer();
