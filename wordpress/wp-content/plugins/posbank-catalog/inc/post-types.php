<?php
/**
 * Custom Post Types, Taxonomies, and WordPress Admin Menu Ordering.
 */

if (!defined('ABSPATH')) {
    exit;
}

add_action('init', function () {
    register_taxonomy('pb_category', ['pb_product'], [
        'labels'            => [
            'name'          => 'Danh mục sản phẩm',
            'singular_name' => 'Danh mục sản phẩm',
            'search_items'  => 'Tìm danh mục',
            'all_items'     => 'Tất cả danh mục',
            'edit_item'     => 'Chỉnh sửa danh mục',
            'add_new_item'  => 'Thêm danh mục mới',
            'menu_name'     => 'Danh mục SP',
        ],
        'hierarchical'      => true,
        'public'            => true,
        'show_ui'           => true,
        'show_admin_column' => true,
        'show_in_rest'      => true,
        'rewrite'           => ['slug' => 'danh-muc-san-pham', 'with_front' => false],
    ]);

    register_taxonomy('pb_series', ['pb_product'], [
        'labels'            => [
            'name'          => 'Dòng sản phẩm (Series)',
            'singular_name' => 'Dòng sản phẩm',
            'menu_name'     => 'Dòng Series',
        ],
        'hierarchical'      => true,
        'public'            => true,
        'show_ui'           => true,
        'show_admin_column' => true,
        'show_in_rest'      => true,
        'rewrite'           => ['slug' => 'dong-san-pham', 'with_front' => false],
    ]);

    register_post_type('pb_product', [
        'labels'        => [
            'name'          => '1. Sản phẩm POSBANK',
            'singular_name' => 'Sản phẩm',
            'add_new'       => 'Thêm sản phẩm mới',
            'add_new_item'  => 'Thêm sản phẩm POSBANK mới',
            'edit_item'     => 'Chỉnh sửa sản phẩm',
            'new_item'      => 'Sản phẩm mới',
            'view_item'     => 'Xem trang sản phẩm',
            'search_items'  => 'Tìm theo tên model',
            'not_found'     => 'Không tìm thấy sản phẩm nào',
            'menu_name'     => '1. Sản phẩm POSBANK',
        ],
        'public'        => true,
        'has_archive'   => 'tat-ca-san-pham',
        'menu_icon'     => 'dashicons-desktop',
        'menu_position' => 20,
        'supports'      => ['title', 'editor', 'thumbnail', 'excerpt', 'page-attributes'],
        'show_in_rest'  => true,
        'rewrite'       => ['slug' => 'san-pham', 'with_front' => false],
    ]);

    register_post_type('pb_case', [
        'labels'        => [
            'name'          => 'Dự án tiêu biểu',
            'singular_name' => 'Dự án tiêu biểu',
            'add_new'       => 'Thêm Dự án tiêu biểu',
            'add_new_item'  => 'Thêm Dự án tiêu biểu mới',
            'edit_item'     => 'Chỉnh sửa Dự án tiêu biểu',
            'menu_name'     => '4. Dự án tiêu biểu',
        ],
        'public'        => true,
        'has_archive'   => 'du-an',
        'menu_icon'     => 'dashicons-portfolio',
        'menu_position' => 23,
        'supports'      => ['title', 'editor', 'thumbnail', 'excerpt', 'page-attributes'],
        'show_in_rest'  => true,
        'rewrite'       => ['slug' => 'case-study', 'with_front' => false],
    ]);

    register_taxonomy('pb_faq_cat', ['pb_faq'], [
        'labels'            => [
            'name'          => 'Nhóm câu hỏi FAQ',
            'singular_name' => 'Nhóm FAQ',
        ],
        'hierarchical'      => true,
        'public'            => false,
        'show_ui'           => true,
        'show_admin_column' => true,
    ]);

    register_post_type('pb_faq', [
        'labels'        => [
            'name'          => '5. Hỗ trợ FAQ',
            'singular_name' => 'Câu hỏi FAQ',
            'add_new'       => 'Thêm câu hỏi',
            'add_new_item'  => 'Thêm câu hỏi FAQ mới',
            'edit_item'     => 'Chỉnh sửa FAQ',
            'menu_name'     => '5. Hỗ trợ FAQ',
        ],
        'public'        => false,
        'show_ui'       => true,
        'menu_icon'     => 'dashicons-editor-help',
        'menu_position' => 24,
        'supports'      => ['title', 'editor', 'page-attributes'],
    ]);

    register_post_type('pb_inquiry', [
        'labels'       => [
            'name'          => '6. Liên hệ & Báo giá',
            'singular_name' => 'Yêu cầu khách hàng',
            'edit_item'     => 'Chi tiết yêu cầu khách hàng',
            'search_items'  => 'Tìm theo khách hàng / SĐT / công ty',
            'menu_name'     => '6. Liên hệ & Báo giá',
        ],
        'public'        => false,
        'show_ui'       => true,
        'menu_icon'     => 'dashicons-email-alt',
        'menu_position' => 25,
        'supports'      => ['title'],
        'capabilities'  => [
            'create_posts'       => 'do_not_allow',
            'edit_post'          => 'edit_others_posts',
            'read_post'          => 'edit_others_posts',
            'delete_post'        => 'delete_others_posts',
            'edit_posts'         => 'edit_others_posts',
            'edit_others_posts'  => 'edit_others_posts',
            'publish_posts'      => 'edit_others_posts',
            'read_private_posts' => 'edit_others_posts',
            'delete_posts'       => 'delete_others_posts',
        ],
        'map_meta_cap'  => false,
    ]);
});

add_action('admin_menu', function () {
    global $menu;
    if (!is_array($menu)) {
        return;
    }

    $new_inquiries = get_posts([
        'post_type'      => 'pb_inquiry',
        'post_status'    => 'publish',
        'posts_per_page' => -1,
        'fields'         => 'ids',
        'meta_query'     => [
            [
                'key'     => '_pb_inq_status',
                'value'   => 'new',
                'compare' => '=',
            ],
        ],
    ]);
    $count = count($new_inquiries);

    foreach ($menu as $idx => $item) {
        if (empty($item[2])) {
            continue;
        }
        if ($item[2] === 'edit.php?post_type=page') {
            $menu[$idx][0] = '2. Trang nội dung';
        } elseif ($item[2] === 'edit.php') {
            $menu[$idx][0] = '3. Tin tức & Hoạt động';
        } elseif ($item[2] === 'edit.php?post_type=pb_inquiry' && $count > 0) {
            $menu[$idx][0] .= sprintf(' <span class="awaiting-mod">%d</span>', $count);
        } elseif ($item[2] === 'edit-comments.php') {
            unset($menu[$idx]);
        }
    }
}, 99);

add_filter('custom_menu_order', '__return_true');
add_filter('menu_order', function () {
    return [
        'index.php',
        'separator1',
        'edit.php?post_type=pb_product',
        'edit.php?post_type=page',
        'edit.php',
        'edit.php?post_type=pb_case',
        'edit.php?post_type=pb_faq',
        'edit.php?post_type=pb_inquiry',
        'pb-multimex-settings',
        'separator2',
        'upload.php',
        'themes.php',
        'plugins.php',
        'users.php',
        'tools.php',
        'options-general.php',
    ];
});
