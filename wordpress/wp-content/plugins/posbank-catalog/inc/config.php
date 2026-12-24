<?php
/**
 * Multimex Vietnam distributor configuration & media URL helpers.
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Default Multimex Vietnam Distributor Information.
 */
function pb_default_company_settings(): array {
    return [
        'company_name'    => 'Công Ty TNHH Thương Mại Và Dịch Vụ Tổng Hợp Multimex Việt Nam',
        'short_name'      => 'Multimex Việt Nam',
        'role_badge'      => 'Nhà phân phối chính thức của POSBANK tại Việt Nam',
        'tax_code'        => '0107267493',
        'hq_hanoi'        => 'Số 24 ngách 1/34 Phan Đình Giót, Phường Phương Liệt, TP.Hà Nội',
        'branch_danang'   => 'Số 276/5 đường Hải Phòng, Quận Thanh Khê, Tp. Đà Nẵng',
        'branch_hcm'      => 'Số 159/43/12 Bạch Đằng, Phường 2, Quận Tân Bình, Tp. Hồ Chí Minh',
        'tel_hn'          => '0243.9949.888',
        'tel_hcm'         => '0283.8826.668',
        'hotline'         => '094 145 8866',
        'email'           => 'sale@multimex.com.vn',
        'support_email'   => 'sale@multimex.com.vn',
        'website_mmx'     => 'https://multimex.com.vn/',
        'domain_vn'       => 'posbank.com.vn',
        'facebook_url'    => 'https://www.facebook.com/masomavachmultimexvn/',
        'official_pr_url' => 'https://multimex.com.vn/multimex-viet-nam-tu-hao-la-nha-phan-phoi-chinh-thuc-cua-posbank',
        'working_hours'   => 'Thứ 2 – Thứ 7: 08:00 – 17:30',
    ];
}

/**
 * Retrieve merged company settings or a single setting value.
 */
function pb_get_company_info(string $key = '') {
    $saved  = get_option('pb_multimex_settings', []);
    $merged = wp_parse_args(is_array($saved) ? $saved : [], pb_default_company_settings());

    if ($key !== '') {
        return $merged[$key] ?? '';
    }

    return $merged;
}

/**
 * Resolve any stored media URL (relative /wp-content/... or remote fallback) to current site URL.
 */
function pb_media_url(?string $url): string {
    if (!$url) {
        return '';
    }

    $url = trim($url);
    if (strpos($url, '/wp-content/') === 0) {
        return home_url($url);
    }

    return $url;
}
