<?php
/**
 * Plugin Name: فاخته رایگان (بدون اشتراک)
 * Description: تا وقتی فعال است، همهٔ ابزارهای اپ فاخته بدون قفل و بدون اشتراک باز است: قفل ابزارها برداشته و منتشر می‌شود و هر کاربری که وارد شود دسترسی کامل می‌گیرد. کد پرداخت و اشتراک افزونهٔ فاخته دست‌نخورده می‌ماند؛ با غیرفعال کردن این افزونه همه‌چیز به حالت قبل برمی‌گردد (قفل‌های قبلی و حساب‌هایی که این افزونه باز کرده بود).
 * Version: 1.0.0
 * Author: AVPR
 */
if (!defined('ABSPATH')) exit;

final class AVPR_Faakhte_Free {
    const MARK = '2100-01-01 00:00:00';   // accounts opened by this plugin carry this exact date, so they can be reverted
    static function init() {
        add_action('init', [__CLASS__, 'tick'], 30);
        add_filter('rest_post_dispatch', [__CLASS__, 'rest'], 20, 3);
        add_action('admin_notices', [__CLASS__, 'notice']);
        register_activation_hook(__FILE__, [__CLASS__, 'on']);
        register_deactivation_hook(__FILE__, [__CLASS__, 'off']);
    }
    static function table() { global $wpdb; $t = $wpdb->prefix . 'faakhte_users'; return $wpdb->get_var($wpdb->prepare('SHOW TABLES LIKE %s', $t)) === $t ? $t : ''; }
    static function open_accounts() {
        global $wpdb; $t = self::table(); if (!$t) return 0;
        return (int) $wpdb->query($wpdb->prepare("UPDATE $t SET premium_until=%s WHERE premium_until IS NULL OR premium_until < UTC_TIMESTAMP()", self::MARK));
    }
    static function open_locks() {
        if (get_option('avpr_free_locks_saved', null) === null) {
            $cur = get_option('faakhte_locks', null);
            update_option('avpr_free_locks_saved', is_array($cur) ? $cur : '__default__', false);
        }
        if (get_option('faakhte_locks', null) !== []) { update_option('faakhte_locks', [], false); if (function_exists('faakhte_publish')) faakhte_publish(); }
    }
    static function on() { self::open_locks(); self::open_accounts(); set_transient('avpr_free_tick', 1, 10 * MINUTE_IN_SECONDS); }
    static function tick() {
        if (get_transient('avpr_free_tick')) return;
        set_transient('avpr_free_tick', 1, 10 * MINUTE_IN_SECONDS);
        self::open_locks(); self::open_accounts();
    }
    /* a user who signs in for the first time gets full access in the same response */
    static function rest($res, $server, $req) {
        if (strpos($req->get_route(), '/faakhte/v1/') !== 0 || !($res instanceof WP_REST_Response)) return $res;
        $d = $res->get_data();
        if (is_array($d) && isset($d['user']) && is_array($d['user']) && empty($d['user']['premium'])) {
            self::open_accounts();
            $d['user']['premium'] = true; $d['user']['until'] = gmdate('c', strtotime(self::MARK . ' UTC'));
            $res->set_data($d);
        }
        return $res;
    }
    static function off() {
        global $wpdb; $t = self::table();
        if ($t) $wpdb->query($wpdb->prepare("UPDATE $t SET premium_until=NULL WHERE premium_until=%s", self::MARK));
        $s = get_option('avpr_free_locks_saved', null);
        if ($s === '__default__') delete_option('faakhte_locks'); elseif (is_array($s)) update_option('faakhte_locks', $s, false);
        delete_option('avpr_free_locks_saved'); delete_transient('avpr_free_tick');
        if (function_exists('faakhte_publish')) faakhte_publish();
    }
    static function notice() {
        $s = get_current_screen(); if (!$s || !in_array($s->id, ['plugins', 'dashboard'], true) || !current_user_can('manage_options')) return;
        global $wpdb; $t = self::table(); $n = $t ? (int) $wpdb->get_var($wpdb->prepare("SELECT COUNT(*) FROM $t WHERE premium_until=%s", self::MARK)) : 0;
        echo '<div class="notice notice-info"><p><b>فاخته رایگان است.</b> قفل همهٔ ابزارها برداشته شده و ' . esc_html(number_format_i18n($n)) . ' حساب دسترسی کامل دارند. برای برگرداندن اشتراک، افزونهٔ «فاخته رایگان» را غیرفعال کنید.</p></div>';
    }
}
AVPR_Faakhte_Free::init();
