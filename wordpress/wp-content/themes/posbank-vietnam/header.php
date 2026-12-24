<?php
/**
 * Site Header Template (header.php).
 */

if (!defined('ABSPATH')) {
    exit;
}

$cats     = pb_get_categories_config();
$keywords = pb_get_search_keywords();
$is_home  = is_front_page();
$req_uri  = $_SERVER['REQUEST_URI'] ?? '/';

$is_product_section = is_post_type_archive('pb_product') || is_tax('pb_category') || is_singular('pb_product');
$is_company_section = strpos($req_uri, '/gioi-thieu') !== false
    || strpos($req_uri, '/chung-nhan') !== false
    || strpos($req_uri, '/nang-luc-san-xuat') !== false
    || strpos($req_uri, '/phan-phoi-tai-viet-nam') !== false;
$is_support_section = strpos($req_uri, '/trung-tam-tai-ve') !== false
    || strpos($req_uri, '/ho-tro-ky-thuat') !== false
    || strpos($req_uri, '/cau-hoi-thuong-gap') !== false;
$is_news_section    = strpos($req_uri, '/tin-tuc') !== false
    || is_post_type_archive('pb_case')
    || is_singular('pb_case')
    || (is_single() && get_post_type() === 'post');
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="format-detection" content="telephone=no">
    <link rel="apple-touch-icon" sizes="180x180" href="<?php echo esc_url(pb_asset('https://posbank.com/favicon/apple-touch-icon.png')); ?>">
    <link rel="icon" type="image/png" sizes="32x32" href="<?php echo esc_url(pb_asset('https://posbank.com/favicon/favicon-32x32.png')); ?>">
    <link rel="icon" type="image/png" sizes="16x16" href="<?php echo esc_url(pb_asset('https://posbank.com/favicon/favicon-16x16.png')); ?>">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div class="wrapper <?php echo $is_home ? 'home' : ''; ?>">
<header class="pb-refined-header">
    <!-- Topbar -->
    <div class="topbar">
        <div class="topbar-inner-flex">
            <div class="topbar-mmx-txt">
                <a href="<?php echo esc_url(home_url('/phan-phoi-tai-viet-nam/')); ?>">
                    POSBANK Việt Nam &nbsp;·&nbsp; Đại lý phân phối chính thức: <strong>Multimex</strong>
                </a>
            </div>
            <ul class="mem-link-wrap">
                <li>
                    <a href="<?php echo esc_url(admin_url()); ?>" class="btn-login">
                        <img src="<?php echo esc_url(pb_asset('https://cdn.posbank.com/assets/image/ico/ico-mem-list01.png')); ?>" alt="">
                        <span>Đăng nhập</span>
                    </a>
                </li>
                <li>
                    <a href="javascript:void(0)">
                        <img src="<?php echo esc_url(pb_asset('https://cdn.posbank.com/assets/image/ico/ico-mem-list03.png')); ?>" alt="">
                        <span>Tiếng Việt</span>
                    </a>
                </li>
            </ul>
        </div>
    </div>

    <!-- Main Navigation Bar (#relabar) -->
    <div id="relabar" class="<?php echo $is_home ? 'home' : ''; ?>">
        <h1 class="pb-header-logo">
            <a href="<?php echo esc_url(home_url('/')); ?>" aria-label="POSBANK">
                <img src="<?php echo esc_url(pb_asset('https://cdn.posbank.com/assets/image/etc/etc-logo.png')); ?>" alt="POSBANK">
            </a>
        </h1>

        <ul class="gnb-list <?php echo $is_home ? 'home' : ''; ?>">
            <li class="product_menu <?php echo $is_product_section ? 'is-active' : ''; ?>">
                <a href="<?php echo esc_url(home_url('/tat-ca-san-pham/')); ?>">Sản phẩm</a>
                <ul class="product_dept">
                    <?php foreach ($cats as $c): ?>
                        <li>
                            <a class="no-translate" translate="no" href="<?php echo esc_url(home_url('/danh-muc-san-pham/' . $c['slug'] . '/')); ?>">
                                <?php echo esc_html($c['name']); ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                    <li class="pb-dept-all">
                        <a href="<?php echo esc_url(home_url('/tat-ca-san-pham/')); ?>">Tất cả sản phẩm →</a>
                    </li>
                </ul>
            </li>
            <li class="<?php echo strpos($req_uri, '/giai-phap-iot') !== false ? 'is-active' : ''; ?>">
                <a href="<?php echo esc_url(home_url('/giai-phap-iot/')); ?>" translate="no">IoT</a>
            </li>
            <li class="<?php echo strpos($req_uri, '/oem-odm') !== false ? 'is-active' : ''; ?>">
                <a href="<?php echo esc_url(home_url('/oem-odm/')); ?>" translate="no">OEM·ODM</a>
            </li>
            <li class="<?php echo strpos($req_uri, '/giai-phap-mdm') !== false ? 'is-active' : ''; ?>">
                <a href="<?php echo esc_url(home_url('/giai-phap-mdm/')); ?>" translate="no">MDM</a>
            </li>
            <li class="product_menu <?php echo $is_company_section ? 'is-active' : ''; ?>">
                <a href="<?php echo esc_url(home_url('/gioi-thieu/')); ?>">Giới thiệu</a>
                <ul class="product_dept">
                    <li><a href="<?php echo esc_url(home_url('/gioi-thieu/')); ?>">Tổng quan</a></li>
                    <li><a href="<?php echo esc_url(home_url('/chung-nhan/')); ?>">Chứng nhận</a></li>
                    <li><a href="<?php echo esc_url(home_url('/nang-luc-san-xuat/')); ?>">Lĩnh vực kinh doanh</a></li>
                    <li><a href="<?php echo esc_url(home_url('/phan-phoi-tai-viet-nam/')); ?>">Phân phối tại Việt Nam</a></li>
                </ul>
            </li>
            <li class="product_menu <?php echo $is_support_section ? 'is-active' : ''; ?>">
                <a href="<?php echo esc_url(home_url('/ho-tro-ky-thuat/')); ?>">Hỗ trợ</a>
                <ul class="product_dept">
                    <li><a href="<?php echo esc_url(home_url('/trung-tam-tai-ve/')); ?>">Trung tâm tải về</a></li>
                    <li><a href="<?php echo esc_url(home_url('/ho-tro-ky-thuat/')); ?>">Hỗ trợ kỹ thuật</a></li>
                    <li><a href="<?php echo esc_url(home_url('/cau-hoi-thuong-gap/')); ?>">FAQ</a></li>
                </ul>
            </li>
            <li class="product_menu <?php echo $is_news_section ? 'is-active' : ''; ?>">
                <a href="<?php echo esc_url(home_url('/tin-tuc/')); ?>">Tin tức &amp; Hoạt động</a>
                <ul class="product_dept">
                    <li><a href="<?php echo esc_url(home_url('/tin-tuc/')); ?>">Tin tức &amp; Hoạt động</a></li>
                    <li><a href="<?php echo esc_url(home_url('/du-an/')); ?>" translate="no">Case Study</a></li>
                </ul>
            </li>
            <li class="product_menu <?php echo strpos($req_uri, '/lien-he') !== false ? 'is-active' : ''; ?>">
                <a href="<?php echo esc_url(home_url('/lien-he/')); ?>">Liên hệ</a>
                <ul class="product_dept">
                    <li><a href="<?php echo esc_url(home_url('/lien-he/')); ?>">Liên hệ báo giá</a></li>
                    <li><a href="<?php echo esc_url(home_url('/lien-he-ky-thuat/')); ?>">Liên hệ kỹ thuật</a></li>
                </ul>
            </li>
        </ul>

        <div class="pb-header-right">
            <button type="button" class="pb-search-trigger" id="pb-open-search" aria-label="Tìm kiếm sản phẩm" title="Tìm kiếm sản phẩm">
                <svg width="18" height="18" viewBox="0 0 16 16" fill="currentColor">
                    <path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85zm-5.242 1.156a5 5 0 1 1 0-10 5 5 0 0 1 0 10z"/>
                </svg>
            </button>
            <a href="javascript:void(0)" class="btn-total-nav" aria-label="Menu di động">
                <span></span>
                <span></span>
                <span></span>
            </a>
        </div>
    </div>

    <!-- Search Modal -->
    <div class="pb-search-overlay" id="pb-search-overlay">
        <div class="pb-search-dialog">
            <div class="pb-search-top">
                <strong>Tìm kiếm sản phẩm POSBANK</strong>
                <button type="button" id="pb-close-search" aria-label="Đóng">✕</button>
            </div>
            <form role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>" class="pb-search-bar">
                <input type="search" name="s" placeholder="Nhập tên model (VD: APEXA, FORGED, BIGPOS, KDS...)" value="<?php echo esc_attr(get_search_query()); ?>">
                <button type="submit">Tìm kiếm</button>
            </form>
            <div class="pb-search-keywords">
                <span>Từ khóa phổ biến:</span>
                <?php foreach ($keywords as $kw): ?>
                    <a href="<?php echo esc_url(home_url('/?s=' . rawurlencode($kw))); ?>" translate="no"><?php echo esc_html($kw); ?></a>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <!-- Mobile Menu Drawer -->
    <div class="mob-menu-wrap">
        <div class="wrela">
            <div class="mob-header">
                <h1>
                    <a href="<?php echo esc_url(home_url('/')); ?>">
                        <img src="<?php echo esc_url(pb_asset('https://cdn.posbank.com/assets/image/etc/etc-logo.png')); ?>" alt="POSBANK" class="pb-mob-logo">
                    </a>
                </h1>
                <div class="mob-side">
                    <a href="javascript:void(0)" class="btn-mob-close"><i class="el-icon-close"></i></a>
                </div>
            </div>
            <div class="mob-cont">
                <ul class="dep03-list mob-sb-ico-list pb-mob-ico-visible">
                    <?php foreach ($cats as $c): ?>
                        <li>
                            <a href="<?php echo esc_url(home_url('/danh-muc-san-pham/' . $c['slug'] . '/')); ?>">
                                <div class="ico"><img src="<?php echo esc_url(pb_asset($c['icon'])); ?>" alt=""></div>
                                <div class="txt no-translate" translate="no"><?php echo esc_html($c['name']); ?></div>
                            </a>
                        </li>
                    <?php endforeach; ?>
                    <li>
                        <a href="<?php echo esc_url(home_url('/tat-ca-san-pham/')); ?>">
                            <div class="ico"><img src="<?php echo esc_url(pb_asset('https://cdn.posbank.com/assets/image/ico/ico-mob-hardware-list14.png')); ?>" alt=""></div>
                            <div class="txt">Tất cả sản phẩm</div>
                        </a>
                    </li>
                </ul>
                <ul class="mob-gnb-list pb-mob-gnb-pad">
                    <li><a href="<?php echo esc_url(home_url('/giai-phap-iot/')); ?>">IoT</a></li>
                    <li><a href="<?php echo esc_url(home_url('/oem-odm/')); ?>">OEM·ODM</a></li>
                    <li><a href="<?php echo esc_url(home_url('/giai-phap-mdm/')); ?>">MDM</a></li>
                    <li><a href="<?php echo esc_url(home_url('/gioi-thieu/')); ?>">Giới thiệu</a></li>
                    <li><a href="<?php echo esc_url(home_url('/phan-phoi-tai-viet-nam/')); ?>">Phân phối tại Việt Nam</a></li>
                    <li><a href="<?php echo esc_url(home_url('/trung-tam-tai-ve/')); ?>">Trung tâm tải về</a></li>
                    <li><a href="<?php echo esc_url(home_url('/ho-tro-ky-thuat/')); ?>">Hỗ trợ kỹ thuật</a></li>
                    <li><a href="<?php echo esc_url(home_url('/cau-hoi-thuong-gap/')); ?>">FAQ</a></li>
                    <li><a href="<?php echo esc_url(home_url('/tin-tuc/')); ?>">Tin tức &amp; Hoạt động</a></li>
                    <li><a href="<?php echo esc_url(home_url('/du-an/')); ?>">Case Study</a></li>
                    <li><a href="<?php echo esc_url(home_url('/lien-he/')); ?>">Liên hệ báo giá</a></li>
                    <li><a href="<?php echo esc_url(home_url('/lien-he-ky-thuat/')); ?>">Liên hệ kỹ thuật</a></li>
                </ul>
            </div>
        </div>
    </div>
</header>
