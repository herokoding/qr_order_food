$(function () {
    var ajaxMenuList = $('#dataTable-menu-list').data('url');

    $('#dataTable-menu-list').DataTable({
        autoWidth: false,
        "lengthMenu": [
            [10, 20, 50, -1],
            [10, 20, 50, "All"]
        ],
        "ajax": {
            "url": ajaxMenuList,
            "type": "GET",
            "dataSrc": "data",
        },
        "columns": [
            {
                "data": null,
                "render": function (data, type, row, meta) {
                    return meta.row + meta.settings._iDisplayStart + 1;
                }
            },
            { "data": "name_tenant" },
            { "data": "menu_name" },
            { "data": "menu_description" },
            { "data": "price" },
            { "data": "menu_options" },
            { 
                "data": "menu_pict",
                "render": function (data, type, row) {
                    return `
                        <img src="${URL_ASSETS_MENU + data}" class="img-thumbnail mt-2" style="max-height: 50px; object-fit: cover; display: block;">
                    `;
                }
            },
            { "data": "qty" },
            { "data": "menu_status" },
            {
                data: null,
                "render": function (data, type, row) {
                    return `
                        <button type="button" class="btn btn-sm btn-primary edit-btn" data-id="${row.id_menu}"><i class="fe fe-edit"></i> Edit</button>
                        <button type="button" class="btn btn-sm btn-danger delete-btn" data-id="${row.id_menu}"><i class="fe fe-trash"></i> Delete</button>
                    `;
                }
            }
        ]
    });

    $('#dataTable-menu-list').on('click', '.edit-btn', function () {
        var menuId = $(this).data('id');
        $.ajax({
            url: URL_MENU_LIST,
            type: 'POST',
            data: {
                'id_menu': menuId
            },
            dataType: 'JSON',
            success: function (response) {
                // Pastikan statusnya true dan datanya ada
                if (response.status && response.data) {
                    var menu = response.data; // Deklarasikan variabel agar lebih bersih

                    // Petakan data sesuai dengan ID asli di file HTML/PHP
                    $('#id_menu').val(menu.id_menu);
                    $('#menu_name').val(menu.menu_name);
                    $('#menu_description').val(menu.menu_description);
                    $('#menu_price').val(menu.price); // Disesuaikan dengan id="menu_price"
                    $('#qty').val(menu.qty);

                    // Set action form ke URL update secara dinamis beserta ID menunya
                    $('#form-menu-list').attr('action', URL_UPDATE_MENU + '/' + menu.id_menu);

                    // Menampilkan preview foto makanan saat ini
                    if (menu.menu_pict) {
                        $('#preview-image-container').html(`
                            <img src="${URL_ASSETS_MENU + menu.menu_pict}" class="img-thumbnail mt-2" style="max-height: 100px; object-fit: cover; display: block;">
                        `);
                    } else {
                        $('#preview-image-container').html('<small class="text-muted d-block mt-2">Belum ada foto.</small>');
                    }

                    // Integrasi Tags Input Varian Rasa untuk Edit Modal
                    if (typeof loadEditTags === 'function') {
                        loadEditTags(menu.menu_options);
                    } else {
                        $('#menu_options').val(menu.menu_options);
                    }
                } else {
                    alert('Gagal mengambil data menu makanan.');
                }
            },
            error: function (xhr, status, error) {
                console.log(error);
                alert('Terjadi kesalahan pada sistem.');
            },
            complete: function () {
                $('#modal-menu-list').modal('show');
            }
        });
    });

    $('#dataTable-menu-list').on('click', '.delete-btn', function () {
        var menuId = $(this).data('id');
        
        if (confirm('Apakah Anda yakin ingin menghapus menu ini?')) {
            $.ajax({
                url: URL_DELETE_MENU_LIST,
                type: 'POST',
                data: {
                    'id_menu': menuId
                },
                dataType: 'JSON',
                success: function (response) {
                    if (response.status) {
                        alert('Menu makanan berhasil dihapus.');
                        $('#dataTable-menu-list').DataTable().ajax.reload();
                    } else {
                        alert('Gagal menghapus menu makanan.');
                    }
                },
                error: function (xhr, status, error) {
                    console.log(error);
                    alert('Terjadi kesalahan pada sistem.');
                }
            });
        }
    });
})