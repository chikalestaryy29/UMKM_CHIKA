<?php
session_start();
include 'config.php'; // Menghubungkan ke database



if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = $_POST['nama'];
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Query untuk memeriksa apakah username sudah ada
    $check_sql = "SELECT * FROM tb_user WHERE username = '$username'";
    $check_result = $conn->query($check_sql);

    if ($check_result->num_rows > 0) {
        $error = "Username sudah terdaftar!";
    } else {
        // Query untuk menambahkan pengguna baru
        $sql = "INSERT INTO tb_user (nama, username, password, role_id) 
                VALUES ('$nama', '$username', '$password', 2)";
        
        if ($conn->query($sql) === TRUE) {
            header("Location: login.php"); // Redirect ke halaman login setelah berhasil daftar
            exit();
        } else {
            $error = "Terjadi kesalahan: " . $conn->error;
        }
    }
}
?>


<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login User</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #e3fdfbff;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .login-container {
            background-color: white;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            width: 300px;
        }

        .login-container h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #1d2c26dc;
        }

        .form-group {
            margin-bottom: 15px;
        }

        label {
            display: block;
            margin-bottom: 6px;
        }

        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 10px;
            border-radius: 4px;
            border: 1px solid #ccc;
        }

        button {
            width: 100%;
            padding: 10px;
            background-color: #1e1f20ff;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 15px;
        }

        button:hover {
            background-color: #1565c0;
        }
    </style>
</head>
<body>

    <div class="login-container">
        <h2>DAFTAR DULU YAA WEE</h2>
        <form action="" method="POST">
    <div class="form-group">
        <label for="username">Username:</label>
        <input type="text" id="username" name="username" required>
    </div>

    <div class="form-group">
        <label for="nama">Nama:</label>
        <input type="text" id="nama" name="nama" required> <!-- lowercase -->
    </div>

    <div class="form-group">
        <label for="password">Kata Sandi:</label>
        <input type="password" id="password" name="password" required>
    </div>

    <button type="submit">Daftar</button>
</form>

    </div>

</body>
</html>
