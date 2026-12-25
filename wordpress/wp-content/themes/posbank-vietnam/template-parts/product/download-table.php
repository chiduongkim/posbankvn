<?php
/**
 * Product Datasheet / Downloads Table.
 *
 * @var array $args {
 *   @type array  $downloads
 *   @type string $extra_class
 * }
 */

if (!defined('ABSPATH')) {
    exit;
}

$downloads   = $args['downloads'] ?? [];
$extra_class = $args['extra_class'] ?? '';
?>
<section class="download-result-wrap <?php echo esc_attr($extra_class); ?>">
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
        <?php if (empty($downloads)): ?>
            <tr>
                <td colspan="4" class="pb-dl-empty">Chưa có tài liệu tải xuống cho sản phẩm này.</td>
            </tr>
        <?php else: ?>
            <?php foreach ($downloads as $idx => $dl): ?>
                <tr>
                    <td class="mh"><div class="num"><?php echo count($downloads) - $idx; ?></div></td>
                    <td>
                        <a href="javascript:void(0)" class="tit"><?php echo esc_html((string) preg_replace('/\b(Data\s*Sheet|Datasheet)\b/i', 'Tài liệu kỹ thuật', $dl['title'])); ?></a>
                    </td>
                    <td colspan="2">
                        <?php if (!empty($dl['date'])): ?>
                            <ul>
                                <li><i class="el-icon-date"></i> <span><?php echo esc_html($dl['date']); ?></span></li>
                            </ul>
                        <?php endif; ?>
                        <div class="tbl-btn-wrap">
                            <button type="button" data-open-url="<?php echo esc_url($dl['url']); ?>">
                                <span>Tải về</span>
                                <i class="el-icon-download"></i>
                            </button>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </table>
</section>
