<?php
/**
 * The header for our theme
 *
 * This is the template that displays all of the <head> section and everything up until <div id="content">
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package me-starter
 */

?>
<!doctype html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="profile" href="https://gmpg.org/xfn/11">

    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
    <?php wp_body_open(); ?>
    <header>
        <div class="container">
            <a href="<?php echo esc_url(get_home_url()); ?>"><?php the_custom_logo(); ?></a>
            <nav>
                <?php
                        wp_nav_menu(
                            array(
                                'theme_location' => 'main',
                                'menu_id'        => 'primary-menu',
                            )
                        );
                        ?>
            </nav>
        </div>
    </header>