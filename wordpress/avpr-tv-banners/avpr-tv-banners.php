<?php
/**
 * Plugin Name: AVPR TV و بنرهای بالای سایت
 * Description: صفحه و نوار «AVPR TV» و بنرهای دستی زیر سربرگ avpr.ir. تنظیمات: نمایش ← بنرهای بالای سایت. برای هر جایگاه می‌توانید تصویر دسکتاپ و موبایل و پیوند بگذارید؛ اگر برای جایگاه AVPR TV تصویری نگذارید، نوار قرمز پیش‌فرض نمایش داده می‌شود.
 * Version: 1.0.0
 * Author: AVPR
 * Requires at least: 6.0
 */
if (!defined('ABSPATH')) exit;

final class AVPR_TV_Banners {
    const OPT = 'avpr_banners';
    static $slots = ['tv' => 'جایگاه AVPR TV', 'b1' => 'بنر دلخواه ۱', 'b2' => 'بنر دلخواه ۲'];

    static function init() {
        add_shortcode('avpr_tv', [__CLASS__, 'sc_tv']);
        add_action('wp_footer', [__CLASS__, 'render'], 5);
        add_action('admin_menu', function () { add_theme_page('بنرهای بالای سایت', 'بنرهای بالای سایت', 'manage_options', 'avpr-banners', [__CLASS__, 'page']); });
        add_action('admin_init', function () { register_setting('avpr_banners', self::OPT, ['sanitize_callback' => [__CLASS__, 'clean']]); });
        add_filter('plugin_action_links_' . plugin_basename(__FILE__), function ($l) { array_unshift($l, '<a href="' . esc_url(admin_url('themes.php?page=avpr-banners')) . '">تنظیمات</a>'); return $l; });
    }
    static function opts() {
        $d = ['tv' => ['on' => 1, 'img' => '', 'img_m' => '', 'url' => home_url('/avpr-tv/'), 'alt' => 'AVPR TV؛ تلویزیون اینترنتی AVPR', 'tab' => 0]];
        foreach (['b1', 'b2'] as $k) $d[$k] = ['on' => 0, 'img' => '', 'img_m' => '', 'url' => '', 'alt' => '', 'tab' => 0];
        $o = get_option(self::OPT, []);
        foreach ($d as $k => $v) $d[$k] = array_merge($v, is_array($o[$k] ?? null) ? $o[$k] : []);
        return $d;
    }
    static function clean($in) {
        $out = [];
        foreach (array_keys(self::$slots) as $k) {
            $v = is_array($in[$k] ?? null) ? $in[$k] : [];
            $out[$k] = ['on' => empty($v['on']) ? 0 : 1, 'img' => esc_url_raw($v['img'] ?? ''), 'img_m' => esc_url_raw($v['img_m'] ?? ''),
                        'url' => esc_url_raw($v['url'] ?? ''), 'alt' => sanitize_text_field($v['alt'] ?? ''), 'tab' => empty($v['tab']) ? 0 : 1];
        }
        return $out;
    }
    static function page() {
        wp_enqueue_media(); $o = self::opts(); ?>
<div class="wrap" dir="rtl"><h1>بنرهای بالای سایت</h1>
<p>این بنرها زیر نوار اپ فاخته و بالای اخبار در همهٔ صفحه‌ها نمایش داده می‌شوند، به همین ترتیب از بالا به پایین.</p>
<p><b>اندازهٔ پیشنهادی تصویر:</b> دسکتاپ <bdi dir="ltr">2640 × 240</bdi> پیکسل (یا <bdi dir="ltr">1320 × 120</bdi>)، موبایل <bdi dir="ltr">1080 × 360</bdi> پیکسل؛ JPG یا PNG یا WebP، کمتر از ۳۰۰ کیلوبایت. گوشه‌ها خودکار گرد می‌شوند؛ متن مهم را از لبه‌ها فاصله بدهید. اگر تصویر موبایل نگذارید، همان تصویر دسکتاپ کوچک می‌شود.</p>
<form method="post" action="options.php"><?php settings_fields('avpr_banners'); ?>
<?php foreach (self::$slots as $k => $label) { $v = $o[$k]; $n = self::OPT . '[' . $k . ']'; ?>
<div class="card" style="max-width:860px;padding:16px 20px;margin:16px 0"><h2 style="margin-top:0"><?php echo esc_html($label); ?></h2>
<?php if ($k === 'tv') echo '<p style="color:#666">اگر برای این جایگاه تصویری انتخاب نکنید، نوار قرمز پیش‌فرض AVPR TV نمایش داده می‌شود. با انتخاب تصویر، بنر شما جای آن را می‌گیرد.</p>'; ?>
<table class="form-table"><tr><th>نمایش</th><td><label><input type="checkbox" name="<?php echo $n; ?>[on]" value="1" <?php checked($v['on'], 1); ?>> این جایگاه نمایش داده شود</label></td></tr>
<?php foreach (['img' => 'تصویر دسکتاپ', 'img_m' => 'تصویر موبایل (اختیاری)'] as $f => $fl) { ?>
<tr><th><?php echo $fl; ?></th><td><input type="url" class="regular-text avpr-bn-in" dir="ltr" name="<?php echo $n . '[' . $f . ']'; ?>" value="<?php echo esc_attr($v[$f]); ?>"> <button type="button" class="button avpr-bn-pick">انتخاب از رسانه</button> <button type="button" class="button-link avpr-bn-clear">حذف</button>
<div class="avpr-bn-prev" style="margin-top:8px"><?php if ($v[$f]) echo '<img src="' . esc_url($v[$f]) . '" style="max-width:420px;max-height:110px;border-radius:8px">'; ?></div></td></tr>
<?php } ?>
<tr><th>پیوند</th><td><input type="url" class="regular-text" dir="ltr" name="<?php echo $n; ?>[url]" value="<?php echo esc_attr($v['url']); ?>"> <label><input type="checkbox" name="<?php echo $n; ?>[tab]" value="1" <?php checked($v['tab'], 1); ?>> در زبانهٔ تازه باز شود</label></td></tr>
<tr><th>متن جایگزین تصویر</th><td><input type="text" class="regular-text" name="<?php echo $n; ?>[alt]" value="<?php echo esc_attr($v['alt']); ?>"></td></tr></table></div>
<?php } submit_button('ذخیرهٔ بنرها'); ?></form></div>
<script>jQuery(function($){$('.avpr-bn-pick').on('click',function(){var row=$(this).closest('td'),f=wp.media({title:'انتخاب تصویر بنر',button:{text:'استفاده'},library:{type:'image'},multiple:false});f.on('select',function(){var a=f.state().get('selection').first().toJSON();row.find('.avpr-bn-in').val(a.url);row.find('.avpr-bn-prev').html('<img src="'+a.url+'" style="max-width:420px;max-height:110px;border-radius:8px">')});f.open()});$('.avpr-bn-clear').on('click',function(){var row=$(this).closest('td');row.find('.avpr-bn-in').val('');row.find('.avpr-bn-prev').empty()})});</script>
<?php }
    static function image_banner($v, $cls) {
        if (!$v['img']) return '';
        $img = '<picture>' . ($v['img_m'] ? '<source media="(max-width:768px)" srcset="' . esc_url($v['img_m']) . '">' : '') . '<img src="' . esc_url($v['img']) . '" alt="' . esc_attr($v['alt']) . '" loading="eager" decoding="async"></picture>';
        if ($v['url']) $img = '<a href="' . esc_url($v['url']) . '"' . ($v['tab'] ? ' target="_blank" rel="noopener"' : '') . '>' . $img . '</a>';
        return '<div class="avpr-bn ' . $cls . '"><div class="container">' . $img . '</div></div>';
    }
    static function render() {
        if (is_admin()) return;
        $o = self::opts(); $h = '';
        if ($o['tv']['on'] && !is_page('avpr-tv')) $h .= $o['tv']['img'] ? self::image_banner($o['tv'], 'bn-tv') : self::tv_default($o['tv']['url'] ?: home_url('/avpr-tv/'));
        foreach (['b1', 'b2'] as $k) if ($o[$k]['on']) $h .= self::image_banner($o[$k], 'bn-' . $k);
        if ($h === '') return; ?>
<template id="avpr-bn-tpl"><div class="avpr-bns"><?php echo $h; ?></div></template>
<style>.avpr-bn{padding:8px 0 4px}.avpr-bn .container>a,.avpr-bn .container>picture{display:block;border-radius:20px;overflow:hidden;box-shadow:0 10px 24px rgba(20,33,61,.12)}.avpr-bn img{display:block;width:100%;height:auto}
.tv-strip{padding:8px 0 4px}.tv-strip>.container{display:flex;align-items:center;justify-content:space-between;gap:14px;flex-wrap:wrap;background:linear-gradient(135deg,#D3122A 0%,#A3164A 55%,#5E0A26 100%);border-radius:20px;padding:12px 16px;box-shadow:0 10px 24px rgba(163,22,74,.25);position:relative;overflow:hidden}
.tv-strip>.container:after{content:"";position:absolute;inset-inline-end:-40px;top:-60px;width:220px;height:220px;border-radius:50%;background:radial-gradient(circle,rgba(255,255,255,.18),transparent 70%);pointer-events:none}
.tv-main{display:flex;align-items:center;gap:12px;color:#fff!important;text-decoration:none!important;position:relative;z-index:1}.tv-logo{width:44px;height:44px;border-radius:12px;background:#fff;color:#C8102E;display:grid;place-items:center;box-shadow:0 0 0 5px rgba(255,255,255,.15)}
.tv-main>span:last-child{display:flex;flex-direction:column;line-height:1.6}.tv-main b{font-size:16px;font-weight:900}.tv-main em{font-style:normal;font-weight:700;opacity:.9;font-size:14px}.tv-main small{font-size:12.5px;color:rgba(255,255,255,.8)}
.tv-go{position:relative;z-index:1;display:inline-flex;align-items:center;gap:8px;height:44px;padding:0 20px;border-radius:12px;background:#fff;color:#A3164A!important;font-weight:800;text-decoration:none!important;transition:transform .15s}.tv-go:hover{transform:translateY(-2px)}
.tv-go .dot{display:inline-block;flex:none;width:9px;height:9px;border-radius:50%;background:#D3122A;animation:tvp 1.6s infinite}@keyframes tvp{0%{box-shadow:0 0 0 0 rgba(211,18,42,.6)}70%{box-shadow:0 0 0 8px rgba(211,18,42,0)}100%{box-shadow:0 0 0 0 rgba(211,18,42,0)}}
@media(max-width:768px){.tv-strip>.container,.avpr-bn .container{margin:0 10px;width:auto}.tv-strip>.container{border-radius:16px}.avpr-bn .container>a,.avpr-bn .container>picture{border-radius:16px}.tv-go{width:100%;justify-content:center}}@media(prefers-reduced-motion:reduce){.tv-go .dot{animation:none}}</style>
<script>(function(){var t=document.getElementById('avpr-bn-tpl');if(!t)return;var n=t.content.firstElementChild.cloneNode(true);function put(){var a=document.querySelector('.fka-strip')||document.querySelector('header.header__comfort');if(a)a.insertAdjacentElement('afterend',n)}if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',put);else put();})();</script>
<?php }
    static function tv_default($url) {
        return '<div class="tv-strip"><div class="container"><a class="tv-main" href="' . esc_url($url) . '"><span class="tv-logo"><svg viewBox="0 0 24 24" width="26" height="26" fill="currentColor" aria-hidden="true"><path d="M8 5.5v13l11-6.5z"/></svg></span><span><b><bdi dir="ltr">AVPR TV</bdi> <em>تلویزیون اینترنتی AVPR</em></b><small>گفت‌وگو، مصاحبه و ویدیوهای آموزشی روابط عمومی هوانوردی</small></span></a><a class="tv-go" href="' . esc_url($url) . '"><span class="dot"></span>تماشا کنید</a></div></div>';
    }
    static function fa($s) { return strtr((string) $s, ['0'=>'۰','1'=>'۱','2'=>'۲','3'=>'۳','4'=>'۴','5'=>'۵','6'=>'۶','7'=>'۷','8'=>'۸','9'=>'۹']); }
    static function tv_cat() { $c = get_category_by_slug('avpr-tv'); return $c ? (int) $c->term_id : 0; }
    static function sc_tv() {
        $cat = self::tv_cat();
        $q = $cat ? new WP_Query(['post_type' => 'post', 'cat' => $cat, 'posts_per_page' => 24, 'ignore_sticky_posts' => true, 'no_found_rows' => true]) : null;
        $prog = [['گفت‌وگو', 'گفت‌وگوهای بلند با مدیران روابط عمومی، سخنگوها و چهره‌های صنعت هوانوردی'], ['مصاحبه', 'مصاحبه‌های کوتاه و خبری دربارهٔ رویدادها، تصمیم‌ها و کمپین‌های ایرلاین‌ها'], ['آموزش', 'ویدیوهای آموزشی آکادمی AVPR: ارتباطات بحران، رسانه، برند و تولید محتوا']];
        ob_start(); ?>
<div class="avtv" dir="rtl">
<section class="avtv-hero"><span class="live"><span class="dot"></span>AVPR TV</span><h1>تلویزیون اینترنتی AVPR</h1><p>گفت‌وگو، مصاحبه و آموزش برای روابط عمومی هوانوردی؛ از دل ایرلاین‌ها و فرودگاه‌ها.</p></section>
<div class="avtv-prog"><?php foreach ($prog as $k => $p) echo '<div><span class="n">' . self::fa($k + 1) . '</span><b>' . esc_html($p[0]) . '</b><p>' . esc_html($p[1]) . '</p></div>'; ?></div>
<h2>تازه‌ترین برنامه‌ها</h2>
<?php if ($q && $q->have_posts()) { echo '<div class="avtv-grid">'; while ($q->have_posts()) { $q->the_post();
    $img = has_post_thumbnail() ? get_the_post_thumbnail(null, 'post_image', ['loading' => 'lazy']) : '<span class="ph"></span>';
    echo '<a class="ep" href="' . esc_url(get_permalink()) . '"><span class="th">' . $img . '<span class="pl"><svg viewBox="0 0 24 24" width="22" height="22" fill="currentColor"><path d="M8 5.5v13l11-6.5z"/></svg></span></span><b>' . esc_html(get_the_title()) . '</b><small>' . esc_html(get_the_date()) . '</small></a>'; }
    wp_reset_postdata(); echo '</div>'; } else { echo '<div class="avtv-soon"><b>نخستین برنامه‌ها به‌زودی روی آنتن می‌رود.</b><p>گفت‌وگوها، مصاحبه‌ها و ویدیوهای آموزشی AVPR TV را همین‌جا ببینید.</p></div>'; } ?>
</div>
<style>.avtv{max-width:1080px;margin:0 auto;color:#1C1C1E}.avtv h2{font-size:22px;margin:36px 0 16px;display:flex;align-items:center;gap:10px}.avtv h2:before{content:"";width:6px;height:24px;border-radius:3px;background:#D3122A}
.avtv-hero{position:relative;overflow:hidden;background:linear-gradient(135deg,#D3122A 0%,#A3164A 55%,#4A0820 100%);border-radius:28px;padding:42px 36px;color:#fff;box-shadow:0 18px 40px rgba(163,22,74,.3)}.avtv-hero:after{content:"";position:absolute;inset-inline-end:-80px;top:-100px;width:360px;height:360px;border-radius:50%;background:radial-gradient(circle,rgba(255,255,255,.18),transparent 70%)}
.avtv-hero h1{color:#fff!important;font-size:34px;margin:14px 0 6px;font-weight:900}.avtv-hero p{margin:0;font-size:16px;line-height:2;color:rgba(255,255,255,.88)!important;max-width:620px;position:relative;z-index:1}.avtv-hero h1{position:relative;z-index:1}
.live{display:inline-flex!important;width:fit-content;position:relative;z-index:1;align-items:center;gap:8px;background:#fff;color:#A3164A;border-radius:999px;padding:4px 14px;font-weight:900;direction:ltr}.live .dot{display:inline-block;flex:none;width:9px;height:9px;border-radius:50%;background:#D3122A;animation:tvp 1.6s infinite}
.avtv-prog{display:grid;grid-template-columns:repeat(3,1fr);gap:14px;margin-top:18px}.avtv-prog>div{background:#fff;border-radius:20px;padding:18px;box-shadow:0 8px 22px rgba(15,26,79,.07)}.avtv-prog .n{width:36px;height:36px;border-radius:11px;background:#FCE8EC;color:#C8102E;display:grid;place-items:center;font-weight:900;margin-bottom:8px}.avtv-prog b{font-size:16px;font-weight:900}.avtv-prog p{margin:4px 0 0;font-size:13.5px;color:#6E6E73;line-height:1.9}
.avtv-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:16px}.avtv .ep{display:block;background:#fff;border-radius:20px;overflow:hidden;color:#1C1C1E!important;text-decoration:none!important;box-shadow:0 8px 22px rgba(15,26,79,.07);transition:transform .15s}.avtv .ep:hover{transform:translateY(-3px)}
.avtv .th{position:relative;display:block;aspect-ratio:16/9;background:#2A0A14}.avtv .th img{width:100%;height:100%;object-fit:cover;display:block}.avtv .pl{position:absolute;inset:0;margin:auto;width:54px;height:54px;border-radius:50%;background:rgba(211,18,42,.92);color:#fff;display:grid;place-items:center;box-shadow:0 8px 20px rgba(0,0,0,.3)}
.avtv .ep b{display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;min-height:3.6em;padding:12px 14px 2px;font-weight:900;line-height:1.8}.avtv .ep small{display:block;padding:0 14px 14px;color:#8E8E93}
.avtv-soon{background:#fff;border-radius:22px;padding:34px;text-align:center;box-shadow:0 8px 22px rgba(15,26,79,.07)}.avtv-soon b{font-size:18px}.avtv-soon p{color:#6E6E73;margin:6px 0 0}
@keyframes tvp{70%{box-shadow:0 0 0 8px rgba(211,18,42,0)}100%{box-shadow:0 0 0 0 rgba(211,18,42,0)}}
@media(max-width:900px){.avtv-grid{grid-template-columns:1fr 1fr}}@media(max-width:600px){.avtv-prog,.avtv-grid{grid-template-columns:1fr}.avtv-hero{padding:28px 20px;border-radius:22px}.avtv-hero h1{font-size:26px}}</style>
<?php return ob_get_clean();
    }
}
AVPR_TV_Banners::init();
