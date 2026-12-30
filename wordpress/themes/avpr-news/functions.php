<?php
/**
 * AVPR News theme bootstrap.
 *
 * Nothing in this theme is encoded. Plain PHP only, so a change of the
 * server's ionCube loader can never take the site down again.
 */
if (!defined('ABSPATH')) exit;

define('AVPR_THEME_VER', '0.1.0');
define('AVPR_THEME_DIR', get_template_directory());
define('AVPR_THEME_URI', get_template_directory_uri());

require AVPR_THEME_DIR . '/inc/setup.php';
require AVPR_THEME_DIR . '/inc/compat.php';
require AVPR_THEME_DIR . '/inc/helpers.php';
require AVPR_THEME_DIR . '/inc/queries.php';
require AVPR_THEME_DIR . '/inc/customizer.php';
require AVPR_THEME_DIR . '/inc/widgets.php';
