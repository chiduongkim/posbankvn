(function ($) {
  'use strict';

  function normalizeVN(str) {
    return (str || '')
      .toString()
      .normalize('NFD')
      .replace(/[\u0300-\u036f]/g, '')
      .replace(/đ/g, 'd')
      .replace(/Đ/g, 'D')
      .toLowerCase()
      .trim();
  }

  function makeMathCaptcha() {
    var a = Math.floor(Math.random() * 14) + 2;
    var b = Math.floor(Math.random() * 9) + 1;
    var op = Math.random() < 0.5 ? '+' : '-';
    if (op === '-' && a < b) {
      var tmp = a; a = b; b = tmp;
    }
    return {
      question: a + ' ' + op + ' ' + b + ' = ?',
      answer: String(op === '+' ? (a + b) : (a - b))
    };
  }

  function initStaticCaptcha($form) {
    var cap = makeMathCaptcha();
    $form.data('pbStaticAnswer', cap.answer);
    $form.find('[data-captcha-question]').text(cap.question);
    $form.find('input[name="captcha_answer"]').val('');
  }

  $(document).ready(function () {
    // 1. Admin login notice on static demo
    $(document).on('click', '[data-static-admin="1"]', function (e) {
      e.preventDefault();
      alert('Trang quản trị (WP Admin) chỉ hoạt động trên bản WordPress chạy PHP/MySQL, không khả dụng trên bản xem trước tĩnh GitHub Pages.');
    });

    // 2. Replace AJAX CAPTCHA & inquiry form submit with client-side demo handling
    $('form.pb-ajax-inquiry').each(function () {
      var $form = $(this);
      initStaticCaptcha($form);

      $form.find('[data-refresh-captcha]').off('click').on('click', function (e) {
        e.preventDefault();
        e.stopImmediatePropagation();
        initStaticCaptcha($form);
      });

      $form.off('submit').on('submit', function (e) {
        e.preventDefault();
        e.stopImmediatePropagation();

        var $alert = $form.find('.pb-form-alert');
        var expected = String($form.data('pbStaticAnswer') || '');
        var entered = $.trim($form.find('input[name="captcha_answer"]').val() || '');

        if (!entered || entered !== expected) {
          $alert
            .attr('class', 'pb-form-alert error')
            .text('Mã xác nhận (CAPTCHA) chưa đúng. Vui lòng nhập lại.');
          initStaticCaptcha($form);
          return;
        }

        $alert
          .attr('class', 'pb-form-alert success')
          .text('Bản demo tĩnh (GitHub Pages): Biểu mẫu hợp lệ! Trên website chính thức, yêu cầu sẽ được lưu vào hệ thống CRM và gửi email trực tiếp tới Multimex Việt Nam.');
        $form[0].reset();
        initStaticCaptcha($form);
      });
    });

    // 3. Newsletter demo submit
    $('#subscribeBtn').off('click').on('click', function (e) {
      e.preventDefault();
      e.stopImmediatePropagation();
      var email = $.trim($('#subscribeEmail').val() || '');
      if (!email || email.indexOf('@') === -1) {
        alert('Vui lòng nhập địa chỉ Email hợp lệ.');
        return;
      }
      alert('Bản demo tĩnh (GitHub Pages): Đã ghi nhận email ' + email + '. Trên website chính thức, thông tin sẽ được lưu vào danh sách bản tin Multimex Việt Nam.');
      $('#subscribeEmail').val('');
    });

    // 4. Certificates ?no=2 support on static page
    var params = new URLSearchParams(window.location.search);
    if (params.get('no') === '2' && $('#page-tab02').length) {
      $('.page-tabs a').removeClass('on');
      $('.page-tabs a[data-id="page-tab02"]').addClass('on');
      $('.page-area').removeClass('on');
      $('#page-tab02').addClass('on');
    }

    // 5. Static client-side Search page renderer
    var $searchRoot = $('#pb-static-search-results');
    if ($searchRoot.length) {
      var q = $.trim(params.get('s') || '');
      document.title = (q ? ('Tìm kiếm: “' + q + '” – ') : 'Tìm kiếm – ') + 'POSBANK Việt Nam';
      $('#pb-static-search-title').text(q ? ('Tìm kiếm: “' + q + '”') : 'Tìm kiếm sản phẩm POSBANK');
      $('input[name="s"]').val(q);

      var indexUrl = $searchRoot.attr('data-index-url') || '../search-index.json';
      var basePrefix = $searchRoot.attr('data-base-prefix') || '../';

      fetch(indexUrl)
        .then(function (r) { return r.json(); })
        .then(function (items) {
          var qNorm = normalizeVN(q);
          var terms = qNorm ? qNorm.split(/\s+/).filter(Boolean) : [];
          var matched = items.filter(function (it) {
            if (!terms.length) return it.type === 'product';
            var hay = normalizeVN(it.title + ' ' + it.desc + ' ' + it.url + ' ' + it.type);
            return terms.every(function (t) { return hay.indexOf(t) !== -1; });
          });

          $('#pb-static-search-count').text('Tìm thấy ' + matched.length + ' kết quả phù hợp.');

          if (!matched.length) {
            $searchRoot.html('<p class="pb-dl-empty">Không tìm thấy kết quả phù hợp với từ khóa “' + $('<div/>').text(q).html() + '”. Vui lòng thử lại với tên dòng sản phẩm như APEXA, FORGED, MAZIC, KDS, BIGPOS…</p>');
            return;
          }

          var $ul = $('<ul/>');
          matched.forEach(function (it) {
            var href = basePrefix + it.url;
            var imgSrc = it.image ? (basePrefix + it.image) : '';
            var $li = $('<li/>');
            var $pic = $('<div class="pic"/>').append(
              $('<a/>').attr('href', href).append(
                imgSrc ? $('<img/>').attr({ src: imgSrc, alt: it.title, loading: 'lazy' }) : ''
              )
            );
            var $cont = $('<div class="cont"/>').append(
              $('<div class="tit"/>').append($('<a/>').attr('href', href).text(it.title)),
              $('<div class="desc"/>').text(it.desc || ''),
              $('<div class="etc"/>').append(
                $('<button type="button"/>').attr('data-href', href).text('Xem thêm')
              )
            );
            $li.append($pic, $cont);
            $ul.append($li);
          });
          $searchRoot.empty().append($ul);
        })
        .catch(function () {
          $('#pb-static-search-count').text('Không thể tải dữ liệu tìm kiếm.');
        });
    }
  });
})(jQuery);
