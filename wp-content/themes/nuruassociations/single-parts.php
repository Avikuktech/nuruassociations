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

$post_id = get_the_ID();
$post_type = get_post_type($post_id);
$taxonomies = get_object_taxonomies($post_type);
$taxonomies_name = ($taxonomies[0]);

$terms = get_the_terms($post_id, $taxonomies_name);

if (!empty($terms) && !is_wp_error($terms)) {
    $term = $terms[0];
    $link = get_term_link($term->term_id);
}

$feature_image_side = get_field('feature_image_side');

$content = get_field('content');
$description = $content['description'];
$document = $content['document'];
$video_repeater = $content['video_repeater'];

$section_2 = get_field('section_2');
$section_2_repeater = $section_2['section_2_repeater'];
$brochure = $section_2['brochure'];


?>

<!-- Inner Banner  -->
<div class="inner-banner position-relative" style="background: url(<?= get_the_post_thumbnail_url() ?>) no-repeat center">
    <div class="container">
        <div class="banner_area_text_box text-center">
            <h2><?= get_the_title() ?></h2>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb justify-content-center mb-0">
                    <li class="breadcrumb-item"><a href="<?= home_url() ?>">Home</a></li>
                    <li class="breadcrumb-item"><a href="##"><?= ucfirst($post_type) ?></a></li>
                    <li class="breadcrumb-item"><a href="<?= $link ?>"><?= $term->name ?></a></li>
                    <li class="breadcrumb-item active" aria-current="page">M Series – Industrial Sandblasting Cabinets</li>
                </ol>
            </nav>
        </div>
    </div>
</div>

<section class="single-product-cms position-relative sec-space">
    <div class="container">
        <div class="row">
            <div class="col-lg-6 ">
                <div class="image-gallery sticky-gallery">
                    <aside class="thumbnails">
                        <?php
                        foreach ($feature_image_side as $key => $value) {
                            $image = $value['image'];
                            if (empty($image)) {
                                $image = NO_IMAGE;
                            }

                        ?>
                            <a href="javascript:void(0);" class="<?= ($key == 0) ? ('selected') : ('') ?> thumbnail" data-big="<?= $image ?>">
                                <div class="thumbnail-image" style="background-image: url(<?= $image ?>)"></div>
                            </a>

                        <?php  }

                        ?>
                    </aside>


                    <main class="primary" style="background-image: url('<?= $feature_image_side[0]['image'] ?>');"></main>


                </div>
            </div>
            <div class="col-lg-6">
                <div class="about-text pl-xl-5 pl-lg-4">
                    <h2><?= get_the_title() ?></h2>

                    <div class="accordion product-accordion" id="accordionExample">
                        <div class="card border-0">
                            <div class="card-header p-0 bg-transparent" id="headingOne">
                                <h2 class="mb-0">
                                    <button class="btn btn-link btn-block px-0 text-left" type="button" data-toggle="collapse" data-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                        Description
                                    </button>
                                </h2>
                            </div>

                            <div id="collapseOne" class="collapse show" aria-labelledby="headingOne" data-parent="#accordionExample">
                                <div class="card-body px-0">
                                    <?= $description ?>
                                </div>
                            </div>
                        </div>
                        <div class="card border-0">
                            <div class="card-header p-0 bg-transparent" id="headingTwo">
                                <h2 class="mb-0">
                                    <button class="btn btn-link btn-block px-0 text-left collapsed" type="button" data-toggle="collapse" data-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                        Documents
                                    </button>
                                </h2>
                            </div>
                            <div id="collapseTwo" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionExample">
                                <div class="card-body px-0">
                                    <ul class="list-unstyled manual-list mb-0">
                                        <?php
                                        foreach ($document as $key => $value) { ?>

                                            <li><a href="<?= $value['file'] ?>" target="_blank"><i class="bi bi-file-earmark-pdf"></i><?= $value['title'] ?></a></li>
                                        <?php }

                                        ?>

                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="card border-0">
                            <div class="card-header p-0 bg-transparent" id="headingThree">
                                <h2 class="mb-0">
                                    <button class="btn btn-link btn-block px-0 text-left collapsed" type="button" data-toggle="collapse" data-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                                        Video
                                    </button>
                                </h2>
                            </div>
                            <div id="collapseThree" class="collapse" aria-labelledby="headingThree" data-parent="#accordionExample">
                                <div class="card-body px-0">
                                    <ul class="list-unstyled mb-0">
                                        <?php

                                        foreach ($video_repeater as $key => $value) { ?>

                                            <li><a href="<?= $value['video'] ?>" target="_blank" class="btn btn-line text-dark"><i class="bi bi-play-btn-fill"></i> <?= $value['title'] ?></a></li>
                                        <?php }

                                        ?>

                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Advantages  -->
<section class="additional-features sec-space">
    <div class="container">

        <?php

        foreach ($section_2_repeater as $key => $value) { ?>

            <div class="add-features">
                <h5><?= $value['title'] ?></h5>
                <hr>
                <?= $value['content'] ?>
            </div>

        <?php }

        ?>
        <div class="d-flex mt-lg-4 mt-3">
            <a href="<?= $brochure ?>" target="_blank" class="btn btn-primary mr-3">Download Brochure</a>
            <a href="<?= home_url('/request-a-quote') ?>" class="btn btn-outline">Request A Quote</a>
        </div>
    </div>
</section>


<?php
get_footer();
