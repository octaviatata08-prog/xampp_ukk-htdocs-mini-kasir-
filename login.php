<!DOCTYPE html>
<html>
<head>
    <title>Login Admin</title>
    <style>
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: linear-gradient(135deg, #36d1dc, #5b86e5);
            margin: 0;
        }

        .container {
            width: 350px;
            margin: 100px auto;
            background: white;
            padding: 35px;
            border-radius: 15px;
            box-shadow: 0 15px 30px rgba(0,0,0,0.2);
            text-align: center;
        }

        .logo {
            font-size: 26px;
            font-weight: bold;
            color: #5b86e5;
            margin-bottom: 5px;
        }

        h2 {
            margin-bottom: 20px;
            color: #333;
        }

        input {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border-radius: 8px;
            border: 1px solid #ccc;
            transition: 0.2s;
        }

        input:focus {
            border-color: #5b86e5;
            outline: none;
            box-shadow: 0 0 5px rgba(91,134,229,0.5);
        }

        button {
            width: 100%;
            padding: 12px;
            background: linear-gradient(135deg, #007bff, #0056b3);
            border: none;
            color: white;
            border-radius: 8px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            transform: scale(1.03);
            opacity: 0.9;
        }

        .error {
            margin-top: 10px;
            color: red;
            font-size: 14px;
            background: #ffe6e6;
            padding: 8px;
            border-radius: 6px;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="logo">💻 Mini Kasir</div>
    <h2>Login Admin</h2>

    <form method="POST" action="proses_login.php">
        <input type="text" name="username" placeholder="👤 Username" required>
        <input type="password" name="password" placeholder="🔒 Password" required>
        <button type="submit">Login</button>
    </form>

    <!-- contoh tampil error -->
    <div class="error">Username atau Password salah!</div>
</div>

</body>
</html>