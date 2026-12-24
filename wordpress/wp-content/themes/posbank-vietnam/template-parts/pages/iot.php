<?php
/**
 * Embedded IoT Solution Page Template Part (/giai-phap-iot/).
 */

if (!defined('ABSPATH')) {
    exit;
}

$captcha = function_exists('pb_generate_captcha') ? pb_generate_captcha() : ['token' => '', 'question' => ''];
?>
<section class="cs-header-01">
    <h2 class="cs-tit">Embedded IoT Business</h2>
    <div class="cs-desc">Mảng kinh doanh Embedded IoT (Internet of Things) của POSBANK cung cấp dịch vụ tích hợp hệ thống toàn diện, phần cứng và thiết kế tùy chỉnh. Chúng tôi hợp tác chặt chẽ với các đối tác để cung cấp đa dạng ứng dụng IoT và giải pháp tối ưu cho nhiều ngành công nghiệp.</div>
</section>

<section class="sub-page-wrap">
    <div class="page-area on" id="page-tab01">
        <div class="oemodm-support-wrap">
            <div class="tech-item">
                <div class="cont cont2 cont3">
                    <div class="tit">4 Lĩnh vực trọng tâm trong Embedded IoT</div>
                    <div class="desc">
                        <table>
                            <tbody>
                                <tr><th>·</th><td>Mô-đun nhúng, thiết kế cốt lõi bo mạch chủ (x86 / ARM)</td></tr>
                                <tr><th>·</th><td>Thiết kế hệ thống tiên tiến dựa trên bo mạch chủ (Embedded Box Computers)</td></tr>
                                <tr><th>·</th><td>Mở rộng dòng máy tính cảm ứng All-in-one ứng dụng công nghệ nền tảng hệ thống</td></tr>
                                <tr><th>·</th><td>Cung cấp dịch vụ thiết bị / thiết kế / hệ thống / ứng dụng chuyên biệt theo yêu cầu khách hàng</td></tr>
                            </tbody>
                        </table>
                    </div>
                    <ul class="iot_ul2">
                        <li><div class="spic"><img src="<?php echo esc_url(pb_asset('https://cdn.posbank.com/assets/image/ico/ico-apexa-a-1500-list02.png')); ?>" alt=""></div><div class="txt">EMBEDDED BOARDS</div></li>
                        <li><div class="spic"><img src="<?php echo esc_url(pb_asset('https://cdn.posbank.com/assets/image/ico/ico-hardware-list09.png')); ?>" alt=""></div><div class="txt">EMBEDDED SYSTEMS</div></li>
                        <li><div class="spic"><img src="<?php echo esc_url(pb_asset('https://cdn.posbank.com/assets/image/ico/ico-hardware-list03.png')); ?>" alt=""></div><div class="txt">AIO TOUCH COMPUTER</div></li>
                        <li><div class="spic"><img src="<?php echo esc_url(pb_asset('https://cdn.posbank.com/assets/image/ico/ico-hardware-list01.png')); ?>" alt=""></div><div class="txt">DESIGN-IN<br>SERVICES</div></li>
                    </ul>
                </div>
                <div class="pic2">
                    <img src="<?php echo esc_url(pb_asset('https://cdn.posbank.com/assets/image/etc/oemodm-03.jpg')); ?>" alt="Embedded IoT">
                </div>
            </div>
        </div>
    </div>
</section>

<section class="cs-header-02">
    <h2 class="cs-tit">Sản phẩm liên quan</h2>
    <div class="cs-desc">Chúng tôi sẵn sàng tư vấn chi tiết cho mọi yêu cầu về các dòng sản phẩm Embedded IoT đa dạng của POSBANK.</div>
</section>

<section class="cs-header-02">
    <div class="cs-num">01</div>
    <h2 class="cs-tit" translate="no">Embedded Boards</h2>
    <div class="cs-desc cs-desc-max">POSBANK cung cấp đầy đủ các dòng bo mạch nhúng bao gồm Computer-on-Module (SOM), bo mạch mở rộng đa cổng I/O, máy tính đơn bo (Single-Board Computer) và bo mạch chủ công nghiệp. Chúng tôi không ngừng phát triển các kiểu dáng mới nhằm đáp ứng nhu cầu thay đổi liên tục của khách hàng.</div>
</section>
<section class="cs-sub">
    <div class="cs-product">
        <div class="cs-pic">
            <img src="<?php echo esc_url(pb_asset('https://cdn.posbank.com/assets/image/etc/iot_01.jpg')); ?>" alt="Mini ITX Mainboard">
            <div class="pb-iot-caption-row">
                <div class="txt pb-iot-caption-half">Mini ITX Mainboard<br>(Single Layer)</div>
                <div class="txt pb-iot-caption-half">Mini ITX Mainboard<br>(Dual Layer)</div>
            </div>
        </div>
        <div class="cs-pic">
            <img src="<?php echo esc_url(pb_asset('https://cdn.posbank.com/assets/image/etc/iot_02.jpg')); ?>" alt="KIOSK & SOM Mainboard">
            <div class="pb-iot-caption-row">
                <div class="txt pb-iot-caption-half">KIOSK/AIO Touch Computer Mainboard</div>
                <div class="txt pb-iot-caption-half">SOM based Mainboard<br>(Compact CPU Board + I/O Board)</div>
            </div>
        </div>
    </div>
</section>

<section class="cs-header-02">
    <div class="cs-num">02</div>
    <h2 class="cs-tit" translate="no">Embedded Systems</h2>
    <div class="cs-desc">Các hệ thống nhúng có thể ứng dụng linh hoạt trong nhiều lĩnh vực như Kiosk đặt hàng, thanh toán POS, ATM, màn hình hiển thị thông tin (DID), máy bán hàng tự động thông minh, nhà máy/văn phòng thông minh, điều khiển robot và nhiều ứng dụng khác.</div>
</section>
<section class="cs-sub">
    <div class="cs-product">
        <div class="cs-pic">
            <img src="<?php echo esc_url(pb_asset('https://cdn.posbank.com/assets/image/etc/iot_05.jpg')); ?>" alt="PMC BOX">
            <div class="txt pb-iot-caption-full" translate="no">PMC BOX</div>
        </div>
        <div class="cs-pic">
            <img src="<?php echo esc_url(pb_asset('https://cdn.posbank.com/assets/image/etc/iot_06.jpg')); ?>" alt="CR Box">
            <div class="txt pb-iot-caption-full" translate="no">CR Box</div>
        </div>
    </div>
</section>

<section class="cs-header-02">
    <div class="cs-num">03</div>
    <h2 class="cs-tit" translate="no">All-in-One<br>Touch Computer and Frame Computer</h2>
    <div class="cs-desc cs-desc-max">Máy tính cảm ứng All-in-one và màn hình công nghiệp phù hợp triển khai tại nhà máy thông minh, văn phòng thông minh và kho vận thông minh. Thiết bị tối ưu cho các hệ thống vận hành quy trình, lập lịch và điều khiển tích hợp, hỗ trợ lắp đặt đa dạng như chân đứng, treo tường, âm tủ (panel mount) và âm trần.</div>
</section>
<section class="cs-sub">
    <div class="cs-product">
        <div class="cs-pic">
            <img src="<?php echo esc_url(pb_asset('https://cdn.posbank.com/assets/image/etc/iot_07.jpg')); ?>" alt="APEXA Series">
            <div class="txt pb-iot-caption-full" translate="no">APEXA Series<br>(15"/15.6"/21.5")</div>
        </div>
        <div class="cs-pic">
            <img src="<?php echo esc_url(pb_asset('https://cdn.posbank.com/assets/image/etc/iot_08.jpg')); ?>" alt="PTC Series">
            <div class="txt pb-iot-caption-full" translate="no">PTC Series<br>(12.3"/15"/15.6"<br class="fold-br">/17"/21.5"/27"/32")</div>
        </div>
    </div>
</section>

<section class="cs-header-02">
    <div class="cs-num">04</div>
    <h2 class="cs-tit" translate="no">Design-in Services</h2>
    <div class="cs-desc">Chúng tôi cung cấp dịch vụ thiết kế tùy chỉnh (OEM/ODM, thiết kế kết cấu, thiết kế ngoại quan, tùy biến thiết bị ngoại vi mở rộng...) đáp ứng trọn vẹn các yêu cầu đặc thù của từng dự án khách hàng.</div>
</section>
<section class="cs-cs-study-01">
    <ul>
        <li>
            <div class="pic"><img src="<?php echo esc_url(pb_asset('https://cdn.posbank.com/assets/image/etc/iot_09.jpg')); ?>" alt=""></div>
            <div class="cont"><div class="desc">Hệ thống kiểm soát ra vào phục vụ phòng chống và quản lý dịch bệnh</div></div>
        </li>
        <li>
            <div class="pic"><img src="<?php echo esc_url(pb_asset('https://cdn.posbank.com/assets/image/etc/iot_10.jpg')); ?>" alt=""></div>
            <div class="cont"><div class="desc">Mini Kiosk gọi món tại bàn (e-Order/Menu), thanh toán máy bán hàng tự động và tủ trưng bày không người bán</div></div>
        </li>
        <li>
            <div class="pic"><img src="<?php echo esc_url(pb_asset('https://cdn.posbank.com/assets/image/etc/iot_11.jpg')); ?>" alt=""></div>
            <div class="cont"><div class="desc">Mô-đun máy in thiết kế dạng vỏ sò (Clam shell) giúp thay giấy dễ dàng</div></div>
        </li>
    </ul>
</section>

<section class="sub-header">
    <h2 class="sub-tit">Tư vấn sản phẩm IoT / OEM·ODM</h2>
    <div class="sub-desc">Multimex Việt Nam tư vấn giải pháp, hợp tác dự án và thiết bị chuyên dụng trong lĩnh vực OEM/ODM và Embedded IoT tại Việt Nam.</div>
</section>
<section class="sub-page-wrap">
    <form class="tbl-wrap pb-ajax-inquiry" id="iotInquiryForm" method="post" autocomplete="off">
        <input type="hidden" name="inquiry_type" value="quote">
        <input type="hidden" name="product_model" value="Embedded IoT">
        <input type="text" name="website_url" value="" tabindex="-1" autocomplete="off" class="pb-honeypot">

        <table class="tbw01">
            <tr>
                <th>Họ và tên <mark>*</mark></th>
                <td><div class="form-item"><input class="inp" name="full_name" placeholder="Họ và tên" type="text" required></div></td>
            </tr>
            <tr>
                <th>Công ty <mark>*</mark></th>
                <td><div class="form-item"><input class="inp" name="company" placeholder="Tên công ty / đơn vị" type="text" required></div></td>
            </tr>
            <tr>
                <th>Số điện thoại <mark>*</mark></th>
                <td><div class="form-item"><input class="inp" name="phone" placeholder="Số điện thoại" type="tel" required></div></td>
            </tr>
            <tr>
                <th>E-mail <mark>*</mark></th>
                <td><div class="form-item"><input class="inp" name="email" placeholder="E-mail" type="email" required></div></td>
            </tr>
            <tr>
                <th>Khu vực</th>
                <td>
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
            <tr>
                <th>Nội dung tư vấn <mark>*</mark></th>
                <td><div class="form-item"><textarea class="textarea" name="message" placeholder="Mô tả nhu cầu Embedded IoT / OEM·ODM của doanh nghiệp..." required></textarea></div></td>
            </tr>
            <tr>
                <th>Mã xác nhận <mark>*</mark></th>
                <td>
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
