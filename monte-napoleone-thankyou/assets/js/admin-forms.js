/* Monte Napoleone — form builder (admin) */
(function ($) {
  'use strict';
  var $rows = $('#mn-field-rows');
  if (!$rows.length) { return; }

  var counter = Date.now();

  $rows.sortable({ handle: '.mn-col-drag', axis: 'y', helper: function (e, tr) {
    var $orig = tr.children(), $h = tr.clone();
    $h.children().each(function (i) { $(this).width($orig.eq(i).width()); });
    return $h;
  } });

  $('#mn-add-field').on('click', function () {
    var html = $('#mn-field-tpl').html().replace(/__i__/g, 'n' + (counter++));
    var $r = $(html);
    $rows.append($r);
    toggleOptions($r);
    $r.find('.mn-f-label').trigger('focus');
  });

  $rows.on('click', '.mn-del-field', function () {
    if ($rows.children().length <= 1) { window.alert('A form needs at least one field.'); return; }
    if (window.confirm('Remove this field?')) { $(this).closest('tr').remove(); }
  });

  // Suggest a key from the label for new fields.
  $rows.on('input', '.mn-f-label', function () {
    var $key = $(this).closest('tr').find('.mn-f-key');
    if ($key.data('touched') || ($key.val() && !$key.data('auto'))) { return; }
    var slug = $(this).val().toLowerCase().replace(/[^a-z0-9]+/g, '_').replace(/^_|_$/g, '');
    $key.val(slug).data('auto', true);
  });
  $rows.on('input', '.mn-f-key', function () { $(this).data('touched', true); });

  function toggleOptions($tr) {
    var t = $tr.find('.mn-f-type').val();
    $tr.find('.mn-f-options').prop('disabled', ['select', 'radio', 'checkbox'].indexOf(t) === -1);
  }
  $rows.on('change', '.mn-f-type', function () { toggleOptions($(this).closest('tr')); });
  $rows.children().each(function () { toggleOptions($(this)); });

  // Disabled textareas are not submitted; re-enable before submit so values are kept.
  $rows.closest('form').on('submit', function () { $rows.find('.mn-f-options').prop('disabled', false); });
})(jQuery);
