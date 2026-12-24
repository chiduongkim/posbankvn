<?php
/**
 * Plugin Name: POSBANK Việt Nam - Quản trị Sản phẩm & Liên hệ (Multimex)
 * Description: Hệ thống quản trị danh mục sản phẩm POSBANK, Case Study, FAQ và quản lý Liên hệ báo giá / Kỹ thuật có CAPTCHA & chống spam.
 * Version: 1.2.0
 * Author: Multimex Vietnam Digital Team
 * Text Domain: posbank-vn
 */

if (!defined('ABSPATH')) {
    exit;
}

define('PB_CATALOG_VERSION', '1.2.0');
define('PB_CATALOG_PATH', plugin_dir_path(__FILE__));
define('PB_CATALOG_URL', plugin_dir_url(__FILE__));

require_once PB_CATALOG_PATH . 'inc/config.php';
require_once PB_CATALOG_PATH . 'inc/spec-i18n.php';
require_once PB_CATALOG_PATH . 'inc/post-types.php';
require_once PB_CATALOG_PATH . 'inc/inquiry-handler.php';
require_once PB_CATALOG_PATH . 'inc/admin-metaboxes.php';
require_once PB_CATALOG_PATH . 'inc/admin-settings.php';
