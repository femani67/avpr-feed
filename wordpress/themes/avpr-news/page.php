<?php get_header(); ?>
<main id="main" class="wrap layout layout--page">
  <div class="layout__main">
  <?php while (have_posts()) : the_post(); ?>
    <article <?php post_class('story story--page'); ?>>
      <header class="story__head"><h1 class="story__title"><?php the_title(); ?></h1></header>
      <div class="story__body entry"><?php the_content(); ?></div>
    </article>
    <?php if (comments_open() || get_comments_number()) comments_template(); ?>
  <?php endwhile; ?>
  </div>
  <?php get_sidebar(); ?>
</main>
<?php get_footer();
