<?php
/**
 * Multimex Vietnam & POSBANK VN Brand Settings Page in WP Admin.
 */

if (!defined('ABSPATH')) {
    exit;
}

add_action('admin_menu', function () {
    add_menu_page(
        'Thông tin Multimex',
        '7. Thông tin Multimex',
        'manage_options',
        'pb-multimex-settings',
        'pb_render_settings_page',
        'dashicons-building',
        26
    );
});

function pb_render_settings_page(): void {
    if (!current_user_can('manage_options')) {
        return;
    }

    $updated = false;
    if (isset($_POST['pb_settings_nonce']) && wp_verify_nonce($_POST['pb_settings_nonce'], 'pb_save_settings')) {
        $defaults = pb_default_company_settings();
        $clean    = [];
        foreach (array_keys($defaults) as $k) {
            if (isset($_POST[$k])) {
                $clean[$k] = sanitize_text_field(wp_unslash($_POST[$k]));
            }
        }
        update_option('pb_multimex_settings', $clean);
        $updated = true;
    }

    $info   = pb_get_company_info();
    $labels = [
        'company_name'    => 'Tên pháp nhân đầy đủ tại Việt Nam',
        'short_name'      => 'Tên thương hiệu đơn vị vận hành',
        'role_badge'      => 'Danh hiệu đại lý trên Header / Footer',
        'domain_vn'       => 'Tên miền chính thức dự kiến',
        'tax_code'        => 'Mã số thuế (MST)',
        'hq_hanoi'        => 'Trụ sở chính Hà Nội (Head Office)',
        'branch_danang'   => 'Chi nhánh Đà Nẵng (Đà Nẵng Branch)',
        'branch_hcm'      => 'Chi nhánh TP. Hồ Chí Minh (HCM Branch)',
        'tel_hn'          => 'Điện thoại Văn phòng Hà Nội',
        'tel_hcm'         => 'Điện thoại Văn phòng TP. Hồ Chí Minh',
        'hotline'         => 'Hotline Tư vấn & Báo giá toàn quốc',
        'email'           => 'Email Kinh doanh & Báo giá',
        'support_email'   => 'Email Hỗ trợ Kỹ thuật & Bảo hành',
        'website_mmx'     => 'Website chính thức của Multimex',
        'facebook_url'    => 'Fanpage Facebook của Multimex',
        'official_pr_url' => 'Link công bố Nhà phân phối chính thức POSBANK',
        'working_hours'   => 'Giờ làm việc & Hỗ trợ kỹ thuật',
    ];
    ?>
    <div class="wrap">
        <h1>Cấu hình POSBANK Việt Nam – Đơn vị vận hành: Multimex</h1>
        <p>Quản lý tập trung toàn bộ thông tin liên hệ, hệ thống chi nhánh Hà Nội – Đà Nẵng – TP.HCM và kênh tư vấn của Multimex hiển thị xuyên suốt trên Header, Footer và các trang Liên hệ / Hỗ trợ.</p>

        <?php if ($updated): ?>
            <div class="notice notice-success is-dismissible"><p>Đã lưu cấu hình thông tin Multimex Việt Nam thành công!</p></div>
        <?php endif; ?>

        <form method="post">
            <?php wp_nonce_field('pb_save_settings', 'pb_settings_nonce'); ?>
            <table class="form-table" role="presentation">
                <?php foreach ($labels as $key => $label): ?>
                    <tr>
                        <th scope="row"><label for="pb_<?php echo esc_attr($key); ?>"><?php echo esc_html($label); ?></label></th>
                        <td>
                            <input type="text"
                                   id="pb_<?php echo esc_attr($key); ?>"
                                   name="<?php echo esc_attr($key); ?>"
                                   value="<?php echo esc_attr($info[$key] ?? ''); ?>"
                                   class="regular-text pb-settings-input">
                        </td>
                    </tr>
                <?php endforeach; ?>
            </table>
            <?php submit_button('Lưu thông tin Multimex Việt Nam'); ?>
        </form>
    </div>
    <?php
}
