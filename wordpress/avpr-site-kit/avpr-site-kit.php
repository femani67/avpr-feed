<?php
/**
 * Plugin Name: AVPR Site Kit
 * Description: سفارشی‌سازی‌های avpr.ir که نباید با به‌روزرسانی پوسته پاک شوند: آیکون و شمارندهٔ سبد خرید فروشگاه، تیتر کوتاه اسلایدر، بخش «گفت‌وگو و یادداشت» صفحهٔ اول، پنهان‌سازی کادر نویسنده، فونت فرهنگ برای کل سایت، لینکدین و دکمه‌های ارتباط با ادمین، صفحهٔ تبلیغ در فاخته، صفحهٔ دانلود اپ فاخته و نوار معرفی آن زیر سربرگ. هر بخش فقط وقتی فعال می‌شود که پوسته خودش آن را نداشته باشد (بعد از به‌روزرسانی پوسته).
 * Version: 1.13.2
 * Author: AVPR
 * Requires at least: 6.0
 */
if (!defined('ABSPATH')) exit;

final class AVPR_Site_Kit {
    const CART_URL = 'https://avpr.ir/shop/cart/';
    const IV_CAT = 294;
    private static $slider_post = 0;

    static function init() {
        add_action('wp_head', [__CLASS__, 'verification'], 1);
        add_action('wp_head', [__CLASS__, 'css'], 99);
        add_action('wp_head', [__CLASS__, 'fonts'], 100);
        add_action('wp_footer', [__CLASS__, 'cart'], 20);
        add_action('wp_footer', [__CLASS__, 'interviews'], 21);
        add_action('begin_fetch_post_thumbnail_html', [__CLASS__, 'thumb_begin'], 10, 3);
        add_filter('the_title', [__CLASS__, 'slider_title'], 20, 2);
        add_action('wp_footer', [__CLASS__, 'social'], 22);
        add_action('wp_footer', [__CLASS__, 'all_news_link'], 23);
        add_action('wp_head', [__CLASS__, 'ads_css'], 101);
        add_action('after_setup_theme', function () { register_nav_menus(['avpr_useful' => 'فوتر: پیوندهای مفید (AVPR)']); }, 20);
        add_action('wp_footer', [__CLASS__, 'footer_layout'], 5);
        add_action('admin_init', [__CLASS__, 'settings']);
        add_action('admin_menu', [__CLASS__, 'apk_menu']);
        add_shortcode('avpr_admin_contact', [__CLASS__, 'sc_admin']);
        add_shortcode('avpr_faakhte_app', [__CLASS__, 'sc_app']);
        add_action('wp_footer', [__CLASS__, 'app_strip'], 4);
        add_action('wp_footer', [__CLASS__, 'side_ad'], 6);
        add_action('init', [__CLASS__, 'short_redirect'], 1);
        add_action('save_post_post', [__CLASS__, 'og_write'], 99);
        add_action('transition_post_status', function ($n, $o, $p) { if ($p->post_type === 'post' && $n !== 'publish') @unlink(self::og_dir() . $p->ID . '.html'); }, 10, 3);
        add_action('admin_init', [__CLASS__, 'og_setup']);
        add_shortcode('avpr_video', [__CLASS__, 'sc_video']);
        add_shortcode('avpr_gallery', [__CLASS__, 'sc_gallery']);
        add_shortcode('avpr_tv', [__CLASS__, 'sc_tv']);
        add_action('save_post_post', [__CLASS__, 'gal_sideload'], 20);
        add_action('wp_footer', [__CLASS__, 'tv_strip'], 5);
        add_action('wp_head', [__CLASS__, 'media_css'], 103);
        add_action('wp_footer', [__CLASS__, 'share_bar'], 7);
        add_action('wp_head', [__CLASS__, 'read_css'], 102);
        add_filter('pre_get_shortlink', function ($r, $id) { $id = $id ?: get_queried_object_id(); return $id ? home_url('/n/' . $id) : $r; }, 10, 2);
    }

    /* ---------- 5) Contact links (Settings → General → «راه‌های ارتباطی AVPR») ---------- */
    static $defaults = [
        'avpr_linkedin'       => ['لینکدین AVPR', 'https://www.linkedin.com/company/aviation-public-relations'],
        'avpr_admin_bale'     => ['بلهٔ ادمین', 'https://ble.ir/ma_fakharmanesh'],
        'avpr_admin_telegram' => ['تلگرام ادمین', 'https://t.me/ma_fakharmanesh'],
        'avpr_faakhte_bazaar' => ['فاخته در کافه‌بازار', 'https://cafebazaar.ir/app/ir.faakhte.calendar'],
        'avpr_faakhte_apk'    => ['فایل APK فاخته (خالی بگذارید تا جدیدترین فایل پوشهٔ faakhte خودکار انتخاب شود)', ''],
    ];
    static function link($k) {
        $v = trim((string) get_option($k, ''));
        return $v !== '' ? $v : self::$defaults[$k][1];
    }
    static function settings() {
        add_settings_section('avpr_contacts', 'راه‌های ارتباطی AVPR', function () {
            echo '<p>تلگرام، اینستاگرام و بلهٔ کانال از «تنظیمات پوسته ← شبکه‌های اجتماعی» می‌آیند. این‌ها لینکدین و دکمه‌های «پیام به ادمین» (فوتر، تماس با ما، صفحهٔ تبلیغ در فاخته) هستند. نشانی کامل بنویسید.</p>';
        }, 'general');
        foreach (self::$defaults as $k => $d) {
            register_setting('general', $k, ['type' => 'string', 'sanitize_callback' => 'esc_url_raw']);
            add_settings_field($k, $d[0], function () use ($k, $d) {
                printf('<input type="url" class="regular-text ltr" dir="ltr" name="%s" value="%s" placeholder="%s">', esc_attr($k), esc_attr(get_option($k, '')), esc_attr($d[1]));
            }, 'general', 'avpr_contacts');
        }
    }
    static function sc_admin() {
        return '<div class="avpr-admin-btns"><a class="avpr-btn bale" href="' . esc_url(self::link('avpr_admin_bale')) . '" target="_blank" rel="noopener"><i class="efa efa-bale"></i>پیام در بله</a>'
             . '<a class="avpr-btn tg" href="' . esc_url(self::link('avpr_admin_telegram')) . '" target="_blank" rel="noopener"><i class="bi bi-telegram"></i>پیام در تلگرام</a></div>';
    }
    static function social() {
        if (is_admin()) return;
        $li = esc_url(self::link('avpr_linkedin'));
        $admin = self::sc_admin();
        ?>
<script id="avpr-kit-social">(function(){
var LI='<?php echo $li; ?>';
function icon(a){var i=a.querySelector('i');if(i)i.className='bi bi-linkedin';}
function run(){
  var hs=document.querySelector('.header__comfort--social ul.social');
  if(hs&&!hs.querySelector('.avpr-li')){var src=hs.querySelector('li');if(src){var li=src.cloneNode(true);li.classList.add('avpr-li');var a=li.querySelector('a');a.href=LI;a.className='';a.target='_blank';a.rel='noopener';a.setAttribute('aria-label','لینکدین');icon(a);hs.appendChild(li);}}
  document.querySelectorAll('footer .social .body').forEach(function(b){
    if(b.querySelector('.linkedin'))return;var src=b.querySelector('a');if(!src)return;
    var a=src.cloneNode(true);a.className='linkedin';a.href=LI;a.target='_blank';a.rel='noopener';a.setAttribute('aria-label','لینکدین');icon(a);b.appendChild(a);
    if(!b.parentNode.querySelector('.avpr-foot-admin')){var d=document.createElement('div');d.className='avpr-foot-admin';d.innerHTML='<span>ارتباط با ادمین</span>'+<?php echo wp_json_encode($admin); ?>;b.parentNode.appendChild(d);}
  });
  document.querySelectorAll('footer .enamad img').forEach(function(im){
    function fb(){if(im.naturalWidth)return;var a=im.closest('a');if(!a||a.classList.contains('avpr-enamad-fb'))return;a.classList.add('avpr-enamad-fb');im.style.display='none';var t=document.createElement('span');t.innerHTML='<i class="bi bi-patch-check-fill"></i>نماد اعتماد الکترونیکی';a.appendChild(t);}
    if(im.complete)fb();else{im.addEventListener('error',fb);im.addEventListener('load',fb);}
    setTimeout(fb,6000);
  });
  document.querySelectorAll('ul.social a, footer .social .body a').forEach(function(a){if(/^https?:/.test(a.getAttribute('href')||'')){a.target='_blank';a.rel='noopener';}});
}
if(document.readyState!=='loading')run();else document.addEventListener('DOMContentLoaded',run);
})();</script>
        <?php
    }

    /** ?avpr_kit_force=1 (admins only) simulates an unpatched theme, for testing. */
    private static function forced() {
        return isset($_GET['avpr_kit_force']) && current_user_can('manage_options');
    }

    /** true if the theme file still contains our edit ($needle). */
    private static function theme_has($file, $needle) {
        static $cache = [];
        if (self::forced()) return false;
        $k = $file . '|' . $needle;
        if (!isset($cache[$k])) {
            $p = get_template_directory() . '/' . $file;
            $cache[$k] = is_readable($p) && strpos((string) file_get_contents($p), $needle) !== false;
        }
        return $cache[$k];
    }

    static function css() {
        echo "<style id=\"avpr-kit-css\">.author_box{display:none!important}"
           . ".avpr-cart{position:relative}.avpr-cart-count{position:absolute;top:-6px;left:-6px;min-width:19px;height:19px;padding:0 5px;border-radius:10px;background:#e31e24;color:#fff;font-size:11px;font-weight:700;line-height:19px;text-align:center;box-shadow:0 0 0 2px #fff;display:none}.avpr-cart-count.on{display:block}"
           . ".avpr-admin-btns{display:flex;flex-wrap:wrap;gap:10px;margin:6px 0 18px}.avpr-btn{display:inline-flex;align-items:center;gap:8px;padding:11px 20px;border-radius:12px;color:#fff!important;text-decoration:none!important;font-weight:700!important;font-size:15px;line-height:1.4;transition:background-color .2s}.avpr-btn:hover,.avpr-btn:focus-visible{transform:none;box-shadow:none}.avpr-btn i{font-size:18px}.avpr-btn.bale{background:#1fb68c}.avpr-btn.bale:hover{background:#15936f}.avpr-btn.tg{background:#229ed9}.avpr-btn.tg:hover{background:#1a7fb0}.avpr-btn[style]:hover{filter:brightness(.88)}"
           . ".avpr-enamad-fb{display:inline-flex;align-items:center;gap:7px;border:1px solid rgba(255,255,255,.35);border-radius:10px;padding:7px 13px;color:#fff!important;font-size:13.5px;text-decoration:none!important;transition:background-color .2s}.avpr-enamad-fb:hover{background:rgba(255,255,255,.1)}.avpr-enamad-fb i{color:#4cc38a;font-size:16px}.avpr-foot-admin{margin-top:22px}.avpr-foot-admin>span{display:block;margin-bottom:8px;opacity:.85;font-size:14px}.avpr-foot-admin .avpr-admin-btns{margin:0}.avpr-foot-admin .avpr-btn{padding:8px 14px;font-size:13.5px;border-radius:10px}"
           . "</style>\n";
    }



    /* ---------- 9) Faakhte app: download page [avpr_faakhte_app] (page slug faakhte-app) + strip under the header ---------- */
    static function apk() {
        $o = trim((string) get_option('avpr_faakhte_apk', ''));
        if ($o !== '') return ['url' => $o, 'ver' => preg_match('/(\d+\.\d+(\.\d+)?)/', $o, $m) ? $m[1] : '', 'size' => ''];
        $best = ''; $ver = '0';
        foreach ((array) glob(ABSPATH . 'faakhte/Faakhte-*.apk') as $f) {
            if (preg_match('/Faakhte-([\d.]+)\.apk$/', $f, $m) && version_compare($m[1], $ver, '>')) { $ver = $m[1]; $best = $f; }
        }
        if (!$best) return ['url' => home_url('/faakhte/'), 'ver' => '', 'size' => ''];
        return ['url' => home_url('/faakhte/' . basename($best)), 'ver' => $ver, 'size' => round(filesize($best) / 1048576, 1)];
    }
    static function fa($s) { return strtr((string) $s, ['0'=>'۰','1'=>'۱','2'=>'۲','3'=>'۳','4'=>'۴','5'=>'۵','6'=>'۶','7'=>'۷','8'=>'۸','9'=>'۹','.'=>'٫']); }
    static function ico($k) {
        $p = [
            'bazaar' => '<path d="M5 8h14l-1.3 11.2a2 2 0 0 1-2 1.8H8.3a2 2 0 0 1-2-1.8z"/><path d="M9 8V6.5a3 3 0 0 1 6 0V8"/><path d="M9.5 13a2.5 2.5 0 0 0 5 0"/>',
            'myket'  => '<rect x="4" y="4" width="16" height="16" rx="5"/><path d="M8.5 15.5V9l3.5 4 3.5-4v6.5"/>',
            'apk'    => '<rect x="6.5" y="2.5" width="11" height="19" rx="2.5"/><path d="M12 7v7m0 0-3-3m3 3 3-3M10.5 18.5h3"/>',
            'web'    => '<circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3c2.5 2.6 3.8 5.6 3.8 9s-1.3 6.4-3.8 9c-2.5-2.6-3.8-5.6-3.8-9S9.5 5.6 12 3z"/>',
            'cal'    => '<rect x="3.5" y="5" width="17" height="15.5" rx="3"/><path d="M3.5 10h17M8 3v4M16 3v4"/>',
            'moon'   => '<path d="M20 14.5A8 8 0 1 1 9.5 4a6.5 6.5 0 0 0 10.5 10.5z"/>',
            'shift'  => '<path d="M4 7h11l-3-3M20 17H9l3 3"/>',
            'qibla'  => '<circle cx="12" cy="12" r="9"/><path d="m12 6 2.5 7.5L12 12l-2.5 1.5z"/>',
            'air'    => '<path d="M3 8h11a3 3 0 1 0-3-3M3 12h15a3 3 0 1 1-3 3M3 16h7"/>',
            'plane'  => '<path d="M10.5 3.5 13 10l6.5 2.5c1 .4 1 1.6 0 2L13 15l-2.5 5.5h-2L9.5 15 5 14l-1.5 2h-1.5l1-3.5-1-3.5h1.5L5 11l4.5-.9-1-6.6z"/>',
            'bell'   => '<path d="M6 16V11a6 6 0 0 1 12 0v5l1.5 2h-15z"/><path d="M10 20a2 2 0 0 0 4 0"/>',
            'clock'  => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
            'radar'  => '<path d="M19.1 4.9A10 10 0 1 0 21 12"/><path d="M16.2 7.8A6 6 0 1 0 18 12"/><circle cx="12" cy="12" r="2"/><path d="m13.4 10.6 5.7-5.7"/>',
            'wrench' => '<path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.8-3.8a6 6 0 0 1-7.9 7.9l-6.9 6.9a2.1 2.1 0 0 1-3-3l6.9-6.9a6 6 0 0 1 7.9-7.9z"/>',
            'cloud'  => '<path d="M12 2v2M4.9 4.9l1.4 1.4M20 12h2M19.1 4.9l-1.4 1.4"/><path d="M15.9 13A4 4 0 0 0 8.5 9.6"/><path d="M13 22H7a5 5 0 1 1 4.9-6H13a3 3 0 0 1 0 6z"/>',
        ];
        return '<svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . ($p[$k] ?? '') . '</svg>';
    }
    /* sidebar ad: rotating Faakhte promos, sticky, on the home page and posts */
    static function side_ad() {
        if (is_admin() || !(is_front_page() || is_single())) return;
        $img = plugins_url('img/', __FILE__); ?>
<template id="avpr-fk-side"><div class="fk-side"><a class="fk-side-shot" href="<?php echo esc_url(home_url('/faakhte-app/')); ?>" aria-label="اپ تقویم هوانوردی فاخته"><?php $k = 0; foreach (['promo-today.jpg' => 'تقویم هوانوردی', 'promo-fl.jpg' => 'اطلاعات پرواز زنده', 'promo-lb.jpg' => 'لاگ‌بوک خلبان', 'promo-hub.jpg' => 'ابزار هر واحد'] as $f => $c) { echo '<img src="' . esc_url($img . $f) . '" alt="اپ فاخته: ' . esc_attr($c) . '" loading="lazy" width="720" height="900"' . ($k++ ? '' : ' class="on"') . '>'; } ?></a>
<div class="fk-side-tx"><b>اپ تقویم هوانوردی فاخته</b><span>پرواز زنده، لاگ‌بوک خلبان و مهندسی، تقویم و اوقات شرعی</span></div>
<div class="fk-side-btns"><a class="p" href="<?php echo esc_url(home_url('/faakhte-app/')); ?>">دانلود اپ</a><a class="g" href="https://avpr.ir/shop/product/faakhte-app-premium/">نسخهٔ ویژه</a></div></div></template>
<style>.fk-side{position:sticky;top:90px;margin:16px 0;background:radial-gradient(120% 90% at 80% 0%,#2B4BD6 0%,#0F1A4F 70%);border-radius:22px;padding:12px;color:#fff;box-shadow:0 14px 30px rgba(15,26,79,.22);direction:rtl}
.fk-side-shot{display:grid;border-radius:16px;overflow:hidden}.fk-side-shot img{grid-area:1/1;width:100%;height:auto;display:block;opacity:0;transition:opacity .8s}.fk-side-shot img.on{opacity:1}
.fk-side-tx{padding:12px 6px 10px;line-height:1.8}.fk-side-tx b{display:block;font-size:15.5px}.fk-side-tx span{font-size:13px;color:#C9D2F0}
.fk-side-btns{display:flex;gap:8px;padding:0 4px 4px}.fk-side-btns a{flex:1;display:inline-flex;justify-content:center;align-items:center;height:42px;border-radius:12px;font-weight:700;font-size:14px;text-decoration:none!important;transition:filter .15s}
.fk-side-btns .p{background:linear-gradient(135deg,#1A37B8,#2FAFB8);color:#fff!important}.fk-side-btns .g{background:rgba(255,255,255,.12);border:1px solid rgba(255,255,255,.25);color:#fff!important}.fk-side-btns a:hover{filter:brightness(1.1)}
@media(prefers-reduced-motion:reduce){.fk-side-shot img{transition:none}}</style>
<?php if (is_front_page()) { $fq = new WP_Query(['post_type' => 'post', 'posts_per_page' => 40, 'ignore_sticky_posts' => true, 'no_found_rows' => true]);
echo '<template id="avpr-more-tpl"><div class="widget avpr-more"><header class="widget__header"><h3>بیشتر بخوانید</h3></header><ul>';
while ($fq->have_posts()) { $fq->the_post(); echo '<li><a href="' . esc_url(get_permalink()) . '">' . esc_html(get_the_title()) . '</a></li>'; } wp_reset_postdata();
echo '</ul></div></template>'; } ?>
<style>.r-sidebar .fk-side{padding:10px;border-radius:18px}.r-sidebar .fk-side-tx b{font-size:14px}.r-sidebar .fk-side-tx span{font-size:12px}.r-sidebar .fk-side-btns{flex-direction:column;gap:6px}.r-sidebar .fk-side-btns a{height:38px;font-size:13px}</style>
<script>(function(){var t=document.getElementById('avpr-fk-side'),sb=document.querySelector('aside.l-sidebar');if(!t||!sb)return;var home=<?php echo is_front_page() ? 'true' : 'false'; ?>,rs=document.querySelector('aside.r-sidebar');
var n=t.content.firstElementChild.cloneNode(true);(home&&rs?rs:sb).appendChild(n);
var im=n.querySelectorAll('.fk-side-shot img'),c=0;if(!matchMedia('(prefers-reduced-motion: reduce)').matches)setInterval(function(){im[c].classList.remove('on');c=(c+1)%im.length;im[c].classList.add('on')},4000);
if(!home)return;
/* balance the home page columns: sidebars end where the news column ends */
var row=sb.closest('.row');if(!row)return;var cols=[].slice.call(row.children),main=cols.filter(function(c){return !c.querySelector('aside')&&c.querySelector('section')})[0];if(!main)return;
var asides=[sb,rs].filter(Boolean),mt=document.getElementById('avpr-more-tpl');
function bottom(box){var k=[].slice.call(box.children).filter(function(e){return e.offsetParent!==null}),b=box.getBoundingClientRect().top;if(!k.length)return 0;var l=k[k.length-1],r=l.getBoundingClientRect();return r.bottom+parseFloat(getComputedStyle(l).marginBottom)-b}
function lists(a){return [].slice.call(a.querySelectorAll('.widget ul')).filter(function(u){return !u.querySelector('img')&&u.children.length})}
function reset(a){a.querySelectorAll('.avpr-more').forEach(function(x){x.remove()});a.querySelectorAll('li.avpr-cut').forEach(function(x){x.classList.remove('avpr-cut')});a.querySelectorAll('li[data-pad]').forEach(function(x){x.style.paddingTop=x.style.paddingBottom='';x.removeAttribute('data-pad')})}
function run(){asides.forEach(reset);if(innerWidth<992)return;var T=bottom(main);if(T<300)return;
asides.forEach(function(a){var H=bottom(a);
 if(H>T){var ls=lists(a).reverse(),i=0;while(H>T&&i<ls.length){var li=[].slice.call(ls[i].children).filter(function(x){return !x.classList.contains('avpr-cut')});if(li.length<=3){i++;continue}li[li.length-1].classList.add('avpr-cut');H=bottom(a)}}
 else if(T-H>60&&mt){var w=mt.content.firstElementChild.cloneNode(true),ul=w.querySelector('ul'),seen={};a.querySelectorAll('a[href]').forEach(function(x){seen[x.href]=1});var items=[].slice.call(ul.children);ul.innerHTML='';var ad=a.querySelector('.fk-side');a.insertBefore(w,ad||null);
  if(bottom(a)>T){w.remove()}else{for(var j=0;j<items.length;j++){var x=items[j];if(seen[x.querySelector('a').href])continue;ul.appendChild(x);if(bottom(a)>T){x.remove();break}}if(!ul.children.length)w.remove()}H=bottom(a)}
 var g=T-H,ls2=lists(a),L=ls2[ls2.length-1];if(g>2&&L){var vis=[].slice.call(L.children).filter(function(x){return !x.classList.contains('avpr-cut')}),p=Math.min(14,g/vis.length/2);vis.forEach(function(x){var cs=getComputedStyle(x);x.style.paddingTop=(parseFloat(cs.paddingTop)+p)+'px';x.style.paddingBottom=(parseFloat(cs.paddingBottom)+p)+'px';x.setAttribute('data-pad','1')})}
});}
var tm;function later(){clearTimeout(tm);tm=setTimeout(run,150)}
if(document.readyState==='complete')later();else addEventListener('load',later);addEventListener('resize',later);
row.addEventListener('load',function(e){if(e.target.tagName==='IMG')later()},true);if(document.fonts)document.fonts.ready.then(later);
})();</script>
<style>li.avpr-cut{display:none!important}</style>
<?php }
    /* ---------- 10) Short links (avpr.ir/n/123), share bar under each post, readable text, comments ---------- */
    static function short_redirect() {
        $u = (string) parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH);
        if (!preg_match('#^/n/(\d+)/?$#', $u, $m)) return;
        $id = (int) $m[1]; $l = get_permalink($id);
        if (!$l || get_post_status($id) !== 'publish') return;
        if (preg_match('/TelegramBot|WhatsApp|facebookexternalhit|Twitterbot|Slackbot|LinkedInBot|Discordbot|vkShare|bale|Pinterest|Embedly|SkypeUriPreview|preview/i', $_SERVER['HTTP_USER_AGENT'] ?? '')) {
            $d = self::share_data($id);
            header('Content-Type: text/html; charset=utf-8');
            echo '<!doctype html><html lang="fa" dir="rtl"><head><meta charset="utf-8"><title>' . esc_html($d['t']) . '</title><link rel="canonical" href="' . esc_url($l) . '">'
               . '<meta property="og:type" content="article"><meta property="og:site_name" content="AVPR"><meta property="og:url" content="' . esc_url($d['u']) . '"><meta property="og:title" content="' . esc_attr($d['t']) . '"><meta property="og:description" content="' . esc_attr($d['e']) . '">'
               . ($d['i'] ? '<meta property="og:image" content="' . esc_url($d['i']) . '"><meta name="twitter:card" content="summary_large_image"><meta name="twitter:image" content="' . esc_url($d['i']) . '">' : '')
               . '<meta name="description" content="' . esc_attr($d['e']) . '"></head><body><a href="' . esc_url($l) . '">' . esc_html($d['t']) . '</a></body></html>';
            exit;
        }
        wp_redirect($l, 301); exit;
    }
    /* Fast link previews: a tiny static page per post in /og/, served by .htaccess to preview bots on /n/ID
       (no PHP, so Telegram's short fetch timeout is met). */
    static function og_dir() { return trailingslashit(ABSPATH) . 'og/'; }
    static function og_write($id) {
        if (wp_is_post_revision($id) || get_post_status($id) !== 'publish' || get_post_type($id) !== 'post') return;
        $d = self::share_data($id, 'medium_large'); $l = get_permalink($id);
        if (!is_dir(self::og_dir())) wp_mkdir_p(self::og_dir());
        $h = '<!doctype html><html lang="fa" dir="rtl"><head><meta charset="utf-8"><title>' . esc_html($d['t']) . '</title>'
           . '<meta property="og:type" content="article"><meta property="og:site_name" content="AVPR | مرجع روابط‌عمومی هوانوردی"><meta property="og:locale" content="fa_IR">'
           . '<meta property="og:url" content="' . esc_url($d['u']) . '"><meta property="og:title" content="' . esc_attr($d['t']) . '"><meta property="og:description" content="' . esc_attr($d['e']) . '"><meta name="description" content="' . esc_attr($d['e']) . '">'
           . ($d['i'] ? '<meta property="og:image" content="' . esc_url($d['i']) . '"><meta name="twitter:card" content="summary_large_image"><meta name="twitter:image" content="' . esc_url($d['i']) . '">' : '')
           . '<link rel="canonical" href="' . esc_url($l) . '"><script>location.replace(' . wp_json_encode($l) . ')</script></head><body><a href="' . esc_url($l) . '">' . esc_html($d['t']) . '</a></body></html>';
        @file_put_contents(self::og_dir() . $id . '.html', $h);
    }
    static function og_setup() {
        if (get_option('avpr_og_v') === '2' || !current_user_can('manage_options')) return;
        wp_mkdir_p(self::og_dir());
        @file_put_contents(self::og_dir() . 'index.html', '');
        foreach (get_posts(['post_type' => 'post', 'post_status' => 'publish', 'numberposts' => -1, 'fields' => 'ids']) as $id) self::og_write($id);
        $f = trailingslashit(ABSPATH) . '.htaccess';
        $ht = is_file($f) ? (string) file_get_contents($f) : '';
        if ($ht !== '' && !is_file($f . '.avpr-bak')) @copy($f, $f . '.avpr-bak');
        $ht = preg_replace('/# BEGIN AVPR-OG.*?# END AVPR-OG\s*/s', '', $ht);
        $b = "# BEGIN AVPR-OG\n<IfModule mod_rewrite.c>\nRewriteEngine On\n"
           . "RewriteCond %{HTTP_USER_AGENT} (TelegramBot|WhatsApp|facebookexternalhit|Facebot|Twitterbot|LinkedInBot|Discordbot|Slackbot|bale|SkypeUriPreview|vkShare|Pinterest) [NC,OR]\n"
           . "RewriteCond %{QUERY_STRING} (^|&)ogtest=1\n"
           . "RewriteCond %{DOCUMENT_ROOT}/og/$1.html -f\n"
           . "RewriteRule ^n/([0-9]+)/?$ og/$1.html [L,T=text/html]\n</IfModule>\n# END AVPR-OG\n\n";
        if (@file_put_contents($f, $b . $ht) !== false) update_option('avpr_og_v', '2', false);
    }
    static function share_data($id, $size = 'large') {
        $e = '';
        if (function_exists('YoastSEO')) { $m = YoastSEO()->meta->for_post($id); if ($m) $e = (string) $m->description; }
        if ($e === '') $e = get_the_excerpt($id);
        $e = trim(preg_replace('/\s+/u', ' ', wp_strip_all_tags($e)));
        if (mb_strlen($e) > 190) $e = rtrim(mb_substr($e, 0, 185)) . '…';
        $i = get_the_post_thumbnail_url($id, $size) ?: '';
        return ['u' => home_url('/n/' . $id), 't' => wp_strip_all_tags(get_the_title($id)), 'e' => $e, 'i' => $i];
    }
    static function share_bar() {
        if (!is_singular('post')) return;
        $id = get_queried_object_id(); $d = self::share_data($id); $short = $d['u']; $title = $d['t']; $msg = $title . "\n\n" . ($d['e'] !== '' ? $d['e'] . "\n\n" : ''); ?>
<template id="avpr-share-tpl"><div class="avpr-share" data-u="<?php echo esc_attr($short); ?>" data-t="<?php echo esc_attr($title); ?>" data-e="<?php echo esc_attr($d['e']); ?>" data-i="<?php echo esc_attr($d['i']); ?>">
<div class="hd"><b>این خبر را به اشتراک بگذارید</b><span class="lk" dir="ltr"><?php echo esc_html(preg_replace('#^https?://#', '', $short)); ?></span></div>
<div class="bt">
<a class="s tg" target="_blank" rel="noopener" href="https://t.me/share/url?url=<?php echo rawurlencode($short); ?>&text=<?php echo rawurlencode(rtrim($msg)); ?>"><i class="bi bi-telegram"></i><span>تلگرام</span></a>
<button type="button" class="s bl" data-app="بله" data-open="https://web.bale.ai/"><i class="efa efa-bale"></i><span>بله</span></button>
<button type="button" class="s ig" data-app="اینستاگرام" data-open="https://www.instagram.com/"><i class="bi bi-instagram"></i><span>اینستاگرام</span></button>
<a class="s wa" target="_blank" rel="noopener" href="https://wa.me/?text=<?php echo rawurlencode($msg . $short); ?>"><i class="bi bi-whatsapp"></i><span>واتساپ</span></a>
<button type="button" class="s cp"><i class="bi bi-link-45deg"></i><span>کپی پیوند</span></button>
</div><div class="toast" role="status" aria-live="polite"></div></div></template>
<script>(function(){var t=document.getElementById('avpr-share-tpl'),d=document.querySelector('.posts_desc');if(!t||!d)return;var n=t.content.firstElementChild.cloneNode(true);d.parentNode.insertBefore(n,d.nextSibling);var u=n.dataset.u,ti=n.dataset.t,ex=n.dataset.e,img=n.dataset.i,to=n.querySelector('.toast'),tm,mob=/Mobi|Android|iPhone|iPad/i.test(navigator.userAgent);
var full=ti+'\n\n'+(ex?ex+'\n\n':'')+u,file=null;
if(img&&mob&&window.File)fetch(img).then(function(r){return r.blob()}).then(function(b){var f=new File([b],'avpr-'+u.split('/').pop()+'.jpg',{type:b.type||'image/jpeg'});if(navigator.canShare&&navigator.canShare({files:[f]}))file=f}).catch(function(){});
function say(x){to.textContent=x;to.classList.add('on');clearTimeout(tm);tm=setTimeout(function(){to.classList.remove('on')},2600)}
function copy(msg){var ok=function(){say(msg||'تیتر، خلاصه و پیوند کوتاه کپی شد')};if(navigator.clipboard&&window.isSecureContext){return navigator.clipboard.writeText(full).then(ok,fb)}fb();function fb(){var a=document.createElement('textarea');a.value=full;a.style.position='fixed';a.style.opacity='0';document.body.appendChild(a);a.select();try{document.execCommand('copy');ok()}catch(e){say(u)}a.remove()}}
function share(){var o={title:ti,text:full};if(file)o.files=[file];return navigator.share(o).catch(function(e){if(file&&e&&e.name!=='AbortError'){return navigator.share({title:ti,text:full}).catch(function(){})}})}
n.querySelector('.cp').onclick=function(){copy()};
n.querySelectorAll('[data-app]').forEach(function(b){b.onclick=function(){if(navigator.share&&mob){share()}else{copy('متن خبر کپی شد؛ در '+b.dataset.app+' بچسبانید');window.open(b.dataset.open,'_blank','noopener')}}});
if(navigator.share&&mob){n.querySelector('.tg').addEventListener('click',function(e){if(file){e.preventDefault();share()}})}
})();</script>
<?php }
    static function read_css() {
        if (is_admin()) return; ?>
<style id="avpr-read-css">
.posts_desc,.posts_desc p,.posts_desc li,.single_b .lead{color:#1F1F24!important}
.posts_desc p,.posts_desc li{line-height:2.1}
.single_b .lead{font-weight:600}
/* sidebars: headers heaviest, headlines medium-bold, secondary text light */
aside .widget a,aside .widget li{font-weight:600!important;color:#26262B}
aside .widget .widget_card .info{font-weight:800!important;color:#1C1C1E;line-height:1.75}
aside .widget .widget_card .time,aside .widget .time{font-weight:400!important;color:#8E8E93!important;font-size:12px}
aside .widget a:hover,aside .widget a:hover .info{color:#1A37B8!important}
aside .widget__header,aside .widget__header *{font-weight:900!important;color:#1C1C1E}
aside .widget__header .avpr-wh-all{font-weight:600!important;color:#1A37B8!important}
/* news column: headline heavy, summary light */
.latest_news_inner h5{font-weight:900!important;color:#1C1C1E!important}
.latest_news_inner p{font-weight:400!important;color:#6E6E73!important}
.latest_news_inner span{font-weight:500!important;color:#8E8E93}
/* category boxes (ارتباطات بحران، برند، تبلیغات …): same height, 2-line headlines */
.mini_news_card{height:100%;display:flex;flex-direction:column}
.mini_news_card_small{flex:1 1 auto}
.mini_news_card_big a{display:-webkit-box!important;-webkit-box-orient:vertical;-webkit-line-clamp:2;overflow:hidden;font-weight:900!important;font-size:15px!important;line-height:1.75!important;min-height:3.5em;color:#1C1C1E!important}
.mini_news_card_small li a{display:-webkit-box!important;-webkit-box-orient:vertical;-webkit-line-clamp:2;overflow:hidden;font-weight:400!important;font-size:13.5px!important;line-height:1.85!important;min-height:3.7em;color:#4A4A52!important}
.mini_news_card_big a:hover,.mini_news_card_small li a:hover{color:#1A37B8!important}
/* share bar */
.avpr-share{position:relative;margin:28px 0 8px;background:#fff;border-radius:22px;padding:18px 18px 16px;box-shadow:0 8px 24px rgba(15,26,79,.08);direction:rtl}
.avpr-share .hd{display:flex;align-items:center;justify-content:space-between;gap:10px;flex-wrap:wrap;margin-bottom:14px}.avpr-share .hd b{font-size:16px;color:#1C1C1E}
.avpr-share .lk{font-size:13px;color:#6E6E73;background:#F2F2F7;border-radius:999px;padding:3px 12px}
.avpr-share .bt{display:flex;gap:10px;flex-wrap:wrap}
.avpr-share .s{display:inline-flex;align-items:center;gap:8px;height:46px;padding:0 16px;border-radius:14px;border:0;font:inherit;font-size:14.5px;font-weight:700;color:#fff!important;cursor:pointer;text-decoration:none!important;transition:transform .15s cubic-bezier(.3,.7,.2,1),filter .15s}
.avpr-share .s i{font-size:19px;line-height:1}.avpr-share .s:hover{filter:brightness(1.08);transform:translateY(-2px)}.avpr-share .s:active{transform:scale(.95)}
.avpr-share .tg{background:linear-gradient(135deg,#2AABEE,#229ED9)}.avpr-share .bl{background:linear-gradient(135deg,#2FAFB8,#1A9E8F)}.avpr-share .ig{background:linear-gradient(135deg,#F58529,#DD2A7B 50%,#8134AF)}.avpr-share .wa{background:linear-gradient(135deg,#25D366,#128C7E)}.avpr-share .cp{background:linear-gradient(135deg,#1A37B8,#2FAFB8)}
.avpr-share .toast{position:absolute;left:50%;bottom:-14px;transform:translate(-50%,8px);background:#0F1A4F;color:#fff;border-radius:999px;padding:6px 16px;font-size:13.5px;opacity:0;pointer-events:none;transition:opacity .2s,transform .2s;white-space:nowrap}.avpr-share .toast.on{opacity:1;transform:translate(-50%,0)}
@media(max-width:600px){.avpr-share .bt{display:grid;grid-template-columns:repeat(5,1fr);gap:8px}.avpr-share .s{flex-direction:column;height:auto;padding:10px 4px;gap:4px;font-size:11.5px;justify-content:center}}
/* comments */
.comments-area{background:#fff;border-radius:24px;padding:24px;margin-top:24px;box-shadow:0 8px 24px rgba(15,26,79,.08)}
.comments-area .comment-reply-title,.comments-area .comments-title{font-weight:900!important;font-size:20px!important;color:#1C1C1E;display:flex;align-items:center;gap:10px}
.comments-area .comment-reply-title:before,.comments-area .comments-title:before{content:"";width:5px;height:22px;border-radius:3px;background:linear-gradient(180deg,#2FAFB8,#1A37B8)}
.comments-area input[type=text],.comments-area input[type=email],.comments-area input[type=url],.comments-area textarea{width:100%;background:#F7F8FB!important;border:1px solid #DDE3EE!important;border-radius:14px!important;padding:12px 14px!important;font:inherit;transition:border-color .15s,box-shadow .15s}
.comments-area input:focus,.comments-area textarea:focus{outline:0;border-color:#1A37B8!important;box-shadow:0 0 0 4px rgba(26,55,184,.1)!important;background:#fff!important}
.comments-area textarea{min-height:130px}
.comments-area .submit,.comments-area input[type=submit],.comments-area button[type=submit]{background:linear-gradient(135deg,#1A37B8,#2FAFB8)!important;color:#fff!important;border:0!important;border-radius:14px!important;height:50px;padding:0 28px!important;font-weight:800!important;cursor:pointer;box-shadow:0 8px 18px rgba(26,55,184,.25)}
.comments-area .comment-list{list-style:none;padding:0!important}.comments-area .comment-body{background:#F7F8FB;border-radius:18px;padding:14px 16px;margin-bottom:12px}
.comments-area .avatar{border-radius:50%!important}
.comments-area .comment-notes,.comments-area .logged-in-as{color:#6E6E73;font-size:13.5px}
</style>
<?php }
    static function bazaar_old() { return get_option('avpr_faakhte_bazaar_old', '1') === '1'; }
    /* Tools → «فایل APK فاخته»: upload a new APK into /faakhte/ and mark the Bazaar version as outdated */
    static function apk_menu() {
        add_management_page('فایل APK فاخته', 'فایل APK فاخته', 'manage_options', 'avpr-faakhte-apk', [__CLASS__, 'apk_page']);
    }
    static function apk_page() {
        if (!current_user_can('manage_options')) return;
        $msg = '';
        if (!empty($_POST['avpr_apk_nonce']) && wp_verify_nonce($_POST['avpr_apk_nonce'], 'avpr_apk')) {
            update_option('avpr_faakhte_bazaar_old', empty($_POST['bazaar_old']) ? '0' : '1');
            $f = $_FILES['apk'] ?? null;
            if ($f && !empty($f['tmp_name']) && $f['error'] === UPLOAD_ERR_OK) {
                $ver = preg_replace('/[^0-9.]/', '', (string) ($_POST['ver'] ?? ''));
                if ($ver === '' && preg_match('/(\d+[._]\d+[._]\d+)/', $f['name'], $m)) $ver = str_replace('_', '.', $m[1]);
                $fh = fopen($f['tmp_name'], 'rb'); $magic = fread($fh, 2); fclose($fh);
                if (!preg_match('/^\d+\.\d+(\.\d+)?$/', $ver)) $msg = '<div class="notice notice-error"><p>شمارهٔ نسخه را بنویسید (مثل 2.0.29).</p></div>';
                elseif (strtolower(pathinfo($f['name'], PATHINFO_EXTENSION)) !== 'apk' || $magic !== 'PK') $msg = '<div class="notice notice-error"><p>این فایل APK نیست.</p></div>';
                else {
                    $dir = ABSPATH . 'faakhte/'; if (!is_dir($dir)) wp_mkdir_p($dir);
                    $dest = $dir . 'Faakhte-' . $ver . '.apk';
                    $msg = move_uploaded_file($f['tmp_name'], $dest) ? '<div class="notice notice-success"><p>فایل نسخهٔ ' . esc_html($ver) . ' گذاشته شد و دکمهٔ «دانلود مستقیم» حالا همین فایل را می‌دهد.</p></div>' : '<div class="notice notice-error"><p>ذخیرهٔ فایل روی سرور انجام نشد.</p></div>';
                    if (file_exists($dest)) @chmod($dest, 0644);
                }
            } elseif ($f && $f['error'] !== UPLOAD_ERR_NO_FILE) $msg = '<div class="notice notice-error"><p>بارگذاری انجام نشد (کد خطا ' . (int) $f['error'] . '). شاید حجم فایل از سقف بارگذاری سرور بیشتر است.</p></div>';
            else $msg = '<div class="notice notice-success"><p>ذخیره شد.</p></div>';
        }
        $a = self::apk();
        echo '<div class="wrap"><h1>فایل APK فاخته</h1>' . $msg;
        echo '<p>فایل فعلی دکمهٔ «دانلود مستقیم»: <a href="' . esc_url($a['url']) . '" dir="ltr">' . esc_html(basename($a['url'])) . '</a>' . ($a['size'] ? ' (' . esc_html($a['size']) . ' MB)' : '') . '. همیشه جدیدترین فایل پوشهٔ faakhte انتخاب می‌شود، مگر در «تنظیمات ← همگانی» نشانی دیگری داده باشید.</p>';
        echo '<p>سقف بارگذاری این سرور: ' . esc_html(size_format(wp_max_upload_size())) . '</p>';
        echo '<form method="post" enctype="multipart/form-data">' . wp_nonce_field('avpr_apk', 'avpr_apk_nonce', true, false);
        echo '<table class="form-table"><tr><th>فایل APK تازه</th><td><input type="file" name="apk" accept=".apk"></td></tr>';
        echo '<tr><th>شمارهٔ نسخه</th><td><input type="text" name="ver" dir="ltr" placeholder="2.0.29" class="regular-text"><p class="description">خالی بگذارید تا از نام فایل خوانده شود.</p></td></tr>';
        echo '<tr><th>کافه‌بازار</th><td><label><input type="checkbox" name="bazaar_old" value="1"' . checked(self::bazaar_old(), true, false) . '> نسخهٔ بازار قدیمی‌تر است (روی صفحهٔ دانلود و نوار بالای سایت گفته شود)</label></td></tr></table>';
        submit_button('ذخیره') ; echo '</form></div>';
    }
    static function app_buttons($compact = false) {
        $a = self::apk(); $img = plugins_url('img/', __FILE__);
        $apk_sub = $a['ver'] ? 'نسخهٔ ' . self::fa($a['ver']) . ($a['size'] ? ' · ' . self::fa($a['size']) . ' مگابایت' : '') : 'فایل APK';
        $b = [
            ['apk', $a['url'], '<img class="lg sq" src="' . esc_url($img . 'android.svg') . '" alt="" width="36" height="20">', 'دانلود مستقیم', ' download', $apk_sub],
            ['web', home_url('/faakhte/'), '<span class="gl">' . self::ico('web') . '</span>', 'نسخهٔ وب', '', 'آیفون و کامپیوتر'],
            ['bazaar', self::link('avpr_faakhte_bazaar'), '<img class="lg" src="' . esc_url($img . 'bazaar.svg') . '" alt="کافه‌بازار" width="64" height="28">', 'دریافت از بازار', ' rel="noopener" target="_blank"', self::bazaar_old() ? 'نسخهٔ قدیمی‌تر' : ''],
        ];
        $h = '<div class="fka-btns' . ($compact ? ' sm' : '') . '">';
        foreach ($b as $x) {
            $inner = '<span class="ic">' . $x[2] . '</span><span class="tx"><b>' . esc_html($x[3]) . '</b>' . (!$compact && !empty($x[5]) ? '<small>' . esc_html($x[5]) . '</small>' : '') . '</span>';
            if ($compact && $x[0] === 'bazaar' && self::bazaar_old()) $inner .= '<em class="old">قدیمی</em>';
            if ($x[0] === 'apk' && self::bazaar_old()) $inner .= '<em class="new">جدیدترین</em>';
            if ($x[1] === '') $h .= '<span class="fka-b fka-' . $x[0] . ' off" aria-disabled="true">' . $inner . '</span>';
            else $h .= '<a class="fka-b fka-' . $x[0] . '" href="' . esc_url($x[1]) . '"' . $x[4] . '>' . $inner . '</a>';
        }
        return $h . '</div>';
    }
    static function app_css() {
        return '<style id="avpr-fka-css">
.fka-btns{display:grid;grid-template-columns:repeat(auto-fit,minmax(190px,1fr));gap:12px}
.fka-b{display:flex;align-items:center;gap:12px;min-height:64px;padding:10px 16px;border-radius:16px;background:#fff;color:#14213D!important;text-decoration:none!important;border:1.5px solid transparent;box-shadow:0 6px 18px rgba(20,33,61,.1);transition:transform .15s,box-shadow .15s,border-color .15s}
.fka-b:hover{transform:translateY(-2px);box-shadow:0 12px 26px rgba(20,33,61,.16)}
.fka-b .ic{flex:none;height:42px;min-width:42px;display:grid;place-items:center}.fka-b .ic .lg{height:30px;width:auto;display:block}.fka-b .ic .lg.sq{height:26px}
.fka-b .ic .gl{width:42px;height:42px;border-radius:12px;display:grid;place-items:center;background:#C9962B;color:#fff}
.fka-b .tx{min-width:0;display:flex;flex-direction:column;line-height:1.6;text-align:right}.fka-b b{font-size:15px;font-weight:800}.fka-b small{font-size:12px;color:#6B6455;white-space:nowrap}
.fka-bazaar:hover{border-color:#52BD24}.fka-apk:hover{border-color:#2EDF85}.fka-web:hover{border-color:#C9962B}
.fka-b{position:relative}.fka-b em{position:absolute;top:-9px;inset-inline-start:12px;font-style:normal;font-size:11px;font-weight:700;border-radius:999px;padding:1px 9px;color:#fff;line-height:1.7}.fka-b em.new{background:#2E9E5B}.fka-b em.old{background:#8E8E93}
.fka-old{margin:14px 0 0;background:rgba(255,255,255,.12);border:1px solid rgba(255,255,255,.22);border-radius:14px;padding:10px 14px;font-size:14px;line-height:1.9;color:#fff}
.fka-hero .fka-apk,.fka-strip .fka-btns.sm .fka-apk{background:linear-gradient(135deg,#1A37B8,#2FAFB8)!important;color:#fff!important}.fka-hero .fka-apk small{color:#E8ECF8}.fka-apk .ic .lg.sq{filter:brightness(0) invert(1)}
.fka-b.off{opacity:.55;cursor:default;filter:grayscale(.6)}.fka-b.off:hover{transform:none;border-color:transparent;box-shadow:0 6px 18px rgba(20,33,61,.1)}
.fka-btns.sm{display:flex;gap:8px;flex-wrap:wrap}.fka-btns.sm .fka-b{min-height:44px;padding:4px 12px;border-radius:12px;gap:8px;box-shadow:none}.fka-btns.sm .ic{height:30px;min-width:30px}.fka-btns.sm .ic .lg{height:22px}.fka-btns.sm .ic .lg.sq{height:18px}.fka-btns.sm .ic .gl{width:30px;height:30px;border-radius:9px}.fka-btns.sm .ic svg{width:18px;height:18px}.fka-btns.sm b{font-size:13px}
@media(max-width:480px){.fka-btns{grid-template-columns:1fr 1fr}.fka-b{padding:10px;gap:8px;flex-direction:column;text-align:center}.fka-b .tx{text-align:center}.fka-b .ic .lg{height:26px}}
@media(prefers-reduced-motion:reduce){.fka-b{transition:none}.fka-b:hover{transform:none}}
</style>';
    }
    static function app_strip() {
        if (is_admin() || is_page('faakhte-app')) return;
        $page = home_url('/faakhte-app/'); ?>
<template id="avpr-fka-strip"><div class="fka-strip"><div class="container"><a class="fka-s-main" href="<?php echo esc_url($page); ?>"><img src="<?php echo esc_url(home_url('/faakhte/icon-192.png')); ?>" alt="" width="44" height="44"><span><b>اپ تقویم هوانوردی فاخته</b><small>پرواز زنده، لاگ‌بوک و تقویم هوانوردی در جیب شما</small></span></a><?php echo self::app_buttons(true); ?></div></div></template>
<?php echo self::app_css(); ?>
<style>.fka-strip{padding:14px 0 4px}.fka-strip>.container{display:flex;align-items:center;justify-content:space-between;gap:14px;flex-wrap:wrap;background:linear-gradient(135deg,#1F3563,#14213D);border-radius:20px;padding:12px 16px;box-shadow:0 10px 24px rgba(20,33,61,.15)}
.fka-s-main{display:flex;align-items:center;gap:12px;color:#fff!important;text-decoration:none!important}.fka-s-main img{border-radius:12px;background:#fff}.fka-s-main span{display:flex;flex-direction:column;line-height:1.6}.fka-s-main b{font-size:16px}.fka-s-main small{font-size:12.5px;color:rgba(255,255,255,.75)}
.fka-strip .fka-btns.sm .fka-b{background:#fff;color:#14213D!important}.fka-strip .fka-btns.sm .fka-b.off{opacity:.7}
@media(max-width:768px){.fka-strip>.container{border-radius:16px;margin:0 10px;width:auto}.fka-strip .fka-btns.sm{display:grid;grid-template-columns:repeat(3,1fr);width:100%}.fka-strip .fka-btns.sm .fka-b{flex-direction:column;justify-content:center;padding:8px 4px;gap:4px;min-height:66px}.fka-strip .fka-btns.sm b{font-size:11px;white-space:nowrap;text-align:center}.fka-strip .fka-btns.sm .tx{text-align:center}}</style>
<script>(function(){var t=document.getElementById('avpr-fka-strip'),h=document.querySelector('header.header__comfort');if(t&&h)h.insertAdjacentElement('afterend',t.content.firstElementChild.cloneNode(true));})();</script>
<?php }
    static function sc_app() {
        $shop = plugins_url('img/', __FILE__);
        $shots = ['promo-today.jpg' => 'تقویم هوانوردی', 'promo-fl.jpg' => 'اطلاعات پرواز، زنده', 'promo-hub.jpg' => 'ابزار هر واحد', 'promo-pr.jpg' => 'اوقات شرعی و اذان'];
        $pshots = ['promo-lb.jpg' => 'لاگ‌بوک خلبان', 'promo-book.jpg' => 'نمای دفترچه و خروجی PDF', 'promo-gps.jpg' => 'زمان‌سنج پرواز با GPS', 'promo-eng.jpg' => 'لاگ‌بوک مهندسی و فرم ۱'];
        $feat = [
            ['radar', 'پروازهای کشور، زنده', 'تابلوی ورودی و خروجی فرودگاه‌های کشور همیشه در دست شماست. شمارهٔ پرواز، نام شرکت یا شهر را بنویسید و وضعیت پرواز را همان لحظه ببینید.'],
            ['wrench', 'جعبه‌ابزار تخصصی هوانوردی', 'لاگ‌بوک خلبان، لاگ‌بوک مهندسی Part-66، آرشیو فرم ۱ و زمان‌سنج پرواز با GPS؛ هر واحد، از عملیات پرواز تا فنی و ایمنی، ابزار خودش را دارد.'],
            ['cal', 'تقویم هوانوردی', 'همهٔ مناسبت‌های رسمی و هوانوردی، با تاریخ شمسی، میلادی و قمری و توضیح کوتاه هر مناسبت. هیچ روز مهمی از قلم نمی‌افتد.'],
            ['air', 'کیفیت هوا از سه ایستگاه', 'شاخص آلایندگی هوا از سه ایستگاه و منبع مختلف، کنار هم؛ تا تصمیم بگیرید امروز بیرون بروید یا نه.'],
            ['cloud', 'آب‌وهوای شهرها و فرودگاه‌ها', 'دما، باد، رطوبت و احتمال بارش با پیش‌بینی ساعتی و هفت‌روزه، پیش از هر سفر و هر شیفت.'],
            ['moon', 'اوقات شرعی و اذان', 'اوقات شرعی بر اساس موقعیت شما در هر جای دنیا، یادآور پیش از قضا شدن نماز و قبله‌نمای بدون قطب‌نما.'],
            ['shift', 'شیفت کاری', 'چرخهٔ شیفتتان را یک بار تنظیم کنید؛ روزهای کار و استراحت روی تقویم رنگ می‌گیرند و برنامهٔ ماه یک‌نگاه معلوم است.'],
            ['clock', 'ابزارهای هر روز', 'ساعت جهانی و تبدیل ساعت، جست‌وجوی فرودگاه‌ها با کد IATA و ICAO، یادداشت و یادآور، ویجت صفحهٔ اصلی و بیشتر.'],
        ];
        ob_start(); echo self::app_css(); ?>
<div class="fka" dir="rtl">
<section class="fka-hero"><div class="t"><img class="logo" src="<?php echo esc_url(home_url('/faakhte/icon-192.png')); ?>" alt="آیکون اپ فاخته" width="84" height="84"><h1>فاخته؛ تقویم هوانوردی</h1><p>همراه روزانهٔ کارکنان صنعت هوانوردی: پروازهای کشور را زنده دنبال کنید، لاگ‌بوکتان را همیشه همراه داشته باشید و تقویم، هوا و اوقات شرعی را یک‌جا ببینید.</p></div><?php echo self::app_buttons(); ?><?php if (self::bazaar_old()) { $av = self::apk(); echo '<p class="fka-old"><b>توجه:</b> نسخهٔ کافه‌بازار هنوز به‌روز نشده است. برای نصب جدیدترین نسخه' . ($av['ver'] ? ' (' . esc_html(self::fa($av['ver'])) . ')' : '') . '، «دانلود مستقیم» را بزنید.</p>'; } ?><p class="ios">آیفون دارید؟ «نسخهٔ وب» را در سافاری باز کنید، دکمهٔ اشتراک‌گذاری را بزنید و «<bdi dir="ltr">Add to Home Screen</bdi>» را انتخاب کنید تا مثل اپ روی گوشی بماند.</p></section>
<h2>نگاهی به اپ</h2><div class="fka-shots"><?php foreach ($shots as $f => $c) echo '<figure><img src="' . esc_url($shop . $f) . '" alt="' . esc_attr('اپ فاخته: ' . $c) . '" loading="lazy" width="720" height="900"></figure>'; ?></div>
<section class="fka-prem"><div class="hd"><span class="tag">ویژه</span><h2>نسخهٔ ویژهٔ فاخته</h2><p>لاگ‌بوک خلبان و مهندسی، زمان‌سنج پرواز با GPS و دفترچه‌ای که ورق می‌خورد؛ با اشتراک سه‌ماهه از فروشگاه AVPR.</p><a class="btn" href="https://avpr.ir/shop/product/faakhte-app-premium/">خرید نسخهٔ ویژه</a></div><div class="fka-shots"><?php foreach ($pshots as $f => $c) echo '<figure><img src="' . esc_url($shop . $f) . '" alt="' . esc_attr('نسخهٔ ویژهٔ فاخته: ' . $c) . '" loading="lazy" width="720" height="900"></figure>'; ?></div></section>
<h2>هر آنچه در فاخته دارید</h2><div class="fka-feat"><?php foreach ($feat as $f) echo '<div><span class="ic">' . self::ico($f[0]) . '</span><b>' . esc_html($f[1]) . '</b><p>' . esc_html($f[2]) . '</p></div>'; ?></div>
<h2>پرسش‌های رایج</h2><div class="fka-faq">
<details><summary>فاخته برای چه کسانی است؟</summary><p>برای همهٔ کسانی که در صنعت هوانوردی کار می‌کنند: خلبان‌ها، مهندسان و تکنسین‌ها، کارکنان عملیات، ایمنی، فرودگاه، کیترینگ، بازرگانی و روابط عمومی. واحدتان را انتخاب کنید تا ابزارهای مخصوص شما بالای صفحه بیایند.</p></details>
<details><summary>نسخهٔ ویژه چه امکاناتی دارد؟</summary><p>لاگ‌بوک خلبان با ساعت بلاک، زمان شب خودکار و محدودیت‌های زمان پرواز EASA؛ زمان‌سنج پرواز با GPS؛ نمای دفترچه و خروجی PDF در قالب EASA و کشوری؛ لاگ‌بوک مهندسی Part-66 و آرشیو فرم ۱؛ همه با پشتیبان روی حساب شما. اشتراک سه‌ماههٔ آن را از <a href="https://avpr.ir/shop/product/faakhte-app-premium/">فروشگاه AVPR</a> تهیه کنید.</p></details>
<details><summary>نسخهٔ ویژه چطور فعال می‌شود؟</summary><p>بعد از خرید، در اپ با همان شمارهٔ موبایل یا ایمیلی که در فروشگاه دادید وارد شوید. نسخهٔ ویژه خودکار فعال می‌شود.</p></details>
<details><summary>از بازار نصب کنم یا دانلود مستقیم؟</summary><p>برای داشتن جدیدترین نسخه، «دانلود مستقیم» را بزنید. نسخهٔ مارکت‌ها گاهی چند روز عقب‌تر از سایت است. ممکن است گوشی برای نصب، اجازهٔ «نصب از منابع ناشناس» بخواهد.</p></details>
<details><summary>اپ چطور به‌روز می‌شود؟</summary><p>مناسبت‌ها و محتوای تازه خودکار از avpr.ir می‌رسد؛ کافی است گاهی اپ را با اینترنت باز کنید. نسخه‌های تازهٔ اپ هم روی همین صفحه و در مارکت‌ها منتشر می‌شوند.</p></details>
<details><summary>آیفون دارم؛ چطور استفاده کنم؟</summary><p>«نسخهٔ وب» را در سافاری باز کنید، دکمهٔ اشتراک‌گذاری را بزنید و <bdi dir="ltr">Add to Home Screen</bdi> را انتخاب کنید تا فاخته مثل یک اپ روی گوشی بماند.</p></details>
<details><summary>تقویم چاپی هم دارید؟</summary><p>بله، تقویم رومیزی فاخته ۱۴۰۶ با کارت‌های نگارگری را از <a href="https://avpr.ir/shop/faakhte/">فروشگاه AVPR</a> سفارش دهید.</p></details>
</div></div>
<style>
.fka{color:#14213D;max-width:1080px;margin:0 auto}.fka h2{font-size:22px;margin:40px 0 16px;display:flex;align-items:center;gap:10px}.fka h2:before{content:"";width:6px;height:24px;border-radius:3px;background:#C80000}
.fka-hero{position:relative;overflow:hidden;background:linear-gradient(135deg,#1F3563,#14213D);border-radius:28px;padding:40px 36px 30px;color:#fff;box-shadow:0 16px 36px rgba(20,33,61,.2)}
.fka-hero .t{display:grid;grid-template-columns:auto 1fr;gap:6px 22px;align-items:center;margin-bottom:26px}.fka-hero .logo{grid-row:1/3;border-radius:22px;background:#fff;box-shadow:0 0 0 6px rgba(255,255,255,.12)}
.fka-hero h1{color:#fff!important;font-size:32px;margin:0;line-height:1.5}.fka-hero .t p{margin:0;color:rgba(255,255,255,.8);font-size:16px;line-height:2}
.fka-hero .ios{margin:18px 0 0;font-size:13.5px;color:rgba(255,255,255,.75);line-height:2}
.fka-shots{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:16px}.fka-shots figure{margin:0;text-align:center}.fka-shots img{width:100%;border-radius:20px;box-shadow:0 10px 24px rgba(20,33,61,.12);aspect-ratio:4/5;object-fit:cover;display:block}.fka-shots figcaption{font-size:13.5px;color:#6B6455;margin-top:8px}
.fka-prem{margin:40px 0 0;background:radial-gradient(120% 90% at 80% 0%,#2B4BD6 0%,#0F1A4F 70%);border-radius:28px;padding:30px 28px 28px;color:#fff;box-shadow:0 16px 36px rgba(15,26,79,.25)}
.fka-prem .hd{display:grid;grid-template-columns:1fr auto;gap:6px 24px;align-items:center;margin-bottom:22px}.fka-prem .tag{grid-column:1;justify-self:start;background:#A3164A;color:#fff;border-radius:999px;padding:2px 12px;font-size:12.5px;font-weight:700}
.fka-prem h2{grid-column:1;color:#fff!important;margin:0!important}.fka-prem h2:before{display:none}.fka-prem p{grid-column:1;margin:0;color:#B9C3E6;line-height:2}
.fka-prem .btn{grid-column:2;grid-row:1/4;display:inline-flex;align-items:center;height:52px;padding:0 26px;border-radius:16px;background:linear-gradient(135deg,#1A37B8,#2FAFB8);color:#fff!important;font-weight:800;text-decoration:none!important;box-shadow:0 8px 20px rgba(26,55,184,.35);white-space:nowrap;transition:filter .15s}.fka-prem .btn:hover{filter:brightness(1.08)}
.fka-prem .fka-shots img{box-shadow:0 10px 24px rgba(0,0,0,.25)}
@media(max-width:700px){.fka-prem{padding:22px 16px;border-radius:22px}.fka-prem .hd{grid-template-columns:1fr}.fka-prem .btn{grid-column:1;grid-row:auto;justify-self:start;margin-top:10px}}
.fka-feat{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:14px}.fka-feat>div{background:#fff;border:1px solid #ECE6DA;border-radius:18px;padding:18px;transition:border-color .15s,transform .15s}.fka-feat>div:hover{border-color:#1F3563;transform:translateY(-2px)}
.fka-feat .ic{width:44px;height:44px;border-radius:13px;display:grid;place-items:center;background:#EEF2F8;color:#1F3563;margin-bottom:10px}.fka-feat b{display:block;font-size:15.5px;margin-bottom:4px}.fka-feat p{margin:0;font-size:13.5px;color:#5B6070;line-height:1.9}
.fka-faq details{background:#fff;border:1px solid #ECE6DA;border-radius:16px;padding:0 18px;margin-bottom:10px}.fka-faq summary{cursor:pointer;font-weight:700;min-height:54px;display:flex;align-items:center}.fka-faq p{margin:0 0 16px;line-height:2;color:#3A4560}
@media(max-width:900px){.fka-shots{grid-template-columns:1fr 1fr}.fka-feat{grid-template-columns:1fr 1fr}}
@media(max-width:560px){.fka-hero{padding:26px 18px 22px;border-radius:22px}.fka-hero .t{grid-template-columns:1fr;text-align:center}.fka-hero .logo{grid-row:auto;margin:0 auto}.fka-hero h1{font-size:25px}.fka-feat{grid-template-columns:1fr}}
</style>
<?php return ob_get_clean();
    }

    /* ---------- 6) «تبلیغ در فاخته» landing page styles (page slug faakhte-ads) ---------- */
    static function ads_css() {
        if (!is_page('faakhte-ads')) return;
        echo '<style id="avpr-kit-ads">'
        . '.avpr-ads{--l:#1F3563;--g:#C9962B;--p:#F3E9DA;--c:#FBF6EE;--i:#2A2320;--m:#6B5F51;color:var(--i);font-size:16px;line-height:2}'
        . '.avpr-ads *{box-sizing:border-box}.avpr-ads h2{font-size:24px!important;font-weight:900!important;color:var(--l)!important;margin:0 0 14px!important;line-height:1.6!important}'
        . '.avpr-ads section{margin:0 0 34px}'
        . '.ads-hero{display:grid;grid-template-columns:1.25fr 1fr;gap:28px;align-items:center;background:linear-gradient(135deg,#1F3563,#2d4d8a);color:#F6EEDD;border-radius:22px;padding:34px 34px 0;overflow:hidden}'
        . '.ads-hero .k{display:inline-block;background:rgba(227,180,81,.18);color:#E9C46A;border-radius:20px;padding:2px 14px;font-size:13.5px;font-weight:700;margin-bottom:10px}'
        . '.ads-hero h1{color:#fff!important;font-size:30px!important;line-height:1.6!important;margin:0 0 12px!important}.ads-hero p{color:#e9e2d4!important;margin:0 0 18px!important;font-size:16px!important}'
        . '.ads-hero .ph{align-self:end;text-align:center}.ads-hero .ph img{width:100%;max-width:300px;border-radius:26px 26px 0 0;box-shadow:0 -6px 30px rgba(0,0,0,.35);display:inline-block}'
        . '.ads-hero .avpr-admin-btns{margin-bottom:30px}'
        . '.ads-grid{display:grid;grid-template-columns:repeat(2,1fr);gap:16px}'
        . '.ads-card{background:var(--c);border:1px solid #E0D0B8;border-radius:18px;padding:20px 22px}.ads-card h3{font-size:18.5px!important;font-weight:900!important;color:var(--l)!important;margin:0 0 6px!important}'
        . '.ads-card p{margin:0 0 8px!important;font-size:15px!important;line-height:1.95!important}.ads-card small{display:block;color:var(--m);font-size:13.5px;font-weight:500!important}'
        . '.ads-card .n{display:inline-flex;width:34px;height:34px;border-radius:10px;background:var(--l);color:#E9C46A;align-items:center;justify-content:center;font-weight:900;margin-bottom:8px}'
        . '.ads-chips{display:flex;flex-wrap:wrap;gap:10px}.ads-chips span{background:#F5E6BF;color:#8A6414;border-radius:22px;padding:6px 16px;font-weight:700;font-size:14.5px}'
        . '.ads-steps{counter-reset:s;display:grid;grid-template-columns:repeat(4,1fr);gap:14px;list-style:none;padding:0!important;margin:0!important}'
        . '.ads-steps li{counter-increment:s;background:var(--c);border:1px solid #E0D0B8;border-radius:16px;padding:16px;font-size:15px;line-height:1.9!important;margin:0!important}'
        . '.ads-steps li:before{content:counter(s,persian);display:block;font-size:26px;font-weight:900;color:var(--g);line-height:1.3}'
        . '.ads-cta{background:var(--p);border-radius:20px;padding:26px;text-align:center}.ads-cta .avpr-admin-btns{justify-content:center;margin:12px 0 0}'
        . '.ads-print{display:grid;grid-template-columns:1fr 1.3fr;gap:20px;align-items:center}.ads-print img{width:100%;border-radius:16px}'
        . '@media(max-width:767px){.ads-hero{grid-template-columns:1fr;padding:24px 20px 0}.ads-hero h1{font-size:24px!important}.ads-grid,.ads-print{grid-template-columns:1fr}.ads-steps{grid-template-columns:1fr 1fr}}'
        . '</style>' . "\n";
    }


    /* ---------- 7) Footer layout: about+enamad | quick access | useful links | social+admin ---------- */
    static $useful = [
        ['سازمان هواپیمایی کشوری', 'https://www.cao.ir'],
        ['شرکت فرودگاه‌ها و ناوبری هوایی ایران', 'https://www.airport.ir'],
        ['انجمن شرکت‌های هواپیمایی ایران', 'https://aira.ir'],
        ['ایکائو (ICAO)', 'https://www.icao.int'],
        ['یاتا (IATA)', 'https://www.iata.org'],
        ['انجمن روابط عمومی ایران', 'https://irprs.com'],
        ['انجمن بین‌المللی روابط عمومی (IPRA)', 'https://www.ipra.org'],
    ];
    static function footer_layout() {
        if (is_admin()) return;
        $links = '';
        $loc = get_nav_menu_locations();
        if (!empty($loc['avpr_useful'])) {
            $links = wp_nav_menu(['menu' => $loc['avpr_useful'], 'container' => '', 'menu_class' => '', 'echo' => false, 'depth' => 1, 'fallback_cb' => false]);
        }
        if (!$links) {
            $links = '<ul>';
            foreach (self::$useful as $l) $links .= '<li><a href="' . esc_url($l[1]) . '">' . esc_html($l[0]) . '</a></li>';
            $links .= '</ul>';
        }
        ?>
<style id="avpr-kit-footer">
footer.footer .avpr-frow{row-gap:34px;padding-bottom:6px}
footer.footer a{transition:color .15s}
footer.footer a:not(.avpr-btn):hover,footer.footer a:not(.avpr-btn):focus-visible,footer.footer li:hover>a{color:#fff!important;text-decoration:underline;text-decoration-color:#C80000;text-decoration-thickness:2px;text-underline-offset:6px}
footer.footer .social .body a:hover{color:#fff!important;border-color:#fff!important;background:rgba(255,255,255,.08)!important;text-decoration:none}
footer.footer .avpr-btn:hover{filter:brightness(1.1)}
footer.footer .avpr-frow .footer_title{margin-bottom:18px}
footer.footer .avpr-frow .aboutUs p{margin-bottom:0}
footer.footer .avpr-frow .enamad{margin-top:22px!important}
footer.footer .avpr-frow .enamad img{display:block;height:160px!important;width:auto!important;max-height:none!important}@media(max-width:991px){footer.footer .avpr-frow .enamad img{height:130px!important}}
footer.footer .avpr-frow .access ul{margin:0;padding:0}
footer.footer .avpr-frow .access li{display:block!important;width:auto!important;float:none!important;margin:0 0 11px!important;line-height:1.7}
footer.footer .avpr-useful a:after{content:"↖";font-size:12px;opacity:.5;margin-inline-start:6px;display:inline-block}
@media(max-width:767px){footer.footer .avpr-frow .avpr-quick ul{display:grid!important;grid-template-columns:1fr 1fr;column-gap:16px}}
footer.footer .avpr-frow .social .body{margin-top:14px}
footer.footer .avpr-foot-admin>span{font-size:14px;opacity:.85}
footer.footer .avpr-foot-admin .avpr-btn{padding:8px 14px;font-size:13.5px}
@media(min-width:992px){footer.footer .avpr-frow>div{padding-inline:18px}footer.footer .avpr-frow>div+div{border-inline-start:1px solid rgba(255,255,255,.08)}}
</style>
<template id="avpr-kit-useful"><div class="access avpr-useful"><div class="footer_title">پیوندهای مفید</div><div class="body"><?php echo $links; ?></div></div></template>
<script id="avpr-kit-footer-js">(function(){
var f=document.querySelector('footer.footer');if(!f)return;var row=f.querySelector('.container>.row');if(!row||row.classList.contains('avpr-frow'))return;
var about=row.querySelector('.aboutUs'),access=row.querySelector('.access'),social=row.querySelector('.social');if(!about||!access||!social)return;
var en=social.querySelector('.enamad');
function col(cls,node){var d=document.createElement('div');d.className=cls;if(node)d.appendChild(node);return d;}
var c1=col('col-lg-4 col-md-12',about);if(en)about.appendChild(en);
var c2=col('col-lg-2 col-md-4 col-12',access);access.classList.add('avpr-quick');
var c3=col('col-lg-3 col-md-4 col-12');c3.appendChild(document.getElementById('avpr-kit-useful').content.cloneNode(true));
var c4=col('col-lg-3 col-md-4',social);
c3.querySelectorAll('a').forEach(function(a){a.target='_blank';a.rel='noopener'});
row.innerHTML='';row.classList.add('avpr-frow');[c1,c2,c3,c4].forEach(function(c){row.appendChild(c)});
})();</script>
        <?php
    }


    /* ---------- 8) «همهٔ اخبار» links on the front page (news archive left the menu) ---------- */
    static function all_news_link() {
        if (!is_front_page()) return;
        $cat = get_category_by_slug('اخبار') ?: get_category(2);
        if (!$cat) return;
        $url = esc_url(get_category_link($cat)); ?>
<style id="avpr-kit-allnews">
.avpr-allnews{display:flex;justify-content:center;margin:22px 0 6px}
.avpr-allnews a{display:inline-flex;align-items:center;gap:8px;height:46px;padding:0 22px;border-radius:14px;background:#1F3563;color:#fff!important;font-weight:700;font-size:15px;text-decoration:none!important;transition:background-color .15s}
.avpr-allnews a:hover{background:#C80000}
.widget__header .avpr-wh-all{font-size:13px;font-weight:500;color:inherit;opacity:.75;text-decoration:none}.widget__header .avpr-wh-all:hover{opacity:1;color:#C80000}
.widget__header.avpr-has-all{display:flex;align-items:center;justify-content:space-between}
</style>
<script id="avpr-kit-allnews-js">(function(){
var U=<?php echo wp_json_encode($url); ?>;
var h=document.querySelector('section.content .posts_header2 .lastes_cats');var sec=h&&h.closest('section');
if(sec&&!sec.querySelector('.avpr-allnews')){var d=document.createElement('div');d.className='avpr-allnews';d.innerHTML='<a href="'+U+'">مشاهدهٔ همهٔ اخبار <span aria-hidden="true">←</span></a>';sec.appendChild(d);}
document.querySelectorAll('.widget__header h3').forEach(function(t){if(t.textContent.trim()!=='جدیدترین اخبار'||t.parentNode.querySelector('.avpr-wh-all'))return;var a=document.createElement('a');a.className='avpr-wh-all';a.href=U;a.textContent='همه ←';t.parentNode.classList.add('avpr-has-all');t.parentNode.appendChild(a);});
})();</script>
<?php
    }

    /* ---------- 0) Site-ownership verification meta tags ---------- */
    static function verification() {
        if (!is_front_page()) return;
        echo '<meta name="platform-verification" content="acgmkvfytq" />' . "\n";
        echo '<meta name="google-site-verification" content="qyNUNJGy8pcw_HV8ZJSBUoqh_OqrFgoCa9uAZKHd9CQ" />' . "\n";
    }

    /* ---------- 4) Farhang typeface + article spacing ---------- */
    static function fonts() {
        if (is_admin()) return;
        $u = plugins_url('fonts/', __FILE__); $v = '1.2.0';
        $w = ['Thin'=>100,'ExtraLight'=>200,'Light'=>300,'Regular'=>400,'Medium'=>500,'DemiBold'=>600,'Bold'=>700,'ExtraBold'=>800,'Black'=>900];
        echo '<link rel="preload" href="' . esc_url($u . 'Farhang-Regular.woff2?v=' . $v) . '" as="font" type="font/woff2" crossorigin>' . "\n";
        echo '<link rel="preload" href="' . esc_url($u . 'Farhang-Black.woff2?v=' . $v) . '" as="font" type="font/woff2" crossorigin>' . "\n";
        $css = '';
        foreach ($w as $n => $wt) {
            $css .= "@font-face{font-family:'Farhang';src:url('" . esc_url($u . "Farhang-$n.woff2?v=$v") . "') format('woff2');font-weight:$wt;font-style:normal;font-display:swap}";
        }
        $F = "'Farhang',Tahoma,sans-serif";
        $not = ':not(i):not([class*="icon"]):not([class^="bi"]):not([class*=" bi-"]):not([class*="fa-"]):not(.ab-icon):not(.dashicons)';
        $css .= "body,body :where(h1,h2,h3,h4,h5,h6,p,a,span,li,div,section,header,footer,nav,article,label,input,textarea,select,button,td,th,strong,b,em,small,blockquote,figcaption,time,cite)$not{font-family:$F!important}";
        // base text: Regular
        $css .= "body{font-weight:400}";
        // headings & titles: Black / ExtraBold / Bold
        $css .= "h1,.single h1,.posts_title h1{font-weight:900!important;line-height:1.6!important}";
        $css .= ".posts_header h3,.posts_header h2,.widget h3,.widget_title,.widget-title{font-weight:900!important}";
        $css .= "h2,h3,h4,h5,h6,.slider_main h3,.latest_news_inner h5{font-weight:700!important;line-height:1.7!important}";
        $css .= ".slider_main h3,.latest_news_inner h5,.lastest_news h5,.lastest_news h4,.lastest_news h3{font-weight:900!important}";
        $css .= "strong,b{font-weight:700!important}";
        $css .= "body.single h1{font-size:24px!important;line-height:1.65!important;margin-bottom:12px!important}@media(max-width:767px){body.single h1{font-size:21px!important}}";
        // menus, labels, meta: Medium / Light
        $css .= "nav a,.menu a,.main_menu a,.latest_news_inner span,.slider_main span,.ribbon,.badge{font-weight:500!important}";
        $css .= "time,.date,.post_date,.meta,.posts_meta,.breadcrumb,small,figcaption{font-weight:300!important}";
        $css .= "p.lead{font-weight:500!important;font-size:16.5px!important;line-height:2!important;margin-bottom:22px!important}";
        // article body spacing
        $css .= ".posts_desc{font-size:16px!important;line-height:2.05!important}";
        $css .= ".posts_desc p{font-size:16px!important;line-height:2.05!important;margin:0 0 1.15em!important;font-weight:400!important}";
        $css .= ".posts_desc h2{color:#000!important;font-size:21px!important;font-weight:900!important;line-height:1.7!important;margin:1.9em 0 .6em!important}";
        $css .= ".posts_desc h3{color:#000!important;font-size:18px!important;font-weight:800!important;line-height:1.7!important;margin:1.6em 0 .5em!important}";
        $css .= ".posts_desc h4{color:#000!important;font-size:16.5px!important;font-weight:700!important;margin:1.4em 0 .45em!important}";
        $css .= ".posts_desc>:first-child{margin-top:0!important}";
        $css .= ".posts_desc ul,.posts_desc ol{margin:0 0 1.15em!important;padding-inline-start:1.4em}.posts_desc li{line-height:2!important;margin-bottom:.35em}";
        $css .= ".posts_desc blockquote{margin:1.4em 0!important;line-height:2!important}";
        $css .= ".posts_desc p:empty{display:none}";
        echo '<style id="avpr-kit-fonts">' . $css . "</style>\n";
    }

    /* ---------- 1) Shop cart icon + live item count ---------- */
    static function cart() {
        if (is_admin()) return;
        $has_link = self::theme_has('inc/theme/header/comfort.php', 'avpr-cart');
        $has_sync = self::theme_has('inc/theme/header/comfort.php', 'avpr-cart-sync');
        if ($has_link && $has_sync) return;
        $url = esc_url(self::CART_URL);
        $force = self::forced() ? 'true' : 'false';
        ?>
<script id="avpr-kit-cart">(function(){
var FORCE=<?php echo $force; ?>;
function ensure(){
  if(FORCE){document.querySelectorAll('.avpr-cart').forEach(function(a){a.remove()});FORCE=false;}
  if(document.querySelector('.avpr-cart'))return;
  var box=document.querySelector('.header__comfort .leftSide')||document.querySelector('header .leftSide');
  if(!box)return;
  var a=document.createElement('a');a.className='avpr-cart';a.href='<?php echo $url; ?>';a.title='سبد خرید فروشگاه AVPR';a.setAttribute('aria-label','سبد خرید');
  a.innerHTML='<i class="bi bi-cart3"></i>';
  a.style.cssText='flex:0 0 auto;display:inline-flex;align-items:center;justify-content:center;width:38px;height:38px;border-radius:8px;background:rgba(255,255,255,.14);color:#fff;font-size:19px;text-decoration:none';
  box.insertBefore(a,box.firstChild);
}
var fa=function(n){return String(n).replace(/\d/g,function(d){return '۰۱۲۳۴۵۶۷۸۹'[d]})};
function upd(){
  ensure();
  fetch('/shop/wp-json/wc/store/v1/cart',{credentials:'same-origin',cache:'no-store'}).then(function(r){return r.ok?r.json():null}).then(function(c){if(!c)return;var n=c.items_count||0;
    document.querySelectorAll('.avpr-cart').forEach(function(a){var b=a.querySelector('.avpr-cart-count');if(!b){b=document.createElement('span');b.className='avpr-cart-count';b.setAttribute('aria-live','polite');a.appendChild(b);}
      b.textContent=fa(n);b.classList.toggle('on',n>0);
      var t=c.totals?parseInt(c.totals.total_price,10)/Math.pow(10,c.totals.currency_minor_unit||0):0;
      a.title=n>0?('سبد خرید: '+fa(n)+' کالا — '+fa(t.toLocaleString('en-US'))+' تومان'):'سبد خرید فروشگاه AVPR';});
  }).catch(function(){});
}
<?php if (!$has_sync || self::forced()) : ?>
if(document.readyState!=='loading')upd();else document.addEventListener('DOMContentLoaded',upd);
window.addEventListener('pageshow',upd);document.addEventListener('visibilitychange',function(){if(!document.hidden)upd()});
<?php else : ?>
ensure();
<?php endif; ?>
})();</script>
        <?php
    }

    /* ---------- 2) Short slider titles ---------- */
    static function thumb_begin($post_id, $thumb_id, $size) {
        if ($size === 'slider_image' && !is_admin() && !self::theme_has('inc/theme/index/slider.php', 'avpr_short_title')) {
            self::$slider_post = (int) $post_id;
        }
    }
    static function slider_title($title, $post_id = 0) {
        if (!self::$slider_post || (int) $post_id !== self::$slider_post) return $title;
        self::$slider_post = 0; // only the next title after the slider image
        $short = trim((string) get_post_meta($post_id, 'avpr_short_title', true));
        if ($short === '') {
            $parts = preg_split('/(?<=؟)|؛/u', $title);
            $short = trim($parts[0]);
        }
        return $short !== '' ? $short : $title;
    }

    /* ---------- 3) Homepage «گفت‌وگو و یادداشت» (category 294) ---------- */
    static function interviews() {
        if (!is_front_page() || self::theme_has('index.php', 'avpr_iv')) return;
        $q = new WP_Query(['post_type' => 'post', 'posts_per_page' => 4, 'cat' => self::IV_CAT, 'ignore_sticky_posts' => true, 'no_found_rows' => true]);
        if (!$q->have_posts()) return;
        echo '<template id="avpr-kit-iv"><section class="content mt-3 avpr-kit-iv"><div class="posts">'
           . '<header class="posts_header posts_header2 d-flex justify-content-between align-items-center"><h3>گفت‌وگو و یادداشت</h3>'
           . '<a href="' . esc_url(get_category_link(self::IV_CAT)) . '">مشاهده همه</a></header><div class="lastest_news">';
        while ($q->have_posts()) { $q->the_post();
            $img = has_post_thumbnail() ? get_the_post_thumbnail(null, 'post_image') : '<img src="' . esc_url(get_template_directory_uri() . '/images/no-img.jpg') . '" alt="">';
            $before = function_exists('get_field') ? (string) get_field('beforeTitle') : '';
            $ex = function_exists('limited_excerpt') ? limited_excerpt(get_the_excerpt(), 350) : esc_html(wp_trim_words(get_the_excerpt(), 40));
            echo '<a class="row" href="' . esc_url(get_permalink()) . '">'
               . '<div class="col-xxl-4 col-xl-4 col-lg-4 col-md-4 col-sm-4"><div class="thumbnail video_image">' . $img . '</div></div>'
               . '<div class="col-xxl-8 col-xl-8 col-lg-8 col-md-8 col-sm-8"><div class="latest_news_inner">'
               . '<span>' . esc_html($before) . '</span><h5>' . esc_html(get_the_title()) . '</h5><p>' . $ex . '</p></div></div></a>';
        }
        wp_reset_postdata();
        $force = self::forced() ? 'true' : 'false';
        echo '</div></div></section></template>';
        ?>
<script id="avpr-kit-iv-js">(function(){var t=document.getElementById('avpr-kit-iv');if(!t)return;
var heads=[].slice.call(document.querySelectorAll('section .posts_header h3'));
var old=heads.filter(function(h){return h.textContent.trim()==='گفت‌وگو و یادداشت'&&!h.closest('.avpr-kit-iv')});
if(old.length){if(<?php echo $force; ?>){old.forEach(function(h){h.closest('section').remove()})}else return;}
var pag=document.querySelector('.pagination_');var anchor=pag?pag.closest('section'):null;
if(!anchor){var ln=document.querySelectorAll('section .lastest_news');anchor=ln.length?ln[ln.length-1].closest('section'):null;}
if(!anchor)return;anchor.parentNode.insertBefore(t.content.cloneNode(true),anchor.nextSibling);})();</script>
        <?php
    }

    /* ---------- 11) Video embeds, photo-story slideshows with credits, AVPR TV ---------- */
    static function tv_cat() { $c = get_category_by_slug('avpr-tv'); return $c ? (int) $c->term_id : 0; }
    static function credit_line($credit, $source, $url, $kind) {
        $p = [];
        if ($credit !== '') $p[] = $kind . ': ' . esc_html($credit);
        if ($source !== '') $p[] = 'منبع: ' . ($url ? '<a href="' . esc_url($url) . '" target="_blank" rel="noopener nofollow">' . esc_html($source) . '</a>' : esc_html($source));
        return $p ? '<div class="avpr-cr">' . implode(' · ', $p) . '</div>' : '';
    }
    static function sc_video($a) {
        $a = shortcode_atts(['src' => '', 'title' => '', 'credit' => '', 'source' => '', 'source_url' => '', 'poster' => ''], $a);
        $src = trim($a['src']); $t = esc_attr($a['title'] ?: 'ویدیو');
        if ($src === '') return '';
        if (preg_match('#aparat\.com/(?:v/|video/video/embed/videohash/)([A-Za-z0-9]+)#', $src, $m)) {
            $player = '<iframe src="https://www.aparat.com/video/video/embed/videohash/' . esc_attr($m[1]) . '/vt/frame" title="' . $t . '" allowfullscreen loading="lazy"></iframe>';
        } elseif (preg_match('#(?:youtube\.com/(?:watch\?v=|embed/|shorts/)|youtu\.be/)([A-Za-z0-9_-]{6,})#', $src, $m)) {
            $player = '<iframe src="https://www.youtube-nocookie.com/embed/' . esc_attr($m[1]) . '" title="' . $t . '" allow="accelerometer; encrypted-media; gyroscope; picture-in-picture" allowfullscreen loading="lazy"></iframe>';
        } else {
            $player = '<video controls preload="metadata" playsinline' . ($a['poster'] ? ' poster="' . esc_url($a['poster']) . '"' : '') . '><source src="' . esc_url($src) . '"></video>';
        }
        return '<figure class="avpr-vid"><div class="fr">' . $player . '</div>' . self::credit_line($a['credit'], $a['source'], $a['source_url'], 'ویدیو') . '</figure>';
    }
    static function sc_gallery($a, $c = '') {
        $a = shortcode_atts(['title' => ''], $a);
        $rows = array_filter(array_map('trim', preg_split('/\r\n|\n|\r/u', wp_strip_all_tags((string) $c))));
        $out = []; foreach ($rows as $r) { $f = array_map('trim', explode('|', $r)); if (empty($f[0]) || !preg_match('#^https?://#', $f[0])) continue; $out[] = array_pad($f, 5, ''); }
        if (!$out) return '';
        $n = count($out); $h = '<div class="avpr-gal" dir="rtl">' . ($a['title'] !== '' ? '<h3>' . esc_html($a['title']) . '</h3>' : '') . '<div class="tr" tabindex="0">';
        foreach ($out as $i => $f) {
            $ps = strpos($f[0], 'plnspttrs.net') !== false;
            $h .= '<figure class="sl' . ($ps ? ' ps' : '') . '"><div class="im">' . ($ps ? '<a href="' . esc_url($f[4]) . '" target="_blank" rel="noopener nofollow">' : '') . '<img src="' . esc_url($f[0]) . '" alt="' . esc_attr($f[1] ?: $a['title']) . '" loading="' . ($i ? 'lazy' : 'eager') . '" referrerpolicy="no-referrer-when-downgrade">' . ($ps ? '</a>' : '') . '<span class="no">' . self::fa($i + 1) . ' / ' . self::fa($n) . '</span></div>'
                . '<figcaption>' . ($f[1] !== '' ? '<b>' . esc_html($f[1]) . '</b>' : '') . self::credit_line($f[2], $f[3], $f[4], 'عکس') . ($ps ? '<a class="big" href="' . esc_url($f[4]) . '" target="_blank" rel="noopener nofollow">نمایش عکس بزرگ در Planespotters ↗</a>' : '') . '</figcaption></figure>';
        }
        $h .= '</div>' . ($n > 1 ? '<button type="button" class="nv pv" aria-label="عکس قبلی">›</button><button type="button" class="nv nx" aria-label="عکس بعدی">‹</button><div class="dt">' . str_repeat('<i></i>', $n) . '</div>' : '') . '</div>';
        static $js = false;
        if (!$js && $n > 1) { $js = true; $h .= '<script>document.addEventListener("DOMContentLoaded",function(){document.querySelectorAll(".avpr-gal").forEach(function(g){var t=g.querySelector(".tr"),s=g.querySelectorAll(".sl"),d=g.querySelectorAll(".dt i");if(!d.length)return;function cur(){var w=t.clientWidth;return Math.round(Math.abs(t.scrollLeft)/w)}function go(i){i=(i+s.length)%s.length;s[i].scrollIntoView({behavior:"smooth",block:"nearest",inline:"start"})}function mark(){var c=cur();d.forEach(function(x,k){x.classList.toggle("on",k===c)})}t.addEventListener("scroll",function(){clearTimeout(t._m);t._m=setTimeout(mark,80)});g.querySelector(".nx").onclick=function(){go(cur()+1)};g.querySelector(".pv").onclick=function(){go(cur()-1)};d.forEach(function(x,k){x.onclick=function(){go(k)}});mark()})})</script>'; }
        return $h;
    }
    /* Commons photos of a slideshow come as raw GitHub URLs: copy them into the media library once */
    static function gal_sideload($id) {
        if (wp_is_post_revision($id)) return;
        $p = get_post($id); if (!$p || strpos($p->post_content, '[avpr_gallery') === false || strpos($p->post_content, 'raw.githubusercontent.com') === false) return;
        require_once ABSPATH . 'wp-admin/includes/media.php'; require_once ABSPATH . 'wp-admin/includes/file.php'; require_once ABSPATH . 'wp-admin/includes/image.php';
        $c = $p->post_content;
        if (preg_match_all('#https://raw\.githubusercontent\.com/femani67/avpr-feed/[^|\s\]]+\.(?:jpe?g|png)#i', $c, $m)) {
            foreach (array_unique($m[0]) as $u) { $n = media_sideload_image($u, $id, get_the_title($id), 'src'); if (!is_wp_error($n) && $n) $c = str_replace($u, $n, $c); }
        }
        if ($c !== $p->post_content) { remove_action('save_post_post', [__CLASS__, 'gal_sideload'], 20); wp_update_post(['ID' => $id, 'post_content' => $c]); add_action('save_post_post', [__CLASS__, 'gal_sideload'], 20); }
    }
    static function media_css() {
        if (is_admin()) return; ?>
<style id="avpr-media-css">
.avpr-vid{margin:24px 0}.avpr-vid .fr{position:relative;aspect-ratio:16/9;border-radius:20px;overflow:hidden;background:#0B1020;box-shadow:0 12px 30px rgba(15,26,79,.18)}.avpr-vid iframe,.avpr-vid video{position:absolute;inset:0;width:100%;height:100%;border:0;background:#000}
.avpr-cr{font-size:13px;color:#6E6E73;margin-top:8px;line-height:1.9}.avpr-cr a{color:#1A37B8!important}
.avpr-gal{position:relative;margin:26px 0;background:#0F1A4F;border-radius:22px;padding:14px;box-shadow:0 14px 32px rgba(15,26,79,.22)}.avpr-gal h3{color:#fff!important;font-size:17px!important;margin:4px 6px 12px!important}
.avpr-gal .tr{display:flex;overflow-x:auto;scroll-snap-type:x mandatory;scrollbar-width:none;border-radius:14px;gap:0}.avpr-gal .tr::-webkit-scrollbar{display:none}
.avpr-gal .sl{flex:0 0 100%;scroll-snap-align:start;margin:0}.avpr-gal .im{position:relative;aspect-ratio:3/2;background:#0B1020;border-radius:14px;overflow:hidden;display:grid;place-items:center}
.avpr-gal .im img{width:100%;height:100%;object-fit:cover;display:block}.avpr-gal .ps .im img{width:auto;height:auto;max-width:100%;max-height:100%;object-fit:contain;border-radius:10px}
.avpr-gal .no{position:absolute;top:10px;inset-inline-start:10px;background:rgba(0,0,0,.55);color:#fff;border-radius:999px;padding:1px 10px;font-size:12.5px}
.avpr-gal figcaption{padding:10px 6px 2px;color:#fff;line-height:1.9}.avpr-gal figcaption b{display:block;font-size:15px}.avpr-gal .avpr-cr{color:#B9C3E6}.avpr-gal .avpr-cr a,.avpr-gal .big{color:#9FD9DE!important}.avpr-gal .big{font-size:13px}
.avpr-gal .nv{position:absolute;top:calc(14px + 33%);width:44px;height:44px;border-radius:50%;border:0;background:rgba(255,255,255,.92);color:#0F1A4F;font-size:26px;line-height:1;cursor:pointer;box-shadow:0 6px 16px rgba(0,0,0,.25);transform:translateY(-50%)}.avpr-gal .pv{right:22px}.avpr-gal .nx{left:22px}
.avpr-gal .dt{display:flex;justify-content:center;gap:6px;padding-top:8px}.avpr-gal .dt i{width:8px;height:8px;border-radius:50%;background:rgba(255,255,255,.35);cursor:pointer;transition:width .2s}.avpr-gal .dt i.on{width:22px;border-radius:4px;background:#2FAFB8}
@media(max-width:600px){.avpr-gal{padding:8px;border-radius:16px}.avpr-gal .nv{width:36px;height:36px;font-size:22px}}
</style>
<?php }
    static function tv_strip() {
        if (is_admin() || is_page('avpr-tv')) return; ?>
<template id="avpr-tv-strip"><div class="tv-strip"><div class="container"><a class="tv-main" href="<?php echo esc_url(home_url('/avpr-tv/')); ?>"><span class="tv-logo"><svg viewBox="0 0 24 24" width="26" height="26" fill="currentColor" aria-hidden="true"><path d="M8 5.5v13l11-6.5z"/></svg></span><span><b><bdi dir="ltr">AVPR TV</bdi> <em>تلویزیون اینترنتی AVPR</em></b><small>گفت‌وگو، مصاحبه و ویدیوهای آموزشی روابط عمومی هوانوردی</small></span></a><a class="tv-go" href="<?php echo esc_url(home_url('/avpr-tv/')); ?>"><span class="dot"></span>تماشا کنید</a></div></div></template>
<style>.tv-strip{padding:8px 0 4px}.tv-strip>.container{display:flex;align-items:center;justify-content:space-between;gap:14px;flex-wrap:wrap;background:linear-gradient(135deg,#D3122A 0%,#A3164A 55%,#5E0A26 100%);border-radius:20px;padding:12px 16px;box-shadow:0 10px 24px rgba(163,22,74,.25);position:relative;overflow:hidden}
.tv-strip>.container:after{content:"";position:absolute;inset-inline-end:-40px;top:-60px;width:220px;height:220px;border-radius:50%;background:radial-gradient(circle,rgba(255,255,255,.18),transparent 70%);pointer-events:none}
.tv-main{display:flex;align-items:center;gap:12px;color:#fff!important;text-decoration:none!important;position:relative;z-index:1}.tv-logo{width:44px;height:44px;border-radius:12px;background:#fff;color:#C8102E;display:grid;place-items:center;box-shadow:0 0 0 5px rgba(255,255,255,.15)}
.tv-main>span:last-child{display:flex;flex-direction:column;line-height:1.6}.tv-main b{font-size:16px;font-weight:900}.tv-main b bdi{letter-spacing:.5px}.tv-main em{font-style:normal;font-weight:700;opacity:.9;font-size:14px}.tv-main small{font-size:12.5px;color:rgba(255,255,255,.8)}
.tv-go{position:relative;z-index:1;display:inline-flex;align-items:center;gap:8px;height:44px;padding:0 20px;border-radius:12px;background:#fff;color:#A3164A!important;font-weight:800;text-decoration:none!important;transition:transform .15s}.tv-go:hover{transform:translateY(-2px)}
.tv-go .dot{display:inline-block;flex:none;width:9px;height:9px;border-radius:50%;background:#D3122A;box-shadow:0 0 0 0 rgba(211,18,42,.6);animation:tvp 1.6s infinite}@keyframes tvp{70%{box-shadow:0 0 0 8px rgba(211,18,42,0)}100%{box-shadow:0 0 0 0 rgba(211,18,42,0)}}
@media(max-width:768px){.tv-strip>.container{border-radius:16px;margin:0 10px;width:auto}.tv-go{width:100%;justify-content:center}}@media(prefers-reduced-motion:reduce){.tv-go .dot{animation:none}}</style>
<script>(function(){var t=document.getElementById('avpr-tv-strip');if(!t)return;var n=t.content.firstElementChild.cloneNode(true);function put(){var a=document.querySelector('.fka-strip')||document.querySelector('header.header__comfort');if(a)a.insertAdjacentElement('afterend',n)}if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',put);else put();})();</script>
<?php }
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
AVPR_Site_Kit::init();
