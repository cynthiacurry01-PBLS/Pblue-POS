/* assets/js/admin-products.js
   Products page: live search filter, delete confirmation. */
(function () {
  'use strict';

  var table = document.getElementById('apProductsTable');
  if (!table) return;

  var rows = Array.prototype.slice.call(table.querySelectorAll('tbody tr:not(.ap-empty-row)'));
  var emptyRow = document.getElementById('apEmptyRow');
  var emptyText = document.getElementById('apEmptyText');
  var input = document.getElementById('apSearch');
  var form = document.getElementById('apSearchForm');
  var defaultEmpty = emptyText.textContent;

  /* ---------- Search (matches name, category, price) ---------- */
  function filter() {
    var q = input.value.trim().toLowerCase();
    var shown = 0;
    rows.forEach(function (tr) {
      var match = !q || tr.textContent.toLowerCase().indexOf(q) !== -1;
      tr.hidden = !match;
      if (match) shown++;
    });
    if (shown === 0) {
      emptyText.textContent = rows.length && q
        ? 'No products match \u201c' + input.value.trim() + '\u201d.'
        : defaultEmpty;
      emptyRow.hidden = false;
    } else {
      emptyRow.hidden = true;
    }
  }
  input.addEventListener('input', filter);
  form.addEventListener('submit', function (e) { e.preventDefault(); filter(); });
  filter();

  /* ---------- Delete confirmation ---------- */
  var pendingForm = null;
  var nameEl = document.getElementById('apDeleteName');
  var confirmBtn = document.getElementById('apDeleteConfirm');
  var hasModal = window.jQuery && window.jQuery.fn.modal;

  table.addEventListener('submit', function (e) {
    var f = e.target;
    if (!f.classList.contains('ap-delete-form')) return;
    e.preventDefault();
    pendingForm = f;
    if (hasModal) {
      nameEl.textContent = f.getAttribute('data-name') || 'this product';
      window.jQuery('#deleteProductModal').modal('show');
    } else if (window.confirm('Delete ' + (f.getAttribute('data-name') || 'this product') + '? This can\u2019t be undone.')) {
      f.submit();
    }
  });

  confirmBtn.addEventListener('click', function () {
    if (!pendingForm) return;
    confirmBtn.disabled = true;
    pendingForm.submit();
  });

})();