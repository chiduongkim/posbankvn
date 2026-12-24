<?php
/**
 * Contact & Technical Inquiry Form Template Part (/lien-he/ & /lien-he-ky-thuat/).
 */

if (!defined('ABSPATH')) {
    exit;
}

$slug      = $args['slug'] ?? 'lien-he';
$is_tech   = ($slug === 'lien-he-ky-thuat');
$pre_model = isset($_GET['model']) ? sanitize_text_field(wp_unslash($_GET['model'])) : '';
$captcha   = function_exists('pb_generate_captcha') ? pb_generate_captcha() : ['token' => '', 'question' => ''];

$wish_left  = [
    'POS'             => 'POS',
    'POS Monitor'     => 'POS Monitor',
    'POS Printer'     => 'POS Printer',
    'POS Peripherals' => 'Thiết bị ngoại vi',
];
$wish_right = [
    'Kiosk'    => 'Kiosk',
    'Panel PC' => 'Panel PC',
    'Box PC'   => 'Box PC',
    'IoT'      => 'IoT',
    'OEM·ODM'  => 'OEM·ODM',
];
?>
<section class="sub-page-wrap">
    <ul class="page-tabs pb-tabs-compact">
        <li><a class="<?php echo !$is_tech ? 'on' : ''; ?>" href="<?php echo esc_url(home_url('/lien-he/')); ?>">Liên hệ báo giá</a></li>
        <li><a class="<?php echo $is_tech ? 'on' : ''; ?>" href="<?php echo esc_url(home_url('/lien-he-ky-thuat/')); ?>">Liên hệ kỹ thuật</a></li>
    </ul>

    <form class="tbl-wrap pb-ajax-inquiry" id="inquiryForm" method="post" autocomplete="off">
        <input type="hidden" name="inquiry_type" value="<?php echo $is_tech ? 'tech' : 'quote'; ?>">
        <input type="text" name="website_url" value="" tabindex="-1" autocomplete="off" class="pb-honeypot">

        <table class="tbw01">
            <tr>
                <th>Họ và tên <mark>*</mark></th>
                <td colspan="2">
                    <div class="form-item">
                        <input class="inp" name="full_name" placeholder="Họ và tên" type="text" required>
                    </div>
                </td>
            </tr>
            <tr>
                <th>Công ty <mark>*</mark></th>
                <td colspan="2">
                    <div class="form-item">
                        <input class="inp" name="company" placeholder="Tên công ty / đơn vị" type="text" required>
                    </div>
                </td>
            </tr>
            <tr>
                <th>Số điện thoại <mark>*</mark></th>
                <td colspan="2">
                    <div class="form-item">
                        <input class="inp" name="phone" placeholder="Số điện thoại" type="tel" required>
                    </div>
                </td>
            </tr>
            <tr>
                <th>E-mail <mark>*</mark></th>
                <td colspan="2">
                    <div class="form-item">
                        <input class="inp" name="email" placeholder="E-mail" type="email" required>
                    </div>
                </td>
            </tr>
            <tr>
                <th>Khu vực</th>
                <td colspan="2">
                    <div class="form-item">
                        <select class="inp" name="region">
                            <option value="Toàn quốc">Toàn quốc</option>
                            <option value="Miền Bắc – Hà Nội">Miền Bắc – Văn phòng Hà Nội</option>
                            <option value="Miền Trung – Đà Nẵng">Miền Trung – Chi nhánh Đà Nẵng</option>
                            <option value="Miền Nam – TP. Hồ Chí Minh">Miền Nam – Chi nhánh TP. Hồ Chí Minh</option>
                        </select>
                    </div>
                </td>
            </tr>

            <?php if ($is_tech): ?>
                <tr>
                    <th>Model sản phẩm <mark>*</mark></th>
                    <td colspan="2">
                        <div class="form-item">
                            <input class="inp" name="product_model" placeholder="Model sản phẩm" type="text" value="<?php echo esc_attr($pre_model); ?>" required>
                        </div>
                    </td>
                </tr>
                <tr>
                    <th>Số Serial <mark>*</mark></th>
                    <td colspan="2">
                        <div class="form-item">
                            <input class="inp" name="serial_no" placeholder="Số Serial thiết bị" type="text" required>
                        </div>
                    </td>
                </tr>
            <?php else: ?>
                <tr>
                    <th>Sản phẩm quan tâm</th>
                    <td>
                        <?php foreach ($wish_left as $val => $label): ?>
                            <div class="wish_div">
                                <input class="wish_input" type="checkbox" value="<?php echo esc_attr($val); ?>">
                                <?php echo esc_html($label); ?>
                            </div>
                        <?php endforeach; ?>
                    </td>
                    <td>
                        <?php foreach ($wish_right as $val => $label): ?>
                            <div class="wish_div">
                                <input class="wish_input" type="checkbox" value="<?php echo esc_attr($val); ?>">
                                <?php echo esc_html($label); ?>
                            </div>
                        <?php endforeach; ?>
                    </td>
                </tr>
                <?php if ($pre_model): ?>
                    <tr>
                        <th>Model chọn trước</th>
                        <td colspan="2">
                            <div class="form-item">
                                <input class="inp" name="product_model" type="text" value="<?php echo esc_attr($pre_model); ?>">
                            </div>
                        </td>
                    </tr>
                <?php else: ?>
                    <input type="hidden" name="product_model" value="">
                <?php endif; ?>
            <?php endif; ?>

            <tr>
                <th>Nội dung <mark>*</mark></th>
                <td colspan="2">
                    <div class="form-item">
                        <textarea class="textarea" name="message" placeholder="Nhập nội dung yêu cầu..." required></textarea>
                    </div>
                </td>
            </tr>
            <tr>
                <th>Mã xác nhận <mark>*</mark></th>
                <td colspan="2">
                    <input type="hidden" name="captcha_token" value="<?php echo esc_attr($captcha['token']); ?>">
                    <div class="pb-captcha-wrap">
                        <span class="pb-captcha-badge" data-captcha-question><?php echo esc_html($captcha['question']); ?></span>
                        <div class="form-item pb-captcha-input-wrap">
                            <input class="inp" name="captcha_answer" type="text" inputmode="numeric" placeholder="Nhập kết quả" required>
                        </div>
                        <button type="button" class="pb-captcha-refresh" data-refresh-captcha>↻ Đổi mã</button>
                    </div>
                </td>
            </tr>
        </table>

        <div class="pb-form-alert"></div>

        <div class="page-btn-wrap">
            <button class="btn-blue submit-btn" type="submit">Gửi yêu cầu</button>
            <button class="btn-gray reset-btn" type="reset">Làm lại</button>
        </div>
    </form>
</section>
