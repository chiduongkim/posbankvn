<?php
/**
 * Product Feature Block renderer (display, performance, design, connectivity, options, applications, generic).
 *
 * @var array $args {
 *   @type array  $block
 *   @type string $slug
 *   @type string $model_name
 * }
 */

if (!defined('ABSPATH')) {
    exit;
}

$blk        = $args['block'] ?? [];
$slug       = $args['slug'] ?? '';
$model_name = $args['model_name'] ?? '';

$type  = $blk['type'] ?? '';
$b_cls = $blk['classes'] ?? ($type . ' ' . $slug);
$cate  = $blk['cate'] ?? '';
$title = $blk['title'] ?? '';
$sub   = $blk['subtitle'] ?? '';
$desc  = $blk['desc'] ?? '';
$stats = $blk['stats'] ?? [];
$imgs  = $blk['images'] ?? [];

if ($type === 'fea-display'): ?>
    <div class="<?php echo esc_attr($b_cls); ?>">
        <div class="rela">
            <div class="cont">
                <div class="tit"><?php echo nl2br(esc_html($title)); ?></div>
                <?php if ($sub): ?>
                    <div class="etc"><div class="etc-item"><strong><?php echo nl2br(esc_html($sub)); ?></strong></div></div>
                <?php endif; ?>
            </div>
            <?php if ($desc): ?>
                <div class="desc"><?php echo nl2br(esc_html($desc)); ?></div>
            <?php endif; ?>
            <?php if (!empty($stats)): ?>
                <ul>
                    <?php foreach ($stats as $st): ?>
                        <li>
                            <div class="value"><?php echo esc_html($st['value'] ?? ''); ?></div>
                            <div class="key"><?php echo esc_html($st['key'] ?? ''); ?></div>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </div>
    </div>

<?php elseif ($type === 'fea-performence'): ?>
    <div class="<?php echo esc_attr($b_cls); ?>">
        <div class="rela">
            <div class="cont">
                <div class="tit"><?php echo nl2br(esc_html($title)); ?></div>
                <?php if ($sub): ?>
                    <div class="etc"><?php echo nl2br(esc_html($sub)); ?></div>
                <?php endif; ?>
            </div>
            <?php if ($desc): ?>
                <div class="desc"><?php echo nl2br(esc_html($desc)); ?></div>
            <?php endif; ?>
            <?php if (!empty($imgs)): ?>
                <ul>
                    <?php foreach ($imgs as $im): ?>
                        <?php if (empty($im['src'])) continue; ?>
                        <li>
                            <div class="ico"><img src="<?php echo esc_url(pb_asset($im['src'])); ?>" alt=""></div>
                            <?php if (!empty($im['caption'])): ?>
                                <div class="txt"><?php echo nl2br(esc_html($im['caption'])); ?></div>
                            <?php endif; ?>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </div>
    </div>

<?php elseif ($type === 'fea-design'): ?>
    <div class="<?php echo esc_attr($b_cls); ?>">
        <div class="rela">
            <div class="cont">
                <div class="tit"><?php echo nl2br(esc_html($title)); ?></div>
                <?php if ($sub): ?>
                    <div class="etc"><?php echo nl2br(esc_html($sub)); ?></div>
                <?php endif; ?>
            </div>
            <?php if ($desc): ?>
                <ul><li><?php echo nl2br(esc_html($desc)); ?></li></ul>
            <?php endif; ?>
        </div>
        <?php if (!empty($imgs[0]['src'])): ?>
            <div class="pic"><img src="<?php echo esc_url(pb_asset($imgs[0]['src'])); ?>" alt="<?php echo esc_attr($model_name); ?>"></div>
        <?php endif; ?>
    </div>

<?php elseif ($type === 'fea-connectivity-item01'): ?>
    <div class="<?php echo esc_attr($b_cls); ?>">
        <div class="rela">
            <div class="cont">
                <?php if ($cate): ?><div class="cate"><?php echo esc_html($cate); ?></div><?php endif; ?>
                <div class="stit"><?php echo nl2br(esc_html($title)); ?></div>
            </div>
            <?php if ($desc): ?>
                <div class="sdesc"><?php echo nl2br(esc_html($desc)); ?></div>
            <?php endif; ?>
        </div>
    </div>

<?php elseif ($type === 'fea-options'): ?>
    <div class="<?php echo esc_attr($b_cls); ?>">
        <div class="rela">
            <div class="cont">
                <?php if ($cate): ?><div class="cate"><?php echo esc_html($cate); ?></div><?php endif; ?>
                <div class="tit"><?php echo nl2br(esc_html($title)); ?></div>
                <?php if ($desc): ?><div class="desc"><?php echo nl2br(esc_html($desc)); ?></div><?php endif; ?>
            </div>
            <?php if (!empty($stats)): ?>
                <ul>
                    <?php foreach ($stats as $st): ?>
                        <li>
                            <div class="value"><?php echo esc_html($st['value'] ?? ''); ?></div>
                            <div class="key"><?php echo esc_html($st['key'] ?? ''); ?></div>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </div>
    </div>

<?php elseif ($type === 'fea-applications'): ?>
    <div class="<?php echo esc_attr($b_cls); ?>">
        <div class="rela">
            <div class="cont">
                <div class="tit"><?php echo nl2br(esc_html($title)); ?></div>
                <?php if ($desc): ?><div class="desc"><?php echo nl2br(esc_html($desc)); ?></div><?php endif; ?>
            </div>
            <?php if (!empty($imgs)): ?>
                <ul class="list03">
                    <?php foreach ($imgs as $im): ?>
                        <?php if (empty($im['src'])) continue; ?>
                        <li>
                            <div class="pic"><img src="<?php echo esc_url(pb_asset($im['src'])); ?>" alt=""></div>
                            <div class="txt"><?php echo esc_html($im['caption'] ?? ''); ?></div>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </div>
    </div>

<?php else: ?>
    <div class="<?php echo esc_attr($b_cls); ?>">
        <div class="rela">
            <div class="cont">
                <?php if ($cate): ?><div class="cate"><?php echo esc_html($cate); ?></div><?php endif; ?>
                <?php if ($title): ?><div class="tit"><?php echo nl2br(esc_html($title)); ?></div><?php endif; ?>
                <?php if ($desc): ?><div class="desc"><?php echo nl2br(esc_html($desc)); ?></div><?php endif; ?>
            </div>
            <?php if (!empty($imgs)): ?>
                <ul>
                    <?php foreach ($imgs as $im): ?>
                        <?php if (empty($im['src'])) continue; ?>
                        <li>
                            <div class="pic"><img src="<?php echo esc_url(pb_asset($im['src'])); ?>" alt=""></div>
                            <?php if (!empty($im['caption'])): ?><div class="txt"><?php echo esc_html($im['caption']); ?></div><?php endif; ?>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </div>
    </div>
<?php endif; ?>
