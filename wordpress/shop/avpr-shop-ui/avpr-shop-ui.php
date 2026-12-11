<?php
/**
 * Plugin Name: AVPR – ظاهر مینیمال فروشگاه
 * Description: ظاهر تازهٔ فروشگاه AVPR (طرح بوم Claude): رنگ‌ها، کارت‌ها، انتخاب نسخهٔ PDF/چاپی با کارت، نوار ثابت خرید در موبایل، صفحهٔ جزوه‌ها، بخش‌های صفحهٔ اول، روش‌های پرداخت. تنظیمات ووکامرس را تغییر نمی‌دهد؛ با غیرفعال‌کردن، ظاهر قبلی برمی‌گردد.
 * Version: 1.3.0
 * Author: AVPR
 */
if (!defined('ABSPATH')) exit;

function avpr_ui_fa($n) { return strtr((string) $n, ['0'=>'۰','1'=>'۱','2'=>'۲','3'=>'۳','4'=>'۴','5'=>'۵','6'=>'۶','7'=>'۷','8'=>'۸','9'=>'۹']); }
function avpr_ui_money($n) { return avpr_ui_fa(number_format((float) $n)) ; }
function avpr_ui_toman($n) { return str_replace(',', '٬', avpr_ui_money($n)); }

/* ---------- Short titles for product cards (product edit → «عنوان کوتاه») ---------- */
add_action('add_meta_boxes', function () {
	add_meta_box('avpr_short', 'عنوان کوتاه (کارت‌های فروشگاه)', function ($post) {
		wp_nonce_field('avpr_short', 'avpr_short_nonce');
		echo '<input type="text" name="avpr_short" value="' . esc_attr(get_post_meta($post->ID, '_avpr_short', true)) . '" style="width:100%" placeholder="مثلاً: ارتباطات بحران"><p class="description">در فهرست محصولات به‌جای عنوان کامل نشان داده می‌شود. خالی = عنوان کامل.</p>';
	}, 'product', 'side');
});
add_action('save_post_product', function ($id) {
	if (!isset($_POST['avpr_short_nonce']) || !wp_verify_nonce($_POST['avpr_short_nonce'], 'avpr_short') || !current_user_can('edit_post', $id)) return;
	update_post_meta($id, '_avpr_short', sanitize_text_field(wp_unslash($_POST['avpr_short'] ?? '')));
});
add_action('init', function () { register_post_meta('product', '_avpr_short', ['type' => 'string', 'single' => true, 'show_in_rest' => true, 'auth_callback' => function () { return current_user_can('edit_products'); }]); });
function avpr_ui_short($id) { $s = trim((string) get_post_meta($id, '_avpr_short', true)); return $s !== '' ? $s : get_the_title($id); }
add_filter('the_title', function ($title, $id = 0) {
	if ((is_admin() && !wp_doing_ajax()) || !$id || get_post_type($id) !== 'product') return $title;
	if (function_exists('is_cart') && (is_cart() || is_checkout() || is_account_page())) return $title;
	if (is_singular('product') && (int) get_queried_object_id() === (int) $id) return $title;
	if (!doing_action('woocommerce_shop_loop_item_title') && !did_action('woocommerce_before_shop_loop_item')) return $title;
	$s = trim((string) get_post_meta($id, '_avpr_short', true));
	return $s !== '' ? esc_html($s) : $title;
}, 30, 2);

/* ---------- Global look ---------- */
add_action('wp_head', function () { ?>
<style id="avpr-ui">
:root{--avpr-ink:#1C1C1E;--avpr-navy:#1A37B8;--avpr-ground:#F2F2F7;--avpr-line:#E5E5EA;--avpr-muted:#6E6E73;--avpr-gold:#2FAFB8;--avpr-sand:#E8ECF8}
body,.website-wrapper,.main-page-wrapper,.wd-page-content{background:var(--avpr-ground)!important}
body{color:var(--avpr-ink)}
.whb-header .whb-main-header,.whb-general-header,.whb-header-bottom,.whb-sticky-header .whb-general-header{background:var(--avpr-ground)!important;border:0!important}
.wd-header-cart .wd-tools-icon,.wd-header-mobile-nav .wd-tools-icon,.wd-header-search .wd-tools-icon,.wd-header-my-account .wd-tools-icon{min-width:44px;min-height:44px;display:inline-flex;align-items:center;justify-content:center}
.wd-cart-number,.wd-tools-count{background:var(--avpr-gold)!important;color:#fff!important}
.button,button.button,a.button,.btn,.single_add_to_cart_button,.checkout-button,#place_order,.wc-proceed-to-checkout .button,.woocommerce-Button{border-radius:14px!important;min-height:48px;font-weight:700!important;text-transform:none!important;letter-spacing:0!important;box-shadow:none!important}
.single_add_to_cart_button,.checkout-button,#place_order,.wc-proceed-to-checkout .button,.btn-color-primary,.button.alt{background:var(--avpr-navy)!important;color:#fff!important;border:0!important}
.single_add_to_cart_button:hover,#place_order:hover,.checkout-button:hover{background:#18294d!important}
input[type=text],input[type=email],input[type=tel],input[type=password],input[type=number],select,textarea,.select2-container .select2-selection{border-radius:14px!important;border:1px solid #E1E1E8!important;background:#fff!important;min-height:50px;font-size:15px!important;box-shadow:none!important}
input:focus,select:focus,textarea:focus{border-color:var(--avpr-navy)!important;outline:2px solid rgba(31,53,99,.15)}
/* product cards */
.wd-product .product-wrapper{background:#fff;border:1px solid var(--avpr-line);border-radius:20px;padding:10px 10px 14px;height:100%}
.wd-product .product-element-top,.wd-product .product-image-link img{border-radius:14px;overflow:hidden}
.wd-product .wd-entities-title{font-size:15.5px!important;font-weight:700!important;line-height:1.6!important;margin-top:4px}
.wd-product .wd-product-cats{font-size:12.5px}.wd-product .wd-product-cats a{color:var(--avpr-muted)!important}
.wd-product .price,.wd-product .price .amount{color:var(--avpr-ink)!important;font-weight:700}
.wd-product .wd-add-btn .button,.wd-product .add_to_cart_button{min-height:44px}
/* single product */
.single-product .product_title{font-size:26px!important;font-weight:900!important;line-height:1.55!important}
.single-product .woocommerce-product-gallery .wd-carousel-item img,.single-product .woocommerce-product-gallery img{border-radius:22px}
.single-product .product-image-summary-wrap .woocommerce-product-gallery{background:#E5E5EA;border-radius:26px}
.single-product .shop_attributes,.single-product .product_meta,.single-product .wd-social-icons{display:none!important}
.avpr-ed{display:flex;flex-direction:column;gap:10px;margin:6px 0 16px}
.avpr-ed h3{font-size:15px!important;font-weight:700!important;margin:0 0 2px!important}
.avpr-ed button{all:unset;box-sizing:border-box;display:flex;align-items:center;gap:14px;min-height:72px;padding:12px 16px;border-radius:18px;background:#fff;border:1px solid #E1E1E8;cursor:pointer;color:var(--avpr-ink);font-family:inherit}
.avpr-ed button[aria-checked=true]{border:2px solid var(--avpr-navy);box-shadow:0 4px 14px rgba(31,53,99,.10)}
.avpr-ed .dot{flex:0 0 22px;height:22px;border-radius:50%;box-sizing:border-box;border:2px solid #C9C2B3}
.avpr-ed button[aria-checked=true] .dot{border:7px solid var(--avpr-navy)}
.avpr-ed .tx{flex:1;display:flex;flex-direction:column;gap:2px}.avpr-ed .tx b{font-size:16px}.avpr-ed .tx span{font-size:13px;color:var(--avpr-muted)}
.avpr-ed .pr{font-size:16px;font-weight:700;white-space:nowrap}.avpr-ed .pr small{font-size:12px;font-weight:500;color:var(--avpr-muted)}
.avpr-ed-on table.variations,.avpr-ed-on .reset_variations,.avpr-ed-on .single_variation .woocommerce-variation-price{display:none!important}
.avpr-bar{display:none}
@media(max-width:768px){
 .avpr-bar{display:flex;position:fixed;left:0;right:0;bottom:0;z-index:400;background:#fff;border-top:1px solid var(--avpr-line);padding:10px 14px calc(12px + env(safe-area-inset-bottom));align-items:center;gap:14px;box-shadow:0 -8px 24px rgba(20,33,61,.06)}
 .avpr-bar .p{display:flex;flex-direction:column;min-width:100px}.avpr-bar .p span{font-size:12px;color:var(--avpr-muted)}.avpr-bar .p b{font-size:17px;font-weight:900}
 .avpr-bar button{flex:1;height:54px;border:0;border-radius:16px;background:var(--avpr-navy);color:#fff;font:inherit;font-size:16px;font-weight:700}
 body.avpr-has-bar{padding-bottom:86px}
 body.avpr-has-bar .wd-sticky-btn,body.avpr-has-bar .wd-toolbar{display:none!important}
 .single-product .product_title{font-size:22px!important}
}
/* page title band → light & minimal; hidden where the page has its own heading */
.page-title{background:transparent!important;padding:18px 0 6px!important}.page-title:before,.page-title .wd-page-title-bg{display:none!important}
.page-title .entry-title,.page-title .title{color:var(--avpr-ink)!important;font-size:24px!important;font-weight:900!important}
.page-title .breadcrumbs,.page-title .breadcrumbs a,.page-title .wd-breadcrumbs a,.page-title .wd-breadcrumbs{color:var(--avpr-muted)!important;font-size:13px}
.home .page-title,.page-id-15655 .page-title,.woocommerce-cart .page-title,.woocommerce-checkout .page-title{display:none!important}
.avpr-ed-page .summary-inner>.price{display:none!important}
.avpr-ac a.added_to_cart{display:none!important}
/* header cart: icon + count only */
.whb-header .wd-header-cart .wd-tools-text,.whb-header .wd-header-cart .wd-cart-subtotal{display:none!important}
/* hover & active states: menus, mobile nav, account nav, header icons, footer links */
.wd-nav>li>a,.mobile-nav .wd-nav-mobile>li>a,.wd-nav-mobile li>a,.woocommerce-MyAccount-navigation li a,.wd-sub-menu li a{border-radius:12px;transition:background-color .15s,color .15s}
.wd-nav>li>a:hover,.wd-nav-mobile li>a:hover,.wd-sub-menu li a:hover,.woocommerce-MyAccount-navigation li a:hover{background:#EEF2F8!important;color:var(--avpr-navy)!important}
.wd-nav>li.current-menu-item>a,.wd-nav-mobile li.current-menu-item>a,.woocommerce-MyAccount-navigation li.is-active a,.wd-nav>li>a:active,.wd-nav-mobile li>a:active{background:var(--avpr-navy)!important;color:#fff!important}
.mobile-nav .wd-nav-mobile>li{border:0!important;margin:2px 10px}.mobile-nav .wd-nav-mobile>li>a{min-height:48px;padding:0 14px!important;font-size:15px!important;font-weight:500}
.mobile-nav .wd-nav-mob-tab>li>a{min-height:48px}.mobile-nav .wd-nav-mob-tab>li.wd-active>a{color:var(--avpr-navy)!important;font-weight:700}
.mobile-nav .wd-nav-mob-tab>li>a:hover{background:#EEF2F8}
.whb-header .wd-tools-element>a{border-radius:12px;transition:background-color .15s}.whb-header .wd-tools-element>a:hover{background:#E5E5EA}
.whb-header .wd-tools-element>a:active{background:#E1E1E8}
.wd-footer a:hover,footer a:hover{color:var(--avpr-navy)!important;text-decoration:underline}
.avpr-ac .add:hover,.avpr-bundle .add:hover{filter:brightness(1.12)}.avpr-seg button:hover{color:#1C1C1E}
.avpr-home .chips a:hover{border-color:var(--avpr-navy)}.avpr-home .vc:hover,.avpr-vols .vol:hover{border-color:#CFC6B4}
.avpr-enamad{display:flex;justify-content:center;margin:18px 0 4px}.avpr-enamad img{height:110px;width:auto;display:block}
/* product cards: static, no hover-expand, one price line */
.wd-product .fade-in-block,.wd-product .wd-more-desc,.wd-product .wd-more-desc-btn,.wd-product .hover-content{display:none!important}
.wd-hover-base .product-wrapper,.wd-hover-base:hover .product-wrapper{transform:none!important;box-shadow:none!important;margin:0!important}
.wd-hover-base .wd-bottom-actions,.wd-hover-base .wrapp-swatches,.wd-hover-base .content-product-imagin{display:none!important}.wd-hover-base .product-wrapper:before,.wd-hover-base .product-wrapper:after{display:none!important}
.wd-product .product-wrapper{transition:border-color .2s}.wd-product:hover .product-wrapper{border-color:#C9C0AC!important}
.wd-product .product-image-link img{transition:transform .35s ease}.wd-product:hover .product-image-link img{transform:scale(1.03)}
.wd-product .avpr-from{font-size:13.5px;color:var(--avpr-muted);font-weight:500}.wd-product .avpr-from .amount{font-size:15.5px;color:var(--avpr-ink);font-weight:700}
/* desktop main menu: heavier weight + red AVPR separators */
.whb-header .wd-nav-main>li>a{font-weight:800!important;font-size:15px!important}
.whb-header .wd-nav-main>li{position:relative}
.whb-header .wd-nav-main>li+li:before{content:"";position:absolute;inset-inline-start:-1px;top:50%;width:2px;height:14px;margin-top:-7px;border-radius:1px;background:#A3164A}
.whb-header .wd-nav-main{gap:6px}
/* slider hero */
.avpr-sl-item{background:var(--avpr-navy)!important;border-radius:26px!important}
.avpr-sl h2{color:#fff!important;font-weight:900}.avpr-sl p{color:#D9DEEA!important}
.avpr-sl .b{background:rgba(233,196,106,.18)!important;color:#E9C46A!important;border-radius:20px!important}
.avpr-sl .avpr-sl-item .btn,.avpr-sl .btn{background:#fff!important;color:var(--avpr-navy)!important;border-radius:14px!important;min-height:48px;line-height:48px!important;padding:0 26px!important}
.avpr-sl-item img{box-shadow:none!important;border-radius:18px!important}
/* checkout */
.avpr-steps{list-style:none;margin:0 0 22px!important;padding:0!important;display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:8px;text-align:center;font-size:13px}
.avpr-steps li{display:flex;flex-direction:column;gap:7px;color:#8E8E93;margin:0!important}.avpr-steps li:before{content:"";height:4px;border-radius:2px;background:#E1E1E8}
.avpr-steps li.on{color:var(--avpr-ink);font-weight:700}.avpr-steps li.on:before{background:var(--avpr-navy)}
.avpr-note{padding:11px 14px;border-radius:12px;background:#EEF2F8;color:#33426A;font-size:13.5px;line-height:1.9;margin:0 0 16px}
.woocommerce-checkout-review-order,#order_review,.woocommerce-billing-fields,.shop_table{background:#fff;border-radius:20px}
#payment{background:transparent!important}
#payment ul.wc_payment_methods{border:0!important;padding:0!important;display:flex;flex-direction:column;gap:10px;margin:0 0 16px!important}
#payment ul.wc_payment_methods li.wc_payment_method{background:#fff;border:1px solid #E1E1E8;border-radius:18px;padding:14px 16px!important;margin:0!important;list-style:none}
#payment ul.wc_payment_methods li.wc_payment_method:has(input:checked){border:2px solid var(--avpr-navy);box-shadow:0 4px 14px rgba(31,53,99,.08)}
#payment li.wc_payment_method>label{display:flex!important;align-items:center;gap:10px;font-weight:700;font-size:15.5px;cursor:pointer;min-height:44px;flex-wrap:wrap}
#payment li.wc_payment_method>label .avpr-pm-ic{margin-inline-start:auto;display:inline-flex;align-items:center;gap:8px}
#payment li.wc_payment_method>label img.avpr-sep-logo{height:34px;width:auto;margin:0!important;max-height:34px!important}
#payment .payment_box{background:#F2F2F7!important;border-radius:12px;margin:10px 0 0!important;font-size:13.5px}
#payment .payment_box:before{display:none!important}
.avpr-secure{display:flex;align-items:center;gap:10px;justify-content:center;flex-wrap:wrap;font-size:12.5px;color:var(--avpr-muted);margin:12px 0 0;line-height:1.9;text-align:center}
.avpr-secure img{height:28px;width:auto}
#place_order{width:100%;height:56px;font-size:16.5px!important}
</style>
<?php }, 100);

/* ---------- Edition cards + mobile sticky bar on variable products ---------- */
add_action('wp_footer', function () {
	if (!function_exists('is_product') || !is_product()) return; ?>
<script id="avpr-ui-product">(function(){
function fa(n){return String(n).replace(/\d/g,function(d){return'۰۱۲۳۴۵۶۷۸۹'[d]})}
function money(n){return fa(Math.round(n).toLocaleString('en-US')).replace(/,/g,'٬')}
var form=document.querySelector('form.variations_form');var btn=document.querySelector('.single_add_to_cart_button');
if(form){var sel=form.querySelector('select[name^="attribute_"]');var data=[];try{data=JSON.parse(form.dataset.product_variations||'[]')}catch(e){}
 if(sel&&data.length){var key=sel.name,box=document.createElement('div');box.className='avpr-ed';box.setAttribute('role','radiogroup');box.setAttribute('aria-label','نوع نسخه');box.innerHTML='<h3>نسخه را انتخاب کنید</h3>';
  var sub={pdf:'دانلود فوری پس از پرداخت',print:'قطع وزیری · ارسال پستی'};var buttons=[];
  [].slice.call(sel.options).forEach(function(o){if(!o.value)return;var v=data.filter(function(x){return x.attributes[key]===o.value})[0];if(!v)return;
   var b=document.createElement('button');b.type='button';b.setAttribute('role','radio');b.dataset.val=o.value;b.dataset.price=v.display_price;
   b.innerHTML='<span class="dot"></span><span class="tx"><b>'+o.text+'</b><span>'+(sub[o.value]||'')+'</span></span><span class="pr">'+money(v.display_price)+' <small>تومان</small></span>';
   b.onclick=function(){pick(o.value)};box.appendChild(b);buttons.push(b)});
  function pick(val){sel.value=val;if(window.jQuery)jQuery(sel).trigger('change');else sel.dispatchEvent(new Event('change',{bubbles:true}));buttons.forEach(function(b){b.setAttribute('aria-checked',b.dataset.val===val?'true':'false')});upd()}
  var wrap=form.querySelector('.single_variation_wrap')||form.querySelector('table.variations');wrap.parentNode.insertBefore(box,wrap);form.classList.add('avpr-ed-on');document.body.classList.add('avpr-ed-page');
  var start=(buttons.filter(function(b){return b.dataset.val==='pdf'})[0]||buttons[0]||{}).dataset.val;if(start)setTimeout(function(){pick(start)},60);
 }}
function cur(){var on=document.querySelector('.avpr-ed button[aria-checked=true]');var q=document.querySelector('form.cart input.qty');var n=q?Math.max(1,+q.value||1):1;
 if(on)return{label:on.querySelector('.tx b').textContent+(n>1?' × '+fa(n):''),p:on.dataset.price*n};
 var pe=document.querySelector('.summary-inner .price .woocommerce-Price-amount bdi, .summary .price .amount');return{label:'',p:pe?+pe.textContent.replace(/[^\d۰-۹]/g,'').replace(/[۰-۹]/g,function(d){return'۰۱۲۳۴۵۶۷۸۹'.indexOf(d)}):0}}
var bar;function upd(){if(!bar)return;var c=cur();bar.querySelector('.p span').textContent=c.label||'قیمت';bar.querySelector('.p b').innerHTML=money(c.p)+' <small style="font-size:12px;font-weight:500;color:#6E6E73">تومان</small>'}
if(btn){bar=document.createElement('div');bar.className='avpr-bar';bar.innerHTML='<div class="p"><span></span><b></b></div><button type="button">افزودن به سبد خرید</button>';
 bar.querySelector('button').onclick=function(){btn.click()};document.body.appendChild(bar);document.body.classList.add('avpr-has-bar');
 document.addEventListener('change',function(e){if(e.target.matches&&e.target.matches('input.qty'))upd()});upd()}
})();</script>
<?php });

/* ---------- SEP/Saman logo: gateway setting, else the media file «saman-bank-logo» ---------- */
function avpr_ui_sep_logo() {
	static $u = null; if ($u !== null) return $u;
	$u = trim((string) (get_option('woocommerce_avpr_sep_settings', [])['logo'] ?? ''));
	if ($u === '') { $a = get_posts(['post_type' => 'attachment', 'name' => 'saman-bank-logo', 'numberposts' => 1, 'post_status' => 'inherit']); if ($a) $u = (string) wp_get_attachment_url($a[0]->ID); }
	return $u;
}

/* ---------- Loop price for variable products: «از … تومان» ---------- */
add_filter('woocommerce_variable_price_html', function ($html, $product) {
	if (is_admin() && !wp_doing_ajax()) return $html;
	if (is_singular('product') && (int) get_queried_object_id() === (int) $product->get_id()) return $html;
	$min = $product->get_variation_price('min', true);
	return $min !== '' ? '<span class="avpr-from">از ' . wc_price($min) . '</span>' : $html;
}, 50, 2);

/* ---------- Persian digits in prices ---------- */
add_filter('wc_price', function ($html) {
	if (is_admin() && !wp_doing_ajax()) return $html;
	return preg_replace_callback('/>([^<]*)</u', function ($m) {
		$parts = preg_split('/(&#?[a-zA-Z0-9]+;)/u', $m[1], -1, PREG_SPLIT_DELIM_CAPTURE);
		foreach ($parts as $i => $p) if ($i % 2 === 0) $parts[$i] = str_replace(',', '٬', avpr_ui_fa($p));
		return '>' . implode('', $parts) . '<';
	}, $html);
}, 20);

/* ---------- Enamad trust seal in the shop footer ---------- */
add_action('wp_footer', function () {
	if (is_admin()) return; ?>
<template id="avpr-enamad-tpl"><div class="avpr-enamad"><a referrerpolicy="origin" target="_blank" rel="noopener" href="https://trustseal.enamad.ir/?id=8669471&amp;Code=10Y6M67fdeZToHjQ7L8QPuD8tycg1ben"><img referrerpolicy="origin" src="https://trustseal.enamad.ir/logo.aspx?id=8669471&amp;Code=10Y6M67fdeZToHjQ7L8QPuD8tycg1ben" alt="نماد اعتماد الکترونیکی" style="cursor:pointer" code="10Y6M67fdeZToHjQ7L8QPuD8tycg1ben"></a></div></template>
<script>(function(){var f=document.querySelector('.wd-copyrights, .copyrights-wrapper, footer.footer-container, .footer-container');if(!f||document.querySelector('.avpr-enamad'))return;var n=document.getElementById('avpr-enamad-tpl').content.cloneNode(true);f.parentNode.insertBefore(n,f);
var im=document.querySelector('.avpr-enamad img');function fb(){if(im.naturalWidth)return;var a=im.closest('a');if(a.dataset.fb)return;a.dataset.fb=1;im.style.display='none';a.style.cssText='display:inline-flex;align-items:center;gap:8px;border:1px solid #E1E1E8;border-radius:12px;padding:8px 14px;font-size:13.5px;color:#1C1C1E;background:#fff';a.insertAdjacentHTML('beforeend','<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#1E6B45" stroke-width="2" aria-hidden="true"><path d="M12 3l7 3v6c0 4.5-3 7.5-7 9-4-1.5-7-4.5-7-9V6z"/><path d="M9 12l2 2 4-4"/></svg>نماد اعتماد الکترونیکی')}
if(im.complete)fb();else{im.addEventListener('error',fb);im.addEventListener('load',fb)}setTimeout(fb,6000)})();</script>
<?php }, 30);

/* ---------- Shared bits for shortcodes ---------- */
function avpr_ui_cover($id, $size = 'medium_large') { return get_the_post_thumbnail_url($id, $size) ?: wc_placeholder_img_src(); }
function avpr_ui_var_prices($pid) {
	$p = wc_get_product($pid); $out = [];
	if (!$p) return $out;
	if ($p->is_type('variable')) foreach ($p->get_children() as $vid) { $v = wc_get_product($vid); if (!$v || !$v->is_purchasable()) continue; $a = $v->get_attributes(); $out[reset($a)] = ['id' => $vid, 'price' => (float) $v->get_price(), 'reg' => (float) $v->get_regular_price()]; }
	return $out;
}
function avpr_ui_icon($k) {
	$i = [
		'lock'  => '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#1A37B8" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="4" y="10" width="16" height="10" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/></svg>',
		'down'  => '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#1A37B8" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 4v11M7 10l5 5 5-5M5 20h14"/></svg>',
		'truck' => '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#1A37B8" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 7h11v9H3zM14 10h4l3 3v3h-7"/><circle cx="7" cy="17.5" r="1.6"/><circle cx="17" cy="17.5" r="1.6"/></svg>',
		'card'  => '<svg width="30" height="22" viewBox="0 0 30 22" fill="none" stroke="#1A37B8" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="1" y="3" width="17" height="11" rx="2"/><path d="M1 7h17"/><rect x="12" y="9" width="17" height="11" rx="2" fill="#fff"/><path d="M12 13h17M15 17h4"/></svg>',
		'shield'=> '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#1A37B8" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3l7 3v6c0 4.5-3 7.5-7 9-4-1.5-7-4.5-7-9V6z"/><path d="M9 12l2 2 4-4"/></svg>',
	];
	return $i[$k] ?? '';
}

/* ---------- [avpr_academy ids="…" bundle="…"] ---------- */
add_shortcode('avpr_academy', function ($a) {
	$a = shortcode_atts(['ids' => '15629,15632,15635,15638,15641', 'bundle' => '15645'], $a);
	$ids = array_filter(array_map('intval', explode(',', $a['ids'])));
	$b = (int) $a['bundle']; $bp = avpr_ui_var_prices($b);
	ob_start(); ?>
<div class="avpr-ac" dir="rtl" data-fmt="pdf">
<div class="avpr-ac-head"><h1>جزوه‌های آموزشی آکادمی AVPR</h1><p>پنج جلد کاربردی روابط عمومی هوانوردی · نویسنده: محمدعلی فخارمنش</p></div>
<div class="avpr-seg" role="radiogroup" aria-label="نوع نسخه"><button type="button" role="radio" aria-checked="true" data-f="pdf">PDF · دانلود فوری</button><button type="button" role="radio" aria-checked="false" data-f="print">چاپی · ارسال پستی</button></div>
<?php if ($b && $bp): $covers = array_slice($ids, 0, 3); ?>
<article class="avpr-bundle">
<a class="st" href="<?php echo esc_url(get_permalink($b)); ?>"><?php foreach (array_reverse($covers) as $k => $cid) echo '<img src="' . esc_url(avpr_ui_cover($cid, 'medium')) . '" alt="" style="--k:' . $k . '">'; ?></a>
<div class="tx">
<?php foreach (['pdf', 'print'] as $f): if (empty($bp[$f])) continue; $off = $bp[$f]['reg'] > $bp[$f]['price'] ? round(100 - $bp[$f]['price'] * 100 / $bp[$f]['reg']) : 0; ?>
<div class="f-<?php echo $f; ?>">
<?php if ($off) echo '<span class="off">' . avpr_ui_fa($off) . '٪ تخفیف</span>'; ?>
<a href="<?php echo esc_url(get_permalink($b)); ?>" class="nm">بستهٔ کامل ۵ جلدی</a>
<span class="pr"><b><?php echo avpr_ui_toman($bp[$f]['price']); ?></b><?php if ($off) echo ' <s>' . avpr_ui_toman($bp[$f]['reg']) . '</s>'; ?> <small>تومان</small></span>
<button type="button" class="add" data-id="<?php echo (int) $bp[$f]['id']; ?>">افزودن بسته به سبد</button>
</div>
<?php endforeach; ?>
</div>
</article>
<?php endif; ?>
<h2>جلدها</h2>
<div class="avpr-vols">
<?php foreach ($ids as $pid): $vp = avpr_ui_var_prices($pid); if (!$vp) continue; $t = get_the_title($pid); $n = preg_match('/جلد\s*([0-9۰-۹]+)/u', $t, $m) ? avpr_ui_fa($m[1]) : ''; ?>
<article class="vol">
<a href="<?php echo esc_url(get_permalink($pid)); ?>" class="cv"><img src="<?php echo esc_url(avpr_ui_cover($pid, 'medium')); ?>" alt="<?php echo esc_attr($t); ?>" loading="lazy"></a>
<div class="tx"><?php if ($n) echo '<span class="n">جلد ' . esc_html($n) . '</span>'; ?><a href="<?php echo esc_url(get_permalink($pid)); ?>" class="nm"><?php echo esc_html(avpr_ui_short($pid)); ?></a>
<?php foreach (['pdf', 'print'] as $f) if (!empty($vp[$f])) echo '<span class="pr f-' . $f . '"><b>' . avpr_ui_toman($vp[$f]['price']) . '</b> <small>تومان</small></span>'; ?></div>
<?php foreach (['pdf', 'print'] as $f) if (!empty($vp[$f])) echo '<button type="button" class="add f-' . $f . '" data-id="' . (int) $vp[$f]['id'] . '" aria-label="افزودن ' . esc_attr($t) . ' به سبد">افزودن</button>'; ?>
</article>
<?php endforeach; ?>
</div>
<p class="avpr-ac-note">نسخهٔ چاپی: قطع وزیری، جلد رنگی، صفحات سیاه‌وسفید. نسخهٔ PDF: بلافاصله پس از پرداخت در «حساب من» دانلود می‌شود.</p>
<a class="avpr-ac-cart" href="<?php echo esc_url(wc_get_cart_url()); ?>" hidden><span>مشاهدهٔ سبد خرید</span><span>←</span></a>
</div>
<style>
.avpr-ac{max-width:760px;margin:0 auto;color:#1C1C1E}.avpr-ac *{box-sizing:border-box}
.avpr-ac-head h1{font-size:28px!important;font-weight:900!important;line-height:1.5!important;margin:0!important}.avpr-ac-head p{margin:6px 0 0!important;font-size:15px;color:#6E6E73}
.avpr-seg{margin:20px 0 0;padding:4px;border-radius:16px;background:#E5E5EA;display:grid;grid-template-columns:1fr 1fr;gap:4px}
.avpr-seg button{all:unset;box-sizing:border-box;height:46px;border-radius:12px;text-align:center;font-size:14.5px;color:#6E6E73;cursor:pointer;font-family:inherit}
.avpr-seg button[aria-checked=true]{background:#fff;color:#1C1C1E;font-weight:700;box-shadow:0 1px 3px rgba(20,33,61,.12)}
.avpr-bundle{margin:16px 0 0;border-radius:22px;background:#1A37B8;color:#fff;padding:20px;display:flex;gap:18px;align-items:center}
.avpr-bundle .st{position:relative;flex:0 0 100px;height:124px}.avpr-bundle .st img{position:absolute;top:calc(var(--k)*-5px + 12px);left:calc(var(--k)*16px);width:66px;height:94px;object-fit:cover;border-radius:6px;transform:rotate(calc((var(--k) - 2)*4deg));box-shadow:0 6px 14px rgba(0,0,0,.2)}
.avpr-bundle .tx>div{display:flex;flex-direction:column;gap:6px;align-items:flex-start}
.avpr-bundle .off{font-size:12.5px;font-weight:700;color:#1A37B8;background:#E9C46A;border-radius:12px;padding:2px 10px}
.avpr-bundle .nm{font-size:18px;font-weight:900;color:#fff!important}.avpr-bundle .pr{font-size:15px}.avpr-bundle s{color:#AEB8CF;font-size:13px}.avpr-bundle small{color:#D9DEEA;font-size:12px}
.avpr-bundle .add{all:unset;box-sizing:border-box;margin-top:4px;height:46px;padding:0 20px;border-radius:12px;background:#fff;color:#1A37B8;font-size:14.5px;font-weight:700;cursor:pointer;font-family:inherit;display:inline-flex;align-items:center}
.avpr-ac h2{font-size:18px!important;font-weight:900!important;margin:26px 0 12px!important}
.avpr-vols{display:flex;flex-direction:column;gap:10px}
.avpr-vols .vol{background:#fff;border:1px solid #E5E5EA;border-radius:18px;padding:12px;display:flex;gap:14px;align-items:center}
.avpr-vols .cv img{width:72px;height:100px;object-fit:cover;border-radius:8px;display:block}
.avpr-vols .tx{flex:1;min-width:0;display:flex;flex-direction:column;gap:3px}.avpr-vols .n{font-size:12.5px;color:#6E6E73}.avpr-vols .nm{font-size:16px;font-weight:700;line-height:1.6;color:#1C1C1E!important}
.avpr-vols .pr{font-size:14.5px}.avpr-vols small{font-size:12px;color:#6E6E73}
.avpr-vols .add{all:unset;box-sizing:border-box;flex:0 0 auto;min-width:88px;height:46px;border-radius:12px;background:#1A37B8;color:#fff;font-size:14.5px;font-weight:700;cursor:pointer;text-align:center;font-family:inherit}
.avpr-ac .add.done{background:#EEF7F1!important;color:#1E6B45!important;border:1px solid #CFE3D6}
.avpr-ac .add[disabled]{opacity:.6}
.avpr-ac[data-fmt=pdf] .f-print,.avpr-ac[data-fmt=print] .f-pdf{display:none!important}
.avpr-ac-note{font-size:13px!important;line-height:2!important;color:#6E6E73;margin:18px 0 0!important}
.avpr-ac-cart{position:sticky;bottom:14px;margin:18px 0 0;height:56px;border-radius:16px;background:#1C1C1E;color:#fff!important;display:flex;align-items:center;justify-content:space-between;padding:0 20px;font-size:15px;font-weight:700}
.avpr-ac-cart[hidden]{display:none}
@media(max-width:600px){.avpr-ac-head h1{font-size:23px!important}.avpr-bundle{padding:16px;gap:14px}.avpr-bundle .st{flex-basis:88px}}
</style>
<script>(function(){var r=document.currentScript.previousElementSibling.previousElementSibling;
r.querySelectorAll('.avpr-seg button').forEach(function(b){b.onclick=function(){r.dataset.fmt=b.dataset.f;r.querySelectorAll('.avpr-seg button').forEach(function(x){x.setAttribute('aria-checked',x===b?'true':'false')})}});
var url=(window.wc_add_to_cart_params&&wc_add_to_cart_params.wc_ajax_url||'/shop/?wc-ajax=%%endpoint%%').replace('%%endpoint%%','add_to_cart');
r.querySelectorAll('.add').forEach(function(b){b.onclick=function(){if(b.classList.contains('done')){location.href=r.querySelector('.avpr-ac-cart').href;return}b.disabled=true;var t=b.textContent;b.textContent='…';
 var fd=new FormData();fd.append('product_id',b.dataset.id);fd.append('quantity','1');
 fetch(url,{method:'POST',body:fd,credentials:'same-origin'}).then(function(x){return x.json()}).then(function(j){b.disabled=false;
  if(!j||j.error){b.textContent=t;if(j&&j.product_url)location.href=j.product_url;return}
  b.classList.add('done');b.textContent='✓ در سبد';r.querySelector('.avpr-ac-cart').hidden=false;
  if(window.jQuery)jQuery(document.body).trigger('added_to_cart',[j.fragments,j.cart_hash,jQuery(b)]);}).catch(function(){b.disabled=false;b.textContent=t})}});
})();</script>
<?php return ob_get_clean();
});

/* ---------- [avpr_home] sections under the slider ---------- */
add_shortcode('avpr_home', function ($a) {
	$a = shortcode_atts(['ids' => '15629,15632,15635,15638,15641', 'bundle' => '15645', 'app' => '15589', 'academy' => '/avpr-academy/', 'faakhte' => '/faakhte/'], $a);
	$ids = array_filter(array_map('intval', explode(',', $a['ids'])));
	$bp = avpr_ui_var_prices((int) $a['bundle']);
	$app = wc_get_product((int) $a['app']);
	$ac = home_url($a['academy']); $fk = home_url($a['faakhte']);
	ob_start(); ?>
<div class="avpr-home" dir="rtl">
<nav class="chips" aria-label="دسته‌ها"><a class="on" href="<?php echo esc_url(wc_get_page_permalink('shop')); ?>">همه</a><a href="<?php echo esc_url($ac); ?>">جزوه‌های آکادمی</a><a href="<?php echo esc_url($fk); ?>">تقویم و اپ فاخته</a></nav>
<div class="hd"><h2>جزوه‌های آکادمی AVPR</h2><a href="<?php echo esc_url($ac); ?>">همه ←</a></div>
<div class="row">
<?php foreach ($ids as $pid): $vp = avpr_ui_var_prices($pid); if (!$vp) continue; $t = get_the_title($pid); $n = preg_match('/جلد\s*([0-9۰-۹]+)/u', $t, $m) ? avpr_ui_fa($m[1]) : '';
	$min = min(array_column($vp, 'price')); ?>
<a class="vc" href="<?php echo esc_url(get_permalink($pid)); ?>"><span class="im"><img src="<?php echo esc_url(avpr_ui_cover($pid, 'medium')); ?>" alt="<?php echo esc_attr($t); ?>" loading="lazy"></span><?php if ($n) echo '<span class="n">جلد ' . esc_html($n) . '</span>'; ?><span class="nm"><?php echo esc_html(avpr_ui_short($pid)); ?></span><span class="pr">از <b><?php echo avpr_ui_toman($min); ?></b> تومان</span></a>
<?php endforeach; ?>
</div>
<div class="duo">
<?php if (!empty($bp['pdf'])): $off = $bp['pdf']['reg'] > $bp['pdf']['price'] ? round(100 - $bp['pdf']['price'] * 100 / $bp['pdf']['reg']) : 0; ?>
<a class="bundle" href="<?php echo esc_url(get_permalink((int) $a['bundle'])); ?>"><span class="st"><?php foreach (array_reverse(array_slice($ids, 0, 3)) as $k => $cid) echo '<img src="' . esc_url(avpr_ui_cover($cid, 'medium')) . '" alt="" style="--k:' . $k . '">'; ?></span>
<span class="tx"><?php if ($off) echo '<span class="off">' . avpr_ui_fa($off) . '٪ تخفیف</span>'; ?><span class="nm">بستهٔ کامل ۵ جلدی</span><span class="pr"><bdi>PDF</bdi> <b><?php echo avpr_ui_toman($bp['pdf']['price']); ?></b><?php if ($off) echo ' <s>' . avpr_ui_toman($bp['pdf']['reg']) . '</s>'; ?><?php if (!empty($bp['print'])) echo ' · چاپی <b>' . avpr_ui_toman($bp['print']['price']) . '</b>'; ?> تومان</span></span></a>
<?php endif; if ($app && $app->get_status() === 'publish'): ?>
<a class="app" href="<?php echo esc_url($app->get_permalink()); ?>"><img src="<?php echo esc_url(avpr_ui_cover($app->get_id(), 'medium')); ?>" alt="<?php echo esc_attr($app->get_name()); ?>" loading="lazy"><span class="tx"><span class="nm"><?php echo esc_html(avpr_ui_short($app->get_id())); ?></span><span class="pr"><b><?php echo avpr_ui_toman($app->get_price()); ?></b> تومان</span></span></a>
<?php elseif ($app): ?>
<a class="app" href="https://avpr.ir/faakhte-app/"><img src="<?php echo esc_url(avpr_ui_cover($app->get_id(), 'medium')); ?>" alt="اپلیکیشن فاخته" loading="lazy"><span class="tx"><span class="nm">اپلیکیشن تقویم فاخته</span><span class="pr"><b>رایگان</b> · بازار، مایکت، دانلود مستقیم و نسخهٔ وب</span></span></a>
<?php endif; ?>
</div>
<ul class="trust"><li><?php echo avpr_ui_icon('lock'); ?>پرداخت امن با درگاه بانک سامان</li><li><?php echo avpr_ui_icon('down'); ?>دانلود فوری فایل پس از پرداخت</li><li><?php echo avpr_ui_icon('truck'); ?>ارسال پستی نسخه‌های چاپی</li></ul>
</div>
<style>
.avpr-home{color:#1C1C1E}.avpr-home *{box-sizing:border-box}
.avpr-home .chips{display:flex;gap:8px;overflow-x:auto;padding:4px 0 6px;scrollbar-width:none}.avpr-home .chips::-webkit-scrollbar{display:none}
.avpr-home .chips a{flex:0 0 auto;height:44px;padding:0 18px;border-radius:22px;background:#fff;border:1px solid #E1E1E8;font-size:14.5px;font-weight:500;display:flex;align-items:center;color:#1C1C1E!important;white-space:nowrap}
.avpr-home .chips a.on{background:#1C1C1E;border-color:#1C1C1E;color:#fff!important;font-weight:700}
.avpr-home .hd{display:flex;align-items:baseline;justify-content:space-between;margin:30px 0 14px}.avpr-home .hd h2{margin:0!important;font-size:24px!important;font-weight:900!important}.avpr-home .hd a{font-weight:700;color:#1A37B8!important;padding:10px 0}
.avpr-home .row{display:grid;grid-template-columns:repeat(5,minmax(0,1fr));gap:16px}
.avpr-home .vc{background:#fff;border:1px solid #E5E5EA;border-radius:20px;padding:12px;display:flex;flex-direction:column;gap:8px;color:#1C1C1E!important}
.avpr-home .vc .im{background:#F1EEE7;border-radius:14px;height:230px;display:flex;align-items:center;justify-content:center}.avpr-home .vc img{max-height:196px;width:auto;border-radius:7px;box-shadow:0 10px 20px rgba(20,33,61,.16)}
.avpr-home .vc .n{font-size:12.5px;color:#6E6E73}.avpr-home .vc .nm{font-size:16px;font-weight:700;line-height:1.6;min-height:51px}.avpr-home .vc .pr{font-size:13.5px;color:#6E6E73}.avpr-home .vc .pr b{color:#1C1C1E;font-size:15.5px}
.avpr-home .duo{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:16px;margin-top:22px}
.avpr-home .bundle{border-radius:24px;background:#E8ECF8;padding:24px;display:flex;align-items:center;gap:24px;color:#1C1C1E!important}
.avpr-home .st{position:relative;flex:0 0 118px;height:140px}.avpr-home .st img{position:absolute;top:calc(var(--k)*-6px + 14px);left:calc(var(--k)*18px);width:78px;height:110px;object-fit:cover;border-radius:7px;transform:rotate(calc((var(--k) - 2)*4deg));box-shadow:0 6px 14px rgba(20,33,61,.18)}
.avpr-home .tx{display:flex;flex-direction:column;gap:6px}.avpr-home .off{font-size:13px;font-weight:700;color:#8A6414}.avpr-home .nm{font-size:19px;font-weight:900}.avpr-home .bundle .pr{font-size:14.5px;color:#4A4537}.avpr-home s{color:#8E8E93}
.avpr-home .app{border-radius:24px;background:#fff;border:1px solid #E5E5EA;padding:24px;display:flex;align-items:center;gap:20px;color:#1C1C1E!important}.avpr-home .app img{width:96px;height:96px;object-fit:cover;border-radius:22px}.avpr-home .app .pr{font-size:15px}
.avpr-home .trust{list-style:none;margin:22px 0 10px!important;padding:20px 24px!important;border-radius:22px;background:#fff;border:1px solid #E5E5EA;display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:14px}
.avpr-home .trust li{display:flex;align-items:center;gap:12px;font-size:14.5px;font-weight:500;margin:0!important}
@media(max-width:900px){.avpr-home .row{display:flex;overflow-x:auto;scroll-snap-type:x mandatory;margin:0 -15px;padding:0 15px 6px;scrollbar-width:none}.avpr-home .row::-webkit-scrollbar{display:none}.avpr-home .vc{flex:0 0 156px;scroll-snap-align:start}.avpr-home .vc .im{height:190px}.avpr-home .vc img{max-height:160px}.avpr-home .duo{grid-template-columns:1fr}}
@media(max-width:600px){.avpr-home .hd h2{font-size:20px!important}.avpr-home .bundle,.avpr-home .app{padding:18px;gap:16px}.avpr-home .st{flex-basis:96px;height:118px}.avpr-home .st img{width:64px;height:90px}.avpr-home .app img{width:72px;height:72px}.avpr-home .trust{grid-template-columns:repeat(3,minmax(0,1fr));padding:16px!important;text-align:center}.avpr-home .trust li{flex-direction:column;gap:6px;font-size:12.5px}}
</style>
<?php return ob_get_clean();
});

/* ---------- Checkout: steps, digital note, payment icons, secure line ---------- */
add_action('woocommerce_before_checkout_form', function () {
	echo '<ol class="avpr-steps" aria-label="مراحل خرید"><li class="on">سبد</li><li class="on">اطلاعات و پرداخت</li><li>دریافت سفارش</li></ol>';
}, 1);
add_action('woocommerce_before_checkout_billing_form', function () {
	if (!WC()->cart) return;
	$sub = false; $files = false;
	foreach (WC()->cart->get_cart() as $it) { $p = $it['data']; if ($p && !($p->is_virtual() || $p->is_downloadable())) return; if ((int) $it['product_id'] === 15589) $sub = true; else $files = true; }
	if ($sub && !$files) echo '<p class="avpr-note">سفارش شما اشتراک نسخهٔ ویژهٔ اپ فاخته است و آدرس پستی لازم نیست. شمارهٔ موبایلی که اینجا وارد می‌کنید، همان شماره‌ای است که با آن وارد اپ می‌شوید.</p>';
	elseif ($sub) echo '<p class="avpr-note">سفارش شما دیجیتال است و آدرس پستی لازم نیست. فایل‌ها بعد از پرداخت در «فایل‌های من» و ایمیلتان می‌آیند و اشتراک اپ فاخته با همین شمارهٔ موبایل فعال می‌شود.</p>';
	else echo '<p class="avpr-note">سفارش شما فقط فایل است؛ آدرس پستی لازم نیست. لینک دانلود به ایمیلی که وارد می‌کنید فرستاده می‌شود.</p>';
});
add_filter('woocommerce_gateway_icon', function ($icon, $id) {
	if ($id === 'avpr_c2c') return '<span class="avpr-pm-ic">' . avpr_ui_icon('card') . '</span>';
	if ($id === 'avpr_sep') {
		$logo = trim((string) avpr_ui_sep_logo());
		return '<span class="avpr-pm-ic">' . ($logo ? '<img class="avpr-sep-logo" src="' . esc_url($logo) . '" alt="درگاه پرداخت سپ">' : avpr_ui_icon('shield')) . '</span>';
	}
	return $icon;
}, 10, 2);
add_action('woocommerce_review_order_after_submit', function () {
	$logo = trim((string) avpr_ui_sep_logo());
	echo '<p class="avpr-secure">' . ($logo ? '<img src="' . esc_url($logo) . '" alt="درگاه پرداخت سپ">' : avpr_ui_icon('lock')) . '<span>پرداخت در صفحهٔ امن بانک سامان انجام می‌شود و اطلاعات کارت شما به فروشگاه نمی‌رسد.</span></p>';
});
/* Online payment first and pre-selected (only when the customer hasn't picked one yet). */
add_filter('woocommerce_available_payment_gateways', function ($g) {
	if (isset($g['avpr_sep'])) { $g = ['avpr_sep' => $g['avpr_sep']] + $g; }
	return $g;
}, 50);
add_action('woocommerce_checkout_init', function () {
	if (WC()->session && !WC()->session->get('avpr_pm_defaulted')) { WC()->session->set('chosen_payment_method', 'avpr_sep'); WC()->session->set('avpr_pm_defaulted', 1); }
});

/* ---------- SEP logo field inside the Saman gateway settings ---------- */
add_filter('woocommerce_settings_api_form_fields_avpr_sep', function ($f) {
	$f['logo'] = ['title' => 'لوگوی درگاه سپ (نشانی تصویر)', 'type' => 'text', 'default' => '', 'description' => 'تصویر لوگوی سپ را در «رسانه» بارگذاری کنید و نشانی آن را اینجا بگذارید؛ کنار گزینهٔ پرداخت و زیر دکمهٔ پرداخت نشان داده می‌شود.', 'custom_attributes' => ['dir' => 'ltr']];
	return $f;
});
