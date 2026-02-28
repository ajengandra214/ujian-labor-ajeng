<style>
:root {
    --primary: #4e73df;
    --dark: #2c3e50;
    --danger: #e74c3c;
}

body {
    margin: 0;
    font-family: Arial, sans-serif;
}

.navbar {
    background: var(--dark);
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0 20px;
    height: 55px;
}

.nav-links {
    display: flex;
    gap: 10px;
}

.navbar a {
    color: white;
    text-decoration: none;
    padding: 8px 12px;
    font-size: 14px;
    border-radius: 4px;
}

.navbar a:hover {
    background: var(--primary);
}

.navbar a.active {
    background: var(--primary);
}

.user-area {
    display: flex;
    align-items: center;
    gap: 10px;
    color: white;
    font-size: 13px;
}

.btn-logout {
    background: var(--danger);
    padding: 6px 10px;
    border-radius: 4px;
}
</style>

<nav class="navbar">
    <div class="nav-links">
        <a href="home.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'home.php' ? 'active' : ''; ?>">Home</a>
        <a href="pengguna.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'pengguna.php' ? 'active' : ''; ?>">Pengguna</a>
        <a href="jabatan.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'jabatan.php' ? 'active' : ''; ?>">Jabatan</a>
        <a href="karyawan.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'karyawan.php' ? 'active' : ''; ?>">Karyawan</a>
        <a href="transaksi.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'transaksi.php' ? 'active' : ''; ?>">Transaksi</a>
        <a href="laporan.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'laporan.php' ? 'active' : ''; ?>">Laporan</a>
    </div>

    <div class="user-area">
        Halo, <b><?php echo $_SESSION['username']; ?></b>
        <a href="logout.php" class="btn-logout">Keluar</a>
    </div>
</nav>