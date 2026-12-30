<?php
/**
 * Widgets with the same id_base as FarsiNews, so the instances already saved
 * in the database (for example ads_widget-3, the Faakhte ad) keep rendering.
 */
if (!defined('ABSPATH')) exit;

abstract class AVPR_List_Widget extends WP_Widget {
    protected $defaults = ['title' => '', 'number' => 5, 'image' => '', 'card' => '', 'category' => '', 'link' => ''];

    protected function list_posts(WP_Query $q, $instance) {
        $thumbs = !empty($instance['image']);
        echo '<ul class="wlist' . ($thumbs ? ' wlist--thumbs' : '') . '">';
        $i = 0;
        while ($q->have_posts()) { $q->the_post(); $i++;
            echo '<li><a href="' . esc_url(get_permalink()) . '">';
            if ($thumbs) {
                echo '<span class="wlist__img">' . avpr_thumb('mini_image') . '</span>';
            } else {
                echo '<span class="wlist__n">' . esc_html(avpr_fa_num($i)) . '</span>';
            }
            echo '<span class="wlist__t">' . esc_html(get_the_title()) . '</span></a></li>';
        }
        echo '</ul>';
        wp_reset_postdata();
    }

    public function update($new, $old) {
        $o = [];
        foreach ($this->defaults as $k => $d) {
            $o[$k] = isset($new[$k]) ? sanitize_text_field($new[$k]) : '';
        }
        if (isset($new['link'])) $o['link'] = esc_url_raw($new['link']);
        if (isset($new['image']) && filter_var($new['image'], FILTER_VALIDATE_URL)) $o['image'] = esc_url_raw($new['image']);
        return $o;
    }

    protected function field($instance, $key, $label, $type = 'text') {
        $id = $this->get_field_id($key); $name = $this->get_field_name($key);
        $v = $instance[$key] ?? '';
        echo '<p><label for="' . esc_attr($id) . '">' . esc_html($label) . '</label> ';
        if ($type === 'checkbox') {
            echo '<input type="checkbox" id="' . esc_attr($id) . '" name="' . esc_attr($name) . '" ' . checked($v, 'on', false) . '>';
        } else {
            echo '<input class="widefat" type="' . esc_attr($type) . '" id="' . esc_attr($id) . '" name="' . esc_attr($name) . '" value="' . esc_attr($v) . '">';
        }
        echo '</p>';
    }

    protected function open($args, $instance) {
        echo $args['before_widget'];
        $title = apply_filters('widget_title', $instance['title'] ?? '');
        if ($title !== '') echo $args['before_title'] . esc_html($title) . $args['after_title'];
    }
}

class ads_widget extends AVPR_List_Widget {
    function __construct() { parent::__construct('ads_widget', 'ویجت تبلیغات', ['description' => 'بنر تصویری با لینک']); }
    public function widget($args, $instance) {
        $instance = wp_parse_args((array) $instance, $this->defaults);
        if (empty($instance['image'])) return;
        echo $args['before_widget'];
        echo '<a class="ad-banner" href="' . esc_url($instance['link']) . '"><img src="' . esc_url($instance['image']) . '" alt="' . esc_attr($instance['title'] ?: 'تبلیغ') . '" loading="lazy"></a>';
        echo $args['after_widget'];
    }
    public function form($instance) {
        $instance = wp_parse_args((array) $instance, $this->defaults);
        $this->field($instance, 'link', 'لینک تبلیغ:', 'url');
        $this->field($instance, 'image', 'نشانی تصویر بنر:', 'url');
    }
}

class top_post_widget extends AVPR_List_Widget {
    function __construct() { parent::__construct('top_post_widget', 'پربازدیدترین مطالب', ['description' => 'بر اساس شمار بازدید']); }
    public function widget($args, $instance) {
        $instance = wp_parse_args((array) $instance, $this->defaults);
        $q = new WP_Query(['posts_per_page' => max(1, (int) $instance['number']), 'meta_key' => 'my_post_viewed', 'orderby' => 'meta_value_num', 'order' => 'DESC', 'ignore_sticky_posts' => true, 'no_found_rows' => true, 'date_query' => [['after' => '60 days ago']]]);
        if (!$q->have_posts()) $q = new WP_Query(['posts_per_page' => max(1, (int) $instance['number']), 'meta_key' => 'my_post_viewed', 'orderby' => 'meta_value_num', 'order' => 'DESC', 'ignore_sticky_posts' => true, 'no_found_rows' => true]);
        $this->open($args, $instance); $this->list_posts($q, $instance); echo $args['after_widget'];
    }
    public function form($instance) { $instance = wp_parse_args((array) $instance, $this->defaults); $this->field($instance, 'title', 'عنوان:'); $this->field($instance, 'number', 'تعداد:', 'number'); $this->field($instance, 'image', 'با تصویر', 'checkbox'); }
}

class random_widget extends AVPR_List_Widget {
    function __construct() { parent::__construct('random_widget', 'مطالب تصادفی', ['description' => 'چند مطلب به انتخاب تصادفی']); }
    public function widget($args, $instance) {
        $instance = wp_parse_args((array) $instance, $this->defaults);
        $q = new WP_Query(['posts_per_page' => max(1, (int) $instance['number']), 'orderby' => 'rand', 'ignore_sticky_posts' => true, 'no_found_rows' => true]);
        $this->open($args, $instance); $this->list_posts($q, $instance); echo $args['after_widget'];
    }
    public function form($instance) { $instance = wp_parse_args((array) $instance, $this->defaults); $this->field($instance, 'title', 'عنوان:'); $this->field($instance, 'number', 'تعداد:', 'number'); $this->field($instance, 'image', 'با تصویر', 'checkbox'); }
}

class post_cat extends AVPR_List_Widget {
    function __construct() { parent::__construct('post_cat', 'مطالب یک دسته', ['description' => 'تازه‌ترین مطالب یک دسته']); }
    public function widget($args, $instance) {
        $instance = wp_parse_args((array) $instance, $this->defaults);
        $q = new WP_Query(['posts_per_page' => max(1, (int) $instance['number']), 'cat' => (int) $instance['category'], 'ignore_sticky_posts' => true, 'no_found_rows' => true]);
        $this->open($args, $instance); $this->list_posts($q, $instance); echo $args['after_widget'];
    }
    public function form($instance) {
        $instance = wp_parse_args((array) $instance, $this->defaults);
        $this->field($instance, 'title', 'عنوان:'); $this->field($instance, 'number', 'تعداد:', 'number'); $this->field($instance, 'image', 'با تصویر', 'checkbox');
        echo '<p><label>دسته: '; wp_dropdown_categories(['name' => $this->get_field_name('category'), 'selected' => (int) $instance['category'], 'hide_empty' => 0, 'class' => 'widefat']); echo '</label></p>';
    }
}

class register_most_commented_posts extends AVPR_List_Widget {
    function __construct() { parent::__construct('most_commented_posts', 'پربحث‌ترین مطالب', ['description' => 'بیشترین دیدگاه']); }
    public function widget($args, $instance) {
        $instance = wp_parse_args((array) $instance, $this->defaults);
        $q = new WP_Query(['posts_per_page' => max(1, (int) $instance['number']), 'orderby' => 'comment_count', 'ignore_sticky_posts' => true, 'no_found_rows' => true]);
        $this->open($args, $instance); $this->list_posts($q, $instance); echo $args['after_widget'];
    }
    public function form($instance) { $instance = wp_parse_args((array) $instance, $this->defaults); $this->field($instance, 'title', 'عنوان:'); $this->field($instance, 'number', 'تعداد:', 'number'); }
}

add_action('widgets_init', function () {
    foreach (['ads_widget', 'top_post_widget', 'random_widget', 'post_cat', 'register_most_commented_posts'] as $c) register_widget($c);
});
