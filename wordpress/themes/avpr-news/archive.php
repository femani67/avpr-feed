<?php get_header(); ?>
<main id="main" class="wrap layout">
  <div class="layout__main">
    <header class="arch-head">
      <?php avpr_breadcrumb(); ?>
      <h1 class="arch-head__title"><?php
        if (is_search()) {
            printf('نتیجهٔ جست‌وجو برای «%s»', esc_html(get_search_query()));
        } elseif (is_home()) {
            echo 'آخرین اخبار';
        } else {
            echo esc_html(wp_strip_all_tags(get_the_archive_title()));
        } ?></h1>
      <?php if (!is_search() && ($d = get_the_archive_description())) : ?><div class="arch-head__desc"><?php echo wp_kses_post($d); ?></div><?php endif; ?>
      <?php if (is_category()) :
          $kids = get_terms(['taxonomy' => 'category', 'parent' => get_queried_object_id(), 'hide_empty' => true]);
          if ($kids && !is_wp_error($kids)) : ?>
        <ul class="subcats subcats--wide"><?php foreach ($kids as $kid) : ?><li><a href="<?php echo esc_url(get_category_link($kid)); ?>"><?php echo esc_html($kid->name); ?> <small><?php echo esc_html(avpr_fa_num($kid->count)); ?></small></a></li><?php endforeach; ?></ul>
      <?php endif; endif; ?>
    </header>

    <?php if (have_posts()) : ?>
      <div class="list">
        <?php $i = 0; while (have_posts()) : the_post(); $i++;
            $first = $i === 1 && !is_paged() && !is_search();
            get_template_part('template-parts/card', null, $first ? ['variant' => 'feature', 'size' => 'vije_image', 'excerpt' => true, 'heading' => 'h2'] : ['variant' => 'row', 'size' => 'post_image', 'excerpt' => true, 'heading' => 'h2']);
        endwhile; ?>
      </div>
      <?php the_posts_pagination(['mid_size' => 1, 'prev_text' => '<i class="bi bi-chevron-right"></i> قبلی', 'next_text' => 'بعدی <i class="bi bi-chevron-left"></i>', 'before_page_number' => '', 'screen_reader_text' => 'صفحه‌ها']); ?>
    <?php else : ?>
      <div class="empty">
        <p><?php echo is_search() ? 'مطلبی با این عبارت پیدا نشد. عبارت کوتاه‌تر یا واژهٔ دیگری را امتحان کنید.' : 'هنوز مطلبی در این بخش منتشر نشده است.'; ?></p>
        <?php get_search_form(); ?>
      </div>
    <?php endif; ?>
  </div>
  <?php get_sidebar(); ?>
</main>
<?php get_footer();
