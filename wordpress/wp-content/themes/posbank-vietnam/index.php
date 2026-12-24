<?php
/**
 * Tin tức & Hoạt động Archive Template (index.php).
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();
?>
<div class="container" id="contents">
    <section class="sub-header">
        <h2 class="sub-tit">Tin tức &amp; Hoạt động</h2>
        <div class="sub-desc">Chúng tôi hướng tới trở thành doanh nghiệp đáng tin cậy và được tôn trọng nhất trong ngành Bán lẻ, Nhà hàng và Khách sạn<br>và làm hài lòng khách hàng bằng những sản phẩm và dịch vụ tốt nhất.</div>
    </section>

    <section class="sub-page-wrap">
        <div class="page-area on" id="page-tab01">
            <div class="news-list-wrap">
                <ul>
                    <?php if (have_posts()): ?>
                        <?php while (have_posts()):
                            the_post();
                            get_template_part('template-parts/components/post-card', null, [
                                'url'        => get_permalink(),
                                'title'      => get_the_title(),
                                'image'      => get_post_meta(get_the_ID(), '_pb_news_image', true),
                                'thumb_html' => has_post_thumbnail() ? get_the_post_thumbnail(null, 'medium_large') : '',
                                'excerpt'    => wp_trim_words(get_the_excerpt(), 28),
                            ]);
                        endwhile; ?>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </section>
</div>
<?php
get_footer();
