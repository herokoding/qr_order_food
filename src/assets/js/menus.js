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
                    return '<button class="btn btn-sm btn-primary edit-btn" data-id="' + row.id_sidebar + '">Edit</button> <button class="btn btn-sm btn-danger delete-btn" data-id="' + row.id_sidebar + '">Delete</button> <button class="btn btn-sm btn-info access-btn" data-id="' + row.id_sidebar + '">Access</button>';
                }
            }
        ]
    });

    $('#dataTable-menus').on('click', '.edit-btn', function () {
        var menuId = $(this).data('id');
        $.ajax({
            url: URL_MENUS,
            type: 'POST',
            data: {
                'id_sidebar': menuId
            },
            dataType: 'JSON',
            success: function (response) {
                if (response.status) {
                    // Targetkan ke ID baru yang sudah ditambahkan prefiks 'edit-'
                    $('#edit-id_sidebar').val(response.data.id_sidebar);
                    $('#edit-title').val(response.data.title);
                    $('#edit-url').val(response.data.url);
                    $('#edit-icon').val(response.data.icon);
                    $('#edit-order_no').val(response.data.order_no);
                    $('#edit-is_heading').val(response.data.is_heading);

                    // Tampilkan modal secara manual setelah data dipastikan masuk
                    $('#editMenusModal').modal('show');
                } else {
                    alert('Gagal mengambil data menu.');
                }
            }
        });
    });

    $('#dataTable-menus').on('click', '.delete-btn', function () {
        var menuId = $(this).data('id');
        if (confirm('Apakah Anda yakin ingin menghapus menu ini?')) {
            $.ajax({
                url: URL_DELETE_MENUS,
                type: 'POST',
                data: {
                    'id_sidebar': menuId
                },
                dataType: 'JSON',
                success: function (response) {
                    if (response.status) {
                        $('#dataTable-menus').DataTable().ajax.reload();
                    } else {
                        alert('Gagal menghapus menu.');
                    }
                }
            });
        }
    });

    $('#dataTable-menus').on('click', '.access-btn', function () {
        var menuId = $(this).data('id');

        // 1. Masukkan id_sidebar ke input hidden
        $('#access_id_sidebar').val(menuId);

        // 2. Reset semua checkbox menjadi UNCHECKED setiap kali modal dibuka
        $('.role-checkbox').prop('checked', false);

        // 3. Jalankan AJAX untuk mengambil daftar ID Role yang aktif
        $.ajax({
            url: URL_GET_ROLES,
            type: 'GET',
            data: { id_sidebar: menuId },
            dataType: 'JSON',
            success: function (response) {
                // Jika server mengembalikan array ID role yang aktif
                if (response.status && response.active_role_ids) {
                    // Looping array ID dan ubah status checkbox menjadi checked
                    response.active_role_ids.forEach(function (roleId) {
                        $('#role_' + roleId).prop('checked', true);
                    });
                }

                // Tampilkan modal setelah data siap
                $('#accessMenusModal').modal('show');
            },
            error: function () {
                alert('Gagal mengambil data hak akses.');
            }
        });
    });
})