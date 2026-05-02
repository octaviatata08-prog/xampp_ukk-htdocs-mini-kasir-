<!DOCTYPE html>
<html>
<head>
    <title>Transaksi</title>
    <style>
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: linear-gradient(135deg, #3171d7, #fad0c4);
            margin: 0;
        }

        .container {
            width: 380px;
            margin: 80px auto;
        }

        .card {
            background: #fff;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 15px 30px rgba(0,0,0,0.2);
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        label {
            font-weight: bold;
            display: block;
            margin-top: 10px;
        }

        input {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border-radius: 8px;
            border: 1px solid #ccc;
            transition: 0.2s;
        }

        input:focus {
            border-color: #ff758c;
            outline: none;
        }

        button {
            width: 100%;
            padding: 12px;
            margin-top: 15px;
            background: linear-gradient(135deg, #ff758c, #ff7eb3);
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            transform: scale(1.03);
            opacity: 0.9;
        }

        .footer {
            text-align: center;
            margin-top: 10px;
            font-size: 12px;
            color: #777;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="card">
        <h2>💳 Transaksi</h2>

        <form method="POST" action="proses_transaksi.php">
            <label>Harga</label>
            <input type="number" name="harga" placeholder="Masukkan harga" required>

            <label>Diskon (%)</label>
            <input type="number" name="diskon" placeholder="Masukkan diskon" required>

            <label>Bayar</label>
            <input type="number" name="bayar" placeholder="Masukkan uang bayar" required>

            <button type="submit">Proses Transaksi</button>
        </form>

        <div class="footer">
            Mini Kasir System
        </div>
    </div>
</div>

</body>
</html>