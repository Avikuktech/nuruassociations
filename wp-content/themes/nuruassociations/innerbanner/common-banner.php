<?php
$banner_image = get_the_post_thumbnail_url();

?>

<div class="inner-banner position-relative" style="background: url(<?= ($banner_image != '') ? ($banner_image) : (DEFAULT_BANNER) ?>) no-repeat center">
    <div class="container">
        <div class="banner_area_text_box text-center">
            <h2><?= get_the_title() ?></h2>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb justify-content-center mb-0">
                    <li class="breadcrumb-item"><a href="<?= home_url() ?>">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page"><?= get_the_title() ?></li>
                </ol>
            </nav>
        </div>
    </div>
</div>

<?php  ?>