<?php
if (!defined('ABSPATH')) exit;

add_action('after_setup_theme', function () {
    load_theme_textdomain('avpr-news', AVPR_THEME_DIR . '/languages');
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('automatic-feed-links');
    add_theme_support('html5', ['search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script']);
    add_theme_support('responsive-embeds');
    add_theme_support('align-wide');
    add_theme_support('post-formats', ['video', 'image']);
    add_theme_support('custom-logo', ['height' => 80, 'width' => 320, 'flex-height' => true, 'flex-width' => true]);
    // Tells AVPR plugins (Site Kit 1.17+) that this theme renders the cart,
    // interviews block, footer columns and font natively, so their FarsiNews
    // DOM fixes must stay off.
    add_theme_support('avpr-native');

    // Same names and sizes as FarsiNews, so thumbnails already on the server are reused.
    add_image_size('slider_image', 770, 350, true);
    add_image_size('slider_image2', 400, 300, true);
    add_image_size('post_image', 452, 300, true);
    add_image_size('vije_image', 820, 370, true);
    add_image_size('vije_image_small', 245, 150, true);
    add_image_size('mini_image', 400, 180, true);
    add_image_size('single_image', 315, 210, true);
    add_image_size('avpr_hero', 1100, 620, true);

    register_nav_menus([
        'top-menu'    => 'منوی اصلی هدر',
        'cat-menu'    => 'منوی دسته‌بندی',
        'footer-menu' => 'منوی فوتر',
        'fast'        => 'دسترسی سریع',
    ]);
});

add_action('widgets_init', function () {
    $common = [
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<header class="widget__header"><h3>',
        'after_title'   => '</h3></header>',
    ];
    // Ids match FarsiNews so existing widgets (ads_widget-3 and others) stay in place.
    register_sidebar(['name' => 'سایدبار سمت راست', 'id' => 'right-sidebar', 'description' => 'کنار خبرها و صفحهٔ اول'] + $common);
    register_sidebar(['name' => 'سایدبار سمت چپ', 'id' => 'left-sidebar', 'description' => 'زیر سایدبار اصلی'] + $common);
    register_sidebar(['name' => 'سایدبار بخش تصاویر', 'id' => 'picture-sidebar'] + $common);
    register_sidebar(['name' => 'سایدبار بخش ویدیو', 'id' => 'video-sidebar'] + $common);
});

add_action('wp_enqueue_scripts', function () {
    $v = AVPR_THEME_VER;
    wp_enqueue_style('bootstrap-icons', AVPR_THEME_URI . '/assets/css/bootstrap-icons.min.css', [], '1.13.1');
    wp_enqueue_style('avpr-news', AVPR_THEME_URI . '/assets/css/main.css', ['bootstrap-icons'], $v);
    wp_enqueue_script('avpr-news', AVPR_THEME_URI . '/assets/js/main.js', [], $v, true);
    wp_localize_script('avpr-news', 'AVPR_NEWS', [
        'cartApi' => avpr_cart_api(),
        'shortBase' => home_url('/n/'),
    ]);
    if (is_singular() && comments_open() && get_option('thread_comments')) {
        wp_enqueue_script('comment-reply');
    }
});

// Preload the two Farhang weights used above the fold.
add_action('wp_head', function () {
    foreach (['Regular', 'Black'] as $w) {
        printf('<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n", esc_url(AVPR_THEME_URI . "/assets/fonts/Farhang-$w.woff2"));
    }
}, 2);

add_filter('excerpt_length', fn() => 30);
add_filter('excerpt_more', fn() => '…');

add_filter('comment_form_default_fields', function ($f) { unset($f['url']); return $f; });

// "ایرلاین‌ها" instead of "دسته: ایرلاین‌ها" on category and tag pages.
add_filter('get_the_archive_title_prefix', fn($p) => (is_category() || is_tag()) ? '' : $p);

// Persian digits in comment dates (wp-parsidate converts post dates, not always comment dates).
add_filter('get_comment_date', fn($d, $f = '') => (is_admin() || in_array($f, ['c', 'U', 'Y-m-d'], true)) ? $d : avpr_fa_num($d), 20, 2);
add_filter('get_comment_time', fn($d, $f = '') => (is_admin() || in_array($f, ['c', 'U'], true)) ? $d : avpr_fa_num($d), 20, 2);
