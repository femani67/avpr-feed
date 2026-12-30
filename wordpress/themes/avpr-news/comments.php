<?php if (post_password_required()) return; ?>
<section class="comments" id="comments" aria-labelledby="comments-h">
  <?php if (have_comments()) : ?>
    <h2 class="sec-title" id="comments-h"><span><?php echo esc_html(avpr_fa_num(get_comments_number())); ?> دیدگاه</span></h2>
    <ol class="comment-list"><?php wp_list_comments(['style' => 'ol', 'short_ping' => true, 'avatar_size' => 44]); ?></ol>
    <?php the_comments_pagination(); ?>
  <?php else : ?>
    <h2 class="sec-title" id="comments-h"><span>دیدگاه شما</span></h2>
  <?php endif; ?>
  <?php comment_form(['title_reply' => 'دیدگاه بنویسید', 'label_submit' => 'ارسال دیدگاه', 'comment_notes_before' => '<p class="comment-notes">نشانی ایمیل شما منتشر نمی‌شود.</p>']); ?>
</section>
