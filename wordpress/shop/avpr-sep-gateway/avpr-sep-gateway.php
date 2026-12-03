<?php
/**
 * Plugin Name: AVPR – درگاه پرداخت بانک سامان (سپ)
 * Description: پرداخت مستقیم آنلاین ووکامرس با درگاه سپ (sep.shaparak.ir) — دریافت توکن، بازگشت از بانک، تأیید (Verify) و ثبت شمارهٔ پیگیری روی سفارش.
 * Version: 1.0.0
 * Author: AVPR
 * Requires Plugins: woocommerce
 */
if (!defined('ABSPATH')) exit;

define('AVPR_SEP_TOKEN_URL', 'https://sep.shaparak.ir/onlinepg/onlinepg');
define('AVPR_SEP_PAY_URL', 'https://sep.shaparak.ir/OnlinePG/OnlinePG');
define('AVPR_SEP_VERIFY_URL', 'https://sep.shaparak.ir/verifyTxnRandomSessionkey/ipg/VerifyTransaction');

add_filter('woocommerce_payment_gateways', function ($g) { $g[] = 'AVPR_SEP_Gateway'; return $g; });

add_action('plugins_loaded', function () {
	if (!class_exists('WC_Payment_Gateway')) return;

	class AVPR_SEP_Gateway extends WC_Payment_Gateway {

		public function __construct() {
			$this->id                 = 'avpr_sep';
			$this->method_title       = 'درگاه بانک سامان (سپ)';
			$this->method_description = 'پرداخت آنلاین با همهٔ کارت‌های عضو شتاب از طریق درگاه مستقیم بانک سامان. نشانی بازگشت (Callback) برای ثبت در پنل سپ: <code dir="ltr">' . esc_html(self::callback_url()) . '</code> — درگاه HTTPS، پورت 443.';
			$this->has_fields         = false;
			$this->supports           = ['products'];
			$this->icon               = '';
			$this->init_form_fields();
			$this->init_settings();
			$this->title       = $this->get_option('title');
			$this->description = $this->get_option('description');
			$this->order_button_text = $this->get_option('button', 'پرداخت آنلاین');
			add_action('woocommerce_update_options_payment_gateways_' . $this->id, [$this, 'process_admin_options']);
			add_action('woocommerce_api_avpr_sep', [$this, 'api']);
		}

		public static function callback_url() { return add_query_arg('wc-api', 'avpr_sep', home_url('/')); }

		public function init_form_fields() {
			$this->form_fields = [
				'enabled'     => ['title' => 'فعال‌سازی', 'type' => 'checkbox', 'label' => 'درگاه سامان فعال باشد', 'default' => 'no'],
				'terminal_id' => ['title' => 'شمارهٔ ترمینال (Terminal ID)', 'type' => 'text', 'description' => 'شمارهٔ ترمینال درگاه اینترنتی که بانک سامان داده است (فقط عدد).', 'default' => '', 'custom_attributes' => ['dir' => 'ltr', 'inputmode' => 'numeric']],
				'title'       => ['title' => 'عنوان در صفحهٔ پرداخت', 'type' => 'text', 'default' => 'پرداخت آنلاین (همهٔ کارت‌های بانکی)'],
				'description' => ['title' => 'توضیح', 'type' => 'textarea', 'default' => 'پرداخت امن با همهٔ کارت‌های عضو شتاب از طریق درگاه بانک سامان. پس از پرداخت، فایل‌های دیجیتال بلافاصله در دسترس شما قرار می‌گیرند.'],
				'button'      => ['title' => 'متن دکمهٔ پرداخت', 'type' => 'text', 'default' => 'پرداخت آنلاین'],
			];
		}

		public function is_available() {
			return parent::is_available() && preg_match('/^\d+$/', trim((string) $this->get_option('terminal_id')));
		}

		private function rial($order) {
			$t = (float) $order->get_total();
			$cur = $order->get_currency();
			if (in_array($cur, ['IRT', 'IRHT', 'TOMAN'], true)) $t *= 10;
			if ($cur === 'IRHT') $t *= 1000;
			return (int) round($t);
		}

		private function post_json($url, $data) {
			$r = wp_remote_post($url, ['timeout' => 25, 'headers' => ['Content-Type' => 'application/json', 'Accept' => 'application/json'], 'body' => wp_json_encode($data)]);
			if (is_wp_error($r)) return ['_error' => $r->get_error_message()];
			$j = json_decode(wp_remote_retrieve_body($r), true);
			return is_array($j) ? $j : ['_error' => 'HTTP ' . wp_remote_retrieve_response_code($r) . ' ' . substr(wp_strip_all_tags(wp_remote_retrieve_body($r)), 0, 160)];
		}

		private static function token_error($code) {
			$m = [
				'-1' => 'تراکنش توسط خریدار لغو شد.', '5' => 'پارامترهای ارسالی نامعتبر است.', '8' => 'نشانی سرور پذیرنده نامعتبر است (IP یا دامنهٔ سایت در پنل سپ ثبت نشده).',
				'10' => 'توکن یافت نشد.', '11' => 'با این ترمینال فقط تراکنش توکنی ممکن است.', '12' => 'شمارهٔ ترمینال یافت نشد.',
			];
			return $m[(string) $code] ?? ('کد خطا ' . $code);
		}

		public function process_payment($order_id) {
			$order = wc_get_order($order_id);
			$resnum = $order_id . '-' . wp_rand(1000, 9999) . time() % 100000;
			$phone = preg_replace('/\D/', '', (string) $order->get_billing_phone());
			if (strpos($phone, '98') === 0) $phone = '0' . substr($phone, 2);
			$data = [
				'action'      => 'token',
				'TerminalId'  => trim($this->get_option('terminal_id')),
				'Amount'      => $this->rial($order),
				'ResNum'      => $resnum,
				'RedirectUrl' => add_query_arg('o', $order_id, self::callback_url()),
				'CellNumber'  => preg_match('/^09\d{9}$/', $phone) ? $phone : '',
			];
			$res = $this->post_json(AVPR_SEP_TOKEN_URL, $data);
			if (empty($res['token']) || (string) ($res['status'] ?? '') !== '1') {
				$err = $res['_error'] ?? self::token_error($res['errorCode'] ?? '?') . (isset($res['errorDesc']) ? ' — ' . $res['errorDesc'] : '');
				$order->add_order_note('درگاه سامان: دریافت توکن ناموفق بود. ' . $err);
				wc_add_notice('اتصال به درگاه بانک برقرار نشد. لطفاً چند لحظهٔ دیگر دوباره امتحان کنید یا روش «کارت به کارت» را انتخاب کنید.', 'error');
				return ['result' => 'failure'];
			}
			$order->update_meta_data('_avpr_sep_token', $res['token']);
			$order->update_meta_data('_avpr_sep_resnum', $resnum);
			$order->update_meta_data('_avpr_sep_amount', $data['Amount']);
			$order->save();
			return ['result' => 'success', 'redirect' => add_query_arg(['wc-api' => 'avpr_sep', 'go' => $order_id, 'k' => $order->get_order_key()], home_url('/'))];
		}

		public function api() {
			nocache_headers();
			if (isset($_GET['go'])) { $this->go((int) $_GET['go'], (string) ($_GET['k'] ?? '')); exit; }
			$this->callback(); exit;
		}

		private function go($order_id, $key) {
			$order = wc_get_order($order_id);
			if (!$order || !hash_equals($order->get_order_key(), $key) || $order->is_paid()) { wp_safe_redirect(wc_get_checkout_url()); return; }
			$token = (string) $order->get_meta('_avpr_sep_token');
			header('Content-Type: text/html; charset=utf-8');
			echo '<!doctype html><html lang="fa" dir="rtl"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>انتقال به درگاه بانک</title>'
			   . '<style>body{font-family:Tahoma,sans-serif;background:#f6f4ef;display:flex;align-items:center;justify-content:center;min-height:100vh;margin:0;color:#1F3563}div{text-align:center}button{margin-top:14px;padding:10px 22px;border:0;border-radius:10px;background:#1F3563;color:#fff;font:inherit;cursor:pointer}</style></head>'
			   . '<body><div><p>در حال انتقال به درگاه امن بانک سامان…</p><form id="f" method="post" action="' . esc_url(AVPR_SEP_PAY_URL) . '"><input type="hidden" name="Token" value="' . esc_attr($token) . '"><input type="hidden" name="GetMethod" value=""><button type="submit">اگر منتقل نشدید، اینجا بزنید</button></form></div>'
			   . '<script>document.getElementById("f").submit()</script></body></html>';
		}

		private function fail($order, $msg, $note) {
			if ($order) {
				$order->add_order_note('درگاه سامان: ' . $note);
				if (!$order->is_paid() && $order->has_status(['pending', 'failed'])) $order->update_status('failed');
			}
			wc_add_notice($msg, 'error');
			wp_safe_redirect($order ? $order->get_checkout_payment_url() : wc_get_checkout_url());
		}

		private function callback() {
			$p = array_map(function ($v) { return is_string($v) ? sanitize_text_field(wp_unslash($v)) : ''; }, $_POST + $_GET);
			$order = wc_get_order((int) ($p['o'] ?? 0));
			if (!$order || $order->get_payment_method() !== $this->id) { $this->fail(null, 'سفارش پیدا نشد.', ''); return; }
			if ($order->is_paid()) { wp_safe_redirect($this->get_return_url($order)); return; }

			$state  = $p['State'] ?? '';
			$status = (string) ($p['Status'] ?? '');
			$refnum = $p['RefNum'] ?? '';
			if ($status !== '2' || $state !== 'OK' || $refnum === '') {
				$why = $status === '1' ? 'پرداخت را لغو کردید.' : 'پرداخت انجام نشد.';
				$this->fail($order, $why . ' اگر مبلغی از حساب شما کم شده باشد، حداکثر تا ۷۲ ساعت به‌طور خودکار برمی‌گردد.', "بازگشت ناموفق (State=$state، Status=$status).");
				return;
			}
			if (($p['ResNum'] ?? '') !== (string) $order->get_meta('_avpr_sep_resnum') || ($p['Token'] ?? '') !== (string) $order->get_meta('_avpr_sep_token')) {
				$this->fail($order, 'اطلاعات بازگشتی از بانک با سفارش همخوانی ندارد.', 'ResNum یا Token با سفارش یکی نبود.');
				return;
			}
			foreach (wc_get_orders(['payment_method' => $this->id, 'limit' => 500, 'exclude' => [$order->get_id()]]) as $o2) {
				if ((string) $o2->get_meta('_avpr_sep_refnum') === $refnum) { $this->fail($order, 'این تراکنش قبلاً برای سفارش دیگری ثبت شده است.', "RefNum تکراری $refnum (سفارش #" . $o2->get_id() . ').'); return; }
			}

			$v = $this->post_json(AVPR_SEP_VERIFY_URL, ['RefNum' => $refnum, 'TerminalNumber' => (int) trim($this->get_option('terminal_id'))]);
			$rc = isset($v['ResultCode']) ? (int) $v['ResultCode'] : null;
			$d  = $v['TransactionDetail'] ?? [];
			$expected = (int) $order->get_meta('_avpr_sep_amount');
			$paid = (int) ($d['AffectiveAmount'] ?? $d['OrginalAmount'] ?? 0);
			if (($rc === 0 || $rc === 2) && $paid === $expected) {
				$order->update_meta_data('_avpr_sep_refnum', $refnum);
				$order->update_meta_data('_avpr_sep_rrn', (string) ($d['RRN'] ?? $p['Rrn'] ?? ''));
				$order->update_meta_data('_avpr_sep_trace', (string) ($d['StraceNo'] ?? $p['TraceNo'] ?? ''));
				$order->update_meta_data('_avpr_sep_pan', (string) ($d['MaskedPan'] ?? $p['SecurePan'] ?? ''));
				$order->save();
				$order->add_order_note(sprintf('پرداخت موفق با درگاه سامان. شمارهٔ مرجع: %s — شمارهٔ پیگیری: %s — کارت: %s — مبلغ: %s ریال',
					$refnum, $order->get_meta('_avpr_sep_trace') ?: '—', $order->get_meta('_avpr_sep_pan') ?: '—', number_format($paid)));
				$order->payment_complete($refnum);
				WC()->cart && WC()->cart->empty_cart();
				wp_safe_redirect($this->get_return_url($order));
				return;
			}
			$note = $rc === null ? ('خطای ارتباط در تأیید: ' . ($v['_error'] ?? '')) : ("تأیید ناموفق، کد $rc" . (isset($v['ResultDescription']) ? ' — ' . $v['ResultDescription'] : '') . ($paid && $paid !== $expected ? " (مبلغ $paid به‌جای $expected)" : ''));
			$this->fail($order, 'تأیید پرداخت از سمت بانک انجام نشد. اگر مبلغی کم شده باشد، حداکثر تا ۷۲ ساعت برمی‌گردد. برای پیگیری با ما تماس بگیرید.', $note . " RefNum=$refnum");
		}
	}
}, 11);

/* Digital-only orders → completed (same rule as card-to-card). */
add_filter('woocommerce_payment_complete_order_status', function ($status, $order_id, $order = null) {
	$order = $order ?: wc_get_order($order_id);
	if ($order && $order->get_payment_method() === 'avpr_sep' && function_exists('avpr_c2c_final_status')) return avpr_c2c_final_status($order);
	return $status;
}, 20, 3);

/* Show bank reference on the thank-you page and in the admin order screen. */
add_action('woocommerce_thankyou_avpr_sep', function ($order_id) {
	$o = wc_get_order($order_id);
	if ($o && $o->get_meta('_avpr_sep_refnum')) echo '<p style="background:#eef7f0;border-radius:10px;padding:12px 16px">پرداخت شما با موفقیت انجام شد. شمارهٔ پیگیری بانک: <b dir="ltr">' . esc_html($o->get_meta('_avpr_sep_trace') ?: $o->get_meta('_avpr_sep_refnum')) . '</b></p>';
});
add_action('woocommerce_admin_order_data_after_billing_address', function ($o) {
	if ($o->get_payment_method() !== 'avpr_sep' || !$o->get_meta('_avpr_sep_refnum')) return;
	echo '<p><strong>درگاه سامان:</strong><br>شمارهٔ مرجع: <span dir="ltr">' . esc_html($o->get_meta('_avpr_sep_refnum')) . '</span><br>پیگیری: <span dir="ltr">' . esc_html($o->get_meta('_avpr_sep_trace')) . '</span><br>RRN: <span dir="ltr">' . esc_html($o->get_meta('_avpr_sep_rrn')) . '</span><br>کارت: <span dir="ltr">' . esc_html($o->get_meta('_avpr_sep_pan')) . '</span></p>';
});
