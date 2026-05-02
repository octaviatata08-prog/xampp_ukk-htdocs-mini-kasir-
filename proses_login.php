<?php
session_start();
include "koneksi.php";

$error = "";

if (isset($_POST['username'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $data = mysqli_query($conn, "SELECT * FROM users WHERE username='$username' AND password='$password'");
    
    if (mysqli_num_rows($data) > 0) {
        $d = mysqli_fetch_assoc($data);
        $_SESSION['role'] = $d['role'];

        if ($d['role'] == 'admin') {
            header("location:admin.php");
        } else {
            header("location:kasir.php");
        }
        exit;
    } else {
        $error = "Username atau Password salah!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<style>
body {
    font-family: Arial;
    background: linear-gradient(135deg, #36d1dc, #5b86e5);
}

.box {
    width: 350px;
    margin: 100px auto;
    background: white;
    padding: 30px;
    border-radius: 10px;
    text-align: center;
}

input {
    width: 100%;
    padding: 10px;
    margin: 10px 0;
}

button {
    width: 100%;
    padding: 10px;
    background: blue;
    color: white;
    border: none;
}

.error {
    color: red;
    margin-top: 10px;
}
</style>
</head>

<body>
<div class="box">
    <h2>Login</h2>
    <form method="POST">
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Login</button>
    </form>

    <?php if ($error) echo "<div class='error'>$error</div>"; ?>
</div>
</body>
</html>