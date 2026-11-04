/* Monte Napoleone — Customizer repeater control */
(function ($, api) {
  'use strict';

  api.controlConstructor.mn_repeater = api.Control.extend({
    ready: function () {
      var control = this;
      var fields = control.params.fields || {};
      var $c = control.container;
      var $rows = $c.find('.mn-rep-rows');
      var data;

      try { data = JSON.parse(control.setting.get() || '[]'); } catch (e) { data = []; }
      if (!Array.isArray(data)) { data = []; }

      function save() {
        control.setting.set(JSON.stringify(data));
      }

      function firstText(row) {
        for (var k in fields) {
          if (fields[k].type === 'text' && row[k]) { return row[k]; }
        }
        return '(item)';
      }

      function blankRow() {
        var r = {};
        Object.keys(fields).forEach(function (k) {
          var f = fields[k];
          if (f.type === 'checkbox') { r[k] = false; }
          else if (f.type === 'select') { r[k] = Object.keys(f.choices)[0]; }
          else { r[k] = ''; }
        });
        return r;
      }

      function fieldEl(row, i, k) {
        var f = fields[k];
        var $w = $('<div class="mn-rep-field"></div>');
        var val = row[k] == null ? '' : row[k];
        var $in;

        if (f.type === 'checkbox') {
          $in = $('<label><input type="checkbox"> ' + $('<span>').text(f.label).html() + '</label>');
          $in.find('input').prop('checked', !!val).on('change', function () {
            data[i][k] = this.checked; save();
          });
          return $w.append($in);
        }

        $w.append($('<label class="mn-rep-label"></label>').text(f.label));

        if (f.type === 'textarea') {
          $in = $('<textarea rows="3"></textarea>').val(val);
        } else if (f.type === 'select') {
          $in = $('<select></select>');
          Object.keys(f.choices).forEach(function (ck) {
            $in.append($('<option></option>').attr('value', ck).text(f.choices[ck]));
          });
          $in.val(val);
        } else if (f.type === 'image') {
          var $prev = $('<div class="mn-rep-img"></div>');
          var draw = function () {
            $prev.empty();
            if (data[i][k]) { $prev.append($('<img alt="">').attr('src', data[i][k])); }
          };
          draw();
          var $pick = $('<button type="button" class="button">Choose image</button>');
          var $rm = $('<button type="button" class="button-link mn-rep-imgrm">Remove</button>');
          $pick.on('click', function () {
            var frame = wp.media({ title: f.label, multiple: false, library: { type: 'image' } });
            frame.on('select', function () {
              var a = frame.state().get('selection').first().toJSON();
              data[i][k] = a.url; save(); draw();
            });
            frame.open();
          });
          $rm.on('click', function () { data[i][k] = ''; save(); draw(); });
          return $w.append($prev, $('<div class="mn-rep-imgbtns"></div>').append($pick, ' ', $rm));
        } else {
          $in = $('<input type="text">').val(val);
        }

        $in.on('input change', function () {
          data[i][k] = $(this).val();
          if (f.type === 'text') {
            $rows.children().eq(i).find('.mn-rep-title').text(firstText(data[i]));
          }
          save();
        });
        return $w.append($in);
      }

      function render(openIndex) {
        $rows.empty();
        data.forEach(function (row, i) {
          var $r = $('<div class="mn-rep-row"></div>');
          var $h = $('<div class="mn-rep-head"><span class="dashicons dashicons-menu mn-rep-drag"></span><span class="mn-rep-title"></span></div>');
          $h.find('.mn-rep-title').text(firstText(row));
          var $tools = $('<span class="mn-rep-tools"></span>');
          var $dup = $('<button type="button" class="button-link" title="Duplicate"><span class="dashicons dashicons-admin-page"></span></button>');
          var $del = $('<button type="button" class="button-link mn-rep-del" title="Remove"><span class="dashicons dashicons-trash"></span></button>');
          $tools.append($dup, $del);
          $h.append($tools);
          var $b = $('<div class="mn-rep-body"></div>');
          Object.keys(fields).forEach(function (k) { $b.append(fieldEl(row, i, k)); });
          if (openIndex !== i) { $b.hide(); }

          $h.on('click', function (e) {
            if ($(e.target).closest('.mn-rep-tools').length) { return; }
            $b.slideToggle(150);
          });
          $del.on('click', function () {
            if (!window.confirm('Remove this item?')) { return; }
            data.splice(i, 1); save(); render();
          });
          $dup.on('click', function () {
            data.splice(i + 1, 0, JSON.parse(JSON.stringify(data[i]))); save(); render(i + 1);
          });
          $r.append($h, $b);
          $rows.append($r);
        });
      }

      $rows.sortable({
        handle: '.mn-rep-head',
        axis: 'y',
        start: function (e, ui) { ui.item.data('from', ui.item.index()); },
        update: function (e, ui) {
          var from = ui.item.data('from');
          var to = ui.item.index();
          var moved = data.splice(from, 1)[0];
          data.splice(to, 0, moved);
          save(); render();
        }
      });

      $c.find('.mn-rep-add').on('click', function () {
        data.push(blankRow()); save(); render(data.length - 1);
      });

      render();
    }
  });
})(jQuery, wp.customize);
