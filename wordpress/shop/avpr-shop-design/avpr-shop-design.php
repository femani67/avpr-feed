<?php
/**
 * Plugin Name: AVPR – لایهٔ طراحی فروشگاه
 * Description: طراحی صفحه‌های فروشگاه (اول صفحهٔ پرداخت) با کارت‌های سفید، سربرگ سرمه‌ای و فاصله‌گذاری درست. فقط CSS و چند برچسب؛ به تنظیمات فروشگاه دست نمی‌زند.
 * Version: 1.2.1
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
body.woocommerce-checkout .avpr-steps li:before{content:counter(st,persian)!important;flex:none;width:30px;height:30px!important;border-radius:50%!important;display:grid;place-items:center;background:#F1F3F7!important;color:#8E8E93;font-weight:800;font-size:13px}
body.woocommerce-checkout .avpr-steps li.on:before{background:#1A37B8!important;color:#fff;box-shadow:0 0 0 5px rgba(31,53,99,.12)}
body.woocommerce-checkout .avpr-steps li.on:has(+li.on):before{content:"✓"!important;background:#2E9E5B!important;color:#fff;box-shadow:none}

/* coupon bar */
body.woocommerce-checkout .woocommerce-form-coupon-toggle .woocommerce-info{display:flex;align-items:center;gap:10px;flex-wrap:wrap;background:#fff!important;border:1.5px dashed #CDD2E0!important;border-radius:16px!important;padding:14px 18px!important;margin:0 0 18px!important;color:#1C1C1E!important;box-shadow:none!important;font-size:14px}
body.woocommerce-checkout .woocommerce-form-coupon-toggle .woocommerce-info:before{display:none!important}
body.woocommerce-checkout .woocommerce-form-coupon-toggle .woocommerce-info a{color:#1A37B8!important;font-weight:700;text-decoration:none!important;border-bottom:1.5px solid #2FAFB8}
form.checkout_coupon{background:#fff;border:0!important;border-radius:18px!important;padding:18px!important;margin:0 0 18px!important;box-shadow:0 8px 24px rgba(20,33,61,.06)}

/* two-card layout */
form.checkout.woocommerce-checkout{display:grid!important;grid-template-columns:minmax(0,1.2fr) minmax(0,1fr);gap:24px;align-items:start;margin:0!important}
form.checkout.woocommerce-checkout:before,form.checkout.woocommerce-checkout:after{display:none!important}
form.checkout>.woocommerce-NoticeGroup,form.checkout>.woocommerce-notices-wrapper{grid-column:1/-1}
form.checkout>#customer_details,form.checkout>.checkout-order-review{width:auto!important;max-width:none!important;float:none!important;margin:0!important;flex:none!important}
form.checkout>#customer_details{background:#fff;border-radius:24px;box-shadow:0 10px 30px rgba(20,33,61,.07);padding:26px 28px 12px!important;counter-reset:sec}
#customer_details .woocommerce-billing-fields>h3,#customer_details .woocommerce-additional-fields>h3{display:flex!important;align-items:center;gap:12px;font-size:19px!important;margin:0 0 16px!important;color:#1C1C1E;counter-increment:sec}
#customer_details .woocommerce-billing-fields>h3:before,#customer_details .woocommerce-additional-fields>h3:before{content:counter(sec,persian);width:34px;height:34px;border-radius:11px;background:#1A37B8;color:#fff;display:grid;place-items:center;font-size:15px;font-weight:800;flex:none}
#customer_details .woocommerce-billing-fields{margin-top:0!important}
#customer_details .woocommerce-additional-fields{margin-top:14px;padding-top:22px;border-top:1px solid #ECECF1}
#customer_details .form-row{margin:0 0 16px!important;padding:0!important}
#customer_details .form-row label{font-weight:600;font-size:14px;color:#1C1C1E;margin-bottom:6px}
#customer_details input.input-text,#customer_details textarea,#customer_details select,#customer_details .select2-selection{background:#FAFBFD!important;border:1px solid #DDE3EE!important;border-radius:12px!important;min-height:50px;box-shadow:none!important;transition:border-color .15s,box-shadow .15s,background-color .15s}
#customer_details textarea{min-height:96px;padding-top:12px!important}
#customer_details input.input-text:focus,#customer_details textarea:focus{border-color:#1A37B8!important;background:#fff!important;box-shadow:0 0 0 4px rgba(31,53,99,.1)!important}
#customer_details .form-row .description{font-size:12.5px;color:#6E6E73;margin-top:6px}
#customer_details .woocommerce-invalid input.input-text{border-color:#A3164A!important}
#customer_details [class*=avpr-digital],#customer_details .avpr-note{border-radius:14px!important}

/* order summary card */
form.checkout>.checkout-order-review{background:#fff!important;border-radius:24px;box-shadow:0 10px 30px rgba(20,33,61,.07);padding:0!important;overflow:hidden}
.checkout-order-review #order_review_heading{position:relative;overflow:hidden;margin:0!important;padding:22px 26px!important;background:radial-gradient(120% 90% at 80% 0%,#2B4BD6 0%,#0F1A4F 70%);color:#fff!important;font-size:19px!important;text-align:start!important;display:flex;align-items:center;gap:10px}
.checkout-order-review #order_review_heading:before{content:"";width:26px;height:26px;flex:none;background:#fff;-webkit-mask:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23000' stroke-width='1.8' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M6 3h12v18l-3-2-3 2-3-2-3 2z'/%3E%3Cpath d='M9 8h6M9 12h6'/%3E%3C/svg%3E") center/contain no-repeat;mask:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23000' stroke-width='1.8' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M6 3h12v18l-3-2-3 2-3-2-3 2z'/%3E%3Cpath d='M9 8h6M9 12h6'/%3E%3C/svg%3E") center/contain no-repeat}
.checkout-order-review #order_review{padding:8px 24px 24px!important;background:none!important;margin:0!important;border:0!important}
.checkout-order-review .wd-table-wrapper{background:none!important;padding:0!important;margin:0 0 18px!important;border:0!important;box-shadow:none!important}
.checkout-order-review table.shop_table{background:none!important;border:0!important;margin:0!important;box-shadow:none!important}
.checkout-order-review table.shop_table th,.checkout-order-review table.shop_table td{padding:14px 0!important;border-color:#ECECF1!important;vertical-align:middle}
.checkout-order-review table.shop_table thead th{font-size:12.5px;color:#8E8E93;font-weight:600;padding-top:16px!important}
.checkout-order-review table.shop_table td.product-name{font-weight:600;line-height:1.8;padding-inline-end:12px!important}
.checkout-order-review table.shop_table .product-quantity{background:#EEF2F8;color:#1A37B8;border-radius:8px;padding:1px 8px;font-size:12.5px;font-weight:800;margin-inline-start:4px}
.checkout-order-review table.shop_table tfoot tr.cart-subtotal th,.checkout-order-review table.shop_table tfoot tr.cart-subtotal td{color:#6E6E73;font-weight:500}
.checkout-order-review table.shop_table tfoot tr.order-total th,.checkout-order-review table.shop_table tfoot tr.order-total td{border-top:2px dashed #E1E1E8!important;padding-top:18px!important;font-size:17px;color:#1C1C1E}
.checkout-order-review table.shop_table tfoot tr.order-total .amount{font-size:22px;font-weight:800;color:#1A37B8!important}
.checkout-order-review table.shop_table td:last-child,.checkout-order-review table.shop_table th:last-child{text-align:end!important}

/* payment + button */
.checkout-order-review #payment{padding:0!important;margin:0!important;border:0!important}
.checkout-order-review #payment .form-row.place-order{padding:0!important;margin:0!important;background:none!important}
.checkout-order-review #place_order{width:100%!important;min-height:58px;border-radius:16px!important;background:#1A37B8!important;color:#fff!important;font-size:17px!important;font-weight:800!important;box-shadow:0 10px 22px rgba(31,53,99,.25)!important;transition:background-color .15s,transform .15s!important}
.checkout-order-review #place_order:hover{background:#A3164A!important;transform:translateY(-1px)}
.checkout-order-review .woocommerce-terms-and-conditions-wrapper,.checkout-order-review .woocommerce-privacy-policy-text{font-size:12.5px;color:#6E6E73;line-height:1.9}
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
function avpr_is_fk_page() { return avpr_is_premium_page() || is_page('faakhte'); }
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

add_filter('body_class', function ($c) { if (avpr_is_fk_page()) $c[] = 'fkp-page'; if (is_page('faakhte')) $c[] = 'fkx-page'; return $c; });

add_action('wp_head', function () {
	if (!avpr_is_fk_page()) return;
	$f = plugins_url('fonts/', __FILE__); ?>
<style id="avpr-fk-premium">
@font-face{font-family:Abar;src:url(<?php echo esc_url($f); ?>abar-400.woff) format("woff");font-weight:400;font-display:swap}
@font-face{font-family:Abar;src:url(<?php echo esc_url($f); ?>abar-700.woff) format("woff");font-weight:700;font-display:swap}
@font-face{font-family:Abar;src:url(<?php echo esc_url($f); ?>abar-900.woff) format("woff");font-weight:900;font-display:swap}
body.fkp-page{--fk-blue:#1A37B8;--fk-green:#2FAFB8;--fk-red:#A3164A;--fk-navy:#0F1A4F;--fk-surface:#F2F2F7;--fk-ink:#1C1C1E;--fk-muted:#8E8E93;--fk-fill:rgba(118,118,128,.12);--fk-grad:linear-gradient(135deg,#1A37B8,#2FAFB8);--fk-ease:cubic-bezier(.3,.7,.2,1);background:var(--fk-surface)!important}
body.fkp-page .main-page-wrapper,body.fkp-page .wd-page-content,body.fkp-page .website-wrapper{background:var(--fk-surface)!important}
body.fkp-page .single-product-page,body.fkp-page .single-product-page *:not(.wd-icon):not([class*=wd-icon]):not(i),body.fkx-page .fkx,body.fkx-page .fkx *{font-family:Abar,inherit!important}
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


/* ---------- Faakhte landing page (shop/faakhte): cards, 3D icons, FAQ accordion ---------- */
add_action('wp_head', function () {
	if (!is_page('faakhte')) return; ?>
<style id="avpr-fkx">
body.fkx-page .wd-page-title,body.fkx-page .page-title{display:none!important}
body.fkx-page .main-page-wrapper{padding-top:18px!important}
.fkx{color:#1C1C1E;direction:rtl}.fkx *{box-sizing:border-box}
.fkx h2.sec{font-size:28px;font-weight:900;margin:56px 0 8px;text-align:center}.fkx p.sec{text-align:center;color:#6E6E73;margin:0 auto 26px;max-width:640px;line-height:2}
.fkx-hero{position:relative;overflow:hidden;display:grid;grid-template-columns:1.15fr .85fr;gap:28px;align-items:center;background:radial-gradient(120% 90% at 80% 0%,#2B4BD6 0%,#0F1A4F 70%);border-radius:32px;padding:46px 44px;color:#fff;box-shadow:0 24px 50px rgba(15,26,79,.3)}
.fkx-hero:before{content:"";position:absolute;width:460px;height:460px;border-radius:50%;background:radial-gradient(closest-side,rgba(47,175,184,.38),transparent);left:-120px;bottom:-200px}
.fkx-hero:after{content:"";position:absolute;width:300px;height:300px;border-radius:50%;background:radial-gradient(closest-side,rgba(163,22,74,.35),transparent);right:30%;top:-170px}
.fkx-hero>*{position:relative;z-index:1}
.fkx-brand{display:flex;align-items:center;gap:14px;margin-bottom:18px}.fkx-brand img{width:64px;height:64px;border-radius:18px;background:#fff;box-shadow:0 8px 20px rgba(0,0,0,.25)}.fkx-brand span{font-size:15px;color:#C9D2F0}
.fkx-tag{display:inline-block;background:#A3164A;color:#fff;border-radius:999px;padding:3px 14px;font-size:13px;font-weight:700;margin-bottom:10px}
.fkx-hero h1{color:#fff!important;font-size:44px!important;font-weight:900!important;line-height:1.35;margin:0 0 12px!important}
.fkx-hero p{color:#C9D2F0;font-size:17px;line-height:2.05;margin:0 0 24px}
.fkx-btns{display:flex;gap:10px;flex-wrap:wrap}
.fkx-btn{display:inline-flex;align-items:center;gap:8px;height:54px;padding:0 26px;border-radius:16px;font-weight:800;font-size:15.5px;text-decoration:none!important;transition:transform .15s cubic-bezier(.3,.7,.2,1),filter .15s,background-color .15s}
.fkx-btn.p{background:linear-gradient(135deg,#1A37B8,#2FAFB8);color:#fff!important;box-shadow:0 10px 26px rgba(47,175,184,.35)}.fkx-btn.p:hover{filter:brightness(1.08);transform:translateY(-2px)}
.fkx-btn.g{background:rgba(255,255,255,.12);color:#fff!important;border:1px solid rgba(255,255,255,.28)}.fkx-btn.g:hover{background:rgba(255,255,255,.2)}
.fkx-btn:active{transform:scale(.95)}
.fkx-phone{text-align:center}.fkx-phone img{max-width:100%;max-height:520px;border-radius:30px;box-shadow:0 30px 60px rgba(0,0,0,.35);animation:fkxFloat 6s ease-in-out infinite}
@keyframes fkxFloat{0%,100%{transform:translateY(0) rotate(-2deg)}50%{transform:translateY(-12px) rotate(-.5deg)}}
.fkx-stats{display:flex;gap:10px;flex-wrap:wrap;margin-top:22px}.fkx-stats span{background:rgba(255,255,255,.1);border:1px solid rgba(255,255,255,.18);border-radius:999px;padding:6px 14px;font-size:13.5px;color:#E8ECF8}
/* feature cards */
.fkx-cards{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:16px}
.fkx-card{position:relative;overflow:hidden;border-radius:26px;padding:24px 22px 24px;color:#fff;min-height:250px;box-shadow:0 14px 30px rgba(15,26,79,.16);transition:transform .25s cubic-bezier(.3,.7,.2,1),box-shadow .25s}
.fkx-card:hover{transform:translateY(-6px);box-shadow:0 22px 40px rgba(15,26,79,.24)}
.fkx-card:after{content:"";position:absolute;width:180px;height:180px;border-radius:50%;background:rgba(255,255,255,.09);inset-inline-start:-50px;bottom:-70px}
.fkx-card.c1{background:linear-gradient(135deg,#1A37B8,#2FAFB8)}.fkx-card.c2{background:linear-gradient(135deg,#1A37B8,#A3164A)}.fkx-card.c3{background:linear-gradient(135deg,#2FAFB8,#1A9E8F)}.fkx-card.c4{background:radial-gradient(120% 90% at 80% 0%,#2B4BD6 0%,#0F1A4F 70%)}
.fkx-card h3{color:#fff!important;font-size:19px!important;font-weight:900!important;margin:18px 0 8px!important;position:relative;z-index:1}.fkx-card p{position:relative;z-index:1;margin:0;font-size:14px;line-height:2;color:rgba(255,255,255,.88)}
.fkx-card .pill{position:absolute;top:20px;inset-inline-end:20px;background:#fff;color:#A3164A;border-radius:999px;padding:2px 12px;font-size:12px;font-weight:800;z-index:2}
/* 3D icon */
.fk3d{position:relative;z-index:1;width:78px;height:78px;border-radius:24px;display:grid;place-items:center;background:linear-gradient(160deg,rgba(255,255,255,.95),rgba(232,236,248,.9));box-shadow:inset 0 -6px 0 rgba(15,26,79,.14),0 14px 24px rgba(0,0,0,.22);transform:perspective(500px) rotateX(14deg) rotateY(-16deg);animation:fk3d 5s ease-in-out infinite}
.fk3d:before{content:"";position:absolute;inset:4px 4px 50% 4px;border-radius:20px 20px 12px 12px;background:linear-gradient(180deg,rgba(255,255,255,.9),rgba(255,255,255,0));pointer-events:none}
.fk3d svg{position:relative;width:38px;height:38px;stroke:#1A37B8}
.fkx-card.c2 .fk3d svg{stroke:#A3164A}.fkx-card.c3 .fk3d svg{stroke:#1A9E8F}.fkx-card.c4 .fk3d svg{stroke:#0F1A4F}
.fkx-card:nth-child(2n) .fk3d{animation-delay:-1.6s}.fkx-card:nth-child(3n) .fk3d{animation-delay:-3.1s}
@keyframes fk3d{0%,100%{transform:perspective(500px) rotateX(14deg) rotateY(-16deg) translateY(0)}50%{transform:perspective(500px) rotateX(8deg) rotateY(-8deg) translateY(-8px)}}
/* premium block */
.fkx-prem{margin-top:56px;position:relative;overflow:hidden;background:linear-gradient(135deg,#1A37B8,#A3164A);border-radius:32px;padding:40px 36px;color:#fff;box-shadow:0 24px 50px rgba(163,22,74,.25)}
.fkx-prem .hd{display:flex;justify-content:space-between;align-items:flex-end;gap:20px;flex-wrap:wrap;margin-bottom:26px}
.fkx-prem h2{color:#fff!important;font-size:32px!important;font-weight:900!important;margin:8px 0!important}.fkx-prem .hd p{margin:0;color:#F1D6E2;line-height:2;max-width:560px}
.fkx-prem .price{font-size:15px;color:#F1D6E2;margin-bottom:10px;text-align:center}.fkx-prem .price b{display:block;font-size:30px;color:#fff;font-weight:900}
.fkx-prem .fkx-btn.p{background:#fff;color:#1A37B8!important;box-shadow:0 10px 26px rgba(0,0,0,.2)}
.fkx-shots{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:16px}.fkx-shots img{width:100%;aspect-ratio:4/5;object-fit:cover;border-radius:22px;box-shadow:0 14px 30px rgba(0,0,0,.22);display:block;transition:transform .25s}.fkx-shots img:hover{transform:translateY(-6px) scale(1.01)}
.fkx-free .fkx-shots img{box-shadow:0 14px 30px rgba(15,26,79,.16)}
/* products */
body.fkx-page .products{max-width:860px;margin:0 auto!important}
/* FAQ */
.fkx-faq{max-width:860px;margin:0 auto;display:grid;gap:12px}
.fkx-faq details{background:#fff;border-radius:22px;padding:0;overflow:hidden;box-shadow:0 6px 18px rgba(15,26,79,.06);transition:box-shadow .2s}
.fkx-faq details[open]{box-shadow:0 14px 30px rgba(26,55,184,.14)}
.fkx-faq summary{list-style:none;cursor:pointer;display:flex;align-items:center;gap:14px;padding:18px 20px;font-weight:800;font-size:16px;min-height:64px}
.fkx-faq summary::-webkit-details-marker{display:none}
.fkx-faq summary .q{flex:none;width:38px;height:38px;border-radius:12px;display:grid;place-items:center;background:linear-gradient(135deg,#1A37B8,#2FAFB8);color:#fff;font-weight:900}
.fkx-faq summary .pl{margin-inline-start:auto;flex:none;width:36px;height:36px;border-radius:50%;background:rgba(26,55,184,.08);position:relative;transition:transform .3s cubic-bezier(.3,.7,.2,1),background-color .2s}
.fkx-faq summary .pl:before,.fkx-faq summary .pl:after{content:"";position:absolute;left:50%;top:50%;width:14px;height:2.4px;border-radius:2px;background:#1A37B8;transform:translate(-50%,-50%)}
.fkx-faq summary .pl:after{transform:translate(-50%,-50%) rotate(90deg)}
.fkx-faq details[open] summary .pl{transform:rotate(45deg);background:#A3164A}.fkx-faq details[open] summary .pl:before,.fkx-faq details[open] summary .pl:after{background:#fff}
.fkx-faq .a{padding:0 72px 20px 20px;color:#3A3A45;line-height:2.1;animation:fkxA .35s cubic-bezier(.3,.7,.2,1)}
@keyframes fkxA{from{opacity:0;transform:translateY(-6px)}to{opacity:1;transform:none}}
@media(max-width:1024px){.fkx-cards{grid-template-columns:1fr 1fr}.fkx-shots{grid-template-columns:1fr 1fr}}
@media(max-width:768px){.fkx-hero{grid-template-columns:1fr;padding:30px 20px;border-radius:26px}.fkx-hero h1{font-size:32px!important}.fkx-phone img{max-height:380px}.fkx-prem{padding:28px 18px}.fkx-faq .a{padding:0 20px 18px}.fkx h2.sec{font-size:23px}}
@media(max-width:480px){.fkx-cards{grid-template-columns:1fr}}
@media(prefers-reduced-motion:reduce){.fkx-phone img,.fk3d,.fkx-faq .a{animation:none}.fkx-card,.fkx-btn,.fkx-shots img{transition:none}}
</style>
<?php }, 46);

/* ---------- Shop-wide layer: app colours on buttons and cards, richer footer ---------- */
add_action('wp_head', function () { ?>
<style id="avpr-design-app">
body{background:#F2F2F7}
.single_add_to_cart_button,.button.alt,.wc-proceed-to-checkout .checkout-button,.woocommerce-mini-cart__buttons .checkout,.wd-add-btn>a,.add_to_cart_button{background:linear-gradient(135deg,#1A37B8,#2FAFB8)!important;color:#fff!important;border:0!important;border-radius:14px!important;box-shadow:0 8px 18px rgba(26,55,184,.22)!important;transition:filter .15s,transform .15s!important}
.single_add_to_cart_button:hover,.button.alt:hover,.wc-proceed-to-checkout .checkout-button:hover,.wd-add-btn>a:hover,.add_to_cart_button:hover{filter:brightness(1.08)}
.wd-product .product-wrapper,.product-grid-item .product-wrapper{background:#fff;border-radius:22px!important;border:0!important;box-shadow:0 6px 18px rgba(15,26,79,.06)}
/* footer */
footer.wd-footer{background:radial-gradient(120% 120% at 85% 0%,#2B4BD6 0%,#0F1A4F 65%)!important;border-radius:32px 32px 0 0;margin-top:48px;overflow:hidden;position:relative;color:#C9D2F0}
footer.wd-footer:before{content:"";position:absolute;width:420px;height:420px;border-radius:50%;background:radial-gradient(closest-side,rgba(47,175,184,.28),transparent);left:-120px;top:-140px;pointer-events:none}
.avpr-ft{position:relative;display:grid;grid-template-columns:1.4fr 1fr 1fr 1fr;gap:28px;padding:44px 24px 30px!important;color:#C9D2F0}
.avpr-ft h4{color:#fff!important;font-size:16px!important;font-weight:800!important;margin:0 0 14px!important;display:flex;align-items:center;gap:8px}.avpr-ft h4:before{content:"";width:5px;height:18px;border-radius:3px;background:linear-gradient(180deg,#2FAFB8,#1A37B8)}
.avpr-ft p{margin:0 0 14px;line-height:2;font-size:14px}
.avpr-ft ul{list-style:none;margin:0!important;padding:0!important;display:grid;gap:8px}.avpr-ft li{margin:0!important}
.avpr-ft a{color:#E8ECF8!important;font-size:14.5px;text-decoration:none!important;transition:color .15s,padding .15s}.avpr-ft ul a:hover{color:#8FE3E8!important;padding-inline-start:4px}
.avpr-ft .logo{display:inline-flex;align-items:center;background:#fff;border-radius:14px;padding:8px 14px;margin-bottom:14px}.avpr-ft .logo img{height:30px;width:auto;display:block}
.avpr-ft .soc{display:flex;gap:10px;flex-wrap:wrap}.avpr-ft .soc a{width:44px;height:44px;border-radius:14px;display:grid;place-items:center;background:rgba(255,255,255,.1);border:1px solid rgba(255,255,255,.16);transition:background-color .15s,transform .15s}.avpr-ft .soc a:hover{background:linear-gradient(135deg,#1A37B8,#2FAFB8);transform:translateY(-2px)}
.avpr-ft .soc svg{width:20px;height:20px;stroke:#fff}
.avpr-ft .app{display:flex;align-items:center;gap:12px;background:rgba(255,255,255,.08);border:1px solid rgba(255,255,255,.14);border-radius:18px;padding:12px;margin-top:14px}.avpr-ft .app img{width:44px;height:44px;border-radius:12px;background:#fff}.avpr-ft .app b{display:block;color:#fff;font-size:14px}.avpr-ft .app small{font-size:12.5px}
.avpr-ft .avpr-enamad{margin:0!important;padding:0!important;background:none!important}
footer.wd-footer .wd-copyrights{position:relative;background:transparent!important;border-top:1px solid rgba(255,255,255,.12)!important;color:#AEB8DE!important}
footer.wd-footer .wd-copyrights a{color:#E8ECF8!important}
@media(max-width:900px){.avpr-ft{grid-template-columns:1fr 1fr}.avpr-ft .brand{grid-column:1/-1}}
@media(max-width:520px){.avpr-ft{grid-template-columns:1fr;padding-top:32px}footer.wd-footer{border-radius:24px 24px 0 0}}
</style>
<?php }, 47);

add_action('wp_footer', function () {
	$shop = home_url('/'); $ico = function ($d) { return '<svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $d . '</svg>'; }; ?>
<template id="avpr-ft-tpl"><div class="avpr-ft container">
	<div class="brand"><a class="logo" href="<?php echo esc_url($shop); ?>"><img src="<?php echo esc_url(wp_get_attachment_image_url(15571, 'medium') ?: ''); ?>" alt="فروشگاه AVPR"></a><p>فروشگاه AVPR؛ اپ تقویم هوانوردی فاخته، جزوه‌های آموزشی روابط عمومی هوانوردی و تقویم رومیزی فاخته.</p>
		<a class="app" href="https://avpr.ir/faakhte-app/"><img src="https://avpr.ir/faakhte/icon-192.png" alt=""><span><b>اپ فاخته را نصب کنید</b><small>کافه‌بازار، دانلود مستقیم و نسخهٔ وب</small></span></a></div>
	<div><h4>فروشگاه</h4><ul><li><a href="<?php echo esc_url($shop . 'product/faakhte-app-premium/'); ?>">نسخهٔ ویژهٔ فاخته</a></li><li><a href="<?php echo esc_url($shop . 'faakhte/'); ?>">تقویم و اپ فاخته</a></li><li><a href="<?php echo esc_url($shop . 'avpr-academy/'); ?>">جزوه‌های آکادمی AVPR</a></li><li><a href="<?php echo esc_url($shop . 'products/'); ?>">همهٔ محصولات</a></li></ul></div>
	<div><h4>راهنما</h4><ul><li><a href="<?php echo esc_url($shop . 'my-account/'); ?>">حساب کاربری</a></li><li><a href="<?php echo esc_url($shop . 'my-account/downloads/'); ?>">فایل‌های من</a></li><li><a href="<?php echo esc_url($shop . 'terms/'); ?>">قوانین خرید</a></li><li><a href="https://avpr.ir/">سایت AVPR</a></li></ul></div>
	<div><h4>با ما در ارتباط باشید</h4><div class="soc">
		<a href="https://t.me/avprchannel" target="_blank" rel="noopener" aria-label="تلگرام"><?php echo $ico('<path d="M21 4 3 11l6 2 2 6 3-4 5 4 2-15z"/><path d="m9 13 8-6"/>'); ?></a>
		<a href="https://instagram.com/avpr.ir" target="_blank" rel="noopener" aria-label="اینستاگرام"><?php echo $ico('<rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r=".6"/>'); ?></a>
		<a href="https://ble.ir/avpr2027" target="_blank" rel="noopener" aria-label="بله"><?php echo $ico('<path d="M21 12a8.5 8.5 0 0 1-12.6 7.5L3 21l1.5-5.4A8.5 8.5 0 1 1 21 12z"/>'); ?></a>
		<a href="https://www.linkedin.com/company/aviation-public-relations" target="_blank" rel="noopener" aria-label="لینکدین"><?php echo $ico('<rect x="3" y="3" width="18" height="18" rx="4"/><path d="M8 10v7M8 7v.01M12 17v-4a2 2 0 0 1 4 0v4M12 10v7"/>'); ?></a>
	</div><div class="en" style="margin-top:16px"></div></div>
</div></template>
<script>(function(){var f=document.querySelector('footer.wd-footer');if(!f||f.querySelector('.avpr-ft'))return;var n=document.getElementById('avpr-ft-tpl').content.firstElementChild.cloneNode(true);f.insertBefore(n,f.firstElementChild);function mv(){var e=document.querySelector('.avpr-enamad');if(e&&!n.contains(e))n.querySelector('.en').appendChild(e)}mv();setTimeout(mv,800)})();</script>
<?php }, 30);
