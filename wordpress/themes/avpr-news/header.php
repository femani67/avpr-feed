<!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="theme-color" content="#0B1F4D">
<?php
$fav = avpr_legacy_opt('favicon', []);
if (!has_site_icon() && is_array($fav) && !empty($fav['url'])) {
    echo '<link rel="icon" href="' . esc_url($fav['url']) . '">' . "\n";
}
wp_head();
?>
</head>
<body <?php body_class(isset($_GET['print']) ? 'is-print' : ''); ?>>
<?php wp_body_open(); ?>
<a class="skip" href="#main">رفتن به محتوا</a>

<div class="topbar">
  <div class="wrap topbar__in">
    <span class="topbar__date"><i class="bi bi-calendar3"></i> <?php echo esc_html(avpr_fa_num(date_i18n('l j F Y'))); ?></span>
    <?php if (has_nav_menu('fast')) : ?>
      <nav class="topbar__nav" aria-label="دسترسی سریع"><?php wp_nav_menu(['theme_location' => 'fast', 'container' => false, 'depth' => 1, 'fallback_cb' => false]); ?></nav>
    <?php endif; ?>
    <div class="topbar__soc"><?php echo avpr_socials(); ?></div>
  </div>
</div>

<?php // class header__comfort kept so AVPR plugins that place the Faakhte strip after the header still find it ?>
<header class="site-header header__comfort" id="top">
  <div class="wrap site-header__in">
    <button class="icon-btn menu-toggle" type="button" aria-controls="primary-nav" aria-expanded="false" aria-label="منو"><i class="bi bi-list"></i></button>
    <?php echo avpr_logo_html('brand'); ?>
    <nav class="primary-nav" id="primary-nav" aria-label="منوی اصلی">
      <?php
      wp_nav_menu([
          'theme_location' => has_nav_menu('top-menu') ? 'top-menu' : 'cat-menu',
          'container'      => false,
          'menu_class'     => 'menu',
          'depth'          => 2,
          'fallback_cb'    => function () { echo '<ul class="menu">'; wp_list_categories(['title_li' => '', 'depth' => 1, 'number' => 8, 'orderby' => 'count', 'order' => 'DESC']); echo '</ul>'; },
      ]);
      ?>
    </nav>
    <div class="site-header__tools">
      <button class="icon-btn search-toggle" type="button" aria-controls="search-panel" aria-expanded="false" aria-label="جست‌وجو"><i class="bi bi-search"></i></button>
      <a class="icon-btn avpr-cart" href="<?php echo esc_url(avpr_shop_url() . 'cart/'); ?>" aria-label="سبد خرید فروشگاه"><i class="bi bi-bag"></i><span class="avpr-cart-count" hidden>0</span></a>
    </div>
  </div>
  <div class="search-panel" id="search-panel" hidden>
    <div class="wrap"><?php get_search_form(); ?></div>
  </div>
</header>

<?php do_action('avpr_after_header'); ?>
