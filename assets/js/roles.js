$(function () {
    var ajaxRoles = $('#dataTable-roles').data('url');
    
    $('#dataTable-roles').DataTable({
        autoWidth: false,
        "lengthMenu": [
            [10, 20, 50, -1],
            [10, 20, 50, "All"]
        ],
        "ajax": {
            "url": ajaxRoles,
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
            { "data": "role_name" },
            {
                data: null,
                "render": function (data, type, row, meta) {
                    return `
                        <button type="button" class="btn btn-sm btn-info edit-btn" data-id="${row.id_role}"><i class="fe fe-edit"></i> Edit</button>
                        <button type="button" class="btn btn-sm btn-danger delete-btn" data-id="${row.id_role}"><i class="fe fe-trash"></i> Delete</button>
                    `;
                }
            }
        ],
    });

    $('#dataTable-roles').on('click', '.edit-btn', function () {
        var roleId = $(this).data('id');
        $.ajax({
            url: URL_ROLES,
            type: 'POST',
            data: {
                'id_role': roleId
            },
            dataType: 'JSON',
            success: function (response) {
                $('#modal-edit-role').modal('show');
                $('#edit-role_name').val(response.data.role_name);
                $('#edit-id_role').val(response.data.id_role);
            }
        });
    });

    $('#dataTable-roles').on('click', '.delete-btn', function () {
        var roleId = $(this).data('id');
        if (confirm('Apakah Anda yakin ingin menghapus role ini?')) {
            $.ajax({
                url: URL_DELETE_ROLES,
                type: 'POST',
                data: {
                    'id_role': roleId
                },
                dataType: 'JSON',
                success: function (response) {
                    if (response.status) {
                        $('#dataTable-roles').DataTable().ajax.reload();
                    } else {
                        alert('Gagal menghapus role.');
                    }
                }
            });
        }
    });
})