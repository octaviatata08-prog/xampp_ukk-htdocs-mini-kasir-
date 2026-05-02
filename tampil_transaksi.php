<?php
include "koneksi.php"; // WAJIB ada

function rupiah($angka) {
    return "Rp " . number_format($angka, 0, ',', '.');
}

// query data
$data = mysqli_query($conn, "SELECT * FROM transaksi");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Transaksi</title>
    <style>
        body {
            font-family: Arial;
            background: linear-gradient(135deg,#36d1dc,#5b86e5);
            margin: 0;
        }

        .container {
            width: 500px;
            margin: 60px auto;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }

        h2 {
            text-align: center;
        }

        .item {
            padding: 10px;
            margin: 8px 0;
            background: #f1f1f1;
            border-radius: 6px;
        }

        .empty {
            text-align: center;
            color: gray;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="card">
        <h2>📊 Data Transaksi</h2>

        <?php if (mysqli_num_rows($data) > 0) { ?>
            <?php while ($d = mysqli_fetch_array($data)) { ?>
                <div class="item">
                    <b>Total:</b> <?= rupiah($d['total']) ?> <br>
                    <b>Bayar:</b> <?= rupiah($d['bayar']) ?> <br>
                    <b>Kembalian:</b> <?= rupiah($d['kembalian']) ?>
                </div>
            <?php } ?>
        <?php } else { ?>
            <div class="empty">Belum ada transaksi</div>
        <?php } ?>

    </div>
</div>

</body>
</html>