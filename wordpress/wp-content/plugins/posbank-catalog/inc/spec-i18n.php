<?php
/**
 * Vietnamese translations for POSBANK specification group headers and keys.
 * Strict rule: keep English only for abbreviations (CPU, RAM, COM, VFD, MSR, IC/EMV, TPH, MCBF, VESA...) and proper names.
 */

if (!defined('ABSPATH')) {
    exit;
}

function pb_translate_spec_group(string $group): string {
    static $map = [
        'System'                   => 'Hệ thống',
        'Display'                  => 'Màn hình hiển thị',
        'Touchscreen'              => 'Màn hình cảm ứng',
        'Interface'                => 'Cổng giao tiếp & Kết nối',
        'Power'                    => 'Nguồn điện',
        'Physical & Environmental' => 'Kích thước & Môi trường vận hành',
        'Options & Peripherals'    => 'Tùy chọn & Thiết bị ngoại vi',
        'Options'                  => 'Tùy chọn mở rộng',
        'Pedestal'                 => 'Chân đế Kiosk',
        'Print'                    => 'Thông số in',
        'Print Font'               => 'Phông chữ & Mã vạch',
        'Media'                    => 'Giấy in',
        'Reliability'              => 'Độ bền linh kiện',
        'General'                  => 'Thông số chung',
    ];

    return $map[trim($group)] ?? $group;
}

function pb_translate_spec_key(string $key): string {
    $norm = preg_replace('/\s+/', ' ', trim($key));

    static $map = [
        'Processors'                        => 'Bộ vi xử lý (CPU)',
        'Chipset'                           => 'Bộ vi mạch chủ',
        'Memory'                            => 'Bộ nhớ RAM',
        'Storage'                           => 'Ổ cứng lưu trữ',
        'RAID'                              => 'Hỗ trợ RAID',
        'Operating Systems'                 => 'Hệ điều hành hỗ trợ',
        'Suppport Mobile Operating Systems' => 'Hệ điều hành di động hỗ trợ',
        'Audio'                             => 'Âm thanh',
        'Type'                              => 'Loại màn hình',
        'Size'                              => 'Kích thước màn hình',
        'Resolution'                        => 'Độ phân giải',
        'Brightness'                        => 'Độ sáng',
        'Contrast Ratio'                    => 'Độ tương phản',
        'Response'                          => 'Thời gian phản hồi',
        'View Angle (U/D/R/L)'              => 'Góc nhìn (Trên/Dưới/Phải/Trái)',
        'Touchscreen'                       => 'Công nghệ cảm ứng',
        'Controller Interface'              => 'Giao tiếp điều khiển cảm ứng',
        'Display'                           => 'Ngõ ra màn hình',
        'VGA'                               => 'Cổng VGA',
        'HDMI'                              => 'Cổng HDMI',
        'USB'                               => 'Cổng USB',
        'USB (A Type)'                      => 'Cổng USB (Loại A)',
        'USB (B Type)'                      => 'Cổng USB (Loại B)',
        'Serial'                            => 'Cổng nối tiếp (COM)',
        'CashDrawer Port'                   => 'Cổng ngăn kéo đựng tiền',
        'Drawer'                            => 'Kết nối ngăn kéo tiền',
        'LAN'                               => 'Mạng LAN',
        'WiFi'                              => 'Kết nối Wi-Fi',
        'Bluetooth'                         => 'Kết nối Bluetooth',
        'Wi-Fi/BT'                          => 'Kết nối không dây Wi-Fi / Bluetooth',
        'Extension Slot'                    => 'Khe cắm mở rộng',
        'SD Card Slot'                      => 'Khe thẻ nhớ SD',
        'I/O Expansion'                     => 'Mở rộng cổng I/O',
        'Power Supply'                      => 'Bộ nguồn',
        'Power DC-IN'                       => 'Nguồn đầu vào DC-IN',
        'Battery'                           => 'Pin',
        'Operating Temperature'             => 'Nhiệt độ hoạt động',
        'Storage Temperature'               => 'Nhiệt độ bảo quản',
        'Temperature & Humidity'            => 'Nhiệt độ & Độ ẩm',
        'Dimensions (W x D x H)'            => 'Kích thước máy (Rộng x Sâu x Cao)',
        'Dimensions (W x H x D)'            => 'Kích thước máy (Rộng x Cao x Sâu)',
        'Dimensions(W x H x D)'             => 'Kích thước máy (Rộng x Cao x Sâu)',
        'Dimensions(W x D x H)'             => 'Kích thước máy (Rộng x Sâu x Cao)',
        'Demensions'                        => 'Kích thước máy',
        'Packing Dimensions (W x D x H)'    => 'Kích thước đóng gói (R x S x C)',
        'Packing Dimensions (W x H x D)'    => 'Kích thước đóng gói (R x C x S)',
        'Packing Dimensions(W x D x H)'     => 'Kích thước đóng gói (R x S x C)',
        'Packing Dimensions'                => 'Kích thước đóng gói',
        'Net Weight'                        => 'Trọng lượng tịnh',
        'Weight'                            => 'Trọng lượng',
        'Packing Weight'                    => 'Trọng lượng đóng gói',
        'Material'                          => 'Chất liệu vỏ',
        'Material Thickness'                => 'Độ dày vật liệu',
        'Certification'                     => 'Chứng nhận chất lượng',
        'Safety Standards'                  => 'Tiêu chuẩn an toàn',
        'Color'                             => 'Màu sắc',
        '2nd Displays'                      => 'Màn hình phụ thứ 2',
        'Customer Display'                  => 'Màn hình hiển thị khách hàng (VFD)',
        'Magnetic Stripe Reader'            => 'Đầu đọc thẻ từ (MSR)',
        'MSR'                               => 'Đầu đọc thẻ từ (MSR)',
        'Smart Card Reader'                 => 'Đầu đọc thẻ thông minh (IC/EMV)',
        'Multi-Reader'                      => 'Đầu đọc đa năng',
        'NFC Reader'                        => 'Đầu đọc NFC',
        'Barcode Scanner'                   => 'Đầu đọc mã vạch / mã QR',
        'Dallas'                            => 'Khóa định danh Dallas',
        'Fingerprint'                       => 'Cảm biến vân tay',
        'Camera'                            => 'Máy ảnh tích hợp',
        'Wall Mount Kit'                    => 'Bộ ngàm treo tường VESA',
        'Serial Conversion Cable'           => 'Cáp chuyển đổi cổng COM',
        'Speaker'                           => 'Loa tích hợp',
        'Printer'                           => 'Máy in hóa đơn tích hợp',
        'Built-in Printer'                  => 'Máy in nhiệt tích hợp',
        'Custom Options'                    => 'Tùy chọn theo dự án',
        'Component Access'                  => 'Thao tác bảo trì linh kiện',
        'Print Method'                      => 'Phương thức in',
        'Print Speed'                       => 'Tốc độ in',
        'Print Resolution'                  => 'Độ phân giải in',
        'Print Width'                       => 'Khổ rộng vùng in',
        'Character Size'                    => 'Kích thước ký tự',
        'Character per Line'                => 'Số ký tự trên mỗi dòng',
        'Character Sets'                    => 'Bảng mã ký tự',
        'Barcode Types'                     => 'Chuẩn mã vạch hỗ trợ',
        'Graphics'                          => 'Hỗ trợ đồ họa / Biểu trưng',
        'Paper Feed'                        => 'Cơ chế nạp giấy',
        'Loading'                           => 'Cách thay giấy',
        'Width'                             => 'Khổ giấy',
        'Roll Diameter'                     => 'Đường kính cuộn giấy',
        'Thickness'                         => 'Độ dày giấy',
        'Auto Cutter'                       => 'Dao cắt giấy tự động',
        'Partition'                         => 'Vách chia khổ giấy',
        'TPH'                               => 'Tuổi thọ đầu in nhiệt (TPH)',
        'MCBF'                              => 'Độ bền cơ khí trung bình (MCBF)',
        'Interface'                         => 'Giao tiếp kết nối',
        'Receive Buffer'                    => 'Bộ nhớ đệm nhận dữ liệu',
        'Printer Driver'                    => 'Trình điều khiển máy in',
        'Utility'                           => 'Phần mềm tiện ích',
        'Sensors'                           => 'Cảm biến giấy',
        'Options'                           => 'Tùy chọn thêm',
        'What'                              => 'Phụ kiện đóng gói',
    ];

    return $map[$norm] ?? $key;
}

/**
 * Localize common English phrases inside specification values while keeping abbreviations & model names.
 */
function pb_translate_spec_value(string $value): string {
    $rules = [
        'LED Backlight'    => 'đèn nền LED',
        'LED backlight'    => 'đèn nền LED',
        'Backlight'        => 'đèn nền',
        'Touchscreen'      => 'Cảm ứng',
        'Optional'         => 'Tùy chọn',
        'Standard'         => 'Tiêu chuẩn',
        'Built-in'         => 'Tích hợp sẵn',
        'Fanless'          => 'Không quạt',
        'Black'            => 'Đen',
        'White'            => 'Trắng',
        'Silver'           => 'Bạc',
        'Dark Gray'        => 'Xám đậm',
        'Dark Grey'        => 'Xám đậm',
        'Gray'             => 'Xám',
        'Aluminum'         => 'Nhôm',
        'Die-casting'      => 'Đúc khuôn',
        'up to'            => 'tối đa',
        'Cache'            => 'bộ nhớ đệm',
        'Processor'        => 'Bộ vi xử lý',
    ];

    return str_replace(array_keys($rules), array_values($rules), $value);
}
