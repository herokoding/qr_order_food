<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Cetak Struk Pembelian</title>
    <style>
        body {
            font-family: 'Courier New', Courier, monospace;
            font-size: 12px;
            color: #000;
            background: #fff;
            margin: 0;
            padding: 10px;
            width: 260px;
            /* Ukuran standar printer thermal 58mm */
        }

        .text-center {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

        .bold {
            font-weight: bold;
        }

        .line {
            border-top: 1px dashed #000;
            margin: 5px 0;
        }

        .h4 {
            font-size: 16px;
            margin: 5px 0;
        }

        .h1 {
            font-size: 26px;
            margin: 5px 0;
            font-family: Arial, sans-serif;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        table td {
            vertical-align: top;
            font-size: 12px;
        }
    </style>
</head>

<body>
    <div class="text-center">
        <span class="bold text-uppercase" style="font-size: 14px;"><?= $order['tenant_name']; ?></span><br>
        <span class="small">Kantin Digital Sekolah</span>
        <div class="line"></div>
        <span class="small">NOMOR ANTRIAN</span>
        <h1 class="h1 bold"><?= $order['queue_num']; ?></h1>
        <div class="line"></div>
    </div>

    <table>
        <tr>
            <td>Waktu:</td>
            <td class="text-right"><?= date('d/m/Y H:i', strtotime($order['created_at'])); ?></td>
        </tr>
        <tr>
            <td>Nama :</td>
            <td class="text-right"><?= $order['order_name']; ?></td>
        </tr>
        <tr>
            <td>Tipe :</td>
            <td class="text-right text-uppercase"><?= $order['order_type']; ?></td>
        </tr>
    </table>

    <div class="line"></div>
    <span class="bold">DETAIL PESANAN</span>
    <div class="line"></div>

    <table>
        <?php foreach ($order['items'] as $item): ?>
            <tr>
                <td colspan="2">
                    <?= $item['menu_name']; ?>
                    <?= $item['order_remark'] ? "<br><small>({$item['order_remark']})</small>" : ''; ?>
                </td>
            </tr>
            <tr>
                <td>&nbsp;&nbsp;<?= $item['qty']; ?> x Rp <?= number_format($item['price'], 0, ',', '.'); ?></td>
                <td class="text-right">Rp <?= number_format($item['price'] * $item['qty'], 0, ',', '.'); ?></td>
            </tr>
        <?php endforeach; ?>
    </table>

    <div class="line"></div>
    <table>
        <tr class="bold">
            <td>TOTAL BAYAR:</td>
            <td class="text-right">Rp <?= number_format($order['total_price'], 0, ',', '.'); ?></td>
        </tr>
    </table>
    <div class="line"></div>

    <div class="text-center small" style="margin-top: 15px;">
        STATUS: LUNAS (QRIS)<br>
        Terima Kasih atas Kunjungan Anda!<br>
        Selamat Menikmati Hidangan
    </div>

    <script>
        window.onload = function() {
            window.print();
        }
    </script>
</body>

</html>