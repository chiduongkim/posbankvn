(function ($) {
  'use strict';

  $(document).ready(function () {
    // 0. Delegated navigation actions (replaces inline onclick attributes)
    $(document).on('click', '[data-href]', function () {
      var url = $(this).attr('data-href');
      if (url) {
        window.location.href = url;
      }
    });

    $(document).on('click', '[data-open-url]', function () {
      var url = $(this).attr('data-open-url');
      if (url) {
        window.open(url, '_blank', 'noopener');
      }
    });

    // 1. Fast, snappy GNB dropdown (no sluggish jQuery queue lag)
    $('.product_menu').on('mouseenter', function () {
      $(this).find('.product_dept').stop(true, true).fadeIn(140);
    }).on('mouseleave', function () {
      $(this).find('.product_dept').stop(true, true).fadeOut(110);
    });

    // 2. Search Overlay Modal
    var $searchOverlay = $('#pb-search-overlay');
    $('#pb-open-search').on('click', function () {
      $searchOverlay.addClass('open');
      setTimeout(function () {
        $searchOverlay.find('input[name="s"]').trigger('focus');
      }, 60);
    });
    $('#pb-close-search').on('click', function () {
      $searchOverlay.removeClass('open');
    });
    $searchOverlay.on('click', function (e) {
      if (e.target === this) {
        $searchOverlay.removeClass('open');
      }
    });
    $(document).on('keydown', function (e) {
      if (e.key === 'Escape') {
        $searchOverlay.removeClass('open');
      }
    });

    // 3. Zero-jank Passive Scroll Listener (60fps sticky #relabar + #nav-menu scroll spy)
    var relabar = document.getElementById('relabar');
    var hasPosTabs = $('.pos-tabs-menu').length > 0;
    var stickyThreshold = 32;
    var navMenu = document.getElementById('nav-menu');
    var homeSections = ['main', 'products', 'company', 'news']
      .map(function (id) { return document.getElementById(id); })
      .filter(Boolean);
    var footerSec = document.querySelector('footer');
    var posSelectTrigger = document.querySelector('.pos-header .rela .pos-select-menu > a');
    var ticking = false;

    function onScrollFrame() {
      var y = window.pageYOffset || document.documentElement.scrollTop || 0;

      document.body.classList.toggle('on', y > 90);
      if (posSelectTrigger) {
        posSelectTrigger.classList.remove('on');
      }

      if (relabar && !hasPosTabs) {
        relabar.classList.toggle('sticky', y >= stickyThreshold);
      }

      if (navMenu && homeSections.length) {
        var probe = y + window.innerHeight * 0.42;
        var activeId = homeSections[0].id;
        for (var i = 0; i < homeSections.length; i++) {
          if (probe >= homeSections[i].offsetTop) {
            activeId = homeSections[i].id;
          }
        }
        var items = navMenu.querySelectorAll('li[data-menuanchor]');
        for (var j = 0; j < items.length; j++) {
          items[j].classList.toggle('active', items[j].getAttribute('data-menuanchor') === activeId);
        }
        if (footerSec) {
          var ftTop = footerSec.getBoundingClientRect().top;
          navMenu.classList.toggle('is-hidden', ftTop < window.innerHeight - 60);
        }
      }

      ticking = false;
    }

    window.addEventListener('scroll', function () {
      if (!ticking) {
        window.requestAnimationFrame(onScrollFrame);
        ticking = true;
      }
    }, { passive: true });
    onScrollFrame();

    // 3b. Scroll cleanly to top when switching Product tabs (Tính năng / Thông số kỹ thuật / Trung tâm tải về)
    $('.pos-header .pos-tabs-menu a[data-id]').on('click', function () {
      window.scrollTo({ top: 0, behavior: 'smooth' });
    });

    // Smooth click scroll on Vietnamese bottom bar (#nav-menu)
    $('#nav-menu a[href^="#"]').on('click', function (e) {
      var targetId = $(this).attr('href').slice(1);
      var targetEl = document.getElementById(targetId);
      if (targetEl) {
        e.preventDefault();
        var offset = targetId === 'main' ? 0 : Math.max(0, targetEl.offsetTop - 64);
        window.scrollTo({ top: offset, behavior: 'smooth' });
      }
    });

    // 4. Homepage Hero Swiper (#main-slide)
    if (document.querySelector('#main-slide') && typeof Swiper !== 'undefined') {
      var root = document.querySelector('#main-slide');
      var mountMedia = function (slide) {
        if (!slide) return;
        var wrap = slide.querySelector('.media-wrap');
        if (!wrap || wrap.querySelector('video, img')) return;

        var src = wrap.dataset.pc || wrap.dataset.tablet || wrap.dataset.mobile;
        var ua = navigator.userAgent;
        if (/Mobi|Android|iPhone|iPod/i.test(ua)) src = wrap.dataset.mobile || src;
        else if (/Tablet|iPad/i.test(ua)) src = wrap.dataset.tablet || src;
        if (!src) return;

        if (/\.(mp4|webm|ogg|mov)(\?|$)/i.test(src)) {
          var v = document.createElement('video');
          v.className = 'video-active';
          v.preload = 'metadata';
          v.autoplay = true;
          v.muted = true;
          v.defaultMuted = true;
          v.loop = true;
          v.playsInline = true;
          v.setAttribute('autoplay', '');
          v.setAttribute('muted', '');
          v.setAttribute('loop', '');
          v.setAttribute('playsinline', '');
          v.style.setProperty('display', 'block', 'important');

          var s = document.createElement('source');
          s.src = src;
          s.type = 'video/mp4';
          v.appendChild(s);
          wrap.appendChild(v);
          v.play().catch(function () {});
        } else {
          var img = document.createElement('img');
          img.className = 'video-active';
          img.src = src;
          img.style.setProperty('display', 'block', 'important');
          wrap.appendChild(img);
        }
      };

      Array.from(root.querySelectorAll('.swiper-slide')).forEach(mountMedia);

      new Swiper('#main-slide', {
        slidesPerView: 1,
        spaceBetween: 0,
        loop: true,
        speed: 600,
        pagination: { el: '#main-slide .swiper-pagination', clickable: true },
        autoplay: { delay: 5500, disableOnInteraction: false },
        on: {
          init: function () {
            Array.from(root.querySelectorAll('.swiper-slide')).forEach(mountMedia);
          },
          slideChange: function () {
            Array.from(root.querySelectorAll('.swiper-slide')).forEach(mountMedia);
          }
        }
      });
    }

    // 5. Homepage Product Showcase Swiper (#product-slide)
    if (document.querySelector('#product-slide') && typeof Swiper !== 'undefined') {
      new Swiper('#product-slide', {
        slidesPerView: 1,
        spaceBetween: 0,
        speed: 550,
        loop: true,
        navigation: {
          nextEl: '#product-slide .swiper-button-next',
          prevEl: '#product-slide .swiper-button-prev'
        }
      });
    }

    // 6. Copyright & Privacy Policy popups
    $('#pop-copy-trigger').on('click', function () { $('#pop-copyright').fadeIn(180); });
    $('#pop-copyright .popup__dim, #pop-copyright .close-btn').on('click', function () { $('#pop-copyright').fadeOut(180); });
    $('#pop-privacy-trigger').on('click', function () { $('#pop-privacy').fadeIn(180); });
    $('#pop-privacy .popup__dim, #pop-privacy .close-btn').on('click', function () { $('#pop-privacy').fadeOut(180); });

    // 7. Footer Newsletter AJAX submit (#subscribeBtn)
    $('#subscribeBtn').on('click', function () {
      if (typeof POSBANK_VN === 'undefined') return;
      var email = $.trim($('#subscribeEmail').val() || '');
      if (!email) {
        alert('Vui lòng nhập địa chỉ Email.');
        return;
      }
      $.post(POSBANK_VN.ajaxUrl, {
        action: 'pb_submit_inquiry',
        nonce: POSBANK_VN.nonce,
        inquiry_type: 'newsletter',
        email: email
      }, function (res) {
        if (res && typeof res === 'object' && res.data && res.data.message) {
          alert(res.data.message);
          if (res.success) {
            $('#subscribeEmail').val('');
          }
        } else {
          alert('Phiên làm việc đã hết hạn, vui lòng tải lại trang và thử lại.');
        }
      }, 'json').fail(function () {
        alert('Phiên làm việc đã hết hạn hoặc lỗi kết nối. Vui lòng tải lại trang.');
      });
    });

    // 8. Download Center Cascading Dropdown Filter (matching posbank.com — select only, no text input)
    var $dlForm = $('#pb-dl-form');
    if ($dlForm.length) {
      var catProducts = {};
      try {
        catProducts = JSON.parse($dlForm.attr('data-cat-products') || '{}');
      } catch (err) {
        catProducts = {};
      }

      var $dlType = $('#pb-dl-type');
      var $dlCat = $('#pb-dl-cat');
      var $dlProd = $('#pb-dl-product');
      var $dlRows = $('[data-dl-row]');
      var $promptRow = $('#pb-dl-prompt-row');
      var $emptyRow = $('#pb-dl-empty-row');

      function populateProducts(catSlug) {
        $dlProd.empty().append('<option value="">Tên sản phẩm</option>');
        if (catSlug && catProducts[catSlug]) {
          $.each(catProducts[catSlug], function (slug, title) {
            $dlProd.append($('<option>', { value: slug, text: title }));
          });
        }
      }

      function applyDownloadFilter() {
        var typeVal = $dlType.val() || '';
        var catVal = $dlCat.val() || '';
        var prodVal = $dlProd.val() || '';

        if (!typeVal && !catVal && !prodVal) {
          $dlRows.addClass('pb-hidden');
          $emptyRow.addClass('pb-hidden');
          $promptRow.removeClass('pb-hidden');
          return;
        }

        $promptRow.addClass('pb-hidden');
        var visibleCount = 0;

        $dlRows.each(function () {
          var $row = $(this);
          var matchType = !typeVal || $row.attr('data-dl-type') === typeVal;
          var matchCat = !catVal || $row.attr('data-dl-cat') === catVal;
          var matchModel = !prodVal || $row.attr('data-dl-model') === prodVal;

          if (matchType && matchCat && matchModel) {
            visibleCount++;
            $row.removeClass('pb-hidden');
            $row.find('[data-dl-num]').text(visibleCount);
          } else {
            $row.addClass('pb-hidden');
          }
        });

        $emptyRow.toggleClass('pb-hidden', visibleCount > 0);
      }

      $dlCat.on('change', function () {
        populateProducts($(this).val());
        applyDownloadFilter();
      });
      $dlType.on('change', applyDownloadFilter);
      $dlProd.on('change', applyDownloadFilter);
      $dlForm.on('submit', function (e) {
        e.preventDefault();
        applyDownloadFilter();
      });
    }

    // 9. CAPTCHA Refresh & Contact Inquiry AJAX Form
    function applyCaptcha($form, cap) {
      if (!$form || !cap) return;
      if (cap.token) $form.find('input[name="captcha_token"]').val(cap.token);
      if (cap.question) $form.find('[data-captcha-question]').text(cap.question);
      $form.find('input[name="captcha_answer"]').val('');
    }

    $('[data-refresh-captcha]').on('click', function () {
      if (typeof POSBANK_VN === 'undefined') return;
      var $form = $(this).closest('form');
      $.post(POSBANK_VN.ajaxUrl, {
        action: 'pb_refresh_captcha',
        nonce: POSBANK_VN.nonce
      }, function (res) {
        if (res && res.success && res.data) {
          applyCaptcha($form, res.data);
        }
      }, 'json');
    });

    $('form.pb-ajax-inquiry').on('submit', function (e) {
      e.preventDefault();
      if (typeof POSBANK_VN === 'undefined') return;

      var $form = $(this);
      var $alert = $form.find('.pb-form-alert');
      var $btn = $form.find('button[type="submit"]');
      var origTxt = $btn.text();

      var wishes = [];
      $form.find('.wish_input:checked').each(function () {
        wishes.push($(this).val());
      });

      $btn.prop('disabled', true).text('Đang gửi...');
      var fd = new FormData(this);
      if (wishes.length) {
        var existingProd = fd.get('product_model') || '';
        fd.set('product_model', existingProd ? (existingProd + ' (' + wishes.join(', ') + ')') : wishes.join(', '));
      }
      fd.append('action', 'pb_submit_inquiry');
      fd.append('nonce', POSBANK_VN.nonce);

      fetch(POSBANK_VN.ajaxUrl, { method: 'POST', body: fd })
        .then(function (r) {
          return r.text().then(function (txt) {
            var parsed = null;
            try {
              parsed = JSON.parse(txt);
            } catch (err) {
              parsed = null;
            }
            return { ok: r.ok, status: r.status, body: parsed, raw: txt };
          });
        })
        .then(function (resp) {
          $btn.prop('disabled', false).text(origTxt);
          var res = resp.body;
          if (!resp.ok || !res || typeof res !== 'object' || typeof res.success === 'undefined') {
            var expired = resp.status === 403 || String(resp.raw).trim() === '-1';
            $alert
              .attr('class', 'pb-form-alert error')
              .text(expired
                ? 'Phiên làm việc đã hết hạn, vui lòng tải lại trang và gửi lại.'
                : 'Không thể gửi yêu cầu lúc này. Vui lòng thử lại sau.');
            return;
          }
          $alert
            .attr('class', 'pb-form-alert ' + (res.success ? 'success' : 'error'))
            .text((res.data && res.data.message) ? res.data.message : (res.success ? 'Đã tiếp nhận yêu cầu.' : 'Gửi yêu cầu không thành công.'));
          if (res.success) {
            $form[0].reset();
          }
          if (res.data && res.data.captcha) {
            applyCaptcha($form, res.data.captcha);
          }
        })
        .catch(function () {
          $btn.prop('disabled', false).text(origTxt);
          $alert.attr('class', 'pb-form-alert error').text('Lỗi kết nối mạng. Vui lòng thử lại sau.');
        });
    });
  });
})(jQuery);
