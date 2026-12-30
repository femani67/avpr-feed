<aside class="layout__side sidebar r-sidebar" aria-label="ستون کناری">
  <div class="sidebar__in">
    <?php
    $areas = ['right-sidebar', 'left-sidebar'];
    if (is_singular('post')) {
        $k = avpr_post_kind();
        if ($k === 'video' && is_active_sidebar('video-sidebar')) array_unshift($areas, 'video-sidebar');
        if ($k === 'picture' && is_active_sidebar('picture-sidebar')) array_unshift($areas, 'picture-sidebar');
    }
    $any = false;
    foreach ($areas as $a) {
        if (is_active_sidebar($a)) { dynamic_sidebar($a); $any = true; }
    }
    if (!$any) {
        // Sensible default until widgets are placed.
        the_widget('top_post_widget', ['title' => 'پربازدیدها', 'number' => 6], ['before_widget' => '<section class="widget">', 'after_widget' => '</section>', 'before_title' => '<header class="widget__header"><h3>', 'after_title' => '</h3></header>']);
    }
    ?>
  </div>
</aside>
