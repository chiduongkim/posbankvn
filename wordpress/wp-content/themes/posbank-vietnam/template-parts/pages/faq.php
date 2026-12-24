<?php
/**
 * Frequently Asked Questions Page Template Part (/cau-hoi-thuong-gap/).
 */

if (!defined('ABSPATH')) {
    exit;
}

$faqs = get_posts([
    'post_type'      => 'pb_faq',
    'post_status'    => 'publish',
    'posts_per_page' => -1,
    'orderby'        => 'menu_order',
    'order'          => 'ASC',
]);
?>
<section class="sub-page-wrap" id="anc01">
    <h3 class="cont-tit">CÂU HỎI &amp; GIẢI ĐÁP</h3>
    <div class="page-area on" id="page-tab01">
        <dl class="toggle-list faq-list">
            <?php foreach ($faqs as $fq):
                $ft_list  = wp_get_post_terms($fq->ID, 'pb_faq_cat', ['fields' => 'slugs']);
                $cat_attr = !is_wp_error($ft_list) ? implode(' ', $ft_list) : '';
                ?>
                <dt data-faq-cat="<?php echo esc_attr($cat_attr); ?>">
                    <a href="javascript:void(0)">
                        <div class="tit"><?php echo esc_html($fq->post_title); ?></div>
                        <i class="el-icon-arrow-down"></i>
                    </a>
                </dt>
                <dd class="answer">
                    <?php echo wp_kses_post(wpautop($fq->post_content)); ?>
                </dd>
            <?php endforeach; ?>
        </dl>
    </div>
</section>
