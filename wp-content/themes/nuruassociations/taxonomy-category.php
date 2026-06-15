<?php
get_header();


?>
<?php include get_stylesheet_directory() . '/innerbanner/common-banner.php'; ?>
<section class="inner-banner position-relative" style="background: url(<?= get_the_post_thumbnail_url() ?>) no-repeat center;">
    <div class="container">
        <div class="inner-banner-text text-center wow fadeInUp">
            <h2><?= single_term_title(); ?></h2> <!-- Term Name -->
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?= home_url(); ?>">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page"><?= single_term_title(); ?></li>
                </ol>
            </nav>
        </div>
    </div>
</section>

<section class="gallery gallery-cms sec-space bg-light">
    <div class="container">
        <div class="section-heading mx-auto text-center">
            <h2><?= single_term_title(); ?></h2> <!-- Again Term Name -->
        </div>
        <div class="row gallery-row">
            <?php
            if (have_posts()) :
                while (have_posts()) : the_post();
                    $id = get_the_ID();
                    $content = get_the_content();
            ?>
                    <div class="col-lg-3 col-md-4 col-6">
                        <a href="<?= get_the_post_thumbnail_url() ?>" class="gallery-img d-block" target="_blank" data-fancybox="gallery">
                            <img src=" <?= get_the_post_thumbnail_url() ?>" alt="">
                        </a>
                    </div>
            <?php
                endwhile;
                wp_reset_postdata();
            else :
                echo 'No posts found';
            endif;
            ?>

        </div>
    </div>
</section>


<?php
get_footer();
?>