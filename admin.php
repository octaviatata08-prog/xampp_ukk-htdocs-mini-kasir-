<!DOCTYPE html>
<html>
<head>
    <title>Halaman Admin</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #8d30d9, #00f2fe);
            margin: 0;
            padding: 0;
        }

        .container {
            text-align: center;
            margin-top: 100px;
        }

        h2 {
            color: white;
            margin-bottom: 30px;
        }

        .menu a {
            text-decoration: none;
            padding: 12px 25px;
            margin: 10px;
            display: inline-block;
            border-radius: 8px;
            color: white;
            font-weight: bold;
            transition: 0.3s;
        }

        .barang {
            background-color: #28a745;
        }

        .logout {
            background-color: #dc3545;
        }

        .menu a:hover {
            transform: scale(1.05);
            opacity: 0.9;
        }

        .card {
            background: white;
            padding: 40px;
            border-radius: 15px;
            display: inline-block;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }
    </style>
</head>
<body>

<div class="container">
    <div class="card">
        <h2>Halaman Admin</h2>
        <div class="menu">
            <a href="barang.php" class="barang">Kelola Barang</a>
            <a href="logout.php" class="logout">Logout</a>
        </div>
    </div>
</div>

</body>
</html>