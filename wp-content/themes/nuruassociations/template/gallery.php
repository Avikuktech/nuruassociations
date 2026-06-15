<?php

/**
 Template name: Gallery Template
 */


get_header(); ?>



<?php include get_stylesheet_directory() . '/innerbanner/common-banner.php'; ?>


<section class="about about-cms position-relative sec-space">
    <div class="container">
        <div class="row serv-row justify-content-center">
            <?php if (have_rows('gallery_image')) : ?>
                <?php while (have_rows('gallery_image')) : the_row();
                    $image = get_sub_field('Image');
                    if (!empty($image)) :
                ?>
                        <div class="col-lg-4 col-6">
                            <a href="<?= esc_url($image); ?>" data-fancybox="gallery" data-caption="<?= esc_attr($image); ?>" class="gallery-img d-block">
                                <img src="<?= esc_url($image); ?>"
                                    alt="<?= esc_attr($image); ?>">
                            </a>
                        </div>
                <?php
                    endif;
                endwhile;
                ?>
            <?php endif; ?>
        </div>
    </div>
</section>

<script>
    Fancybox.bind("[data-fancybox='gallery']", {});
</script>

<?php get_footer(); ?>