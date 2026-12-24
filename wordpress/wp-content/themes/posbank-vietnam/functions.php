<?php
/**
 * POSBANK Việt Nam (Multimex) Theme Bootstrap.
 */

if (!defined('ABSPATH')) {
    exit;
}

define('PB_THEME_VERSION', '2.4.2');
define('PB_THEME_DIR', get_template_directory());
define('PB_THEME_URI', get_template_directory_uri());

require_once PB_THEME_DIR . '/inc/setup.php';
require_once PB_THEME_DIR . '/inc/assets.php';
require_once PB_THEME_DIR . '/inc/data.php';
require_once PB_THEME_DIR . '/inc/helpers.php';
