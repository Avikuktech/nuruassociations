<?php
get_header();

$term = get_queried_object();
$term_id = $term_id = $term->term_id;
$term_name = $term_name = $term->name;
$taxonomy_name = $term->taxonomy;
$term_desc = $term->description;

if ($term && $term->parent != 0) {

    $parent_term = get_term($term->parent, $taxonomy_name);

    $parent_cat_name = $parent_term->name;
    $parent_cat_link = get_term_link($parent_term);
}

$banner_image = get_field('image', 'term_' . $term_id);

if (empty($image)) {
    $banner_image = NO_IMAGE;
}


$section_details = get_field('section_details', 'term_' . $term_id);
$section_details_content = $section_details['content'];
$section_details_image = $section_details['image'];
if (empty($section_details_image)) {
    $section_details_image = NO_IMAGE;
}
$brochure = $section_details['brochure'];

$advantages = get_field('advantages', 'term_' . $term_id);
$content = $advantages['content'];
$title = $advantages['title'];


$features = get_field('features', 'term_' . $term_id);
$features_section_title = $features['features_section_title'];
$features_repeater = $features['features_repeater'];

$overview_content = get_field('overview_content', 'term_' . $term_id);

?>

<div class="inner-banner position-relative" style="background: url(<?= $image ?>) no-repeat center">
    <div class="container">
        <div class="banner_area_text_box text-center">
            <h2><?= $term_name ?></h2>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb justify-content-center mb-0">
                    <li class="breadcrumb-item"><a href="<?= home_url() ?>">Home</a></li>
                    <li class="breadcrumb-item" aria-current="page"><a href="<?= $parent_cat_link ?>"><?= $parent_cat_name ?></a></li>
                    <li class="breadcrumb-item active" aria-current="page"><?= $term_name ?></li>
                </ol>
            </nav>
        </div>
    </div>
</div>


 <?php
        if(!empty($term_desc)){
     ?>
    <section class="single-product-cms position-relative sec-space bg-light">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <div class="about-img">
                        <img src="<?= get_field('image', 'term_' . $term_id); ?>" alt="">
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="about-text pl-xl-5 pl-lg-4">
                        <h2><?= $term->name ?></h2>
                        <?= $term_desc; ?>
                        <div class="mt-3">
                            <a href="<?= home_url('/request-a-quote') ?>" class="btn btn-outline">Request A Quote</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <?php } ?>


<?php

$args = [
    'post_type' => 'services', // change if your CPT name is different
    'posts_per_page' => -1,
    'tax_query' => [
        [
            'taxonomy' => $taxonomy_name,
            'field'    => 'term_id',
            'terms'    => $term_id,
        ]
    ]
];

$query = new WP_Query($args);

if ($query->have_posts()) :
?>

    <section class="product-listing sec-space">
        <div class="container">
            <div class="row product-row">

                <?php while ($query->have_posts()) : $query->the_post();

                    $image = get_the_post_thumbnail_url(get_the_ID(), 'medium');

                    if (empty($image)) {
                        $image = NO_IMAGE;
                    }

                ?>

                    <div class="col-md-4">
                        <div class="product-box position-relative">

                            <div class="product-img">
                                <img src="<?= $image ?>" alt="<?php the_title(); ?>">
                            </div>

                            <div class="product-text">
                                <h5>
                                    <a href="<?php the_permalink(); ?>">
                                        <?php the_title(); ?>
                                    </a>
                                </h5>

                                <div class="desc">
                                    <p><?php echo wp_trim_words(get_the_excerpt(), 15); ?></p>
                                </div>

                                <a href="<?php the_permalink(); ?>" class="btn btn-line mt-md-3 mt-2">
                                    View Product
                                </a>
                            </div>

                        </div>
                    </div>

                <?php endwhile; ?>

            </div>
        </div>
    </section>

<?php
    wp_reset_postdata();
endif;
?>






<?php
get_footer();
?>