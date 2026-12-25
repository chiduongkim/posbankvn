<?php
/**
 * Single POSBANK Product Detail Template (single-pb_product.php).
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();

while (have_posts()):
    the_post();
    $product      = pb_get_product_view_data(get_the_ID());
    $key_rendered = false;
    ?>
    <div class="container has-pos-header" id="contents">
        <!-- Sticky Product Secondary Header (.pos-header) -->
        <section class="pos-header">
            <div class="rela">
                <div class="pos-select-menu">
                    <a href="javascript:void(0)">
                        <img src="<?php echo esc_url(pb_asset('https://cdn.posbank.com/assets/image/ico/ico-hardware-list03.png')); ?>" alt="">
                        <strong class="no-translate" translate="no"><?php echo esc_html($product['series_label']); ?></strong>
                        <span class="no-translate" translate="no"><?php echo esc_html($product['model_name']); ?></span>
                        <i class="el-icon-arrow-down"></i>
                    </a>
                    <div class="pos-rs-list">
                        <div class="neo">
                            <?php foreach ($product['peer_columns'] as $col_posts): ?>
                                <ul>
                                    <?php foreach ($col_posts as $mp): ?>
                                        <li>
                                            <a class="no-translate" translate="no" href="<?php echo esc_url(get_permalink($mp->ID)); ?>">
                                                <?php echo esc_html($mp->post_title); ?>
                                            </a>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>

                <div class="pos-tabs-menu">
                    <ul>
                        <li><a href="javascript:void(0)" class="on" data-id="features">Tính năng</a></li>
                        <?php if (!empty($product['specs'])): ?>
                            <li><a href="javascript:void(0)" data-id="spec">Thông số kỹ thuật</a></li>
                        <?php endif; ?>
                        <?php if (!empty($product['downloads'])): ?>
                            <li><a href="javascript:void(0)" data-id="download">Trung tâm tải về</a></li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>
        </section>

        <!-- TAB 1: FEATURES (#features) -->
        <section id="features" class="pos-tabarea on">
            <div class="<?php echo esc_attr($product['intro_classes']); ?> pb-intro-hero">
                <?php if ($product['datasheet']): ?>
                    <button class="datasheet" type="button" data-open-url="<?php echo esc_url($product['datasheet']); ?>">Tài liệu kỹ thuật</button>
                <?php endif; ?>
                <div class="cont">
                    <div class="tit no-translate" translate="no"><?php echo esc_html($product['intro_title']); ?></div>
                    <div class="desc"><?php echo nl2br(esc_html($product['intro_desc'])); ?></div>
                </div>
            </div>

            <?php if (!empty($product['icons'])): ?>
                <div class="fea-versatile">
                    <div class="rela">
                        <div class="cont">
                            <div class="tit"><?php echo esc_html($product['icons_title']); ?></div>
                            <div class="pic"></div>
                        </div>
                        <ul class="list02">
                            <?php foreach ($product['icons'] as $ic): ?>
                                <li>
                                    <div class="ico">
                                        <?php if (!empty($ic['icon'])): ?>
                                            <img src="<?php echo esc_url(pb_asset($ic['icon'])); ?>" alt="">
                                        <?php endif; ?>
                                    </div>
                                    <div class="sdesc"><?php echo nl2br(esc_html($ic['label'] ?? '')); ?></div>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
            <?php endif; ?>

            <?php foreach ($product['blocks'] as $blk):
                $type = $blk['type'] ?? '';

                if (!$key_rendered && in_array($type, ['fea-connectivity-item01', 'fea-options', 'fea-applications'], true)) {
                    $key_rendered = true;
                    get_template_part('template-parts/product/key-features', null, [
                        'key_features' => $product['key_features'],
                        'model_name'   => $product['model_name'],
                    ]);
                }

                get_template_part('template-parts/product/feature-block', null, [
                    'block'      => $blk,
                    'slug'       => $product['slug'],
                    'model_name' => $product['model_name'],
                ]);
            endforeach; ?>

            <?php if (!$key_rendered): ?>
                <?php get_template_part('template-parts/product/key-features', null, [
                    'key_features' => $product['key_features'],
                    'model_name'   => $product['model_name'],
                ]); ?>
            <?php endif; ?>

            <?php if (!empty($product['processor_info']) || !empty($product['specs']) || !empty($product['downloads'])): ?>
                <div class="hw-spec-btn-box">
                    <?php if (!empty($product['processor_info'])): ?>
                        <button class="hw-spec-btn1" type="button">BỘ VI XỬ LÝ<i class="el-icon-arrow-down"></i></button>
                    <?php endif; ?>
                    <?php if (!empty($product['specs'])): ?>
                        <button class="hw-spec-btn2" type="button">THÔNG SỐ KỸ THUẬT<i class="el-icon-arrow-down"></i></button>
                    <?php endif; ?>
                    <?php if (!empty($product['downloads'])): ?>
                        <button class="hw-spec-btn3" type="button">TÀI LIỆU KỸ THUẬT<i class="el-icon-arrow-down"></i></button>
                    <?php endif; ?>
                </div>

                <?php if (!empty($product['processor_info'])): ?>
                    <div class="spec-rela hw-processor">
                        <div class="spec-tit proc-tit no-translate" translate="no"><?php echo esc_html($product['model_name']); ?></div>
                        <div class="proc-body">
                            <div class="proc-body-name no-translate" translate="no"><?php echo esc_html($product['model_name']); ?></div>
                            <div class="proc-body-cpu">
                                <div class="pb-proc-text"><?php echo nl2br(esc_html($product['processor_info'])); ?></div>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

                <?php if (!empty($product['specs'])): ?>
                    <div class="spec-rela hw-spec-rela">
                        <div class="spec-tit no-translate" translate="no"><?php echo esc_html($product['model_name']); ?></div>
                        <?php get_template_part('template-parts/product/spec-list', null, ['specs' => $product['specs']]); ?>
                    </div>
                <?php endif; ?>

                <?php if (!empty($product['downloads'])): ?>
                    <?php get_template_part('template-parts/product/download-table', null, [
                        'downloads'   => $product['downloads'],
                        'extra_class' => 'hw-datasheet',
                    ]); ?>
                <?php endif; ?>
            <?php endif; ?>
        </section>

        <?php if (!empty($product['specs'])): ?>
            <!-- TAB 2: SPECIFICATIONS (#spec) -->
            <section id="spec" class="pos-tabarea">
                <div class="spec-rela">
                    <div class="spec-tit no-translate" translate="no"><?php echo esc_html($product['model_name']); ?></div>
                    <?php get_template_part('template-parts/product/spec-list', null, ['specs' => $product['specs']]); ?>
                    <div class="help-msg">* Thông số kỹ thuật có thể thay đổi mà không cần báo trước.</div>
                </div>
            </section>
        <?php endif; ?>

        <?php if (!empty($product['downloads'])): ?>
            <!-- TAB 3: DOWNLOAD CENTER (#download) -->
            <section id="download" class="pos-tabarea">
                <?php get_template_part('template-parts/product/download-table', null, [
                    'downloads'   => $product['downloads'],
                    'extra_class' => '',
                ]); ?>
            </section>
        <?php endif; ?>
    </div>
<?php
endwhile;

get_footer();
