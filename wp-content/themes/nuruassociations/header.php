<?php

/**
 * The header for our theme
 *
 * This is the template that displays all of the <head> section and everything up until <div id="content">
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package WordPress
 * @subpackage Twenty_Nineteen
 * @since Twenty Nineteen 1.0
 */
?>
<!doctype html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo('charset'); ?>" />
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?php bloginfo('name'); ?></title>
    <link rel="icon" type="image/x-icon" href="<?= BASEURL ?>images/favicon.png" />

    <!-- Fonts  -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
        href="https://fonts.googleapis.com/css2?family=Nokora:wght@100..900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
        rel="stylesheet" />

    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" />
    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css" />
    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css" />
    <link rel="stylesheet" href="<?= BASEURL ?>css/style.css" />
    <link rel="stylesheet" href="<?= BASEURL ?>css/responsive.css" />



    <?php wp_head();

    ?>


</head>




<body <?php body_class(); ?>>

    <?php wp_body_open(); ?>

    <?php
    $facebook = get_option('facebook_link');
    $twitter = get_option('twitter_link');
    $insta = get_option('instagram');
    $number = get_option('store_mobile_no');
    $store_mobile_no_1 = get_option('store_mobile_no_1');
    $email = get_option('store_email_id');

    ?>

    <!-- Header  -->
    <header class="myHeader">
        <div class="container">
            <nav class="navbar navbar-expand-lg navbar-light">
                <?php
                $custom_logo_id = get_theme_mod('custom_logo');
                $image = wp_get_attachment_image_src($custom_logo_id, 'full');
                $logo_image_url =  $image[0];
                if ($logo_image_url != '') { ?>

                    <a class="navbar-brand p-0" href="<?= home_url() ?>">

                        <img src="<?= $logo_image_url ?>" alt="">

                    </a>
                <?php
                }
                ?>
                <div
                    class="collapse navbar-collapse justify-content-end mr-3"
                    id="navbarNavAltMarkup">
                   <?php
                            wp_nav_menu( array(
                                'menu'              => 'Primary Menu',
                                'theme_location'    => 'primary',
                                'depth'             => 2,
                                'menu_class'        => 'navbar-nav',
                            ) );
                        ?>
                </div>
                <div class="nav-text">
                    <a href="" class="btn btn-primary"><i class="bi bi-suit-heart-fill mr-2"></i> Donate Now</a>
                </div>

                <button
                    class="navbar-toggler"
                    type="button"
                    data-toggle="collapse"
                    data-target="#navbarNavAltMarkup"
                    aria-controls="navbarNavAltMarkup"
                    aria-expanded="false"
                    aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
            </nav>
        </div>
    </header>