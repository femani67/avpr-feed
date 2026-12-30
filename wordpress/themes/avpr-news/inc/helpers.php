<?php
if (!defined('ABSPATH')) exit;

function avpr_fa_num($s) {
    return strtr((string) $s, ['0' => '۰', '1' => '۱', '2' => '۲', '3' => '۳', '4' => '۴', '5' => '۵', '6' => '۶', '7' => '۷', '8' => '۸', '9' => '۹']);
}

/** Featured image or a quiet branded placeholder; never an empty frame. */
function avpr_thumb($size = 'post_image', $post = null, $attr = []) {
    $post = get_post($post);
    if ($post && has_post_thumbnail($post)) {
        return get_the_post_thumbnail($post, $size, $attr + ['loading' => 'lazy', 'decoding' => 'async']);
    }
    return '<span class="noimg" aria-hidden="true"><img src="' . esc_url(AVPR_THEME_URI . '/assets/img/placeholder.svg') . '" alt=""></span>';
}

/** روتیتر */
function avpr_rotitr($id = null) {
    $v = get_field('beforeTitle', $id ?: get_the_ID());
    return is_string($v) ? trim($v) : '';
}

/** Short headline for tight places: meta avpr_short_title, else the title up to the first ؟ or ؛ */
function avpr_short_title($id = null) {
    $id = $id ?: get_the_ID();
    $s = trim((string) get_post_meta($id, 'avpr_short_title', true));
    if ($s !== '') return $s;
    $t = get_the_title($id);
    if (preg_match('/^(.{12,}?)([؟؛])/u', $t, $m)) return trim($m[1]) . ($m[2] === '؟' ? '؟' : '');
    return $t;
}

function avpr_reading_minutes($id = null) {
    $c = wp_strip_all_tags(strip_shortcodes((string) get_post_field('post_content', $id ?: get_the_ID())));
    $words = count(preg_split('/\s+/u', trim($c), -1, PREG_SPLIT_NO_EMPTY));
    return max(1, (int) ceil($words / 220));
}

function avpr_views($id = null) {
    return (int) get_post_meta($id ?: get_the_ID(), 'my_post_viewed', true);
}

/** The most specific category, preferring Yoast's primary category when set. */
function avpr_primary_cat($id = null) {
    $id = $id ?: get_the_ID();
    $pid = (int) get_post_meta($id, '_yoast_wpseo_primary_category', true);
    if ($pid && ($t = get_term($pid, 'category')) && !is_wp_error($t)) return $t;
    $cats = get_the_category($id);
    if (!$cats) return null;
    usort($cats, fn($a, $b) => ($b->parent ? 1 : 0) - ($a->parent ? 1 : 0));
    return $cats[0];
}

function avpr_cat_chip($id = null) {
    $c = avpr_primary_cat($id);
    if (!$c) return '';
    return '<a class="chip" href="' . esc_url(get_category_link($c)) . '">' . esc_html($c->name) . '</a>';
}

/** Date as WordPress formats it (wp-parsidate turns it into Jalali with Persian digits). */
function avpr_date($id = null) {
    return esc_html(avpr_fa_num(get_the_date('', $id ?: get_the_ID())));
}

function avpr_kind_badge($id = null) {
    $k = avpr_post_kind($id);
    if ($k === 'video') return '<span class="kind kind--video" title="ویدیو"><i class="bi bi-play-fill"></i></span>';
    if ($k === 'picture') return '<span class="kind kind--pic" title="فوتواستوری"><i class="bi bi-images"></i></span>';
    return '';
}

function avpr_shop_url() { return apply_filters('avpr_shop_url', home_url('/shop/')); }
function avpr_cart_api() { return apply_filters('avpr_cart_api', home_url('/shop/wp-json/wc/store/v1/cart')); }

function avpr_logo_html($class = 'brand') {
    $h = '';
    if (has_custom_logo()) {
        $h = get_custom_logo();
    } else {
        $img = avpr_legacy_opt('logo_image', []);
        $url = is_array($img) ? ($img['url'] ?? '') : '';
        if ($url) {
            $h = '<a href="' . esc_url(home_url('/')) . '" rel="home"><img src="' . esc_url($url) . '" alt="' . esc_attr(get_bloginfo('name')) . '"></a>';
        } else {
            $h = '<a href="' . esc_url(home_url('/')) . '" rel="home" class="brand__text"><strong>AVPR</strong><span>' . esc_html(get_bloginfo('name')) . '</span></a>';
        }
    }
    return '<div class="' . esc_attr($class) . '">' . $h . '</div>';
}

/** Social links from the FarsiNews options, shown with Bootstrap Icons. */
function avpr_socials() {
    $map = ['telegram' => 'telegram', 'instagram' => 'instagram', 'twitter' => 'twitter-x', 'facebook' => 'facebook', 'bale' => 'chat-dots', 'eitaa' => 'chat-square-text', 'aparat' => 'play-btn', 'linkedin' => 'linkedin'];
    $names = ['telegram' => 'تلگرام', 'instagram' => 'اینستاگرام', 'twitter' => 'ایکس', 'facebook' => 'فیسبوک', 'bale' => 'بله', 'eitaa' => 'ایتا', 'aparat' => 'آپارات', 'linkedin' => 'لینکدین'];
    $out = '';
    foreach ($map as $k => $icon) {
        $u = $k === 'linkedin' ? (class_exists('AVPR_Site_Kit') ? AVPR_Site_Kit::link('avpr_linkedin') : get_option('avpr_linkedin', '')) : avpr_legacy_opt($k, '');
        if (!$u) continue;
        $out .= '<a class="soc soc--' . esc_attr($k) . '" href="' . esc_url($u) . '" target="_blank" rel="noopener" aria-label="' . esc_attr($names[$k]) . '"><i class="bi bi-' . esc_attr($icon) . '"></i></a>';
    }
    return $out;
}

/** Breadcrumb: Yoast's when available, otherwise a simple one. */
function avpr_breadcrumb() {
    if (function_exists('yoast_breadcrumb')) {
        $b = yoast_breadcrumb('<nav class="crumbs" aria-label="مسیر">', '</nav>', false);
        if ($b) { echo $b; return; }
    }
    echo '<nav class="crumbs" aria-label="مسیر"><a href="' . esc_url(home_url('/')) . '">خانه</a>';
    if (is_singular('post') && ($c = avpr_primary_cat())) {
        echo ' <i class="bi bi-chevron-left"></i> <a href="' . esc_url(get_category_link($c)) . '">' . esc_html($c->name) . '</a>';
    }
    echo '</nav>';
}
