$(function () {
    var ajaxUsers = $('#dataTable-users').data('url');

    $('#dataTable-users').DataTable({
        autoWidth: false,
        "lengthMenu": [
            [10, 20, 50, -1],
            [10, 20, 50, "All"]
        ],
        "ajax": {
            "url": ajaxUsers,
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
            { "data": "username" },
            { "data": "email" },
            { "data": "role_name" },
            { "data": "name_tenant" },
            {
                data: null,
                render: function (data, type, row) {
                    // PERBAIKAN: Hapus data-toggle dan data-target agar tidak bentrok dengan AJAX
                    return '<button class="btn btn-sm btn-primary edit-btn" data-id="' + row.id_user + '">Edit</button> <button class="btn btn-sm btn-danger delete-btn" data-id="' + row.id_user + '">Delete</button>';
                }
            }
        ],
    });

    // GANTI BLOK INI DI DALAM FILE users.js
    $('#dataTable-users').on('click', '.edit-btn', function () {
        var userId = $(this).data('id');
        $.ajax({
            url: URL_USERS,
            type: 'POST',
            data: {
                'id_user': userId
            },
            dataType: 'JSON',
            success: function (response) {
                // 1. Validasi apakah status response true
                if (response.status) {

                    // 2. Targetkan ke ID modal yang benar (#editUsersModal)
                    // 3. Ambar data dari object 'response.data'
                    $('#editUsersModal #edit-id_user').val(response.data.id_user);
                    $('#editUsersModal #edit-username').val(response.data.username);
                    $('#editUsersModal #edit-email').val(response.data.email);

                    // 4. Gunakan role_id dan tenant_id (angka) agar dropdown Select otomatis terpilih
                    $('#editUsersModal #edit-role').val(response.data.role_id);
                    $('#editUsersModal #edit-tenant').val(response.data.tenant_id);
                    $('#editUsersModal #edit-status').val(response.data.status);

                    // 5. Tampilkan modal yang benar
                    $('#editUsersModal').modal('show');
                } else {
                    alert(response.message || 'Gagal mengambil data user.');
                }
            },
            error: function () {
                alert('Terjadi kesalahan saat mengambil data user.');
            }
        });
    });

    $('#dataTable-users').on('click', '.delete-btn', function () {
        var userId = $(this).data('id');
        if (confirm('Apakah Anda yakin ingin menghapus user ini?')) {
            $.ajax({
                url: URL_DELETE_USERS,
                type: 'POST',
                data: {
                    'id_user': userId
                },
                dataType: 'JSON',
                success: function (response) {
                    if (response.status) {
                        $('#dataTable-users').DataTable().ajax.reload();
                    } else {
                        alert('Gagal menghapus user.');
                    }
                },
                error: function () {
                    alert('Terjadi kesalahan pada sistem.');
                }
            });
        }
    });
})