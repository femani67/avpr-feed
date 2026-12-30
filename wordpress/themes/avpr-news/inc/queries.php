<?php
/**
 * Home page data. Category ids default to the live site's ids and can be
 * changed in نمایش ← سفارشی‌سازی ← صفحهٔ اول AVPR.
 */
if (!defined('ABSPATH')) exit;

function avpr_cfg($key) {
    $defaults = [
        'slider_cats' => '267,264,265,107', // news categories allowed in the home slider
        'video_cat'   => 262,               // ویدیو
        'iv_cat'      => 294,               // گفت‌وگو و یادداشت (interview)
        'faces_cat'   => 266,               // چهره‌ها
        'tv_cat'      => 297,               // AVPR TV
        'home_blocks' => '6,287,264,265,107,267,266,285', // ایرلاین‌ها، پروازهای بین‌المللی، ارتباطات بحران، برندینگ، رسانه، آکادمی، چهره‌ها، ایمنی
        'slider_days' => 45,                // freshness window for the slider
        'ticker'      => 1,
        'all_cat'     => 2,                 // اخبار: target of «همهٔ خبرها»
    ];
    $v = get_theme_mod('avpr_' . $key, null);
    return ($v === null || $v === '') ? $defaults[$key] : $v;
}

function avpr_ids($csv) {
    return array_values(array_filter(array_map('intval', explode(',', (string) $csv))));
}

/** Turns a slug or id list into category term objects that exist. */
function avpr_cats_from($csv) {
    $out = [];
    foreach (array_filter(array_map('trim', explode(',', (string) $csv))) as $s) {
        $t = ctype_digit($s) ? get_term((int) $s, 'category') : get_term_by('slug', sanitize_title($s), 'category');
        if ($t && !is_wp_error($t)) $out[] = $t;
    }
    return $out;
}

/** Ids already shown on the home page, so a story appears only once. */
function avpr_seen($add = null) {
    static $seen = [];
    if ($add) $seen = array_unique(array_merge($seen, (array) $add));
    return $seen;
}

function avpr_query(array $args) {
    $args += ['post_type' => 'post', 'ignore_sticky_posts' => true, 'no_found_rows' => true, 'post_status' => 'publish'];
    if (!empty($args['avpr_unique'])) {
        $args['avpr_base_excl'] = $args['post__not_in'] ?? [];
        $args['avpr_dedupe'] = true;
        $args['post__not_in'] = array_merge($args['avpr_base_excl'], avpr_seen());
        unset($args['avpr_unique']);
    }
    $q = new WP_Query($args);
    // Never leave a block half empty: if de-duplication left too few stories, allow repeats.
    $want = (int) ($args['posts_per_page'] ?? 0);
    if (!empty($args['avpr_dedupe']) && $want && $q->post_count < $want) {
        $args['post__not_in'] = $args['avpr_base_excl'] ?? [];
        $q = new WP_Query($args);
    }
    avpr_seen(wp_list_pluck($q->posts, 'ID'));
    return $q;
}

function avpr_video_ids() {
    $vc = (int) avpr_cfg('video_cat');
    if (!$vc) return [];
    return get_posts(['cat' => $vc, 'fields' => 'ids', 'posts_per_page' => 200, 'no_found_rows' => true]);
}

/** Slider: fresh news only, no videos, newest first. Falls back to older news if the window is empty. */
function avpr_slider_query($n = 5) {
    $base = ['posts_per_page' => $n, 'category__in' => avpr_ids(avpr_cfg('slider_cats')), 'post__not_in' => avpr_video_ids()];
    $q = avpr_query($base + ['date_query' => [['after' => (int) avpr_cfg('slider_days') . ' days ago']]]);
    if ($q->post_count < 3) $q = avpr_query($base);
    return $q;
}
