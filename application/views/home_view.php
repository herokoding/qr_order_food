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
        <!-- Progress -->
        <div class="text-center mb-4" id="progress-bar">
            <span class="progress-dot active" id="dot-1">1</span> <span class="prog-line active" id="line-1"></span>
            <span class="progress-dot inactive" id="dot-2">2</span> <span class="prog-line inactive" id="line-2"></span>
            <span class="progress-dot inactive" id="dot-3">3</span>
        </div><!-- Step 1 -->
        <div class="step active" id="step-1">
            <h2 data-template-id="step1-title" class="canva-text font-weight-bold mb-3"
                style="color: rgb(17, 24, 39); font-weight: 700; font-style: normal; font-size: 20px;">Data Pemesan</h2>
            <form id="customer-form">
                <div class="form-group">
                    <label data-template-id="label-name" class="canva-text" for="cust-name"
                        style="color: rgb(55, 65, 81); font-weight: 400; font-style: normal; font-size: 16px;">Nama
                        Lengkap</label> <input id="cust-name" type="text" class="form-control" required="">
                </div>
                <div class="form-group">
                    <label data-template-id="label-phone" class="canva-text" for="cust-phone"
                        style="color: rgb(55, 65, 81); font-weight: 400; font-style: normal; font-size: 16px;">No.
                        Telepon</label> <input id="cust-phone" type="tel" class="form-control" required="">
                </div>
                <div class="form-group">
                    <label data-template-id="label-table" class="canva-text" for="cust-table"
                        style="color: rgb(55, 65, 81); font-weight: 400; font-style: normal; font-size: 16px;">Nomor
                        Meja</label> <input id="cust-table" type="text" class="form-control" required="">
                </div><button data-template-id="btn-next-1" type="submit"
                    class="canva-button btn btn-block btn-emerald py-2 mt-2"
                    style="background: rgb(5, 150, 105); color: rgb(255, 255, 255); font-weight: 600; font-style: normal; font-size: 16px;">Lanjut
                    Pilih Menu →</button>
            </form>
        </div><!-- Step 2: Multi Tenant & Menu -->
        <div class="step" id="step-2">
            <h2 data-template-id="step2-title" class="canva-text font-weight-bold mb-3"
                style="color: rgb(17, 24, 39); font-weight: 700; font-style: normal; font-size: 20px;">Pilih Tenant
                &amp; Menu</h2>
            <div id="tenant-accordion"></div>
            <div class="d-flex justify-content-between mt-4">
                <button type="button" class="btn btn-outline-secondary" onclick="goTo(1)"><i data-lucide="arrow-left"
                        style="width:14px;height:14px"></i> Kembali</button> <button data-template-id="btn-next-2"
                    type="button" onclick="goToReview()" class="canva-button btn btn-emerald px-4"
                    style="background: rgb(5, 150, 105); color: rgb(255, 255, 255); font-weight: 600; font-style: normal; font-size: 16px;">Lihat
                    Pesanan →</button>
            </div>
        </div><!-- Step 3: Review -->
        <div class="step" id="step-3">
            <h2 data-template-id="step3-title" class="canva-text font-weight-bold mb-3"
                style="color: rgb(17, 24, 39); font-weight: 700; font-style: normal; font-size: 20px;">Review Pesanan
            </h2>
            <div id="review-content" class="border rounded p-3 mb-3"></div>
            <div class="form-group">
                <label data-template-id="label-notes" class="canva-text" for="order-notes"
                    style="color: rgb(55, 65, 81); font-weight: 400; font-style: normal; font-size: 16px;">Catatan
                    (opsional)</label> <textarea id="order-notes" class="form-control" rows="2"></textarea>
            </div>
            <div class="d-flex gap-2 mt-3" style="gap:12px">
                <button type="button" class="btn btn-outline-secondary flex-fill" onclick="goTo(2)">Kembali</button>
                <button data-template-id="btn-submit" type="button" onclick="submitOrder()"
                    class="canva-button btn btn-emerald flex-fill"
                    style="background: rgb(5, 150, 105); color: rgb(255, 255, 255); font-weight: 700; font-style: normal; font-size: 16px;">Kirim
                    Pesanan ✓</button>
            </div>
            <div id="submit-loading" class="text-center mt-3 d-none" style="color:#059669;font-weight:600">
                Mengirim pesanan...
            </div>
            <div id="submit-error" class="text-center mt-3 d-none text-danger font-weight-bold"></div>
        </div><!-- Success -->
        <div class="step" id="step-success">
            <div class="text-center py-5">
                <div class="mx-auto mb-3 d-flex align-items-center justify-content-center"
                    style="width:64px;height:64px;background:#d1fae5;border-radius:50%">
                    <i data-lucide="check" style="width:32px;height:32px;color:#059669"></i>
                </div>
                <h2 data-template-id="success-title" class="canva-text font-weight-bold mb-2"
                    style="color: rgb(5, 150, 105); font-weight: 700; font-style: normal; font-size: 24px;">Pesanan
                    Terkirim!</h2>
                <p data-template-id="success-desc" class="canva-text text-muted mb-4"
                    style="color: rgb(107, 114, 128); font-weight: 400; font-style: normal; font-size: 16px;">Pesanan
                    Anda sedang diproses. Silakan tunggu di meja Anda.</p><button data-template-id="btn-new-order"
                    type="button" onclick="resetOrder()" class="canva-button btn btn-emerald px-4 py-2"
                    style="background: rgb(5, 150, 105); color: rgb(255, 255, 255); font-weight: 600; font-style: normal; font-size: 16px;">Pesan
                    Lagi</button>
            </div>
        </div>
    </main>
    <script>
        const tenants = [{
                id: 'ayam-geprek',
                name: 'Ayam Geprek Mantap',
                emoji: '🍗',
                menu: [{
                    name: 'Geprek Original',
                    price: 18000
                }, {
                    name: 'Geprek Mozarella',
                    price: 25000
                }, {
                    name: 'Nasi Putih',
                    price: 5000
                }, {
                    name: 'Es Teh Manis',
                    price: 5000
                }]
            },
            {
                id: 'mie-jago',
                name: 'Mie Jago Nusantara',
                emoji: '🍜',
                menu: [{
                    name: 'Mie Goreng Spesial',
                    price: 20000
                }, {
                    name: 'Mie Kuah Pedas',
                    price: 20000
                }, {
                    name: 'Pangsit Goreng',
                    price: 12000
                }, {
                    name: 'Es Jeruk',
                    price: 7000
                }]
            },
            {
                id: 'sate-kambing',
                name: 'Sate Kambing Pak Jo',
                emoji: '🥩',
                menu: [{
                    name: 'Sate Kambing (10 tusuk)',
                    price: 35000
                }, {
                    name: 'Sate Ayam (10 tusuk)',
                    price: 25000
                }, {
                    name: 'Lontong',
                    price: 5000
                }, {
                    name: 'Es Kelapa Muda',
                    price: 10000
                }]
            },
            {
                id: 'juice-bar',
                name: 'Fresh Juice Bar',
                emoji: '🥤',
                menu: [{
                    name: 'Jus Alpukat',
                    price: 15000
                }, {
                    name: 'Jus Mangga',
                    price: 12000
                }, {
                    name: 'Smoothie Bowl',
                    price: 28000
                }, {
                    name: 'Es Campur',
                    price: 15000
                }]
            }
        ];

        let currentStep = 1;
        let customer = {};
        // cart: { tenantId: { menuIndex: qty } }
        let cart = {};
        let orders = [];

        function renderTenants() {
            const el = document.getElementById('tenant-accordion');
            el.innerHTML = tenants.map((t, ti) => {
                const menuHtml = t.menu.map((m, mi) => `
                <div class="menu-item-row">
                    <div><div class="font-weight-bold" style="font-size:14px">${m.name}</div><div style="font-size:13px;color:#059669;font-weight:600">Rp ${m.price.toLocaleString('id-ID')}</div></div>
                    <div class="d-flex align-items-center" style="gap:8px">
                        <button type="button" class="qty-btn" onclick="changeQty('${t.id}',${mi},-1)">−</button>
                        <span id="qty-${t.id}-${mi}" style="width:24px;text-align:center;font-weight:600">${(cart[t.id] && cart[t.id][mi]) || 0}</span>
                        <button type="button" class="qty-btn" onclick="changeQty('${t.id}',${mi},1)">+</button>
                    </div>
                </div>
            `).join('');
                return `
                <div class="card mb-2">
                    <div class="card-header p-0">
                        <button class="btn btn-block text-left p-3 d-flex align-items-center" style="gap:10px" type="button" data-toggle="collapse" data-target="#collapse-${t.id}">
                            <span style="font-size:24px">${t.emoji}</span>
                            <span class="font-weight-bold">${t.name}</span>
                            <span class="ml-auto position-relative" id="badge-${t.id}"></span>
                        </button>
                    </div>
                    <div id="collapse-${t.id}" class="collapse${ti === 0 ? ' show' : ''}">
                        <div class="card-body p-3">${menuHtml}</div>
                    </div>
                </div>`;
            }).join('');
            updateBadges();
        }

        function changeQty(tenantId, menuIdx, delta) {
            if (!cart[tenantId]) cart[tenantId] = {};
            cart[tenantId][menuIdx] = Math.max(0, (cart[tenantId][menuIdx] || 0) + delta);
            if (cart[tenantId][menuIdx] === 0) delete cart[tenantId][menuIdx];
            if (Object.keys(cart[tenantId]).length === 0) delete cart[tenantId];
            const span = document.getElementById(`qty-${tenantId}-${menuIdx}`);
            if (span) span.textContent = (cart[tenantId] && cart[tenantId][menuIdx]) || 0;
            updateBadges();
        }

        function updateBadges() {
            tenants.forEach(t => {
                const el = document.getElementById('badge-' + t.id);
                if (!el) return;
                const count = cart[t.id] ? Object.values(cart[t.id]).reduce((s, v) => s + v, 0) : 0;
                el.innerHTML = count > 0 ? `<span class="badge badge-success">${count} item</span>` : '';
            });
        }

        function goToReview() {
            const hasItems = Object.keys(cart).length > 0;
            if (!hasItems) return;
            goTo(3);
            let total = 0;
            let html = `<div class="mb-2" style="font-size:14px;color:#6b7280">Pemesan: <strong>${customer.name}</strong> | Meja: <strong>${customer.table}</strong></div><hr>`;
            Object.entries(cart).forEach(([tid, items]) => {
                const t = tenants.find(x => x.id === tid);
                html += `<div class="font-weight-bold mt-2 mb-1">${t.emoji} ${t.name}</div>`;
                Object.entries(items).forEach(([mi, qty]) => {
                    const m = t.menu[mi];
                    const sub = m.price * qty;
                    total += sub;
                    html += `<div class="d-flex justify-content-between" style="font-size:14px"><span>${m.name} x${qty}</span><span>Rp ${sub.toLocaleString('id-ID')}</span></div>`;
                });
            });
            html += `<hr><div class="d-flex justify-content-between font-weight-bold mt-2"><span>Total</span><span>Rp ${total.toLocaleString('id-ID')}</span></div>`;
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
                dot.className = 'progress-dot ' + (i <= currentStep ? 'active' : 'inactive');
            }
            for (let i = 1; i <= 2; i++) {
                const line = document.getElementById('line-' + i);
                line.className = 'prog-line ' + (i < currentStep ? 'active' : 'inactive');
            }
        }

        document.getElementById('customer-form').addEventListener('submit', function(e) {
            e.preventDefault();
            customer.name = document.getElementById('cust-name').value;
            customer.phone = document.getElementById('cust-phone').value;
            customer.table = document.getElementById('cust-table').value;
            goTo(2);
        });

        async function submitOrder() {
            if (orders.length >= 999) {
                document.getElementById('submit-error').textContent = 'Batas pesanan tercapai (999).';
                document.getElementById('submit-error').classList.remove('d-none');
                return;
            }
            document.getElementById('submit-loading').classList.remove('d-none');
            document.getElementById('submit-error').classList.add('d-none');

            // Build items and tenant names
            let allItems = [];
            let tenantNames = [];
            Object.entries(cart).forEach(([tid, items]) => {
                const t = tenants.find(x => x.id === tid);
                tenantNames.push(t.name);
                Object.entries(items).forEach(([mi, qty]) => {
                    allItems.push({
                        tenant: t.name,
                        name: t.menu[mi].name,
                        qty,
                        price: t.menu[mi].price
                    });
                });
            });
            const total = allItems.reduce((s, it) => s + it.price * it.qty, 0);

            // --- GANTI BAGIAN WINDOW.DATASDK.CREATE DENGAN FETCH PHP ---
            try {
                const response = await fetch('<?php echo base_url("pesanan/simpan"); ?>', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        customer_name: customer.name,
                        customer_phone: customer.phone,
                        customer_table: customer.table,
                        tenant_name: tenantNames.join(', '),
                        items_ordered: JSON.stringify(allItems),
                        total_price: total,
                        order_notes: document.getElementById('order-notes').value,
                        order_time: new Date().toISOString(),
                        status: 'pending'
                    })
                });

                const result = await response.json();

                document.getElementById('submit-loading').classList.add('d-none');

                // Sesuaikan dengan respon dari controller PHP kamu (misal: sukses bernilai true)
                if (result.status === 'success' || result.isOk) {
                    goTo(4);
                } else {
                    throw new Error('Gagal menyimpan di database');
                }

            } catch (error) {
                document.getElementById('submit-loading').classList.add('d-none');
                document.getElementById('submit-error').textContent = 'Gagal mengirim pesanan. Coba lagi.';
                document.getElementById('submit-error').classList.remove('d-none');
            }
        }

        function resetOrder() {
            customer = {};
            cart = {};
            document.getElementById('cust-name').value = '';
            document.getElementById('cust-phone').value = '';
            document.getElementById('cust-table').value = '';
            document.getElementById('order-notes').value = '';
            goTo(1);
        }

        const dataHandler = {
            onDataChanged(data) {
                orders = data;
            }
        };
        // window.dataSdk.init(dataHandler);
        lucide.createIcons();
    </script>
    <script>
        (function() {
            function c() {
                var b = a.contentDocument || a.contentWindow.document;
                if (b) {
                    var d = b.createElement('script');
                    d.innerHTML = "window.__CF$cv$params={r:'a131ba6690ceb573',t:'MTc4MjcwMjUyMS4wMDAwMDA='};var a=document.createElement('script');a.nonce='';a.src='/cdn-cgi/challenge-platform/scripts/jsd/main.js';document.getElementsByTagName('head')[0].appendChild(a);";
                    b.getElementsByTagName('head')[0].appendChild(d)
                }
            }
            if (document.body) {
                var a = document.createElement('iframe');
                a.height = 1;
                a.width = 1;
                a.style.position = 'absolute';
                a.style.top = 0;
                a.style.left = 0;
                a.style.border = 'none';
                a.style.visibility = 'hidden';
                document.body.appendChild(a);
                if ('loading' !== document.readyState) c();
                else if (window.addEventListener) document.addEventListener('DOMContentLoaded', c);
                else {
                    var e = document.onreadystatechange || function() {};
                    document.onreadystatechange = function(b) {
                        e(b);
                        'loading' !== document.readyState && (document.onreadystatechange = e, c())
                    }
                }
            }
        })();
    </script>
</body>

</html>