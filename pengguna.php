<?php include('koneksi.php'); ?>
<!DOCTYPE html>
<html>
<head>
    <title>Data Pengguna</title>
    <style type="text/css">
        * { font-family: "Trebuchet MS"; margin: 0; padding: 0; box-sizing: border-box; }
        
        /* Navigasi Biru sesuai Screenshot */
        nav {
            background-color: blue;
            padding: 20px 0;
            text-align: center;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        nav a {
            color: white;
            text-decoration: none;
            padding: 10px 25px;
            font-weight: bold;
            font-size: 14px;
            text-transform: uppercase;
        }

        .container { padding: 30px; }
        h2 { color: blue; margin-bottom: 20px; text-align: center; }

        /* Style Form */
        .form-container {
            background-color: #f9f9f9;
            padding: 20px;
            border-radius: 8px;
            border: 1px solid #ddd;
            width: 400px;
            margin: 0 auto 30px auto;
        }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: bold; }
        .form-group input, .form-group select {
            width: 100%;
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        .btn-simpan {
            background-color: blue;
            color: white;
            border: none;
            padding: 10px 15px;
            border-radius: 4px;
            cursor: pointer;
            width: 100%;
            font-weight: bold;
        }
        .btn-simpan:hover { background-color: darkblue; }

        /* Style Tabel */
        table { border-collapse: collapse; width: 80%; margin: 0 auto; }
        table th, table td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        table th { background-color: #f2f2f2; color: blue; }
    </style>
</head>
<body>

    <nav>
        <a href="index.php">HOME</a>
        <a href="pengguna.php">PENGGUNA</a>
        <a href="jabatan.php">JABATAN</a>
        <a href="karyawan.php">KARYAWAN</a>
        <a href="transaksi.php">TRANSAKSI</a>
        <a href="laporan.php">LAPORAN</a>
    </nav>

    <div class="container">
        <h2>INPUT DATA PENGGUNA</h2>

        <!-- Form Tambah Pengguna -->
        <div class="form-container">
            <form action="tambah_pengguna.php" method="POST">
                <div class="form-group">
                    <label>Username</label>
                    <input type="text" name="username" required placeholder="Masukkan username">
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" required placeholder="Masukkan password">
                </div>
                <div class="form-group">
                    <label>Level</label>
                    <select name="level" required>
                        <option value="">-- Pilih Level --</option>
                        <option value="Admin">Admin</option>
                        <option value="Kasir">Kasir</option>
                        <option value="Manager">Manager</option>
                    </select>
                </div>
                <button type="submit" class="btn-simpan">SIMPAN DATA</button>
            </form>
        </div>

        <h2>DAFTAR PENGGUNA</h2>
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Username</th>
                    <th>Level</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                $query = mysqli_query($koneksi, "SELECT * FROM user ORDER BY id DESC");
                while($data = mysqli_fetch_array($query)) {
                ?>
                <tr>
                    <td><?php echo $no++; ?></td>
                    <td><?php echo $data['username']; ?></td>
                    <td><?php echo $data['level']; ?></td>
                    <td>
                        <a href="hapus_pengguna.php?id=<?php echo $data['id']; ?>" onclick="return confirm('Hapus user ini?')">Hapus</a>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>

</body>
</html>