<?php
/**
 * Search Results Template (search.php).
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();
$q = get_search_query();
?>
<div class="container" id="contents">
    <section class="sub-header">
        <h2 class="sub-tit">Tìm kiếm: “<?php echo esc_html($q); ?>”</h2>
        <div class="sub-desc">Tìm thấy <?php echo (int) $wp_query->found_posts; ?> kết quả phù hợp.</div>
    </section>

    <section class="sub-page-wrap">
        <div class="page-area on" id="page-tab01">
            <div class="news-list-wrap">
                <?php if (have_posts()): ?>
                    <ul>
                        <?php while (have_posts()):
                            the_post();
                            $pt   = get_post_type();
                            $img  = ($pt === 'pb_product')
                                ? (get_post_meta(get_the_ID(), '_pb_family_image', true) ?: get_post_meta(get_the_ID(), '_pb_hero_image', true))
                                : (get_post_meta(get_the_ID(), '_pb_news_image', true) ?: get_post_meta(get_the_ID(), '_pb_case_image', true));
                            $desc = ($pt === 'pb_product') ? get_post_meta(get_the_ID(), '_pb_intro_desc', true) : get_the_excerpt();

                            get_template_part('template-parts/components/post-card', null, [
                                'url'     => get_permalink(),
                                'title'   => get_the_title(),
                                'image'   => $img,
                                'excerpt' => wp_trim_words((string) $desc, 24),
                            ]);
                        endwhile; ?>
                    </ul>
                <?php endif; ?>
            </div>
        </div>
    </section>
</div>
<?php
get_footer();
