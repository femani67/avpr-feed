<?php
/**
 * Compatibility with data written by the FarsiNews theme, so switching
 * themes changes the look only and every post, widget and setting keeps working.
 *
 * - Post fields (ACF or plain meta): beforeTitle (روتیتر), lead, type (text|video|picture),
 *   video, video_download, video_download_title, gallery, download.
 * - View counter meta: my_post_viewed.
 * - Theme options array in option `my_framework` (logo, about, socials, copyright).
 */
if (!defined('ABSPATH')) exit;

if (!function_exists('get_field')) {
    function get_field($selector, $post_id = false) {
        $post_id = $post_id ?: get_the_ID();
        return $post_id ? get_post_meta($post_id, $selector, true) : '';
    }
}
if (!function_exists('the_field')) {
    function the_field($selector, $post_id = false) {
        $v = get_field($selector, $post_id);
        echo is_array($v) ? '' : $v;
    }
}

/** Read one value from the FarsiNews options array. */
function avpr_legacy_opt($key, $default = '') {
    static $o = null;
    if ($o === null) {
        $o = get_option('my_framework', []);
        if (!is_array($o)) $o = [];
    }
    if (!array_key_exists($key, $o) || $o[$key] === '' || $o[$key] === null) return $default;
    return $o[$key];
}

/** Count a view once per page load of a single post (same meta FarsiNews used). */
add_action('wp_head', function () {
    if (!is_singular('post') || is_preview()) return;
    $id = get_queried_object_id();
    if (!$id) return;
    update_post_meta($id, 'my_post_viewed', (int) get_post_meta($id, 'my_post_viewed', true) + 1);
});

/** Post kind: text, video or picture. Falls back to post formats and our [avpr_video] / [avpr_gallery] shortcodes. */
function avpr_post_kind($id = null) {
    $id = $id ?: get_the_ID();
    $t = get_field('type', $id);
    if (in_array($t, ['video', 'picture'], true)) return $t;
    $f = get_post_format($id);
    if ($f === 'video') return 'video';
    if ($f === 'image') return 'picture';
    $c = (string) get_post_field('post_content', $id);
    if (strpos($c, '[avpr_video') !== false) return 'video';
    if (strpos($c, '[avpr_gallery') !== false) return 'picture';
    return 'text';
}

/** The old printNews page (/printNews/?id=) keeps working: it redirects to the post with ?print=1. */
add_action('template_redirect', function () {
    if (is_page('printnews') && !empty($_GET['id'])) {
        $u = get_permalink((int) $_GET['id']);
        if ($u) { wp_safe_redirect(add_query_arg('print', '1', $u), 301); exit; }
    }
});
