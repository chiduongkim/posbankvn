<?php
/**
 * Download Center Page Template Part (/trung-tam-tai-ve/)
 * Matches posbank.com/support/download-list.php: Catalogue button + 3 cascading <select> dropdowns (no text input).
 */

if (!defined('ABSPATH')) {
    exit;
}

$dl_rows       = pb_get_all_downloads();
$categories    = pb_get_categories_config();
$catalogue_url = 'https://cdn.posbank.com/uploads/catalogue/2026 POSBANK Catalogue-3Q.pdf';
$catalogue_ico = pb_asset('https://cdn.posbank.com/assets/image/common/catalogue_download_img.png');

// Collect distinct document types and category -> products mapping for cascading selects
$doc_types    = [];
$cat_products = [];
foreach ($dl_rows as $row) {
    $doc_types[$row['type_slug']] = $row['type_label'];
    $cat_products[$row['cat_slug']][$row['model_slug']] = $row['model'];
}
if (empty($doc_types)) {
    $doc_types['datasheet'] = 'Tài liệu kỹ thuật';
}
foreach ($cat_products as &$models_map) {
    asort($models_map, SORT_NATURAL | SORT_FLAG_CASE);
}
unset($models_map);
?>
<div class="pb-dl-catalogue-wrap">
    <a class="pb-dl-catalogue-btn" href="<?php echo esc_url($catalogue_url); ?>" target="_blank" rel="noopener">
        <span>Hồ sơ sản phẩm</span>
        <?php if ($catalogue_ico): ?>
            <img src="<?php echo esc_url($catalogue_ico); ?>" alt="Tải về">
        <?php endif; ?>
    </a>
</div>

<section class="download-form-wrap pb-dl-form-wrap">
    <form class="form-item"
          id="pb-dl-form"
          data-cat-products="<?php echo esc_attr(wp_json_encode($cat_products, JSON_UNESCAPED_UNICODE)); ?>">
        <select class="select" id="pb-dl-type" name="doc_type" aria-label="Loại tài liệu">
            <option value="">Loại tài liệu</option>
            <?php foreach ($doc_types as $type_slug => $type_label): ?>
                <option value="<?php echo esc_attr($type_slug); ?>"><?php echo esc_html($type_label); ?></option>
            <?php endforeach; ?>
        </select>

        <select class="select" id="pb-dl-cat" name="product_category" aria-label="Danh mục sản phẩm">
            <option value="">Danh mục sản phẩm</option>
            <?php foreach ($categories as $cat): ?>
                <?php if (empty($cat_products[$cat['slug']])) continue; ?>
                <option value="<?php echo esc_attr($cat['slug']); ?>"><?php echo esc_html($cat['name']); ?></option>
            <?php endforeach; ?>
        </select>

        <select class="select" id="pb-dl-product" name="product_name" aria-label="Tên sản phẩm">
            <option value="">Tên sản phẩm</option>
        </select>

        <button type="submit" class="pb-dl-submit" aria-label="Tìm kiếm">
            <svg width="24" height="24" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true">
                <path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85zm-5.242 1.156a5 5 0 1 1 0-10 5 5 0 0 1 0 10z"/>
            </svg>
        </button>
    </form>
</section>

<section class="download-result-wrap pb-dl-result-visible" id="pb-dl-results">
    <table>
        <colgroup>
            <col class="mh" width="100">
            <col width="">
            <col width="140">
            <col width="140">
        </colgroup>
        <tr>
            <th class="mh">STT</th>
            <th>Tiêu đề</th>
            <th colspan="2">Ngày</th>
        </tr>
        <tr id="pb-dl-prompt-row">
            <td colspan="4" class="pb-dl-empty">Vui lòng chọn loại tài liệu, danh mục sản phẩm và tên sản phẩm phía trên.</td>
        </tr>
        <tr id="pb-dl-empty-row" class="pb-hidden">
            <td colspan="4" class="pb-dl-empty">Không tìm thấy tài liệu phù hợp với lựa chọn của bạn.</td>
        </tr>
        <?php foreach ($dl_rows as $idx => $row): ?>
            <tr class="pb-hidden"
                data-dl-row
                data-dl-type="<?php echo esc_attr($row['type_slug']); ?>"
                data-dl-cat="<?php echo esc_attr($row['cat_slug']); ?>"
                data-dl-model="<?php echo esc_attr($row['model_slug']); ?>">
                <td class="mh"><div class="num" data-dl-num><?php echo $idx + 1; ?></div></td>
                <td>
                    <a href="javascript:void(0)" class="tit"><?php echo esc_html($row['title']); ?></a>
                    <div class="desc"><?php echo esc_html($row['model']); ?></div>
                </td>
                <td colspan="2">
                    <?php if ($row['date']): ?>
                        <ul><li><i class="el-icon-date"></i> <span><?php echo esc_html($row['date']); ?></span></li></ul>
                    <?php endif; ?>
                    <div class="tbl-btn-wrap">
                        <button type="button" data-open-url="<?php echo esc_url($row['url']); ?>">
                            <span>Tải về</span>
                            <i class="el-icon-download"></i>
                        </button>
                    </div>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
</section>
