<?php
session_start();
include '../config/database.php';
include '../includes/header.php';
include '../includes/sidebar.php';

if ($_SESSION['jabatan'] != 'Pimpinan') {
    die("Akses ditolak.");
}
?>

<h1>Tambah LKSA Baru</h1>
<p>Isi formulir di bawah ini untuk mendaftarkan LKSA baru dan Kepala LKS-nya.</p>
<form action="proses_lksa.php" method="POST">
    <h2>Data LKSA</h2>
    <label>Nama LKSA:</label><br>
    <input type="text" name="nama_lksa" required><br><br>
    <label>Alamat:</label><br>
    <input type="text" name="alamat_lksa" required><br><br>
    <label>Nomor WA:</label><br>
    <input type="text" name="nomor_wa_lksa" required><br><br>
    <label>Nama Pimpinan LKSA:</label><br>
    <input type="text" name="nama_pimpinan_lksa" required><br><br>
    <label>Email LKSA:</label><br>
    <input type="email" name="email_lksa"><br><br>

    <h2>Data Kepala LKSA</h2>
    <p>Pengguna yang dibuat di sini akan menjadi Kepala LKSA untuk LKSA yang baru didaftarkan.</p>
    <label>Nama User (Kepala LKSA):</label><br>
    <input type="text" name="nama_user_kepala_lksa" required><br><br>
    <label>Password:</label><br>
    <input type="password" name="password_kepala_lksa" required><br><br>

    <button type="submit" class="btn btn-success">Daftarkan LKSA & Kepala LKSA</button>
    <a href="lksa.php" class="btn">Batal</a>
</form>

<?php
include '../includes/footer.php';
$conn->close();
?>