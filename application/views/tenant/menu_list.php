<main role="main" class="main-content">
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12">
                <div class="float-right">
                    <a href="<?= base_url('tenant/storeMenus') ?>" class="btn btn-outline-primary"> <i class="fe fe-plus"></i> Add Menu</a>
                </div>
                <h2 class="mb-2 page-title"><?= $title ?></h2>
                <div class="row my-4">
                    <?php if ($this->session->flashdata('success')) : ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <?= $this->session->flashdata('success') ?>
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    <?php endif; ?>
                    <!-- Small table -->
                    <div class="col-md-12">
                        <div class="card shadow">
                            <div class="card-body">
                                <!-- table -->
                                <table class="table datatables" id="dataTable-menu-list" data-url="<?= base_url('tenant/getMenus') ?>">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Tenant Name</th>
                                            <th>Menu Name</th>
                                            <th>Menu Description</th>
                                            <th>Price</th>
                                            <th>Options</th>
                                            <th>Menu Pict</th>
                                            <th>Qty</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody></tbody>
                                </table>
                            </div>
                        </div>
                    </div> <!-- simple table -->
                </div> <!-- end section -->
            </div> <!-- .col-12 -->
        </div> <!-- .row -->
        <div class="modal fade" id="modal-menu-list" tabindex="-1" role="dialog" aria-labelledby="modal-menu-list" aria-hidden="true">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Edit Menu Makanan</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <form action="" method="post" id="form-menu-list" enctype="multipart/form-data">
                        <div class="modal-body">
                            <div class="row">
                                <input type="hidden" name="id_menu" id="id_menu">
                                <div class="col-md-12">
                                    <div class="form-row mb-4">
                                        <label for="menu_name">Menu Name</label>
                                        <input type="text" name="menu_name" class="form-control" id="menu_name" required>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-row mb-4">
                                        <label for="menu_description">Menu Description</label>
                                        <input type="text" name="menu_description" class="form-control" id="menu_description">
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-row mb-4">
                                        <label for="menu_price">Menu Price</label>
                                        <input type="number" name="menu_price" class="form-control" id="menu_price" required>
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <div class="form-row mb-2">
                                        <label for="tag-input-edit">Menu Options / Varian Pilihan</label>
                                        <div class="input-group">
                                            <input type="text" class="form-control" id="tag-input-edit" placeholder="Ketik opsi tambahan lalu tekan Enter atau Koma (,)">
                                            <div class="input-group-append">
                                                <button class="btn btn-outline-secondary" type="button" id="btn-add-tag-edit">Tambah</button>
                                            </div>
                                        </div>
                                    </div>
                                    <div id="tags-container-edit" class="d-flex flex-wrap mb-3" style="gap: 8px;"></div>
                                    <input type="hidden" name="menu_options" id="menu_options">
                                </div>

                                <div class="col-md-12">
                                    <div class="form-row mb-4">
                                        <label for="menu_image">Menu Image (Kosongkan jika tidak diganti)</label>
                                        <input type="file" name="menu_image" class="form-control-file" id="menu_image">
                                        <div id="preview-image-container"></div>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-row mb-4">
                                        <label for="qty">Qty</label>
                                        <input type="number" name="qty" class="form-control" id="qty" required>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-primary">Save changes</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div> <!-- .container-fluid -->
</main> <!-- main -->

<script>
    const URL_MENU_LIST = '<?= base_url('tenant/getMenusById') ?>';
    const URL_DELETE_MENU_LIST = '<?= base_url('tenant/deleteMenus') ?>';

    const URL_UPDATE_MENU = '<?= base_url('tenant/updateMenus') ?>'; // URL mengarah ke fungsi eksekusi update di PHP
    const URL_ASSETS_MENU = '<?= base_url('assets/uploads/menus/') ?>'; // Folder tempat foto tersimpan
</script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        let editTags = [];

        const tagInputEdit = document.getElementById('tag-input-edit');
        const btnAddTagEdit = document.getElementById('btn-add-tag-edit');
        const tagsContainerEdit = document.getElementById('tags-container-edit');
        const hiddenInputEdit = document.getElementById('menu_options');

        function renderEditTagsVisual() {
            tagsContainerEdit.innerHTML = '';
            editTags.forEach((tag, index) => {
                const badge = document.createElement('span');
                badge.className = 'badge badge-info p-2 d-flex align-items-center';
                badge.style.fontSize = '13px';
                badge.style.gap = '6px';
                badge.innerHTML = `
                    ${tag}
                    <span class="text-white font-weight-bold" style="cursor:pointer;" onclick="removeEditTag(${index})">&times;</span>
                `;
                tagsContainerEdit.appendChild(badge);
            });
            hiddenInputEdit.value = editTags.join(', ');
        }

        function addEditTag() {
            let value = tagInputEdit.value.trim();
            if (value.endsWith(',')) value = value.slice(0, -1).trim();

            if (value !== "" && !editTags.includes(value)) {
                editTags.push(value);
                renderEditTagsVisual();
            }
            tagInputEdit.value = '';
        }

        // Fungsi khusus yang dipanggil dari AJAX saat membuka data modal
        window.loadEditTags = function(commaSeparatedString) {
            if (commaSeparatedString && commaSeparatedString.trim() !== "") {
                editTags = commaSeparatedString.split(',').map(s => s.trim());
            } else {
                editTags = [];
            }
            renderEditTagsVisual();
        };

        window.removeEditTag = function(index) {
            editTags.splice(index, 1);
            renderEditTagsVisual();
        };

        if (btnAddTagEdit) btnAddTagEdit.addEventListener('click', addEditTag);
        if (tagInputEdit) {
            tagInputEdit.addEventListener('keyup', function(e) {
                if (e.key === ',' || e.key === 'Enter') {
                    e.preventDefault();
                    addEditTag();
                }
            });
            tagInputEdit.addEventListener('keydown', function(e) {
                if (e.key === 'Enter') e.preventDefault();
            });
        }
    });
</script>