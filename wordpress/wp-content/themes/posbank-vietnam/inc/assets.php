<?php
/**
 * Enqueue original POSBANK vendor assets and modular theme CSS / JS.
 */

if (!defined('ABSPATH')) {
    exit;
}

add_action('wp_enqueue_scripts', function () {
    // 1. Google Fonts (Vietnamese diacritics + display numerals)
    wp_enqueue_style(
        'pb-google-fonts',
        'https://fonts.googleapis.com/css2?family=Barlow+Semi+Condensed:wght@500;600;700&family=Be+Vietnam+Pro:ital,wght@0,300;0,400;0,500;0,600;0,700;1,400&display=swap',
        [],
        null
    );

    // 2. Original POSBANK Vendor Stylesheets (1:1 visual parity)
    wp_enqueue_style('pb-orig-swiper', PB_THEME_URI . '/assets/orig/css/swiper.css', [], PB_THEME_VERSION);
    wp_enqueue_style('pb-orig-common', PB_THEME_URI . '/assets/orig/css/common.css', ['pb-orig-swiper'], PB_THEME_VERSION);
    wp_enqueue_style('pb-orig-custom', PB_THEME_URI . '/assets/orig/css/custom.css', ['pb-orig-common'], PB_THEME_VERSION);
    wp_enqueue_style('pb-orig-default', PB_THEME_URI . '/assets/orig/css/default.css', ['pb-orig-custom'], PB_THEME_VERSION);

    // 3. Modular Theme Stylesheets
    wp_enqueue_style('pb-css-base', PB_THEME_URI . '/assets/css/base.css', ['pb-google-fonts', 'pb-orig-default'], PB_THEME_VERSION);
    wp_enqueue_style('pb-css-header', PB_THEME_URI . '/assets/css/header.css', ['pb-css-base'], PB_THEME_VERSION);
    wp_enqueue_style('pb-css-footer', PB_THEME_URI . '/assets/css/footer.css', ['pb-css-base'], PB_THEME_VERSION);
    wp_enqueue_style('pb-css-pages', PB_THEME_URI . '/assets/css/pages.css', ['pb-css-base'], PB_THEME_VERSION);
    wp_enqueue_style('pb-css-forms', PB_THEME_URI . '/assets/css/forms.css', ['pb-css-base'], PB_THEME_VERSION);

    // 4. Original POSBANK Vendor Scripts + Theme Script
    wp_enqueue_script('pb-orig-ui', PB_THEME_URI . '/assets/orig/js/ui.js', [], PB_THEME_VERSION, true);
    wp_enqueue_script('pb-orig-swiper', PB_THEME_URI . '/assets/orig/js/swiper.js', ['pb-orig-ui'], PB_THEME_VERSION, true);
    wp_enqueue_script('pb-orig-common', PB_THEME_URI . '/assets/orig/js/common.js', ['pb-orig-swiper'], PB_THEME_VERSION, true);
    wp_enqueue_script('pb-orig-custom', PB_THEME_URI . '/assets/orig/js/custom.js', ['pb-orig-common'], PB_THEME_VERSION, true);
    wp_enqueue_script('pb-main', PB_THEME_URI . '/assets/js/main.js', ['pb-orig-custom'], PB_THEME_VERSION, true);

    wp_localize_script('pb-main', 'POSBANK_VN', [
        'ajaxUrl'   => admin_url('admin-ajax.php'),
        'nonce'     => wp_create_nonce('pb_inquiry_nonce'),
        'homeUrl'   => home_url('/'),
        'searchUrl' => home_url('/?s='),
    ]);
});
