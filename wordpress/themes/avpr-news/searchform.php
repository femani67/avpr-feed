<form role="search" method="get" class="search-form" action="<?php echo esc_url(home_url('/')); ?>">
  <label class="sr-only" for="s-<?php echo esc_attr($uid = wp_unique_id()); ?>">جست‌وجو</label>
  <input type="search" id="s-<?php echo esc_attr($uid); ?>" name="s" value="<?php echo esc_attr(get_search_query()); ?>" placeholder="جست‌وجو در خبرها…" required>
  <button type="submit" aria-label="جست‌وجو"><i class="bi bi-search"></i></button>
</form>
