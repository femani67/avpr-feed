<?php get_header(); ?>
<main id="main" class="wrap layout layout--single">
  <div class="layout__main">
  <?php while (have_posts()) : the_post();
      $kind = avpr_post_kind();
      $rot = avpr_rotitr();
      $lead = get_field('lead');
      $lead = is_string($lead) ? trim($lead) : '';
      ?>
    <article <?php post_class('story story--' . $kind); ?>>
      <header class="story__head">
        <?php avpr_breadcrumb(); ?>
        <?php if ($rot) : ?><p class="story__rot"><?php echo esc_html($rot); ?></p><?php endif; ?>
        <h1 class="story__title"><?php the_title(); ?></h1>
        <?php if ($lead) : ?><p class="story__lead"><?php echo wp_kses_post($lead); ?></p>
        <?php elseif (has_excerpt()) : ?><p class="story__lead"><?php echo esc_html(get_the_excerpt()); ?></p><?php endif; ?>
        <div class="story__meta">
          <span><i class="bi bi-calendar3"></i> <time datetime="<?php echo esc_attr(get_the_date('c')); ?>"><?php echo avpr_date(); ?> - <?php echo esc_html(avpr_fa_num(get_the_time())); ?></time></span>
          <span><i class="bi bi-clock"></i> <?php echo esc_html(avpr_fa_num(avpr_reading_minutes())); ?> دقیقه مطالعه</span>
          <?php if (($views = avpr_views()) > 20) : ?><span><i class="bi bi-eye"></i> <?php echo esc_html(avpr_fa_num(number_format_i18n($views))); ?> بازدید</span><?php endif; ?>
          <span class="story__tools">
            <button type="button" class="tool" data-copy="<?php echo esc_attr(home_url('/n/' . get_the_ID())); ?>" aria-label="کپی پیوند کوتاه"><i class="bi bi-link-45deg"></i></button>
            <button type="button" class="tool" data-print aria-label="چاپ"><i class="bi bi-printer"></i></button>
            <button type="button" class="tool" data-font="+1" aria-label="درشت‌تر کردن متن"><i class="bi bi-plus-lg"></i></button>
            <button type="button" class="tool" data-font="-1" aria-label="ریزتر کردن متن"><i class="bi bi-dash-lg"></i></button>
          </span>
        </div>
      </header>

      <?php
      $video = get_field('video');
      if ($kind === 'video' && $video && is_string($video)) :
          $u = filter_var($video, FILTER_VALIDATE_URL); ?>
        <figure class="story__video">
          <?php if ($u && preg_match('/\.(mp4|webm)(\?|$)/i', $u)) : ?>
            <video controls preload="metadata" playsinline <?php if (has_post_thumbnail()) echo 'poster="' . esc_url(get_the_post_thumbnail_url(null, 'large')) . '"'; ?>><source src="<?php echo esc_url($u); ?>"></video>
          <?php else : echo wp_kses($video, ['iframe' => ['src' => [], 'width' => [], 'height' => [], 'allow' => [], 'allowfullscreen' => [], 'frameborder' => [], 'style' => []], 'div' => ['class' => [], 'style' => [], 'id' => []], 'script' => ['src' => [], 'type' => []], 'span' => ['class' => [], 'style' => []]]); endif; ?>
        </figure>
      <?php elseif (has_post_thumbnail() && strpos(get_the_content(), '[avpr_video') === false && strpos(get_the_content(), '[avpr_gallery') === false) :
          $cap = get_the_post_thumbnail_caption(); ?>
        <figure class="story__hero">
          <?php the_post_thumbnail('large', ['loading' => 'eager', 'fetchpriority' => 'high']); ?>
          <?php if ($cap) : ?><figcaption><?php echo esc_html($cap); ?></figcaption><?php endif; ?>
        </figure>
      <?php endif; ?>

      <div class="story__body entry posts_desc" data-entry>
        <?php the_content(); ?>
        <?php wp_link_pages(['before' => '<nav class="pages">', 'after' => '</nav>']); ?>
      </div>

      <?php
      $gallery = get_field('gallery');
      if ($kind === 'picture' && is_array($gallery) && $gallery) : ?>
        <div class="story__gallery">
          <?php foreach ($gallery as $img) :
              $id = is_array($img) ? ($img['ID'] ?? $img['id'] ?? 0) : (int) $img;
              if (!$id) continue; ?>
            <figure><a href="<?php echo esc_url(wp_get_attachment_image_url($id, 'full')); ?>"><?php echo wp_get_attachment_image($id, 'large', false, ['loading' => 'lazy']); ?></a>
              <?php if ($c = wp_get_attachment_caption($id)) : ?><figcaption><?php echo esc_html($c); ?></figcaption><?php endif; ?></figure>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>

      <?php foreach (['download' => 'دریافت تصاویر', 'video_download' => (get_field('video_download_title') ?: 'دریافت ویدیو')] as $f => $label) :
          $dl = get_field($f);
          if ($dl && is_string($dl)) : ?>
          <p class="story__dl"><a class="btn" href="<?php echo esc_url($dl); ?>"><i class="bi bi-download"></i> <?php echo esc_html($label); ?></a></p>
      <?php endif; endforeach; ?>

      <footer class="story__foot">
        <?php the_tags('<div class="tags"><span class="tags__label">برچسب‌ها:</span> ', '', '</div>'); ?>
        <?php if (!class_exists('AVPR_Site_Kit')) : // Site Kit adds a richer share box after the text ?>
        <div class="share" aria-label="هم‌رسانی">
          <span>هم‌رسانی:</span>
          <?php $su = rawurlencode(home_url('/n/' . get_the_ID())); $st = rawurlencode(get_the_title()); ?>
          <a href="https://t.me/share/url?url=<?php echo $su; ?>&amp;text=<?php echo $st; ?>" target="_blank" rel="noopener" aria-label="تلگرام"><i class="bi bi-telegram"></i></a>
          <a href="https://wa.me/?text=<?php echo $st . '%20' . $su; ?>" target="_blank" rel="noopener" aria-label="واتس‌اپ"><i class="bi bi-whatsapp"></i></a>
          <a href="https://www.linkedin.com/sharing/share-offsite/?url=<?php echo $su; ?>" target="_blank" rel="noopener" aria-label="لینکدین"><i class="bi bi-linkedin"></i></a>
          <a href="https://twitter.com/intent/tweet?url=<?php echo $su; ?>&amp;text=<?php echo $st; ?>" target="_blank" rel="noopener" aria-label="ایکس"><i class="bi bi-twitter-x"></i></a>
          <button type="button" data-copy="<?php echo esc_attr(home_url('/n/' . get_the_ID())); ?>" aria-label="کپی پیوند"><i class="bi bi-link-45deg"></i></button>
        </div>
        <?php endif; ?>
      </footer>
    </article>

    <?php
    $cats = wp_get_post_categories(get_the_ID());
    $rq = new WP_Query(['posts_per_page' => 4, 'category__in' => $cats, 'post__not_in' => [get_the_ID()], 'ignore_sticky_posts' => true, 'no_found_rows' => true]);
    if ($rq->post_count < 4) {
        // Fill the row with the latest stories so the block never looks half empty.
        $ids = array_merge(wp_list_pluck($rq->posts, 'ID'), get_posts(['posts_per_page' => 4 - $rq->post_count, 'post__not_in' => array_merge([get_the_ID()], wp_list_pluck($rq->posts, 'ID')), 'fields' => 'ids', 'ignore_sticky_posts' => true]));
        $rq = new WP_Query(['post__in' => $ids ?: [0], 'orderby' => 'post__in', 'posts_per_page' => 4, 'ignore_sticky_posts' => true, 'no_found_rows' => true]);
    }
    if ($rq->have_posts()) : ?>
      <section class="block related" aria-labelledby="rel-h">
        <header class="sec-head"><h2 class="sec-title" id="rel-h"><span>مطالب مرتبط</span></h2></header>
        <div class="grid grid--4">
          <?php while ($rq->have_posts()) : $rq->the_post(); get_template_part('template-parts/card', null, ['variant' => 'tile', 'size' => 'post_image', 'chip' => false, 'heading' => 'h3']); endwhile; wp_reset_postdata(); ?>
        </div>
      </section>
    <?php endif; ?>

    <?php if (comments_open() || get_comments_number()) comments_template(); ?>
  <?php endwhile; ?>
  </div>
  <?php get_sidebar(); ?>
</main>
<?php get_footer();
