<?php
/**
 * 404 Not Found Template (404.php).
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();
?>
<div class="container" id="contents">
    <section class="sub-header">
        <h2 class="sub-tit">404</h2>
        <div class="sub-desc">Trang Quý khách yêu cầu không tồn tại.</div>
    </section>
    <section class="sub-page-wrap">
        <div class="page-btn-wrap">
            <button class="btn-blue" type="button" data-href="<?php echo esc_url(home_url('/')); ?>">Trang chủ</button>
        </div>
    </section>
</div>
<?php
get_footer();
