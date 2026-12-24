<?php
if (!defined('ABSPATH')) {
    exit;
}
$mmx     = function_exists('pb_get_company_info') ? pb_get_company_info() : [];
$cats    = pb_get_categories_config();
$is_home = is_front_page();
?>
<?php if ($is_home): ?>
<section class="section fp-auto-height" id="footer-sec">
<?php endif; ?>

<footer class="pb-refined-footer">
    <div class="pb-ft-container">
        <!-- Zone 1: Balanced Sitemap Grid -->
        <div class="pb-ft-sitemap">
            <div class="pb-ft-col pb-ft-col-products">
                <div class="pb-ft-heading">Sản phẩm</div>
                <ul class="pb-ft-prod-grid">
                    <?php foreach ($cats as $c): ?>
                        <li>
                            <a class="no-translate" translate="no" href="<?php echo esc_url(home_url('/danh-muc-san-pham/' . $c['slug'] . '/')); ?>">
                                <?php echo esc_html($c['name']); ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                    <li class="pb-ft-all-link">
                        <a href="<?php echo esc_url(home_url('/tat-ca-san-pham/')); ?>">Tất cả sản phẩm →</a>
                    </li>
                </ul>
            </div>

            <div class="pb-ft-col">
                <div class="pb-ft-heading">Giải pháp</div>
                <ul>
                    <li><a href="<?php echo esc_url(home_url('/giai-phap-iot/')); ?>" translate="no">Embedded IoT</a></li>
                    <li><a href="<?php echo esc_url(home_url('/oem-odm/')); ?>" translate="no">OEM·ODM</a></li>
                    <li><a href="<?php echo esc_url(home_url('/giai-phap-mdm/')); ?>" translate="no">MDM</a></li>
                </ul>
            </div>

            <div class="pb-ft-col">
                <div class="pb-ft-heading">Giới thiệu</div>
                <ul>
                    <li><a href="<?php echo esc_url(home_url('/gioi-thieu/')); ?>">Tổng quan</a></li>
                    <li><a href="<?php echo esc_url(home_url('/chung-nhan/')); ?>">Chứng nhận</a></li>
                    <li><a href="<?php echo esc_url(home_url('/nang-luc-san-xuat/')); ?>">Lĩnh vực kinh doanh</a></li>
                    <li><a href="<?php echo esc_url(home_url('/phan-phoi-tai-viet-nam/')); ?>">Phân phối tại Việt Nam</a></li>
                </ul>
            </div>

            <div class="pb-ft-col">
                <div class="pb-ft-heading">Hỗ trợ</div>
                <ul>
                    <li><a href="<?php echo esc_url(home_url('/trung-tam-tai-ve/')); ?>">Trung tâm tải về</a></li>
                    <li><a href="<?php echo esc_url(home_url('/ho-tro-ky-thuat/')); ?>">Hỗ trợ kỹ thuật</a></li>
                    <li><a href="<?php echo esc_url(home_url('/cau-hoi-thuong-gap/')); ?>">FAQ</a></li>
                </ul>
            </div>

            <div class="pb-ft-col">
                <div class="pb-ft-heading">Tin tức &amp; Liên hệ</div>
                <ul>
                    <li><a href="<?php echo esc_url(home_url('/tin-tuc/')); ?>">Tin tức &amp; Hoạt động</a></li>
                    <li><a href="<?php echo esc_url(home_url('/du-an/')); ?>" translate="no">Case Study</a></li>
                    <li><a href="<?php echo esc_url(home_url('/lien-he/')); ?>">Liên hệ báo giá</a></li>
                    <li><a href="<?php echo esc_url(home_url('/lien-he-ky-thuat/')); ?>">Liên hệ kỹ thuật</a></li>
                </ul>
            </div>
        </div>

        <!-- Zone 2: Dedicated Newsletter Bar (non-overlapping) -->
        <div class="pb-ft-newsletter">
            <div class="pb-ft-news-txt">
                <strong>Đăng ký nhận bản tin</strong>
                <span>Nhận thông tin cập nhật mới nhất về sản phẩm và giải pháp từ POSBANK.</span>
            </div>
            <div id="newsleeter" class="pb-ft-news-form">
                <input type="email" id="subscribeEmail" placeholder="Nhập địa chỉ Email của bạn...">
                <button id="subscribeBtn" type="button">Đăng ký</button>
            </div>
        </div>

        <!-- Zone 3: Brand & Multimex Vietnam Information -->
        <div class="pb-ft-bottom <?php echo $is_home ? 'is-home-ft' : ''; ?>">
            <div class="pb-ft-company">
                <div class="pb-ft-brand-row">
                    <img class="pb-ft-logo" src="<?php echo esc_url(pb_asset('https://cdn.posbank.com/assets/image/etc/etc-ci-logo-wh.png')); ?>" alt="POSBANK">
                    <div class="pb-ft-legal-links">
                        <a href="javascript:void(0)" id="pop-copy-trigger">Bản quyền</a>
                        <span>|</span>
                        <a href="javascript:void(0)" id="pop-privacy-trigger">Chính sách bảo mật</a>
                    </div>
                </div>
                <div class="pb-ft-address">
                    <div class="pb-ft-mmx-name"><?php echo esc_html($mmx['company_name'] ?? ''); ?></div>
                    <div><strong>Trụ sở Hà Nội:</strong> <?php echo esc_html($mmx['hq_hanoi'] ?? ''); ?></div>
                    <div><strong>Chi nhánh Đà Nẵng:</strong> <?php echo esc_html($mmx['branch_danang'] ?? ''); ?></div>
                    <div><strong>Chi nhánh TP. Hồ Chí Minh:</strong> <?php echo esc_html($mmx['branch_hcm'] ?? ''); ?></div>
                    <div>
                        <strong>MST:</strong> <?php echo esc_html($mmx['tax_code'] ?? '0107267493'); ?>
                        &nbsp;·&nbsp;
                        <strong>Điện thoại:</strong> (HN) <?php echo esc_html($mmx['tel_hn'] ?? '0243.9949.888'); ?> / (HCM) <?php echo esc_html($mmx['tel_hcm'] ?? '0283.8826.668'); ?>
                    </div>
                </div>
            </div>

            <div class="pb-ft-meta">
                <ul class="pb-ft-sns">
                    <li><a href="<?php echo esc_url($mmx['facebook_url'] ?? 'https://www.facebook.com/masomavachmultimexvn/'); ?>" target="_blank" rel="noopener" aria-label="Facebook"><img src="<?php echo esc_url(pb_asset('https://cdn.posbank.com/assets/image/ico/ico-ft-sns-list05.png')); ?>" alt="Facebook"></a></li>
                    <li><a href="https://www.linkedin.com/company/posbank/" target="_blank" rel="noopener" aria-label="LinkedIn"><img src="<?php echo esc_url(pb_asset('https://cdn.posbank.com/assets/image/ico/ico-ft-sns-list06.png')); ?>" alt="LinkedIn"></a></li>
                    <li><a href="https://www.youtube.com/c/PosbankKr" target="_blank" rel="noopener" aria-label="YouTube"><img src="<?php echo esc_url(pb_asset('https://cdn.posbank.com/assets/image/ico/ico-ft-sns-list07.png')); ?>" alt="YouTube"></a></li>
                    <li><a href="https://www.instagram.com/posbank_plan/" target="_blank" rel="noopener" aria-label="Instagram"><img src="<?php echo esc_url(pb_asset('https://cdn.posbank.com/assets/image/ico/ico-ft-sns-list08.png')); ?>" alt="Instagram"></a></li>
                </ul>
                <div class="pb-ft-copy">
                    Copyright © 2026 POSBANK CO.,LTD. All Rights Reserved.<br>
                    Đơn vị phân phối tại Việt Nam: Multimex Việt Nam.
                </div>
            </div>
        </div>
    </div>
</footer>

<div id="pop-copyright" class="popup">
    <div class="popup__dim"></div>
    <div class="popup__inner">
        <div class="popup__content">
            <h3>Thông báo bản quyền</h3>
            <div class="cont">
                Website chứa các nhãn hiệu và thiết kế sản phẩm thuộc quyền sở hữu của <strong>POSBANK Co., Ltd.</strong>, được vận hành tại thị trường Việt Nam bởi đại lý chính thức <strong>Multimex Việt Nam</strong>. Mọi hành vi sao chép, chỉnh sửa khi chưa có sự đồng ý bằng văn bản đều bị nghiêm cấm.
            </div>
        </div>
        <a href="javascript:void(0)" class="close-btn">Đóng</a>
    </div>
</div>

<div id="pop-privacy" class="popup">
    <div class="popup__dim"></div>
    <div class="popup__inner">
        <div class="popup__content">
            <h3>Chính sách bảo mật</h3>
            <div class="cont">
                <p>Thông tin cá nhân do Quý khách cung cấp qua biểu mẫu trên website chỉ được sử dụng cho mục đích tư vấn, báo giá và hỗ trợ kỹ thuật sản phẩm POSBANK tại Việt Nam bởi Multimex Việt Nam, không tiết lộ cho bên thứ ba ngoài mục đích đã nêu.</p>
            </div>
        </div>
        <a href="javascript:void(0)" class="close-btn">Đóng</a>
    </div>
</div>

<?php if ($is_home): ?>
</section>
</div><!-- end : #fullpage -->
</div><!-- end : #contents -->
<?php endif; ?>

</div><!-- end : .wrapper -->
<?php wp_footer(); ?>
</body>
</html>
