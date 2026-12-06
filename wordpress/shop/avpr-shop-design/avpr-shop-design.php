<?php
/**
 * Plugin Name: AVPR – لایهٔ طراحی فروشگاه
 * Description: طراحی صفحه‌های فروشگاه (اول صفحهٔ پرداخت) با کارت‌های سفید، سربرگ سرمه‌ای و فاصله‌گذاری درست. فقط CSS و چند برچسب؛ به تنظیمات فروشگاه دست نمی‌زند.
 * Version: 1.0.2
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
