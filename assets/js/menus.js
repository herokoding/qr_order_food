$(function () {
    var ajaxMenus = $('#dataTable-menus').data('url');

    $('#dataTable-menus').DataTable({
        "lengthMenu": [
            [10, 20, 50, -1],
            [10, 20, 50, "All"]
        ],
        autoWidth: false,
        ajax: {
            url: ajaxMenus,
            type: 'GET',
            datasrc: 'data',
        },
        columns: [
            {
                data: null,
                render: function (data, type, row, meta) {
                    return meta.row + meta.settings._iDisplayStart + 1;
                }
            },
            { data: 'title' },
            { data: 'url' },
            { data: 'icon' },
            { data: 'order_no', render: $.fn.dataTable.render.number(',', '.', 0), className: 'text-right' },
            {
                data: null,
                render: function (data, type, row) {
                    return '<button class="btn btn-sm btn-primary edit-btn" data-id="' + row.id_sidebar + '">Edit</button> <button class="btn btn-sm btn-danger delete-btn" data-id="' + row.id_sidebar + '">Delete</button>';
                }
            }
        ]
    });
})