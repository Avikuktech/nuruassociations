<?php

/**
 * The template for displaying the footer
 *
 * Contains the closing of the #content div and all content after.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package WordPress
 * @subpackage Twenty_Nineteen
 * @since Twenty Nineteen 1.0
 */

?>

<?php
$home_page_id = 27;
// // $footerbg = get_field('footer_bg_image', $home_page_id);
$facebook = get_option('facebook_link');
$twitter = get_option('twitter_link');
$youtube = get_option('youtube_link');
$info = get_option('footer_note');
$number = get_option('store_mobile_no');
$email = get_option('store_email_id');
$address = get_option('store_address');
$timing = get_option('timings');
$cp = get_option('copyright');
$insta = get_option('instagram');
$tiktok = get_option('tiktok_link');
$linkedin_link = get_option('linkedin_link');
$store_mobile_no_1 = get_option('store_mobile_no_1');

?>

<footer class="myFooter position-relative" style="background: url(images/footer-bg.jpg) no-repeat center;">
    <div class="container position-relative">
        <div class="row">
            <div class="col-lg-6">
                <a class="footer-logo navbar-brand d-block href="">
                <img src=" images/logo.png" alt="">
                </a>
            </div>
            <div class="col-lg-6">
                <p>Nuru Association 1 is committed to empowering newcomers, refugees, immigrants, children, youth, and families through education, belonging, and community support across Canada.</p>
            </div>
        </div>
        <hr>
        <div class="row footer-row">
            <div class="col-md-3">
                <h3>Company</h3>
                <ul class="navbar-nav">
                    <li class="nav-item active "><a href="" class="nav-link">Home</a></li>
                    <li class="nav-item"><a href="" class="nav-link">About Us</a></li>
                    <li class="nav-item"><a href="" class="nav-link">Services</a></li>
                    <li class="nav-item"><a href="" class="nav-link">Our Network</a></li>
                    <li class="nav-item"><a href="" class="nav-link">Inspection &amp; Audit</a></li>
                    <li class="nav-item"><a href="" class="nav-link">Gallery</a></li>
                    <li class="nav-item"><a href="" class="nav-link">News</a></li>
                    <li class="nav-item"><a href="" class="nav-link">Contact Us</a></li>
                </ul>
            </div>
            <div class="col-md-3">
                <h3>Our Services</h3>
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" href="">Privacy Policy</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="">Company Policy</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="">Terms &amp; Conditions</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="">Insurance Policy</a>
                    </li>
                </ul>
            </div>
            <div class="col-lg-3">
                <h3>Contact Us</h3>
                <ul class="contact-list list-unstyled">
                    <li>
                        <a href="tel:+1 647-904-5061" class="con-box d-flex align-items-center position-relative">
                            <i class="bi bi-telephone-fill"></i>
                            <h5>+1 647-904-5061</h5>
                        </a>
                    </li>
                    <li>
                        <a href="mailto:contact@nuruassociation1.com" class="con-box d-flex align-items-center position-relative">
                            <i class="bi bi-envelope-fill"></i>
                            <h5>contact@nuruassociation1.com</h5>
                        </a>
                    </li>
                    <li>
                        <div class="con-box d-flex align-items-center position-relative">
                            <i class="bi bi-geo-alt-fill"></i>
                            <h5>109-20 Graydon hall Dr,
                                North York Toronto ,
                                Ontario , M3A 2Z9 ,Canada</h5>
                        </div>
                    </li>
                </ul>
            </div>
            <div class="col-md-3">
                <h3>Newsletter</h3>
                <div class="email-subscribers position-relative">
                    <input type="email" placeholder="Subscribe" class="form-control">
                    <button type="submit" class="send-btn"><i class="bi bi-send-fill"></i></button>
                </div>
                <ul class="list-unstyled social-list d-flex mb-0  mt-3">
                    <li>
                        <a href=""><i class="bi bi-facebook"></i></a>
                    </li>
                    <li>
                        <a href=""><i class="bi bi-instagram"></i></a>
                    </li>
                    <li>
                        <a href=""><i class="bi bi-twitter"></i></a>
                    </li>
                </ul>
            </div>
        </div>
        <div class="copyright d-flex justify-content-between">
            <p>copyright 2025 <a href="<?= BASEURL ?>"><?= bloginfo('name') ?></a> All rights reserved. Designed &amp; Developed By <a href="https://www.techwarehut.com/" target="_blank">Techware Hut</a> </p>
            <a href="" class="ml-auto mr-lg-5 mr-md-4">Privacy Policy</a>
            <a href="">Terms & Conditions</a>
        </div>
    </div>
</footer>


</body>

</html>