<?php
/**
 * Reusable Product Family Card (<li>) for All Products & Category pages.
 *
 * @var array $args {
 *   @type array $family      Family data array (family, cate, image, models).
 *   @type array $real_models Filtered list of models with detail pages.
 * }
 */

if (!defined('ABSPATH')) {
    exit;
}

$fam         = $args['family'] ?? [];
$real_models = $args['real_models'] ?? [];
$has_models  = !empty($real_models);
?>
<li>
    <div class="pic">
        <?php if (!empty($fam['image'])): ?>
            <?php if ($has_models): ?>
                <a href="<?php echo esc_url($real_models[0]['url']); ?>">
                    <img src="<?php echo esc_url(pb_asset($fam['image'])); ?>" alt="<?php echo esc_attr($fam['family'] ?? ''); ?>">
                </a>
            <?php else: ?>
                <img src="<?php echo esc_url(pb_asset($fam['image'])); ?>" alt="<?php echo esc_attr($fam['family'] ?? ''); ?>">
            <?php endif; ?>
        <?php endif; ?>
    </div>
    <div class="cont">
        <div class="cate"><?php echo esc_html($fam['cate'] ?? ''); ?></div>
        <div class="tit <?php echo $has_models ? '' : 'bn'; ?> no-translate" translate="no">
            <?php echo esc_html($fam['family'] ?? ''); ?>
        </div>
        <?php if ($has_models): ?>
            <ul>
                <?php foreach ($real_models as $model): ?>
                    <li>
                        <a class="no-translate" translate="no" href="<?php echo esc_url($model['url']); ?>">
                            <?php echo esc_html($model['title']); ?>
                        </a>
                        <a class="viewer-btn" href="<?php echo esc_url($model['url']); ?>">Xem →</a>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </div>
</li>
