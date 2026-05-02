<!DOCTYPE html>
<html>
<head>
<style>
body { font-family: Arial; background: linear-gradient(135deg,#43cea2,#185a9d);}
.box { width:350px; margin:80px auto; background:white; padding:25px; border-radius:10px; text-align:center;}
input { width:100%; padding:10px; margin:8px 0;}
button { width:100%; padding:10px; background:green; color:white; border:none;}
</style>
</head>
<body>

<div class="box">
<h2>Kasir</h2>

<form method="POST" action="transaksi.php">
    <input type="number" name="harga" placeholder="Harga" required>
    <input type="number" name="bayar" placeholder="Bayar" required>
    <button type="submit">Proses</button>
</form>
</div>

</body>
</html>