(function () {
  'use strict';

  function initProductMetabox() {
    var root = document.getElementById('pb-product-metabox-root');
    if (!root) {
      return;
    }

    var counters = {
      icon: parseInt(root.dataset.iconCount || '0', 10) + 10,
      kf: parseInt(root.dataset.kfCount || '0', 10) + 10,
      specGroup: parseInt(root.dataset.specCount || '0', 10) + 10,
      dl: parseInt(root.dataset.dlCount || '0', 10) + 10
    };

    // Tab switching
    root.querySelectorAll('.pb-admin-tab').forEach(function (btn) {
      btn.addEventListener('click', function () {
        root.querySelectorAll('.pb-admin-tab').forEach(function (b) {
          b.classList.remove('active');
        });
        root.querySelectorAll('.pb-tab-panel').forEach(function (p) {
          p.classList.remove('active');
        });
        btn.classList.add('active');
        var panel = document.getElementById('pb-tab-' + btn.dataset.tab);
        if (panel) {
          panel.classList.add('active');
        }
      });
    });

    // WordPress media picker
    root.querySelectorAll('.pb-pick-media').forEach(function (btn) {
      btn.addEventListener('click', function (e) {
        e.preventDefault();
        if (typeof wp === 'undefined' || !wp.media) {
          return;
        }
        var target = document.getElementById(btn.dataset.target);
        if (!target) {
          return;
        }
        var frame = wp.media({ title: 'Chọn tệp cho sản phẩm POSBANK', multiple: false });
        frame.on('select', function () {
          var item = frame.state().get('selection').first().toJSON();
          target.value = item.url;
        });
        frame.open();
      });
    });

    // Delegated remove & add-spec-row buttons
    root.addEventListener('click', function (e) {
      var removeBtn = e.target.closest('[data-pb-remove]');
      if (removeBtn) {
        var container = removeBtn.closest('.pb-spec-row, .pb-repeater-item, .pb-spec-group');
        if (container) {
          container.remove();
        }
        return;
      }

      var addRowBtn = e.target.closest('.pb-add-spec-row');
      if (addRowBtn) {
        var groupEl = addRowBtn.closest('.pb-spec-group');
        if (!groupEl) {
          return;
        }
        var g = groupEl.dataset.gidx;
        var r = Date.now();
        var row = document.createElement('div');
        row.className = 'pb-spec-row';
        row.innerHTML =
          '<input type="text" name="pb_specs[' + g + '][rows][' + r + '][key]" placeholder="Thông số">' +
          '<input type="text" name="pb_specs[' + g + '][rows][' + r + '][value]" placeholder="Giá trị">' +
          '<button type="button" class="button" data-pb-remove>✕</button>';
        groupEl.querySelector('.pb-spec-rows').appendChild(row);
      }
    });

    // Add icon item
    var addIconBtn = document.getElementById('pb-add-icon');
    if (addIconBtn) {
      addIconBtn.addEventListener('click', function () {
        var i = counters.icon++;
        var div = document.createElement('div');
        div.className = 'pb-repeater-item';
        div.innerHTML =
          '<button type="button" class="pb-remove-btn" data-pb-remove>✕ Xóa</button>' +
          '<div class="pb-grid-2">' +
            '<div class="pb-field"><label>Đường dẫn Icon</label><input type="text" name="pb_icons[' + i + '][icon]"></div>' +
            '<div class="pb-field"><label>Mô tả ngắn tiếng Việt</label><input type="text" name="pb_icons[' + i + '][label]"></div>' +
          '</div>';
        document.getElementById('pb-icons-list').appendChild(div);
      });
    }

    // Add key feature item
    var addKfBtn = document.getElementById('pb-add-kf');
    if (addKfBtn) {
      addKfBtn.addEventListener('click', function () {
        var i = counters.kf++;
        var div = document.createElement('div');
        div.className = 'pb-repeater-item';
        div.innerHTML =
          '<button type="button" class="pb-remove-btn" data-pb-remove>✕ Xóa</button>' +
          '<div class="pb-grid-2">' +
            '<div class="pb-field"><label>Nhãn phụ</label><input type="text" name="pb_kf[' + i + '][cate]"></div>' +
            '<div class="pb-field"><label>Tiêu đề tính năng</label><input type="text" name="pb_kf[' + i + '][title]"></div>' +
          '</div>' +
          '<div class="pb-field"><label>Mô tả chi tiết</label><textarea name="pb_kf[' + i + '][desc]" rows="2"></textarea></div>' +
          '<div class="pb-field"><label>Hình ảnh minh họa</label><input type="text" name="pb_kf[' + i + '][image]"></div>';
        document.getElementById('pb-kf-list').appendChild(div);
      });
    }

    // Add spec group
    var addSpecGroupBtn = document.getElementById('pb-add-spec-group');
    if (addSpecGroupBtn) {
      addSpecGroupBtn.addEventListener('click', function () {
        var g = counters.specGroup++;
        var div = document.createElement('div');
        div.className = 'pb-spec-group';
        div.dataset.gidx = g;
        div.innerHTML =
          '<button type="button" class="pb-remove-btn" data-pb-remove>✕ Xóa nhóm</button>' +
          '<div class="pb-field pb-field--narrow"><label>Tên nhóm thông số</label><input type="text" name="pb_specs[' + g + '][group]" placeholder="VD: Hệ thống (System)"></div>' +
          '<div class="pb-spec-rows"></div>' +
          '<button type="button" class="button pb-add-spec-row">+ Thêm dòng thông số</button>';
        document.getElementById('pb-specs-list').appendChild(div);
      });
    }

    // Add download item
    var addDlBtn = document.getElementById('pb-add-dl');
    if (addDlBtn) {
      addDlBtn.addEventListener('click', function () {
        var i = counters.dl++;
        var div = document.createElement('div');
        div.className = 'pb-repeater-item';
        div.innerHTML =
          '<button type="button" class="pb-remove-btn" data-pb-remove>✕ Xóa</button>' +
          '<div class="pb-grid-2">' +
            '<div class="pb-field"><label>Tên tài liệu</label><input type="text" name="pb_downloads[' + i + '][title]"></div>' +
            '<div class="pb-field"><label>Ngày cập nhật</label><input type="text" name="pb_downloads[' + i + '][date]"></div>' +
          '</div>' +
          '<div class="pb-field"><label>URL tải về</label><input type="text" name="pb_downloads[' + i + '][url]"></div>';
        document.getElementById('pb-dl-list').appendChild(div);
      });
    }
  }

  document.addEventListener('DOMContentLoaded', initProductMetabox);
})();
