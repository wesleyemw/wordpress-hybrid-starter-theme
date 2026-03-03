<?php
/**
 * The template for displaying all single posts
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#single-post
 *
 * @package WordPress
 * @subpackage Twenty_Twenty_One
 * @since 1.0.0
 */

get_template_part('header'); ?>

<?php
while (have_posts()):
    the_post();
    get_template_part('template-parts/content-single');
endwhile;
?>

<?php get_template_part('footer'); ?>