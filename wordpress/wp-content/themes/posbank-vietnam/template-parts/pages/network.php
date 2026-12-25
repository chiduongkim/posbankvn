<?php
/**
 * Vietnam Distribution Network Page Template Part (/phan-phoi-tai-viet-nam/).
 */

if (!defined('ABSPATH')) {
    exit;
}

$mmx = $args['mmx'] ?? [];
?>
<section class="comp-network">
    <div class="pic">
        <img src="<?php echo esc_url(pb_asset('https://cdn.posbank.com/assets/image/etc/etc-network2.jpg')); ?>" alt="Hệ thống phân phối POSBANK tại Việt Nam">
    </div>
    <ul>
        <li>
            <div class="tit"><span>TRỤ SỞ CHÍNH HÀ NỘI — MULTIMEX VIỆT NAM</span></div>
            <ul>
                <li><div class="key">CÔNG TY</div><div class="value"><?php echo esc_html($mmx['company_name'] ?? ''); ?></div></li>
                <li><div class="key">ĐỊA CHỈ</div><div class="value"><?php echo esc_html($mmx['hq_hanoi'] ?? ''); ?></div></li>
                <li><div class="key">ĐIỆN THOẠI</div><div class="value"><?php echo esc_html($mmx['tel_hn'] ?? '0243.9949.888'); ?></div></li>
                <li><div class="key">MST</div><div class="value"><?php echo esc_html($mmx['tax_code'] ?? '0107267493'); ?></div></li>
                <li><div class="key">TRANG WEB</div><div class="value"><a href="<?php echo esc_url($mmx['website_mmx'] ?? 'https://multimex.com.vn/'); ?>" target="_blank" rel="noopener">multimex.com.vn</a></div></li>
            </ul>
        </li>
        <li>
            <div class="tit"><span>CHI NHÁNH ĐÀ NẴNG — MULTIMEX VIỆT NAM</span></div>
            <ul>
                <li><div class="key">ĐỊA CHỈ</div><div class="value"><?php echo esc_html($mmx['branch_danang'] ?? ''); ?></div></li>
                <li><div class="key">EMAIL</div><div class="value"><a href="mailto:<?php echo esc_attr($mmx['email'] ?? 'sale@multimex.com.vn'); ?>"><?php echo esc_html($mmx['email'] ?? 'sale@multimex.com.vn'); ?></a></div></li>
                <li><div class="key">FACEBOOK</div><div class="value"><a href="<?php echo esc_url($mmx['facebook_url'] ?? 'https://www.facebook.com/masomavachmultimexvn/'); ?>" target="_blank" rel="noopener">facebook.com/masomavachmultimexvn</a></div></li>
            </ul>
        </li>
        <li>
            <div class="tit"><span>CHI NHÁNH TP. HỒ CHÍ MINH — MULTIMEX VIỆT NAM</span></div>
            <ul>
                <li><div class="key">ĐỊA CHỈ</div><div class="value"><?php echo esc_html($mmx['branch_hcm'] ?? ''); ?></div></li>
                <li><div class="key">ĐIỆN THOẠI</div><div class="value"><?php echo esc_html($mmx['tel_hcm'] ?? '0283.8826.668'); ?></div></li>
                <li><div class="key">EMAIL</div><div class="value"><a href="mailto:<?php echo esc_attr($mmx['email'] ?? 'sale@multimex.com.vn'); ?>"><?php echo esc_html($mmx['email'] ?? 'sale@multimex.com.vn'); ?></a></div></li>
                <li><div class="key">TRANG WEB</div><div class="value"><a href="<?php echo esc_url($mmx['website_mmx'] ?? 'https://multimex.com.vn/'); ?>" target="_blank" rel="noopener">multimex.com.vn</a></div></li>
            </ul>
        </li>
    </ul>
</section>
