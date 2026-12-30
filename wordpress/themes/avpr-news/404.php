<?php get_header(); ?>
<main id="main" class="wrap notfound">
  <p class="notfound__code" aria-hidden="true">۴۰۴</p>
  <h1>این صفحه پیدا نشد</h1>
  <p>ممکن است نشانی اشتباه باشد یا مطلب جابه‌جا شده باشد. از جست‌وجو استفاده کنید یا به صفحهٔ اول بروید.</p>
  <?php get_search_form(); ?>
  <p><a class="btn" href="<?php echo esc_url(home_url('/')); ?>"><i class="bi bi-house"></i> صفحهٔ اول</a></p>
</main>
<?php get_footer();
