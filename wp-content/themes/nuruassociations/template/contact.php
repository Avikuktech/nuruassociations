<?php

/**

 Template name: Contact Template

*/

get_header();

?>



<?php

	$address = get_option( 'store_address');

	$number = get_option( 'store_mobile_no');

	$email = get_option( 'store_email_id');

	$timing = get_option( 'timings');

	

	$facebook = get_option( 'facebook_link');

	$twitter = get_option( 'twitter_link');

	$insta = get_option( 'instagram');

	$youtube = get_option( 'youtube_link');

	$conhead = get_field('contact_heading');

	$map = get_option('contact_map');

	$faqhead = get_field('faq_heading');

	$faqimg = get_field('faq_image');

	if($faqimg == '') {

		$faqimg = NO_IMAGE;

	}

	$faqtext = get_field('faq_text');



?>

<?php include get_stylesheet_directory() . '/innerbanner/common-banner.php'; ?>
 <!-- Contact  -->
 <section class="contact position-relative sec-space">
        <div class="container">
            <div class="row">
                <div class="col-md-4 wow fadeInLeft">
                    <div class="about-img h-100">
                        <img src="<?=get_field('contact_page_side_image')?>" alt="">
                    </div>
                </div>
                <div class="col-md-8">
                    <div class="about-text">
                        <h6><strong>Contact</strong></h6>
                        <h2>Enquiry Form</h2>
                        <p><?=get_the_content()?></p>
                        <div class="contact-form">
                           <?=do_shortcode('[contact-form-7 id="2256be9" title="Contact form 1"]')?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="contact-map sec-space pt-0">
        <div class="container">
            <iframe src="<?=$map?>" width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
    </section>







<script>

    $(document).ready(function(){

        // Ensure only one accordion is open at a time

        $('#accordion .collapse').on('show.bs.collapse', function () {

            // When a new item is opened, collapse the previously opened one

            $('#accordion .collapse.show').collapse('hide');

        });

    });

</script>



<?php get_footer(); ?>