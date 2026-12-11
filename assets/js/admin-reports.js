/* assets/js/admin-reports.js (Reports pages only; plain JS) */
(function () {
  'use strict';

  /* ---------- Reports list: the Select Date button opens the month list ---------- */
  var monthBtn = document.getElementById('arMonthBtn');
  var monthMenu = document.getElementById('arMonthMenu');
  function setMenu(open) {
    monthMenu.hidden = !open;
    monthBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
  }
  if (monthBtn && monthMenu) {
    monthBtn.addEventListener('click', function (e) {
      e.stopPropagation();
      setMenu(monthMenu.hidden);
      if (!monthMenu.hidden) { var cur = monthMenu.querySelector('a'); if (cur) cur.focus(); }
    });
    document.addEventListener('click', function (e) { if (!monthMenu.contains(e.target)) setMenu(false); });
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && !monthMenu.hidden) { setMenu(false); monthBtn.focus(); }
    });
  }

  /* ---------- Reports list: Print = print that day's details without leaving the page ---------- */
  var frame = null;
  function removeFrame() { if (frame) { frame.remove(); frame = null; } }
  document.addEventListener('click', function (e) {
    var btn = e.target.closest('[data-ar-print]');
    if (!btn || btn.disabled) return;
    removeFrame();
    btn.disabled = true;
    frame = document.createElement('iframe');
    frame.setAttribute('aria-hidden', 'true');
    frame.tabIndex = -1;
    frame.style.cssText = 'position:fixed;right:0;bottom:0;width:0;height:0;border:0;';
    frame.onload = function () {
      var w = frame.contentWindow;
      btn.disabled = false;
      w.addEventListener('afterprint', removeFrame);
      w.focus();
      w.print();
    };
    frame.src = btn.getAttribute('data-ar-print');
    document.body.appendChild(frame);
  });

  /* ---------- Details page: search filter ---------- */
  var table = document.getElementById('arDetailTable');
  if (table) {
    var rows = Array.prototype.slice.call(table.querySelectorAll('tbody tr:not(.ar-empty-row)'));
    var emptyRow = document.getElementById('arEmptyRow');
    var emptyText = document.getElementById('arEmptyText');
    var input = document.getElementById('arSearch');
    var defaultEmpty = emptyText.textContent;

    var filter = function () {
      var q = input.value.trim().toLowerCase();
      var shown = 0;
      rows.forEach(function (tr) {
        var match = !q || tr.textContent.toLowerCase().indexOf(q) !== -1;
        tr.hidden = !match;
        if (match) shown++;
      });
      if (shown === 0 && rows.length) {
        emptyText.textContent = 'No products match \u201c' + input.value.trim() + '\u201d.';
        emptyRow.hidden = false;
      } else if (shown === 0) {
        emptyText.textContent = defaultEmpty;
        emptyRow.hidden = false;
      } else {
        emptyRow.hidden = true;
      }
    };
    input.addEventListener('input', filter);
    document.getElementById('arSearchForm').addEventListener('submit', function (e) { e.preventDefault(); filter(); });

  }
})();