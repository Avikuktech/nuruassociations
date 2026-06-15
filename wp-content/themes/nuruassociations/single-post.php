<?php
get_header();

$image = get_the_post_thumbnail_url(get_the_ID(), 'full');
if (empty($image)) {
    $image = NO_IMAGE;
}
?>




<?php include get_stylesheet_directory() . '/innerbanner/common-banner.php'; ?>

<style>
    
</style>

<section class="inner_con sec-space">
    <div class="container">

        <div class="row">

            <!-- Blog Content -->
            <div class="col-lg-8">

                <?php while (have_posts()) : the_post(); ?>

                    <div class="blog-details-box">

                        <?php if (has_post_thumbnail()) : ?>
                            <div class="blog-featured-image mb-4">
                                <?php the_post_thumbnail('full', array('class' => 'img-fluid w-100')); ?>
                            </div>
                        <?php endif; ?>

                        <ul class="blog-date list-unstyled d-flex flex-wrap mb-3">
                            <li class="me-4">
                                <i class="bi bi-calendar-check"></i>
                                <?php echo get_the_date('d F, Y'); ?>
                            </li>

                            <li>
                                <i class="bi bi-person-circle"></i>
                                <?php the_author(); ?>
                            </li>
                        </ul>

                        <h1 class="blog-title mb-4">
                            <?php the_title(); ?>
                        </h1>

                        <div class="blog-content">
                            <?php the_content(); ?>
                        </div>

                        <div class="blog-navigation d-flex justify-content-between mt-5 pt-4 border-top">

                            <div class="prev-post">
                                <?php previous_post_link('%link', '← Previous Post'); ?>
                            </div>

                            <div class="next-post">
                                <?php next_post_link('%link', 'Next Post →'); ?>
                            </div>

                        </div>

                    </div>

                <?php endwhile; ?>

            </div>

            <!-- Sidebar -->
            <div class="col-lg-4">

                <div class="sidebar-box p-4 border">

                    <h3 class="mb-4">Related Posts</h3>

                    <?php
                    $related = get_posts(array(
                        'post_type'      => 'post',
                        'post__not_in'   => array(get_the_ID()),
                        'posts_per_page' => 3,
                        'orderby'        => 'date',
                        'order'          => 'DESC'
                    ));

                    if (!empty($related)) :

                        foreach ($related as $post) :
                            setup_postdata($post);

                            $img = get_the_post_thumbnail_url(get_the_ID(), 'medium');

                            if (!$img) {
                                $img = NO_IMAGE;
                            }
                    ?>

                            <div class="related-post mb-4">

                                <a href="<?php the_permalink(); ?>">
                                    <img src="<?php echo $img; ?>" alt="<?php the_title_attribute(); ?>" class="img-fluid w-100 mb-3">
                                </a>

                                <div class="post_date mb-2">
                                    <?php echo get_the_date('d F Y'); ?>
                                </div>

                                <h5>
                                    <a href="<?php the_permalink(); ?>">
                                        <?php the_title(); ?>
                                    </a>
                                </h5>

                                <p>
                                    <?php echo wp_trim_words(get_the_excerpt(), 15, '...'); ?>
                                </p>

                                <a href="<?php the_permalink(); ?>" class="read-more">
                                    Read More
                                </a>

                            </div>

                        <?php
                        endforeach;
                        wp_reset_postdata();

                    else :
                        ?>

                        <p>No Related Posts Found.</p>

                    <?php endif; ?>

                </div>

            </div>

        </div>

    </div>
</section>

<?php get_footer(); ?>