<?php
/**
 * Plugin Name: AVPR – حساب کاربری
 * Description: آیکون حساب کاربری با زیرمنو کنار سبد خرید، پیشخوان تازهٔ حساب، تاریخچهٔ فایل‌های خریداری‌شده و صفحهٔ «تنظیمات و امنیت».
 * Version: 1.2.0
 * Author: AVPR
 */
if (!defined('ABSPATH')) exit;

add_action('plugins_loaded', function () {
	if (!class_exists('WooCommerce')) return;

	/* ---------- helpers ---------- */
	if (!function_exists('avpr_acc_fa')) {
		function avpr_acc_fa($s) { return strtr((string) $s, ['0'=>'۰','1'=>'۱','2'=>'۲','3'=>'۳','4'=>'۴','5'=>'۵','6'=>'۶','7'=>'۷','8'=>'۸','9'=>'۹']); }
	}
	function avpr_acc_icon($k, $size = 20) {
		$p = [
			'user'     => '<circle cx="12" cy="8" r="4"/><path d="M4 21c1.5-4 4.5-6 8-6s6.5 2 8 6"/>',
			'bag'      => '<path d="M5 8h14l-1.2 12.1a1 1 0 0 1-1 .9H7.2a1 1 0 0 1-1-.9z"/><path d="M9 8V6.5a3 3 0 0 1 6 0V8"/>',
			'dashboard'=> '<rect x="3.5" y="3.5" width="7" height="7" rx="2"/><rect x="13.5" y="3.5" width="7" height="7" rx="2"/><rect x="3.5" y="13.5" width="7" height="7" rx="2"/><rect x="13.5" y="13.5" width="7" height="7" rx="2"/>',
			'orders'   => '<path d="M6 3h12v18l-3-2-3 2-3-2-3 2z"/><path d="M9 8h6M9 12h6"/>',
			'downloads'=> '<path d="M12 4v11m0 0-4-4m4 4 4-4"/><path d="M5 20h14"/>',
			'edit-address' => '<path d="M12 21s-7-6.2-7-11.5A7 7 0 0 1 19 9.5C19 14.8 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/>',
			'edit-account' => '<rect x="3" y="5" width="18" height="14" rx="3"/><circle cx="9" cy="11" r="2"/><path d="M6 16c.6-1.5 1.7-2.2 3-2.2s2.4.7 3 2.2M14.5 10h4M14.5 13.5h3"/>',
			'avpr-settings'=> '<path d="M12 3l7 3v5.5c0 4.5-3 8-7 9.5-4-1.5-7-5-7-9.5V6z"/><path d="M9 12l2 2 4-4"/>',
			'customer-logout' => '<path d="M15 4h3a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2h-3"/><path d="M10 16l-4-4 4-4M6 12h10"/>',
			'phone'    => '<rect x="6" y="2.5" width="12" height="19" rx="2.5"/><path d="M11 18.5h2"/>',
			'lock'     => '<rect x="5" y="10.5" width="14" height="10" rx="2.5"/><path d="M8 10.5V8a4 4 0 0 1 8 0v2.5"/>',
			'register' => '<circle cx="10" cy="8" r="4"/><path d="M3 21c1.3-3.8 4-6 7-6 1.5 0 2.9.5 4 1.4"/><path d="M18 14v6M15 17h6"/>',
			'store'    => '<path d="M3.5 10 5.5 4h13l2 6z"/><path d="M5 10v10h14V10M10 20v-5h4v5"/>',
			'file'     => '<path d="M14 3H7a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V8z"/><path d="M14 3v5h5M9 13h6M9 17h4"/>',
		];
		return '<svg width="' . $size . '" height="' . $size . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . ($p[$k] ?? $p['user']) . '</svg>';
	}
	function avpr_acc_g2j($gy, $gm, $gd) {
		$g = [0,31,59,90,120,151,181,212,243,273,304,334]; $gy2 = $gm > 2 ? $gy + 1 : $gy;
		$days = 355666 + 365 * $gy + intdiv($gy2 + 3, 4) - intdiv($gy2 + 99, 100) + intdiv($gy2 + 399, 400) + $gd + $g[$gm - 1];
		$jy = -1595 + 33 * intdiv($days, 12053); $days %= 12053; $jy += 4 * intdiv($days, 1461); $days %= 1461;
		if ($days > 365) { $jy += intdiv($days - 1, 365); $days = ($days - 1) % 365; }
		if ($days < 186) { $jm = 1 + intdiv($days, 31); $jd = 1 + $days % 31; } else { $jm = 7 + intdiv($days - 186, 30); $jd = 1 + ($days - 186) % 30; }
		return [$jy, $jm, $jd];
	}
	/* Jalali dates inside the account area (orders, order view, downloads, dashboard) */
	function avpr_acc_jalali_filter($out, $format, $ts) {
		if (!$ts) return $out;
		[$y, $m, $d] = avpr_acc_g2j((int) gmdate('Y', $ts), (int) gmdate('n', $ts), (int) gmdate('j', $ts));
		$mn = ['فروردین','اردیبهشت','خرداد','تیر','مرداد','شهریور','مهر','آبان','آذر','دی','بهمن','اسفند'][$m - 1];
		$r = $d . ' ' . $mn . ' ' . $y;
		if (preg_match('/[gGhHi]/', (string) $format)) $r .= '، ساعت ' . gmdate('H:i', $ts);
		return avpr_acc_fa($r);
	}
	add_action('woocommerce_account_content', function () { add_filter('date_i18n', 'avpr_acc_jalali_filter', 99, 3); }, 1);
	add_action('woocommerce_account_content', function () { remove_filter('date_i18n', 'avpr_acc_jalali_filter', 99); }, 999);
	add_action('woocommerce_before_account_navigation', function () { add_filter('date_i18n', 'avpr_acc_jalali_filter', 99, 3); });
	add_action('woocommerce_after_account_navigation', function () { remove_filter('date_i18n', 'avpr_acc_jalali_filter', 99); });
	function avpr_acc_motif() {
		$svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 200" fill="none"><path d="M-10 175C120 170 190 70 330 82S540 40 610 26" stroke="#fff" stroke-opacity=".32" stroke-width="2.2" stroke-linecap="round" stroke-dasharray="1 11"/><path d="M40 190C170 180 260 120 380 130S560 100 650 90" stroke="#fff" stroke-opacity=".12" stroke-width="1.6" stroke-linecap="round" stroke-dasharray="1 9"/><circle cx="330" cy="82" r="4" fill="#2FAFB8"/><circle cx="330" cy="82" r="10" stroke="#2FAFB8" stroke-opacity=".45"/><g transform="translate(600 30) rotate(-18)" fill="#fff" fill-opacity=".85"><path d="M0-3 18-1.5c2 .2 2 2.8 0 3L0 3l-6 9H-10l3-10.5L-14 1l-2 4h-3l1.5-5-1.5-5h3l2 4 7-.5L-10-12h4z"/></g></svg>';
		return 'url("data:image/svg+xml,' . rawurlencode($svg) . '")';
	}
	function avpr_acc_bgicon($k, $c = '#1A37B8') { return 'url("data:image/svg+xml,' . rawurlencode(str_replace(['currentColor', 'width="20" height="20" '], [$c, 'xmlns="http://www.w3.org/2000/svg" '], avpr_acc_icon($k))) . '")'; }
	function avpr_acc_mask($k) { return 'url("data:image/svg+xml,' . rawurlencode(str_replace(['currentColor', 'width="20" height="20" '], ['#000', 'xmlns="http://www.w3.org/2000/svg" '], avpr_acc_icon($k))) . '")'; }
	function avpr_acc_user() {
		$u = wp_get_current_user();
		$name = trim($u->first_name . ' ' . $u->last_name);
		if ($name === '') $name = $u->display_name ?: $u->user_login;
		$mob = get_user_meta($u->ID, 'avpr_mobile', true) ?: get_user_meta($u->ID, 'billing_phone', true);
		return ['id' => $u->ID, 'name' => avpr_acc_fa($name), 'ini' => function_exists('mb_substr') ? mb_substr($name, 0, 1) : substr($name, 0, 1), 'mob' => $mob ? avpr_acc_fa($mob) : '', 'email' => $u->user_email];
	}
	function avpr_acc_items() {
		return ['dashboard' => 'پیشخوان', 'orders' => 'سفارش‌های من', 'downloads' => 'فایل‌های من', 'edit-account' => 'اطلاعات حساب', 'edit-address' => 'آدرس‌ها', 'avpr-settings' => 'تنظیمات و امنیت', 'customer-logout' => 'خروج'];
	}

	/* ---------- endpoint: تنظیمات و امنیت ---------- */
	add_action('init', function () { add_rewrite_endpoint('avpr-settings', EP_ROOT | EP_PAGES); });
	add_action('wp_loaded', function () { if (get_option('avpr_acc_rw') !== '1') { flush_rewrite_rules(false); update_option('avpr_acc_rw', '1'); } });
	add_filter('woocommerce_get_query_vars', function ($v) { $v['avpr-settings'] = 'avpr-settings'; return $v; });
	add_filter('woocommerce_endpoint_avpr-settings_title', function () { return 'تنظیمات و امنیت'; });

	add_filter('woocommerce_account_menu_items', function ($items) {
		$out = [];
		foreach (avpr_acc_items() as $k => $l) if (isset($items[$k]) || $k === 'avpr-settings') $out[$k] = $l;
		foreach ($items as $k => $l) if (!isset($out[$k])) $out = array_slice($out, 0, -1, true) + [$k => $l] + array_slice($out, -1, 1, true);
		return $out;
	}, 50);

	/* settings actions */
	add_action('template_redirect', function () {
		if (!is_user_logged_in() || empty($_POST['avpr_acc_do'])) return;
		if (!wp_verify_nonce($_POST['_avpr_acc'] ?? '', 'avpr_acc_settings')) return;
		$uid = get_current_user_id(); $back = wc_get_account_endpoint_url('avpr-settings');
		if ($_POST['avpr_acc_do'] === 'pw') {
			$p1 = (string) ($_POST['p1'] ?? ''); $p2 = (string) ($_POST['p2'] ?? ''); $cur = (string) ($_POST['cur'] ?? '');
			$nopass = get_user_meta($uid, 'avpr_otp_nopass', true);
			if (!$nopass && !wp_check_password($cur, wp_get_current_user()->user_pass, $uid)) wc_add_notice('رمز فعلی درست نیست.', 'error');
			elseif (strlen($p1) < 8) wc_add_notice('رمز تازه باید دست‌کم ۸ نویسه باشد.', 'error');
			elseif ($p1 !== $p2) wc_add_notice('رمز تازه و تکرارش یکی نیستند.', 'error');
			else {
				wp_update_user(['ID' => $uid, 'user_pass' => $p1]);
				delete_user_meta($uid, 'avpr_otp_nopass');
				wc_add_notice($nopass ? 'رمز عبور تعیین شد. از این به بعد با رمز هم می‌توانید وارد شوید.' : 'رمز عبور عوض شد.');
			}
		} elseif ($_POST['avpr_acc_do'] === 'sessions') {
			wp_destroy_other_sessions();
			wc_add_notice('از همهٔ دستگاه‌های دیگر خارج شدید. این دستگاه وارد می‌ماند.');
		}
		wp_safe_redirect($back); exit;
	});

	add_action('woocommerce_account_avpr-settings_endpoint', function () {
		$u = avpr_acc_user(); $nopass = get_user_meta($u['id'], 'avpr_otp_nopass', true);
		$sess = class_exists('WP_Session_Tokens') ? count(WP_Session_Tokens::get_instance($u['id'])->get_all()) : 1; ?>
<div class="avpr-set">
	<section class="avpr-card">
		<h3><?php echo avpr_acc_icon('phone'); ?> ورود با پیامک</h3>
		<?php if ($u['mob']) : ?>
			<p>شمارهٔ موبایل حساب: <b dir="ltr"><?php echo esc_html($u['mob']); ?></b></p>
			<p class="muted">با همین شماره، بدون رمز و با کد پیامکی وارد می‌شوید. برای عوض کردن شماره به پشتیبانی پیام بدهید.</p>
		<?php else : ?>
			<p class="muted">هنوز شماره‌ای به این حساب وصل نیست. در صفحهٔ <a href="<?php echo esc_url(wc_get_account_endpoint_url('edit-address') . 'billing/'); ?>">آدرس صورتحساب</a> شمارهٔ موبایلتان را وارد کنید تا بتوانید با پیامک هم وارد شوید.</p>
		<?php endif; ?>
	</section>
	<section class="avpr-card">
		<h3><?php echo avpr_acc_icon('lock'); ?> <?php echo $nopass ? 'تعیین رمز عبور' : 'تغییر رمز عبور'; ?></h3>
		<?php if ($nopass) : ?><p class="muted">حسابتان با پیامک ساخته شده و رمز ندارد. اگر بخواهید با ایمیل یا نام کاربری و رمز هم وارد شوید، یک رمز بگذارید.</p><?php endif; ?>
		<form method="post" class="avpr-pw">
			<?php wp_nonce_field('avpr_acc_settings', '_avpr_acc'); ?><input type="hidden" name="avpr_acc_do" value="pw">
			<?php if (!$nopass) : ?><label>رمز فعلی<input type="password" name="cur" autocomplete="current-password" required></label><?php endif; ?>
			<label>رمز تازه<input type="password" name="p1" autocomplete="new-password" minlength="8" required></label>
			<label>تکرار رمز تازه<input type="password" name="p2" autocomplete="new-password" minlength="8" required></label>
			<button type="submit" class="avpr-btn">ذخیرهٔ رمز</button>
		</form>
	</section>
	<section class="avpr-card">
		<h3><?php echo avpr_acc_icon('avpr-settings'); ?> دستگاه‌های واردشده</h3>
		<p>این حساب الان روی <b><?php echo avpr_acc_fa($sess); ?></b> دستگاه یا مرورگر باز است.</p>
		<p class="muted">اگر روی دستگاه دیگری وارد شده‌اید و از آن خارج نشده‌اید، از همه‌جا جز همین دستگاه خارج شوید.</p>
		<form method="post"><?php wp_nonce_field('avpr_acc_settings', '_avpr_acc'); ?><input type="hidden" name="avpr_acc_do" value="sessions"><button type="submit" class="avpr-btn ghost"<?php disabled($sess < 2); ?>>خروج از دستگاه‌های دیگر</button></form>
	</section>
</div>
<?php });

	/* ---------- dashboard ---------- */
	add_filter('wc_get_template', function ($located, $name) {
		if ($name === 'myaccount/dashboard.php') return __DIR__ . '/dashboard.php';
		if ($name === 'myaccount/downloads.php') return __DIR__ . '/downloads.php';
		return $located;
	}, 20, 2);

	/* profile card above the account navigation */
	add_action('woocommerce_before_account_navigation', function () {
		$u = avpr_acc_user(); ?>
<div class="avpr-prof"><span class="avpr-av"><?php echo esc_html($u['ini']); ?></span><div><b><?php echo esc_html($u['name']); ?></b><?php if ($u['mob']) echo '<small dir="ltr">' . esc_html($u['mob']) . '</small>'; ?></div></div>
<?php });

	/* ---------- downloads: purchase date + order ---------- */
	add_filter('woocommerce_account_downloads_columns', function () {
		return ['download-product' => 'محصول', 'avpr-file' => 'فایل', 'avpr-date' => 'تاریخ خرید', 'download-remaining' => 'دانلود باقی‌مانده', 'download-expires' => 'اعتبار', 'download-file' => ''];
	});
	add_action('woocommerce_account_downloads_column_avpr-file', function ($d) { echo '<span class="avpr-fn">' . avpr_acc_icon('file', 18) . esc_html(avpr_acc_fa($d['download_name'])) . '</span>'; });
	add_action('woocommerce_account_downloads_column_avpr-date', function ($d) {
		$o = wc_get_order($d['order_id']);
		if (!$o) return;
		echo esc_html(avpr_acc_fa(wc_format_datetime($o->get_date_paid() ?: $o->get_date_created()))) . '<br><a class="avpr-ord" href="' . esc_url($o->get_view_order_url()) . '">سفارش ' . avpr_acc_fa($o->get_order_number()) . '</a>';
	});
	add_action('woocommerce_account_downloads_column_download-file', function ($d) {
		echo '<a class="avpr-btn sm" href="' . esc_url($d['download_url']) . '">' . avpr_acc_icon('downloads', 18) . 'دانلود</a>';
	});
	add_action('woocommerce_before_account_downloads', function ($has) {
		if ($has) echo '<p class="avpr-note">همهٔ فایل‌هایی که خریده‌اید اینجا می‌ماند. هر وقت لازم شد، از همین صفحه دوباره دانلودشان کنید.</p>';
	});

	/* edit-account: show the linked mobile, password moves to «تنظیمات و امنیت» */
	add_action('woocommerce_edit_account_form_start', function () {
		$u = avpr_acc_user();
		if ($u['mob']) echo '<p class="woocommerce-form-row form-row form-row-wide"><label>شمارهٔ موبایل (برای ورود با پیامک)</label><input type="text" class="input-text" value="' . esc_attr($u['mob']) . '" dir="ltr" readonly></p>';
	});
	add_action('woocommerce_edit_account_form_end', function () {
		echo '<p class="avpr-note">برای تعیین یا تغییر رمز عبور به <a href="' . esc_url(wc_get_account_endpoint_url('avpr-settings')) . '">تنظیمات و امنیت</a> بروید.</p>';
	});

	/* ---------- header widget ---------- */
	add_action('wp_footer', function () {
		if (is_admin()) return;
		$acc = wc_get_page_permalink('myaccount'); $in = is_user_logged_in();
		ob_start(); ?>
<div class="avpr-acc<?php echo $in ? ' in' : ''; ?>">
	<button type="button" class="avpr-acc-btn" aria-haspopup="true" aria-expanded="false" aria-label="حساب کاربری">
		<?php if ($in) { $u = avpr_acc_user(); echo '<span class="ini">' . esc_html($u['ini']) . '</span><span class="dot"></span>'; } else echo avpr_acc_icon('user', 22); ?>
	</button>
	<div class="avpr-acc-menu" role="menu">
	<?php if ($in) :
		$orders = wc_get_customer_order_count($u['id']); $files = count(wc_get_customer_available_downloads($u['id'])); ?>
		<div class="avpr-acc-head"><span class="avpr-av"><?php echo esc_html($u['ini']); ?></span><div><b><?php echo esc_html($u['name']); ?></b><small dir="ltr"><?php echo esc_html($u['mob'] ?: $u['email']); ?></small></div></div>
		<?php foreach (avpr_acc_items() as $k => $l) :
			$url = $k === 'customer-logout' ? wc_logout_url() : ($k === 'dashboard' ? $acc : wc_get_account_endpoint_url($k));
			$n = $k === 'orders' ? $orders : ($k === 'downloads' ? $files : null); ?>
		<a class="it it-<?php echo esc_attr($k); ?>" role="menuitem" href="<?php echo esc_url($url); ?>"><?php echo avpr_acc_icon($k); ?><span><?php echo esc_html($l); ?></span><?php if ($n) echo '<em class="n">' . avpr_acc_fa($n) . '</em>'; ?></a>
		<?php endforeach;
	else : ?>
		<div class="avpr-acc-guest"><b>به فروشگاه AVPR خوش آمدید</b><small>برای دیدن سفارش‌ها و دانلود فایل‌هایتان وارد شوید.</small></div>
		<a class="avpr-acc-cta" role="menuitem" href="<?php echo esc_url($acc); ?>#avpr-otp"><?php echo avpr_acc_icon('phone'); ?>ورود یا ثبت‌نام با موبایل</a>
		<a class="it" role="menuitem" href="<?php echo esc_url($acc); ?>#login"><?php echo avpr_acc_icon('lock'); ?><span>ورود با ایمیل و رمز عبور</span></a>
		<a class="it" role="menuitem" href="<?php echo esc_url($acc); ?>#register"><?php echo avpr_acc_icon('register'); ?><span>ساخت حساب با ایمیل</span></a>
	<?php endif; ?>
	</div>
</div>
<?php $html = ob_get_clean(); ?>
<template id="avpr-acc-tpl"><?php echo $html; ?></template>
<script>(function(){
var t=document.getElementById('avpr-acc-tpl');
function place(){document.querySelectorAll('.whb-header .wd-header-cart').forEach(function(c){if(c.previousElementSibling&&c.previousElementSibling.classList.contains('avpr-acc'))return;c.parentNode.insertBefore(t.content.firstElementChild.cloneNode(true),c)});}
function zero(){document.querySelectorAll('.whb-header .wd-header-cart').forEach(function(c){var n=c.querySelector('.wd-cart-number');var v=n?parseInt((n.textContent||'').replace(/[۰-۹]/g,function(d){return '۰۱۲۳۴۵۶۷۸۹'.indexOf(d)}),10)||0:0;c.classList.toggle('avpr-zero',!v)})}
function close(x){document.querySelectorAll('.avpr-acc.open').forEach(function(a){if(a!==x){a.classList.remove('open');a.querySelector('.avpr-acc-btn').setAttribute('aria-expanded','false')}})}
place();zero();
document.addEventListener('click',function(e){var b=e.target.closest('.avpr-acc-btn');if(b){var a=b.parentNode;close(a);var o=a.classList.toggle('open');b.setAttribute('aria-expanded',o?'true':'false');return}if(!e.target.closest('.avpr-acc-menu'))close()});
document.addEventListener('keydown',function(e){if(e.key==='Escape')close()});
if(window.jQuery)jQuery(document.body).on('wc_fragments_loaded wc_fragments_refreshed added_to_cart removed_from_cart',function(){setTimeout(zero,30)});
function hash(){var h=location.hash,el;
 if(h==='#avpr-otp'){el=document.querySelector('.avpr-otp .m');if(el){el.scrollIntoView({block:'center'});el.focus()}}
 else if(h==='#register'){el=document.querySelector('.wd-switch-to-register');if(el)el.click();el=document.querySelector('.col-register');if(el)el.scrollIntoView({block:'start',behavior:'smooth'})}
 else if(h==='#login'){el=document.querySelector('.col-login');if(el){el.scrollIntoView({block:'start',behavior:'smooth'});var i=el.querySelector('input[name=username]');i&&i.focus()}}}
window.addEventListener('hashchange',function(){close();hash()});setTimeout(hash,60);
})();</script>
<?php }, 5);

	/* ---------- styles ---------- */
	add_action('wp_head', function () {
		$nav = '';
		foreach (array_keys(avpr_acc_items()) as $k) $nav .= '.woocommerce-MyAccount-navigation-link--' . $k . ' a:before{-webkit-mask-image:' . avpr_acc_mask($k) . ';mask-image:' . avpr_acc_mask($k) . '}';
		$bag = avpr_acc_mask('bag'); ?>
<style id="avpr-account-css">
/* header icons */
.avpr-acc{position:relative;display:inline-flex;align-items:center;margin-inline:6px;font-family:inherit}
.avpr-acc-btn{width:44px;height:44px;min-height:0;border-radius:50%;border:1.7px solid #1A37B8!important;background:#fff!important;color:#1A37B8!important;display:grid;place-items:center;cursor:pointer;padding:0!important;position:relative;box-shadow:none;transition:background-color .15s,color .15s,border-color .15s}
.avpr-acc-btn:hover,.avpr-acc.open .avpr-acc-btn{background:#1A37B8!important;color:#fff!important}
.avpr-acc.in .avpr-acc-btn{background:#1A37B8!important;color:#fff!important}
.avpr-acc.in .avpr-acc-btn:hover,.avpr-acc.in.open .avpr-acc-btn{background:#A3164A!important;border-color:#A3164A!important}
.avpr-acc-btn .ini{font-weight:800;font-size:18px;line-height:1}
.avpr-acc-btn .dot{position:absolute;bottom:0;left:0;width:12px;height:12px;border-radius:50%;background:#2E9E5B;border:2px solid #fff}
.avpr-acc-menu{position:absolute;top:calc(100% + 10px);left:0;width:292px;max-width:calc(100vw - 20px);background:#fff;border:1px solid #E5E5EA;border-radius:18px;box-shadow:0 18px 44px rgba(20,33,61,.16);padding:8px;z-index:9999;text-align:right;direction:rtl;opacity:0;visibility:hidden;transform:translateY(-6px);transition:opacity .16s,transform .16s,visibility .16s}
.avpr-acc.open .avpr-acc-menu{opacity:1;visibility:visible;transform:none}
.avpr-acc-head{display:flex;gap:12px;align-items:center;padding:10px 10px 14px;margin-bottom:6px;border-bottom:1px solid #ECECF1}
.avpr-acc-head b,.avpr-prof b{display:block;font-size:15px;color:#1C1C1E;line-height:1.5}
.avpr-acc-head small,.avpr-prof small{display:block;font-size:12.5px;color:#8E8E93;text-align:right}
.avpr-av{flex:none;width:44px;height:44px;border-radius:50%;background:#1A37B8;color:#fff;display:grid;place-items:center;font-weight:800;font-size:18px}
.avpr-acc-menu a.it{display:flex;align-items:center;gap:12px;padding:0 12px;min-height:44px;border-radius:12px;color:#1C1C1E!important;font-size:14.5px;font-weight:500;text-decoration:none!important;transition:background-color .12s}
.avpr-acc-menu a.it svg{color:#1A37B8;flex:none}
.avpr-acc-menu a.it:hover{background:#EEF2F8}
.avpr-acc-menu a.it .n{margin-inline-start:auto;font-style:normal;background:#EEF0F6;color:#1C1C1E;border-radius:99px;padding:1px 10px;font-size:12.5px;font-weight:700}
.avpr-acc-menu a.it-customer-logout{color:#A3164A!important;border-top:1px solid #ECECF1;border-radius:0 0 12px 12px;margin-top:6px}
.avpr-acc-menu a.it-customer-logout svg{color:#A3164A}
.avpr-acc-menu a.it-customer-logout:hover{background:#FBEDED}
.avpr-acc-guest{padding:10px 10px 12px}.avpr-acc-guest b{display:block;font-size:15px;color:#1C1C1E}.avpr-acc-guest small{display:block;color:#6E6E73;font-size:13px;line-height:1.8;margin-top:2px}
.avpr-acc-cta{display:flex;align-items:center;justify-content:center;gap:8px;height:48px;margin:0 4px 6px;border-radius:14px;background:#1A37B8;color:#fff!important;font-weight:700;font-size:14.5px;text-decoration:none!important;transition:background-color .15s}
.avpr-acc-cta:hover{background:#A3164A}
/* cart icon to match */
.whb-header .wd-header-cart>a{position:relative;padding:0!important;min-height:0!important;background:none!important}
.whb-header .wd-header-cart .wd-tools-icon{width:44px;height:44px;border-radius:50%;border:1.7px solid #1A37B8;display:inline-grid!important;place-items:center;transition:background-color .15s}
.whb-header .wd-header-cart .wd-tools-icon:before{content:""!important;width:22px;height:22px;background:#1A37B8;-webkit-mask:<?php echo $bag; ?> center/contain no-repeat;mask:<?php echo $bag; ?> center/contain no-repeat;font-size:0;transition:background-color .15s}
.whb-header .wd-header-cart:hover .wd-tools-icon{background:#1A37B8}.whb-header .wd-header-cart:hover .wd-tools-icon:before{background:#fff}
.whb-header .wd-header-cart .wd-tools-text{display:contents!important}
.whb-header .wd-header-cart .subtotal-divider,.whb-header .wd-header-cart .wd-cart-subtotal,.whb-header .wd-header-cart .wd-cart-number>span{display:none!important}
.whb-header .wd-header-cart .wd-cart-number{position:absolute!important;top:-4px;left:-4px;min-width:21px;height:21px;padding:0 5px;border-radius:11px;background:#A3164A!important;color:#fff!important;font-size:12px!important;font-weight:700;line-height:17px;text-align:center;border:2px solid #fff;display:block!important;margin:0!important}
.whb-header .wd-header-cart.avpr-zero .wd-cart-number{display:none!important}
@media (max-width:1024px){.avpr-acc-btn,.whb-header .wd-header-cart .wd-tools-icon{width:40px;height:40px}.avpr-acc{margin-inline:4px}}

/* my account */
.woocommerce-MyAccount-navigation{background:#fff;border:1px solid #E5E5EA;border-radius:20px;padding:10px;align-self:flex-start}
.avpr-prof{display:flex;gap:12px;align-items:center;padding:12px 12px 16px;margin-bottom:6px;border-bottom:1px solid #ECECF1;background:#fff;border-radius:20px 20px 0 0}
.woocommerce-MyAccount-navigation ul{margin:0!important;padding:0!important;list-style:none}
.woocommerce-MyAccount-navigation li{margin:0 0 2px!important;border:0!important}
.woocommerce-MyAccount-navigation li a{display:flex!important;align-items:center;gap:12px;min-height:46px;padding:0 14px!important;font-size:15px;font-weight:500;color:#1C1C1E}
.woocommerce-MyAccount-navigation li a:before{content:"";flex:none;width:20px;height:20px;background:currentColor;-webkit-mask-size:contain;mask-size:contain;-webkit-mask-repeat:no-repeat;mask-repeat:no-repeat;opacity:.9}
.woocommerce-MyAccount-navigation-link--customer-logout a{color:#A3164A!important}
.woocommerce-MyAccount-navigation-link--customer-logout a:hover{background:#FBEDED!important}
<?php echo $nav; ?>
.avpr-card{background:#fff;border:1px solid #E5E5EA;border-radius:20px;padding:22px;margin:0 0 18px}
.avpr-card h3{display:flex;align-items:center;gap:10px;font-size:17px;margin:0 0 12px;color:#1C1C1E}.avpr-card h3 svg{color:#1A37B8}
.avpr-card p{margin:0 0 8px;line-height:1.9}.avpr-card .muted,.avpr-note{color:#6E6E73;font-size:13.5px}
.avpr-note{background:#F2F2F7;border-radius:14px;padding:12px 16px;line-height:1.9;margin:0 0 16px}
.avpr-btn{display:inline-flex;align-items:center;justify-content:center;gap:8px;height:48px;padding:0 22px;border:0;border-radius:14px;background:#1A37B8!important;color:#fff!important;font:inherit;font-weight:700;font-size:14.5px;cursor:pointer;text-decoration:none!important;transition:background-color .15s}
.avpr-btn:hover{background:#A3164A!important}.avpr-btn.sm{height:40px;padding:0 16px;font-size:13.5px;border-radius:12px;white-space:nowrap}
.avpr-btn.ghost{background:#fff!important;color:#1A37B8!important;border:1.5px solid #1A37B8}.avpr-btn.ghost:hover{background:#1A37B8!important;color:#fff!important}.avpr-btn[disabled]{opacity:.45;cursor:default}
.avpr-pw{display:grid;gap:12px;max-width:420px}.avpr-pw label{display:flex;flex-direction:column;gap:6px;font-weight:500;font-size:14px}.avpr-pw input{height:48px;border-radius:12px!important}
.woocommerce-MyAccount-content .woocommerce-button,.woocommerce-MyAccount-content .button{background:#1A37B8!important;color:#fff!important;border-radius:12px!important;box-shadow:none!important}.woocommerce-MyAccount-content .woocommerce-button:hover,.woocommerce-MyAccount-content .button:hover{background:#A3164A!important}
.woocommerce-orders-table,.woocommerce-table--order-downloads{background:#fff;border:1px solid #E5E5EA;border-radius:18px;overflow:hidden}
.avpr-fn{display:inline-flex;align-items:center;gap:6px}.avpr-fn svg{color:#1A37B8;flex:none}
.avpr-ord{font-size:12.5px;color:#1A37B8}
.woocommerce-table--order-downloads td,.woocommerce-table--order-downloads th{vertical-align:middle}
.woocommerce-EditAccountForm fieldset{display:none}
/* dashboard */
.avpr-dash h2{font-size:22px;margin:0 0 6px}.avpr-dash>.avpr-hi p{color:#6E6E73;margin:0 0 20px}
.avpr-stats{display:grid;grid-template-columns:repeat(3,1fr);gap:14px;margin:0 0 22px}
.avpr-stat{display:flex;flex-direction:column;gap:4px;background:#fff;border:1px solid #E5E5EA;border-radius:18px;padding:18px;color:#1C1C1E!important;text-decoration:none!important;transition:border-color .15s,box-shadow .15s}
.avpr-stat:hover{border-color:#1A37B8;box-shadow:0 8px 22px rgba(31,53,99,.1)}
.avpr-stat svg{color:#A3164A}.avpr-stat b{font-size:26px;line-height:1.3}.avpr-stat span{font-size:13.5px;color:#6E6E73}
.avpr-sec{display:flex;justify-content:space-between;align-items:baseline;margin:6px 0 12px}.avpr-sec h3{font-size:17px;margin:0}.avpr-sec a{font-size:13.5px;color:#1A37B8}
.avpr-files{display:grid;gap:10px;margin:0 0 24px}
.avpr-file{display:flex;align-items:center;gap:14px;background:#fff;border:1px solid #E5E5EA;border-radius:16px;padding:12px 14px}
.avpr-file .ic{flex:none;width:42px;height:42px;border-radius:12px;background:#EEF2F8;color:#1A37B8;display:grid;place-items:center}
.avpr-file .tx{flex:1;min-width:0}.avpr-file .tx b{display:block;font-size:14.5px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}.avpr-file .tx small{color:#8E8E93;font-size:12.5px}
.avpr-empty svg{color:#1A37B8;margin-bottom:6px}.avpr-empty b{color:#1C1C1E;font-size:16px;line-height:2.2}
.avpr-empty{line-height:1.9;background:#fff;border:1px dashed #CDD2E0;border-radius:18px;padding:22px;text-align:center;color:#6E6E73;margin:0 0 24px}
.avpr-tiles{display:grid;grid-template-columns:repeat(3,1fr);gap:12px}
.avpr-tile{display:flex;align-items:center;gap:10px;min-height:56px;padding:0 16px;background:#fff;border:1px solid #E5E5EA;border-radius:16px;color:#1C1C1E!important;font-weight:500;text-decoration:none!important;transition:background-color .15s,border-color .15s}
.avpr-tile svg{color:#1A37B8}.avpr-tile:hover{background:#EEF2F8;border-color:#1A37B8}
/* ===== v1.1 design layer ===== */
/* page title band (all shop pages that show WoodMart's title) */
.wd-page-title.page-title{background:transparent!important;padding:22px 0 8px!important;margin:0!important}
.wd-page-title.page-title>.container{position:relative;overflow:hidden;background:radial-gradient(120% 90% at 80% 0%,#2B4BD6 0%,#0F1A4F 70%);border-radius:28px;padding:40px 32px 34px!important;text-align:center;box-shadow:0 14px 34px rgba(20,33,61,.18)}
.wd-page-title.page-title>.container:before{content:"";position:absolute;inset:0;background:<?php echo avpr_acc_motif(); ?> no-repeat left center/auto 100%;pointer-events:none}
.wd-page-title.page-title>.container:after{content:"";position:absolute;inset-inline-start:-60px;top:-80px;width:220px;height:220px;border-radius:50%;background:radial-gradient(closest-side,rgba(200,0,0,.28),transparent);pointer-events:none}
.wd-page-title .entry-title.title{position:relative;color:#fff!important;font-size:30px!important;font-weight:800;margin:0 0 10px!important}
.wd-page-title .wd-breadcrumbs{position:relative;display:inline-flex;align-items:center;gap:8px;background:rgba(255,255,255,.1);border:1px solid rgba(255,255,255,.16);border-radius:99px;padding:6px 16px;font-size:13.5px}
.wd-page-title.page-title .wd-breadcrumbs a,.wd-page-title.page-title .wd-breadcrumbs a span{color:rgba(255,255,255,.85)!important}.wd-page-title.page-title .wd-breadcrumbs a:hover{color:#fff!important}
.wd-page-title.page-title .wd-breadcrumbs .wd-last{color:#8FE3E8!important;font-weight:700}
.wd-page-title .wd-breadcrumbs .wd-delimiter:after{color:rgba(255,255,255,.45)!important}
body.woocommerce-account .main-page-wrapper{padding-top:18px!important}
@media (max-width:768px){.wd-page-title.page-title{padding:12px 12px 4px!important}.wd-page-title.page-title>.container{border-radius:22px;padding:28px 18px 24px!important}.wd-page-title .entry-title.title{font-size:24px!important}}

/* account shell */
body.woocommerce-account .wd-my-account-sidebar>.woocommerce-MyAccount-title{display:none}
body.woocommerce-account .wd-my-account-sidebar{background:#fff;border-radius:24px;box-shadow:0 10px 30px rgba(20,33,61,.07);overflow:hidden;align-self:flex-start;padding:0!important}
body.woocommerce-account .avpr-prof{position:relative;overflow:hidden;background:radial-gradient(120% 90% at 80% 0%,#2B4BD6 0%,#0F1A4F 70%);border:0;border-radius:0;margin:0;padding:22px 18px}
body.woocommerce-account .avpr-prof:before{content:"";position:absolute;inset:0;background:<?php echo avpr_acc_motif(); ?> no-repeat left bottom/auto 120%;opacity:.7}
body.woocommerce-account .avpr-prof>*{position:relative}
body.woocommerce-account .avpr-prof .avpr-av{background:#fff;color:#1A37B8;box-shadow:0 0 0 4px rgba(255,255,255,.18)}
body.woocommerce-account .avpr-prof b{color:#fff}body.woocommerce-account .avpr-prof small{color:rgba(255,255,255,.7)}
body.woocommerce-account .woocommerce-MyAccount-navigation{border:0;border-radius:0;background:none;padding:10px}
.woocommerce-MyAccount-navigation li a{transition:background-color .15s,color .15s,padding .15s}
.woocommerce-MyAccount-navigation li:not(.is-active) a:hover{padding-inline-start:20px!important}
.woocommerce-MyAccount-navigation li.is-active a{box-shadow:0 8px 18px rgba(31,53,99,.25)}
body.woocommerce-account .woocommerce-MyAccount-content{background:#fff;border-radius:24px;box-shadow:0 10px 30px rgba(20,33,61,.07);padding:30px!important;min-height:420px}
@media (max-width:768px){body.woocommerce-account .woocommerce-MyAccount-content{padding:18px!important;border-radius:20px;margin-top:16px}}
body.woocommerce-account .woocommerce-MyAccount-content>p:first-of-type:not(.avpr-note){background:#F5F7FB;border-inline-start:4px solid #1A37B8;border-radius:12px;padding:12px 16px;color:#3A4560;font-size:14px}

/* section heading inside content */
body.woocommerce-account .woocommerce-MyAccount-content h2,body.woocommerce-account .woocommerce-MyAccount-content h3{color:#1C1C1E}

/* addresses */
.woocommerce-Addresses{display:grid!important;grid-template-columns:1fr 1fr;gap:18px;margin-top:6px}
.woocommerce-Addresses:before,.woocommerce-Addresses:after{display:none!important}
.woocommerce-Addresses .woocommerce-Address{width:auto!important;max-width:none!important;flex:none!important;float:none!important;margin:0!important;padding:0!important;background:#F7F7FA;border:1px solid #E5E5EA;border-radius:20px;overflow:hidden}
.woocommerce-Address-title{display:flex!important;align-items:center;justify-content:space-between;gap:10px;flex-wrap:wrap;background:#fff;padding:16px 18px;border-bottom:1px solid #E5E5EA;margin:0!important}
.woocommerce-Address-title h2{display:flex;align-items:center;gap:10px;font-size:17px!important;margin:0!important}
.woocommerce-Address-title h2:before{content:"";width:36px;height:36px;border-radius:11px;background:#EEF2F8 <?php echo avpr_acc_bgicon('edit-address'); ?> no-repeat center/20px;flex:none}
.woocommerce-Address-title a.edit{display:inline-flex;align-items:center;height:36px;padding:0 14px;border-radius:10px;border:1.5px solid #1A37B8;color:#1A37B8!important;font-size:13px;font-weight:700;text-decoration:none!important;transition:background-color .15s,color .15s}
.woocommerce-Address-title a.edit:hover{background:#1A37B8;color:#fff!important}
.woocommerce-Address address{font-style:normal!important;line-height:2.1;padding:16px 18px!important;margin:0!important;color:#3A4560;border:0!important}
@media (max-width:768px){.woocommerce-Addresses{grid-template-columns:1fr}}

/* forms */
body.woocommerce-account .woocommerce-MyAccount-content input.input-text,body.woocommerce-account .woocommerce-MyAccount-content select,body.woocommerce-account .woocommerce-MyAccount-content .select2-selection{background:#FAFBFD!important;border:1px solid #DDE3EE!important;border-radius:12px!important;min-height:48px;transition:border-color .15s,box-shadow .15s}
body.woocommerce-account .woocommerce-MyAccount-content input.input-text:focus{border-color:#1A37B8!important;box-shadow:0 0 0 4px rgba(31,53,99,.1)!important;background:#fff!important}
body.woocommerce-account .woocommerce-MyAccount-content input[readonly]{background:#F1F3F7!important;color:#6B7590}
body.woocommerce-account .woocommerce-MyAccount-content label{font-weight:600;font-size:14px;color:#1C1C1E}

/* orders table status pills */
.woocommerce-orders-table__cell-order-status{font-weight:700}
.woocommerce-orders-table__row .woocommerce-orders-table__cell-order-status{color:#8A6514}
.woocommerce-orders-table__row--status-completed .woocommerce-orders-table__cell-order-status{color:#1E6B45}
.woocommerce-orders-table__row--status-processing .woocommerce-orders-table__cell-order-status{color:#1A37B8}
.woocommerce-orders-table__row--status-cancelled .woocommerce-orders-table__cell-order-status,.woocommerce-orders-table__row--status-failed .woocommerce-orders-table__cell-order-status{color:#A3164A}
.woocommerce-orders-table thead th,.woocommerce-table--order-downloads thead th{background:#F5F7FB;color:#3A4560;font-size:13px}

/* dashboard */
.avpr-hero{position:relative;overflow:hidden;display:flex;align-items:center;justify-content:space-between;gap:18px;flex-wrap:wrap;background:radial-gradient(120% 90% at 80% 0%,#2B4BD6 0%,#0F1A4F 70%);border-radius:22px;padding:26px 26px;margin:0 0 22px;color:#fff}
.avpr-hero:before{content:"";position:absolute;inset:0;background:<?php echo avpr_acc_motif(); ?> no-repeat left center/auto 110%;pointer-events:none}
.avpr-hero>*{position:relative}
.avpr-hero h2{color:#fff!important;font-size:23px!important;margin:0 0 6px!important}.avpr-hero p{color:rgba(255,255,255,.78);margin:0;font-size:14.5px}
.avpr-hero .acts{display:flex;gap:10px;flex-wrap:wrap}
.avpr-hero .acts a{display:inline-flex;align-items:center;gap:8px;height:44px;padding:0 18px;border-radius:12px;font-weight:700;font-size:14px;text-decoration:none!important;transition:background-color .15s,color .15s,transform .15s}
.avpr-hero .acts a.p{background:#fff;color:#1A37B8!important}.avpr-hero .acts a.p:hover{background:#8FE3E8;transform:translateY(-1px)}
.avpr-hero .acts a.g{border:1.5px solid rgba(255,255,255,.5);color:#fff!important}.avpr-hero .acts a.g:hover{background:rgba(255,255,255,.12)}
.avpr-stat{border:0!important;transition:transform .18s,box-shadow .18s!important}
.avpr-stat:hover{transform:translateY(-3px);box-shadow:0 12px 26px rgba(20,33,61,.12)!important}
.avpr-stat .bub{width:46px;height:46px;border-radius:14px;display:grid;place-items:center;margin-bottom:6px}
.avpr-stat.c1{background:#EEF2F8}.avpr-stat.c1 .bub{background:#1A37B8;color:#fff}
.avpr-stat.c2{background:#FBEDED}.avpr-stat.c2 .bub{background:#A3164A;color:#fff}
.avpr-stat.c3{background:#FBF3E2}.avpr-stat.c3 .bub{background:#2FAFB8;color:#fff}
.avpr-stat .bub svg{color:#fff}
.avpr-sec h3{display:flex;align-items:center;gap:10px}.avpr-sec h3:before{content:"";width:6px;height:22px;border-radius:3px;background:#A3164A}
.avpr-file{background:#F7F7FA!important;border-color:#ECECF1!important;transition:border-color .15s,background-color .15s}.avpr-file:hover{background:#fff!important;border-color:#1A37B8!important}
.avpr-empty{background:#F7F7FA!important}
.avpr-tile{background:#F7F7FA!important;border-color:#ECECF1!important}
.avpr-tile .bub{width:36px;height:36px;border-radius:11px;display:grid;place-items:center;flex:none;background:#fff;color:#1A37B8;transition:background-color .15s,color .15s}
.avpr-tile:hover{background:#fff!important;border-color:#1A37B8!important}.avpr-tile:hover .bub{background:#1A37B8;color:#fff}
.avpr-tile:hover .bub svg{color:#fff}
.avpr-card{background:#F7F7FA!important;border-color:#ECECF1!important}
@media (max-width:1024px){
body.woocommerce-account .woocommerce-my-account-wrapper{margin-inline:0!important}
body.woocommerce-account .wd-my-account-sidebar,body.woocommerce-account .woocommerce-MyAccount-content{flex:0 0 100%!important;max-width:100%!important;width:100%!important;margin-inline:0!important}
body.woocommerce-account .wd-my-account-sidebar{margin-bottom:14px!important}
body.woocommerce-account .avpr-prof{padding:16px}
body.woocommerce-account .woocommerce-MyAccount-navigation{padding:10px 8px}
body.woocommerce-account .woocommerce-MyAccount-navigation ul{display:flex!important;gap:6px;overflow-x:auto;scrollbar-width:none;padding-bottom:2px!important}
body.woocommerce-account .woocommerce-MyAccount-navigation ul::-webkit-scrollbar{display:none}
body.woocommerce-account .woocommerce-MyAccount-navigation li{flex:none;margin:0!important}
body.woocommerce-account .woocommerce-MyAccount-navigation li a{min-height:42px;padding:0 14px!important;white-space:nowrap;font-size:14px;background:#F5F7FB;border-radius:99px!important}
body.woocommerce-account .woocommerce-MyAccount-navigation li:not(.is-active) a:hover{padding-inline-start:14px!important}
body.woocommerce-account .woocommerce-MyAccount-navigation li.is-active a{background:#1A37B8}
}
@media (prefers-reduced-motion:reduce){.avpr-stat,.avpr-hero .acts a,.woocommerce-MyAccount-navigation li a{transition:none!important}.avpr-stat:hover{transform:none}}
@media (max-width:768px){.avpr-stats{grid-template-columns:1fr 1fr}.avpr-stats .avpr-stat:last-child{grid-column:1/-1}.avpr-tiles{grid-template-columns:1fr 1fr}.avpr-file{flex-wrap:wrap}.avpr-file .avpr-btn{width:100%}}
</style>
<?php }, 30);
});
