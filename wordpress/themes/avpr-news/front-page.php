<?php
/**
 * Home page. Sections: ticker, lead slider + fresh list, latest news + sidebar,
 * interviews (avpr_iv), video band, category blocks.
 */
get_header();

?>
<main id="main" class="home">

<?php if (avpr_cfg('ticker')) :
    $tq = new WP_Query(['posts_per_page' => 8, 'ignore_sticky_posts' => true, 'no_found_rows' => true]);
    if ($tq->have_posts()) : ?>
  <div class="ticker" aria-label="سرخط خبرها">
    <div class="wrap ticker__in">
      <strong class="ticker__label"><i class="bi bi-broadcast"></i> سرخط خبرها</strong>
      <div class="ticker__viewport"><ul class="ticker__track">
        <?php while ($tq->have_posts()) : $tq->the_post(); ?>
          <li><a href="<?php the_permalink(); ?>"><?php echo esc_html(get_the_title()); ?></a></li>
        <?php endwhile; wp_reset_postdata(); ?>
      </ul></div>
    </div>
  </div>
<?php endif; endif; ?>

<?php
$sq = avpr_slider_query(5);
$fresh = avpr_query(['posts_per_page' => 4, 'avpr_unique' => true]);
?>
<section class="wrap lead" aria-label="خبرهای مهم">
  <div class="lead__slider slider" data-slider>
    <div class="slider__track">
      <?php $i = 0; while ($sq->have_posts()) : $sq->the_post(); $i++; ?>
        <article class="slide<?php echo $i === 1 ? ' is-active' : ''; ?>" aria-roledescription="اسلاید" aria-label="<?php echo esc_attr(avpr_fa_num($i) . ' از ' . avpr_fa_num($sq->post_count)); ?>">
          <a class="slide__media" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
            <?php echo avpr_thumb('vije_image', null, ['loading' => $i === 1 ? 'eager' : 'lazy', 'fetchpriority' => $i === 1 ? 'high' : 'auto']); ?>
          </a>
          <div class="slide__body">
            <?php echo avpr_cat_chip(); ?>
            <?php if ($r = avpr_rotitr()) : ?><p class="slide__rot"><?php echo esc_html($r); ?></p><?php endif; ?>
            <h2 class="slide__title"><a href="<?php the_permalink(); ?>" title="<?php echo esc_attr(get_the_title()); ?>"><?php echo esc_html(avpr_short_title()); ?></a></h2>
            <p class="slide__meta"><?php echo avpr_date(); ?></p>
          </div>
        </article>
      <?php endwhile; wp_reset_postdata(); ?>
    </div>
    <?php if ($sq->post_count > 1) : ?>
      <div class="slider__nav">
        <button type="button" class="slider__btn" data-dir="prev" aria-label="قبلی"><i class="bi bi-chevron-right"></i></button>
        <div class="slider__dots" role="tablist">
          <?php for ($d = 1; $d <= $sq->post_count; $d++) : ?>
            <button type="button" role="tab" class="slider__dot<?php echo $d === 1 ? ' is-active' : ''; ?>" aria-label="اسلاید <?php echo esc_attr(avpr_fa_num($d)); ?>"></button>
          <?php endfor; ?>
        </div>
        <button type="button" class="slider__btn" data-dir="next" aria-label="بعدی"><i class="bi bi-chevron-left"></i></button>
      </div>
    <?php endif; ?>
  </div>
  <div class="lead__side">
    <h2 class="sec-title sec-title--sm"><span>تازه‌ها</span></h2>
    <?php while ($fresh->have_posts()) : $fresh->the_post();
        get_template_part('template-parts/card', null, ['variant' => 'row', 'size' => 'mini_image', 'chip' => false, 'heading' => 'h3']);
    endwhile; wp_reset_postdata(); ?>
  </div>
</section>

<div class="wrap layout">
  <div class="layout__main">
    <section class="block" aria-labelledby="latest-h">
      <header class="sec-head"><h2 class="sec-title" id="latest-h"><span>آخرین اخبار</span></h2>
        <?php $all = get_term((int) avpr_cfg('all_cat'), 'category'); if ($all && !is_wp_error($all)) : ?><a class="sec-more" href="<?php echo esc_url(get_category_link($all)); ?>">همهٔ خبرها <i class="bi bi-arrow-left-short"></i></a><?php endif; ?>
      </header>
      <div class="list">
        <?php $lq = avpr_query(['posts_per_page' => 8, 'avpr_unique' => true]);
        while ($lq->have_posts()) : $lq->the_post();
            get_template_part('template-parts/card', null, ['variant' => 'row', 'size' => 'post_image', 'excerpt' => true]);
        endwhile; wp_reset_postdata(); ?>
      </div>
    </section>

    <?php // avpr_iv: interviews and opinion block (Site Kit skips its own copy when this marker is present)
    $iv = (int) avpr_cfg('iv_cat');
    if ($iv && ($ivt = get_term($iv, 'category')) && !is_wp_error($ivt)) :
        $ivq = avpr_query(['posts_per_page' => 4, 'cat' => $iv, 'avpr_unique' => true]);
        if ($ivq->have_posts()) : ?>
      <section class="block block--iv avpr_iv" aria-labelledby="iv-h">
        <header class="sec-head"><h2 class="sec-title" id="iv-h"><span>گفت‌وگو و یادداشت</span></h2>
          <a class="sec-more" href="<?php echo esc_url(get_category_link($ivt)); ?>">مشاهدهٔ همه <i class="bi bi-arrow-left-short"></i></a></header>
        <div class="grid grid--2">
          <?php while ($ivq->have_posts()) : $ivq->the_post();
              get_template_part('template-parts/card', null, ['variant' => 'quote', 'size' => 'mini_image']);
          endwhile; wp_reset_postdata(); ?>
        </div>
      </section>
    <?php endif; endif; ?>
  </div>
  <?php get_sidebar(); ?>
</div>

<?php
$vc = (int) avpr_cfg('video_cat');
$vq = $vc ? avpr_query(['posts_per_page' => 5, 'cat' => $vc]) : null;
if ($vq && $vq->have_posts()) : $vt = get_term($vc, 'category'); ?>
  <section class="band" aria-labelledby="media-h">
    <div class="wrap">
      <header class="sec-head sec-head--light"><h2 class="sec-title" id="media-h"><span>ویدیو</span></h2>
        <a class="sec-more" href="<?php echo esc_url(get_category_link($vt)); ?>">همهٔ ویدیوها <i class="bi bi-arrow-left-short"></i></a></header>
      <div class="band__grid">
        <?php $k = 0; while ($vq->have_posts()) : $vq->the_post(); $k++;
            if ($k === 1) {
                get_template_part('template-parts/card', null, ['variant' => 'over', 'size' => 'vije_image', 'chip' => false, 'short' => true, 'heading' => 'h3']);
                echo '<div class="band__list">';
            } else {
                get_template_part('template-parts/card', null, ['variant' => 'row', 'size' => 'mini_image', 'chip' => false, 'heading' => 'h3']);
            }
        endwhile; wp_reset_postdata(); echo '</div>'; ?>
      </div>
    </div>
  </section>
<?php endif; ?>

<div class="wrap cats">
  <?php foreach (avpr_cats_from(avpr_cfg('home_blocks')) as $cat) :
      $cq = avpr_query(['posts_per_page' => 4, 'cat' => $cat->term_id, 'avpr_unique' => true]);
      if (!$cq->have_posts()) continue;
      $kids = get_terms(['taxonomy' => 'category', 'parent' => $cat->term_id, 'hide_empty' => true, 'number' => 5]); ?>
    <section class="block catblock" aria-labelledby="cat-<?php echo (int) $cat->term_id; ?>">
      <header class="sec-head"><h2 class="sec-title" id="cat-<?php echo (int) $cat->term_id; ?>"><a href="<?php echo esc_url(get_category_link($cat)); ?>"><span><?php echo esc_html($cat->name); ?></span></a></h2>
        <?php if ($kids && !is_wp_error($kids)) : ?><ul class="subcats"><?php foreach ($kids as $kid) : ?><li><a href="<?php echo esc_url(get_category_link($kid)); ?>"><?php echo esc_html($kid->name); ?></a></li><?php endforeach; ?></ul><?php endif; ?>
      </header>
      <div class="catblock__grid">
        <?php $k = 0; while ($cq->have_posts()) : $cq->the_post(); $k++;
            get_template_part('template-parts/card', null, $k === 1 ? ['variant' => 'tile', 'size' => 'post_image', 'excerpt' => true, 'chip' => false] : ['variant' => 'mini', 'size' => 'mini_image', 'heading' => 'h4']);
        endwhile; wp_reset_postdata(); ?>
      </div>
    </section>
  <?php endforeach; ?>
</div>

</main>
<?php get_footer();
