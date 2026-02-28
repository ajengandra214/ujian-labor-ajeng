<?php
include "koneksi.php";

if (isset($_POST['simpan'])) {

    $username = $_POST['username'];
    $email    = $_POST['email'];
    $password = $_POST['password'];

    mysqli_query($koneksi, "INSERT INTO tbl_user_ajeng 
        (username, email, password) 
        VALUES ('$username', '$email', '$password')");

    echo "<script>
            alert('Data pengguna berhasil ditambahkan!');
            window.location='tambah_user.php';
          </script>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Pengguna</title>
    <style>
        body {
            font-family: Arial;
            background: #f4f6f9;
        }

        .form-box {
            width: 400px;
            margin: 80px auto;
            background: white;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }

        h2 {
            text-align: center;
        }

        input {
            width: 100%;
            padding: 8px;
            margin: 8px 0;
        }

        button {
            width: 100%;
            padding: 10px;
            background: #2c3e50;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        button:hover {
            background: #4e73df;
        }
    </style>
</head>
<body>

<div class="form-box">
    <h2>Form Tambah Pengguna</h2>

    <form method="POST">
        <label>Username</label>
        <input type="text" name="username" required>

        <label>Email</label>
        <input type="email" name="email" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <button type="submit" name="simpan">Simpan</button>
    </form>
</div>

</body>
</html>