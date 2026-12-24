<?php
/**
 * Theme helper functions for asset resolution, product grouping, and view-model data.
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Resolve original POSBANK / Multimex asset URL to locally downloaded file.
 */
function pb_asset(string $url): string {
    static $map = null;

    if ($map === null) {
        $theme_map = PB_THEME_DIR . '/asset_map.json';
        $root_map  = ABSPATH . '../data/asset_map.json';
        $map_path  = file_exists($theme_map) ? $theme_map : $root_map;
        $map       = file_exists($map_path)
            ? (json_decode((string) file_get_contents($map_path), true) ?: [])
            : [];
    }

    if (!$url) {
        return '';
    }
    if (strpos($url, '/wp-content/') === 0) {
        return home_url($url);
    }
    if (isset($map[$url])) {
        $mapped = $map[$url];
        return strpos($mapped, '/wp-content/') === 0 ? home_url($mapped) : $mapped;
    }

    return $url;
}

/**
 * Group pb_product posts into Series -> Family cards.
 */
function pb_group_products_into_families(array $posts): array {
    $series_groups = [];

    foreach ($posts as $p) {
        $series_terms = wp_get_post_terms($p->ID, 'pb_series');
        $series_name  = (!is_wp_error($series_terms) && !empty($series_terms)) ? $series_terms[0]->name : 'POSBANK';
        $family_name  = get_post_meta($p->ID, '_pb_family_name', true) ?: $p->post_title;
        $family_img   = get_post_meta($p->ID, '_pb_family_image', true) ?: get_post_meta($p->ID, '_pb_hero_image', true);
        $cate_tag     = get_post_meta($p->ID, '_pb_tagline_cate', true);

        if (!isset($series_groups[$series_name])) {
            $series_groups[$series_name] = [];
        }
        if (!isset($series_groups[$series_name][$family_name])) {
            $series_groups[$series_name][$family_name] = [
                'family' => $family_name,
                'cate'   => $cate_tag,
                'image'  => $family_img,
                'models' => [],
            ];
        }

        $series_groups[$series_name][$family_name]['models'][] = [
            'id'        => $p->ID,
            'title'     => $p->post_title,
            'url'       => get_permalink($p->ID),
            'desc'      => get_post_meta($p->ID, '_pb_intro_desc', true),
            'card_only' => get_post_meta($p->ID, '_pb_card_only', true) === '1',
        ];
    }

    return $series_groups;
}

/**
 * Prepare normalized view data for a single pb_product page.
 */
function pb_get_product_view_data(int $pid): array {
    $slug       = get_post_field('post_name', $pid);
    $model_name = get_the_title($pid);
    $datasheet  = get_post_meta($pid, '_pb_datasheet_url', true);
    $downloads  = json_decode(get_post_meta($pid, '_pb_downloads_json', true) ?: '[]', true) ?: [];

    if (empty($downloads) && !empty($datasheet)) {
        $downloads[] = [
            'title' => $model_name . ' Datasheet',
            'date'  => '',
            'url'   => $datasheet,
        ];
    }

    $series_terms = wp_get_post_terms($pid, 'pb_series');
    $series_label = (!is_wp_error($series_terms) && !empty($series_terms)) ? $series_terms[0]->name : 'POSBANK';

    $cat_terms = wp_get_post_terms($pid, 'pb_category');
    $peer_args = [
        'post_type'      => 'pb_product',
        'post_status'    => 'publish',
        'posts_per_page' => 24,
        'orderby'        => ['menu_order' => 'ASC', 'ID' => 'ASC'],
        'meta_query'     => [
            'relation' => 'OR',
            ['key' => '_pb_card_only', 'compare' => 'NOT EXISTS'],
            ['key' => '_pb_card_only', 'value' => '1', 'compare' => '!='],
        ],
    ];
    if (!is_wp_error($cat_terms) && !empty($cat_terms)) {
        $peer_args['tax_query'] = [[
            'taxonomy' => 'pb_category',
            'field'    => 'term_id',
            'terms'    => $cat_terms[0]->term_id,
        ]];
    }

    $peer_models = get_posts($peer_args);
    $half        = max(1, (int) ceil(count($peer_models) / 2));

    return [
        'id'            => $pid,
        'slug'          => $slug,
        'model_name'    => $model_name,
        'series_label'  => $series_label,
        'intro_title'   => get_post_meta($pid, '_pb_intro_title', true) ?: $model_name,
        'intro_classes' => get_post_meta($pid, '_pb_intro_classes', true) ?: ('fea-intro type01 ' . $slug),
        'intro_desc'    => get_post_meta($pid, '_pb_intro_desc', true),
        'datasheet'     => $datasheet,
        'icons_title'   => get_post_meta($pid, '_pb_icons_title', true),
        'icons'         => json_decode(get_post_meta($pid, '_pb_icons_json', true) ?: '[]', true) ?: [],
        'blocks'        => json_decode(get_post_meta($pid, '_pb_blocks_json', true) ?: '[]', true) ?: [],
        'key_features'  => json_decode(get_post_meta($pid, '_pb_key_features_json', true) ?: '[]', true) ?: [],
        'specs'         => json_decode(get_post_meta($pid, '_pb_specs_json', true) ?: '[]', true) ?: [],
        'downloads'     => $downloads,
        'peer_columns'  => array_chunk($peer_models, $half),
    ];
}

/**
 * Collect all downloadable files across published products for the Download Center page.
 */
function pb_get_all_downloads(): array {
    $all_prods = get_posts([
        'post_type'      => 'pb_product',
        'post_status'    => 'publish',
        'posts_per_page' => -1,
        'orderby'        => 'title',
        'order'          => 'ASC',
    ]);

    $rows = [];
    foreach ($all_prods as $pr) {
        $p_cats   = wp_get_post_terms($pr->ID, 'pb_category');
        $cat_slug = (!is_wp_error($p_cats) && !empty($p_cats)) ? $p_cats[0]->slug : 'other';
        $dls      = json_decode(get_post_meta($pr->ID, '_pb_downloads_json', true) ?: '[]', true) ?: [];
        $ds       = get_post_meta($pr->ID, '_pb_datasheet_url', true);

        if (empty($dls) && $ds) {
            $dls[] = [
                'title' => $pr->post_title . ' Datasheet',
                'date'  => '',
                'url'   => $ds,
            ];
        }

        foreach ($dls as $d) {
            $rows[] = [
                'model'    => $pr->post_title,
                'cat_slug' => $cat_slug,
                'title'    => $d['title'],
                'date'     => $d['date'] ?? '',
                'url'      => $d['url'],
            ];
        }
    }

    return $rows;
}

/**
 * Map corporate page slugs to their template-parts/pages/ file names.
 */
function pb_get_page_template_part(string $slug): ?string {
    $map = [
        'gioi-thieu'            => 'overview',
        'chung-nhan'            => 'certificates',
        'nang-luc-san-xuat'     => 'business',
        'phan-phoi-tai-viet-nam'=> 'network',
        'giai-phap-iot'         => 'iot',
        'oem-odm'               => 'oem-odm',
        'giai-phap-mdm'         => 'mdm',
        'trung-tam-tai-ve'      => 'downloads',
        'ho-tro-ky-thuat'       => 'support',
        'cau-hoi-thuong-gap'    => 'faq',
        'lien-he'               => 'contact',
        'lien-he-ky-thuat'      => 'contact',
    ];

    return $map[$slug] ?? null;
}
