<?php
/* AVPR: myaccount/downloads.php with a friendly empty state */
if (!defined('ABSPATH')) exit;
$downloads = WC()->customer->get_downloadable_products();
$has_downloads = (bool) $downloads;
do_action('woocommerce_before_account_downloads', $has_downloads);
if ($has_downloads) {
	usort($downloads, function ($a, $b) { return (int) $b['order_id'] - (int) $a['order_id']; });
	do_action('woocommerce_before_available_downloads');
	do_action('woocommerce_available_downloads', $downloads);
	do_action('woocommerce_after_available_downloads');
} else { ?>
<div class="avpr-empty"><?php echo avpr_acc_icon('downloads', 30); ?><br><b>هنوز فایلی خریداری نکرده‌اید</b><br>جزوه‌های آموزشی و نسخهٔ PDF تقویم فاخته بعد از پرداخت همین‌جا می‌آیند و هر وقت خواستید دوباره دانلودشان می‌کنید.<br><br><a class="avpr-btn sm" href="<?php echo esc_url(wc_get_page_permalink('shop')); ?>">دیدن محصولات</a></div>
<?php }
do_action('woocommerce_after_account_downloads', $has_downloads);
