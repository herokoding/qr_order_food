<main role="main" class="main-content">
    <div class="container-fluid py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h3 mb-0 text-gray-800 font-weight-bold"><?= $title; ?></h1>
            <div class="btn-group" role="group">
                <a href="<?= base_url('tenant/orders/export_excel?start_date=' . $start_date . '&end_date=' . $end_date); ?>"
                    class="btn btn-success btn-sm font-weight-bold shadow-sm">
                    <i class="fe fe-file-text mr-1"></i> Download Excel
                </a>
                <a href="<?= base_url('tenant/orders/export_pdf?start_date=' . $start_date . '&end_date=' . $end_date); ?>"
                    target="_blank"
                    class="btn btn-danger btn-sm font-weight-bold shadow-sm ml-2">
                    <i class="fe fe-file mr-1"></i> Download PDF
                </a>
            </div>
        </div>

        <div class="row mb-4">
            <div class="col-md-4 mb-3">
                <div class="card border-left-success shadow h-100 py-2 bg-white">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-success text-uppercase mb-1">💰 Total Pendapatan Kotor</div>
                                <div class="h4 mb-0 font-weight-bold text-gray-800">Rp <?= number_format($total_omset, 0, ',', '.'); ?></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-3">
                <div class="card border-left-primary shadow h-100 py-2 bg-white">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">✅ Pesanan Berhasil</div>
                                <div class="h4 mb-0 font-weight-bold text-gray-800"><?= $count_sukses; ?> Transaksi</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-3">
                <div class="card border-left-danger shadow h-100 py-2 bg-white">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">❌ Dibatalkan / Diarsipkan</div>
                                <div class="h4 mb-0 font-weight-bold text-gray-800"><?= $count_cancel; ?> Transaksi</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card shadow mb-4 bg-white">
            <div class="card-body">
                <form method="GET" action="<?= base_url('tenant/orders/history'); ?>" class="form-inline">
                    <div class="form-group mb-2 mr-3">
                        <label class="mr-2 font-weight-bold small text-muted">Dari Tanggal:</label>
                        <input type="date" name="start_date" class="form-control form-control-sm" value="<?= $start_date; ?>">
                    </div>
                    <div class="form-group mb-2 mr-3">
                        <label class="mr-2 font-weight-bold small text-muted">Sampai Tanggal:</label>
                        <input type="date" name="end_date" class="form-control form-control-sm" value="<?= $end_date; ?>">
                    </div>
                    <button type="submit" class="btn btn-primary btn-sm mb-2 px-3 font-weight-bold">
                        <i class="fe fe-search"></i> Filter Laporan
                    </button>
                    <a href="<?= base_url('tenant/orders/history'); ?>" class="btn btn-light btn-sm mb-2 ml-2 text-muted border">Reset</a>
                </form>
            </div>
        </div>

        <div class="card shadow mb-4 bg-white">
            <div class="card-header bg-white py-3">
                <h6 class="m-0 font-weight-bold text-dark">📋 Daftar Transaksi Masuk</h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0 align-middle">
                        <thead class="bg-light text-muted small text-uppercase">
                            <tr>
                                <th class="pl-4">Waktu</th>
                                <th>Antrean</th>
                                <th>Pelanggan</th>
                                <th>Detail Belanja</th>
                                <th class="text-right">Total Harga</th>
                                <th class="text-center pr-4">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($history)): ?>
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-5">Tidak ada riwayat transaksi pada rentang tanggal ini.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($history as $row): ?>
                                    <tr>
                                        <td class="pl-4 font-weight-bold text-dark small">
                                            <?= date('d M Y', strtotime($row['created_at'])); ?><br>
                                            <span class="text-muted font-weight-normal"><?= date('H:i', strtotime($row['created_at'])); ?> WIB</span>
                                        </td>
                                        <td class="font-weight-bold text-primary h5 mb-0"><?= $row['queue_num']; ?></td>
                                        <td>
                                            <span class="font-weight-bold text-dark d-block"><?= $row['order_name']; ?></span>
                                            <small class="text-muted text-uppercase badge badge-light p-1"><?= $row['order_type']; ?></small>
                                        </td>
                                        <td>
                                            <ul class="list-unstyled mb-0 small pl-0">
                                                <?php foreach ($row['items'] as $item): ?>
                                                    <li>
                                                        <strong><?= $item['qty']; ?>x</strong> <?= $item['menu_name']; ?>
                                                        <?= $item['order_remark'] ? "<span class='text-muted'>({$item['order_remark']})</span>" : ''; ?>
                                                    </li>
                                                <?php endforeach; ?>
                                            </ul>
                                        </td>
                                        <td class="text-right font-weight-bold text-dark">Rp <?= number_format($row['total_price'], 0, ',', '.'); ?></td>
                                        <td class="text-center pr-4">
                                            <?php if ($row['order_status'] == 'done' || $row['order_status'] == 'completed'): ?>
                                                <span class="badge badge-success px-2 py-1 font-weight-bold text-uppercase" style="background:#d1fae5; color:#065f46;">Sukses</span>
                                            <?php else: ?>
                                                <span class="badge badge-danger px-2 py-1 font-weight-bold text-uppercase" style="background:#fee2e2; color:#991b1b;">Batal</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</main>