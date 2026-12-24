<?php
/**
 * Product Key Features Section (.fea-key).
 *
 * @var array $args {
 *   @type array  $key_features
 *   @type string $model_name
 * }
 */

if (!defined('ABSPATH')) {
    exit;
}

$key_features = $args['key_features'] ?? [];
$model_name   = $args['model_name'] ?? '';
if (empty($key_features)) {
    return;
}
?>
<div class="fea-key">
    <div class="rela">
        <div class="cont">
            <div class="tit">TÍNH NĂNG NỔI BẬT</div>
        </div>
    </div>
    <?php foreach ($key_features as $kIdx => $kf): ?>
        <div class="key-item">
            <div class="cont <?php echo ($kIdx % 2 === 1) ? 'even' : ''; ?>">
                <?php if (!empty($kf['cate'])): ?>
                    <div class="cate"><?php echo esc_html($kf['cate']); ?></div>
                <?php endif; ?>
                <div class="stit <?php echo !empty($kf['cate']) ? 'mt0' : ''; ?>">
                    <?php echo nl2br(esc_html($kf['title'] ?? '')); ?>
                </div>
                <div class="sdesc"><?php echo nl2br(esc_html($kf['desc'] ?? '')); ?></div>
            </div>
            <div class="pic">
                <?php if (!empty($kf['image'])): ?>
                    <img src="<?php echo esc_url(pb_asset($kf['image'])); ?>" alt="<?php echo esc_attr($kf['title'] ?? $model_name); ?>">
                <?php endif; ?>
            </div>
        </div>
    <?php endforeach; ?>
</div>
