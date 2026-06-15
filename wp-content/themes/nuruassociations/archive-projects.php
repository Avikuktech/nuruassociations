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
$title = get_the_title();
$id = get_the_ID();
$link = get_the_permalink($post->ID);
$content = get_the_content();
$image = get_the_post_thumbnail_url($id);
if ($image == '') {
    $image = NO_IMAGE;
}
$content = get_the_content();

$banner_image = get_field('banner_image');
get_header();
?>

<div class="inner-banner position-relative" style="background: url(<?= $image ?>) no-repeat center">
    <div class="container">
        <div class="banner_area_text_box text-center">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb justify-content-center mb-0">
                    <li class="breadcrumb-item"><a href="<?= home_url() ?>">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Projects</li>
                </ol>
            </nav>
        </div>
    </div>
</div>


<section class="product-listing sec-space">

    <div class="container">
        <?php
        $paged = max(
            1,
            get_query_var('paged'),
            get_query_var('page')
        );

        $arg = array(
            'post_type' => 'projects',
            'posts_per_page' => 10, // change per page limit
            'paged' => $paged,
            'order' => 'ASC',
        );

        $projects_query = new WP_Query($arg);
        ?>

        <div class="row product-row">

            <?php
            if ($projects_query->have_posts()) {

                while ($projects_query->have_posts()) {
                    $projects_query->the_post();

                    $img = get_the_post_thumbnail_url();
                    $content = get_the_content();

                    if ($img == '') {
                        $img = NO_IMAGE;
                    }
            ?>

                    <div class="col-md-4 col-sm-6">

                        <div class="service-box">
                            <a href="<?php the_permalink(); ?>" class="service-img position-relative d-block">
                                <img src="<?php echo $img ? $img : BASEURL . 'images/service-1.jpg'; ?>" alt="<?php the_title_attribute(); ?>" />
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
                }
            }
            wp_reset_postdata();
            ?>

        </div>


        <!-- Pagination -->
        <div class="pagination-wrap text-center mt-4">

            <?php
            echo paginate_links(array(
                'base'      => str_replace(999999999, '%#%', esc_url(get_pagenum_link(999999999))),
                'format'    => '?paged=%#%',
                'current'   => max(1, $paged),
                'total'     => $projects_query->max_num_pages,
                'prev_text' => '« Prev',
                'next_text' => 'Next »',
            ));
            ?>

        </div>
    </div>
</section>
<?php
get_footer();
