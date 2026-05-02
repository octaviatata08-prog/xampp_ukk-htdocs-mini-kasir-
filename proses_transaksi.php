<?php
include "koneksi.php";

function hitungDiskon($harga, $diskon) {
    $potongan = $harga * ($diskon / 100);
    return $harga - $potongan;
}

function hitungKembalian($bayar, $total) {
    return $bayar - $total;
}

function rupiah($angka) {
    return "Rp " . number_format($angka, 0, ',', '.');
}

$msg = "";
$hasil = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $harga  = $_POST['harga'];
    $diskon = $_POST['diskon'];
    $bayar  = $_POST['bayar'];

    // VALIDASI
    if ($harga == "" || $diskon == "" || $bayar == "") {
        $msg = "❌ Semua field harus diisi!";
    } elseif ($harga < 0 || $diskon < 0 || $bayar < 0) {
        $msg = "❌ Tidak boleh angka negatif!";
    } else {
        $total = hitungDiskon($harga, $diskon);

        if ($bayar < $total) {
            $msg = "❌ Uang tidak cukup!";
        } else {
            $kembalian = hitungKembalian($bayar, $total);

            mysqli_query($conn, "INSERT INTO transaksi VALUES ('', NOW(), '$total', '$bayar', '$kembalian', '1')");

            $hasil = "
                <div class='result'>
                    <p>Total: <b>".rupiah($total)."</b></p>
                    <p>Bayar: <b>".rupiah($bayar)."</b></p>
                    <p>Kembalian: <b>".rupiah($kembalian)."</b></p>
                </div>
            ";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Transaksi Kasir</title>
    <style>
        body {
            font-family: Arial;
            background: linear-gradient(135deg, #43cea2, #185a9d);
        }

        .box {
            width: 350px;
            margin: 60px auto;
            background: white;
            padding: 25px;
            border-radius: 12px;
            text-align: center;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }

        input {
            width: 100%;
            padding: 10px;
            margin: 8px 0;
            border-radius: 6px;
            border: 1px solid #ccc;
        }

        button {
            width: 100%;
            padding: 12px;
            background: green;
            color: white;
            border: none;
            border-radius: 6px;
            font-weight: bold;
            cursor: pointer;
        }

        button:hover {
            background: darkgreen;
        }

        .msg {
            color: red;
            margin-top: 10px;
        }

        .result {
            margin-top: 15px;
            padding: 15px;
            background: #f1f1f1;
            border-radius: 8px;
        }

        h2 {
            margin-bottom: 15px;
        }
    </style>
</head>
<body>

<div class="box">
    <h2>Transaksi Kasir</h2>

    <form method="POST">
        <input type="number" name="harga" placeholder="Harga" required>
        <input type="number" name="diskon" placeholder="Diskon (%)" required>
        <input type="number" name="bayar" placeholder="Bayar" required>

        <button type="submit">Proses</button>
    </form>

    <?php if ($msg) echo "<div class='msg'>$msg</div>"; ?>
    <?php echo $hasil; ?>
</div>

</body>
</html>