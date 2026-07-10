<main role="main" class="main-content">
    <div class="container-fluid">
        <div class="row align-items-center mb-3">
            <div class="col">
                <h2 class="page-title"><?= $title ?></h2>
                <p class="text-muted">Pantau dan kelola pesanan masuk kantin secara real-time (SSE).</p>
            </div>
            <div class="col-auto">
                <span id="connection-status" class="badge badge-warning p-2">
                    <i class="fe fe-refresh-cw fe-spin"></i> Menghubungkan Real-time...
                </span>
            </div>
        </div>

        <div id="realtime-alert" class="alert alert-success alert-dismissible fade d-none" style="background:#d1fae5; color:#065f46; border-left: 5px solid #059669;" role="alert">
            <h5 class="alert-heading font-weight-bold mb-1"><i class="fe fe-bell"></i> ADA PESANAN BARU MASUK!</h5>
            <p class="mb-0">Daftar antrian otomatis diperbarui oleh sistem stream.</p>
        </div>

        <div class="row">
            <div class="col-md-4">
                <div class="card shadow mb-4" style="border-top: 4px solid #dc3545;">
                    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                        <h5 class="font-weight-bold text-danger mb-0">🔥 PESANAN BARU</h5>
                        <span class="badge badge-danger" id="count-pending">0</span>
                    </div>
                    <div class="card-body bg-light" id="container-pending" style="max-height: 70vh; overflow-y: auto; min-height: 200px;"></div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card shadow mb-4" style="border-top: 4px solid #007bff;">
                    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                        <h5 class="font-weight-bold text-primary mb-0">🍳 SEDANG DIPROSES</h5>
                        <span class="badge badge-primary" id="count-process">0</span>
                    </div>
                    <div class="card-body bg-light" id="container-process" style="max-height: 70vh; overflow-y: auto; min-height: 200px;"></div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card shadow mb-4" style="border-top: 4px solid #28a745;">
                    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                        <h5 class="font-weight-bold text-success mb-0">📢 SIAP DIAMBIL</h5>
                        <span class="badge badge-success" id="count-done">0</span>
                    </div>
                    <div class="card-body bg-light" id="container-done" style="max-height: 70vh; overflow-y: auto; min-height: 200px;"></div>
                </div>
            </div>
        </div>
    </div>
</main>

<iframe id="receipt-print-frame" style="display: none; width: 0; height: 0; border: none;"></iframe>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const TENANT_ID = "<?= $this->session->userdata('tenant_id'); ?>";
        const AJAX_URL = "<?= base_url('tenant/orders/get_orders_ajax'); ?>";
        const STATUS_URL = "<?= base_url('tenant/orders/update_status/'); ?>";

        let lastSeenSubOrderId = 0;
        let isPollingActive = true; // Flag pengaman agar polling mati saat pindah halaman

        // Ambil semua elemen DOM utama
        const containerPending = document.getElementById('container-pending');
        const containerProcess = document.getElementById('container-process');
        const containerDone = document.getElementById('container-done');

        const countPending = document.getElementById('count-pending');
        const countProcess = document.getElementById('count-process');
        const countDone = document.getElementById('count-done');

        const connectionStatus = document.getElementById('connection-status');
        const realtimeAlert = document.getElementById('realtime-alert');

        // 1. FUNGSI AMBIL DATA UTAMA (AJAX FETCH)
        function fetchOrdersData() {
            fetch(AJAX_URL)
                .then(response => response.json())
                .then(response => {
                    if (response.status) {
                        renderOrderCards(response.data);
                    }
                })
                .catch(error => console.error('Gagal mengambil data pesanan:', error));
        }

        // 2. FUNGSI RENDER KARTU PESANAN (3 KOLOM)
        function renderOrderCards(orders) {
            // Bersihkan isi container lama
            containerPending.innerHTML = '';
            containerProcess.innerHTML = '';
            containerDone.innerHTML = '';

            let pCount = 0;
            let prCount = 0;
            let dCount = 0;
            let pendingHtml = '';
            let processHtml = '';
            let doneHtml = '';

            if (!orders || orders.length === 0) {
                containerPending.innerHTML = '<p class="text-center text-muted my-4">Kosong</p>';
                containerProcess.innerHTML = '<p class="text-center text-muted my-4">Kosong</p>';
                containerDone.innerHTML = '<p class="text-center text-muted my-4">Kosong</p>';
                countPending.textContent = '0';
                countProcess.textContent = '0';
                countDone.textContent = '0';
                return;
            }

            orders.forEach(order => {
                // Rekam ID terbesar untuk membatasi request Long Polling pesanan baru
                if (parseInt(order.id_sub_order) > lastSeenSubOrderId) {
                    lastSeenSubOrderId = parseInt(order.id_sub_order);
                }

                // Susun baris item menu makanan
                let itemsHtml = '';
                order.items.forEach(item => {
                    let opt = item.order_remark ? ` <span class="badge badge-secondary">(${item.order_remark})</span>` : '';
                    itemsHtml += `<li class="mb-1" style="font-size: 14px;"><strong>${item.qty}x</strong> ${item.menu_name} ${opt}</li>`;
                });

                // Penentuan tombol aksi berdasarkan status nota jualan
                let btnAction = '';
                if (order.order_status === 'pending') {
                    pCount++;
                    btnAction = `
                        <a href="${STATUS_URL}${order.id_sub_order}/on_process" class="btn btn-primary btn-block font-weight-bold">
                            <i class="fe fe-play"></i> Terima & Masak
                        </a>
                        <a href="${STATUS_URL}${order.id_sub_order}/canceled" class="btn btn-link btn-sm btn-block text-danger mt-1" onclick="return confirm('Tolak pesanan ini?')">
                            Tolak Pesanan
                        </a>
                    `;
                } else if (order.order_status === 'on process') {
                    prCount++;
                    btnAction = `
                        <a href="${STATUS_URL}${order.id_sub_order}/done" class="btn btn-success btn-block font-weight-bold" style="background:#059669; border-color:#059669;">
                            <i class="fe fe-check-circle"></i> Selesai & Panggil
                        </a>
                    `;
                } else if (order.order_status === 'done') {
                    dCount++;
                    btnAction = `
                        <button type="button" class="btn btn-warning btn-block font-weight-bold text-dark mb-1" onclick="suaraPanggilAntrian('${order.queue_num}', '${order.order_name}')">
                            <i class="fe fe-volume-2"></i> Panggil Suara
                        </button>
                        <button type="button" class="btn btn-success btn-block font-weight-bold mb-1" onclick="prosesCetakDanArsip('${order.id_sub_order}')" style="background:#059669; border-color:#059669;">
            <i class="fe fe-printer"></i> Serahkan &amp; Cetak
        </button>
                        <a href="${STATUS_URL}${order.id_sub_order}/canceled" class="btn btn-link btn-sm btn-block text-muted" onclick="return confirm('Arsipkan kartu pesanan ini dari layar?')">
                            Arsipkan dari Layar
                        </a>
                    `;
                }

                const badgeType = order.order_type === 'dine in' ? 'badge-info' : 'badge-warning';

                const cardHtml = `
                    <div class="card mb-3 border-0 shadow-sm">
                        <div class="card-body p-3">
                            <div class="d-flex justify-content-between align-items-center border-bottom pb-2 mb-2">
                                <div><span class="badge ${badgeType} text-uppercase font-weight-bold p-1">${order.order_type}</span></div>
                                <h4 class="font-weight-bold text-dark mb-0" style="font-size:22px;">${order.queue_num}</h4>
                            </div>
                            <div class="mb-2">
                                <div class="text-dark font-weight-bold" style="font-size:15px;">Pelanggan: ${order.order_name}</div>
                                ${order.order_notes ? `<div class="text-muted bg-white p-2 rounded border small mt-1 font-italic"><strong>Catatan:</strong> "${order.order_notes}"</div>` : ''}
                            </div>
                            <div class="bg-white rounded p-2 border mb-3">
                                <ul class="list-unstyled mb-0 pl-1">${itemsHtml}</ul>
                            </div>
                            ${btnAction}
                        </div>
                    </div>`;

                if (order.order_status === 'pending') pendingHtml += cardHtml;
                else if (order.order_status === 'on process') processHtml += cardHtml;
                else if (order.order_status === 'done') doneHtml += cardHtml;
            });

            // Suntikkan tumpukan HTML ke container masing-masing
            containerPending.innerHTML = pendingHtml || '<p class="text-center text-muted my-4">Tidak ada pesanan baru.</p>';
            containerProcess.innerHTML = processHtml || '<p class="text-center text-muted my-4">Tidak ada pesanan yang sedang dimasak.</p>';
            containerDone.innerHTML = doneHtml || '<p class="text-center text-muted my-4">Tidak ada pesanan siap diambil.</p>';

            // Update counter angka di atas header
            countPending.textContent = pCount;
            countProcess.textContent = prCount;
            countDone.textContent = dCount;
        }

        // Jalankan pemanggilan data awal saat monitor dibuka
        fetchOrdersData();


        // 3. FUNGSI REAL-TIME LONG POLLING (MENDETEKSI PESANAN MASUK BARU)
        function startLongPolling() {
            // Putus loop jika user mendeteksi aktivitas pindah menu/logout
            if (!isPollingActive) return;

            const pollingUrl = `<?= base_url('tenant/orders_stream'); ?>?last_id=${lastSeenSubOrderId}`;

            fetch(pollingUrl)
                .then(response => response.json())
                .then(response => {
                    if (response.status && response.new_data) {
                        // Jika ada transaksi baru dari pembeli masuk ke database
                        response.orders.forEach(order => {
                            if (parseInt(order.id_sub_order) > lastSeenSubOrderId) {
                                lastSeenSubOrderId = parseInt(order.id_sub_order);
                            }
                        });

                        // Munculkan floating alert sukses
                        if (realtimeAlert) {
                            realtimeAlert.classList.remove('d-none');
                            realtimeAlert.classList.add('show');
                        }

                        // Bunyikan bel ting-tung masuk antrian
                        const audio = new Audio('<?= base_url("assets/sounds/notification.mp3"); ?>');
                        audio.play().catch(err => console.log("Audio otomatis diblokir browser:", err));

                        // Refresh total visual dashboard monitor
                        fetchOrdersData();

                        // Sembunyikan kembali banner alert setelah 5 detik
                        setTimeout(() => {
                            if (realtimeAlert) {
                                realtimeAlert.classList.remove('show');
                                realtimeAlert.classList.add('d-none');
                            }
                        }, 5000);
                    }

                    // RECURSIVE LOOP: Panggil kembali dirinya sendiri untuk terus mendengarkan database
                    setTimeout(startLongPolling, 1000);
                })
                .catch(error => {
                    console.error('Polling mengalami gangguan, mencoba lagi dalam 5 detik...', error);
                    setTimeout(startLongPolling, 5000); // Jeda pengaman jika server local Laragon overload
                });
        }

        // Aktifkan sistem pemantauan Long Polling
        startLongPolling();

        // Nyalakan indikator visual aktif di pojok kanan atas layar
        if (connectionStatus) {
            connectionStatus.className = 'badge badge-success p-2';
            connectionStatus.innerHTML = '<i class="fe fe-radio"></i> Sistem Real-time Aktif';
        }

        // Hentikan background loop secara paksa saat user menekan logout/pindah menu
        window.addEventListener('beforeunload', function() {
            isPollingActive = false;
        });
    });

    // 4. FUNGSI PANGGIL SUARA ELEKTRONIK (DI LUAR DOM CONTENT LOADED AGAR BISA DIAKSES OLEH TOMBOL HTML)
    function suaraPanggilAntrian(queueNum, customerName) {
        const audio = new Audio('<?= base_url("assets/sounds/notification.mp3"); ?>');
        audio.play().then(() => {
            setTimeout(() => {
                const kalimat = `Nomor antrean ${queueNum.replace('-', ' ')}, atas nama ${customerName}. Pesanan Kopi Kenangan Anda telah siap. Silakan diambil.`;

                const ucapan = new SpeechSynthesisUtterance(kalimat);
                ucapan.lang = 'id-ID';
                ucapan.rate = 0.85;
                ucapan.pitch = 1.0;

                window.speechSynthesis.speak(ucapan);
            }, 1200);
        }).catch(err => console.log("Gagal memutar panggilan suara:", err));
    }

    // FUNGSI GABUNGAN: LOAD STRUK KE IFRAME + AJAX UPDATE STATUS KE DB
    function prosesCetakDanArsip(idSubOrder) {
        const URL_CETAK = "<?= base_url('tenant/orders/print_receipt/'); ?>" + idSubOrder;
        const URL_STATUS_AJAX = "<?= base_url('tenant/orders/update_status_ajax/'); ?>" + idSubOrder + "/canceled";

        // 1. Suntikkan URL Nota ke Iframe Tersembunyi (Printer Thermal Otomatis Berbunyi/Mencetak)
        const printFrame = document.getElementById('receipt-print-frame');
        if (printFrame) {
            printFrame.src = URL_CETAK;
        }

        // 2. Tembak AJAX ke backend untuk mengubah status menjadi 'canceled' (Arsip) agar hilang dari monitor dapur
        fetch(URL_STATUS_AJAX)
            .then(res => res.json())
            .then(result => {
                if (result.status) {
                    // Berhasil diarsip, panggil ulang data visual agar kartu langsung hilang lembut tanpa reload halaman
                    console.log('Pesanan sukses diarsipkan dari monitor.');
                    // Trigger fetch data murni harian
                    if (typeof fetchOrdersData === 'function') {
                        fetchOrdersData();
                    } else {
                        // Jaga-jaga jika fungsinya berada di scope private DOMContentLoaded, reload instan local state
                        location.reload();
                    }
                } else {
                    alert('Gagal mengarsipkan status pesanan: ' + result.message);
                }
            })
            .catch(err => console.error('Gagal memproses arsip nota:', err));
    }
</script>