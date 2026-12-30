<?php
/**
 * One story card. $args: variant (tile|row|mini|over|text), size (image size), excerpt (bool), short (bool), heading (h2|h3|h4)
 */
$a = wp_parse_args($args ?? [], ['variant' => 'tile', 'size' => 'post_image', 'excerpt' => false, 'short' => false, 'heading' => 'h3', 'chip' => true]);
$v = $a['variant'];
$h = in_array($a['heading'], ['h2', 'h3', 'h4'], true) ? $a['heading'] : 'h3';
$title = $a['short'] ? avpr_short_title() : get_the_title();
$rot = avpr_rotitr();
?>
<article class="card card--<?php echo esc_attr($v); ?>">
  <?php if ($v !== 'text') : ?>
    <a class="card__media" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
      <?php echo avpr_thumb($a['size']); ?>
      <?php echo avpr_kind_badge(); ?>
    </a>
  <?php endif; ?>
  <div class="card__body">
    <?php if ($a['chip'] && $v !== 'mini') echo avpr_cat_chip(); ?>
    <?php if ($rot && $v !== 'mini') : ?><p class="card__rot"><?php echo esc_html($rot); ?></p><?php endif; ?>
    <<?php echo $h; ?> class="card__title"><a href="<?php the_permalink(); ?>"<?php if ($a['short']) echo ' title="' . esc_attr(get_the_title()) . '"'; ?>><?php echo esc_html($title); ?></a></<?php echo $h; ?>>
    <?php if ($a['excerpt']) : ?><p class="card__ex"><?php echo esc_html(wp_trim_words(get_the_excerpt(), 26, '…')); ?></p><?php endif; ?>
    <p class="card__meta"><time datetime="<?php echo esc_attr(get_the_date('c')); ?>"><?php echo avpr_date(); ?></time></p>
  </div>
</article>
