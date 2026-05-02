<!DOCTYPE html>
<html>
<head>
    <title>Tambah Barang</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #667eea, #764ba2);
            margin: 0;
        }

        .container {
            width: 350px;
            margin: 80px auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }

        h3 {
            text-align: center;
            margin-bottom: 20px;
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
            padding: 10px;
            background: #28a745;
            border: none;
            color: white;
            border-radius: 6px;
            font-weight: bold;
            cursor: pointer;
        }

        button:hover {
            background: #218838;
        }

        .msg {
            text-align: center;
            margin-top: 10px;
            font-weight: bold;
        }

        .success { color: green; }
        .error { color: red; }
    </style>
</head>
<body>

<div class="container">
    <h3>Tambah Barang</h3>

    <form method="POST">
        <input type="text" name="nama" placeholder="Nama Barang" required>
        <input type="number" name="harga" placeholder="Harga" required>
        <input type="number" name="stok" placeholder="Stok" required>
        <button type="submit">Simpan</button>
    </form>

    <?php
    include "koneksi.php";

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $nama  = $_POST['nama'];
        $harga = $_POST['harga'];
        $stok  = $_POST['stok'];

        // validasi sederhana
        if ($nama == "" || $harga == "" || $stok == "") {
            echo "<div class='msg error'>Semua field harus diisi!</div>";
        } elseif ($harga < 0 || $stok < 0) {
            echo "<div class='msg error'>Harga dan stok tidak boleh negatif!</div>";
        } else {
            $query = mysqli_query($conn, "INSERT INTO barang VALUES ('', '$nama', '$harga', '$stok')");

            if ($query) {
                echo "<div class='msg success'>Barang berhasil ditambahkan!</div>";
            } else {
                echo "<div class='msg error'>Gagal menambahkan barang!</div>";
            }
        }
    }
    ?>
</div>

</body>
</html>