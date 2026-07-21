<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Laporan Transaksi (<?= $start_date ?> - <?= $end_date ?>)</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <style>
        body {
            font-size: 12px;
        }

        @media print {
            .no-print {
                display: none;
            }
        }
    </style>
</head>

<body class="p-4" onload="window.print()">
    <div class="no-print mb-3">
        <button onclick="window.print()" class="btn btn-primary btn-sm">Cetak / Save PDF</button>
        <button onclick="window.close()" class="btn btn-secondary btn-sm">Tutup</button>
    </div>

    <h4 class="font-weight-bold mb-1">LAPORAN TRANSAKSI</h4>
    <p class="text-muted mb-4">Periode: <?= date('d M Y', strtotime($start_date)); ?> s.d. <?= date('d M Y', strtotime($end_date)); ?></p>

    <table class="table table-bordered table-sm">
        <thead class="thead-light">
            <tr>
                <th>No</th>
                <th>Waktu</th>
                <th>Antrean</th>
                <th>Pelanggan</th>
                <th>Detail Belanja</th>
                <th>Total</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1;
            foreach ($history as $row): ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= date('d/m/Y H:i', strtotime($row['created_at'])); ?></td>
                    <td><?= $row['queue_num']; ?></td>
                    <td><?= $row['order_name']; ?> (<?= strtoupper($row['order_type']); ?>)</td>
                    <td>
                        <?php foreach ($row['items'] as $item): ?>
                            <?= $item['qty']; ?>x <?= $item['menu_name']; ?><br>
                        <?php endforeach; ?>
                    </td>
                    <td>Rp <?= number_format($row['total_price'], 0, ',', '.'); ?></td>
                    <td><?= ($row['order_status'] == 'done' || $row['order_status'] == 'completed') ? 'Sukses' : 'Batal'; ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>

</html>