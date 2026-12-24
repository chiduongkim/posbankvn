<?php
/**
 * Product Catalog Template Part (All Products & Taxonomy Category/Series).
 */

if (!defined('ABSPATH')) {
    exit;
}

$current_term = is_tax() ? get_queried_object() : null;
$page_title   = $current_term ? $current_term->name : 'Tất cả sản phẩm';
$page_desc    = ($current_term && !empty($current_term->description))
    ? $current_term->description
    : 'Khám phá danh mục sản phẩm của POSBANK và tìm kiếm thiết bị lý tưởng cho doanh nghiệp của bạn.';

$query_args = [
    'post_type'      => 'pb_product',
    'post_status'    => 'publish',
    'posts_per_page' => -1,
    'orderby'        => ['menu_order' => 'ASC', 'ID' => 'ASC'],
];
if ($current_term) {
    $query_args['tax_query'] = [[
        'taxonomy' => $current_term->taxonomy,
        'field'    => 'term_id',
        'terms'    => $current_term->term_id,
    ]];
}

$products = get_posts($query_args);
$grouped  = pb_group_products_into_families($products);
?>
<div class="container" id="contents">
    <section class="sub-header">
        <h2 class="sub-tit no-translate" translate="no"><?php echo esc_html($page_title); ?></h2>
        <div class="sub-desc"><?php echo esc_html($page_desc); ?></div>
    </section>

    <section class="all-list-wrap">
        <?php if (!$current_term): ?>
            <ul>
                <?php foreach ($grouped as $families): ?>
                    <?php foreach ($families as $fam):
                        $real_models = array_values(array_filter($fam['models'], fn($m) => empty($m['card_only'])));
                        if (empty($real_models)) {
                            continue;
                        }
                        get_template_part('template-parts/components/product-card', null, [
                            'family'      => $fam,
                            'real_models' => $real_models,
                        ]);
                    endforeach; ?>
                <?php endforeach; ?>
            </ul>
        <?php else: ?>
            <?php foreach ($grouped as $series_name => $families): ?>
                <div class="product_title no-translate" translate="no"><?php echo esc_html($series_name); ?></div>
                <ul class="product_wrap">
                    <?php foreach ($families as $fam):
                        $real_models = array_values(array_filter($fam['models'], fn($m) => empty($m['card_only'])));
                        get_template_part('template-parts/components/product-card', null, [
                            'family'      => $fam,
                            'real_models' => $real_models,
                        ]);
                    endforeach; ?>
                </ul>
            <?php endforeach; ?>
        <?php endif; ?>
    </section>
</div>
