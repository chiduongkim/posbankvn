<?php
/**
 * Corporate, Solution, Support & Inquiry Page Dispatcher (page.php).
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();

while (have_posts()):
    the_post();
    $slug          = get_post_field('post_name', get_the_ID());
    $mmx           = function_exists('pb_get_company_info') ? pb_get_company_info() : [];
    $sub           = get_post_meta(get_the_ID(), '_pb_page_subtitle', true);
    $is_custom_hdr = in_array($slug, ['giai-phap-iot', 'oem-odm', 'giai-phap-mdm'], true);
    $part          = pb_get_page_template_part($slug);
    ?>
    <div class="container" id="contents">
        <?php if (!$is_custom_hdr): ?>
            <section class="sub-header">
                <h2 class="sub-tit"><?php the_title(); ?></h2>
                <?php if ($sub): ?>
                    <div class="sub-desc"><?php echo esc_html($sub); ?></div>
                <?php endif; ?>
            </section>
        <?php endif; ?>

        <?php
        if ($part) {
            get_template_part('template-parts/pages/' . $part, null, [
                'slug' => $slug,
                'mmx'  => $mmx,
            ]);
        }
        ?>

        <?php if (trim(get_the_content()) !== ''): ?>
            <section class="sub-page-wrap">
                <?php the_content(); ?>
            </section>
        <?php endif; ?>
    </div>
<?php
endwhile;

get_footer();
