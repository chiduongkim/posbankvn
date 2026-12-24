<?php
/**
 * Reusable Post / News / Search Card (<li>) inside .news-list-wrap > ul.
 *
 * @var array $args {
 *   @type string $url       Target permalink.
 *   @type string $title     Post title.
 *   @type string $image     Image URL (already resolved or raw for pb_asset).
 *   @type string $thumb_html Optional pre-rendered thumbnail HTML fallback.
 *   @type string $excerpt   Short description text.
 *   @type string $date      Optional date string (rendered for Case Study cards).
 * }
 */

if (!defined('ABSPATH')) {
    exit;
}

$url        = $args['url'] ?? '';
$title      = $args['title'] ?? '';
$image      = $args['image'] ?? '';
$thumb_html = $args['thumb_html'] ?? '';
$excerpt    = $args['excerpt'] ?? '';
$date       = $args['date'] ?? '';
?>
<li>
    <div class="pic">
        <a href="<?php echo esc_url($url); ?>">
            <?php if ($image): ?>
                <img src="<?php echo esc_url(pb_asset($image)); ?>" alt="<?php echo esc_attr($title); ?>">
            <?php elseif ($thumb_html): ?>
                <?php echo $thumb_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
            <?php endif; ?>
        </a>
    </div>
    <div class="cont">
        <div class="tit"><a href="<?php echo esc_url($url); ?>"><?php echo esc_html($title); ?></a></div>
        <div class="desc"><?php echo esc_html($excerpt); ?></div>
        <div class="etc">
            <?php if ($date !== ''): ?>
                <div class="date">
                    <i class="el-icon-date"></i>
                    <span><?php echo esc_html($date); ?></span>
                </div>
            <?php endif; ?>
            <button type="button" data-href="<?php echo esc_url($url); ?>">Xem thêm</button>
        </div>
    </div>
</li>
