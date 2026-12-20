<!doctype html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Menu Online</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&amp;display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/lucide@0.263.0/dist/umd/lucide.min.js"></script>
    <link rel="stylesheet" href="<?php echo base_url('assets/css/custom.css'); ?>">
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
</head>

<body data-template-id="__page-root" class="w-100" style="background: rgb(248, 250, 249);">
    <header class="position-relative" style="height:200px;overflow:hidden">
        <img data-template-id="hero-banner" class="canva-image w-100 h-100" style="object-fit:cover" loading="lazy"
            src="https://images.pexels.com/photos/33890831/pexels-photo-33890831.jpeg?auto=compress&amp;cs=tinysrgb&amp;w=1280"
            alt="Modern food court interior with stylish tables and bright lighting">
        <div class="hero-overlay">
            <h1 data-template-id="page-title" class="canva-text text-white text-center font-weight-bold"
                style="text-shadow: rgba(0, 0, 0, 0.4) 0px 2px 8px; color: rgb(255, 255, 255); font-weight: 700; font-style: normal; font-size: 28px;">
                Pesan Menu Online</h1>
        </div>
    </header>
    <main class="container py-4" style="max-width:700px">
        <div class="text-center mb-4" id="progress-bar">
            <span class="progress-dot active" id="dot-1">1</span> <span class="prog-line active" id="line-1"></span>
            <span class="progress-dot inactive" id="dot-2">2</span> <span class="prog-line inactive" id="line-2"></span>
            <span class="progress-dot inactive" id="dot-3">3</span>
        </div>

        <div class="step active" id="step-1">
            <h2 data-template-id="step1-title" class="canva-text font-weight-bold mb-3"
                style="color: rgb(17, 24, 39); font-weight: 700; font-style: normal; font-size: 20px;">Data Pemesan</h2>
            <form id="customer-form">
                <div class="form-group">
                    <label class="canva-text" for="cust-name" style="color: rgb(55, 65, 81); font-weight: 400; font-size: 16px;">Nama Lengkap</label>
                    <input id="cust-name" type="text" class="form-control" required="">
                </div>
                <div class="form-group">
                    <label class="canva-text" for="cust-phone" style="color: rgb(55, 65, 81); font-weight: 400; font-size: 16px;">No. Telepon</label>
                    <input id="cust-phone" type="tel" class="form-control" required="">
                </div>

                <div class="form-group">
                    <label class="canva-text" style="color: rgb(55, 65, 81); font-weight: 400; font-size: 16px;">Tipe Pesanan</label>
                    <div class="d-flex mt-2" style="gap: 20px;">
                        <div class="custom-control custom-radio">
                            <input type="radio" id="type-dine" name="order_type" class="custom-control-input" value="dine in" checked>
                            <label class="custom-control-label font-weight-bold" for="type-dine">Makan Di Sini (Dine In)</label>
                        </div>
                        <div class="custom-control custom-radio">
                            <input type="radio" id="type-takeaway" name="order_type" class="custom-control-input" value="takeaway">
                            <label class="custom-control-label font-weight-bold" for="type-takeaway">Bawa Pulang (Takeaway)</label>
                        </div>
                    </div>
                </div>

                <button type="submit" class="canva-button btn btn-block btn-emerald py-2 mt-4" style="background: rgb(5, 150, 105); color: rgb(255, 255, 255); font-weight: 600; font-size: 16px;">Lanjut Pilih Menu →</button>
            </form>
        </div>

        <div class="step" id="step-2">
            <h2 class="canva-text font-weight-bold mb-3" style="color: rgb(17, 24, 39); font-size: 20px;">Pilih Tenant &amp; Menu</h2>
            <div id="tenant-accordion"></div>
            <div class="d-flex justify-content-between mt-4">
                <button type="button" class="btn btn-outline-secondary" onclick="goTo(1)"><i data-lucide="arrow-left" style="width:14px;height:14px"></i> Kembali</button>
                <button type="button" onclick="goToReview()" class="canva-button btn btn-emerald px-4" style="background: rgb(5, 150, 105); color: rgb(255, 255, 255); font-weight: 600;">Lihat Pesanan →</button>
            </div>
        </div>

        <div class="step" id="step-3">
            <h2 class="canva-text font-weight-bold mb-3" style="color: rgb(17, 24, 39); font-size: 20px;">Review Pesanan</h2>
            <div id="review-content" class="border rounded p-3 mb-3" style="background: #fff;"></div>
            <div class="form-group">
                <label class="canva-text" for="order-notes" style="color: rgb(55, 65, 81); font-size: 16px;">Catatan Tambahan (opsional)</label>
                <textarea id="order-notes" class="form-control" rows="2" placeholder="Contoh: Sendok tidak usah dibungkus plastik"></textarea>
            </div>
            <div class="d-flex gap-2 mt-3" style="gap:12px">
                <button type="button" class="btn btn-outline-secondary flex-fill" onclick="goTo(2)">Kembali</button>
                <button type="button" onclick="submitOrder()" class="canva-button btn btn-emerald flex-fill" style="background: rgb(5, 150, 105); color: rgb(255, 255, 255); font-weight: 700;">Kirim & Bayar ✓</button>
            </div>
            <div id="submit-loading" class="text-center mt-3 d-none" style="color:#059669;font-weight:600">Mengirim pesanan...</div>
            <div id="submit-error" class="text-center mt-3 d-none text-danger font-weight-bold"></div>
        </div>

        <!-- LAYAR SIMULASI PEMBAYARAN QRIS -->
        <div class="step d-none" id="step-qris-payment">
            <div class="py-4">
                <div class="text-center mb-3">
                    <h4 class="canva-text font-weight-bold text-dark mb-1" style="font-size: 20px;">Pembayaran QRIS</h4>
                    <p class="text-muted small">Silakan pindai QRIS di bawah ini menggunakan E-Wallet atau M-Banking Anda.</p>
                </div>

                <div class="text-center my-4">
                    <div class="p-3 bg-white border rounded shadow-sm d-inline-block" style="background: #fff;">
                        <img id="qris-image-mock" src="https://api.qrserver.com/v1/create-qr-code/?size=180x180&data=DINEINQR" alt="QRIS Kantin" class="img-fluid" style="width: 180px; height: 180px;">
                        <div class="mt-2 font-weight-bold text-uppercase text-center text-danger" style="font-size: 11px; letter-spacing: 1px;">
                            🇮🇩 QRIS KANTIN DIGITAL
                        </div>
                    </div>
                </div>

                <div class="bg-light p-3 rounded mb-4 mx-2 border">
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="text-muted small font-weight-bold">TOTAL TAGIHAN</span>
                        <span class="h4 font-weight-bold text-dark mb-0" id="qris-total-text">Rp 0</span>
                    </div>
                </div>

                <div class="alert alert-info mx-2 small shadow-sm">
                    <strong>Info Simulasi:</strong> Klik tombol di bawah jika Anda mengasumsikan pembayaran pada e-wallet sudah sukses dilakukan.
                </div>

                <div class="px-2 mt-4">
                    <button type="button" id="btn-confirm-paid" onclick="submitOrderKeDatabase()" class="btn btn-emerald btn-block py-2 font-weight-bold text-white shadow" style="background: rgb(5, 150, 105); border: none; border-radius: 8px; font-size: 16px;">
                        <span id="qris-loading-spinner" class="spinner-border spinner-border-sm d-none mr-2"></span>
                        Saya Sudah Bayar
                    </button>
                    <button type="button" onclick="kembaliKeDetailCustomer()" class="btn btn-link btn-block text-muted small mt-2">
                        Batal / Ubah Pesanan
                    </button>
                </div>
            </div>
        </div>

        <!-- TAMBAHAN BARU: LAYAR INFO NOMOR ANTRIAN LANGSUNG SETELAH DIKLIK BAYAR -->
        <div class="step d-none" id="step-show-queue">
            <div class="text-center py-4">
                <div class="mx-auto mb-3 d-flex align-items-center justify-content-center" style="width:64px;height:64px;background:#e0f2fe;border-radius:50%">
                    <i data-lucide="receipt" style="width:32px;height:32px;color:#0284c7"></i>
                </div>
                <h4 class="canva-text font-weight-bold text-dark mb-1" style="font-size: 20px;">Pembayaran Terverifikasi!</h4>
                <p class="text-muted small px-3">Pesanan Anda telah berhasil tersimpan di database. Berikut nomor antrian Anda:</p>

                <div class="my-4 p-3 border rounded d-inline-block bg-white shadow-sm" style="min-width: 160px; border-top: 4px solid #007bff !important;">
                    <small class="text-muted d-block text-uppercase font-weight-bold" style="font-size:11px; letter-spacing: 1px;">Nomor Antrian</small>
                    <h1 class="font-weight-bold text-primary mb-0" id="qris-queue-num" style="font-size:42px;">A-000</h1>
                </div>

                <div class="px-3 mt-4">
                    <!-- Button Baru untuk Menyelesaikan dan Pindah Ke Halaman Akhir -->
                    <button type="button" onclick="selesaikanPesanan()" class="canva-button btn btn-emerald btn-block py-2 font-weight-bold text-white shadow" style="background: rgb(5, 150, 105); border: none; border-radius: 8px; font-size: 16px;">
                        Selesaikan Pesanan &rarr;
                    </button>
                </div>
            </div>
        </div>

        <div class="step" id="step-success">
            <div class="text-center py-5">
                <div class="mx-auto mb-3 d-flex align-items-center justify-content-center" style="width:64px;height:64px;background:#d1fae5;border-radius:50%">
                    <i data-lucide="check" style="width:32px;height:32px;color:#059669"></i>
                </div>
                <h2 class="canva-text font-weight-bold mb-2" style="color: rgb(5, 150, 105); font-size: 24px;">Pesanan Terkirim!</h2>

                <div class="my-3 p-2 border rounded d-inline-block bg-white shadow-sm">
                    <small class="text-muted d-block text-uppercase font-weight-bold" style="font-size:11px;">Nomor Antrian Anda</small>
                    <h1 class="font-weight-bold text-dark mb-0" id="display-queue-num" style="font-size:36px;">A-000</h1>
                </div>

                <p class="canva-text text-muted mb-4" style="font-size: 16px;">Nomor antrian Anda telah diterbitkan. Silakan pantau layar monitor kantin atau tunggu panggilan dari tenant.</p>
                <button type="button" onclick="resetOrder()" class="canva-button btn btn-emerald px-4 py-2" style="background: rgb(5, 150, 105); color: rgb(255, 255, 255); font-weight: 600;">Pesan Lagi</button>
            </div>
        </div>
    </main>

    <script>
        const tenants = <?php echo $tenants_json; ?>;
        console.log(tenants);

        let currentStep = 1;
        let customer = {};
        let cart = {};

        function renderTenants() {
            const el = document.getElementById('tenant-accordion');
            el.innerHTML = tenants.map((t, ti) => {
                const menuHtml = t.menus.map((m, mi) => {
                    const imageSrc = m.menu_pict ? `<?php echo base_url('assets/uploads/menus/'); ?>${m.menu_pict}` : 'https://placehold.co/80x80?text=Food';

                    let optionsHtml = '';
                    if (m.menu_options && m.menu_options.trim() !== '') {
                        const optArray = m.menu_options.split(',');
                        optionsHtml = `
                            <div class="mt-1">
                                <select id="opt-${t.id}-${mi}" class="form-control form-control-sm d-inline-block w-auto" style="font-size:12px; height:28px; padding:2px 5px;" onchange="updateCartOption('${t.id}', ${mi}, this.value)">
                                    ${optArray.map(opt => `<option value="${opt.trim()}">${opt.trim()}</option>`).join('')}
                                </select>
                            </div>
                        `;
                    }

                    const isOutOfStock = parseInt(m.qty) <= 0; // Cek apakah stok habis

                    let actionButtonsHtml = '';
                    let opacityStyle = '';

                    if (isOutOfStock) {
                        // Jika stok habis, hilangkan tombol pilih (+/-) dan ganti badge teks merah
                        actionButtonsHtml = `<span class="badge badge-danger p-2 font-weight-bold" style="font-size:11px; background:#fee2e2; color:#991b1b; border:1px solid #fca5a5;">⚠️ STOK HABIS</span>`;
                        // Buat tampilan baris menjadi sedikit buram tanda tidak aktif
                        opacityStyle = `style="opacity: 0.65; background: #f9fafb;"`;
                    } else {
                        // Jika stok masih tersedia, tampilkan tombol selector bawaan lama Anda
                        actionButtonsHtml = `
                    <button type="button" class="btn btn-sm btn-light border px-2 py-0" style="font-size:16px; font-weight:bold;" onclick="changeQty('${t.id}',${mi},-1)">−</button>
                    <span id="qty-${t.id}-${mi}" style="width:20px; text-align:center; font-weight:600">${(cart[t.id] && cart[t.id][mi]) ? cart[t.id][mi].qty : 0}</span>
                    <button type="button" class="btn btn-sm btn-light border px-2 py-0" style="font-size:16px; font-weight:bold;" onclick="changeQty('${t.id}',${mi},1)">+</button>
                `;
                    }

                    return `
                    <div class="menu-item-row d-flex align-items-center justify-content-between p-2 border-bottom bg-white">
                        <div class="d-flex align-items-center" style="gap:12px">
                            <img src="${imageSrc}" class="rounded border shadow-sm" style="width:60px; height:60px; object-fit:cover;" />
                            <div>
                                <div class="font-weight-bold" style="font-size:14px; color:#111827;">${m.menu_name}</div>
                                ${m.menu_description ? `<div class="text-muted small" style="font-size:12px; line-height:1.2; max-width:260px;">${m.menu_description}</div>` : ''}
                                <div style="font-size:13px; color:#059669; font-weight:700">Rp ${m.price.toLocaleString('id-ID')}</div>
                                ${optionsHtml}
                            </div>
                        </div>
                        <div class="d-flex align-items-center" style="gap:8px">
                            <button type="button" class="btn btn-sm btn-light border px-2 py-0" style="font-size:16px; font-weight:bold;" onclick="changeQty('${t.id}',${mi},-1)">−</button>
                            <span id="qty-${t.id}-${mi}" style="width:20px; text-align:center; font-weight:600">${(cart[t.id] && cart[t.id][mi]) ? cart[t.id][mi].qty : 0}</span>
                            <button type="button" class="btn btn-sm btn-light border px-2 py-0" style="font-size:16px; font-weight:bold;" onclick="changeQty('${t.id}',${mi},1)">+</button>
                        </div>
                    </div>
                `
                }).join('');

                return `
                <div class="card mb-2 shadow-sm border-0">
                    <div class="card-header p-0 bg-white border-bottom">
                        <button class="btn btn-block text-left p-3 d-flex align-items-center" style="gap:10px" type="button" data-toggle="collapse" data-target="#collapse-${t.id}">
                            <span style="font-size:20px">🏪</span>
                            <span class="font-weight-bold text-dark">${t.name}</span>
                            <span class="ml-auto position-relative" id="badge-${t.id}"></span>
                        </button>
                    </div>
                    <div id="collapse-${t.id}" class="collapse${ti === 0 ? ' show' : ''}">
                        <div class="card-body p-0" style="background:#fdfdfd;">${menuHtml}</div>
                    </div>
                </div>`;
            }).join('');
            updateBadges();
        }

        function changeQty(tenantId, menuIdx, delta) {
            if (!cart[tenantId]) cart[tenantId] = {};

            const optSelect = document.getElementById(`opt-${tenantId}-${menuIdx}`);
            const selectedOpt = optSelect ? optSelect.value : '';

            if (!cart[tenantId][menuIdx]) {
                cart[tenantId][menuIdx] = {
                    qty: 0,
                    option: selectedOpt
                };
            }

            cart[tenantId][menuIdx].qty = Math.max(0, cart[tenantId][menuIdx].qty + delta);

            if (cart[tenantId][menuIdx].qty === 0) {
                delete cart[tenantId][menuIdx];
            }
            if (Object.keys(cart[tenantId]).length === 0) {
                delete cart[tenantId];
            }

            const span = document.getElementById(`qty-${tenantId}-${menuIdx}`);
            if (span) span.textContent = (cart[tenantId] && cart[tenantId][menuIdx]) ? cart[tenantId][menuIdx].qty : 0;
            updateBadges();
        }

        function updateCartOption(tenantId, menuIdx, value) {
            if (cart[tenantId] && cart[tenantId][menuIdx]) {
                cart[tenantId][menuIdx].option = value;
            }
        }

        function updateBadges() {
            tenants.forEach(t => {
                const el = document.getElementById('badge-' + t.id);
                if (!el) return;
                const count = cart[t.id] ? Object.values(cart[t.id]).reduce((s, v) => s + v.qty, 0) : 0;
                el.innerHTML = count > 0 ? `<span class="badge badge-success px-2 py-1">${count} item</span>` : '';
            });
        }

        function goToReview() {
            const hasItems = Object.keys(cart).length > 0;
            if (!hasItems) {
                alert('Silakan pilih minimal 1 makanan terlebih dahulu.');
                return;
            }
            goTo(3);
            let total = 0;
            let html = `<div class="mb-2" style="font-size:14px;color:#6b7280">Pemesan: <strong>${customer.name}</strong> | Tipe: <span class="badge badge-primary text-uppercase">${customer.type}</span></div><hr>`;

            Object.entries(cart).forEach(([tid, items]) => {
                const t = tenants.find(x => x.id == tid);
                html += `<div class="font-weight-bold mt-2 mb-1 text-dark" style="font-size:15px;">🏪 ${t.name}</div>`;
                Object.entries(items).forEach(([mi, itemData]) => {
                    const m = t.menus[mi];
                    const sub = m.price * itemData.qty;
                    total += sub;
                    const optionLabel = itemData.option ? ` <span class="text-muted small">(${itemData.option})</span>` : '';
                    html += `<div class="d-flex justify-content-between text-secondary pl-2" style="font-size:14px"><span>${m.menu_name}${optionLabel} x${itemData.qty}</span><span>Rp ${sub.toLocaleString('id-ID')}</span></div>`;
                });
            });
            html += `<hr><div class="d-flex justify-content-between font-weight-bold text-dark mt-2" style="font-size:16px;"><span>Total Bayar</span><span>Rp ${total.toLocaleString('id-ID')}</span></div>`;
            document.getElementById('review-content').innerHTML = html;
        }

        function goTo(step) {
            document.querySelectorAll('.step').forEach(s => s.classList.remove('active'));
            document.getElementById(step === 4 ? 'step-success' : 'step-' + step).classList.add('active');
            currentStep = step;
            updateProgress();
            if (step === 2) renderTenants();
        }

        function updateProgress() {
            for (let i = 1; i <= 3; i++) {
                const dot = document.getElementById('dot-' + i);
                if (dot) dot.className = 'progress-dot ' + (i <= currentStep ? 'active' : 'inactive');
            }
            for (let i = 1; i <= 2; i++) {
                const line = document.getElementById('line-' + i);
                if (line) line.className = 'prog-line ' + (i < currentStep ? 'active' : 'inactive');
            }
        }

        document.getElementById('customer-form').addEventListener('submit', function(e) {
            e.preventDefault();
            customer.name = document.getElementById('cust-name').value;
            customer.phone = document.getElementById('cust-phone').value;
            customer.type = document.querySelector('input[name="order_type"]:checked').value;
            goTo(2);
        });

        function submitOrder() {
            let total = 0;
            let hasItems = false;

            Object.entries(cart).forEach(([tid, items]) => {
                Object.entries(items).forEach(([mi, itemData]) => {
                    const t = tenants.find(x => x.id == tid);
                    const m = t.menus[mi];
                    total += (m.price * itemData.qty);
                    hasItems = true;
                });
            });

            if (!hasItems) {
                alert('Keranjang belanja Anda kosong.');
                return;
            }

            document.getElementById('qris-total-text').textContent = 'Rp ' + total.toLocaleString('id-ID');
            document.getElementById('qris-image-mock').src = `https://api.qrserver.com/v1/create-qr-code/?size=180x180&data=KANTIN-TOTAL-${total}`;

            document.querySelectorAll('.step').forEach(s => s.classList.remove('active'));
            const qrisStep = document.getElementById('step-qris-payment');
            qrisStep.classList.remove('d-none');
            qrisStep.classList.add('active');
        }

        function kembaliKeDetailCustomer() {
            const qrisStep = document.getElementById('step-qris-payment');
            qrisStep.classList.remove('active');
            qrisStep.classList.add('d-none');
            goTo(3);
        }

        // MODIFIKASI: Mengubah alur perpindahan halaman setelah sukses fetch DB
        async function submitOrderKeDatabase() {
            document.getElementById('qris-loading-spinner').classList.remove('d-none');
            document.getElementById('btn-confirm-paid').disabled = true;

            let allItems = [];
            let tenantNames = [];

            Object.entries(cart).forEach(([tid, items]) => {
                const t = tenants.find(x => x.id == tid);
                if (t) {
                    tenantNames.push(t.name);
                    Object.entries(items).forEach(([mi, itemData]) => {
                        const m = t.menus[mi];
                        if (m) {
                            allItems.push({
                                tenant_id: tid,
                                menu_id: m.id_menu,
                                name: m.menu_name,
                                qty: itemData.qty,
                                price: m.price,
                                remark: itemData.option
                            });
                        }
                    });
                }
            });

            const total = allItems.reduce((s, it) => s + (it.price * it.qty), 0);

            try {
                const response = await fetch('<?php echo site_url("ordered/store"); ?>', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        customer_name: customer.name,
                        customer_phone: customer.phone,
                        order_type: customer.type,
                        tenant_name: tenantNames.join(', '),
                        items_ordered: allItems,
                        total_price: total,
                        order_notes: document.getElementById('order-notes').value
                    })
                });

                // Trik Debugging: Ambil sebagai teks terlebih dahulu untuk menghindari crash JSON
                const rawText = await response.text();

                if (!rawText.trim()) {
                    throw new Error('Server mengembalikan respons kosong (Kemungkinan PHP Fatal Error/Crash Database).');
                }

                let result;
                try {
                    result = JSON.parse(rawText);
                } catch (e) {
                    throw new Error('Respons server bukan JSON valid. Isi respons: ' + rawText.substring(0, 200));
                }

                if (result.status === 'success') {
                    document.getElementById('qris-queue-num').textContent = result.queue_num;
                    document.getElementById('display-queue-num').textContent = result.queue_num;

                    const qrisStep = document.getElementById('step-qris-payment');
                    qrisStep.classList.remove('active');
                    qrisStep.classList.add('d-none');

                    const showQueueStep = document.getElementById('step-show-queue');
                    showQueueStep.classList.remove('d-none');
                    showQueueStep.classList.add('active');

                    lucide.createIcons();

                    cart = {};
                    updateBadges();
                } else {
                    throw new Error(result.message || 'Gagal menyimpan di database');
                }

            } catch (error) {
                alert('Gagal memproses transaksi:\n' + error.message);
                console.error(error);
            } finally {
                document.getElementById('qris-loading-spinner').classList.add('d-none');
                document.getElementById('btn-confirm-paid').disabled = false;
            }
        }

        // TAMBAHAN BARU: Fungsi memicu perpindahan dari info antrean menuju pemberitahuan sukses akhir
        function selesaikanPesanan() {
            const showQueueStep = document.getElementById('step-show-queue');
            showQueueStep.classList.remove('active');
            showQueueStep.classList.add('d-none');

            // Pindah ke pemberitahuan sukses akhir (Step 4)
            goTo(4);
        }

        function resetOrder() {
            customer = {};
            cart = {};
            document.getElementById('cust-name').value = '';
            document.getElementById('cust-phone').value = '';
            document.getElementById('order-notes').value = '';
            document.getElementById('type-dine').checked = true;
            goTo(1);
        }

        lucide.createIcons();
    </script>
</body>

</html>