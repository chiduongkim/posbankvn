<?php
/**
 * Seed POSBANK Việt Nam WordPress Database (via `wp eval-file ../tools/seed_wordpress.php`)
 * Imports all 46 localized products, 12 categories, corporate pages, Vietnam news, case studies & FAQs.
 */

if (!defined('ABSPATH')) {
    exit("Run via WP-CLI eval-file\n");
}

$allow_seed  = getenv('PB_ALLOW_SEED') === '1';
$allow_reset = getenv('PB_ALLOW_RESET') === '1';
if (!$allow_seed && !$allow_reset) {
    fwrite(
        STDERR,
        "Blocked: seed_wordpress.php requires explicit confirmation to protect existing content.\n"
        . "  - Safe upsert (keep user posts & page content): PB_ALLOW_SEED=1 wp eval-file ../tools/seed_wordpress.php\n"
        . "  - Full destructive reset (wipes posts/cases/FAQs): PB_ALLOW_RESET=1 wp eval-file ../tools/seed_wordpress.php\n"
    );
    exit(1);
}

$root      = dirname(__DIR__);
$data_dir  = $root . '/data';
$prod_data = json_decode((string) file_get_contents($data_dir . '/products_en.json'), true);
$asset_map = json_decode((string) file_get_contents($data_dir . '/asset_map.json'), true) ?: [];

$map_url = function (?string $u) use ($asset_map): string {
    if (!$u) {
        return '';
    }
    $u = trim($u);
    if (isset($asset_map[$u])) {
        return $asset_map[$u];
    }
    return $u;
};

// Remove default WP starter posts/pages
foreach ([1, 2, 3] as $default_id) {
    $p = get_post($default_id);
    if ($p && in_array($p->post_name, ['chao-moi-nguoi', 'hello-world', 'trang-mau', 'sample-page'], true)) {
        wp_delete_post($default_id, true);
    }
}

// 1. Seed 12 Product Categories
$cats_cfg = function_exists('pb_get_default_categories_config')
    ? pb_get_default_categories_config()
    : pb_get_categories_config();
$cat_term_ids = [];
foreach ($cats_cfg as $cfg) {
    $existing = term_exists($cfg['slug'], 'pb_category');
    if (!$existing) {
        $res = wp_insert_term($cfg['name'], 'pb_category', [
            'slug'        => $cfg['slug'],
            'description' => $cfg['desc'],
        ]);
        $tid = !is_wp_error($res) ? (int) $res['term_id'] : 0;
    } else {
        $tid = (int) (is_array($existing) ? $existing['term_id'] : $existing);
        wp_update_term($tid, 'pb_category', [
            'name'        => $cfg['name'],
            'description' => $cfg['desc'],
        ]);
    }
    if ($tid) {
        $cat_term_ids[$cfg['slug']] = $tid;
    }
}
echo "Seeded " . count($cat_term_ids) . " pb_category terms.\n";

// Cards on product_peripherals.php that have NO detail page on posbank.com (404 on original site)
$card_only_slugs = ['handheld-scanner', 'plu-keyboard'];

// Featured home slugs
$home_featured_slugs = ['forged-1560', 'kds-2700', 'mazic-prime-1560', 'edge-1560', 'pai-order'];

// 2. Seed all POSBANK Products (100% authentic data from posbank.com, zero fabricated specs/descriptions)
$order = 1;
$imported_count = 0;
foreach ($prod_data['products'] as $p) {
    $slug = $p['slug'];
    $vi_file = $data_dir . '/i18n/vi/' . $slug . '.json';
    $vi = file_exists($vi_file) ? (json_decode((string) file_get_contents($vi_file), true) ?: []) : [];

    $title = $p['name'] ?: $p['list_name'];
    $existing = get_page_by_path($slug, OBJECT, 'pb_product');

    $intro_desc = $vi['intro_desc'] ?? $p['intro_desc'] ?? '';

    $post_arr = [
        'post_type'    => 'pb_product',
        'post_status'  => 'publish',
        'post_name'    => $slug,
        'post_title'   => $title,
        'post_excerpt' => wp_trim_words($intro_desc, 32),
        'menu_order'   => $order++,
    ];
    if ($existing) {
        $post_arr['ID'] = $existing->ID;
        $pid = wp_update_post($post_arr);
    } else {
        $pid = wp_insert_post($post_arr);
    }
    if (!$pid || is_wp_error($pid)) {
        continue;
    }

    // Assign pb_category terms
    $c_ids = [];
    foreach (($p['categories'] ?? []) as $ckey) {
        if (isset($cat_term_ids[$ckey])) {
            $c_ids[] = $cat_term_ids[$ckey];
        }
    }
    if ($c_ids) {
        wp_set_object_terms($pid, $c_ids, 'pb_category');
    }

    // Assign pb_series term
    $series_name = trim($p['series'] ?: $p['family'] ?: 'POSBANK');
    if ($series_name) {
        wp_set_object_terms($pid, [$series_name], 'pb_series');
    }

    // Merge icons with Vietnamese labels
    $icons = [];
    $vi_icons = $vi['icons'] ?? [];
    foreach (($p['icons'] ?? []) as $idx => $ic) {
        $icons[] = [
            'icon'  => $map_url($ic['icon'] ?? ''),
            'label' => $vi_icons[$idx] ?? ($ic['label'] ?? ''),
        ];
    }

    // Merge feature blocks with Vietnamese text + local assets
    $blocks = [];
    $vi_blocks = $vi['blocks'] ?? [];
    foreach (($p['blocks'] ?? []) as $bIdx => $blk) {
        $vb = $vi_blocks[$bIdx] ?? [];
        $stats = [];
        foreach (($blk['stats'] ?? []) as $sIdx => $st) {
            $stats[] = [
                'value' => $st['value'] ?? '',
                'key'   => $vb['stat_keys'][$sIdx] ?? ($st['key'] ?? ''),
            ];
        }
        $imgs = [];
        foreach (($blk['images'] ?? []) as $iIdx => $im) {
            $imgs[] = [
                'src'     => $map_url($im['src'] ?? ''),
                'caption' => $vb['captions'][$iIdx] ?? ($im['caption'] ?? ''),
            ];
        }
        $blocks[] = [
            'type'     => $blk['type'] ?? '',
            'classes'  => $blk['classes'] ?? (($blk['type'] ?? '') . ' ' . $slug),
            'cate'     => $vb['cate'] ?? ($blk['cate'] ?? ''),
            'title'    => $vb['title'] ?? ($blk['title'] ?? ''),
            'subtitle' => $vb['subtitle'] ?? ($blk['subtitle'] ?? ''),
            'desc'     => $vb['desc'] ?? ($blk['desc'] ?? ''),
            'bg'       => $map_url($blk['bg'] ?? ''),
            'stats'    => $stats,
            'images'   => $imgs,
        ];
    }

    // Merge key features with Vietnamese text + local assets
    $kfs = [];
    $vi_kfs = $vi['key_features'] ?? [];
    foreach (($p['key_features'] ?? []) as $kIdx => $kf) {
        $vk = $vi_kfs[$kIdx] ?? [];
        $kfs[] = [
            'cate'  => $vk['cate'] ?? ($kf['cate'] ?? ''),
            'title' => $vk['title'] ?? ($kf['title'] ?? ''),
            'desc'  => $vk['desc'] ?? ($kf['desc'] ?? ''),
            'image' => $map_url($kf['image'] ?? ''),
        ];
    }

    $specs = !empty($p['specs']) ? $p['specs'] : [];
    update_post_meta($pid, '_pb_card_only', in_array($slug, $card_only_slugs, true) ? '1' : '0');

    update_post_meta($pid, '_pb_intro_title', ($p['intro_title'] ?? '') ?: $title);
    update_post_meta($pid, '_pb_intro_classes', $p['intro_classes'] ?? ('fea-intro type01 ' . $slug));
    update_post_meta($pid, '_pb_tagline_cate', $vi['cate'] ?? ($p['cate'] ?? ''));
    update_post_meta($pid, '_pb_family_name', $p['family'] ?: $title);
    update_post_meta($pid, '_pb_family_image', $map_url($p['family_image'] ?? ''));
    update_post_meta($pid, '_pb_hero_image', $map_url($p['hero'] ?? ''));
    update_post_meta($pid, '_pb_intro_desc', $intro_desc);
    update_post_meta($pid, '_pb_datasheet_url', $p['datasheet'] ?? '');
    update_post_meta($pid, '_pb_icons_title', $vi['icons_title'] ?? ($p['icons_title'] ?? ''));
    update_post_meta($pid, '_pb_is_home_featured', in_array($slug, $home_featured_slugs, true) ? '1' : '0');

    update_post_meta($pid, '_pb_icons_json', wp_slash(wp_json_encode($icons, JSON_UNESCAPED_UNICODE)));
    update_post_meta($pid, '_pb_blocks_json', wp_slash(wp_json_encode($blocks, JSON_UNESCAPED_UNICODE)));
    update_post_meta($pid, '_pb_key_features_json', wp_slash(wp_json_encode($kfs, JSON_UNESCAPED_UNICODE)));
    update_post_meta($pid, '_pb_specs_json', wp_slash(wp_json_encode($specs, JSON_UNESCAPED_UNICODE)));
    update_post_meta($pid, '_pb_downloads_json', wp_slash(wp_json_encode($p['downloads'] ?? [], JSON_UNESCAPED_UNICODE)));

    $imported_count++;
}
echo "Imported $imported_count POSBANK products.\n";

// 3. Seed Pages (titles & subtitles faithful to posbank.com + chinhsua.md)
$pages = [
    ['slug' => 'trang-chu', 'title' => 'Trang chủ', 'sub' => ''],
    ['slug' => 'tin-tuc', 'title' => 'Tin tức & Hoạt động', 'sub' => ''],
    ['slug' => 'gioi-thieu', 'title' => 'Tổng quan', 'sub' => 'POSBANK là nhà sản xuất POS và Kiosk cung cấp sản phẩm và dịch vụ chất lượng hàng đầu dựa trên hơn 25 năm kinh nghiệm và công nghệ.'],
    ['slug' => 'chung-nhan', 'title' => 'Chứng nhận', 'sub' => 'POSBANK là nhà sản xuất POS và Kiosk cung cấp sản phẩm và dịch vụ chất lượng hàng đầu dựa trên hơn 25 năm kinh nghiệm và công nghệ.'],
    ['slug' => 'nang-luc-san-xuat', 'title' => 'Lĩnh vực kinh doanh', 'sub' => 'POSBANK là công ty chuyên về POS/Kiosk cung cấp những sản phẩm và dịch vụ tốt nhất dựa trên kinh nghiệm lâu năm và công nghệ tiên tiến.'],
    ['slug' => 'phan-phoi-tai-viet-nam', 'title' => 'Phân phối tại Việt Nam', 'sub' => 'Thông tin đơn vị phân phối chính thức sản phẩm POSBANK tại thị trường Việt Nam.'],
    ['slug' => 'giai-phap-iot', 'title' => 'Embedded IoT', 'sub' => ''],
    ['slug' => 'oem-odm', 'title' => 'OEM·ODM', 'sub' => ''],
    ['slug' => 'giai-phap-mdm', 'title' => 'MDM', 'sub' => ''],
    ['slug' => 'trung-tam-tai-ve', 'title' => 'Trung tâm tải về', 'sub' => 'Tải xuống tài liệu thông số kỹ thuật (Datasheet) và hướng dẫn sử dụng sản phẩm POSBANK.'],
    ['slug' => 'ho-tro-ky-thuat', 'title' => 'Hỗ trợ kỹ thuật', 'sub' => 'Nếu có câu hỏi về sản phẩm POSBANK chưa có trong mục FAQ, vui lòng gửi yêu cầu hỗ trợ kỹ thuật cho chúng tôi.'],
    ['slug' => 'cau-hoi-thuong-gap', 'title' => 'FAQ', 'sub' => 'Tìm kiếm các câu hỏi thường gặp về sản phẩm POSBANK.'],
    ['slug' => 'lien-he', 'title' => 'Liên hệ báo giá', 'sub' => 'Nếu Quý khách cần hỗ trợ hoặc yêu cầu báo giá, vui lòng gửi thông tin cho chúng tôi.'],
    ['slug' => 'lien-he-ky-thuat', 'title' => 'Liên hệ kỹ thuật', 'sub' => 'Nếu Quý khách cần hỗ trợ kỹ thuật hoặc có thắc mắc về thiết bị, vui lòng gửi yêu cầu cho chúng tôi.'],
];

$page_ids = [];
foreach ($pages as $pg) {
    $ex  = get_page_by_path($pg['slug'], OBJECT, 'page');
    $arr = [
        'post_type'   => 'page',
        'post_status' => 'publish',
        'post_name'   => $pg['slug'],
        'post_title'  => $pg['title'],
    ];
    if (!$ex) {
        $arr['post_content'] = '';
        $pid = wp_insert_post($arr);
    } else {
        if ($allow_reset) {
            $arr['post_content'] = '';
        }
        $pid = wp_update_post(array_merge($arr, ['ID' => $ex->ID]));
    }
    if ($pid && !is_wp_error($pid)) {
        update_post_meta($pid, '_pb_page_subtitle', $pg['sub']);
        $page_ids[$pg['slug']] = $pid;
    }
}
update_option('show_on_front', 'page');
update_option('page_on_front', $page_ids['trang-chu']);
update_option('page_for_posts', $page_ids['tin-tuc']);
echo "Seeded " . count($page_ids) . " pages and configured front/posts pages.\n";

// Only purge existing posts, case studies, and FAQs when explicitly requested via PB_ALLOW_RESET=1
if ($allow_reset) {
    foreach (['post', 'pb_case', 'pb_faq'] as $pt_clear) {
        $old_ids = get_posts(['post_type' => $pt_clear, 'post_status' => 'any', 'posts_per_page' => -1, 'fields' => 'ids']);
        foreach ($old_ids as $oid) {
            wp_delete_post($oid, true);
        }
    }
    echo "PB_ALLOW_RESET=1 active: cleared existing posts, case studies, and FAQs before reseeding.\n";
}

// 4. Seed REAL Newsroom articles from posbank.com/marketing/news-list.php (faithfully translated to Vietnamese)
$cat_news = wp_create_category('Tin tức & Hoạt động');

$news_items = [
    [
        'slug' => 'nrf-2027',
        'date' => '2026-11-20 09:00:00',
        'title' => 'NRF 2027',
        'img' => 'https://cdn.posbank.com/uploads/news_th/Newsroom_NRF%202027.jpg',
        'body' => '<p><strong>NRF 2027</strong></p>
<p>Thời gian: 10 – 12 tháng 01 năm 2027</p>
<p>Địa điểm: Trung tâm Hội nghị Jacob K. Javits (Jacob K. Javits Convention Center), New York, Hoa Kỳ</p>
<p>Gian hàng (Booth): #3247</p>',
    ],
    [
        'slug' => 'gitex-global-2026',
        'date' => '2026-11-13 09:00:00',
        'title' => 'GITEX Global 2026',
        'img' => 'https://cdn.posbank.com/uploads/news_th/Newsroom_GITEX%202026.jpg',
        'body' => '<p><strong>GITEX Global 2026</strong></p>
<p>Thời gian: 08 – 11 tháng 12 năm 2026</p>
<p>Địa điểm: Trung tâm Triển lãm Dubai (Dubai Exhibition Centre – DEC), Expo City Dubai, UAE</p>
<p>Gian hàng (Booth): H39-C42</p>',
    ],
    [
        'slug' => 'rspa-2026',
        'date' => '2026-07-07 09:00:00',
        'title' => 'RSPA 2026',
        'img' => 'https://cdn.posbank.com/uploads/news_th/Newsroom_RSPA%202026.jpg',
        'body' => '<p>POSBANK tham dự triển lãm <strong>RSPA 2026</strong> tại Las Vegas!</p>
<p>Thời gian: 26 – 29 tháng 07 năm 2026</p>
<p>Địa điểm: Caesars Forum, Las Vegas, Hoa Kỳ</p>
<p>Gian hàng (Booth): Số 819</p>',
    ],
    [
        'slug' => 'computex-2026',
        'date' => '2026-05-11 09:00:00',
        'title' => 'COMPUTEX 2026',
        'img' => 'https://cdn.posbank.com/uploads/news_th/newsroom_Computex2026.jpg',
        'body' => '<p>POSBANK tham dự triển lãm <strong>COMPUTEX 2026</strong> tổ chức tại Đài Bắc.</p>
<p>Thời gian: 02 – 05 tháng 06 năm 2026</p>
<p>Địa điểm: Trung tâm Triển lãm Nam Cảng Đài Bắc (Taipei Nangang Exhibition Center), Đài Loan</p>
<p>Gian hàng (Booth): Số P0704</p>',
    ],
];

foreach ($news_items as $ni) {
    $existing_news = get_page_by_path($ni['slug'], OBJECT, 'post');
    $news_arr      = [
        'post_type'     => 'post',
        'post_status'   => 'publish',
        'post_date'     => $ni['date'],
        'post_name'     => $ni['slug'],
        'post_title'    => $ni['title'],
        'post_content'  => $ni['body'],
        'post_excerpt'  => wp_trim_words(wp_strip_all_tags($ni['body']), 30),
        'post_category' => [$cat_news],
    ];
    $nid = $existing_news
        ? wp_update_post(array_merge($news_arr, ['ID' => $existing_news->ID]))
        : wp_insert_post($news_arr);
    if ($nid && !is_wp_error($nid)) {
        update_post_meta($nid, '_pb_news_image', $map_url($ni['img']));
        update_post_meta($nid, '_pb_seeded', '1');
    }
}
echo "Seeded " . count($news_items) . " authentic POSBANK news articles (translated to Vietnamese).\n";

// 5. Seed REAL Case Studies from posbank.com/marketing/case.php (faithfully translated to Vietnamese)
$cases = [
    [
        'slug'   => 'kiosk-ngoai-troi-cho-quan-ca-phe-robot-24-7',
        'date'   => '2023-01-11 09:00:00',
        'title'  => 'Kiosk ngoài trời cho chuỗi quán cà phê Robot vận hành 24/7',
        'thumb'  => 'https://cdn.posbank.com/uploads/case_study/case_study_th_20230111_1673404667.png',
        'detail' => 'https://cdn.posbank.com/uploads/case_study/case_study_image_20230111_1673405220.png',
        'body'   => '<h3>Giới thiệu khách hàng</h3>
<p>Đây là một thương hiệu nhượng quyền quán cà phê không người phục vụ tại Hàn Quốc, nơi robot pha chế hoạt động 24 giờ mỗi ngày để tiếp nhận đơn hàng, pha chế cà phê và đưa đồ uống ra quầy cho khách hàng tự lấy mà không cần nhân viên.</p>
<p>Chuỗi cửa hàng hoạt động chủ yếu tại các khu thương mại sầm uất bao gồm trạm dừng nghỉ cao tốc và nhà ga tàu điện ngầm — nơi giờ mở cửa bị rút ngắn từ sau dịch COVID-19 — nhằm thúc đẩy văn hóa tiêu dùng không tiếp xúc và cung cấp đa dạng sản phẩm, dịch vụ. Khi nhu cầu tự phục vụ gắn với sự an toàn và tiện lợi ngày càng tăng, số lượng cửa hàng cà phê robot tiếp tục mở rộng nhanh chóng.</p>
<h3>Mục tiêu của khách hàng</h3>
<ul>
<li>Vì là cửa hàng mang đi (takeout) không nhân viên, khách hàng bắt buộc phải có thể đặt món và thanh toán không tiếp xúc trực tiếp qua Kiosk.</li>
<li>Khách nhận đồ uống bằng cách quét mã vạch trên hóa đơn, do đó Kiosk bắt buộc phải tích hợp sẵn máy in.</li>
<li>Thiết kế Kiosk cần hài hòa với không gian tại trạm dừng nghỉ cao tốc và nhà ga tàu điện ngầm.</li>
</ul>
<h3>Thách thức</h3>
<ul>
<li>Đảm bảo trải nghiệm tự gọi món và tự thanh toán thuận tiện cho người dùng.</li>
<li>Với khách mang đi có thời gian chờ ngắn, tốc độ in hóa đơn nhanh hơn khách ngồi tại quán là yếu tố thiết yếu trong vận hành.</li>
<li>Kiosk không được gây cản trở cho khách mua mang đi cũng như người qua lại tại trạm dừng nghỉ và nhà ga tàu điện ngầm.</li>
</ul>
<h3>Giải pháp</h3>
<ul>
<li>Trang bị màn hình rộng 21.5" giúp chọn thực đơn trực quan, tích hợp đầu đọc mã vạch (Scanner) và mô-đun thanh toán MSR/SCR.</li>
<li>Tích hợp sẵn máy in nhiệt khổ 3 inch độ phân giải cao với tốc độ in tự động lên tới 250mm/s.</li>
<li>Lắp đặt Kiosk dạng chân đứng với đế mỏng nhưng chắc chắn tại khu vực bán ngoài trời, và lắp Kiosk dạng treo tường trong cửa hàng tại ga tàu điện ngầm để không ảnh hưởng luồng di chuyển của hành khách.</li>
</ul>
<h3>Kết quả &amp; Lợi ích</h3>
<ul>
<li>Góp phần trực tiếp tăng doanh số cửa hàng nhờ cắt giảm hiệu quả chi phí nhân sự và quản lý thông qua quy trình tự gọi món và thanh toán.</li>
<li>Quy trình nhận đơn chính xác và in hóa đơn nhanh qua Kiosk giúp rút ngắn thời gian pha chế của robot, giảm hơn một nửa tổng thời gian chờ đợi và nâng cao sự hài lòng của khách hàng.</li>
<li>Thiết kế Kiosk dạng mô-đun công thái học phù hợp nhiều không gian, đáp ứng tốt nhu cầu sử dụng, giúp tăng lượng khách quay lại và mở rộng khả năng tiếp cận.</li>
</ul>',
    ],
    [
        'slug'   => 'toi-uu-dien-tich-bep-va-tiet-kiem-nhan-su-nho-kiosk-tu-goi-mon',
        'date'   => '2022-11-14 10:00:00',
        'title'  => 'Thu gọn diện tích bếp và tiết kiệm nhân sự thông qua hệ thống Kiosk tự gọi món hoàn toàn',
        'thumb'  => 'https://cdn.posbank.com/uploads/case_study/case_study_th_20221114_1668414655.jpg',
        'detail' => 'https://cdn.posbank.com/uploads/case_study/case_study_image_20221114_1668414655.jpg',
        'body'   => '<h3>Giới thiệu khách hàng</h3>
<p>Chuỗi nhà hàng nhượng quyền theo mô hình ẩm thực tự phục vụ (DIY casual dining) có trụ sở chính tại Singapore với hơn 400 cửa hàng tại Nhật Bản, khu vực Châu Á và Úc. Trong kế hoạch mở rộng hệ thống, thương hiệu chuyển dịch từ các khu ẩm thực trung tâm thương mại truyền thống sang các tòa nhà nhà ga và cửa hàng diện tích nhỏ gần ga tàu.</p>
<h3>Mục tiêu của khách hàng</h3>
<ul>
<li>Giảm chi phí nhân sự bằng việc áp dụng mô hình tự gọi món trên màn hình và khách tự nhận đồ ăn.</li>
<li>Ngay khi khách hoàn tất thanh toán, đơn hàng được chuyển thẳng xuống bếp để bắt đầu chế biến, đồng thời phiếu tự gọi món được in ra để khách nhận món và di chuyển vào khu vực ăn uống, qua đó thu gọn diện tích khu bếp.</li>
</ul>
<h3>Thách thức</h3>
<ul>
<li>Khi mở cửa hàng tại không gian hẹp trước hoặc trong nhà ga với mặt bằng không vuông vức, việc bố trí khu bếp và khu chỗ ngồi gặp khó khăn nên diện tích dành cho khu vực tự gọi món phải được tối giản tối đa.</li>
<li>Vì toàn bộ quy trình gọi món và thanh toán đều tự phục vụ, cần trang bị Kiosk có thể in hóa đơn và chấp nhận đa dạng phương thức thanh toán bao gồm cả tiền mặt.</li>
</ul>
<h3>Giải pháp</h3>
<ul>
<li>Lắp đặt thiết bị Kiosk ngay lối vào cửa hàng giúp khách hàng thoải mái xem thực đơn trên màn hình lớn và đặt món, giải quyết bài toán hạn chế diện tích bên trong quán.</li>
<li>Bên cạnh thanh toán không tiền mặt, bổ sung mô-đun thanh toán tiền mặt để tự động hóa hoàn toàn khâu đặt món.</li>
<li>Tích hợp sẵn máy in để xuất hóa đơn ngay sau khi thanh toán.</li>
</ul>
<h3>Kết quả &amp; Lợi ích</h3>
<ul>
<li>Việc đặt Kiosk phía trước cửa hàng và thu gọn khu bếp giúp mở rộng không gian khu vực ăn uống, tăng khoảng cách giữa các bàn để thực khách dùng bữa thoải mái hơn.</li>
<li>Tự phục vụ khâu đặt món giúp giảm tải đáng kể cho nhân viên cửa hàng, cho phép đội ngũ tập trung vào phục vụ khách và chế biến món ăn, tạo môi trường làm việc thuận lợi hơn.</li>
</ul>',
    ],
    [
        'slug'   => 'kiosk-tu-check-in-cho-study-cafe-khong-nguoi-phuc-vu-24-gio',
        'date'   => '2022-11-14 09:30:00',
        'title'  => 'Kiosk tự check-in cho chuỗi Study Cafe vận hành không người phục vụ 24 giờ',
        'thumb'  => 'https://cdn.posbank.com/uploads/case_study/case_study_th_20221114_1668413282.jpg',
        'detail' => 'https://cdn.posbank.com/uploads/case_study/case_study_image_20221114_1668413282.jpg',
        'body'   => '<h3>Giới thiệu khách hàng</h3>
<p>Đây là một trong những thương hiệu Study Cafe nổi tiếng tại Hàn Quốc (không gian kết hợp giữa phòng đọc sách và quán cà phê cho phép thuê chỗ học tập hoặc họp nhóm tính phí theo giờ), vận hành chuỗi cửa hàng không người phục vụ 24/24 trên toàn quốc.</p>
<h3>Mục tiêu của khách hàng</h3>
<ul>
<li>Sử dụng Kiosk để vận hành hệ thống Study Cafe tự động 24 giờ mỗi ngày, 365 ngày mỗi năm.</li>
<li>Hiển thị hình ảnh hoặc video quảng bá cửa hàng trên màn hình chờ khi chưa có người thao tác.</li>
<li>Cho phép khách đăng ký thành viên kèm chụp ảnh ngay trên Kiosk, giúp người vận hành dễ dàng quản lý hội viên và sổ khách điện tử.</li>
</ul>
<h3>Thách thức</h3>
<ul>
<li>Do hệ thống phải hoạt động liên tục trong thời gian dài, thiết bị cần đảm bảo hiệu năng CPU, bộ nhớ RAM và lưu trữ ổn định, dung lượng đủ lớn.</li>
<li>Cần khả năng gắn thêm tùy chọn Camera hoặc tính năng sổ khách điện tử để hội viên chụp ảnh khi check-in và check-out.</li>
</ul>
<h3>Giải pháp</h3>
<ul>
<li>Lựa chọn hệ điều hành Android ổn định và tiện lợi, cho phép xác thực người dùng qua điện thoại di động và gửi tin nhắn thông báo khi đăng ký thành viên.</li>
<li>Bổ sung khe cắm thẻ nhớ Micro SD bên cạnh bộ nhớ tiêu chuẩn của Kiosk để lưu trữ nhiều nội dung hình ảnh/video truyền thông trên màn hình chờ.</li>
<li>Tích hợp thêm Camera trên Kiosk giúp người dùng chụp ảnh đăng ký hội viên trực tiếp.</li>
<li>Gắn thêm đầu đọc NFC tùy chọn trên Kiosk để sử dụng tính năng sổ khách điện tử theo từng chi nhánh.</li>
</ul>
<h3>Kết quả &amp; Lợi ích</h3>
<ul>
<li>Giảm chi phí nhân công cho chủ đầu tư, đồng thời tối ưu công tác quản lý hội viên và gói dịch vụ một cách đơn giản, chính xác.</li>
<li>Loại bỏ nhược điểm bảo mật kém và sai sót dữ liệu của sổ ghi chép giấy thủ công.</li>
<li>Người dùng dễ dàng xem thông báo và biểu phí trực tiếp trên màn hình khi ra vào phòng mà không cần bảng thông báo riêng.</li>
</ul>',
    ],
    [
        'slug'   => 'kiosk-android-dang-ky-goi-hoi-vien-trung-tam-fitness',
        'date'   => '2022-11-14 09:00:00',
        'title'  => 'Kiosk Android phục vụ mua và đăng ký gói hội viên tại trung tâm Fitness',
        'thumb'  => 'https://cdn.posbank.com/uploads/case_study/case_study_th_20221114_1668411982.jpg',
        'detail' => 'https://cdn.posbank.com/uploads/case_study/case_study_image_20221114_1668411982.jpg',
        'body'   => '<h3>Giới thiệu khách hàng</h3>
<p>Một chuỗi trung tâm thể hình (Fitness Center) nhượng quyền khu vực tại Hàn Quốc đã phát triển ứng dụng quản lý hội viên riêng và mở rộng cung cấp các dịch vụ bổ sung như bán đồ uống dinh dưỡng ngay trên ứng dụng.</p>
<h3>Mục tiêu của khách hàng</h3>
<ul>
<li>Chuyển đổi quy trình bán gói hội viên sang Kiosk để học viên tự chọn và thanh toán.</li>
<li>Đồng bộ hoạt động giữa Kiosk lắp đặt tại phòng tập với ứng dụng quản lý hội viên đang sử dụng.</li>
</ul>
<h3>Thách thức</h3>
<ul>
<li>Các loại thẻ tập rất đa dạng (vé ngày, gói 1 tháng, 3 tháng...) kèm nhiều dịch vụ tùy chọn như thuê tủ đồ, đồng phục tập, huấn luyện viên cá nhân (PT), đòi hỏi giao diện hiển thị trực quan và dễ chọn mua.</li>
<li>Cần sử dụng hệ điều hành di động để dễ dàng liên kết và cập nhật định kỳ cùng ứng dụng quản lý hội viên hiện có.</li>
</ul>
<h3>Giải pháp</h3>
<ul>
<li>Lắp đặt Kiosk màn hình lớn 27 inch giúp hội viên dễ dàng xem và chọn mua vé tập hoặc dịch vụ tùy chọn.</li>
<li>Lựa chọn hệ điều hành Android và tích hợp trực tiếp với ứng dụng sẵn có, mang lại sự thuận tiện cho cả quản trị viên lẫn hội viên.</li>
</ul>
<h3>Kết quả &amp; Lợi ích</h3>
<ul>
<li>Giảm tải công việc bán thẻ thủ công tại quầy lễ tân, mang lại sự hài lòng cho cả nhân viên quản lý và người tập nhờ quy trình đơn giản.</li>
<li>Nền tảng Android giúp quản lý danh mục sản phẩm/gói tập linh hoạt và dễ dàng nhân rộng ra toàn hệ thống nhượng quyền.</li>
</ul>',
    ],
    [
        'slug'   => 'he-thong-kiosk-tu-thanh-toan-cho-chuoi-thuc-an-nhanh-ga-ran',
        'date'   => '2022-08-05 09:00:00',
        'title'  => 'Triển khai hệ thống Kiosk tự thanh toán cho chuỗi thức ăn nhanh chuyên về gà rán',
        'thumb'  => 'https://cdn.posbank.com/uploads/case_study/case_study_th_20220805_1659685490.jpg',
        'detail' => 'https://cdn.posbank.com/uploads/case_study/case_study_image_20220805_1659685687.jpg',
        'body'   => '<h3>Giới thiệu khách hàng</h3>
<p>Một thương hiệu nhà hàng thức ăn nhanh phong cách Mỹ chuyên về gà rán đang vận hành chuỗi nhượng quyền tại Hàn Quốc.</p>
<h3>Mục tiêu của khách hàng</h3>
<ul>
<li>Đặc thù ngành thức ăn nhanh đòi hỏi phải rút ngắn thời gian chờ đợi của khách hàng và tăng tốc độ xử lý đơn hàng.</li>
<li>Xây dựng hệ thống tự gọi món không tiếp xúc để nâng cao hiệu suất làm việc của nhân viên.</li>
</ul>
<h3>Thách thức</h3>
<ul>
<li>Phần cứng cần gọn gàng để có thể bố trí nhiều Kiosk cùng lúc nhằm đáp ứng lượng đơn lớn vào giờ cao điểm.</li>
<li>Cần linh hoạt phương thức lắp đặt phù hợp với không gian và phong cách của từng cửa hàng.</li>
</ul>
<h3>Giải pháp</h3>
<ul>
<li>Trang bị CPU hiệu năng cao đủ khả năng xử lý khối lượng đơn hàng lớn trong thời gian ngắn và tương thích đa dạng phương thức thanh toán.</li>
<li>Lắp đặt dòng Kiosk 21.5 inch linh hoạt theo nhiều kiểu tùy không gian từng chi nhánh: dạng chân đứng (Stand-type), đặt bàn (Table-top) và treo tường (Wall-mount) nhằm tối ưu diện tích.</li>
</ul>
<h3>Kết quả &amp; Lợi ích</h3>
<ul>
<li>Nhân viên cửa hàng giảm áp lực tiếp đón giờ cao điểm và hài lòng hơn với công việc.</li>
<li>Chủ cửa hàng tăng doanh số và lợi nhuận nhờ tối ưu chi phí nhân sự.</li>
<li>Khách hàng đánh giá cao sự tiện lợi của trải nghiệm tự đặt món và thanh toán không tiếp xúc.</li>
</ul>',
    ],
];

foreach ($cases as $cs) {
    $existing_case = get_page_by_path($cs['slug'], OBJECT, 'pb_case');
    $case_arr      = [
        'post_type'    => 'pb_case',
        'post_status'  => 'publish',
        'post_date'    => $cs['date'],
        'post_name'    => $cs['slug'],
        'post_title'   => $cs['title'],
        'post_content' => $cs['body'],
        'post_excerpt' => wp_trim_words(wp_strip_all_tags($cs['body']), 30),
    ];
    $cid = $existing_case
        ? wp_update_post(array_merge($case_arr, ['ID' => $existing_case->ID]))
        : wp_insert_post($case_arr);
    if ($cid && !is_wp_error($cid)) {
        update_post_meta($cid, '_pb_case_image', $map_url($cs['thumb']));
        update_post_meta($cid, '_pb_case_detail_image', $map_url($cs['detail']));
        update_post_meta($cid, '_pb_seeded', '1');
    }
}
echo "Seeded " . count($cases) . " authentic POSBANK Case Studies (translated to Vietnamese).\n";

// 6. Seed REAL FAQs from posbank.com/support/faq.php (faithfully translated to Vietnamese)
$faq_data = [
    ['cat' => 'POS MONITOR', 'q' => 'Xử lý sự cố Màn hình cảm ứng – Vấn đề hiển thị LCD', 'a' => "Hiện tượng hệ thống POS: Màn hình bị nhấp nháy.\n1. Kiểm tra kết nối cáp cao áp (inverter cable).\n2. Thay thế cáp inverter.\n3. Thay thế tấm nền LCD."],
    ['cat' => 'POS PRINTER', 'q' => 'Xử lý sự cố Máy in POS – Chạy kiểm tra tự động (Printer Self Test)', 'a' => "Quy trình chạy Self Test:\n1. Tắt nguồn máy in.\n2. Nhấn giữ nút Feed đồng thời bật nguồn máy in.\n3. Máy in sẽ tự động in ra thông tin thiết bị và các thông số cài đặt hiện tại.\n4. Tắt máy in rồi bật lại, chạy phần mềm POS và kiểm tra xem máy in đã in đúng thông tin hay chưa."],
    ['cat' => 'POS TERMINAL', 'q' => 'Xử lý sự cố Hệ thống POS – Lỗi khởi động (Booting Issues)', 'a' => "Hiện tượng hệ thống POS: Tự khởi động lại trong quá trình vận hành.\n1. Kiểm tra kết nối cáp SATA.\n2. Kiểm tra tình trạng bộ nhớ RAM."],
    ['cat' => 'POS TERMINAL', 'q' => 'Xử lý sự cố Hệ thống POS – Lỗi nguồn điện (Power Issues)', 'a' => "Hiện tượng hệ thống POS: Máy tắt đột ngột và không khởi động được.\n1. Kiểm tra kết nối dây nguồn AC.\n2. Kiểm tra kết nối nguồn trên bo mạch chủ (mainboard).\n3. Kiểm tra cài đặt/trạng thái CPU.\n4. Kiểm tra cài đặt bộ nhớ DRAM.\n5. Kiểm tra kết nối cáp nút nguồn.\n6. Thay thử bộ chuyển đổi nguồn (Power Adapter)."],
    ['cat' => 'POS TERMINAL', 'q' => 'Xử lý sự cố Hệ thống POS – Lỗi màn hình cảm ứng (Touch-screen Issues)', 'a' => "Hiện tượng hệ thống POS: Màn hình cảm ứng không nhận thao tác chạm.\n1. Kiểm tra kết nối cáp màn hình cảm ứng.\n2. Kiểm tra kết nối cáp giữa bo mạch chủ và màn hình LCD.\n3. Kiểm tra thiết lập trong BIOS."],
    ['cat' => 'POS TERMINAL', 'q' => 'Xử lý sự cố Hệ thống POS – Lỗi đèn nền LCD / USB', 'a' => "Hiện tượng hệ thống POS: Đèn nền màn hình LCD không sáng.\n1. Kiểm tra kết nối cáp màn hình LCD.\n2. Kiểm tra kết nối cáp inverter.\n3. Thay thế cáp inverter.\n4. Thay thế tấm nền LCD."],
    ['cat' => 'POS PERIPHERALS', 'q' => 'Xử lý sự cố Hệ thống POS – Lỗi đầu đọc thẻ từ (MSR Issues)', 'a' => "Hiện tượng hệ thống POS: Đầu đọc thẻ từ MSR không phản hồi.\n1. Kiểm tra kết nối cáp đầu đọc MSR.\n2. Kiểm tra kết nối cáp giữa bo mạch chủ và LCD.\n3. Kiểm tra kết nối cáp trên bo mạch MSR."],
];

$fOrder = 1;
foreach ($faq_data as $fd) {
    $t = term_exists($fd['cat'], 'pb_faq_cat');
    if (!$t) {
        $t = wp_insert_term($fd['cat'], 'pb_faq_cat');
    }
    $tid = !is_wp_error($t) ? (int) (is_array($t) ? $t['term_id'] : $t) : 0;

    $slug         = sanitize_title(wp_trim_words($fd['q'], 8, ''));
    $existing_faq = get_page_by_path($slug, OBJECT, 'pb_faq');
    $faq_arr      = [
        'post_type'    => 'pb_faq',
        'post_status'  => 'publish',
        'post_name'    => $slug,
        'post_title'   => $fd['q'],
        'post_content' => $fd['a'],
        'menu_order'   => $fOrder++,
    ];
    $fid = $existing_faq
        ? wp_update_post(array_merge($faq_arr, ['ID' => $existing_faq->ID]))
        : wp_insert_post($faq_arr);
    if ($fid && !is_wp_error($fid)) {
        if ($tid) {
            wp_set_object_terms($fid, [$tid], 'pb_faq_cat');
        }
        update_post_meta($fid, '_pb_seeded', '1');
    }
}
echo "Seeded " . count($faq_data) . " authentic POSBANK FAQs (translated to Vietnamese).\n";

flush_rewrite_rules();
echo "All POSBANK Vietnam data seeded & rewrite rules flushed!\n";
