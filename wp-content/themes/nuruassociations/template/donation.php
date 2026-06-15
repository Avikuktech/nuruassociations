<?php

/**
 Template name: Donation Template
 */
get_header();

$home_page_id = 10;


?>

<?php include get_stylesheet_directory() . '/innerbanner/common-banner.php'; ?>



<!-- Inner Banner  -->


<section class="blogs position-relative sec-space">
    <div class="container">
        <div class="row">
            <div class="col-lg-6">
                <h2>Support Our Mission</h2>

                <p>
                    Your contribution helps us continue serving
                    newcomer families and communities.
                </p>

                <ul>
                    <li>Education Programs</li>
                    <li>Youth Development</li>
                    <li>Community Support</li>
                    <li>Settlement Services</li>
                </ul>
            </div>

            <div class="col-lg-6">

                <iframe
                    src="https://www.zeffy.com/en-US/donation-form/YOUR-FORM-ID"
                    width="100%"
                    height="900"
                    frameborder="0">
                </iframe>

            </div>
        </div>
    </div>
</section>



<?php get_footer(); ?>