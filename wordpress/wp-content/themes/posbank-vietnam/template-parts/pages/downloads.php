<?php
/**
 * Download Center Page Template Part (/trung-tam-tai-ve/).
 */

if (!defined('ABSPATH')) {
    exit;
}

$dl_rows = pb_get_all_downloads();
?>
<section class="download-form-wrap">
    <form class="form-item" id="pb-dl-form">
        <select class="select" id="pb-dl-cat">
            <option value="all">Danh mục sản phẩm</option>
            <?php foreach (pb_get_categories_config() as $cat): ?>
                <option value="<?php echo esc_attr($cat['slug']); ?>"><?php echo esc_html($cat['name']); ?></option>
            <?php endforeach; ?>
        </select>
        <input type="text" class="select pb-dl-search-input" id="pb-dl-search" placeholder="Nhập tên sản phẩm (VD: APEXA, FORGED...)">
        <button type="submit"><i class="bi bi-search"></i></button>
    </form>
</section>

<section class="download-result-wrap pb-dl-result-visible">
    <table>
        <colgroup>
            <col class="mh" width="100">
            <col width="">
            <col width="140">
            <col width="140">
        </colgroup>
        <tr>
            <th class="mh">No.</th>
            <th>Tiêu đề</th>
            <th colspan="2">Ngày</th>
        </tr>
        <?php foreach ($dl_rows as $idx => $row): ?>
            <tr data-dl-row data-dl-cat="<?php echo esc_attr($row['cat_slug']); ?>">
                <td class="mh"><div class="num"><?php echo $idx + 1; ?></div></td>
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
