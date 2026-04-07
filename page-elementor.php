<<?php
/*
Template Name: Elementor Full Width
*/

get_header(); ?>

<div class="elementor-fullwidth">
<?php while (have_posts()) : the_post(); ?>
    <?php the_content(); ?>
<?php endwhile; ?>
</div>

<?php get_footer(); ?>?php
/*
Template Name: Elementor Full Width
*/

get_header(); ?>

<div style="width:100%; margin:0; padding:0;">
<?php while (have_posts()) : the_post(); ?>
    <?php the_content(); ?>
<?php endwhile; ?>
</div>

<?php get_footer(); ?>