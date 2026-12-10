<?php
/**
 * Plugin Name: AVPR – اتصال اشتراک فاخته
 * Description: بعد از پرداخت موفق «نسخهٔ ویژهٔ فاخته» (اشتراک سه‌ماهه)، شمارهٔ موبایل خریدار را به افزونهٔ فاخته روی avpr.ir می‌فرستد تا نسخهٔ ویژه با ورود پیامکی در اپ فعال شود. بازپرداخت، اشتراک را لغو می‌کند.
 * Version: 1.1.0
 * Author: AVPR
 */
if (!defined('ABSPATH')) exit;

define('AVPR_FL_PRODUCT', 15589);
define('AVPR_FL_DAYS', 90); // length of one subscription unit (3 months)
define('AVPR_FL_URL', 'https://avpr.ir/wp-json/faakhte/v1/shop/grant');
define('AVPR_FL_KEYFILE', '/home/avprinn/domains/avpr.ir/faakhte-shop.key');

function avpr_fl_qty($order) {
	$q = 0;
	foreach ($order->get_items() as $it) if ((int) $it->get_product_id() === AVPR_FL_PRODUCT) $q += (int) $it->get_quantity();
	return $q;
}
function avpr_fl_phone($order) {
	$norm = function ($m) {
		$m = preg_replace('/\D/', '', strtr((string) $m, ['۰'=>'0','۱'=>'1','۲'=>'2','۳'=>'3','۴'=>'4','۵'=>'5','۶'=>'6','۷'=>'7','۸'=>'8','۹'=>'9']));
		if (strpos($m, '0098') === 0) $m = substr($m, 4); elseif (strpos($m, '98') === 0 && strlen($m) === 12) $m = substr($m, 2);
		if (strlen($m) === 10 && $m[0] === '9') $m = '0' . $m;
		return preg_match('/^09\d{9}$/', $m) ? $m : '';
	};
	$uid = $order->get_customer_id();
	$m = $uid ? $norm(get_user_meta($uid, 'avpr_mobile', true)) : '';
	return $m ?: $norm($order->get_billing_phone());
}

function avpr_fl_send($order, $action = 'grant') {
	$qty = avpr_fl_qty($order);
	if (!$qty) return;
	$state = $order->get_meta('_faakhte_grant_status');
	if ($action === 'grant' && in_array($state, ['applied', 'pending'], true)) return;
	if ($action === 'revoke' && $state === 'revoked') return;
	$key = is_readable(AVPR_FL_KEYFILE) ? trim((string) file_get_contents(AVPR_FL_KEYFILE)) : '';
	if ($key === '') { $order->add_order_note('اتصال فاخته: کلید مشترک روی سرور پیدا نشد؛ اشتراک فرستاده نشد.'); return; }
	$body = ['order_id' => 'shop-' . $order->get_id(), 'product_id' => AVPR_FL_PRODUCT, 'phone' => avpr_fl_phone($order), 'email' => $order->get_billing_email(), 'days' => AVPR_FL_DAYS * $qty, 'ts' => time()];
	if ($action === 'revoke') $body['action'] = 'revoke';
	$raw = wp_json_encode($body);
	$r = wp_remote_post(AVPR_FL_URL, ['timeout' => 20, 'headers' => ['Content-Type' => 'application/json', 'X-Faakhte-Sign' => hash_hmac('sha256', $raw, $key)], 'body' => $raw]);
	unset($key);
	if (is_wp_error($r)) { $order->add_order_note('اتصال فاخته: ارتباط برقرار نشد (' . $r->get_error_message() . '). از «کارهای سفارش» دوباره بفرستید.'); return; }
	$code = wp_remote_retrieve_response_code($r);
	$j = json_decode(wp_remote_retrieve_body($r), true);
	if ($code === 200 && !empty($j['ok'])) {
		$st = $action === 'revoke' ? 'revoked' : (string) ($j['status'] ?? 'applied');
		$order->update_meta_data('_faakhte_grant_status', $st);
		$order->save();
		$label = ['applied' => 'نسخهٔ ویژه همان لحظه فعال شد', 'pending' => 'ثبت شد؛ با اولین ورود خریدار به اپ فعال می‌شود', 'revoked' => 'اشتراک لغو شد'][$st] ?? $st;
		$order->add_order_note('اتصال فاخته: ' . $label . ' (موبایل ' . ($body['phone'] ?: '—') . '، ' . $body['days'] . ' روز).');
	} else {
		$why = is_array($j) ? (string) ($j['message'] ?? $j['code'] ?? '') : '';
		$order->add_order_note('اتصال فاخته: پاسخ ناموفق (HTTP ' . $code . ($why !== '' ? '، ' . sanitize_text_field($why) : '') . '). از «کارهای سفارش» دوباره بفرستید.');
	}
}

add_action('woocommerce_payment_complete', function ($id) { if ($o = wc_get_order($id)) avpr_fl_send($o); });
add_action('woocommerce_order_status_completed', function ($id) { if ($o = wc_get_order($id)) avpr_fl_send($o); });
add_action('woocommerce_order_status_refunded', function ($id) { if ($o = wc_get_order($id)) avpr_fl_send($o, 'revoke'); });

/* manual retry from the order screen */
add_filter('woocommerce_order_actions', function ($a, $order = null) {
	if ($order && avpr_fl_qty($order)) $a['avpr_fl_resend'] = 'فاخته: ارسال دوبارهٔ اشتراک به اپ';
	return $a;
}, 10, 2);
add_action('woocommerce_order_action_avpr_fl_resend', function ($order) { $order->delete_meta_data('_faakhte_grant_status'); $order->save(); avpr_fl_send($order); });

/* customer-facing message: thank-you page, order view, emails */
function avpr_fl_msg($order, $email = false) {
	if (!$order || !avpr_fl_qty($order) || !$order->is_paid()) return '';
	$t = 'اشتراک شما ثبت شد. در اپ فاخته با همین شمارهٔ موبایل وارد شوید تا نسخهٔ ویژه فعال شود.';
	$m = avpr_fl_phone($order);
	if ($m) $t .= ' شماره: ' . strtr($m, ['0'=>'۰','1'=>'۱','2'=>'۲','3'=>'۳','4'=>'۴','5'=>'۵','6'=>'۶','7'=>'۷','8'=>'۸','9'=>'۹']);
	if ($email) return '<p style="background:#EEF2F8;border-right:4px solid #1F3563;border-radius:10px;padding:12px 16px;margin:0 0 18px;line-height:1.9">' . esc_html($t) . '</p>';
	return '<div class="avpr-fl-ok" style="display:flex;gap:12px;align-items:flex-start;background:#EEF2F8;border:1px solid #D5DDEB;border-radius:18px;padding:16px 18px;margin:0 0 20px;line-height:1.9;color:#14213D"><span style="flex:none;width:36px;height:36px;border-radius:11px;background:#1F3563;color:#fff;display:grid;place-items:center;font-weight:800">✓</span><div><b style="display:block;font-size:16px">نسخهٔ ویژهٔ فاخته</b>' . esc_html($t) . '</div></div>';
}
add_action('woocommerce_thankyou', function ($id) { echo avpr_fl_msg(wc_get_order($id)); }, 5);
add_action('woocommerce_view_order', function ($id) { echo avpr_fl_msg(wc_get_order($id)); }, 5);
add_action('woocommerce_email_before_order_table', function ($order, $sent_to_admin) { if (!$sent_to_admin) echo avpr_fl_msg($order, true); }, 5, 2);

/* checkout: say what the mobile field is for */
add_filter('woocommerce_checkout_fields', function ($f) {
	if (!WC()->cart || empty($f['billing']['billing_phone'])) return $f;
	foreach (WC()->cart->get_cart() as $it) if ((int) $it['product_id'] === AVPR_FL_PRODUCT) {
		$f['billing']['billing_phone']['label'] = 'شمارهٔ موبایل';
		$f['billing']['billing_phone']['description'] = 'نسخهٔ ویژهٔ اپ با همین شماره فعال می‌شود.';
		break;
	}
	return $f;
}, 30);

/* admin warning only if the shared key can't be read (never shows the key) */
add_action('admin_notices', function () {
	if (!current_user_can('manage_woocommerce') || (get_current_screen()->id ?? '') !== 'plugins') return;
	$ok = is_readable(AVPR_FL_KEYFILE) && trim((string) file_get_contents(AVPR_FL_KEYFILE)) !== '';
	echo $ok ? '<div class="notice notice-success" id="avpr-fl-key"><p>اتصال فاخته: کلید مشترک خوانده شد.</p></div>' : '<div class="notice notice-error" id="avpr-fl-key"><p>اتصال فاخته: کلید مشترک روی سرور خوانده نمی‌شود؛ اشتراک‌ها به اپ فرستاده نمی‌شوند.</p></div>';
});
