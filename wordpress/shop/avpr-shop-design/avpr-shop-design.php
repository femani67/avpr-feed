<?php
/**
 * Plugin Name: AVPR – لایهٔ طراحی فروشگاه
 * Description: طراحی صفحه‌های فروشگاه (اول صفحهٔ پرداخت) با کارت‌های سفید، سربرگ سرمه‌ای و فاصله‌گذاری درست. فقط CSS و چند برچسب؛ به تنظیمات فروشگاه دست نمی‌زند.
 * Version: 1.1.3
 * Author: AVPR
 */
if (!defined('ABSPATH')) exit;

/* clearer checkout headings */
add_filter('gettext', function ($t, $text, $domain) {
	if ($domain !== 'woocommerce' || !function_exists('is_checkout') || !is_checkout()) return $t;
	if ($text === 'Billing details' || $text === 'Billing &amp; Shipping') return 'اطلاعات خریدار';
	if ($text === 'Additional information') return 'توضیحات (اختیاری)';
	if ($text === 'Your order') return 'خلاصهٔ سفارش';
	return $t;
}, 20, 3);

add_action('wp_head', function () {
	if (!function_exists('is_checkout') || !is_checkout() || is_order_received_page()) return; ?>
<style id="avpr-design-checkout">
/* ---------- checkout ---------- */
body.woocommerce-checkout .main-page-wrapper{padding-top:24px!important}
body.woocommerce-checkout .woocommerce>.avpr-steps{background:#fff;border-radius:20px;box-shadow:0 8px 24px rgba(20,33,61,.06);padding:16px 22px!important;margin:0 0 18px!important;counter-reset:st}
body.woocommerce-checkout .avpr-steps li{flex-direction:row!important;align-items:center;justify-content:center;gap:10px!important;font-size:14px;counter-increment:st}
body.woocommerce-checkout .avpr-steps li:before{content:counter(st,persian)!important;flex:none;width:30px;height:30px!important;border-radius:50%!important;display:grid;place-items:center;background:#F1F3F7!important;color:#8C8573;font-weight:800;font-size:13px}
body.woocommerce-checkout .avpr-steps li.on:before{background:#1F3563!important;color:#fff;box-shadow:0 0 0 5px rgba(31,53,99,.12)}
body.woocommerce-checkout .avpr-steps li.on:has(+li.on):before{content:"✓"!important;background:#2E9E5B!important;color:#fff;box-shadow:none}

/* coupon bar */
body.woocommerce-checkout .woocommerce-form-coupon-toggle .woocommerce-info{display:flex;align-items:center;gap:10px;flex-wrap:wrap;background:#fff!important;border:1.5px dashed #D9D1C1!important;border-radius:16px!important;padding:14px 18px!important;margin:0 0 18px!important;color:#14213D!important;box-shadow:none!important;font-size:14px}
body.woocommerce-checkout .woocommerce-form-coupon-toggle .woocommerce-info:before{display:none!important}
body.woocommerce-checkout .woocommerce-form-coupon-toggle .woocommerce-info a{color:#1F3563!important;font-weight:700;text-decoration:none!important;border-bottom:1.5px solid #C9962B}
form.checkout_coupon{background:#fff;border:0!important;border-radius:18px!important;padding:18px!important;margin:0 0 18px!important;box-shadow:0 8px 24px rgba(20,33,61,.06)}

/* two-card layout */
form.checkout.woocommerce-checkout{display:grid!important;grid-template-columns:minmax(0,1.2fr) minmax(0,1fr);gap:24px;align-items:start;margin:0!important}
form.checkout.woocommerce-checkout:before,form.checkout.woocommerce-checkout:after{display:none!important}
form.checkout>.woocommerce-NoticeGroup,form.checkout>.woocommerce-notices-wrapper{grid-column:1/-1}
form.checkout>#customer_details,form.checkout>.checkout-order-review{width:auto!important;max-width:none!important;float:none!important;margin:0!important;flex:none!important}
form.checkout>#customer_details{background:#fff;border-radius:24px;box-shadow:0 10px 30px rgba(20,33,61,.07);padding:26px 28px 12px!important;counter-reset:sec}
#customer_details .woocommerce-billing-fields>h3,#customer_details .woocommerce-additional-fields>h3{display:flex!important;align-items:center;gap:12px;font-size:19px!important;margin:0 0 16px!important;color:#14213D;counter-increment:sec}
#customer_details .woocommerce-billing-fields>h3:before,#customer_details .woocommerce-additional-fields>h3:before{content:counter(sec,persian);width:34px;height:34px;border-radius:11px;background:#1F3563;color:#fff;display:grid;place-items:center;font-size:15px;font-weight:800;flex:none}
#customer_details .woocommerce-billing-fields{margin-top:0!important}
#customer_details .woocommerce-additional-fields{margin-top:14px;padding-top:22px;border-top:1px solid #F0EBE0}
#customer_details .form-row{margin:0 0 16px!important;padding:0!important}
#customer_details .form-row label{font-weight:600;font-size:14px;color:#14213D;margin-bottom:6px}
#customer_details input.input-text,#customer_details textarea,#customer_details select,#customer_details .select2-selection{background:#FAFBFD!important;border:1px solid #DDE3EE!important;border-radius:12px!important;min-height:50px;box-shadow:none!important;transition:border-color .15s,box-shadow .15s,background-color .15s}
#customer_details textarea{min-height:96px;padding-top:12px!important}
#customer_details input.input-text:focus,#customer_details textarea:focus{border-color:#1F3563!important;background:#fff!important;box-shadow:0 0 0 4px rgba(31,53,99,.1)!important}
#customer_details .form-row .description{font-size:12.5px;color:#6B6455;margin-top:6px}
#customer_details .woocommerce-invalid input.input-text{border-color:#C80000!important}
#customer_details [class*=avpr-digital],#customer_details .avpr-note{border-radius:14px!important}

/* order summary card */
form.checkout>.checkout-order-review{background:#fff!important;border-radius:24px;box-shadow:0 10px 30px rgba(20,33,61,.07);padding:0!important;overflow:hidden}
.checkout-order-review #order_review_heading{position:relative;overflow:hidden;margin:0!important;padding:22px 26px!important;background:linear-gradient(135deg,#1F3563,#14213D);color:#fff!important;font-size:19px!important;text-align:start!important;display:flex;align-items:center;gap:10px}
.checkout-order-review #order_review_heading:before{content:"";width:26px;height:26px;flex:none;background:#fff;-webkit-mask:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23000' stroke-width='1.8' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M6 3h12v18l-3-2-3 2-3-2-3 2z'/%3E%3Cpath d='M9 8h6M9 12h6'/%3E%3C/svg%3E") center/contain no-repeat;mask:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23000' stroke-width='1.8' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M6 3h12v18l-3-2-3 2-3-2-3 2z'/%3E%3Cpath d='M9 8h6M9 12h6'/%3E%3C/svg%3E") center/contain no-repeat}
.checkout-order-review #order_review{padding:8px 24px 24px!important;background:none!important;margin:0!important;border:0!important}
.checkout-order-review .wd-table-wrapper{background:none!important;padding:0!important;margin:0 0 18px!important;border:0!important;box-shadow:none!important}
.checkout-order-review table.shop_table{background:none!important;border:0!important;margin:0!important;box-shadow:none!important}
.checkout-order-review table.shop_table th,.checkout-order-review table.shop_table td{padding:14px 0!important;border-color:#F0EBE0!important;vertical-align:middle}
.checkout-order-review table.shop_table thead th{font-size:12.5px;color:#8C8573;font-weight:600;padding-top:16px!important}
.checkout-order-review table.shop_table td.product-name{font-weight:600;line-height:1.8;padding-inline-end:12px!important}
.checkout-order-review table.shop_table .product-quantity{background:#EEF2F8;color:#1F3563;border-radius:8px;padding:1px 8px;font-size:12.5px;font-weight:800;margin-inline-start:4px}
.checkout-order-review table.shop_table tfoot tr.cart-subtotal th,.checkout-order-review table.shop_table tfoot tr.cart-subtotal td{color:#6B6455;font-weight:500}
.checkout-order-review table.shop_table tfoot tr.order-total th,.checkout-order-review table.shop_table tfoot tr.order-total td{border-top:2px dashed #E4DED2!important;padding-top:18px!important;font-size:17px;color:#14213D}
.checkout-order-review table.shop_table tfoot tr.order-total .amount{font-size:22px;font-weight:800;color:#1F3563!important}
.checkout-order-review table.shop_table td:last-child,.checkout-order-review table.shop_table th:last-child{text-align:end!important}

/* payment + button */
.checkout-order-review #payment{padding:0!important;margin:0!important;border:0!important}
.checkout-order-review #payment .form-row.place-order{padding:0!important;margin:0!important;background:none!important}
.checkout-order-review #place_order{width:100%!important;min-height:58px;border-radius:16px!important;background:#1F3563!important;color:#fff!important;font-size:17px!important;font-weight:800!important;box-shadow:0 10px 22px rgba(31,53,99,.25)!important;transition:background-color .15s,transform .15s!important}
.checkout-order-review #place_order:hover{background:#C80000!important;transform:translateY(-1px)}
.checkout-order-review .woocommerce-terms-and-conditions-wrapper,.checkout-order-review .woocommerce-privacy-policy-text{font-size:12.5px;color:#6B6455;line-height:1.9}
.checkout-order-review .woocommerce-privacy-policy-text p{margin:0 0 12px!important}

@media (max-width:1024px){
form.checkout.woocommerce-checkout{grid-template-columns:1fr;gap:16px}
form.checkout>.checkout-order-review{position:static}
form.checkout>#customer_details{padding:20px 18px 6px!important;border-radius:20px}
.checkout-order-review #order_review{padding:6px 18px 20px!important}
.checkout-order-review #order_review_heading{padding:18px 18px!important}
body.woocommerce-checkout .avpr-steps li{flex-direction:column!important;gap:6px!important;font-size:12.5px}
}
@media (prefers-reduced-motion:reduce){.checkout-order-review #place_order{transition:none!important}.checkout-order-review #place_order:hover{transform:none}}
</style>
<?php }, 40);

/* site-wide: keep the cart count badge visible on every header (WoodMart hides .wd-tools-text on some layouts) */
add_action('wp_head', function () { ?>
<style id="avpr-design-global">html body .whb-header .wd-header-cart .wd-tools-text{display:contents!important}</style>
<?php }, 41);

/* ---------- «نسخهٔ ویژهٔ فاخته» product page (product 15589), styled with the Faakhte design system ---------- */
define('AVPR_PREMIUM_ID', 15589);
function avpr_is_premium_page() { return function_exists('is_product') && is_product() && (int) get_queried_object_id() === AVPR_PREMIUM_ID; }
function avpr_fk_check() { return '<span class="fkp-ck"><svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="#fff" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg></span>'; }

add_action('woocommerce_before_single_product', function () {
	if (!avpr_is_premium_page()) return;
	$feat = ['لاگ‌بوک خلبان: ساعت بلاک، فرمانده، کمک‌خلبان، IFR و فرود', 'زمان‌سنج پرواز با GPS که خروج از جایگاه، برخاست و نشستن را خودکار ثبت می‌کند', 'نمای دفترچهٔ کاغذی و خروجی PDF در قالب EASA و قالب کشوری', 'محاسبهٔ خودکار زمان شب و هشدار محدودیت‌های زمان پرواز EASA', 'لاگ‌بوک مهندسی Part-66، آرشیو EASA Form 1 و هواپیماهای من', 'پشتیبان روی حساب، همگام‌سازی و خروجی CSV']; ?>
<section class="fkp-hero">
	<div class="fkp-mark"><img src="https://avpr.ir/faakhte/icon-192.png" alt="نشان فاخته" width="72" height="72"></div>
	<div class="fkp-t"><span class="fkp-tag">ویژه</span><h2>نسخهٔ ویژهٔ فاخته</h2><p>لاگ‌بوک خلبان و مهندسی، زمان‌سنج پرواز با GPS و دفترچه‌ای که ورق می‌خورد. اشتراک سه‌ماهه.</p></div>
</section>
<section class="fkp-feat"><h3>با نسخهٔ ویژه</h3><ul><?php foreach ($feat as $f) echo '<li>' . avpr_fk_check() . '<span>' . esc_html($f) . '</span></li>'; ?></ul></section>
<?php }, 5);

add_action('woocommerce_after_add_to_cart_button', function () {
	if (avpr_is_premium_page()) echo '<p class="fkp-note">بعد از خرید، با همان شمارهٔ موبایل یا ایمیلی که در فروشگاه دادید وارد اپ شوید تا خودکار فعال شود.</p>';
});

add_filter('body_class', function ($c) { if (avpr_is_premium_page()) $c[] = 'fkp-page'; return $c; });

add_action('wp_head', function () {
	if (!avpr_is_premium_page()) return;
	$f = plugins_url('fonts/', __FILE__); ?>
<style id="avpr-fk-premium">
@font-face{font-family:Abar;src:url(<?php echo esc_url($f); ?>abar-400.woff) format("woff");font-weight:400;font-display:swap}
@font-face{font-family:Abar;src:url(<?php echo esc_url($f); ?>abar-700.woff) format("woff");font-weight:700;font-display:swap}
@font-face{font-family:Abar;src:url(<?php echo esc_url($f); ?>abar-900.woff) format("woff");font-weight:900;font-display:swap}
body.fkp-page{--fk-blue:#1A37B8;--fk-green:#2FAFB8;--fk-red:#A3164A;--fk-navy:#0F1A4F;--fk-surface:#F2F2F7;--fk-ink:#1C1C1E;--fk-muted:#8E8E93;--fk-fill:rgba(118,118,128,.12);--fk-grad:linear-gradient(135deg,#1A37B8,#2FAFB8);--fk-ease:cubic-bezier(.3,.7,.2,1);background:var(--fk-surface)!important}
body.fkp-page .main-page-wrapper,body.fkp-page .wd-page-content,body.fkp-page .website-wrapper{background:var(--fk-surface)!important}
body.fkp-page .single-product-page,body.fkp-page .single-product-page *:not(.wd-icon):not([class*=wd-icon]):not(i){font-family:Abar,inherit!important}
body.fkp-page .wd-page-title.page-title{display:none!important}
body.fkp-page .single-product-page{color:var(--fk-ink)}
.fkp-hero{position:relative;overflow:hidden;display:flex;align-items:center;gap:22px;background:radial-gradient(120% 90% at 80% 0%,#2B4BD6 0%,#0F1A4F 70%);border-radius:26px;padding:32px 28px;margin:22px 0 12px;color:#fff;box-shadow:0 18px 40px rgba(15,26,79,.28);animation:fkpIn .5s var(--fk-ease) both}
.fkp-mark{flex:none;width:96px;height:96px;border-radius:50%;background:#fff;display:grid;place-items:center;box-shadow:0 4px 12px rgba(26,55,184,.25)}.fkp-mark img{width:72px;height:72px;border-radius:50%}
.fkp-tag{display:inline-block;background:var(--fk-red);color:#fff;border-radius:999px;padding:3px 12px;font-size:12px;font-weight:700;margin-bottom:8px}
.fkp-hero h2{color:#fff!important;font-size:34px!important;font-weight:900!important;line-height:1.4;margin:0 0 6px!important}.fkp-hero p{margin:0;color:#B9C3E6;font-size:15px;line-height:1.9}
.fkp-feat{background:#fff;border-radius:22px;padding:22px 24px;margin:0 0 22px;animation:fkpIn .5s .08s var(--fk-ease) both}
.fkp-feat h3{font-size:20px!important;font-weight:900!important;margin:0 0 14px!important;color:var(--fk-ink)}
.fkp-feat ul{list-style:none;margin:0!important;padding:0!important;display:grid;grid-template-columns:1fr 1fr;gap:12px 24px}
.fkp-feat li{display:flex;align-items:center;gap:12px;font-size:14px;font-weight:700;line-height:1.8;margin:0!important}
.fkp-ck{flex:none;width:26px;height:26px;border-radius:50%;background:var(--fk-grad);display:grid;place-items:center;box-shadow:0 4px 10px rgba(26,55,184,.22)}
body.fkp-page .single-product-page .summary-inner,body.fkp-page .single-product-page .entry-summary{background:#fff;border-radius:22px;padding:24px!important}
body.fkp-page .product_title{font-weight:900!important;color:var(--fk-ink)!important}
body.fkp-page .summary .price,body.fkp-page .summary .price .amount{color:var(--fk-blue)!important;font-weight:900!important}
body.fkp-page .single_add_to_cart_button{background:var(--fk-grad)!important;color:#fff!important;border:0!important;border-radius:16px!important;min-height:52px;padding:0 30px!important;font-weight:800!important;font-size:16px!important;box-shadow:0 8px 20px rgba(26,55,184,.28)!important;transition:transform .15s var(--fk-ease),filter .15s!important}
body.fkp-page .single_add_to_cart_button:hover{filter:brightness(1.06)}body.fkp-page .single_add_to_cart_button:active{transform:scale(.95)}
body.fkp-page .quantity{display:none!important}
.fkp-note{flex-basis:100%;margin:12px 0 0!important;font-size:13.5px;color:var(--fk-muted);line-height:1.9}
body.fkp-page .woocommerce-product-gallery{background:transparent!important}body.fkp-page .woocommerce-product-gallery img{border-radius:22px}
body.fkp-page .woocommerce-tabs,body.fkp-page .wc-tabs-wrapper{background:#fff;border-radius:22px;padding:8px 20px}
body.fkp-page a{color:var(--fk-blue)}
@keyframes fkpIn{from{opacity:0;transform:translateY(14px)}to{opacity:1;transform:none}}
@media(max-width:768px){.fkp-hero{flex-direction:column;text-align:center;padding:26px 18px;margin:12px 0}.fkp-hero h2{font-size:26px!important}.fkp-feat ul{grid-template-columns:1fr}.fkp-feat{padding:18px}}
@media(prefers-reduced-motion:reduce){.fkp-hero,.fkp-feat{animation:none}body.fkp-page .single_add_to_cart_button{transition:none!important}}
</style>
<?php }, 45);

