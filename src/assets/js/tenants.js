$(function () {
    var ajaxTenant = $('#dataTable-tenants').data('url');

    $('#dataTable-tenants').DataTable({
        autoWidth: false,
        "lengthMenu": [
            [10, 20, 50, -1],
            [10, 20, 50, "All"]
        ],
        ajax: {
            url: ajaxTenant,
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
            { data: 'name_tenant' },
            {
                data: 'status',
                render: function (data, type, row) {
                    if (data == 'active' || data == 1) {
                        return '<span class="badge bg-success">Active</span>';
                    } else {
                        return '<span class="badge bg-danger">Inactive</span>';
                    }
                }
            },
            {
                data: null,
                render: function (data, type, row) {
                    // PERBAIKAN: Hapus data-toggle dan data-target agar tidak bentrok dengan AJAX
                    return '<button class="btn btn-sm btn-primary edit-btn" data-id="' + row.id_tenant + '">Edit</button> <button class="btn btn-sm btn-danger delete-btn" data-id="' + row.id_tenant + '">Delete</button>';
                }
            }
        ]
    });

    $('#dataTable-tenants').on('click', '.edit-btn', function () {
        var tenantId = $(this).data('id');
        $.ajax({
            url: URL_TENANTS,
            type: 'POST',
            data: {
                'id_tenant': tenantId
            },
            dataType: 'JSON',
            success: function (response) {
                if (response.status) {
                    // Targetkan ke ID baru yang sudah ditambahkan prefiks 'edit-'
                    $('#edit-id').val(response.data.id_tenant);
                    $('#edit-name-tenant').val(response.data.name_tenant);
                    $('#edit-status').val(response.data.status);

                    // Tampilkan modal secara manual setelah data dipastikan masuk
                    $('#editModal').modal('show');
                } else {
                    alert('Gagal mengambil data tenant.');
                }
            },
            error: function () {
                alert('Terjadi kesalahan pada sistem.');
            }
        });
    });

    $('#dataTable-tenants').on('click', '.delete-btn', function () {
        var tenantId = $(this).data('id');
        if (confirm('Apakah Anda yakin ingin menghapus tenant ini?')) {
            $.ajax({
                url: URL_DELETE_TENANTS,
                type: 'POST',
                data: {
                    'id_tenant': tenantId
                },
                dataType: 'JSON',
                success: function (response) {
                    if (response.status) {
                        $('#dataTable-tenants').DataTable().ajax.reload();
                    } else {
                        alert('Gagal menghapus tenant.');
                    }
                },
                error: function () {
                    alert('Terjadi kesalahan pada sistem.');
                }
            });
        }
    });
})