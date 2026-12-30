<?php do_action('avpr_before_footer'); ?>
<footer class="site-footer">
  <div class="wrap site-footer__grid">
    <div class="fcol fcol--about">
      <?php echo avpr_logo_html('brand brand--footer'); ?>
      <?php $about = avpr_legacy_opt('about', get_bloginfo('description')); if ($about) : ?>
        <p class="site-footer__about"><?php echo wp_kses_post($about); ?></p>
      <?php endif; ?>
      <div class="site-footer__soc"><?php echo avpr_socials(); ?></div>
    </div>
    <?php
    $cols = [
        'fast'        => 'دسترسی سریع',
        'footer-menu' => 'بخش‌ها',
        'avpr_useful' => 'پیوندهای مفید',
    ];
    foreach ($cols as $loc => $title) :
        if (!has_nav_menu($loc)) continue; ?>
      <nav class="fcol" aria-label="<?php echo esc_attr($title); ?>">
        <h2 class="fcol__title"><?php echo esc_html($title); ?></h2>
        <?php wp_nav_menu(['theme_location' => $loc, 'container' => false, 'depth' => 1, 'fallback_cb' => false]); ?>
      </nav>
    <?php endforeach; ?>
    <div class="fcol fcol--trust">
      <h2 class="fcol__title">ارتباط با AVPR</h2>
      <?php if (shortcode_exists('avpr_admin_contact')) echo do_shortcode('[avpr_admin_contact]'); ?>
      <?php
      // eNamad / trust badge code saved in theme options (FarsiNews kept it in footer.php); filter lets a plugin supply it.
      $trust = apply_filters('avpr_footer_trust', avpr_legacy_opt('enamad', ''));
      if ($trust) echo '<div class="trust">' . $trust . '</div>';
      ?>
    </div>
  </div>
  <div class="site-footer__bar">
    <div class="wrap">
      <?php $copy = avpr_legacy_opt('copyright', ''); ?>
      <span><?php echo $copy ? wp_kses_post($copy) : '© ' . esc_html(avpr_fa_num(date_i18n('Y'))) . ' ' . esc_html(get_bloginfo('name')); ?></span>
      <a class="to-top" href="#top" aria-label="بالای صفحه"><i class="bi bi-arrow-up"></i></a>
    </div>
  </div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
