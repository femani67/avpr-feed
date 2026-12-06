<?php
/**
 * Plugin Name: AVPR – ورود با پیامک
 * Description: ورود و ثبت‌نام مشتری‌های فروشگاه با شمارهٔ موبایل و کد یک‌بارمصرف. ارسال پیامک با پنل پیامکی که در افزونهٔ فاخته (سایت اصلی) تنظیم شده است. روی سایت اصلی فقط نقش «ارسال‌کننده» را دارد.
 * Version: 1.0.2
 * Author: AVPR
 */
if (!defined('ABSPATH')) exit;

/* ---------- helpers ---------- */
function avpr_otp_mobile($m) {
	$m = strtr((string) $m, ['۰'=>'0','۱'=>'1','۲'=>'2','۳'=>'3','۴'=>'4','۵'=>'5','۶'=>'6','۷'=>'7','۸'=>'8','۹'=>'9','٠'=>'0','١'=>'1','٢'=>'2','٣'=>'3','٤'=>'4','٥'=>'5','٦'=>'6','٧'=>'7','٨'=>'8','٩'=>'9']);
	$m = preg_replace('/\D/', '', $m);
	if (strpos($m, '0098') === 0) $m = substr($m, 4); elseif (strpos($m, '98') === 0 && strlen($m) === 12) $m = substr($m, 2);
	if (strlen($m) === 10 && $m[0] === '9') $m = '0' . $m;
	return preg_match('/^09\d{9}$/', $m) ? $m : '';
}
function avpr_otp_ip() { return preg_replace('/[^0-9a-f:.]/i', '', (string) ($_SERVER['REMOTE_ADDR'] ?? '')); }
function avpr_otp_main_url() { $u = home_url('/'); $p = (string) parse_url($u, PHP_URL_PATH); return preg_replace('#' . preg_quote(rtrim($p, '/'), '#') . '/?$#', '/', $u); }

/* ---------- sending (main site: Faakhte SMS panel; shop: relay to main site) ---------- */
function avpr_otp_send_sms($mobile, $code) {
	if (function_exists('faakhte_sms_send')) { $r = faakhte_sms_send($mobile, $code); return is_wp_error($r) ? $r : true; }
	$r = wp_remote_post(avpr_otp_main_url() . 'wp-json/avpr-otp/v1/relay', ['timeout' => 25, 'body' => ['phone' => $mobile, 'code' => $code]]);
	if (is_wp_error($r)) return $r;
	$j = json_decode(wp_remote_retrieve_body($r), true);
	return !empty($j['ok']) ? true : new WP_Error('relay', $j['message'] ?? ('HTTP ' . wp_remote_retrieve_response_code($r)));
}
/* Relay endpoint on the main site: accepts only calls from this same server. */
add_action('rest_api_init', function () {
	if (!function_exists('faakhte_sms_send')) return;
	register_rest_route('avpr-otp/v1', '/relay', ['methods' => 'POST', 'permission_callback' => '__return_true', 'callback' => function (WP_REST_Request $r) {
		$ip = avpr_otp_ip();
		$own = array_filter(array_unique(['127.0.0.1', '::1', $_SERVER['SERVER_ADDR'] ?? '', gethostbyname((string) parse_url(home_url(), PHP_URL_HOST))]));
		if (!in_array($ip, $own, true)) return new WP_REST_Response(['ok' => false, 'message' => 'forbidden'], 403);
		$m = avpr_otp_mobile($r['phone']); $c = preg_replace('/\D/', '', (string) $r['code']);
		if (!$m || strlen($c) < 4 || strlen($c) > 6) return new WP_REST_Response(['ok' => false, 'message' => 'bad'], 400);
		$k = 'avpr_otp_relay_' . md5($m); $n = (int) get_transient($k);
		if ($n >= 6) return new WP_REST_Response(['ok' => false, 'message' => 'limit'], 429);
		set_transient($k, $n + 1, HOUR_IN_SECONDS);
		$s = faakhte_sms_send($m, $c);
		return is_wp_error($s) ? new WP_REST_Response(['ok' => false, 'message' => $s->get_error_message()], 502) : ['ok' => true];
	}]);
});

/* Everything below is the customer login, only where WooCommerce runs (the shop). */
add_action('plugins_loaded', function () {
	if (!class_exists('WooCommerce')) return;

	/* ---- AJAX: send code ---- */
	$send = function () {
		check_ajax_referer('avpr_otp', 'n');
		$m = avpr_otp_mobile($_POST['m'] ?? '');
		if (!$m) wp_send_json_error(['msg' => 'شمارهٔ موبایل درست نیست؛ مثل ۰۹۱۲۱۲۳۴۵۶۷.']);
		$ipk = 'avpr_otp_ip_' . md5(avpr_otp_ip()); $ipn = (int) get_transient($ipk);
		if ($ipn >= 8) wp_send_json_error(['msg' => 'تعداد درخواست‌ها زیاد بود. یک ساعت دیگر دوباره امتحان کنید.']);
		$st = get_transient('avpr_otp_' . md5($m));
		if ($st && time() - (int) $st['t'] < 60) wp_send_json_error(['msg' => 'کد قبلی همین الان فرستاده شد؛ کمی صبر کنید.', 'wait' => 60 - (time() - (int) $st['t'])]);
		$code = (string) random_int(10000, 99999);
		$r = avpr_otp_send_sms($m, $code);
		if (is_wp_error($r)) wp_send_json_error(['msg' => 'ارسال پیامک انجام نشد. چند دقیقهٔ دیگر دوباره امتحان کنید.']);
		set_transient('avpr_otp_' . md5($m), ['h' => wp_hash_password($code), 't' => time(), 'a' => 0], 3 * MINUTE_IN_SECONDS);
		set_transient($ipk, $ipn + 1, HOUR_IN_SECONDS);
		wp_send_json_success(['msg' => 'کد ۵ رقمی به ' . strtr($m, ['0'=>'۰','1'=>'۱','2'=>'۲','3'=>'۳','4'=>'۴','5'=>'۵','6'=>'۶','7'=>'۷','8'=>'۸','9'=>'۹']) . ' فرستاده شد.', 'wait' => 60]);
	};
	add_action('wp_ajax_nopriv_avpr_otp_send', $send); add_action('wp_ajax_avpr_otp_send', $send);

	/* ---- AJAX: verify code → log in or create customer ---- */
	$verify = function () {
		check_ajax_referer('avpr_otp', 'n');
		$m = avpr_otp_mobile($_POST['m'] ?? ''); $c = preg_replace('/\D/', '', strtr((string) ($_POST['c'] ?? ''), ['۰'=>'0','۱'=>'1','۲'=>'2','۳'=>'3','۴'=>'4','۵'=>'5','۶'=>'6','۷'=>'7','۸'=>'8','۹'=>'9']));
		$k = 'avpr_otp_' . md5($m); $st = $m ? get_transient($k) : false;
		if (!$st) wp_send_json_error(['msg' => 'کد منقضی شده؛ دوباره کد بگیرید.', 'reset' => 1]);
		if ((int) $st['a'] >= 5) { delete_transient($k); wp_send_json_error(['msg' => 'چند بار کد اشتباه وارد شد؛ دوباره کد بگیرید.', 'reset' => 1]); }
		if (!wp_check_password($c, $st['h'])) { $st['a']++; set_transient($k, $st, 3 * MINUTE_IN_SECONDS); wp_send_json_error(['msg' => 'کد درست نیست.']); }
		delete_transient($k);
		$users = get_users(['meta_key' => 'avpr_mobile', 'meta_value' => $m, 'number' => 1, 'fields' => 'ID']);
		if (!$users) $users = get_users(['meta_key' => 'billing_phone', 'meta_value' => $m, 'number' => 1, 'fields' => 'ID']);
		$uid = $users ? (int) $users[0] : 0;
		if ($uid && user_can($uid, 'edit_posts')) wp_send_json_error(['msg' => 'این شماره به حساب مدیریتی وصل است؛ از صفحهٔ ورود مدیر وارد شوید.']);
		$new = false;
		if (!$uid) {
			$login = 'u' . substr($m, 1);
			if (username_exists($login)) $login .= wp_rand(10, 99);
			$uid = wp_insert_user(['user_login' => $login, 'user_pass' => wp_generate_password(24), 'user_email' => '', 'role' => 'customer', 'display_name' => 'کاربر ' . substr($m, -4)]);
			if (is_wp_error($uid)) wp_send_json_error(['msg' => 'ساخت حساب انجام نشد. با پشتیبانی تماس بگیرید.']);
			$new = true;
			update_user_meta($uid, 'avpr_otp_nopass', 1);
		}
		update_user_meta($uid, 'avpr_mobile', $m);
		if (!get_user_meta($uid, 'billing_phone', true)) update_user_meta($uid, 'billing_phone', $m);
		wp_clear_auth_cookie(); wp_set_current_user($uid); wp_set_auth_cookie($uid, true, is_ssl());
		do_action('wp_login', get_userdata($uid)->user_login, get_userdata($uid));
		$to = esc_url_raw($_POST['to'] ?? '');
		if (!$to || wp_validate_redirect($to, '') === '') $to = wc_get_page_permalink('myaccount');
		wp_send_json_success(['msg' => $new ? 'حساب شما ساخته شد و وارد شدید.' : 'وارد شدید.', 'to' => $to]);
	};
	add_action('wp_ajax_nopriv_avpr_otp_verify', $verify); add_action('wp_ajax_avpr_otp_verify', $verify);

	/* ---- UI ---- */
	$box = function ($ctx) {
		if (is_user_logged_in()) return;
		$to = $ctx === 'checkout' ? wc_get_checkout_url() : (isset($_GET['redirect_to']) ? esc_url($_GET['redirect_to']) : wc_get_page_permalink('myaccount'));
		?>
<div class="avpr-otp"<?php echo $ctx === 'account' ? ' id="avpr-otp"' : ''; ?> dir="rtl" data-to="<?php echo esc_attr($to); ?>" data-n="<?php echo esc_attr(wp_create_nonce('avpr_otp')); ?>" data-u="<?php echo esc_url(admin_url('admin-ajax.php')); ?>">
<div class="avpr-otp-h"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#1F3563" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="6" y="2.5" width="12" height="19" rx="2.5"/><path d="M11 18.5h2"/></svg><b><?php echo $ctx === 'checkout' ? 'ورود سریع با موبایل' : 'ورود یا ثبت‌نام با موبایل'; ?></b></div>
<p class="avpr-otp-d"><?php echo $ctx === 'checkout' ? 'اگر قبلاً خرید کرده‌اید یا می‌خواهید سفارش‌ها و فایل‌هایتان در حساب بماند، با شمارهٔ موبایل وارد شوید. رمز عبور لازم نیست.' : 'شمارهٔ موبایلتان را وارد کنید تا یک کد برایتان پیامک شود. حساب نداشته باشید، خودکار ساخته می‌شود.'; ?></p>
<div class="s1"><label>شمارهٔ موبایل<input type="tel" inputmode="numeric" autocomplete="tel" class="m" placeholder="۰۹۱۲۱۲۳۴۵۶۷" dir="ltr"></label><button type="button" class="go">دریافت کد</button></div>
<div class="s2" hidden><label>کد پیامک‌شده<input type="text" inputmode="numeric" autocomplete="one-time-code" class="c" maxlength="6" placeholder="- - - - -" dir="ltr"></label><button type="button" class="ok">ورود</button><div class="row"><button type="button" class="lnk ed">ویرایش شماره</button><button type="button" class="lnk re" disabled>ارسال دوباره</button></div></div>
<p class="msg" role="status" aria-live="polite"></p>
</div>
<?php
		static $assets = false; if ($assets) return; $assets = true; ?>
<style>
.avpr-otp{background:#fff;border:1px solid #ECE6DA;border-radius:20px;padding:20px;margin:0 0 22px;max-width:520px;color:#14213D}
.avpr-otp-h{display:flex;align-items:center;gap:10px;font-size:17px}.avpr-otp-d{font-size:13.5px;color:#6B6455;line-height:1.9;margin:8px 0 14px!important}
.avpr-otp label{display:flex;flex-direction:column;gap:6px;font-size:13.5px;font-weight:500;flex:1}
.avpr-otp .s1,.avpr-otp .s2{display:flex;gap:10px;align-items:flex-end;flex-wrap:wrap}.avpr-otp [hidden]{display:none!important}
.avpr-otp input{height:50px;border-radius:14px!important;border:1px solid #E4DED2!important;font-size:18px!important;letter-spacing:2px;text-align:center}
.avpr-otp .go,.avpr-otp .ok{height:50px;min-width:120px;border:0;border-radius:14px;background:#1F3563;color:#fff;font:inherit;font-weight:700;font-size:15px;cursor:pointer}
.avpr-otp .go:hover,.avpr-otp .ok:hover{background:#C80000}.avpr-otp button[disabled]{opacity:.55;cursor:default}
.avpr-otp .row{display:flex;justify-content:space-between;width:100%}.avpr-otp .lnk{background:none;border:0;color:#1F3563;font:inherit;font-size:13.5px;padding:8px 0;cursor:pointer;min-height:40px}
.avpr-otp .msg{margin:12px 0 0!important;font-size:13.5px;min-height:1em}.avpr-otp .msg.e{color:#A23B1E}.avpr-otp .msg.o{color:#1E6B45}
.avpr-otp-or{display:flex;align-items:center;gap:12px;color:#8C8573;font-size:13px;margin:0 0 18px;max-width:520px}.avpr-otp-or:before,.avpr-otp-or:after{content:"";flex:1;height:1px;background:#E4DED2}
</style>
<script>document.addEventListener('DOMContentLoaded',function(){document.querySelectorAll('.avpr-otp').forEach(function(b){
var $=function(s){return b.querySelector(s)},msg=$('.msg'),t=0;
function say(x,ok){msg.textContent=x||'';msg.className='msg '+(ok?'o':'e')}
function post(a,d){var f=new FormData();f.append('action',a);f.append('n',b.dataset.n);for(var k in d)f.append(k,d[k]);return fetch(b.dataset.u,{method:'POST',body:f,credentials:'same-origin'}).then(function(r){return r.json()})}
function timer(s){var re=$('.re');re.disabled=true;clearInterval(t);t=setInterval(function(){s--;re.textContent=s>0?'ارسال دوباره ('+s+')':'ارسال دوباره';if(s<=0){clearInterval(t);re.disabled=false}},1000)}
function send(){var g=$('.go');g.disabled=true;say('در حال ارسال…',1);post('avpr_otp_send',{m:$('.m').value}).then(function(j){g.disabled=false;say(j.data&&j.data.msg,j.success);if(j.success){$('.s1').hidden=true;$('.s2').hidden=false;$('.c').focus();timer(j.data.wait||60)}}).catch(function(){g.disabled=false;say('ارتباط برقرار نشد.')})}
$('.go').onclick=send;$('.m').onkeydown=function(e){if(e.key==='Enter'){e.preventDefault();send()}};
$('.re').onclick=function(){$('.s1').hidden=false;$('.s2').hidden=true;send()};
$('.ed').onclick=function(){$('.s1').hidden=false;$('.s2').hidden=true;say('');$('.m').focus()};
function ok(){var o=$('.ok');o.disabled=true;post('avpr_otp_verify',{m:$('.m').value,c:$('.c').value,to:b.dataset.to}).then(function(j){if(j.success){say(j.data.msg,1);location.href=j.data.to}else{o.disabled=false;say(j.data&&j.data.msg);if(j.data&&j.data.reset){$('.s1').hidden=false;$('.s2').hidden=true}}}).catch(function(){o.disabled=false;say('ارتباط برقرار نشد.')})}
$('.ok').onclick=ok;$('.c').oninput=function(){if(this.value.replace(/\D/g,'').length===5)ok()};$('.c').onkeydown=function(e){if(e.key==='Enter'){e.preventDefault();ok()}};
})});</script>
<?php
	};
	add_action('woocommerce_before_customer_login_form', function () use ($box) { $box('account'); echo is_user_logged_in() ? '' : '<div class="avpr-otp-or">یا با نام کاربری و رمز عبور</div>'; });
	add_action('woocommerce_before_checkout_form', function () use ($box) { $box('checkout'); }, 5);
	/* Customers who signed up by mobile may have no email: keep checkout email required, profile edits optional. */
	add_filter('woocommerce_save_account_details_required_fields', function ($f) { unset($f['account_email']); return $f; });
});
