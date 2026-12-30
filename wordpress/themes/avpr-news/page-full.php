<?php
/*
Template Name: تمام‌عرض (بدون ستون کناری)
Template Post Type: page, post
*/
get_header(); ?>
<main id="main" class="page-full">
  <?php while (have_posts()) : the_post(); the_content(); endwhile; ?>
</main>
<?php get_footer();
