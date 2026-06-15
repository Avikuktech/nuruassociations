<?php

/**
 Template name: Cooming Soon Template
 */
get_header(); ?>

<div class="bd_main">

    <?php include get_stylesheet_directory() . '/innerbanner/common-banner.php'; ?>

    <div class="inner_con ptb">
        <div class="container">

            <div id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                <?php while (have_posts()) : the_post(); ?>

                    <?php if (trim(get_the_content())) : ?>

                        <?php the_content(); ?>

                    <?php else : ?>

                        <div class="coming-soon-box">
                            <h2>Coming Soon 🚀</h2>
                            <p>We are working on this content. Please check back soon for updates.</p>
                        </div>

                    <?php endif; ?>

                <?php endwhile; ?>

                <div class="clearfix"></div>
            </div>

        </div>
    </div>

</div>

<?php get_footer(); ?>