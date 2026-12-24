<?php
/**
 * Product & Patent Certificates Page Template Part (/chung-nhan/).
 */

if (!defined('ABSPATH')) {
    exit;
}

$certs       = pb_get_certificates_data();
$patents     = pb_get_patent_certificates_data();
$active_tab  = (isset($_GET['no']) && (string) $_GET['no'] === '2') ? 2 : 1;
?>
<section class="sub-page-wrap">
    <ul class="page-tabs pb-tabs-compact">
        <li>
            <a class="<?php echo $active_tab === 1 ? 'on' : ''; ?>" data-id="page-tab01" href="javascript:void(0)">
                CHỨNG NHẬN SẢN PHẨM
            </a>
        </li>
        <li>
            <a class="<?php echo $active_tab === 2 ? 'on' : ''; ?>" data-id="page-tab02" href="javascript:void(0)">
                BẰNG SÁNG CHẾ &amp; CHỨNG NHẬN KHÁC
            </a>
        </li>
    </ul>

    <div class="page-area <?php echo $active_tab === 1 ? 'on' : ''; ?>" id="page-tab01">
        <div class="certificate-list-wrap">
            <ul>
                <?php foreach ($certs as $cert): ?>
                    <li>
                        <div class="pic">
                            <img src="<?php echo esc_url(pb_asset($cert['img'])); ?>" alt="<?php echo esc_attr($cert['txt']); ?>" loading="lazy">
                        </div>
                        <div class="txt"><?php echo esc_html($cert['txt']); ?></div>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>

    <div class="page-area <?php echo $active_tab === 2 ? 'on' : ''; ?>" id="page-tab02">
        <div class="certificate-list-wrap">
            <ul>
                <?php foreach ($patents as $pat): ?>
                    <li>
                        <div class="pic">
                            <img src="<?php echo esc_url(pb_asset($pat['img'])); ?>" alt="<?php echo esc_attr($pat['txt']); ?>" loading="lazy">
                        </div>
                        <div class="txt"><?php echo esc_html($pat['txt']); ?></div>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
</section>
