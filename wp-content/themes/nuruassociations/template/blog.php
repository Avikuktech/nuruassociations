<?php

/**
 Template name: Blog Template
 */
get_header(); ?>

<div class="bd_main">

    <?php include get_stylesheet_directory() . '/innerbanner/common-banner.php'; ?>
    <!-- Blogs  -->
    <section class="blogs position-relative sec-space">
        <div class="container">
            <div class="row product-row">
                <?php
                $paged = max(1, get_query_var('paged'));

                $args = array(
                    'post_type'      => 'post',
                    'posts_per_page' => 10,
                    'paged'          => $paged,
                    'orderby'        => 'date',
                    'order'          => 'DESC'
                );

                $blogs = new WP_Query($args);
                ?>



                <?php
                if ($blogs->have_posts()) :

                    while ($blogs->have_posts()) :
                        $blogs->the_post();

                        $img = get_the_post_thumbnail_url(get_the_ID(), 'full');
                        if (empty($img)) {
                            $img = NO_IMAGE;
                        }
                ?>

                        <div class="col-lg-4 col-md-6">
                            <div class="blog-box">

                                <a href="<?php the_permalink(); ?>" class="blog-img d-block">
                                    <img src="<?php echo esc_url($img); ?>" alt="<?php the_title_attribute(); ?>">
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

                    <?php endwhile; ?>

                <?php else : ?>

                    <div class="col-12">
                        <div class="recent_post">
                            <div class="recent_post_content">
                                <p>No Blog Found.</p>
                            </div>
                        </div>
                    </div>

                <?php endif; ?>

            </div>

            <!-- Pagination -->
            <div class="pagination-wrap text-center mt-5">

                <?php
                echo paginate_links(array(
                    'base'      => str_replace(999999999, '%#%', esc_url(get_pagenum_link(999999999))),
                    'format'    => 'page/%#%/',
                    'current'   => $paged,
                    'total'     => $blogs->max_num_pages,
                    'prev_text' => '« Prev',
                    'next_text' => 'Next »',
                ));
                ?>

            </div>

            <?php wp_reset_postdata(); ?>
        </div>
</div>
</section>


</div>

<?php get_footer(); ?>