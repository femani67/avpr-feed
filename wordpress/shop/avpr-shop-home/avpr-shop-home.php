<?php
/**
 * Plugin Name: AVPR صفحهٔ اول فروشگاه
 * Description: اسلایدر قابل مدیریت صفحهٔ اول فروشگاه (منوی «اسلایدهای فروشگاه»)، و نمایش جداگانهٔ قیمت هر نوع نسخه (مثلاً PDF و چاپی) به‌جای بازهٔ قیمت.
 * Version: 1.4.1
 * Author: AVPR
 */
if (!defined('ABSPATH')) exit;

/* ---------- Slides: custom post type managed from wp-admin ---------- */
add_action('init', function () {
	register_post_type('avpr_slide', [
		'labels' => ['name' => 'اسلایدهای فروشگاه', 'singular_name' => 'اسلاید', 'add_new' => 'افزودن اسلاید', 'add_new_item' => 'افزودن اسلاید تازه', 'edit_item' => 'ویرایش اسلاید', 'all_items' => 'همهٔ اسلایدها', 'featured_image' => 'تصویر اسلاید', 'set_featured_image' => 'انتخاب تصویر اسلاید'],
		'public' => false, 'show_ui' => true, 'show_in_menu' => true, 'menu_position' => 56, 'menu_icon' => 'dashicons-images-alt2',
		'supports' => ['title', 'excerpt', 'thumbnail', 'page-attributes', 'custom-fields'], 'show_in_rest' => true,
	]);
	foreach (['_avpr_slide_link', '_avpr_slide_button', '_avpr_slide_badge', '_avpr_slide_bg', '_avpr_slide_link2', '_avpr_slide_button2', '_avpr_slide_dark'] as $k)
		register_post_meta('avpr_slide', $k, ['type' => 'string', 'single' => true, 'show_in_rest' => true, 'auth_callback' => function () { return current_user_can('edit_posts'); }]);
});
add_action('add_meta_boxes', function () {
	add_meta_box('avpr_slide_box', 'تنظیمات اسلاید', function ($post) {
		wp_nonce_field('avpr_slide', 'avpr_slide_nonce');
		$f = function ($k, $label, $ph = '') use ($post) {
			echo '<p><label><strong>' . esc_html($label) . '</strong><br><input type="text" style="width:100%" name="' . esc_attr($k) . '" value="' . esc_attr(get_post_meta($post->ID, $k, true)) . '" placeholder="' . esc_attr($ph) . '"></label></p>';
		};
		echo '<p>عنوان اسلاید = عنوان بالای صفحه. متن کوتاه = «چکیده». تصویر = «تصویر اسلاید» در ستون کناری. ترتیب نمایش = «ترتیب» در کادر «ویژگی‌های صفحه».</p>';
		$f('_avpr_slide_badge', 'برچسب کوچک بالای عنوان', 'مثلاً: پیش‌فروش');
		$f('_avpr_slide_link', 'لینک دکمه', 'مثلاً: /shop/faakhte/');
		$f('_avpr_slide_button', 'متن دکمه', 'مثلاً: مشاهده و خرید');
		$f('_avpr_slide_link2', 'لینک دکمهٔ دوم (اختیاری)', 'مثلاً: https://avpr.ir/faakhte-app/');
		$f('_avpr_slide_button2', 'متن دکمهٔ دوم (اختیاری)', 'مثلاً: دانلود اپ');
		$f('_avpr_slide_bg', 'رنگ یا گرادیان زمینه (اختیاری)', 'radial-gradient(120% 90% at 80% 0%,#2B4BD6 0%,#0F1A4F 70%)');
		$f('_avpr_slide_dark', 'زمینهٔ تیره است؟ (برای متن سفید بنویسید 1)', '1');
	}, 'avpr_slide', 'normal', 'high');
});
add_action('save_post_avpr_slide', function ($id) {
	if (!isset($_POST['avpr_slide_nonce']) || !wp_verify_nonce($_POST['avpr_slide_nonce'], 'avpr_slide') || !current_user_can('edit_post', $id)) return;
	foreach (['_avpr_slide_link', '_avpr_slide_button', '_avpr_slide_badge', '_avpr_slide_bg'] as $k)
		if (isset($_POST[$k])) update_post_meta($id, $k, sanitize_text_field(wp_unslash($_POST[$k])));
});

add_shortcode('avpr_slider', function () {
	$q = get_posts(['post_type' => 'avpr_slide', 'numberposts' => 10, 'orderby' => ['menu_order' => 'ASC', 'date' => 'DESC'], 'post_status' => 'publish']);
	if (!$q) return '';
	ob_start(); ?>
	<div class="avpr-sl" dir="rtl">
		<div class="avpr-sl-track">
		<?php foreach ($q as $i => $s):
			$img = get_the_post_thumbnail_url($s, 'large'); $link = get_post_meta($s->ID, '_avpr_slide_link', true);
			$btn = get_post_meta($s->ID, '_avpr_slide_button', true) ?: 'مشاهده و خرید'; $badge = get_post_meta($s->ID, '_avpr_slide_badge', true);
			$bg = get_post_meta($s->ID, '_avpr_slide_bg', true) ?: '#FFFFFF'; $l2 = get_post_meta($s->ID, '_avpr_slide_link2', true); $b2 = get_post_meta($s->ID, '_avpr_slide_button2', true); $dk = get_post_meta($s->ID, '_avpr_slide_dark', true) === '1'; ?>
			<div class="avpr-sl-item<?php echo ($i ? '' : ' on') . ($dk ? ' dk' : ''); ?>" style="background:<?php echo esc_attr($bg); ?>">
				<div class="t">
					<?php if ($badge) echo '<span class="b">' . esc_html($badge) . '</span>'; ?>
					<h2><?php echo esc_html(get_the_title($s)); ?></h2>
					<?php if ($s->post_excerpt) echo '<p>' . esc_html($s->post_excerpt) . '</p>'; ?>
					<div class="btns"><?php if ($link) echo '<a class="btn" href="' . esc_url($link) . '">' . esc_html($btn) . '</a>'; if ($l2 && $b2) echo '<a class="btn ghost" href="' . esc_url($l2) . '">' . esc_html($b2) . '</a>'; ?></div>
				</div>
				<?php if ($img) echo '<a class="i" href="' . esc_url($link ?: '#') . '"><img src="' . esc_url($img) . '" alt="' . esc_attr(get_the_title($s)) . '" loading="' . ($i ? 'lazy' : 'eager') . '"></a>'; ?>
			</div>
		<?php endforeach; ?>
		</div>
		<?php if (count($q) > 1): ?><div class="avpr-sl-dots"><?php foreach ($q as $i => $s) echo '<button type="button" aria-label="اسلاید ' . ($i + 1) . '"' . ($i ? '' : ' class="on"') . '></button>'; ?></div><?php endif; ?>
	</div>
	<style>
	.avpr-sl{position:relative;margin:10px 0 40px}.avpr-sl-track{display:grid}.avpr-sl-item{grid-area:1/1;display:flex;position:relative;overflow:hidden;border-radius:28px;padding:44px;gap:32px;align-items:center;min-height:440px;opacity:0;visibility:hidden;transition:opacity .5s cubic-bezier(.3,.7,.2,1),visibility .5s}.avpr-sl-item.on{opacity:1;visibility:visible;z-index:1}.avpr-sl-item.on .t{animation:avprf .6s cubic-bezier(.3,.7,.2,1)}
	@keyframes avprf{from{opacity:.2;transform:translateY(10px)}to{opacity:1;transform:none}}
	.avpr-sl-item .t{position:relative;flex:1 1 50%}.avpr-sl-item .i{position:relative;flex:1 1 50%;text-align:center}.avpr-sl-item img{max-width:100%;max-height:430px;border-radius:26px;box-shadow:0 22px 48px rgba(15,26,79,.28)}
	.avpr-sl h2{font-size:36px;font-weight:900;line-height:1.45;color:#1C1C1E;margin:12px 0}.avpr-sl p{font-size:17px;line-height:2;color:#3A3A45}
	.avpr-sl .b{display:inline-block;background:#A3164A;color:#fff;border-radius:999px;padding:3px 14px;font-size:13px;font-weight:700}
	.avpr-sl .btns{display:flex;gap:10px;flex-wrap:wrap;margin-top:18px}
	.avpr-sl .btn{display:inline-flex;align-items:center;height:52px;background:linear-gradient(135deg,#1A37B8,#2FAFB8);color:#fff!important;border-radius:16px;padding:0 28px;font-weight:800;box-shadow:0 10px 24px rgba(26,55,184,.3);transition:transform .15s,filter .15s;text-decoration:none!important}
	.avpr-sl .btn:hover{filter:brightness(1.07);transform:translateY(-1px)}.avpr-sl .btn:active{transform:scale(.96)}
	.avpr-sl .btn.ghost{background:rgba(26,55,184,.08);color:#1A37B8!important;box-shadow:none}
	.avpr-sl-item.dk h2{color:#fff}.avpr-sl-item.dk p{color:#C9D2F0}.avpr-sl-item.dk .btn.ghost{background:rgba(255,255,255,.12);color:#fff!important;border:1px solid rgba(255,255,255,.3)}
	.avpr-sl-item.dk:before{content:"";position:absolute;width:420px;height:420px;border-radius:50%;background:radial-gradient(closest-side,rgba(47,175,184,.35),transparent);inset-inline-end:-120px;bottom:-160px}
	.avpr-sl-item.dk .i img{animation:avprfl 6s ease-in-out infinite}
	@keyframes avprfl{0%,100%{transform:translateY(0) rotate(-2deg)}50%{transform:translateY(-10px) rotate(-1deg)}}
	.avpr-sl-dots{display:flex;gap:8px;justify-content:center;margin-top:14px}.avpr-sl-dots button{width:10px!important;height:10px!important;min-height:0!important;line-height:0!important;border-radius:50%!important;border:0!important;background:#C7CCDA!important;padding:0!important}.avpr-sl-dots button.on{background:linear-gradient(135deg,#1A37B8,#2FAFB8)!important;width:28px!important;border-radius:6px!important}
	@media(max-width:767px){.avpr-sl-item{flex-direction:column-reverse;justify-content:flex-end;padding:24px;min-height:0}.avpr-sl h2{font-size:25px}.avpr-sl-item img{max-height:340px}}
	@media(prefers-reduced-motion:reduce){.avpr-sl-item,.avpr-sl-item.on .t,.avpr-sl-item.dk .i img{animation:none;transition:none}}
	</style>
	<script>(function(){var r=document.currentScript.previousElementSibling.previousElementSibling;if(!r||!r.classList.contains('avpr-sl'))r=document.querySelector('.avpr-sl');var it=r.querySelectorAll('.avpr-sl-item'),dt=r.querySelectorAll('.avpr-sl-dots button'),c=0,t;function go(n){it[c].classList.remove('on');dt[c]&&dt[c].classList.remove('on');c=(n+it.length)%it.length;it[c].classList.add('on');dt[c]&&dt[c].classList.add('on')}function auto(){clearInterval(t);t=setInterval(function(){go(c+1)},6000)}dt.forEach(function(b,i){b.onclick=function(){go(i);auto()}});if(it.length>1)auto()})();</script>
	<?php return ob_get_clean();
});

/* ---------- Show each edition's price instead of a price range ---------- */
add_filter('woocommerce_variable_price_html', function ($html, $product) {
	$vars = $product->get_available_variations('objects');
	if (!$vars || count($vars) > 4) return $html;
	$parts = [];
	foreach ($vars as $v) {
		$label = implode(' ', array_map(function ($val, $key) use ($v) {
			$tax = str_replace('attribute_', '', $key);
			if (taxonomy_exists($tax)) { $t = get_term_by('slug', $val, $tax); return $t ? $t->name : $val; }
			return $val;
		}, $v->get_attributes(), array_keys($v->get_attributes())));
		$parts[] = '<span class="avpr-ed"><span class="avpr-ed-l">' . esc_html($label) . ':</span> ' . $v->get_price_html() . '</span>';
	}
	return '<span class="avpr-eds">' . implode('<span class="avpr-ed-sep"> | </span>', $parts) . '</span>';
}, 20, 2);
add_action('wp_head', function () {
	echo '<style>.avpr-eds{display:inline-flex;flex-wrap:wrap;gap:4px 8px;align-items:baseline;justify-content:center}.avpr-ed-l{font-size:.85em;color:#555;font-weight:500}.avpr-ed-sep{color:#bbb}</style>';
});

/* ---------- Branded sender for WordPress system emails (password reset, new account) ---------- */
add_filter('wp_mail_from_name', function ($n) { return ($n === 'WordPress' || $n === '') ? 'فروشگاه AVPR' : $n; });
add_filter('wp_mail_from', function ($e) { return (strpos($e, 'wordpress@') === 0) ? 'info@avpr.ir' : $e; });

/* ---------- Digital-only cart: no address fields at checkout ---------- */
add_filter('woocommerce_checkout_fields', function ($f) {
	if (function_exists('WC') && WC()->cart && !WC()->cart->is_empty() && !WC()->cart->needs_shipping()) {
		foreach (['billing_company', 'billing_country', 'billing_address_1', 'billing_address_2', 'billing_city', 'billing_state', 'billing_postcode'] as $k) unset($f['billing'][$k]);
		if (isset($f['order']['order_comments'])) $f['order']['order_comments']['required'] = false;
	}
	return $f;
}, 20);

/* ---------- Simpler registration: email + password only ---------- */
add_filter('woocommerce_registration_error_email_exists', function () {
	return 'با این ایمیل قبلاً حساب ساخته شده است. لطفاً وارد شوید (اگر رمز را فراموش کرده‌اید، «فراموشی رمز» را بزنید).';
});
add_filter('woocommerce_min_password_strength', function () { return 1; });
add_filter('woocommerce_get_script_data', function ($data, $handle) {
	if ($handle === 'wc-password-strength-meter' && is_array($data)) { $data['min_password_strength'] = 1; $data['i18n_password_hint'] = 'رمز دست‌کم ۶ نویسه باشد.'; }
	return $data;
}, 10, 2);

/* ---------- Faster checkout: send WooCommerce emails after the customer gets the response ---------- */
add_filter('woocommerce_defer_transactional_emails', '__return_true');
add_action('shutdown', function () {
	// deliver the page/AJAX answer first, then let deferred emails go out
	if ((defined('DOING_AJAX') && DOING_AJAX) || isset($_GET['wc-ajax']) || (defined('REST_REQUEST') && REST_REQUEST) || (function_exists('is_checkout') && did_action('wp') && is_checkout())) {
		if (function_exists('fastcgi_finish_request')) @fastcgi_finish_request();
	}
}, 0);

/* ---------- Email typos: confirm field + "did you mean" hint ---------- */
add_filter('woocommerce_checkout_fields', function ($f) {
	if (isset($f['billing']['billing_email'])) {
		$prio = (int) ($f['billing']['billing_email']['priority'] ?? 110);
		$f['billing']['billing_email_confirm'] = ['label' => 'تکرار آدرس ایمیل', 'required' => true, 'type' => 'email', 'class' => ['form-row-wide'], 'priority' => $prio + 1, 'autocomplete' => 'off',
			'description' => 'لینک دانلود و تأیید سفارش به این ایمیل فرستاده می‌شود؛ لطفاً با دقت وارد کنید.'];
	}
	return $f;
}, 30);
add_action('woocommerce_after_checkout_validation', function ($data, $errors) {
	if (!isset($_POST['billing_email_confirm'])) return;
	$a = strtolower(trim((string) ($data['billing_email'] ?? ''))); $b = strtolower(trim(wp_unslash((string) $_POST['billing_email_confirm'])));
	if ($a !== $b) $errors->add('validation', '<strong>ایمیل و تکرار ایمیل</strong> یکی نیستند. لطفاً دوباره بررسی کنید.');
}, 10, 2);
add_action('wp_footer', function () {
	if (!function_exists('is_checkout') || !(is_checkout() || is_account_page())) return; ?>
<script>(function(){var D={'gmial.com':'gmail.com','gmal.com':'gmail.com','gmai.com':'gmail.com','gmail.co':'gmail.com','gmail.con':'gmail.com','gamil.com':'gmail.com','gnail.com':'gmail.com','gmail.cm':'gmail.com','yahho.com':'yahoo.com','yaho.com':'yahoo.com','yahoo.co':'yahoo.com','hotmial.com':'hotmail.com','hotmail.co':'hotmail.com','outlok.com':'outlook.com','outlook.co':'outlook.com','iclod.com':'icloud.com','icloud.co':'icloud.com'};
function hint(inp){var v=(inp.value||'').trim(),at=v.lastIndexOf('@'),box=inp.parentNode.querySelector('.avpr-mail-hint');if(!box){box=document.createElement('div');box.className='avpr-mail-hint';box.style.cssText='margin-top:6px;font-size:13px;color:#c8102e';inp.parentNode.appendChild(box)}box.innerHTML='';if(at<1)return;var dom=v.slice(at+1).toLowerCase();if(D[dom]){var s=v.slice(0,at+1)+D[dom];box.innerHTML='منظورتان <a href="#" style="font-weight:700;direction:ltr;unicode-bidi:embed">'+s+'</a> بود؟';box.querySelector('a').onclick=function(e){e.preventDefault();inp.value=s;inp.dispatchEvent(new Event('change',{bubbles:true}));box.innerHTML=''}}}
document.addEventListener('input',function(e){if(e.target&&e.target.type==='email')hint(e.target)});document.addEventListener('blur',function(e){if(e.target&&e.target.type==='email')hint(e.target)},true);})();</script>
<?php });

/* ---------- Farhang font (same as avpr.ir), via WoodMart font variables ---------- */
add_action('wp_head', function () {
	$u = plugin_dir_url(__FILE__) . 'fonts/';
	$w = ['Light' => 300, 'Regular' => 400, 'Medium' => 500, 'DemiBold' => 600, 'Bold' => 700, 'ExtraBold' => 800, 'Black' => 900];
	$css = '';
	foreach ($w as $n => $wt) $css .= "@font-face{font-family:'Farhang';src:url('" . esc_url($u . "Farhang-$n.woff2?v=1") . "') format('woff2');font-weight:$wt;font-style:normal;font-display:swap}";
	$f = "'Farhang',Tahoma,sans-serif";
	$css .= ":root{--wd-text-font:$f;--wd-title-font:$f;--wd-entities-title-font:$f;--wd-alternative-font:$f;--wd-header-el-font:$f;--wd-widget-title-font:$f;--wd-nav-font:$f;--wd-btn-font:$f}"
		. "body,button,input,select,textarea,.wd-nav,.woodmart-title-container,.title,.wd-entities-title,.price,.amount,.btn,.button,h1,h2,h3,h4,h5,h6{font-family:$f}"
		. "h1,h2,h3,.title,.wd-entities-title,.woodmart-title-container{font-weight:800}";
	echo "<link rel='preload' href='" . esc_url($u . 'Farhang-Regular.woff2?v=1') . "' as='font' type='font/woff2' crossorigin>\n<style id='avpr-farhang'>$css</style>\n";
}, 99);
