<?php
if (!defined('ABSPATH')) exit;

add_action('customize_register', function (WP_Customize_Manager $c) {
    $c->add_section('avpr_home', ['title' => 'صفحهٔ اول AVPR', 'priority' => 30, 'description' => 'شناسهٔ دسته‌ها با کاما جدا شود. خالی بگذارید تا مقدار پیش‌فرض بماند.']);
    $fields = [
        'slider_cats' => ['دسته‌های اسلایدر (شناسه)', 'text'],
        'slider_days' => ['تازگی اسلایدر (روز)', 'number'],
        'video_cat'   => ['دستهٔ ویدیو (شناسه)', 'number'],
        'iv_cat'      => ['دستهٔ گفت‌وگو و یادداشت (شناسه)', 'number'],
        'faces_cat'   => ['دستهٔ چهره‌ها (شناسه)', 'number'],
        'tv_cat'      => ['دستهٔ AVPR TV (شناسه)', 'number'],
        'home_blocks' => ['بخش‌های دسته‌ای صفحهٔ اول (نامک یا شناسه، به ترتیب)', 'text'],
        'ticker'      => ['نوار سرخط خبرها', 'checkbox'],
    ];
    foreach ($fields as $k => [$label, $type]) {
        $c->add_setting('avpr_' . $k, ['default' => '', 'sanitize_callback' => $type === 'checkbox' ? fn($v) => $v ? 1 : 0 : 'sanitize_text_field']);
        $c->add_control('avpr_' . $k, ['label' => $label, 'section' => 'avpr_home', 'type' => $type]);
    }
});
