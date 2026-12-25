<?php
/**
 * POSBANK Việt Nam Homepage (front-page.php).
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();

$hero_slides     = pb_get_home_hero_slides();
$featured_slides = pb_get_home_featured_slides();
$news_query      = new WP_Query([
    'post_type'      => 'post',
    'post_status'    => 'publish',
    'posts_per_page' => 4,
]);
?>
<div class="container header-top" id="contents">
    <div id="fullpage">
        <ul id="nav-menu">
            <li data-menuanchor="main" class="active"><a href="#main">TRANG CHỦ</a></li>
            <li data-menuanchor="products"><a href="#products">SẢN PHẨM</a></li>
            <li data-menuanchor="company"><a href="#company">GIỚI THIỆU</a></li>
            <li data-menuanchor="news"><a href="#news">TIN TỨC</a></li>
        </ul>

        <!-- SECTION 1: HERO BANNER -->
        <section id="main" class="main-latest-wrap section">
            <div class="rela">
                <div id="main-slide" class="swiper-container">
                    <div class="swiper-wrapper">
                        <?php foreach ($hero_slides as $slide): ?>
                            <div class="swiper-slide">
                                <div class="media-wrap video-container"
                                     data-pc="<?php echo esc_url(pb_asset($slide['pc'])); ?>"
                                     data-mobile="<?php echo esc_url(pb_asset($slide['mobile'])); ?>"
                                     data-tablet="<?php echo esc_url(pb_asset($slide['tablet'])); ?>">
                                </div>
                                <div class="main-banner-txt-con txt-con-right">
                                    <div class="main-banner-txt-box txt-box-right">
                                        <div class="main-banner-txt-inner txt-inner-right">
                                            <ul>
                                                <li class="main-pro-intro"><?php echo esc_html($slide['intro']); ?></li>
                                                <li class="main-pro-name"><?php echo esc_html($slide['name']); ?></li>
                                                <li><a href="<?php echo esc_url(home_url($slide['link'])); ?>" class="more-btn">xem thêm +</a></li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <div class="swiper-pagination"></div>
                </div>
            </div>
        </section>

        <!-- SECTION 2: PRODUCT SHOWCASE -->
        <section id="products" class="main-product-wrap hei-100vh section">
            <div class="rela">
                <div id="product-slide" class="swiper-container">
                    <div class="swiper-wrapper">
                        <?php foreach ($featured_slides as $sl):
                            $img_url = pb_asset($sl['img']);
                            ?>
                            <div class="swiper-slide">
                                <div class="product-wrap">
                                    <div class="pro-img-box">
                                        <img class="wimg" src="<?php echo esc_url($img_url); ?>" alt="<?php echo esc_attr($sl['name']); ?>">
                                        <img class="mimg" src="<?php echo esc_url($img_url); ?>" alt="<?php echo esc_attr($sl['name']); ?>">
                                        <img class="timg" src="<?php echo esc_url($img_url); ?>" alt="<?php echo esc_attr($sl['name']); ?>">
                                    </div>
                                    <div class="pro-txt-box">
                                        <ul>
                                            <li class="pro-cate"><?php echo esc_html($sl['cate']); ?></li>
                                            <li class="pro-name no-translate" translate="no"><?php echo esc_html($sl['name']); ?></li>
                                            <li class="pro-disc"><?php echo esc_html($sl['desc']); ?></li>
                                        </ul>
                                        <div class="pro-icon">
                                            <?php foreach ($sl['icons'] as $ic): ?>
                                                <div class="pro-icon-wrap">
                                                    <img src="<?php echo esc_url(pb_asset($ic['icon'])); ?>" alt="">
                                                    <div class="pro-icon-label">
                                                        <?php echo wp_kses($ic['label'], ['br' => []]); ?>
                                                    </div>
                                                </div>
                                            <?php endforeach; ?>
                                        </div>
                                        <div class="view-more">
                                            <a href="<?php echo esc_url(home_url('/san-pham/' . $sl['slug'] . '/')); ?>">
                                                Xem thêm <img src="<?php echo esc_url(pb_asset('https://cdn.posbank.com/assets/image/ico/arrow-right-ico.png')); ?>" alt="">
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                <div class="swiper-button-next">
                                    <img src="<?php echo esc_url(pb_asset('https://cdn.posbank.com/assets/image/ico/swiper-button-next.png')); ?>" alt="Tiếp">
                                </div>
                                <div class="swiper-button-prev">
                                    <img src="<?php echo esc_url(pb_asset('https://cdn.posbank.com/assets/image/ico/swiper-button-prev.png')); ?>" alt="Trước">
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </section>

        <!-- SECTION 3: COMPANY -->
        <section id="company" class="main-company-wrap hei-100vh section">
            <div class="rela">
                <div class="cont-header txt-wh">
                    <h2>Nhà cung cấp giải pháp POS hàng đầu thế giới</h2>
                    <span>POSBANK cam kết trở thành đơn vị dẫn đầu được tin cậy trên toàn cầu trong lĩnh vực giải pháp POS,<br>mang đến phần cứng và dịch vụ tiên tiến thúc đẩy thành công của khách hàng.</span>
                </div>
                <div class="grid-cont">
                    <div>
                        <ul class="grid-card">
                            <li class="company-ico"><img src="<?php echo esc_url(pb_asset('https://cdn.posbank.com/assets/image/ico/kosdaq-ico.png')); ?>" alt=""></li>
                            <li class="company-num">#1</li>
                            <li class="company-disc">Niêm yết KOSDAQ<br>(Ngành POS)</li>
                        </ul>
                    </div>
                    <div>
                        <ul class="grid-card">
                            <li class="company-ico"><img src="<?php echo esc_url(pb_asset('https://cdn.posbank.com/assets/image/ico/peo-ico.png')); ?>" alt=""></li>
                            <li class="company-num">#120+</li>
                            <li class="company-disc">Nhà phân phối<br>&nbsp;</li>
                        </ul>
                    </div>
                    <div>
                        <ul class="grid-card">
                            <li class="company-ico"><img src="<?php echo esc_url(pb_asset('https://cdn.posbank.com/assets/image/ico/fac-ico.png')); ?>" alt=""></li>
                            <li class="company-num">#283K</li>
                            <li class="company-disc">Sản lượng sản xuất<br>hàng năm</li>
                        </ul>
                    </div>
                    <div>
                        <ul class="grid-card">
                            <li class="company-ico"><img src="<?php echo esc_url(pb_asset('https://cdn.posbank.com/assets/image/ico/ship_ico.png')); ?>" alt=""></li>
                            <li class="company-num">#50M</li>
                            <li class="company-disc">Giải thưởng Tháp Xuất khẩu<br>(KITA, 2022)</li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        <!-- SECTION 4: NEWSROOM -->
        <section id="news" class="sub-page-wrap main-newsroom-wrap hei-100vh section">
            <div class="rela">
                <div class="cont-header">
                    <h2>Tin tức &amp; Hoạt động</h2>
                    <span>Chúng tôi hướng tới trở thành doanh nghiệp đáng tin cậy và được tôn trọng nhất trong ngành Bán lẻ,<br>Nhà hàng và Khách sạn, làm hài lòng khách hàng bằng những sản phẩm và dịch vụ tốt nhất.</span>
                </div>
                <div class="view-more">
                    <a href="<?php echo esc_url(home_url('/tin-tuc/')); ?>">
                        Xem thêm <img src="<?php echo esc_url(pb_asset('https://cdn.posbank.com/assets/image/ico/arrow-right-ico.png')); ?>" alt="">
                    </a>
                </div>
                <div id="page-tab01" class="page-area on pb-home-news-area">
                    <div class="news-list-wrap">
                        <ul>
                            <?php if ($news_query->have_posts()): ?>
                                <?php while ($news_query->have_posts()):
                                    $news_query->the_post();
                                    get_template_part('template-parts/components/post-card', null, [
                                        'url'     => get_permalink(),
                                        'title'   => get_the_title(),
                                        'image'   => get_post_meta(get_the_ID(), '_pb_news_image', true),
                                        'excerpt' => wp_trim_words(get_the_excerpt(), 22),
                                    ]);
                                endwhile;
                                wp_reset_postdata(); ?>
                            <?php endif; ?>
                        </ul>
                    </div>
                </div>
            </div>
        </section>
<?php
get_footer();
