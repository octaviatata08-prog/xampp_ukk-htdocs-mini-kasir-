<?php include "koneksi.php"; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Barang</title>
    <style>
        body {
            font-family: Arial;
            background: linear-gradient(135deg,#667eea,#764ba2);
        }

        .box {
            width: 400px;
            margin: 60px auto;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }

        h3 {
            text-align: center;
        }

        .item {
            padding: 10px;
            margin: 8px 0;
            background: #f1f1f1;
            border-radius: 6px;
        }

        .hapus {
            color: white;
            background: red;
            padding: 5px 10px;
            text-decoration: none;
            border-radius: 5px;
            float: right;
        }

        .hapus:hover {
            opacity: 0.8;
        }
    </style>
</head>
<body>

<div class="box">
<h3>📦 Data Barang</h3>

<?php
$data = mysqli_query($conn, "SELECT * FROM barang");

while ($d = mysqli_fetch_array($data)) {
?>
    <div class="item">
        <?= $d['nama_barang']; ?> - Rp <?= number_format($d['harga']); ?>
        <a href="hapus_barang.php?id=<?= $d['id_barang']; ?>" 
           class="hapus"
           onclick="return confirm('Yakin hapus?')">
           Hapus
        </a>
    </div>
<?php } ?>

</div>

</body>
</html>