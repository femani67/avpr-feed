<?php
/* AVPR account dashboard (replaces myaccount/dashboard.php) */
if (!defined('ABSPATH')) exit;
$u = avpr_acc_user();
$orders = wc_get_customer_order_count($u['id']);
$dl = wc_get_customer_available_downloads($u['id']);
usort($dl, function ($a, $b) { return (int) $b['order_id'] - (int) $a['order_id']; });
$last = wc_get_orders(['customer_id' => $u['id'], 'limit' => 1, 'orderby' => 'date', 'order' => 'DESC']);
$last = $last ? $last[0] : null;
?>
<div class="avpr-dash">
	<div class="avpr-hero"><div><h2>سلام، <?php echo esc_html($u['name']); ?></h2><p>سفارش‌ها، فایل‌های خریداری‌شده و اطلاعات حسابتان همه اینجاست.</p></div>
		<div class="acts"><a class="p" href="<?php echo esc_url(wc_get_account_endpoint_url('downloads')); ?>"><?php echo avpr_acc_icon('downloads', 18); ?>فایل‌های من</a><a class="g" href="<?php echo esc_url(wc_get_page_permalink('shop')); ?>"><?php echo avpr_acc_icon('store', 18); ?>فروشگاه</a></div></div>
	<div class="avpr-stats">
		<a class="avpr-stat c1" href="<?php echo esc_url(wc_get_account_endpoint_url('orders')); ?>"><span class="bub"><?php echo avpr_acc_icon('orders', 22); ?></span><b><?php echo avpr_acc_fa($orders); ?></b><span>سفارش</span></a>
		<a class="avpr-stat c2" href="<?php echo esc_url(wc_get_account_endpoint_url('downloads')); ?>"><span class="bub"><?php echo avpr_acc_icon('downloads', 22); ?></span><b><?php echo avpr_acc_fa(count($dl)); ?></b><span>فایل آمادهٔ دانلود</span></a>
		<?php if ($last) : ?>
		<a class="avpr-stat c3" href="<?php echo esc_url($last->get_view_order_url()); ?>"><span class="bub"><?php echo avpr_acc_icon('bag', 22); ?></span><b style="font-size:18px"><?php echo esc_html(wc_get_order_status_name($last->get_status())); ?></b><span>آخرین سفارش، شمارهٔ <?php echo avpr_acc_fa($last->get_order_number()); ?></span></a>
		<?php else : ?>
		<a class="avpr-stat c3" href="<?php echo esc_url(wc_get_page_permalink('shop')); ?>"><span class="bub"><?php echo avpr_acc_icon('store', 22); ?></span><b style="font-size:18px">فروشگاه</b><span>جزوه‌ها و تقویم فاخته</span></a>
		<?php endif; ?>
	</div>

	<div class="avpr-sec"><h3>فایل‌های من</h3><?php if ($dl) : ?><a href="<?php echo esc_url(wc_get_account_endpoint_url('downloads')); ?>">همهٔ فایل‌ها ←</a><?php endif; ?></div>
	<?php if ($dl) : ?>
	<div class="avpr-files">
		<?php foreach (array_slice($dl, 0, 4) as $d) : $o = wc_get_order($d['order_id']); ?>
		<div class="avpr-file"><span class="ic"><?php echo avpr_acc_icon('file', 22); ?></span><div class="tx"><b><?php echo esc_html(avpr_acc_fa($d['product_name'])); ?></b><small><?php echo esc_html(avpr_acc_fa($d['download_name'])); ?><?php if ($o) echo ' · خرید ' . esc_html(avpr_acc_fa(wc_format_datetime($o->get_date_paid() ?: $o->get_date_created()))); ?></small></div><a class="avpr-btn sm" href="<?php echo esc_url($d['download_url']); ?>"><?php echo avpr_acc_icon('downloads', 18); ?>دانلود</a></div>
		<?php endforeach; ?>
	</div>
	<?php else : ?>
	<div class="avpr-empty">هنوز فایلی نخریده‌اید. جزوه‌ها و نسخهٔ PDF تقویم فاخته بعد از خرید همین‌جا برای دانلود می‌آیند.<br><br><a class="avpr-btn sm" href="<?php echo esc_url(wc_get_page_permalink('shop')); ?>">دیدن محصولات</a></div>
	<?php endif; ?>

	<div class="avpr-sec"><h3>دسترسی سریع</h3></div>
	<div class="avpr-tiles">
		<?php foreach (['orders' => 'سفارش‌های من', 'downloads' => 'فایل‌های من', 'edit-account' => 'اطلاعات حساب', 'avpr-settings' => 'تنظیمات و امنیت', 'edit-address' => 'آدرس‌ها'] as $k => $l) : ?>
		<a class="avpr-tile" href="<?php echo esc_url(wc_get_account_endpoint_url($k)); ?>"><span class="bub"><?php echo avpr_acc_icon($k); ?></span><?php echo esc_html($l); ?></a>
		<?php endforeach; ?>
		<a class="avpr-tile" href="<?php echo esc_url(wc_get_page_permalink('shop')); ?>"><span class="bub"><?php echo avpr_acc_icon('store'); ?></span>فروشگاه</a>
	</div>
</div>
