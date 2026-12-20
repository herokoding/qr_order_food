<main role="main" class="main-content">
    <div class="container-fluid pt-4">
        <div class="row justify-content-center">
            <div class="col-12">
                <h2 class="content-title">Tambah Menu</h2>
            </div>
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <?php if (validation_errors()): ?>
                            <div class="alert alert-danger"><?= validation_errors(); ?></div>
                        <?php endif; ?>

                        <form action="<?= base_url('tenant/storeMenus') ?>" method="POST" enctype="multipart/form-data">
                            <div class="form-group">
                                <label for="menu_id">Tenant Name</label>
                                <input type="text" class="form-control" id="tenant_id" name="tenant_id" value="<?= $tenant['name_tenant']; ?>" readonly>
                            </div>
                            <div class="form-group">
                                <label for="menu_name">Menu Name</label>
                                <input type="text" class="form-control" id="menu_name" name="menu_name">
                            </div>
                            <div class="form-group">
                                <label for="menu_description">Menu Description</label>
                                <input type="text" class="form-control" id="menu_description" name="menu_description">
                            </div>
                            <div class="form-group">
                                <label for="menu_price">Menu Price (Rp)</label>
                                <input type="text" class="form-control" id="menu_price" name="menu_price">
                            </div>
                            <div class="form-group">
                                <label for="menu_options">Menu Options / Varian Pilihan</label>
                                <div class="input-group mb-2">
                                    <input type="text" class="form-control" id="tag-input" placeholder="Ketik varian lalu tekan Enter atau Koma (,)">
                                    <div class="input-group-append">
                                        <button class="btn btn-outline-secondary" type="button" id="btn-add-tag">Tambah</button>
                                    </div>
                                </div>
                                <small class="form-text text-muted mb-2">Contoh: Pedas, Sedang, Tidak Pedas (Atau untuk minuman: Normal Ice, Less Ice)</small>

                                <div id="tags-container" class="d-flex flex-wrap" style="gap: 8px;"></div>

                                <input type="hidden" name="menu_options" id="hidden-menu-options" value="">
                            </div>
                            <div class="form-group">
                                <label for="menu_image">Menu Image</label>
                                <input type="file" class="form-control" id="menu_image" name="menu_image">
                            </div>
                            <div class="form-group">
                                <label for="">Qty</label>
                                <input type="number" class="form-control" id="qty" name="qty">
                            </div>

                            <div class="float-right mb-4">
                                <button type="submit" class="btn btn-primary">Submit</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<!-- Script Vanilla.js -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Array untuk menampung tag sementara
        let tags = [];

        // Ambil elemen DOM berdasarkan ID
        const tagInput = document.getElementById('tag-input');
        const btnAddTag = document.getElementById('btn-add-tag');
        const tagsContainer = document.getElementById('tags-container');
        const hiddenInput = document.getElementById('hidden-menu-options');

        // Fungsi untuk merender ulang badge di dalam container
        function renderTags() {
            // Kosongkan container terlebih dahulu
            tagsContainer.innerHTML = '';

            tags.forEach((tag, index) => {
                // Buat elemen span badge baru
                const badge = document.createElement('span');
                badge.className = 'badge badge-info p-2 d-flex align-items-center';
                badge.style.fontSize = '14px';
                badge.style.gap = '8px';
                badge.innerHTML = `
                    ${tag}
                    <span class="text-white font-weight-bold" style="cursor:pointer;" onclick="removeTag(${index})">&times;</span>
                `;
                tagsContainer.appendChild(badge);
            });

            // Update nilai hidden input menjadi string pisah koma (misal: "Pedas, Sedang")
            hiddenInput.value = tags.join(', ');
        }

        // Fungsi menambah tag baru
        function addTag() {
            let value = tagInput.value.trim();
            
            // Hilangkan karakter koma di akhir jika ada
            if (value.endsWith(',')) {
                value = value.slice(0, -1).trim();
            }

            if (value !== "" && !tags.includes(value)) {
                tags.push(value);
                renderTags();
            }
            tagInput.value = ''; // Kosongkan text box
        }

        // Event listener saat tombol "Tambah" diklik
        if (btnAddTag) {
            btnAddTag.addEventListener('click', function() {
                addTag();
            });
        }

        if (tagInput) {
            // Event listener saat mengetik di text box (Deteksi Enter atau Koma)
            tagInput.addEventListener('keyup', function(e) {
                if (e.key === ',' || e.key === 'Enter') {
                    e.preventDefault();
                    addTag();
                }
            });

            // Mencegah form tersubmit tidak sengaja saat menekan Enter di kolom tag
            tagInput.addEventListener('keydown', function(e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                }
            });
        }

        // Fungsi hapus tag (diekspos ke window agar bisa dipanggil atribut onclick HTML)
        window.removeTag = function(index) {
            tags.splice(index, 1);
            renderTags();
        };
    });
</script>