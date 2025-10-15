<?php
// Pastikan file ini di-include dari index.php
include 'includes/header.php';
include 'includes/sidebar.php';
include 'config/database.php';

$total_lksa = $conn->query("SELECT COUNT(*) AS total FROM LKSA")->fetch_assoc()['total'];
$total_user = $conn->query("SELECT COUNT(*) AS total FROM User")->fetch_assoc()['total'];
$total_donatur = $conn->query("SELECT COUNT(*) AS total FROM Donatur")->fetch_assoc()['total'];
$total_sumbangan = $conn->query("SELECT SUM(Zakat_Profesi + Zakat_Maal + Infaq + Sedekah + Fidyah) AS total FROM Sumbangan")->fetch_assoc()['total'];

?>
<h1 class="dashboard-title">Sistem Informasi ZIS dan Kotak Amal</h1>
<p class="welcome-text">Selamat Datang, Pimpinan</p>
<p>Anda memiliki akses penuh ke seluruh data dan fitur di sistem.</p>
<h2>Ringkasan Statistik Global</h2>
<div style="display: flex; justify-content: space-around; text-align: center;">
    <div><h3>Jumlah LKSA</h3><h1><?php echo $total_lksa; ?></h1></div>
    <div><h3>Total Pengguna</h3><h1><?php echo $total_user; ?></h1></div>
    <div><h3>Jumlah Donatur</h3><h1><?php echo $total_donatur; ?></h1></div>
    <div><h3>Total Sumbangan</h3><h1>Rp <?php echo number_format($total_sumbangan); ?></h1></div>
</div>
<?php
include 'includes/footer.php';
$conn->close();
?>