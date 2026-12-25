<?php
/**
 * Single News / Case Study Template (single.php).
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();

while (have_posts()):
    the_post();
    $is_case  = (get_post_type() === 'pb_case');
    $thumb    = $is_case
        ? (get_post_meta(get_the_ID(), '_pb_case_detail_image', true) ?: get_post_meta(get_the_ID(), '_pb_case_image', true))
        : get_post_meta(get_the_ID(), '_pb_news_image', true);
    $list_url = $is_case ? home_url('/du-an/') : home_url('/tin-tuc/');
    ?>
    <div class="container" id="contents">
        <section class="sub-header">
            <h2 class="sub-tit"><?php echo $is_case ? 'Dự án tiêu biểu' : 'Tin tức &amp; Hoạt động'; ?></h2>
            <div class="sub-desc">
                <?php echo $is_case
                    ? 'Chúng tôi mang đến những sản phẩm và dịch vụ tốt nhất cho khách hàng bằng chuyên môn sâu rộng về giải pháp POS và Kiosk.'
                    : 'Chúng tôi hướng tới trở thành doanh nghiệp đáng tin cậy và được tôn trọng nhất trong ngành Bán lẻ, Nhà hàng và Khách sạn.'; ?>
            </div>
        </section>

        <section class="sub-page-wrap">
            <div class="view-page-wrap">
                <div class="vpw-header">
                    <div class="tit">
                        <span>Tiêu đề</span>
                        <strong><?php the_title(); ?></strong>
                    </div>
                    <ul>
                        <li>
                            <i class="el-icon-date"></i>
                            <span><?php echo esc_html(get_the_date('Y.m.d')); ?></span>
                        </li>
                    </ul>
                </div>

                <div class="vpw-cont">
                    <?php if ($thumb): ?>
                        <div class="pic-item"><img src="<?php echo esc_url(pb_asset($thumb)); ?>" alt="<?php the_title_attribute(); ?>"></div>
                    <?php endif; ?>
                    <?php the_content(); ?>
                </div>
            </div>

            <div class="page-btn-wrap pb-btn-wrap-spaced">
                <button class="btn-gray" type="button" data-href="<?php echo esc_url($list_url); ?>">Danh sách</button>
            </div>
        </section>
    </div>
<?php
endwhile;

get_footer();
