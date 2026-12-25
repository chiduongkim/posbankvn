<?php
/**
 * Business: Hardware Manufacturing & R&D Page Template Part (/nang-luc-san-xuat/).
 * Complete 1:1 structure of posbank.com/company/business.php (2 tabs, 33 local images), fully Vietnamese localized.
 */

if (!defined('ABSPATH')) {
    exit;
}

$active_tab = (isset($_GET['no']) && (string) $_GET['no'] === '2') ? 2 : 1;
?>
<section class="sub-page-wrap">
    <ul class="page-tabs pb-tabs-compact">
        <li>
            <a class="<?php echo $active_tab === 1 ? 'on' : ''; ?>" data-id="page-tab01" href="javascript:void(0)">
                Sản xuất phần cứng
            </a>
        </li>
        <li>
            <a class="<?php echo $active_tab === 2 ? 'on' : ''; ?>" data-id="page-tab02" href="javascript:void(0)">
                Nghiên cứu &amp; Phát triển (R&amp;D)
            </a>
        </li>
    </ul>

    <!-- TAB 1: SẢN XUẤT PHẦN CỨNG -->
    <div class="page-area <?php echo $active_tab === 1 ? 'on' : ''; ?>" id="page-tab01">
        <div class="biz-pic">
            <img src="<?php echo esc_url(pb_asset('https://cdn.posbank.com/assets/image/etc/etc-biz-header01.jpg')); ?>" alt="Sản xuất bởi POSBANK">
        </div>

        <div class="biz-made">
            <h3 class="tit">SẢN XUẤT BỞI<br>POSBANK</h3>
            <ul>
                <li>
                    <div class="ico"><img src="<?php echo esc_url(pb_asset('https://cdn.posbank.com/assets/image/ico/ico-biz-made-list01.png')); ?>" alt=""></div>
                    <div class="cont">
                        <div class="stit">Nhà sản xuất hàng đầu thế giới</div>
                        <div class="desc">POSBANK là nhà sản xuất phần cứng POS/Kiosk hàng đầu thế giới. Với kỹ thuật tiên tiến và nhiều năm kinh nghiệm, chúng tôi sản xuất và cung cấp đa dạng thiết bị đầu cuối POS, Kiosk, Màn hình cảm ứng, Máy in POS và Thiết bị ngoại vi cho ngành bán lẻ, nhà hàng và khách sạn.</div>
                    </div>
                </li>
                <li>
                    <div class="ico"><img src="<?php echo esc_url(pb_asset('https://cdn.posbank.com/assets/image/ico/ico-biz-made-list02.png')); ?>" alt=""></div>
                    <div class="cont">
                        <div class="stit">Giải pháp POS toàn diện</div>
                        <div class="desc">POSBANK thiết kế, sản xuất và cung cấp dịch vụ cho toàn bộ sản phẩm của mình trong nội bộ. Chúng tôi tích hợp và quản lý thiết kế hệ thống POS, phân tích, sản xuất và kiểm soát chất lượng dựa trên đội ngũ nhân sự xuất sắc, không ngừng phát triển và đáp ứng yêu cầu khách hàng bằng công nghệ tiên tiến nhất.</div>
                    </div>
                </li>
                <li>
                    <div class="ico"><img src="<?php echo esc_url(pb_asset('https://cdn.posbank.com/assets/image/ico/ico-biz-made-list03.png')); ?>" alt=""></div>
                    <div class="cont">
                        <div class="stit">Sản phẩm đáng tin cậy nhất</div>
                        <div class="desc">POSBANK cung cấp dịch vụ OEM/ODM với khả năng tùy biến linh hoạt theo yêu cầu kinh doanh của từng khách hàng, mang lại chuyên môn sâu về thiết kế, sản xuất và kiểm soát chất lượng để tạo ra những sản phẩm bền bỉ, tin cậy nhất.</div>
                    </div>
                </li>
                <li>
                    <div class="ico"><img src="<?php echo esc_url(pb_asset('https://cdn.posbank.com/assets/image/ico/ico-biz-made-list04.png')); ?>" alt=""></div>
                    <div class="cont">
                        <div class="stit">Quy trình sản xuất và kiểm soát chất lượng nghiêm ngặt</div>
                        <div class="desc">Đạt chứng nhận ISO 9001 và ISO 14001, chúng tôi áp dụng quy trình sản xuất và kiểm soát chất lượng chặt chẽ để đảm bảo sản phẩm đến tay khách hàng an toàn và cạnh tranh nhất.</div>
                    </div>
                </li>
            </ul>
        </div>

        <div class="biz-stream">
            <h3 class="tit">QUY TRÌNH TINH GỌN, TỐI ĐA CÔNG SUẤT</h3>
            <div class="desc">Quy trình sản xuất tối ưu cho phép POSBANK đạt công suất 200.000 thiết bị mỗi năm.</div>
            <ul>
                <li>
                    <div class="item">
                        <img src="<?php echo esc_url(pb_asset('https://cdn.posbank.com/assets/image/etc/etc-biz-stream-list01.png')); ?>" alt="Công suất sản xuất hàng năm">
                        <div class="srela">
                            <div class="ico"><img src="<?php echo esc_url(pb_asset('https://cdn.posbank.com/assets/image/ico/ico-biz-stream-list01.png')); ?>" alt=""></div>
                            <div class="cont">
                                <div class="cnt">200.000 máy</div>
                                <div class="sdesc">Công suất sản xuất hàng năm</div>
                            </div>
                        </div>
                    </div>
                    <div class="item"><img src="<?php echo esc_url(pb_asset('https://cdn.posbank.com/assets/image/etc/etc-biz-stream-list02.png')); ?>" alt="Dây chuyền sản xuất POSBANK"></div>
                    <div class="item"><img src="<?php echo esc_url(pb_asset('https://cdn.posbank.com/assets/image/etc/etc-biz-stream-list03.png')); ?>" alt="Lắp ráp thiết bị POSBANK"></div>
                </li>
                <li>
                    <div class="item"><img src="<?php echo esc_url(pb_asset('https://cdn.posbank.com/assets/image/etc/etc-biz-stream-list04.png')); ?>" alt="Kiểm tra linh kiện POSBANK"></div>
                    <div class="item"><img src="<?php echo esc_url(pb_asset('https://cdn.posbank.com/assets/image/etc/etc-biz-stream-list05.png')); ?>" alt="Kiểm định chất lượng POSBANK"></div>
                    <div class="item">
                        <img src="<?php echo esc_url(pb_asset('https://cdn.posbank.com/assets/image/etc/etc-biz-stream-list06.png')); ?>" alt="Công suất sản xuất mỗi ngày">
                        <div class="srela">
                            <div class="ico"><img src="<?php echo esc_url(pb_asset('https://cdn.posbank.com/assets/image/ico/ico-biz-stream-list02.png')); ?>" alt=""></div>
                            <div class="cont">
                                <div class="cnt">1.000 máy</div>
                                <div class="sdesc">Công suất sản xuất mỗi ngày</div>
                            </div>
                        </div>
                    </div>
                </li>
                <li>
                    <div class="item">
                        <img src="<?php echo esc_url(pb_asset('https://cdn.posbank.com/assets/image/etc/etc-biz-stream-list07.png')); ?>" alt="Hệ thống quản lý chất lượng thông minh QMS">
                        <div class="srela">
                            <div class="ico"><img src="<?php echo esc_url(pb_asset('https://cdn.posbank.com/assets/image/ico/ico-biz-stream-list03.png')); ?>" alt=""></div>
                            <div class="cont">
                                <div class="cnt">QMS thông minh</div>
                                <div class="sdesc">Hệ thống quản lý dây chuyền lắp ráp hiệu quả</div>
                            </div>
                        </div>
                    </div>
                    <div class="item"><img src="<?php echo esc_url(pb_asset('https://cdn.posbank.com/assets/image/etc/etc-biz-stream-list08.png')); ?>" alt="Đóng gói thành phẩm POSBANK"></div>
                    <div class="item"><img src="<?php echo esc_url(pb_asset('https://cdn.posbank.com/assets/image/etc/etc-biz-stream-list09.png')); ?>" alt="Kho vận POSBANK"></div>
                </li>
            </ul>
            <div class="help-msg">Mọi linh kiện đều được gia công và lắp ráp bởi đội ngũ kỹ thuật viên lành nghề, giàu kinh nghiệm để tạo nên thành phẩm hoàn thiện.</div>
        </div>

        <div class="biz-smart">
            <h3>HỆ THỐNG QMS THÔNG MINH</h3>
            <div class="cont">
                <div class="desc">Hệ thống Quản lý Chất lượng Thông minh (QMS) trên nền tảng web của POSBANK giúp các phòng ban theo dõi, quản lý và triển khai điều chỉnh nhanh chóng, hiệu quả, từ đó nâng cao chất lượng tổng thể sản phẩm, chuẩn hóa quy trình nội bộ, tăng cường phối hợp liên phòng ban và sự hài lòng của khách hàng.</div>
                <ul>
                    <li>
                        <div class="pic"><img src="<?php echo esc_url(pb_asset('https://cdn.posbank.com/assets/image/etc/etc-biz-smart-list01.png')); ?>" alt="Trạng thái quy trình sản xuất"></div>
                        <div class="sdesc">Trạng thái quy trình sản xuất</div>
                    </li>
                    <li>
                        <div class="pic"><img src="<?php echo esc_url(pb_asset('https://cdn.posbank.com/assets/image/etc/etc-biz-smart-list02.png')); ?>" alt="Trạng thái theo lô sản xuất"></div>
                        <div class="sdesc">Trạng thái theo từng lô hàng</div>
                    </li>
                    <li>
                        <div class="pic"><img src="<?php echo esc_url(pb_asset('https://cdn.posbank.com/assets/image/etc/etc-biz-smart-list03.png')); ?>" alt="Trạng thái chạy rà tải"></div>
                        <div class="sdesc">Trạng thái kiểm tra chạy rà tải</div>
                    </li>
                    <li>
                        <div class="pic"><img src="<?php echo esc_url(pb_asset('https://cdn.posbank.com/assets/image/etc/etc-biz-smart-list04.png')); ?>" alt="Trạng thái danh sách xuất xưởng"></div>
                        <div class="sdesc">Trạng thái danh sách xuất xưởng</div>
                    </li>
                </ul>
            </div>
        </div>

        <div class="biz-market">
            <h3>Chất lượng được thị trường kiểm chứng</h3>
            <div class="biz-market-list">
                <ul>
                    <li>
                        <div class="pic"><img src="<?php echo esc_url(pb_asset('https://cdn.posbank.com/assets/image/etc/etc-biz-market-list01.png')); ?>" alt="Tiêu chuẩn nghiêm ngặt"></div>
                        <div class="cont">
                            <div class="etc">CHẤT LƯỢNG</div>
                            <div class="tit">Tiêu chuẩn nghiêm ngặt</div>
                            <div class="desc">Chất lượng sản phẩm POSBANK được thị trường kiểm chứng<br>đến từ nỗ lực đáp ứng các tiêu chuẩn khắt khe nhất<br>tại trung tâm R&amp;D và nhà máy sản xuất nội bộ.</div>
                        </div>
                    </li>
                    <li>
                        <div class="pic"><img src="<?php echo esc_url(pb_asset('https://cdn.posbank.com/assets/image/etc/etc-biz-market-list02.png')); ?>" alt="Kiểm định độ tin cậy cao"></div>
                        <div class="cont">
                            <div class="etc">ĐỘ TIN CẬY</div>
                            <div class="tit">Kiểm định độ tin cậy cao</div>
                            <div class="desc">Các sản phẩm POSBANK đều trải qua quy trình kiểm thử độ bền nghiêm ngặt bằng hệ thống thiết bị đo kiểm chuyên dụng.</div>
                        </div>
                    </li>
                    <li>
                        <div class="pic"><img src="<?php echo esc_url(pb_asset('https://cdn.posbank.com/assets/image/etc/etc-biz-market-list03.png')); ?>" alt="Sự hài lòng của khách hàng"></div>
                        <div class="cont">
                            <div class="etc">MỤC TIÊU</div>
                            <div class="tit">Sự hài lòng của khách hàng</div>
                            <div class="desc">POSBANK hướng tới chất lượng cao nhất, sự hài lòng trọn vẹn của khách hàng<br>và tuân thủ nghiêm ngặt tiến độ bàn giao.</div>
                        </div>
                    </li>
                </ul>
            </div>
        </div>

        <div class="biz-passion">
            <h3>ĐAM MÊ,<br>CẢI TIẾN,<br>HOÀN THIỆN</h3>
            <div class="desc">Nhờ liên tục cải tiến quy trình sản xuất và R&amp;D, POSBANK sản xuất và cung ứng hơn 150.000 thiết bị mỗi năm với tỷ lệ lỗi dưới 0,5%. Chúng tôi không ngừng hoàn thiện và nâng cao chất lượng trong mọi khâu vận hành.</div>
        </div>
    </div>

    <!-- TAB 2: NGHIÊN CỨU & PHÁT TRIỂN (R&D) -->
    <div class="page-area <?php echo $active_tab === 2 ? 'on' : ''; ?>" id="page-tab02">
        <div class="biz-pic">
            <img src="<?php echo esc_url(pb_asset('https://cdn.posbank.com/assets/image/etc/etc-biz-header02.jpg')); ?>" alt="Nghiên cứu và Phát triển POSBANK">
        </div>

        <div class="biz-desc">Với kinh nghiệm dày dặn trong ngành bán lẻ, nhà hàng và khách sạn, POSBANK cung cấp hệ sinh thái thiết bị POS/Kiosk tích hợp hoàn chỉnh đáp ứng nhu cầu chuyên biệt của nhiều phân khúc thị trường. Chúng tôi không ngừng nghiên cứu phát triển và sản xuất phần cứng POS/Kiosk chất lượng cao nhất với công nghệ tiên phong cho thị trường toàn cầu.</div>

        <div class="biz-rsch-wrap">
            <ul>
                <li>
                    <div class="ico"><img src="<?php echo esc_url(pb_asset('https://cdn.posbank.com/assets/image/ico/ico-biz-rsch-list01.png')); ?>" alt=""></div>
                    <div class="cont">
                        <div class="tit">KỸ THUẬT LẤY KHÁCH HÀNG<br>LÀM TRUNG TÂM</div>
                        <div class="desc">Ngay từ giai đoạn thiết kế, chúng tôi hướng tới mang lại những thiết bị POS/Kiosk đổi mới và hiệu quả nhất dựa trên tư duy kỹ thuật lấy khách hàng làm trung tâm, đem đến giải pháp POS tin cậy đáp ứng nhu cầu luôn thay đổi của doanh nghiệp.</div>
                        <div class="pic"><img src="<?php echo esc_url(pb_asset('https://cdn.posbank.com/assets/image/etc/company-w-01.jpg')); ?>" alt="Kỹ thuật lấy khách hàng làm trung tâm"></div>
                    </div>
                </li>
                <li>
                    <div class="ico"><img src="<?php echo esc_url(pb_asset('https://cdn.posbank.com/assets/image/ico/ico-biz-rsch-list02.png')); ?>" alt=""></div>
                    <div class="cont">
                        <div class="tit">THIẾT KẾ SẢN PHẨM<br>NỘI BỘ</div>
                        <div class="desc">Từ thiết kế ngoại hình sản phẩm cho tới bo mạch in (PCB), mọi chi tiết đều được thiết kế bằng CAD cùng bộ công cụ chuyên dụng, đồng thời tiến hành đo đạc và phân tích thông qua mô phỏng 3D.</div>
                        <div class="pic"><img src="<?php echo esc_url(pb_asset('https://cdn.posbank.com/assets/image/etc/company-w-03.jpg')); ?>" alt="Thiết kế sản phẩm nội bộ"></div>
                    </div>
                </li>
                <li>
                    <div class="ico"><img src="<?php echo esc_url(pb_asset('https://cdn.posbank.com/assets/image/ico/ico-biz-rsch-list03.png')); ?>" alt=""></div>
                    <div class="cont">
                        <div class="tit">MÔ HÌNH HÓA 3D VÀ<br>ĐÁNH GIÁ MẪU THỬ</div>
                        <div class="desc">Sản phẩm POSBANK chỉ được đưa vào sản xuất hàng loạt sau khi chế tạo mẫu thử thực tế và đánh giá toàn diện về thẩm mỹ lẫn tính năng. Quá trình tạo mẫu dựa trên dữ liệu CAM đảm bảo độ chính xác cao cho cả ngoại thất, bo mạch PCB và từng linh kiện.</div>
                        <div class="pic"><img src="<?php echo esc_url(pb_asset('https://cdn.posbank.com/assets/image/etc/company-w-02.jpg')); ?>" alt="Mô hình hóa 3D và đánh giá mẫu thử"></div>
                    </div>
                </li>
                <li>
                    <div class="ico"><img src="<?php echo esc_url(pb_asset('https://cdn.posbank.com/assets/image/ico/ico-biz-rsch-list04.png')); ?>" alt=""></div>
                    <div class="cont">
                        <div class="tit">ĐO LƯỜNG VÀ<br>PHÂN TÍCH KIỂM ĐỊNH</div>
                        <div class="desc">Mọi sản phẩm POSBANK đều phải vượt qua các bài kiểm thử độ tin cậy tiêu chuẩn cao bằng hệ thống thiết bị đo kiểm chuyên sâu. Các bài kiểm tra điện từ được thực hiện để ngăn nhiễu sóng giữa các thiết bị điện tử bằng cách đo cường độ bức xạ điện từ:</div>
                        <ul>
                            <li>Tương thích điện từ (EMC)</li>
                            <li>Nhiễu điện từ (EMI)</li>
                            <li>Khả năng chống nhiễu điện từ (EMS)</li>
                        </ul>
                        <div class="pic"><img src="<?php echo esc_url(pb_asset('https://cdn.posbank.com/assets/image/etc/company-w-04.jpg')); ?>" alt="Đo lường và phân tích kiểm định"></div>
                    </div>
                </li>
            </ul>
        </div>
    </div>
</section>
