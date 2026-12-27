<?php
/**
 * Plugin Name: فاخته رایگان (بدون اشتراک)
 * Description: روی سایت اصلی و فروشگاه نصب می‌شود. تا وقتی فعال است، همهٔ ابزارهای اپ فاخته بدون قفل و بدون اشتراک باز است: قفل ابزارها برداشته و منتشر می‌شود و هر کاربری که وارد شود دسترسی کامل می‌گیرد. کد پرداخت و اشتراک افزونهٔ فاخته دست‌نخورده می‌ماند؛ با غیرفعال کردن این افزونه همه‌چیز به حالت قبل برمی‌گردد (قفل‌های قبلی و حساب‌هایی که این افزونه باز کرده بود).
 * Version: 1.1.2
 * Author: AVPR
 */
if (!defined('ABSPATH')) exit;

final class AVPR_Faakhte_Free {
    const MARK = '2100-01-01 00:00:00';   // accounts opened by this plugin carry this exact date, so they can be reverted
    static function shop() { return class_exists('WooCommerce'); }
    static function init() {
        add_action('wp_head', [__CLASS__, 'front'], 99);
        add_action('template_redirect', [__CLASS__, 'redirect'], 1);
        if (self::shop()) return;   // on the shop only the sales parts are hidden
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
    static function on() { if (self::shop()) return; self::open_locks(); self::open_accounts(); set_transient('avpr_free_tick', 1, 10 * MINUTE_IN_SECONDS); }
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
        if (self::shop()) return;
        global $wpdb; $t = self::table();
        if ($t) $wpdb->query($wpdb->prepare("UPDATE $t SET premium_until=NULL WHERE premium_until=%s", self::MARK));
        $s = get_option('avpr_free_locks_saved', null);
        if ($s === '__default__') delete_option('faakhte_locks'); elseif (is_array($s)) update_option('faakhte_locks', $s, false);
        delete_option('avpr_free_locks_saved'); delete_transient('avpr_free_tick');
        if (function_exists('faakhte_publish')) faakhte_publish();
    }
    /* the subscription product pages lead to the free app page */
    static function redirect() {
        $u = $_SERVER['REQUEST_URI'] ?? '';
        if (preg_match('#/product/faakhte-(app-premium|premium|org|team)#', rawurldecode($u))) { wp_redirect('https://avpr.ir/faakhte-app/', 302); exit; }
    }
    /* hide what is still sold or called «ویژه» on the pages made by other plugins */
    static function front() {
        if (is_admin()) return; ?>
<style id="avpr-free">.fka-prem,.fkg-org,.fkx-prem,.fkx-orgs,.fkp-band{display:none!important}</style>
<script>document.addEventListener('DOMContentLoaded',function(){
var bad=/نسخهٔ ویژه|نسخه ویژه|اشتراک فردی|اشتراک سازمانی|اشتراک ویژه|خرید اشتراک/;
document.querySelectorAll('details').forEach(function(d){var s=d.querySelector('summary');if(s&&bad.test(s.textContent)&&!/تقویم/.test(s.textContent))d.remove()});
document.querySelectorAll('a[href*="faakhte-app-premium"],a[href*="faakhte-premium"],a[href*="faakhte-org"],a[href*="#fkx-ind"],a[href*="#fkx-org"]').forEach(function(a){if(/اشتراک|ویژه|خرید/.test(a.textContent)){a.remove()}else{a.href='https://avpr.ir/faakhte-app/'}});
document.querySelectorAll('.fkx-hero a,.fka-hero a').forEach(function(a){if(/اشتراک/.test(a.textContent))a.remove()});
document.querySelectorAll('.fkx-cards .pill,.fka-feat .pill,.fka-feat .tag').forEach(function(x){if(x.textContent.trim()==='ویژه')x.remove()});
document.querySelectorAll('p.sec').forEach(function(p){if(/اشتراک نسخهٔ ویژهٔ اپ و /.test(p.textContent))p.textContent='تقویم رومیزی ۱۴۰۶ با کارت‌های نگارگری.'});
var f=document.querySelector('.fka-faq');if(f&&!f.querySelector('.avpr-free-q')){var q=document.createElement('details');q.className='avpr-free-q';q.innerHTML='<summary>برای ابزارهای تخصصی باید اشتراک بخرم؟</summary><p>نه. همهٔ ابزارهای فاخته، از لاگ‌بوک خلبان و زمان‌سنج پرواز با GPS تا لاگ‌بوک مهندسی و ابزارهای ایمنی، فرودگاه، کیترینگ و روابط عمومی، بدون اشتراک در دسترس است. اگر با شمارهٔ موبایل وارد شوید، داده‌هایتان روی حساب شما پشتیبان‌گیری می‌شود.</p>';var first=f.querySelector('details');if(first&&first.nextSibling)f.insertBefore(q,first.nextSibling);else f.appendChild(q)}
});</script>
<?php }
    static function notice() {
        if (self::shop()) return;
        $s = get_current_screen(); if (!$s || !in_array($s->id, ['plugins', 'dashboard'], true) || !current_user_can('manage_options')) return;
        global $wpdb; $t = self::table(); $n = $t ? (int) $wpdb->get_var($wpdb->prepare("SELECT COUNT(*) FROM $t WHERE premium_until=%s", self::MARK)) : 0;
        echo '<div class="notice notice-info"><p><b>فاخته رایگان است.</b> قفل همهٔ ابزارها برداشته شده و ' . esc_html(number_format_i18n($n)) . ' حساب دسترسی کامل دارند. برای برگرداندن اشتراک، افزونهٔ «فاخته رایگان» را غیرفعال کنید.</p></div>';
    }
}
AVPR_Faakhte_Free::init();
