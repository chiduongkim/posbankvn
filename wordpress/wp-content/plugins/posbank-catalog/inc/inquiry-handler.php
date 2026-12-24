<?php
/**
 * Anti-spam CAPTCHA, IP Rate Limiting, and AJAX Inquiry Handlers.
 */

if (!defined('ABSPATH')) {
    exit;
}

function pb_get_client_ip(): string {
    $ip = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
    return preg_replace('/[^0-9a-fA-F:.,]/', '', $ip) ?: '127.0.0.1';
}

function pb_generate_captcha(): array {
    $a   = wp_rand(2, 15);
    $b   = wp_rand(1, 9);
    $ops = ['+', '-'];
    $op  = $ops[wp_rand(0, 1)];

    if ($op === '-' && $a < $b) {
        [$a, $b] = [$b, $a];
    }

    $ans   = ($op === '+') ? ($a + $b) : ($a - $b);
    $token = wp_generate_password(24, false, false);
    set_transient('pb_cap_' . $token, (string) $ans, 15 * MINUTE_IN_SECONDS);

    return [
        'token'    => $token,
        'question' => sprintf('%d %s %d = ?', $a, $op, $b),
    ];
}

function pb_verify_captcha(string $token, string $answer): bool {
    $token = preg_replace('/[^a-zA-Z0-9]/', '', $token);
    if (!$token || $answer === '') {
        return false;
    }

    $expected = get_transient('pb_cap_' . $token);
    if ($expected === false) {
        return false;
    }

    delete_transient('pb_cap_' . $token);
    return hash_equals((string) $expected, trim($answer));
}

function pb_check_rate_limit(string $bucket = 'inquiry', int $max_attempts = 3, int $cooldown_sec = 30, int $window_sec = 600): array {
    $ip_hash      = md5(pb_get_client_ip());
    $cooldown_key = 'pb_rl_cd_' . $bucket . '_' . $ip_hash;
    $window_key   = 'pb_rl_win_' . $bucket . '_' . $ip_hash;

    if ($cooldown_sec > 0 && get_transient($cooldown_key)) {
        return [
            'allowed' => false,
            'message' => sprintf('Bạn vừa gửi yêu cầu. Vui lòng đợi %d giây trước khi gửi tiếp.', $cooldown_sec),
        ];
    }

    $count = (int) get_transient($window_key);
    if ($count >= $max_attempts) {
        return [
            'allowed' => false,
            'message' => sprintf('Bạn đã vượt quá giới hạn gửi (tối đa %d lần / %d phút). Vui lòng thử lại sau ít phút.', $max_attempts, (int) ceil($window_sec / 60)),
        ];
    }

    if ($cooldown_sec > 0) {
        set_transient($cooldown_key, 1, $cooldown_sec);
    }
    set_transient($window_key, $count + 1, $window_sec);

    return ['allowed' => true, 'message' => ''];
}

/**
 * Send email notification to Multimex sales/technical inbox when a new inquiry is saved.
 */
function pb_send_inquiry_notification(int $post_id, array $data): bool {
    $info = function_exists('pb_get_company_info') ? pb_get_company_info() : [];
    $type = $data['type'] ?? 'quote';

    if ($type === 'tech') {
        $to = $info['support_email'] ?? ($info['email'] ?? '');
    } else {
        $to = $info['email'] ?? '';
    }
    if (!is_email($to)) {
        $to = (string) get_option('admin_email');
    }
    if (!is_email($to)) {
        return false;
    }

    $type_label = ($type === 'tech') ? 'Hỗ trợ kỹ thuật' : 'Yêu cầu báo giá';
    $subject    = sprintf(
        '[POSBANK VN] %s #%d - %s',
        $type_label,
        $post_id,
        preg_replace('/[\r\n]+/', ' ', (string) ($data['name'] ?? ''))
    );

    $lines = [
        'Hệ thống website POSBANK Việt Nam vừa tiếp nhận một yêu cầu mới từ khách hàng:',
        '',
        'Mã yêu cầu: #' . $post_id,
        'Phân loại: ' . $type_label,
        'Họ và tên: ' . ($data['name'] ?? ''),
        'Công ty: ' . ($data['company'] ?? ''),
        'Số điện thoại: ' . ($data['phone'] ?? ''),
        'Email: ' . ($data['email'] ?? ''),
    ];
    if (!empty($data['region'])) {
        $lines[] = 'Khu vực phụ trách: ' . $data['region'];
    }
    if (!empty($data['product'])) {
        $lines[] = 'Sản phẩm quan tâm / Model: ' . $data['product'];
    }
    if (!empty($data['serial'])) {
        $lines[] = 'Số Serial: ' . $data['serial'];
    }
    $lines[] = '';
    $lines[] = 'Nội dung chi tiết:';
    $lines[] = (string) ($data['message'] ?? '');
    $lines[] = '';
    $lines[] = 'Xem và cập nhật trạng thái trong quản trị: ' . admin_url('post.php?post=' . $post_id . '&action=edit');

    $headers = ['Content-Type: text/plain; charset=UTF-8'];
    $reply_email = sanitize_email((string) ($data['email'] ?? ''));
    if (is_email($reply_email)) {
        $reply_name = trim(preg_replace('/[\r\n"<>]+/', '', (string) ($data['name'] ?? '')));
        $headers[]  = $reply_name !== ''
            ? sprintf('Reply-To: %s <%s>', $reply_name, $reply_email)
            : sprintf('Reply-To: %s', $reply_email);
    }

    return (bool) wp_mail($to, $subject, implode("\n", $lines), $headers);
}

function pb_handle_refresh_captcha(): void {
    check_ajax_referer('pb_inquiry_nonce', 'nonce');
    $rl = pb_check_rate_limit('captcha_refresh', 20, 0, 10 * MINUTE_IN_SECONDS);
    if (!$rl['allowed']) {
        wp_send_json_error(['message' => $rl['message']]);
    }
    wp_send_json_success(pb_generate_captcha());
}
add_action('wp_ajax_pb_refresh_captcha', 'pb_handle_refresh_captcha');
add_action('wp_ajax_nopriv_pb_refresh_captcha', 'pb_handle_refresh_captcha');

function pb_handle_inquiry_ajax(): void {
    check_ajax_referer('pb_inquiry_nonce', 'nonce');

    $honeypot = trim((string) wp_unslash($_POST['website_url'] ?? ''));
    if ($honeypot !== '') {
        wp_send_json_error(['message' => 'Yêu cầu không hợp lệ.']);
    }

    $type = sanitize_text_field(wp_unslash($_POST['inquiry_type'] ?? 'quote'));
    if (!in_array($type, ['quote', 'tech', 'newsletter'], true)) {
        $type = 'quote';
    }

    $name    = sanitize_text_field(wp_unslash($_POST['full_name'] ?? ''));
    $company = sanitize_text_field(wp_unslash($_POST['company'] ?? ''));
    $phone   = sanitize_text_field(wp_unslash($_POST['phone'] ?? ''));
    $email   = sanitize_email(wp_unslash($_POST['email'] ?? ''));
    $region  = sanitize_text_field(wp_unslash($_POST['region'] ?? ''));
    $product = sanitize_text_field(wp_unslash($_POST['product_model'] ?? ''));
    $serial  = sanitize_text_field(wp_unslash($_POST['serial_no'] ?? ''));
    $message = sanitize_textarea_field(wp_unslash($_POST['message'] ?? ''));

    if ($type === 'newsletter') {
        if (empty($email) || !is_email($email)) {
            wp_send_json_error(['message' => 'Vui lòng nhập địa chỉ Email hợp lệ.']);
        }
        $rl = pb_check_rate_limit('newsletter');
        if (!$rl['allowed']) {
            wp_send_json_error(['message' => $rl['message']]);
        }

        $existing = get_posts([
            'post_type'      => 'pb_inquiry',
            'post_status'    => 'any',
            'posts_per_page' => 1,
            'fields'         => 'ids',
            'meta_query'     => [
                ['key' => '_pb_inq_type', 'value' => 'newsletter'],
                ['key' => '_pb_inq_email', 'value' => $email],
            ],
        ]);
        if (!empty($existing)) {
            wp_send_json_success(['message' => 'Email này đã được đăng ký nhận bản tin trước đó.']);
        }

        $post_id = wp_insert_post([
            'post_type'   => 'pb_inquiry',
            'post_status' => 'publish',
            'post_title'  => '[Đăng ký bản tin] ' . $email,
        ]);
        if ($post_id && !is_wp_error($post_id)) {
            update_post_meta($post_id, '_pb_inq_type', 'newsletter');
            update_post_meta($post_id, '_pb_inq_email', $email);
            update_post_meta($post_id, '_pb_inq_status', 'done');
        }

        wp_send_json_success(['message' => 'Đăng ký nhận bản tin thành công.']);
    }

    $cap_token  = sanitize_text_field(wp_unslash($_POST['captcha_token'] ?? ''));
    $cap_answer = sanitize_text_field(wp_unslash($_POST['captcha_answer'] ?? ''));
    if (!pb_verify_captcha($cap_token, $cap_answer)) {
        wp_send_json_error([
            'message' => 'Mã xác nhận (CAPTCHA) chưa đúng hoặc đã hết hạn. Vui lòng nhập lại.',
            'captcha' => pb_generate_captcha(),
        ]);
    }

    if (empty($name) || empty($company) || empty($phone) || empty($email) || !is_email($email) || empty($message)) {
        wp_send_json_error([
            'message' => 'Vui lòng điền đầy đủ các trường bắt buộc (*).',
            'captcha' => pb_generate_captcha(),
        ]);
    }

    if ($type === 'tech' && (empty($product) || empty($serial))) {
        wp_send_json_error([
            'message' => 'Vui lòng nhập Model sản phẩm và Số Serial (*).',
            'captcha' => pb_generate_captcha(),
        ]);
    }

    $rl = pb_check_rate_limit('inquiry');
    if (!$rl['allowed']) {
        wp_send_json_error([
            'message' => $rl['message'],
            'captcha' => pb_generate_captcha(),
        ]);
    }

    $label       = ($type === 'tech') ? 'Kỹ thuật' : 'Báo giá';
    $title_parts = ["[$label]", $name];
    if ($company) {
        $title_parts[] = '– ' . $company;
    }
    if ($product) {
        $title_parts[] = '(' . $product . ')';
    }

    $post_id = wp_insert_post([
        'post_type'   => 'pb_inquiry',
        'post_status' => 'publish',
        'post_title'  => implode(' ', $title_parts),
    ]);

    if (is_wp_error($post_id) || !$post_id) {
        wp_send_json_error([
            'message' => 'Không thể gửi yêu cầu lúc này. Vui lòng thử lại sau.',
            'captcha' => pb_generate_captcha(),
        ]);
    }

    $meta_fields = [
        '_pb_inq_type'    => $type,
        '_pb_inq_name'    => $name,
        '_pb_inq_company' => $company,
        '_pb_inq_phone'   => $phone,
        '_pb_inq_email'   => $email,
        '_pb_inq_region'  => $region,
        '_pb_inq_product' => $product,
        '_pb_inq_serial'  => $serial,
        '_pb_inq_message' => $message,
        '_pb_inq_status'  => 'new',
    ];
    foreach ($meta_fields as $meta_key => $meta_val) {
        update_post_meta($post_id, $meta_key, $meta_val);
    }

    $mail_sent = pb_send_inquiry_notification($post_id, [
        'type'    => $type,
        'name'    => $name,
        'company' => $company,
        'phone'   => $phone,
        'email'   => $email,
        'region'  => $region,
        'product' => $product,
        'serial'  => $serial,
        'message' => $message,
    ]);
    update_post_meta($post_id, '_pb_inq_mail_sent', $mail_sent ? '1' : '0');

    wp_send_json_success([
        'id'      => $post_id,
        'message' => 'Đã tiếp nhận yêu cầu (Mã #' . $post_id . '). Chúng tôi sẽ phản hồi trong thời gian sớm nhất.',
        'captcha' => pb_generate_captcha(),
    ]);
}
add_action('wp_ajax_pb_submit_inquiry', 'pb_handle_inquiry_ajax');
add_action('wp_ajax_nopriv_pb_submit_inquiry', 'pb_handle_inquiry_ajax');
