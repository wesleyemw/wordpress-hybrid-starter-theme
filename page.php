<?php get_template_part('header'); ?>

<?php
while (have_posts()):
    the_post();
    get_template_part('template-parts/content-page');
endwhile;
?>

<?php get_template_part('footer'); ?>