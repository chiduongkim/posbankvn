<?php
/**
 * Case Study Archive Template (archive-pb_case.php).
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();
?>
<div class="container" id="contents">
    <section class="sub-header">
        <h2 class="sub-tit" translate="no">CASE STUDY</h2>
        <div class="sub-desc">Chúng tôi mang đến những sản phẩm và dịch vụ tốt nhất cho khách hàng bằng chuyên môn sâu rộng về giải pháp POS và Kiosk.</div>
    </section>

    <section class="sub-page-wrap" id="anc01">
        <div class="page-area on" id="page-tab01">
            <div class="case-list-wrap">
                <ul>
                    <?php if (have_posts()): ?>
                        <?php while (have_posts()):
                            the_post();
                            get_template_part('template-parts/components/post-card', null, [
                                'url'     => get_permalink(),
                                'title'   => get_the_title(),
                                'image'   => get_post_meta(get_the_ID(), '_pb_case_image', true),
                                'excerpt' => wp_trim_words(get_the_excerpt(), 28),
                                'date'    => get_the_date('Y.m.d'),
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
