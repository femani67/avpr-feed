<?php
/**
 * Plugin Name: AVPR Guard – امنیت و ورود اختصاصی
 * Description: نشانی ورود اختصاصی (به‌جای wp-login.php) با صفحهٔ ورود هم‌شکل سایت، بستن wp-login.php و wp-admin برای مهمان‌ها، محدودیت تلاش ورود، بستن XML-RPC و شمارش کاربران، هدرهای امنیتی، و پنهان‌کردن مسیرهای wp-content / wp-includes در کد صفحه. اضطراری: اگر به پنل دسترسی نداشتید، پوشهٔ این افزونه را از مدیریت فایل هاست تغییر نام دهید تا ورود پیش‌فرض برگردد.
 * Version: 1.1.0
 * Author: AVPR
 */
if (!defined('ABSPATH')) exit;

const AVPR_GUARD_SLUG = 'avpr-gate';
const AVPR_GUARD_MARK = 'AVPR Guard';

/* =========================================================
 * 1) Custom login URL
 * ======================================================= */
function avpr_guard_base_path() { return trim((string) parse_url(home_url('/'), PHP_URL_PATH), '/'); }
function avpr_guard_req_path() { return trim((string) parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH), '/'); }
function avpr_guard_login_url($q = '') { return home_url('/' . AVPR_GUARD_SLUG . '/') . ($q !== '' ? '?' . ltrim($q, '?') : ''); }
function avpr_guard_404_html() {
	$isShop = avpr_guard_base_path() === 'shop';
	$font = ''; foreach (['avpr-site-kit', 'avpr-shop-home'] as $p) { if (file_exists(WP_PLUGIN_DIR . "/$p/fonts/Farhang-Regular.woff2")) { $font = plugins_url("$p/fonts/"); break; } }
	$logo = $isShop ? home_url('/wp-content/uploads/2026/11/avpr-shop-logo.png') : home_url('/wp-content/uploads/2026/11/avpr-logo-lockup.png');
	$home = home_url('/');
	$links = $isShop
		? [[home_url('/'), 'صفحهٔ اول فروشگاه', true], [home_url('/avpr-academy/'), 'جزوه‌های آموزشی', false], [home_url('/faakhte/'), 'تقویم و اپ فاخته', false]]
		: [[home_url('/'), 'صفحهٔ اول AVPR', true], [home_url('/contact-us/'), 'تماس با ما', false], [home_url('/shop/'), 'فروشگاه', false]];
	$ff = '';
	if ($font) foreach (['Regular' => 400, 'Bold' => 700, 'Black' => 900] as $n => $w) $ff .= "@font-face{font-family:'Farhang';src:url('{$font}Farhang-$n.woff2') format('woff2');font-weight:$w;font-display:swap}";
	ob_start(); ?>
<!doctype html><html lang="fa" dir="rtl"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex"><title>صفحه پیدا نشد · <?php echo esc_html(get_bloginfo('name')); ?></title>
<style><?php echo $ff; ?>
*{box-sizing:border-box}body{margin:0;min-height:100vh;background:#F7F5F0;font-family:'Farhang',Tahoma,sans-serif;color:#14213D;display:flex;flex-direction:column}
header{padding:22px 28px}header a{display:inline-flex;<?php echo $isShop ? '' : 'background:#1F3563;border-radius:14px;padding:8px 14px;'; ?>}header img{height:<?php echo $isShop ? '36' : '34'; ?>px;width:auto;display:block}
main{flex:1;display:flex;align-items:center;justify-content:center;padding:20px}
.box{max-width:620px;width:100%;text-align:center}
.sky{position:relative;height:170px;margin:0 auto 6px;max-width:520px}
.sky svg{width:100%;height:100%;overflow:visible}
.code{font-size:clamp(84px,18vw,150px);font-weight:900;line-height:1;margin:0;color:#1F3563;letter-spacing:-2px}
.code span{color:#C80000}
h1{font-size:clamp(22px,4.5vw,30px);font-weight:900;margin:14px 0 8px}
p{font-size:16px;line-height:2;color:#5A5446;margin:0 auto;max-width:460px}
form{display:flex;gap:8px;max-width:440px;margin:26px auto 0}
input{flex:1;height:50px;border-radius:14px;border:1px solid #E4DED2;background:#fff;padding:0 16px;font:inherit;font-size:15px;color:#14213D}
input:focus{outline:none;border-color:#1F3563;box-shadow:0 0 0 3px rgba(31,53,99,.12)}
button{height:50px;padding:0 20px;border:0;border-radius:14px;background:#1F3563;color:#fff;font:inherit;font-weight:700;cursor:pointer}button:hover{background:#C80000}
nav{display:flex;flex-wrap:wrap;gap:10px;justify-content:center;margin-top:22px}
nav a{height:46px;padding:0 18px;border-radius:23px;display:inline-flex;align-items:center;text-decoration:none;font-weight:700;font-size:14.5px;color:#14213D;background:#fff;border:1px solid #E4DED2;transition:.15s}
nav a:hover{border-color:#1F3563;color:#1F3563}nav a.p{background:#1F3563;border-color:#1F3563;color:#fff}nav a.p:hover{background:#C80000;border-color:#C80000}
footer{padding:20px;text-align:center;font-size:12.5px;color:#8C8573}footer i{display:inline-block;width:18px;height:2px;background:#C80000;vertical-align:middle;margin:0 8px}
@keyframes fly{0%{transform:translate(-6px,4px) rotate(-8deg)}50%{transform:translate(6px,-4px) rotate(-4deg)}100%{transform:translate(-6px,4px) rotate(-8deg)}}
.plane{animation:fly 4s ease-in-out infinite;transform-origin:center;transform-box:fill-box}
@media (prefers-reduced-motion:reduce){.plane{animation:none}}
</style></head><body>
<header><a href="<?php echo esc_url($home); ?>" aria-label="<?php echo esc_attr(get_bloginfo('name')); ?>"><img src="<?php echo esc_url($logo); ?>" alt="<?php echo esc_attr(get_bloginfo('name')); ?>"></a></header>
<main><div class="box">
<div class="sky" aria-hidden="true"><svg viewBox="0 0 520 170" fill="none">
<path d="M20 140 C 140 140, 180 60, 300 70 S 470 40, 500 20" stroke="#C9C0AC" stroke-width="2.5" stroke-dasharray="2 10" stroke-linecap="round"/>
<circle cx="20" cy="140" r="6" fill="#1F3563"/><circle cx="20" cy="140" r="12" stroke="#1F3563" stroke-opacity=".25" stroke-width="2"/>
<g transform="translate(300 52)"><g class="plane"><path d="M-34 4 L30 -2 C40 -3 46 0 46 3 C46 6 40 8 30 7 L-34 4Z" fill="#1F3563"/><path d="M4 0 L-10 -26 L-1 -26 L20 -1Z" fill="#1F3563"/><path d="M4 6 L-10 30 L-1 30 L20 6Z" fill="#26407A"/><path d="M-30 3 L-38 -12 L-32 -12 L-22 2Z" fill="#C80000"/></g></g>
<text x="500" y="12" text-anchor="middle" font-size="18" fill="#C80000" font-weight="700">?</text>
</svg></div>
<p class="code">۴<span>۰</span>۴</p>
<h1>این مسیر روی رادار ما نیست</h1>
<p>صفحه‌ای که دنبالش بودید پیدا نشد؛ شاید جابه‌جا شده یا نشانی آن اشتباه نوشته شده است. از اینجا مسیرتان را دوباره پیدا کنید.</p>
<form role="search" action="<?php echo esc_url($home); ?>" method="get"><input type="search" name="s" placeholder="<?php echo $isShop ? 'جست‌وجوی محصول…' : 'جست‌وجوی خبر و مطلب…'; ?>" aria-label="جست‌وجو"><?php if ($isShop) echo '<input type="hidden" name="post_type" value="product">'; ?><button type="submit">جست‌وجو</button></form>
<nav aria-label="پیوندهای مفید"><?php foreach ($links as $l) echo '<a' . ($l[2] ? ' class="p"' : '') . ' href="' . esc_url($l[0]) . '">' . esc_html($l[1]) . '</a>'; ?></nav>
</div></main>
<footer>AVPR<i></i>مرجع تخصصی روابط عمومی هوانوردی</footer>
</body></html>
<?php return ob_get_clean();
}
function avpr_guard_404() {
	status_header(404); nocache_headers();
	header('Content-Type: text/html; charset=utf-8');
	$h = avpr_guard_404_html(); echo get_option('avpr_guard_rw_ok') ? avpr_guard_rewrite_html($h) : $h; exit;
}
/* Same page for every not-found address on the site. */
add_action('template_redirect', function () { if (is_404()) avpr_guard_404(); }, 99);

$GLOBALS['avpr_guard_is_login'] = false;
add_action('plugins_loaded', function () {
	if (defined('WP_CLI') || (defined('DOING_CRON') && DOING_CRON)) return;
	$base = avpr_guard_base_path();
	$path = avpr_guard_req_path();
	$rel  = $base !== '' && strpos($path . '/', $base . '/') === 0 ? trim(substr($path, strlen($base)), '/') : $path;
	if ($rel === AVPR_GUARD_SLUG) { $GLOBALS['avpr_guard_is_login'] = true; $GLOBALS['pagenow'] = 'wp-login.php'; return; }
	$action = $_GET['action'] ?? '';
	if (preg_match('#(^|/)wp-(login|register)\.php$#', $rel) && $action !== 'postpass') { $GLOBALS['avpr_guard_block'] = true; }
	if (preg_match('#^wp-admin(/|$)#', $rel) && !is_user_logged_in() && !preg_match('#wp-admin/(admin-ajax|admin-post)\.php$#', $rel) && !(defined('DOING_AJAX') && DOING_AJAX)) { $GLOBALS['avpr_guard_block'] = true; }
}, 1);
add_action('wp_loaded', function () {
	if (!empty($GLOBALS['avpr_guard_block'])) avpr_guard_404();
	if (!empty($GLOBALS['avpr_guard_is_login'])) {
		global $user_login, $error, $interim_login, $action;
		@require_once ABSPATH . 'wp-login.php';
		exit;
	}
}, 1);
function avpr_guard_fix_url($url) {
	if (!is_string($url) || strpos($url, 'wp-login.php') === false) return $url;
	$q = (string) parse_url($url, PHP_URL_QUERY);
	return avpr_guard_login_url($q);
}
foreach (['site_url', 'network_site_url', 'wp_redirect', 'login_url', 'logout_url', 'lostpassword_url', 'register_url'] as $f) add_filter($f, 'avpr_guard_fix_url', 99);
add_filter('site_option_welcome_email', function ($v) { return str_replace('wp-login.php', AVPR_GUARD_SLUG . '/', (string) $v); });
remove_action('template_redirect', 'wp_redirect_admin_locations', 1000);

/* =========================================================
 * 2) Branded login page
 * ======================================================= */
add_action('login_enqueue_scripts', function () {
	$isShop = avpr_guard_base_path() === 'shop';
	$fontDir = ''; foreach (['avpr-site-kit', 'avpr-shop-home'] as $p) { if (file_exists(WP_PLUGIN_DIR . "/$p/fonts/Farhang-Regular.woff2")) { $fontDir = plugins_url("$p/fonts/"); break; } }
	$logo = $isShop ? home_url('/wp-content/uploads/2026/11/avpr-shop-logo.png') : home_url('/wp-content/uploads/2026/11/avpr-logo-lockup.png');
	$css = '';
	if ($fontDir) foreach (['Regular' => 400, 'Medium' => 500, 'Bold' => 700, 'Black' => 900] as $n => $w) $css .= "@font-face{font-family:'Farhang';src:url('{$fontDir}Farhang-$n.woff2') format('woff2');font-weight:$w;font-display:swap}";
	$css .= "
	body.login{background:#F7F5F0!important;font-family:'Farhang',Tahoma,sans-serif!important;color:#14213D;display:flex!important;flex-direction:column;align-items:center;justify-content:center;min-height:100vh}
	body.login :not(.dashicons):not([class*=dashicons]){font-family:'Farhang',Tahoma,sans-serif!important}
	#login{width:380px;max-width:calc(100% - 32px);padding:0;margin:0 auto}
	.login h1{margin-bottom:22px}
	body.login h1 a{background:url('" . esc_url($logo) . "') center/82% auto no-repeat!important;" . ($isShop ? '' : 'background-color:#1F3563!important;border-radius:18px;') . "width:260px!important;height:74px!important;margin:0 auto!important}
	.login form{background:#fff;border:1px solid #ECE6DA;border-radius:24px;box-shadow:0 18px 50px rgba(20,33,61,.08);padding:28px 26px 24px;margin-top:0}
	.login form:before{content:'ورود به پنل مدیریت';display:block;font-size:20px;font-weight:900;margin-bottom:18px;color:#14213D}
	.login label{font-size:14px;font-weight:500;color:#14213D}
	.login input[type=text],.login input[type=password],.login input[type=email]{height:50px;border-radius:14px;border:1px solid #E4DED2;background:#fff;font-size:16px;padding:0 14px;box-shadow:none;margin-top:6px}
	.login input[type=text]:focus,.login input[type=password]:focus{border-color:#1F3563;box-shadow:0 0 0 3px rgba(31,53,99,.15)}
	.login .wp-pwd .button.wp-hide-pw{height:50px;top:6px;color:#6B6455}
	.login .forgetmenot{margin-top:6px}.login .forgetmenot label{font-size:13.5px}
	body.login.wp-core-ui .button-primary{width:100%;height:52px;margin-top:16px!important;border:0!important;border-radius:14px!important;background:#1F3563!important;color:#fff!important;font-size:16px!important;font-weight:700!important;box-shadow:none!important;text-shadow:none!important;float:none!important}
	body.login.wp-core-ui .button-primary:hover,body.login.wp-core-ui .button-primary:focus{background:#C80000!important}
	.login .submit{display:block;clear:both}
	.login #nav,.login #backtoblog{text-align:center;padding:0;margin:14px 0 0;font-size:13.5px}
	.login #nav a,.login #backtoblog a{color:#1F3563;font-weight:500}.login #nav a:hover,.login #backtoblog a:hover{color:#C80000}
	.login .message,.login .notice,.login #login_error{border-radius:14px;border-inline-start:4px solid #1F3563;box-shadow:none;font-size:14px}
	.login #login_error{border-inline-start-color:#C80000}
	.login .language-switcher,.login .privacy-policy-page-link{display:none}
	.avpr-gate-foot{text-align:center;margin-top:22px;font-size:12.5px;color:#6B6455}
	.avpr-gate-foot span{display:inline-block;width:18px;height:2px;background:#C80000;border-radius:1px;vertical-align:middle;margin:0 8px}";
	echo '<style id="avpr-gate">' . $css . '</style>';
});
add_filter('login_headerurl', function () { return home_url('/'); });
add_filter('login_headertext', function () { return get_bloginfo('name'); });
add_filter('login_title', function () { return 'ورود · ' . get_bloginfo('name'); });
add_action('login_footer', function () { echo '<div class="avpr-gate-foot">AVPR<span></span>مرجع تخصصی روابط عمومی هوانوردی</div>'; });
add_filter('login_display_language_dropdown', '__return_false');

/* =========================================================
 * 3) Brute-force limit: 5 failures → 15 minutes lockout (per IP)
 * ======================================================= */
function avpr_guard_ip() { return preg_replace('/[^0-9a-f:.]/i', '', (string) ($_SERVER['REMOTE_ADDR'] ?? '')); }
add_filter('authenticate', function ($user) {
	$n = (int) get_transient('avpr_guard_fail_' . md5(avpr_guard_ip()));
	if ($n >= 5) return new WP_Error('avpr_locked', 'به دلیل چند تلاش ناموفق، ورود برای ۱۵ دقیقه بسته شد. بعداً دوباره امتحان کنید.');
	return $user;
}, 30);
add_action('wp_login_failed', function () {
	$k = 'avpr_guard_fail_' . md5(avpr_guard_ip());
	set_transient($k, (int) get_transient($k) + 1, 15 * MINUTE_IN_SECONDS);
});
add_action('wp_login', function () { delete_transient('avpr_guard_fail_' . md5(avpr_guard_ip())); });
add_filter('login_errors', function ($e) { return strpos((string) $e, '۱۵ دقیقه') !== false ? $e : 'نام کاربری یا رمز عبور درست نیست.'; });

/* =========================================================
 * 4) Hardening
 * ======================================================= */
add_filter('xmlrpc_enabled', '__return_false');
add_filter('xmlrpc_methods', function () { return []; });
add_filter('wp_headers', function ($h) { unset($h['X-Pingback']); return $h; });
remove_action('wp_head', 'wp_generator'); add_filter('the_generator', '__return_empty_string');
remove_action('wp_head', 'rsd_link'); remove_action('wp_head', 'wlwmanifest_link'); remove_action('wp_head', 'wp_shortlink_wp_head');
remove_action('wp_head', 'rest_output_link_wp_head'); remove_action('template_redirect', 'rest_output_link_header', 11);
remove_action('wp_head', 'wp_oembed_add_discovery_links');
add_action('init', function () { remove_action('wp_head', 'wc_generator_tag'); }, 99);
add_filter('style_loader_src', 'avpr_guard_strip_ver', 99); add_filter('script_loader_src', 'avpr_guard_strip_ver', 99);
function avpr_guard_strip_ver($src) { global $wp_version; return (strpos($src, 'ver=' . $wp_version) !== false) ? add_query_arg('ver', substr(md5($wp_version . AUTH_SALT), 0, 8), $src) : $src; }
/* user enumeration */
add_action('template_redirect', function () { if (!is_user_logged_in() && isset($_GET['author'])) avpr_guard_404(); }, 1);
add_filter('rest_endpoints', function ($e) {
	if (!is_user_logged_in()) foreach (array_keys($e) as $r) if (strpos($r, '/wp/v2/users') === 0) unset($e[$r]);
	return $e;
});
add_filter('wp_sitemaps_add_provider', function ($p, $name) { return $name === 'users' ? false : $p; }, 10, 2);
/* security headers */
add_action('send_headers', function () {
	if (headers_sent()) return;
	header('X-Content-Type-Options: nosniff');
	header('X-Frame-Options: SAMEORIGIN');
	header('Referrer-Policy: strict-origin-when-cross-origin');
	header('Permissions-Policy: camera=(), microphone=(), geolocation=(), payment=()');
	if (is_ssl()) header('Strict-Transport-Security: max-age=15552000');
});

/* =========================================================
 * 5) Hide wp-content / wp-includes paths in public pages
 *    Old URLs keep working; pages show /assets/… aliases.
 * ======================================================= */
function avpr_guard_map() {
	return ['wp-content/uploads/' => 'assets/media/', 'wp-content/themes/' => 'assets/t/', 'wp-content/plugins/' => 'assets/x/', 'wp-content/' => 'assets/f/', 'wp-includes/' => 'assets/core/', 'wp-admin/admin-ajax.php' => 'assets/ajax'];
}
function avpr_guard_rewrite_html($html) {
	if (!is_string($html) || $html === '') return $html;
	$base = avpr_guard_base_path(); $b = $base !== '' ? $base . '/' : '';
	$host = (string) parse_url(home_url('/'), PHP_URL_HOST);
	$rep = [];
	foreach (avpr_guard_map() as $from => $to) {
		foreach (['//' . $host . '/' . $b, '"/' . $b, "'/" . $b, '(/' . $b, ' /' . $b, '=/' . $b] as $pre) $rep[$pre . $from] = $pre . $to;
		$rep[str_replace('/', '\\/', '//' . $host . '/' . $b . $from)] = str_replace('/', '\\/', '//' . $host . '/' . $b . $to);
		$rep[str_replace('/', '\\/', '"/' . $b . $from)] = str_replace('/', '\\/', '"/' . $b . $to);
	}
	return strtr($html, $rep);
}
add_action('template_redirect', function () {
	if (is_admin() || wp_doing_ajax() || (defined('REST_REQUEST') && REST_REQUEST) || is_feed() || is_user_logged_in() && !empty($_GET['avpr_raw']) || !get_option('avpr_guard_rw_ok')) return;
	ob_start('avpr_guard_rewrite_html');
}, 0);
add_filter('woocommerce_add_to_cart_fragments', function ($f) { if (!get_option('avpr_guard_rw_ok')) return $f; foreach ($f as $k => $v) $f[$k] = avpr_guard_rewrite_html($v); return $f; }, 999);

function avpr_guard_rules() {
	$base = avpr_guard_base_path(); $rb = '/' . ($base !== '' ? $base . '/' : '');
	$r = ["<IfModule mod_rewrite.c>", "RewriteEngine On", "RewriteBase $rb"];
	foreach (avpr_guard_map() as $from => $to) $r[] = 'RewriteRule ^' . preg_quote($to, '#') . (substr($to, -1) === '/' ? '(.*)$ ' . $from . '$1' : '$ ' . $from) . ' [L,QSA]';
	$r[] = 'RewriteRule ^(xmlrpc\.php|readme\.html|license\.txt|wp-config\.php|wp-config-sample\.php)$ - [F,L]';
	$r[] = '</IfModule>';
	return $r;
}
function avpr_guard_htaccess($add) {
	$file = ABSPATH . '.htaccess';
	$cur = file_exists($file) ? (string) file_get_contents($file) : '';
	$cur = preg_replace('/\n?# BEGIN ' . preg_quote(AVPR_GUARD_MARK, '/') . '.*?# END ' . preg_quote(AVPR_GUARD_MARK, '/') . "\n?/s", "\n", $cur);
	$new = $add ? "# BEGIN " . AVPR_GUARD_MARK . "\n" . implode("\n", avpr_guard_rules()) . "\n# END " . AVPR_GUARD_MARK . "\n\n" . ltrim($cur) : ltrim($cur);
	if (!is_writable(file_exists($file) ? $file : ABSPATH)) return false;
	return file_put_contents($file, $new) !== false;
}
register_activation_hook(__FILE__, function () {
	$ok = avpr_guard_htaccess(true);
	update_option('avpr_guard_htaccess', $ok ? 'yes' : 'no', false);
	delete_option('avpr_guard_rw_ok'); // turned on only after the alias URLs are confirmed to load
});
register_deactivation_hook(__FILE__, function () { avpr_guard_htaccess(false); delete_option('avpr_guard_rw_ok'); });

/* Admin page: Settings → AVPR Guard (status + self-test that enables path hiding). */
add_action('admin_menu', function () {
	add_options_page('AVPR Guard', 'AVPR Guard (امنیت)', 'manage_options', 'avpr-guard', function () {
		if (isset($_POST['avpr_guard_test']) && check_admin_referer('avpr_guard')) {
			$probe = home_url('/assets/core/js/wp-embed.min.js');
			$r = wp_remote_get($probe, ['timeout' => 15, 'sslverify' => false]);
			$ok = !is_wp_error($r) && wp_remote_retrieve_response_code($r) === 200 && strlen(wp_remote_retrieve_body($r)) > 100;
			if (!$ok) { avpr_guard_htaccess(true); $r = wp_remote_get($probe, ['timeout' => 15, 'sslverify' => false]); $ok = !is_wp_error($r) && wp_remote_retrieve_response_code($r) === 200; }
			update_option('avpr_guard_rw_ok', $ok ? 1 : 0);
			echo '<div class="notice notice-' . ($ok ? 'success' : 'error') . '"><p>' . ($ok ? 'نشانی‌های /assets/ کار می‌کنند؛ پنهان‌سازی مسیرها روشن شد.' : 'نشانی‌های /assets/ باز نشدند؛ پنهان‌سازی خاموش ماند.') . '</p></div>';
		}
		if (isset($_POST['avpr_guard_off']) && check_admin_referer('avpr_guard')) { update_option('avpr_guard_rw_ok', 0); echo '<div class="notice notice-warning"><p>پنهان‌سازی مسیرها خاموش شد.</p></div>'; }
		echo '<div class="wrap"><h1>AVPR Guard</h1><table class="widefat striped" style="max-width:760px"><tbody>';
		echo '<tr><td>نشانی ورود</td><td><code dir="ltr">' . esc_html(avpr_guard_login_url()) . '</code></td></tr>';
		echo '<tr><td>قوانین .htaccess</td><td>' . (get_option('avpr_guard_htaccess') === 'yes' ? 'نوشته شد' : 'نوشته نشد') . '</td></tr>';
		echo '<tr><td>پنهان‌سازی مسیرهای wp-content</td><td>' . (get_option('avpr_guard_rw_ok') ? 'روشن' : 'خاموش') . '</td></tr></tbody></table>';
		echo '<form method="post" style="margin-top:16px">'; wp_nonce_field('avpr_guard');
		echo '<button class="button button-primary" name="avpr_guard_test" value="1">آزمایش و روشن‌کردن پنهان‌سازی</button> <button class="button" name="avpr_guard_off" value="1">خاموش‌کردن پنهان‌سازی</button></form>';
		echo '<p style="margin-top:20px;color:#666">اضطراری: اگر به پنل دسترسی نداشتید، از مدیریت فایل هاست نام پوشهٔ <code>wp-content/plugins/avpr-guard</code> را عوض کنید؛ ورود پیش‌فرض وردپرس برمی‌گردد.</p></div>';
	});
});
