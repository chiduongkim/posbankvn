<?php
/**
 * WordPress Admin Meta Boxes, Save Hooks, and Custom Columns.
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Enqueue Admin CSS, JS, and WP Media Uploader on relevant admin screens.
 */
add_action('admin_enqueue_scripts', function ($hook) {
    global $post_type;

    $is_pb_screen = in_array($post_type, ['pb_product', 'pb_case', 'pb_inquiry'], true)
        || $hook === 'toplevel_page_pb-multimex-settings';

    if ($is_pb_screen) {
        wp_enqueue_style(
            'pb-catalog-admin',
            PB_CATALOG_URL . 'assets/css/admin.css',
            [],
            PB_CATALOG_VERSION
        );
    }

    if (in_array($hook, ['post.php', 'post-new.php'], true) && in_array($post_type, ['pb_product', 'pb_case'], true)) {
        wp_enqueue_media();
        wp_enqueue_script(
            'pb-catalog-admin-metaboxes',
            PB_CATALOG_URL . 'assets/js/admin-metaboxes.js',
            [],
            PB_CATALOG_VERSION,
            true
        );
    }
});

/**
 * Register Meta Boxes.
 */
add_action('add_meta_boxes', function () {
    add_meta_box(
        'pb_product_manager',
        'Quản trị dữ liệu sản phẩm POSBANK (Chuẩn cấu trúc hãng)',
        'pb_render_product_metabox',
        'pb_product',
        'normal',
        'high'
    );

    add_meta_box(
        'pb_case_meta',
        'Hình ảnh Case Study',
        'pb_render_case_metabox',
        'pb_case',
        'normal',
        'high'
    );

    add_meta_box(
        'pb_inquiry_details',
        'Thông tin Khách hàng & Xử lý Yêu cầu (Multimex CRM)',
        'pb_render_inquiry_metabox',
        'pb_inquiry',
        'normal',
        'high'
    );
});

/**
 * Product Meta Box (Tabbed Repeater UI).
 */
function pb_render_product_metabox(WP_Post $post): void {
    wp_nonce_field('pb_save_product_meta', 'pb_product_nonce');

    $cate          = get_post_meta($post->ID, '_pb_tagline_cate', true);
    $family_name   = get_post_meta($post->ID, '_pb_family_name', true);
    $family_image  = get_post_meta($post->ID, '_pb_family_image', true);
    $hero_image    = get_post_meta($post->ID, '_pb_hero_image', true);
    $featured_png  = get_post_meta($post->ID, '_pb_featured_png', true);
    $home_featured = get_post_meta($post->ID, '_pb_is_home_featured', true);
    $intro_title   = get_post_meta($post->ID, '_pb_intro_title', true);
    $intro_desc     = get_post_meta($post->ID, '_pb_intro_desc', true);
    $processor_info = get_post_meta($post->ID, '_pb_processor_info', true);
    $datasheet_url  = get_post_meta($post->ID, '_pb_datasheet_url', true);
    $icons_title   = get_post_meta($post->ID, '_pb_icons_title', true);

    $icons        = json_decode(get_post_meta($post->ID, '_pb_icons_json', true) ?: '[]', true) ?: [];
    $key_features = json_decode(get_post_meta($post->ID, '_pb_key_features_json', true) ?: '[]', true) ?: [];
    $specs        = json_decode(get_post_meta($post->ID, '_pb_specs_json', true) ?: '[]', true) ?: [];
    $downloads    = json_decode(get_post_meta($post->ID, '_pb_downloads_json', true) ?: '[]', true) ?: [];
    $blocks_raw   = get_post_meta($post->ID, '_pb_blocks_json', true) ?: '[]';
    ?>
    <div id="pb-product-metabox-root"
         data-icon-count="<?php echo count($icons); ?>"
         data-kf-count="<?php echo count($key_features); ?>"
         data-spec-count="<?php echo count($specs); ?>"
         data-dl-count="<?php echo count($downloads); ?>">

        <div class="pb-admin-tabs">
            <button type="button" class="pb-admin-tab active" data-tab="overview">1. Tổng quan &amp; Hình ảnh</button>
            <button type="button" class="pb-admin-tab" data-tab="icons">2. Icon đặc điểm (<?php echo count($icons); ?>)</button>
            <button type="button" class="pb-admin-tab" data-tab="features">3. Tính năng nổi bật (<?php echo count($key_features); ?>)</button>
            <button type="button" class="pb-admin-tab" data-tab="specs">4. Thông số kỹ thuật (<?php echo count($specs); ?> nhóm)</button>
            <button type="button" class="pb-admin-tab" data-tab="downloads">5. Tài liệu &amp; Khối chuyên sâu</button>
        </div>

        <!-- TAB 1: OVERVIEW -->
        <div class="pb-tab-panel active" id="pb-tab-overview">
            <div class="pb-grid-2">
                <div class="pb-field">
                    <label>Tiêu đề Hero sản phẩm (VD: APEXA® X-1500)</label>
                    <input type="text" name="pb_intro_title" value="<?php echo esc_attr($intro_title ?: $post->post_title); ?>">
                </div>
                <div class="pb-field">
                    <label>Nhãn phân khúc (VD: POS cao cấp Premium, POS dạng Module)</label>
                    <input type="text" name="pb_tagline_cate" value="<?php echo esc_attr($cate); ?>">
                </div>
            </div>

            <div class="pb-grid-2">
                <div class="pb-field">
                    <label>Tên Nhóm / Family trên trang Danh mục (VD: FORGED, APEXA)</label>
                    <input type="text" name="pb_family_name" value="<?php echo esc_attr($family_name); ?>">
                </div>
                <div class="pb-field">
                    <label>Hiển thị Slider Sản phẩm tiêu biểu Trang chủ</label>
                    <label class="pb-checkbox-label">
                        <input type="checkbox" name="pb_is_home_featured" value="1" <?php checked($home_featured, '1'); ?>>
                        Ghim sản phẩm này lên Slider trang chủ POSBANK Việt Nam
                    </label>
                </div>
            </div>

            <div class="pb-field">
                <label>Mô tả giới thiệu tổng quan (Tiếng Việt)</label>
                <textarea name="pb_intro_desc" rows="4"><?php echo esc_textarea($intro_desc); ?></textarea>
            </div>

            <div class="pb-field">
                <label>Thông tin Bộ vi xử lý (Hiển thị tại mục BỘ VI XỬ LÝ cuối trang sản phẩm)</label>
                <textarea name="pb_processor_info" rows="3" placeholder="VD: Intel® Core™ i3-1315U bộ nhớ đệm 10M, tối đa 4.50 GHz"><?php echo esc_textarea($processor_info); ?></textarea>
            </div>

            <div class="pb-grid-2">
                <div class="pb-field">
                    <label>Ảnh đại diện thẻ Danh mục (Card / Family Image)</label>
                    <div class="pb-media-row">
                        <input type="text" name="pb_family_image" id="pb_family_image" value="<?php echo esc_attr($family_image); ?>">
                        <button type="button" class="button pb-pick-media" data-target="pb_family_image">Chọn ảnh</button>
                    </div>
                    <?php if ($family_image): ?>
                        <img src="<?php echo esc_url(pb_media_url($family_image)); ?>" class="pb-media-preview" alt="">
                    <?php endif; ?>
                </div>
                <div class="pb-field">
                    <label>Ảnh nền Banner Hero trang chi tiết (Hero Background)</label>
                    <div class="pb-media-row">
                        <input type="text" name="pb_hero_image" id="pb_hero_image" value="<?php echo esc_attr($hero_image); ?>">
                        <button type="button" class="button pb-pick-media" data-target="pb_hero_image">Chọn ảnh</button>
                    </div>
                    <?php if ($hero_image): ?>
                        <img src="<?php echo esc_url(pb_media_url($hero_image)); ?>" class="pb-media-preview" alt="">
                    <?php endif; ?>
                </div>
            </div>

            <div class="pb-grid-2">
                <div class="pb-field">
                    <label>Ảnh PNG tách nền cho Slider Trang chủ (tùy chọn)</label>
                    <div class="pb-media-row">
                        <input type="text" name="pb_featured_png" id="pb_featured_png" value="<?php echo esc_attr($featured_png); ?>">
                        <button type="button" class="button pb-pick-media" data-target="pb_featured_png">Chọn ảnh</button>
                    </div>
                </div>
                <div class="pb-field">
                    <label>Link Datasheet PDF chính</label>
                    <div class="pb-media-row">
                        <input type="text" name="pb_datasheet_url" id="pb_datasheet_url" value="<?php echo esc_attr($datasheet_url); ?>">
                        <button type="button" class="button pb-pick-media" data-target="pb_datasheet_url">Tải PDF</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- TAB 2: ICONS -->
        <div class="pb-tab-panel" id="pb-tab-icons">
            <input type="hidden" name="pb_icons_present" value="1">
            <div class="pb-field">
                <label>Tiêu đề khối Icon đặc điểm (VD: HIỆU NĂNG MẠNH MẼ, TỐI ƯU CHI PHÍ)</label>
                <input type="text" name="pb_icons_title" value="<?php echo esc_attr($icons_title); ?>">
            </div>
            <div id="pb-icons-list">
                <?php foreach ($icons as $idx => $ic): ?>
                    <div class="pb-repeater-item">
                        <button type="button" class="pb-remove-btn" data-pb-remove>✕ Xóa</button>
                        <div class="pb-grid-2">
                            <div class="pb-field">
                                <label>Đường dẫn Icon</label>
                                <input type="text" name="pb_icons[<?php echo (int) $idx; ?>][icon]" value="<?php echo esc_attr($ic['icon'] ?? ''); ?>">
                            </div>
                            <div class="pb-field">
                                <label>Mô tả ngắn tiếng Việt</label>
                                <input type="text" name="pb_icons[<?php echo (int) $idx; ?>][label]" value="<?php echo esc_attr(str_replace("\n", ' / ', $ic['label'] ?? '')); ?>">
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <button type="button" class="button button-primary" id="pb-add-icon">+ Thêm Icon đặc điểm</button>
        </div>

        <!-- TAB 3: KEY FEATURES -->
        <div class="pb-tab-panel" id="pb-tab-features">
            <input type="hidden" name="pb_kf_present" value="1">
            <div id="pb-kf-list">
                <?php foreach ($key_features as $idx => $kf): ?>
                    <div class="pb-repeater-item">
                        <button type="button" class="pb-remove-btn" data-pb-remove>✕ Xóa</button>
                        <div class="pb-grid-2">
                            <div class="pb-field">
                                <label>Nhãn phụ (VD: LẮP ĐẶT, BẢO TRÌ)</label>
                                <input type="text" name="pb_kf[<?php echo (int) $idx; ?>][cate]" value="<?php echo esc_attr($kf['cate'] ?? ''); ?>">
                            </div>
                            <div class="pb-field">
                                <label>Tiêu đề tính năng</label>
                                <input type="text" name="pb_kf[<?php echo (int) $idx; ?>][title]" value="<?php echo esc_attr($kf['title'] ?? ''); ?>">
                            </div>
                        </div>
                        <div class="pb-field">
                            <label>Mô tả chi tiết</label>
                            <textarea name="pb_kf[<?php echo (int) $idx; ?>][desc]" rows="2"><?php echo esc_textarea($kf['desc'] ?? ''); ?></textarea>
                        </div>
                        <div class="pb-field">
                            <label>Hình ảnh minh họa</label>
                            <input type="text" name="pb_kf[<?php echo (int) $idx; ?>][image]" value="<?php echo esc_attr($kf['image'] ?? ''); ?>">
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <button type="button" class="button button-primary" id="pb-add-kf">+ Thêm Tính năng nổi bật</button>
        </div>

        <!-- TAB 4: SPECIFICATIONS -->
        <div class="pb-tab-panel" id="pb-tab-specs">
            <input type="hidden" name="pb_specs_present" value="1">
            <p class="pb-help-note">Quản lý bảng thông số kỹ thuật theo từng nhóm (Hệ thống, Màn hình, Cổng kết nối, Nguồn điện, Kích thước...). Hệ thống tự động chuẩn hóa tiêu đề tiếng Việt ngoài giao diện.</p>
            <div id="pb-specs-list">
                <?php foreach ($specs as $gIdx => $grp): ?>
                    <div class="pb-spec-group" data-gidx="<?php echo (int) $gIdx; ?>">
                        <button type="button" class="pb-remove-btn" data-pb-remove>✕ Xóa nhóm</button>
                        <div class="pb-field pb-field--narrow">
                            <label>Tên nhóm thông số</label>
                            <input type="text" name="pb_specs[<?php echo (int) $gIdx; ?>][group]" value="<?php echo esc_attr($grp['group'] ?? ''); ?>">
                        </div>
                        <div class="pb-spec-rows">
                            <?php foreach (($grp['rows'] ?? []) as $rIdx => $row): ?>
                                <div class="pb-spec-row">
                                    <input type="text" name="pb_specs[<?php echo (int) $gIdx; ?>][rows][<?php echo (int) $rIdx; ?>][key]" value="<?php echo esc_attr($row['key'] ?? ''); ?>" placeholder="Thông số (VD: CPU)">
                                    <input type="text" name="pb_specs[<?php echo (int) $gIdx; ?>][rows][<?php echo (int) $rIdx; ?>][value]" value="<?php echo esc_attr(str_replace("\n", ' | ', $row['value'] ?? '')); ?>" placeholder="Giá trị">
                                    <button type="button" class="button" data-pb-remove>✕</button>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <button type="button" class="button pb-add-spec-row">+ Thêm dòng thông số</button>
                    </div>
                <?php endforeach; ?>
            </div>
            <button type="button" class="button button-primary" id="pb-add-spec-group">+ Thêm Nhóm thông số mới</button>
        </div>

        <!-- TAB 5: DOWNLOADS & BLOCKS -->
        <div class="pb-tab-panel" id="pb-tab-downloads">
            <input type="hidden" name="pb_downloads_present" value="1">
            <h4 class="pb-section-heading">Danh sách Tài liệu tải về (Datasheet / Manual / Driver)</h4>
            <div id="pb-dl-list">
                <?php foreach ($downloads as $idx => $dl): ?>
                    <div class="pb-repeater-item">
                        <button type="button" class="pb-remove-btn" data-pb-remove>✕ Xóa</button>
                        <div class="pb-grid-2">
                            <div class="pb-field">
                                <label>Tên tài liệu</label>
                                <input type="text" name="pb_downloads[<?php echo (int) $idx; ?>][title]" value="<?php echo esc_attr($dl['title'] ?? ''); ?>">
                            </div>
                            <div class="pb-field">
                                <label>Ngày cập nhật</label>
                                <input type="text" name="pb_downloads[<?php echo (int) $idx; ?>][date]" value="<?php echo esc_attr($dl['date'] ?? ''); ?>">
                            </div>
                        </div>
                        <div class="pb-field">
                            <label>URL tải về (PDF / ZIP)</label>
                            <input type="text" name="pb_downloads[<?php echo (int) $idx; ?>][url]" value="<?php echo esc_attr($dl['url'] ?? ''); ?>">
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <button type="button" class="button button-primary" id="pb-add-dl">+ Thêm Tài liệu</button>

            <hr class="pb-divider">
            <div class="pb-field">
                <label>Dữ liệu các khối trình bày chuyên sâu (Display / Processor / Design / Connectivity JSON)</label>
                <textarea name="pb_blocks_json" rows="6" class="pb-code-textarea"><?php echo esc_textarea($blocks_raw); ?></textarea>
            </div>
        </div>
    </div>
    <?php
}

/**
 * Save Product Meta.
 */
add_action('save_post_pb_product', function ($post_id) {
    if (!isset($_POST['pb_product_nonce']) || !wp_verify_nonce($_POST['pb_product_nonce'], 'pb_save_product_meta')) {
        return;
    }
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    $text_fields = [
        'pb_intro_title'   => '_pb_intro_title',
        'pb_tagline_cate'  => '_pb_tagline_cate',
        'pb_family_name'   => '_pb_family_name',
        'pb_family_image'  => '_pb_family_image',
        'pb_hero_image'    => '_pb_hero_image',
        'pb_featured_png'  => '_pb_featured_png',
        'pb_datasheet_url' => '_pb_datasheet_url',
        'pb_icons_title'   => '_pb_icons_title',
    ];
    foreach ($text_fields as $input => $meta_key) {
        if (isset($_POST[$input])) {
            update_post_meta($post_id, $meta_key, sanitize_text_field(wp_unslash($_POST[$input])));
        }
    }

    if (isset($_POST['pb_intro_desc'])) {
        update_post_meta($post_id, '_pb_intro_desc', sanitize_textarea_field(wp_unslash($_POST['pb_intro_desc'])));
    }
    if (isset($_POST['pb_processor_info'])) {
        update_post_meta($post_id, '_pb_processor_info', sanitize_textarea_field(wp_unslash($_POST['pb_processor_info'])));
    }
    update_post_meta($post_id, '_pb_is_home_featured', !empty($_POST['pb_is_home_featured']) ? '1' : '0');

    if (!empty($_POST['pb_icons_present'])) {
        $icons = [];
        if (isset($_POST['pb_icons']) && is_array($_POST['pb_icons'])) {
            foreach (wp_unslash($_POST['pb_icons']) as $row) {
                if (!empty($row['label']) || !empty($row['icon'])) {
                    $icons[] = [
                        'icon'  => sanitize_text_field($row['icon'] ?? ''),
                        'label' => sanitize_text_field($row['label'] ?? ''),
                    ];
                }
            }
        }
        update_post_meta($post_id, '_pb_icons_json', wp_slash(wp_json_encode($icons, JSON_UNESCAPED_UNICODE)));
    }

    if (!empty($_POST['pb_kf_present'])) {
        $kfs = [];
        if (isset($_POST['pb_kf']) && is_array($_POST['pb_kf'])) {
            foreach (wp_unslash($_POST['pb_kf']) as $row) {
                if (!empty($row['title']) || !empty($row['desc'])) {
                    $kfs[] = [
                        'cate'  => sanitize_text_field($row['cate'] ?? ''),
                        'title' => sanitize_text_field($row['title'] ?? ''),
                        'desc'  => sanitize_textarea_field($row['desc'] ?? ''),
                        'image' => sanitize_text_field($row['image'] ?? ''),
                    ];
                }
            }
        }
        update_post_meta($post_id, '_pb_key_features_json', wp_slash(wp_json_encode($kfs, JSON_UNESCAPED_UNICODE)));
    }

    if (!empty($_POST['pb_specs_present'])) {
        $specs = [];
        if (isset($_POST['pb_specs']) && is_array($_POST['pb_specs'])) {
            foreach (wp_unslash($_POST['pb_specs']) as $grp) {
                $rows = [];
                foreach (($grp['rows'] ?? []) as $r) {
                    if (!empty($r['key']) || !empty($r['value'])) {
                        $rows[] = [
                            'key'   => sanitize_text_field($r['key'] ?? ''),
                            'value' => str_replace(' | ', "\n", sanitize_text_field($r['value'] ?? '')),
                        ];
                    }
                }
                if (!empty($grp['group']) || !empty($rows)) {
                    $specs[] = [
                        'group' => sanitize_text_field($grp['group'] ?? 'Thông số'),
                        'rows'  => $rows,
                    ];
                }
            }
        }
        update_post_meta($post_id, '_pb_specs_json', wp_slash(wp_json_encode($specs, JSON_UNESCAPED_UNICODE)));
    }

    if (!empty($_POST['pb_downloads_present'])) {
        $dls = [];
        if (isset($_POST['pb_downloads']) && is_array($_POST['pb_downloads'])) {
            foreach (wp_unslash($_POST['pb_downloads']) as $dl) {
                if (!empty($dl['title']) && !empty($dl['url'])) {
                    $dls[] = [
                        'title' => sanitize_text_field($dl['title']),
                        'date'  => sanitize_text_field($dl['date'] ?? ''),
                        'url'   => esc_url_raw($dl['url']),
                    ];
                }
            }
        }
        update_post_meta($post_id, '_pb_downloads_json', wp_slash(wp_json_encode($dls, JSON_UNESCAPED_UNICODE)));
    }

    if (isset($_POST['pb_blocks_json'])) {
        $decoded = json_decode(wp_unslash($_POST['pb_blocks_json']), true);
        if (is_array($decoded)) {
            update_post_meta($post_id, '_pb_blocks_json', wp_slash(wp_json_encode($decoded, JSON_UNESCAPED_UNICODE)));
        }
    }
});

/**
 * Case Study Meta Box.
 */
function pb_render_case_metabox(WP_Post $post): void {
    wp_nonce_field('pb_save_case_meta', 'pb_case_nonce');
    $thumb  = get_post_meta($post->ID, '_pb_case_image', true);
    $detail = get_post_meta($post->ID, '_pb_case_detail_image', true);
    ?>
    <div class="pb-grid-2">
        <div class="pb-field">
            <label for="pb_case_image">Ảnh đại diện danh sách (Thumbnail)</label>
            <input type="text" id="pb_case_image" name="pb_case_image" value="<?php echo esc_attr($thumb); ?>">
        </div>
        <div class="pb-field">
            <label for="pb_case_detail_image">Ảnh minh họa chi tiết bài viết</label>
            <input type="text" id="pb_case_detail_image" name="pb_case_detail_image" value="<?php echo esc_attr($detail); ?>">
        </div>
    </div>
    <?php
}

add_action('save_post_pb_case', function ($post_id) {
    if (!isset($_POST['pb_case_nonce']) || !wp_verify_nonce($_POST['pb_case_nonce'], 'pb_save_case_meta')) {
        return;
    }
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }
    foreach (['pb_case_image' => '_pb_case_image', 'pb_case_detail_image' => '_pb_case_detail_image'] as $in => $mk) {
        if (isset($_POST[$in])) {
            update_post_meta($post_id, $mk, sanitize_text_field(wp_unslash($_POST[$in])));
        }
    }
});

/**
 * Inquiry Details Meta Box (Multimex Sales & Technical CRM).
 */
function pb_render_inquiry_metabox(WP_Post $post): void {
    wp_nonce_field('pb_save_inq_meta', 'pb_inq_nonce');
    $status = get_post_meta($post->ID, '_pb_inq_status', true) ?: 'new';
    $note   = get_post_meta($post->ID, '_pb_inq_admin_note', true);
    $mail_sent_raw = get_post_meta($post->ID, '_pb_inq_mail_sent', true);
    $mail_status   = '';
    if ($mail_sent_raw === '1') {
        $mail_status = 'Đã gửi email thông báo thành công';
    } elseif ($mail_sent_raw === '0') {
        $mail_status = 'Chưa gửi được email (cần kiểm tra cấu hình SMTP)';
    }

    $fields = [
        'Loại yêu cầu'         => get_post_meta($post->ID, '_pb_inq_type', true),
        'Họ và tên'            => get_post_meta($post->ID, '_pb_inq_name', true),
        'Doanh nghiệp'         => get_post_meta($post->ID, '_pb_inq_company', true),
        'Số điện thoại'        => get_post_meta($post->ID, '_pb_inq_phone', true),
        'Email'                => get_post_meta($post->ID, '_pb_inq_email', true),
        'Khu vực phụ trách'    => get_post_meta($post->ID, '_pb_inq_region', true),
        'Sản phẩm quan tâm'    => get_post_meta($post->ID, '_pb_inq_product', true),
        'Số lượng dự kiến'     => get_post_meta($post->ID, '_pb_inq_quantity', true),
        'Số Serial (nếu có)'   => get_post_meta($post->ID, '_pb_inq_serial', true),
        'Tiêu đề'              => get_post_meta($post->ID, '_pb_inq_subject', true),
        'Thông báo Email'      => $mail_status,
    ];
    ?>
    <table class="widefat striped pb-inquiry-table">
        <tbody>
        <?php foreach ($fields as $label => $val): ?>
            <?php if (!$val) continue; ?>
            <tr>
                <th><?php echo esc_html($label); ?></th>
                <td><?php echo esc_html($val); ?></td>
            </tr>
        <?php endforeach; ?>
        <tr>
            <th>Nội dung chi tiết</th>
            <td class="pb-inquiry-message"><?php echo esc_html(get_post_meta($post->ID, '_pb_inq_message', true)); ?></td>
        </tr>
        </tbody>
    </table>
    <p>
        <label for="pb_inq_status"><strong>Trạng thái xử lý tại Multimex:</strong></label>
        <select id="pb_inq_status" name="pb_inq_status">
            <option value="new" <?php selected($status, 'new'); ?>>🔴 Mới tiếp nhận</option>
            <option value="processing" <?php selected($status, 'processing'); ?>>🟡 Đang tư vấn / Kiểm tra kỹ thuật</option>
            <option value="quoted" <?php selected($status, 'quoted'); ?>>🔵 Đã gửi báo giá</option>
            <option value="done" <?php selected($status, 'done'); ?>>🟢 Hoàn tất</option>
        </select>
    </p>
    <p>
        <label for="pb_inq_admin_note"><strong>Ghi chú nội bộ (Kinh doanh / Kỹ thuật Multimex):</strong></label><br>
        <textarea id="pb_inq_admin_note" name="pb_inq_admin_note" rows="3" class="pb-full-textarea"><?php echo esc_textarea($note); ?></textarea>
    </p>
    <?php
}

add_action('save_post_pb_inquiry', function ($post_id) {
    if (!isset($_POST['pb_inq_nonce']) || !wp_verify_nonce($_POST['pb_inq_nonce'], 'pb_save_inq_meta')) {
        return;
    }
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }
    if (isset($_POST['pb_inq_status'])) {
        $allowed_statuses = ['new', 'processing', 'quoted', 'done'];
        $status           = sanitize_text_field(wp_unslash($_POST['pb_inq_status']));
        if (in_array($status, $allowed_statuses, true)) {
            update_post_meta($post_id, '_pb_inq_status', $status);
        }
    }
    if (isset($_POST['pb_inq_admin_note'])) {
        update_post_meta($post_id, '_pb_inq_admin_note', sanitize_textarea_field(wp_unslash($_POST['pb_inq_admin_note'])));
    }
});

/**
 * Custom Admin Columns & Taxonomy Filter for Products and Inquiries.
 */
add_filter('manage_pb_product_posts_columns', function ($cols) {
    return [
        'cb'                   => $cols['cb'],
        'pb_thumb'             => 'Hình ảnh',
        'title'                => 'Tên Model',
        'pb_tagline'           => 'Phân khúc',
        'taxonomy-pb_category' => 'Danh mục',
        'taxonomy-pb_series'   => 'Dòng (Series)',
        'pb_featured'          => 'Trang chủ',
        'pb_spec_count'        => 'Thông số KT',
        'date'                 => 'Cập nhật',
    ];
});

add_action('manage_pb_product_posts_custom_column', function ($col, $post_id) {
    if ($col === 'pb_thumb') {
        $img = get_post_meta($post_id, '_pb_family_image', true) ?: get_post_meta($post_id, '_pb_hero_image', true);
        if ($img) {
            printf('<img src="%s" class="pb-admin-thumb" alt="">', esc_url(pb_media_url($img)));
        }
    } elseif ($col === 'pb_tagline') {
        echo esc_html(get_post_meta($post_id, '_pb_tagline_cate', true));
    } elseif ($col === 'pb_featured') {
        echo get_post_meta($post_id, '_pb_is_home_featured', true) === '1'
            ? '<span class="pb-featured-badge">★ Nổi bật</span>'
            : '—';
    } elseif ($col === 'pb_spec_count') {
        $specs = json_decode(get_post_meta($post_id, '_pb_specs_json', true) ?: '[]', true) ?: [];
        $rows  = 0;
        foreach ($specs as $g) {
            $rows += count($g['rows'] ?? []);
        }
        echo (int) $rows . ' mục';
    }
}, 10, 2);

add_action('restrict_manage_posts', function ($post_type) {
    if ($post_type !== 'pb_product') {
        return;
    }
    foreach (['pb_category' => 'Tất cả danh mục', 'pb_series' => 'Tất cả dòng Series'] as $tax => $all_label) {
        wp_dropdown_categories([
            'show_option_all' => $all_label,
            'taxonomy'        => $tax,
            'name'            => $tax,
            'orderby'         => 'name',
            'selected'        => $_GET[$tax] ?? '',
            'value_field'     => 'slug',
            'hierarchical'    => true,
            'hide_empty'      => false,
        ]);
    }
});

add_filter('manage_pb_inquiry_posts_columns', function ($cols) {
    return [
        'cb'         => $cols['cb'],
        'title'      => 'Yêu cầu',
        'pb_product' => 'Sản phẩm',
        'pb_contact' => 'Liên hệ',
        'pb_region'  => 'Chi nhánh Multimex',
        'pb_status'  => 'Trạng thái',
        'date'       => 'Thời gian',
    ];
});

add_action('manage_pb_inquiry_posts_custom_column', function ($col, $post_id) {
    if ($col === 'pb_product') {
        echo esc_html(get_post_meta($post_id, '_pb_inq_product', true) ?: '—');
    } elseif ($col === 'pb_contact') {
        echo esc_html(get_post_meta($post_id, '_pb_inq_phone', true)) . '<br><small>' . esc_html(get_post_meta($post_id, '_pb_inq_email', true)) . '</small>';
    } elseif ($col === 'pb_region') {
        echo esc_html(get_post_meta($post_id, '_pb_inq_region', true) ?: 'Toàn quốc');
    } elseif ($col === 'pb_status') {
        $st     = get_post_meta($post_id, '_pb_inq_status', true) ?: 'new';
        $labels = [
            'new'        => 'Mới',
            'processing' => 'Đang xử lý',
            'quoted'     => 'Đã báo giá',
            'done'       => 'Hoàn tất',
        ];
        if (isset($labels[$st])) {
            printf('<span class="pb-status-badge pb-status-badge--%s">%s</span>', esc_attr($st), esc_html($labels[$st]));
        } else {
            echo esc_html($st);
        }
    }
}, 10, 2);
