<?php
/**
 * Structured theme configuration data (categories, homepage slides, certificates, search keywords).
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Default 12 POSBANK Hardware Categories (icon & ordering reference).
 */
function pb_get_default_categories_config(): array {
    $default_desc = 'Khám phá danh mục sản phẩm POSBANK và tìm kiếm thiết bị lý tưởng cho doanh nghiệp của bạn.';

    return [
        ['slug' => 'pos',               'name' => 'POS',               'icon' => 'https://cdn.posbank.com/assets/image/ico/ico-mob-hardware-list02.png', 'desc' => $default_desc],
        ['slug' => 'all-in-one-pos',    'name' => 'All-in-one POS',    'icon' => 'https://cdn.posbank.com/assets/image/ico/ico-mob-hardware-list17.png', 'desc' => $default_desc],
        ['slug' => 'kiosk',             'name' => 'Kiosk',             'icon' => 'https://cdn.posbank.com/assets/image/ico/ico-mob-hardware-list18.png', 'desc' => $default_desc],
        ['slug' => 'panel-pc',          'name' => 'Panel PC',          'icon' => 'https://cdn.posbank.com/assets/image/ico/ico-mob-hardware-list15.png', 'desc' => $default_desc],
        ['slug' => 'kds',               'name' => 'KDS',               'icon' => 'https://cdn.posbank.com/assets/image/ico/ico-mob-hardware-list15.png', 'desc' => $default_desc],
        ['slug' => 'tablet',            'name' => 'Tablet',            'icon' => 'https://cdn.posbank.com/assets/image/ico/ico-mob-hardware-list15.png', 'desc' => $default_desc],
        ['slug' => 'table-ordering',    'name' => 'Table Ordering',    'icon' => 'https://cdn.posbank.com/assets/image/ico/ico-mob-hardware-list20.png', 'desc' => $default_desc],
        ['slug' => 'box-pc',            'name' => 'Box PC',            'icon' => 'https://cdn.posbank.com/assets/image/ico/ico-mob-hardware-list09.png', 'desc' => $default_desc],
        ['slug' => 'pos-monitor',       'name' => 'POS Monitor',       'icon' => 'https://cdn.posbank.com/assets/image/ico/ico-mob-hardware-list11.png', 'desc' => $default_desc],
        ['slug' => 'pos-printer',       'name' => 'POS Printer',       'icon' => 'https://cdn.posbank.com/assets/image/ico/ico-mob-hardware-list12.png', 'desc' => $default_desc],
        ['slug' => 'linerless-printer', 'name' => 'Linerless Printer', 'icon' => 'https://cdn.posbank.com/assets/image/ico/ico-mob-hardware-list12.png', 'desc' => $default_desc],
        ['slug' => 'peripherals',       'name' => 'Thiết bị ngoại vi', 'icon' => 'https://cdn.posbank.com/assets/image/ico/ico-mob-hardware-list13.png', 'desc' => $default_desc],
    ];
}

/**
 * Product Categories merged dynamically from live `pb_category` taxonomy terms.
 * Preserves official icon & ordering while reflecting admin additions, renames, or removals.
 */
function pb_get_categories_config(bool $defaults_only = false): array {
    $defaults = pb_get_default_categories_config();
    if ($defaults_only || !taxonomy_exists('pb_category')) {
        return $defaults;
    }

    $terms = get_terms([
        'taxonomy'   => 'pb_category',
        'hide_empty' => false,
    ]);
    if (is_wp_error($terms) || empty($terms)) {
        return $defaults;
    }

    $terms_by_slug = [];
    foreach ($terms as $t) {
        $terms_by_slug[$t->slug] = $t;
    }

    $result       = [];
    $seen_slugs   = [];
    $default_icon = 'https://cdn.posbank.com/assets/image/ico/ico-mob-hardware-list02.png';
    $default_desc = 'Khám phá danh mục sản phẩm POSBANK và tìm kiếm thiết bị lý tưởng cho doanh nghiệp của bạn.';

    foreach ($defaults as $def) {
        $slug = $def['slug'];
        if (!isset($terms_by_slug[$slug])) {
            continue;
        }
        $t               = $terms_by_slug[$slug];
        $seen_slugs[$slug] = true;
        $result[]        = [
            'slug' => $t->slug,
            'name' => $t->name,
            'icon' => $def['icon'],
            'desc' => !empty($t->description) ? $t->description : $def['desc'],
        ];
    }

    foreach ($terms as $t) {
        if (isset($seen_slugs[$t->slug])) {
            continue;
        }
        $result[] = [
            'slug' => $t->slug,
            'name' => $t->name,
            'icon' => $default_icon,
            'desc' => !empty($t->description) ? $t->description : $default_desc,
        ];
    }

    return !empty($result) ? $result : $defaults;
}

/**
 * Popular search keywords shown in the search modal.
 */
function pb_get_search_keywords(): array {
    return ['ACT', 'APEXA', 'APEXA CORE', 'BIGPOS', 'EDGE', 'KDS', 'MAZIC', 'MINT', 'PAI'];
}

/**
 * Homepage Hero slides (exact 3 slides from posbank.com).
 */
function pb_get_home_hero_slides(): array {
    return [
        [
            'pc'     => 'https://cdn.posbank.com/uploads/home_short_POSBANK.mp4',
            'mobile' => 'https://cdn.posbank.com/uploads/home_short_POSBANK.mp4',
            'tablet' => 'https://cdn.posbank.com/uploads/home_short_POSBANK.mp4',
            'intro'  => 'Công ty sản xuất POS · Kiosk toàn cầu',
            'name'   => 'POSBANK',
            'link'   => '/danh-muc-san-pham/pos/',
        ],
        [
            'pc'     => 'https://cdn.posbank.com/uploads/MAZIC_K-2150_cut.mp4',
            'mobile' => 'https://cdn.posbank.com/uploads/MAZIC_K-2150_cut.mp4',
            'tablet' => 'https://cdn.posbank.com/uploads/MAZIC_K-2150_cut.mp4',
            'intro'  => 'Kiosk đổi mới đột phá',
            'name'   => 'MAZIC K',
            'link'   => '/san-pham/mazic-k-2150/',
        ],
        [
            'pc'     => 'https://cdn.posbank.com/uploads/bg-main-banner-kds-left.jpg',
            'mobile' => 'https://cdn.posbank.com/uploads/main-kds-mo.jpg',
            'tablet' => 'https://cdn.posbank.com/uploads/bg-main-banner-kds-left.jpg',
            'intro'  => 'Hệ thống màn hình hiển thị bếp độ bền cao',
            'name'   => 'KDS',
            'link'   => '/san-pham/kds-2700/',
        ],
    ];
}

/**
 * Default curated Homepage Product Showcase slides (fallback & cutout PNG presets).
 */
function pb_get_default_home_featured_slides(): array {
    return [
        [
            'cate'  => 'POS cao cấp Premium',
            'name'  => 'FORGED',
            'desc'  => 'Hiệu năng mạnh mẽ và hỗ trợ đa dạng cổng giao tiếp I/O',
            'img'   => 'https://cdn.posbank.com/uploads/forged-3.png',
            'slug'  => 'forged-1560',
            'icons' => [
                ['icon' => 'https://cdn.posbank.com/uploads/ico-versatile-list99.png',  'label' => 'Vỏ nhôm đúc<br>nguyên khối'],
                ['icon' => 'https://cdn.posbank.com/uploads/ico-versatile-list52.png',  'label' => 'Vi xử lý Intel thế hệ 13<br>hiệu năng cao'],
                ['icon' => 'https://cdn.posbank.com/uploads/ico-versatile-list103.png', 'label' => 'Hộp mở rộng I/O<br>dạng trượt'],
                ['icon' => 'https://cdn.posbank.com/uploads/ico-versatile-list102.png', 'label' => 'Chuẩn ngàm VESA &amp;<br>đa dạng tùy chọn lắp đặt'],
            ],
        ],
        [
            'cate'  => 'Kitchen Display System',
            'name'  => 'KDS',
            'desc'  => 'Tăng cường độ bền với thiết kế chống nước và kháng bụi',
            'img'   => 'https://cdn.posbank.com/uploads/etc-slide-product-kds.png',
            'slug'  => 'kds-2700',
            'icons' => [
                ['icon' => 'https://cdn.posbank.com/uploads/ico-versatile-list03.png', 'label' => 'Vi xử lý<br>Windows / Android'],
                ['icon' => 'https://cdn.posbank.com/uploads/ico-versatile-list85.png', 'label' => 'Phủ bảo vệ mạch &amp;<br>chuẩn IP54'],
                ['icon' => 'https://cdn.posbank.com/uploads/ico-versatile-list91.png', 'label' => 'PoE'],
                ['icon' => 'https://cdn.posbank.com/uploads/ico-versatile-list92.png', 'label' => 'Kiosk'],
            ],
        ],
        [
            'cate'  => 'POS Terminal',
            'name'  => 'Mazic Prime',
            'desc'  => 'Dành cho khách hàng cao cấp với tản nhiệt nâng cấp và thiết kế mỏng hơn',
            'img'   => 'https://cdn.posbank.com/uploads/etc-slide-product-mazic-prime.png',
            'slug'  => 'mazic-prime-1560',
            'icons' => [
                ['icon' => 'https://cdn.posbank.com/uploads/ico-versatile-list99.png', 'label' => 'Vỏ nhôm đúc<br>nguyên khối'],
                ['icon' => 'https://cdn.posbank.com/uploads/ico-versatile-list38.png', 'label' => 'Hệ thống Fanless<br>(cả Core và Celeron)'],
                ['icon' => 'https://cdn.posbank.com/uploads/ico-versatile-list11.png', 'label' => 'Dễ dàng nâng cấp<br>RAM và SSD'],
                ['icon' => 'https://cdn.posbank.com/uploads/ico-versatile-list65.png', 'label' => 'Điều chỉnh chiều cao<br>&amp; góc nhìn'],
            ],
        ],
        [
            'cate'  => 'POS Terminal',
            'name'  => 'EDGE',
            'desc'  => 'Thiết kế siêu mỏng và cấu trúc không quạt, hỗ trợ chứng nhận GMS và giải pháp MDM',
            'img'   => 'https://cdn.posbank.com/uploads/etc-slide-product-edge.png',
            'slug'  => 'edge-1560',
            'icons' => [
                ['icon' => 'https://cdn.posbank.com/uploads/ico-apexa-a-1500-list02.png', 'label' => 'Vi xử lý mới nhất<br>Android / Intel'],
                ['icon' => 'https://cdn.posbank.com/uploads/ico-versatile-list69.png',    'label' => 'Thiết kế mỏng,<br>nội thất hiện đại'],
                ['icon' => 'https://cdn.posbank.com/uploads/ico-versatile-list06.png',    'label' => 'Kích thước gọn<br>tiết kiệm diện tích quầy'],
                ['icon' => 'https://cdn.posbank.com/uploads/ico-versatile-list46.png',    'label' => 'Màn hình phẳng<br>Bezel-Free'],
            ],
        ],
        [
            'cate'  => 'Table Ordering',
            'name'  => 'PAI',
            'desc'  => 'Thiết bị Mini Kiosk cho phép khách hàng gọi món và thanh toán ngay tại bàn',
            'img'   => 'https://cdn.posbank.com/uploads/etc-product-pai2.png',
            'slug'  => 'pai-order',
            'icons' => [
                ['icon' => 'https://cdn.posbank.com/uploads/ico-versatile-list01.png', 'label' => '10.1 inch<br>Full Touch LCD'],
                ['icon' => 'https://cdn.posbank.com/uploads/ico-versatile-list03.png', 'label' => 'Vi xử lý<br>Octa-core'],
                ['icon' => 'https://cdn.posbank.com/uploads/ico-versatile-list93.png', 'label' => 'Xoay ngang (Swivel)'],
                ['icon' => 'https://cdn.posbank.com/uploads/ico-versatile-list94.png', 'label' => 'Nghiêng (Tilt)'],
            ],
        ],
    ];
}

/**
 * Homepage Product Showcase slides driven by `_pb_is_home_featured` & `_pb_featured_png`.
 */
function pb_get_home_featured_slides(): array {
    $defaults = pb_get_default_home_featured_slides();

    if (!post_type_exists('pb_product')) {
        return $defaults;
    }

    $featured_posts = get_posts([
        'post_type'      => 'pb_product',
        'post_status'    => 'publish',
        'posts_per_page' => 12,
        'orderby'        => ['menu_order' => 'ASC', 'ID' => 'ASC'],
        'meta_key'       => '_pb_is_home_featured',
        'meta_value'     => '1',
    ]);

    if (empty($featured_posts)) {
        return $defaults;
    }

    $presets_by_slug = [];
    foreach ($defaults as $def) {
        $presets_by_slug[$def['slug']] = $def;
    }

    $slides = [];
    foreach ($featured_posts as $post) {
        $pid    = $post->ID;
        $slug   = $post->post_name;
        $preset = $presets_by_slug[$slug] ?? null;

        $featured_png = (string) get_post_meta($pid, '_pb_featured_png', true);
        $family_img   = (string) get_post_meta($pid, '_pb_family_image', true);
        $hero_img     = (string) get_post_meta($pid, '_pb_hero_image', true);
        $img          = $featured_png ?: ($preset['img'] ?? ($family_img ?: $hero_img));

        $cate = (string) get_post_meta($pid, '_pb_tagline_cate', true);
        if ($cate === '') {
            $cate = $preset['cate'] ?? 'POSBANK';
        }

        $family_name = (string) get_post_meta($pid, '_pb_family_name', true);
        $name        = $preset ? $preset['name'] : ($family_name !== '' ? $family_name : $post->post_title);

        if ($preset) {
            $desc = $preset['desc'];
        } else {
            $raw_desc = (string) (get_post_meta($pid, '_pb_intro_desc', true) ?: $post->post_excerpt);
            $desc     = wp_trim_words(wp_strip_all_tags($raw_desc), 22);
        }

        if ($preset) {
            $icons = $preset['icons'];
        } else {
            $raw_icons = json_decode((string) (get_post_meta($pid, '_pb_icons_json', true) ?: '[]'), true) ?: [];
            $icons     = [];
            foreach (array_slice($raw_icons, 0, 4) as $ic) {
                $icons[] = [
                    'icon'  => (string) ($ic['icon'] ?? ''),
                    'label' => str_replace("\n", '<br>', esc_html((string) ($ic['label'] ?? ''))),
                ];
            }
        }

        $slides[] = [
            'cate'  => $cate,
            'name'  => $name,
            'desc'  => $desc,
            'img'   => $img,
            'slug'  => $slug,
            'icons' => $icons,
        ];
    }

    return $slides;
}

/**
 * Product Certificates dataset (/chung-nhan/ - Tab 1: 20 items matching posbank.com).
 */
function pb_get_certificates_data(): array {
    return [
        ['txt' => 'APEXA - FCC (86 chứng nhận)',          'img' => 'https://cdn.posbank.com/uploads/cert/3P_S_DOC_Letter_POSBANK_COLTD_APEXA_TL_1560_EL_1560.jpg'],
        ['txt' => 'MAZIC - FCC (12 chứng nhận)',          'img' => 'https://cdn.posbank.com/uploads/cert/3P_S_DOC_Letter_POSBANK_COLTD_MAZIC_GW-1560.jpg'],
        ['txt' => 'ARC - CE (6 chứng nhận)',              'img' => 'https://cdn.posbank.com/uploads/cert/3P_CE(EMCD)_DoC_ARC_TL_EL_1500_POSBANK_COLTD.jpg'],
        ['txt' => 'BIGPOS - FCC (20 chứng nhận)',         'img' => 'https://cdn.posbank.com/uploads/cert/3P_{STB19-1791_(Rev1)}_POSBANK_CoLtd_[BIGPOS]_FCC_Cover.jpg'],
        ['txt' => 'DCR - FCC (25 chứng nhận)',            'img' => 'https://cdn.posbank.com/uploads/cert/3P_Verification_DCR_x86.jpg'],
        ['txt' => 'IMPREX PRIME - CE (40 chứng nhận)',    'img' => 'https://cdn.posbank.com/uploads/cert/3P_IMPREX_PRIME__DOC.jpg'],
        ['txt' => 'ANYSHOP PRIME - CE (65 chứng nhận)',   'img' => 'https://cdn.posbank.com/uploads/cert/3P_ANYSHOP_PRIME_Qs__DOC.jpg'],
        ['txt' => 'CR BOX - CE (12 chứng nhận)',          'img' => 'https://cdn.posbank.com/uploads/cert/3P_CE(EMCD)_DoC_CR_BOX_TL_EL_POSBANK_COLTD.jpg'],
        ['txt' => 'BOXPOS - CE (8 chứng nhận)',           'img' => 'https://cdn.posbank.com/uploads/cert/3P_BOXPOS_Qs__DOC.jpg'],
        ['txt' => 'PMC BOX - KC (2 chứng nhận)',          'img' => 'https://cdn.posbank.com/uploads/cert/3P_적합등록필증_(주)포스뱅크_PMC_BOX.jpg'],
        ['txt' => 'POSMO III - FCC (16 chứng nhận)',      'img' => 'https://cdn.posbank.com/uploads/cert/3P_S_DOC_POSBANK_COLTD_POSMO_III.jpg'],
        ['txt' => 'PTC 2150 - KC (2 chứng nhận)',         'img' => 'https://cdn.posbank.com/uploads/cert/3P_적합등록필증_(주)포스뱅크_PTC_2150.jpg'],
        ['txt' => 'A6S - CB (61 chứng nhận)',             'img' => 'https://cdn.posbank.com/uploads/cert/3P_A6S_CB_CERTI_22-059358-02-1.jpg'],
        ['txt' => 'PTAB10 - CE (5 chứng nhận)',           'img' => 'https://cdn.posbank.com/uploads/cert/3P_190328_0280_PTAB10_CE-DoC.jpg'],
        ['txt' => 'PANDORA - KC (10 chứng nhận)',         'img' => 'https://cdn.posbank.com/uploads/cert/3P_적합등록필증_EF100P_20200114.jpg'],
        ['txt' => 'BLUO - CCC (9 chứng nhận)',            'img' => 'https://cdn.posbank.com/uploads/cert/3P_BLUO_CCC_Certificates.jpg'],
        ['txt' => 'KB21U - KC (2 chứng nhận)',            'img' => 'https://cdn.posbank.com/uploads/cert/3P_적합등록필증_(주)포스뱅크_KB21U_제조사_추가-2.jpg'],
        ['txt' => 'C** *** - CE (8 chứng nhận)',          'img' => 'https://cdn.posbank.com/uploads/cert/3P_CE_DoC_CAS_CORPORATION_CAS_POS-1_보드변경.jpg'],
        ['txt' => 'E*** ******* - CB (102 chứng nhận)',   'img' => 'https://cdn.posbank.com/uploads/cert/3P_CB_Certi_DK-108286-M2-UL_EverServ_600_600W_레진변경.jpg'],
        ['txt' => 'P** ***** - UL (8 chứng nhận)',        'img' => 'https://cdn.posbank.com/uploads/cert/3P_Notice_of_Authorization-4789953544-2022-06-27.jpg'],
    ];
}

/**
 * Patent & Etc Certificates dataset (/chung-nhan/ - Tab 2: 16 items matching posbank.com?no=2).
 */
function pb_get_patent_certificates_data(): array {
    return [
        ['txt' => 'APEXA - US (5 bằng sáng chế)',         'img' => 'https://cdn.posbank.com/uploads/cert/3P_해외디자인_US_APEXA(201805.jpg'],
        ['txt' => 'MAZIC - EU (13 bằng sáng chế)',        'img' => 'https://cdn.posbank.com/uploads/cert/3P_해외디자인_EU_MAZIC_POS기기_전체디자인(201902.jpg'],
        ['txt' => 'ACT - EU (4 bằng sáng chế)',           'img' => 'https://cdn.posbank.com/uploads/cert/3P_해외디자인_EU_LAVA-ANDROIDE-POS(202106.jpg'],
        ['txt' => 'A2 - EU (2 bằng sáng chế)',            'img' => 'https://cdn.posbank.com/uploads/cert/3P_해외디자인_EU_A2POS(2022001.jpg'],
        ['txt' => 'BIGPOS - US (5 bằng sáng chế)',        'img' => 'https://cdn.posbank.com/uploads/cert/3P_해외디자인_US_BIGPOS(202201.jpg'],
        ['txt' => 'DCR - US (5 bằng sáng chế)',           'img' => 'https://cdn.posbank.com/uploads/cert/3P_해외디자인_US_DCR9.7(201906.jpg'],
        ['txt' => 'IMPREX - TW (5 bằng sáng chế)',        'img' => 'https://cdn.posbank.com/uploads/cert/3P_해외디자인_TW_IMPLEX-II(20131021).jpg'],
        ['txt' => 'ANYSHOP - TW (5 bằng sáng chế)',       'img' => 'https://cdn.posbank.com/uploads/cert/3P_해외디자인_TW_ANYSHOP-II-(20130511.jpg'],
        ['txt' => 'PANDORA - KR (4 bằng sáng chế)',       'img' => 'https://cdn.posbank.com/uploads/cert/3P_디자인_키오스크_판도라(20200507).jpg'],
        ['txt' => 'BLUO - US (1 bằng sáng chế)',          'img' => 'https://cdn.posbank.com/uploads/cert/3P_해외디자인_US_BLUO(201503.jpg'],
        ['txt' => 'miniO - KR (1 bằng sáng chế)',         'img' => 'https://cdn.posbank.com/uploads/cert/3P_디자인_MINI O(20110810).jpg'],
        ['txt' => 'R PROJECT - US (2 bằng sáng chế)',     'img' => 'https://cdn.posbank.com/uploads/cert/3P_해외디자인_US_R-PROJECT(202004.jpg'],
        ['txt' => 'PAD POS - US (1 bằng sáng chế)',       'img' => 'https://cdn.posbank.com/uploads/cert/3P_해외디자인_US_패드형-POS단말기(202001.jpg'],
        ['txt' => 'POS CRADLE - CN (5 bằng sáng chế)',    'img' => 'https://cdn.posbank.com/uploads/cert/3P_해외디자인_CN_판매정보관리-단말기용-크래들(20171215).jpg'],
        ['txt' => 'PTAB CRADLE - CN (5 bằng sáng chế)',   'img' => 'https://cdn.posbank.com/uploads/cert/3P_해외디자인_CN_포스단말기용크래들(2021-12-10)-1.jpg'],
        ['txt' => 'CUBI PRINTER - US (1 bằng sáng chế)',  'img' => 'https://cdn.posbank.com/uploads/cert/3P_해외디자인_US_CUBI-PRINTER(201908.jpg'],
    ];
}
