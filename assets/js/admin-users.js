/* assets/js/admin-users.js (Users page only; needs jQuery + DataTables loaded first) */
$(function () {
  // TODO(Backend): Search, sorting and paging all run in the browser on the full table.
  //                If the user table grows large, switch to server-side processing.
  var table = $('#adUsersTable').DataTable({
    dom: 't<"ad-pager"p>',              // table + pagination only (search box is our own pill)
    lengthChange: false,
    info: false,
    autoWidth: false,
    pageLength: 10,
    columnDefs: [{ targets: -1, orderable: false }],   // Action column is not sortable
    language: { emptyTable: 'No users yet', zeroRecords: 'No matching users' },
    drawCallback: function () {         // hide the pager when everything fits on one page
      var api = this.api();
      $(api.table().container()).find('.ad-pager').toggle(api.page.info().pages > 1);
    }
  });

  // Figma search pill drives DataTables
  $('#adUserSearch').on('input', function () { table.search(this.value).draw(); });
  $('.au-search').on('submit', function (e) { e.preventDefault(); });

  // Ask before deleting (delegated, so it still works after changing pages)
  $('#adUsersTable').on('submit', '.ad-delete-form', function (e) {
    var name = $(this).data('name') || 'this user';
    if (!window.confirm('Delete ' + name + '? This cannot be undone.')) { e.preventDefault(); }
  });
});